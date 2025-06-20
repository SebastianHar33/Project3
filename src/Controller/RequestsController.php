<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;
use Cake\Mailer\MailerAwareTrait;

/**
 * Requests Controller
 *
 * @property \App\Model\Table\RequestsTable $Requests
 */
class RequestsController extends AppController
{
    use MailerAwareTrait;

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {

        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $query = $this->Requests->find()
            ->orderBy(['Requests.created' => 'DESC']);

        $status = $this->request->getQuery('status');
        if (!empty($status)) {
            $query->where(['Requests.status' => $status]);
        }

        // Filter by mode
        $mode = $this->request->getQuery('mode');
        if (!empty($mode)) {
            $query->where(['Requests.mode' => $mode]);
        }

        if ($this->request->getQuery('status') === 'rejected') {
            $query->where(['status' => 'Rejected']);
        } else {
            $query->where(['status !=' => 'Rejected']);
        }

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Requests.name LIKE' => '%' . $search . '%',
                    'Requests.email LIKE' => '%' . $search . '%',
                    'Requests.phone LIKE' => '%' . $search . '%',
                    'Requests.reference LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $requests = $this->paginate($query ,['limit' => 10]);

        $this->set(compact('requests'));
    }

    /**
     * View method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $request = $this->Requests->get($id, [
            'contain' => ['RequestFiles']
        ]);

        $isTranslation = strtolower($request->mode) === 'translation';
        $this->set(compact('request', 'isTranslation'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {

        $this->viewBuilder()->setLayout('landing');

        $request = $this->Requests->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['reference'] = $this->generateReferenceNumber();

            $files = $this->request->getUploadedFiles()['attachments'] ?? [];
            $uploadedFiles = [];

            foreach ($files as $file) {
                if ($file->getError() === UPLOAD_ERR_OK) {
                    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
                    if (!in_array($file->getClientMediaType(), $allowedTypes)) {
                        $this->Flash->error(__('One or more files are not in an allowed format (PDF, DOC, DOCX, JPG, PNG).'));
                        return $this->redirect($this->referer());
                    }

                    $filename = time() . '_' . $file->getClientFilename();
                    $filePath = WWW_ROOT . 'uploads' . DS . $filename;
                    $file->moveTo($filePath);

                    $uploadedFiles[] = [
                        'file_name' => $file->getClientFilename(),
                        'file_path' => $filename,
                        'mime_type' => $file->getClientMediaType(),
                    ];
                }

            }


            $request = $this->Requests->patchEntity($request, $data);
            if ($this->Requests->save($request)) {
                foreach ($uploadedFiles as $fileData) {
                    $fileData['request_id'] = $request->id;
                    $this->Requests->RequestFiles->save(
                        $this->Requests->RequestFiles->newEntity($fileData)
                    );
                }
                $adminEmail = Configure::read('ContactEmail.to', 'hello@thelanguagedesk.com.au');

                $this->getMailer('JobRequest')->send('bookingConfirmation', [$request]);
                $this->getMailer('JobRequest')->send('bookingNotification', [$request, $adminEmail]);

                $this->Flash->success(__('The request has been saved.'));

                return $this->redirect(['action' => 'success', '?' => ['reference' => $request->reference]]);
            }
            $this->Flash->error(__('The request could not be saved. Please, try again.'));
        }


        $jobsTable = $this->fetchTable('Jobs');
        $jobs = $jobsTable->find()
            ->where(['status IN' => ['pending', 'Upcoming', 'Pending']])
            ->where(['dateStartTime >=' => date('Y-m-d H:i:s')])
            ->where(['duration >' => 0])
            ->all();
        $blockTimeArr = [];
        foreach ($jobs as $job) {
            if ($job->dateStartTime && $job->duration) {
                $startTime = $job->dateStartTime;
                $durationHours = (float)$job->duration;

                // 计算结束时间（开始时间 + 持续时间）
                $endTime = clone $startTime;
                $endTime = $endTime->modify("+{$durationHours} hours");

                $blockTimeArr[] = [
                    'start' => $startTime->format('Y-m-d H:i:s'),
                    'end' => $endTime->format('Y-m-d H:i:s')
                ];
            }
        }
        $durationOptions = $this->generateDurationOptions();

        $usersTable = $this->fetchTable('Users');
        $tania = $usersTable->find()
            ->select(['id'])
            ->where(['email' => 'tania@u24s2119.iedev.org'])
            ->first();

        $blockedDatesArr = [];
        if ($tania) {
            $blockedDatesArr = $this->fetchTable('BlockedDays')
                ->find()
                ->select(['blocked_on'])
                ->where([
                    'user_id'       => $tania->id,
                    'blocked_on >=' => date('Y-m-d'),
                ])
                ->all()
                ->extract('blocked_on')
                ->map(fn($d) => $d->format('Y-m-d'))
                ->toList();
        }

        $this->set(compact('request','blockTimeArr','blockedDatesArr','durationOptions'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('landing');

        $request = $this->Requests->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $request = $this->Requests->patchEntity($request, $this->request->getData());
            if ($this->Requests->save($request)) {
                $this->Flash->success(__('The request has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request could not be saved. Please, try again.'));
        }
        $this->set(compact('request'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {

        $this->request->allowMethod(['post', 'delete']);
        $request = $this->Requests->get($id);
        if ($this->Requests->delete($request)) {
            $this->Flash->success(__('The request has been deleted.'));
        } else {
            $this->Flash->error(__('The request could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    private function generateReferenceNumber()
    {
        $randomNum = str_pad((string)rand(0, 999), 3, '0', STR_PAD_LEFT);
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $letter1 = $alphabet[rand(0, 25)];
        $letter2 = $alphabet[rand(0, 25)];
        $letter3 = $alphabet[rand(0, 25)];

        return $letter1 . $letter2 . $letter3 . '-' . $randomNum;
    }

    public function success()
    {
        $this->viewBuilder()->setLayout('landing');

        $reference = $this->request->getQuery('reference');

        $this->set(compact('reference'));
    }
    public function reject($id = null)
    {
        $request = $this->Requests->get($id);

        if ($request->status === 'Rejected') {
            $this->Flash->error(__('This request has already been rejected.'));
        } else {
            $request->status = 'Rejected';
            $reason = $this->request->getData('rejection_reason') ?? 'No reason provided.';

            if ($this->Requests->save($request)) {
                $this->getMailer('JobRequest')->send('requestRejected', [$request, $reason]);

                $this->Flash->success(__('The request has been marked as rejected and an email has been sent.'));
            } else {
                $this->Flash->error(__('The request could not be rejected. Please, try again.'));
            }
        }

        return $this->redirect($this->referer(['action' => 'index']));
    }


    public function accept($id)
    {
        $this->request->allowMethod(['post']);

        $request = $this->Requests->get($id);

        if ($request->status === 'Accepted') {
            $this->Flash->warning(__('This request has already been accepted.'));
            return $this->redirect(['action' => 'index']);
        }

        if (strtolower($request->mode) !== 'translation') {
            $start = $request->date;
            $durationHours = (float)$request->duration;
            $end = (clone $start)->modify("+{$durationHours} hours");

            $existingJobs = $this->fetchTable('Jobs')->find()
                ->where(['status IN' => ['pending', 'upcoming', 'Upcoming']])
                ->all()
                ->filter(function ($existingJob) use ($start, $end) {
                    if (!$existingJob->dateStartTime || !$existingJob->duration) {
                        return false;
                    }

                    $existingStart = $existingJob->dateStartTime;
                    $existingDuration = (float)$existingJob->duration;
                    $existingEnd = (clone $existingStart)->modify("+{$existingDuration} hours");

                    return $existingStart < $end && $existingEnd > $start;
                });

            if (!$existingJobs->isEmpty()) {
                $request->status = 'pending';
                $this->Requests->save($request);
                $this->Flash->error(__('Conflict detected: A job already exists during this time. Request not accepted.'));
                return $this->redirect(['action' => 'index']);
            }
        }

        $request->status = 'Accepted';
        $this->Requests->save($request);


        $userId = $this->request->getSession()->read('Admin.User.id');

        $clientsTable = $this->fetchTable('Clients');

        $existingClient = $clientsTable->find()
            ->where([
                'name' => $request->name,
                'email' => $request->email,
                'type' => 'private',
                'user_id' => $userId
            ])
            ->first();

        if ($existingClient) {
            $client = $existingClient;
        } else {
            $client = $clientsTable->newEmptyEntity();
            $client->name = $request->name;
            $client->email = $request->email;
            $client->phone = $request->phone;
            $client->type = 'Private';
            $client->user_id = $userId;
            $client->created = date('Y-m-d H:i:s');

            if (!$clientsTable->save($client)) {
                $this->Flash->error(__('The client could not be created.'));
                return $this->redirect(['action' => 'index']);
            }
        }

        $jobsTable = $this->fetchTable('Jobs');
        $job = $jobsTable->newEmptyEntity();
        $job->agency_id = $client->id;
        $job->user_id = $userId;
        $job->status = 'pending';
        $job->created = date('Y-m-d H:i:s');
        $job->reference = $request->reference ?? null;
        $job->request_id = $request->id;

        if (strtolower($request->mode) === 'translation') {
            $job->title = 'Translation';
            $job->location = 'N/A';
            $job->dateStartTime = $request->date;
            $job->duration = 0;
            $job->rate = null;
            $job->estimate = 120.00;
        } else {
            $job->title = $request->mode ?? 'General';
            $job->location = $request->location ?? 'TBD';
            $job->dateStartTime = $request->date;
            $job->duration = $request->duration;
            $job->rate = 120;
        }

        if ($jobsTable->save($job)) {
            $this->getMailer('JobRequest')->send('requestAccepted', [$request]);

            $this->Flash->success(__('The request has been accepted. Client and job created.'));
        } else {
            $this->Flash->error(__('The client was created, but the job could not be created.'));
        }


        return $this->redirect(['action' => 'index']);
    }

    public function choose()
    {
        $this->viewBuilder()->setLayout('landing');
    }

    public function translation()
    {
        $this->viewBuilder()->setLayout('landing');

        $request = $this->Requests->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['reference'] = $this->generateReferenceNumber();

            if (!empty($data['date'])) {
                $date = new DateTime($data['date']);
                $data['date'] = $date->format('Y-m-d H:i:s');
            }

            $user = $this->fetchTable('Users')
                ->find()
                ->where(['email' => 'tania@u24s2119.iedev.org'])
                ->first();
          
            if (!empty($data['date'])) {
                $requestedDate = (new DateTime($data['date']))->format('Y-m-d');
                $isBlocked = $this->fetchTable('BlockedDays')->exists([
                    // 'user_id' => $user->id,
                    'blocked_on' => $requestedDate
                ]);
                if ($isBlocked) {
                    $this->Flash->error(__('The selected date is unavailable. Please choose another day.'));
                    return $this->redirect(['action' => 'translation']);
                }
            }

            $files = $this->request->getUploadedFiles()['attachments'] ?? [];
            $uploadedFiles = [];

            foreach ($files as $file) {
                if ($file->getError() === UPLOAD_ERR_OK) {
                    $filename = time() . '_' . $file->getClientFilename();
                    $filePath = WWW_ROOT . 'uploads' . DS . $filename;
                    $file->moveTo($filePath);

                    $uploadedFiles[] = [
                        'file_name' => $file->getClientFilename(),
                        'file_path' => $filename,
                        'mime_type' => $file->getClientMediaType(),
                    ];
                }
            }

            unset($data['attachments']);

            $request = $this->Requests->patchEntity($request, $data);
            if ($this->Requests->save($request)) {
                foreach ($uploadedFiles as $fileData) {
                    $fileData['request_id'] = $request->id;
                    $this->Requests->RequestFiles->save(
                        $this->Requests->RequestFiles->newEntity($fileData)
                    );
                }

                // $adminEmail = Configure::read('ContactEmail.to', 'hello@thelanguagedesk.com.au');
                // $this->getMailer('JobRequest')->send('translationConfirmation', [$request]);
                // $this->getMailer('JobRequest')->send('bookingNotification', [$request, $adminEmail]);

                $this->Flash->success(__('Your translation request has been submitted.'));
                return $this->redirect(['action' => 'success', '?' => ['reference' => $request->reference]]);
            }

            $this->Flash->error(__('The request could not be saved.'));
        }

        $blockedDaysTable = $this->fetchTable('BlockedDays');
        $blockedDays = $blockedDaysTable->find()
            ->select(['blocked_on'])
            ->where(['blocked_on >=' => date('Y-m-d')])
            ->all()
            ->extract('blocked_on')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->toList();

        $this->set('blockedDates', $blockedDays);

        $this->set(compact('request', 'blockedDays'));
    }

    function generateDurationOptions()
    {
        $options = [];
        for ($h = 0; $h <= 12; $h++) {
            foreach ([0, 15, 30, 45] as $m) {
                if ($h === 0 && $m === 0) {
                    continue;
                }
                $label = ($h > 0 ? "{$h}h" : '') . ($m > 0 ? " {$m}m" : '');
                $value = $h + ($m / 60);
                $options[number_format($value, 2)] = trim($label);
            }
        }
        return $options;
    }

}

