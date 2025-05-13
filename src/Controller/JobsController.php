<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\I18n\FrozenTime;
use Cake\I18n\DateTime;
use Cake\Utility\Text;

class JobsController extends AppController
{
    /**
     * Index method
     */
    public function index()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $queryParams = $this->request->getQueryParams();
        $conditions = [
            'Jobs.status IN' => ['pending', 'Upcoming', 'Pending'],
            'Jobs.user_id'   => $userId,
        ];


        if (!empty($queryParams['month'])) {
            $monthStart = new \DateTime($queryParams['month'] . '-01');
            $monthEnd = clone $monthStart;
            $monthEnd->modify('last day of this month');
            $conditions['Jobs.dateStartTime >='] = $monthStart->format('Y-m-d 00:00:00');
            $conditions['Jobs.dateStartTime <='] = $monthEnd->format('Y-m-d 23:59:59');
        }
        if (!empty($queryParams['agency_id'])) {
            $conditions['Jobs.agency_id'] = $queryParams['agency_id'];
        }
        if (!empty($queryParams['title'])) {
            $conditions['Jobs.title'] = $queryParams['title'];
        }
        // Update: filter on the client's type rather than a job field.
        if (!empty($queryParams['type'])) {
            $conditions['Clients.type'] = $queryParams['type'];
        }
        if (!empty($queryParams['duration_min'])) {
            $conditions['Jobs.duration >='] = $queryParams['duration_min'];
        }
        if (!empty($queryParams['duration_max'])) {
            $conditions['Jobs.duration <='] = $queryParams['duration_max'];
        }
        if (!empty($queryParams['pay_min'])) {
            $conditions['Jobs.rate >='] = $query['pay_min'];
        }
        if (!empty($queryParams['pay_max'])) {
            $conditions['Jobs.rate <='] = $queryParams['pay_max'];
        }
        $query = $this->Jobs->find()
            ->contain(['Clients'])
            ->where($conditions);
        $jobs = $this->paginate($query);

        // Apply conditions and order for allJobs.
        $allJobs = $this->Jobs->find()
            ->where($conditions)
            ->contain(['Clients'])
            ->orderBy(['dateStartTime' => 'ASC'])
            ->toArray();
        $clients = $this->Jobs->Clients
            ->find('list', keyField: 'id', valueField: 'name')
            ->where([
        'user_id' => $userId
    ])
        ->toArray();
        $justAddedIdSession = $this->request->getSession()->read('JustAddedJobId');
        if (!empty($justAddedIdSession) && time() - $justAddedIdSession['time'] > 60) {
            $this->request->getSession()->delete('JustAddedJobId');
            $justAddedIdSession = null;
        }
        $justAddedId = $justAddedIdSession;

        $justRevertedIdSession = $this->request->getSession()->read('JustRevertedJobId');
        if (!empty($justRevertedIdSession) && time() - $justRevertedIdSession['time'] > 60) {
            $this->request->getSession()->delete('JustRevertedJobId');
            $justRevertedIdSession = null;
        }
        $justRevertedId = $justRevertedIdSession;

        $this->set(compact('jobs', 'allJobs', 'clients', 'justRevertedId', 'justAddedId'));

        foreach ($allJobs as $job) {
            $startTime = new FrozenTime($job->dateStartTime);
            $job->status_label = $startTime->isPast() ? 'Past' : 'Upcoming';
            $job->status_class = $job->status_label === 'Upcoming' ? 'success' : 'secondary';
            // Retrieve type information from the associated client.
            $clientType = isset($job->client) && isset($job->client->type) ? $job->client->type : null;
            $job->type_class = $clientType === 'Client' ? 'primary' : 'warning';
        }
    }

    public function list()
    {
        $userId = $this->request->getSession()->read('Admin.User.id');

        $statusFilter = $this->request->getQuery('status');
        $conditions = [
            'Jobs.user_id' => $userId,
        ];
        if ($statusFilter === 'cancelled') {
            $conditions['Jobs.status'] = 'Cancelled';
        } else {
            $conditions['Jobs.status'] = 'Completed';
        }
        $month = $this->request->getQuery('month');
        if (!empty($month)) {
            $monthStart = new \DateTime($month . '-01');
            $monthEnd = clone $monthStart;
            $monthEnd->modify('last day of this month');
            $conditions['Jobs.dateStartTime >='] = $monthStart->format('Y-m-d 00:00:00');
            $conditions['Jobs.dateStartTime <='] = $monthEnd->format('Y-m-d 23:59:59');
        }

        if ($agencyId = $this->request->getQuery('agency_id')) {
            $conditions['Jobs.agency_id'] = $agencyId;
        }

        if ($title = $this->request->getQuery('title')) {
            $conditions['Jobs.title'] = $title;
        }

        if ($type = $this->request->getQuery('type')) {
            $conditions['Clients.type'] = $type;
        }

        if ($min = $this->request->getQuery('duration_min')) {
            $conditions['Jobs.duration >='] = $min;
        }

        if ($max = $this->request->getQuery('duration_max')) {
            $conditions['Jobs.duration <='] = $max;
        }

        if ($payMin = $this->request->getQuery('pay_min')) {
            $conditions['Jobs.rate >='] = $payMin;
        }

        if ($payMax = $this->request->getQuery('pay_max')) {
            $conditions['Jobs.rate <='] = $payMax;
        }

        if ($paymentStatus = $this->request->getQuery('payment_status')) {
            $conditions['Jobs.paymentStatus'] = $paymentStatus;
        }


        $query = $this->Jobs->find()
            ->contain(['Clients'])
            ->where($conditions)
            ->orderBy(['Jobs.dateStartTime' => 'DESC']);


        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Jobs.title LIKE' => '%' . $search . '%',
                    'Jobs.location LIKE' => '%' . $search . '%',
                    'Jobs.notes LIKE' => '%' . $search . '%',
                    'Clients.name LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $jobs = $this->paginate($query);

        $clients = $this->Jobs->Clients
            ->find('list', keyField: 'id', valueField: 'name')
            ->where(['user_id' => $userId])
            ->toArray();


        $this->set(compact('jobs', 'clients', 'statusFilter'));
    }

    public function view($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $userId = $this->request->getSession()->read('Admin.User.id');
        $job = $this->Jobs->get($id, contain: ['Clients']);

        if ($job->user_id !== $userId) {
            $this->Flash->error(__('You are not authorized to view this job.'));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('job'));

    }

    public function add()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $job = $this->Jobs->newEmptyEntity();
        $job->paymentStatus = 'Billable';

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $hours = isset($data['duration_hours']) && $data['duration_hours'] !== '' ? (int)$data['duration_hours'] : 0;
            $minutes = isset($data['duration_minutes']) && $data['duration_minutes'] !== '' ? (int)$data['duration_minutes'] : 0;

            $data['duration'] = $hours + ($minutes / 60);
            unset($data['duration_hours'], $data['duration_minutes']);

            if (empty($data['rate']) && empty($data['estimate'])) {
                $this->Flash->error(__('You must enter either an Hourly Rate or a Job Value.'));
                return $this->redirect($this->referer());
            }

            if (!empty($data['rate'])) {
                $data['estimate'] = $data['rate'] * $data['duration'];
            }

            $data['user_id'] = $this->request->getSession()->read('Admin.User.id');
            $r = $this->Jobs->Clients->find()->where(['id' => $data['agency_id']])->first();
            $data['type'] = $r->type;

            $startTime = new \DateTime($data['dateStartTime']);
            $endTime = (clone $startTime)->modify("+{$data['duration']} hours");

            $blockedDays = $this->Jobs->BlockedDays->find()
                ->where(['BlockedDays.user_id' => $userId])
                ->formatResults(function ($results) {
                    return $results->map(function ($row) {
                        return $row->blocked_on;
                    });
                })
                ->toArray();

            $existingJobs = $this->Jobs->find()
                ->select(['dateStartTime', 'duration'])
                ->where(['Jobs.user_id' => $userId])
                ->toArray();

            $unavailableDates = [];
            foreach ($existingJobs as $job) {
                $startTime = new \DateTime($job->dateStartTime);
                $endTime = clone $startTime;
                $endTime->modify("+{$job->duration} hours");

                while ($startTime <= $endTime) {
                    $unavailableDates[] = $startTime->format('Y-m-d');
                    $startTime->modify('+1 day');
                }
            }

            $allUnavailableDates = array_merge($blockedDays, $unavailableDates);
            $allUnavailableDates = array_unique($allUnavailableDates); // Remove duplicates

            $conflict = $this->Jobs->find()
                ->where([
                    'Jobs.user_id' => $data['user_id'],
                    "(
            Jobs.dateStartTime < :endTime
            AND DATE_ADD(Jobs.dateStartTime, INTERVAL Jobs.duration * 60 MINUTE) > :startTime
        )"
                ])
                ->bind(':startTime', $startTime->format('Y-m-d H:i:s'), 'datetime')
                ->bind(':endTime', $endTime->format('Y-m-d H:i:s'), 'datetime')
                ->first();

            if ($conflict) {
                $this->Flash->error(__('You already have a job that overlaps with this time slot.'));
                return $this->redirect($this->referer());
            }
            $blockedDay = $this->Jobs->BlockedDays->find()
                ->where([
                    'BlockedDays.user_id' => $data['user_id'],
                    'BlockedDays.blocked_on' => $startTime->format('Y-m-d')
                ])
                ->first();

            if ($blockedDay) {
                $this->Flash->error(__('You cannot schedule a job on a blocked day.'));
                return $this->redirect($this->referer());
            }

            $job = $this->Jobs->patchEntity($job, $data);
            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been saved.'));
                $this->request->getSession()->write('JustAddedJobId', [
                    'id' => $job->id,
                    'time' => time()
                ]);
                return $this->redirect(['action' => 'index']);
            }

            $errors = $job->getErrors();
                if (!empty($errors['dateStartTime']['notOnBlockedDay'])) {
                    $this->Flash->error($errors['dateStartTime']['notOnBlockedDay']);
                    return $this->redirect(['action' => 'index']);
                }

            $this->Flash->error(__('The job could not be saved. Please, try again.'));
        }

        $clients = $this->Jobs->Clients->find('list')->toArray();
        $this->set(compact('job', 'clients', 'allUnavailableDates'));
    }

    public function cancel($id = null)
{
    $this->request->allowMethod(['post']);


    $job = $this->Jobs->get($id);
    if (!$job) {
        $this->Flash->error('Unable to find a job');
        return $this->redirect(['action' => 'index']);
    }


    $type = $this->request->getData('cancel_type');
    if (!in_array($type, ['with_pay','without_pay'])) {
        $this->Flash->error('Invalid cancellation type.');
        return $this->redirect($this->referer());
    }


    $job = $this->Jobs->patchEntity($job, [
        'status'         => 'Cancelled',
        'paymentStatus'  => ($type === 'with_pay' ? 'Cancelled with pay' : 'Cancelled with no pay'),
        'cancel_type' => $type,
    ]);


    if ($this->Jobs->save($job)) {
        $this->Flash->success('The Job has been cancelled as ' . ($type === 'with_pay' ? 'Cancelled with pay' : 'Cancelled without pay'));
    } else {
        $this->Flash->error('Cancel failed, please try again.');
    }

    return $this->redirect(['action' => 'index']);
}



    /**
     * Edit method
     *
     * @param string|null $id Job id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        if ($id === null) {
            $id = $this->request->getData('id');
        }
        if ($id === null) {
            $this->Flash->error(__('Invalid job ID.'));
            return $this->redirect(['action' => 'index']);
        }

        $job = $this->Jobs->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            $isTranslation = isset($data['title']) && $data['title'] === 'Translation';

            if (!$isTranslation) {
                $hours = isset($data['duration_hours']) ? (int)$data['duration_hours'] : 0;
                $minutes = isset($data['duration_minutes']) ? (int)$data['duration_minutes'] : 0;
                $totalDuration = $hours + ($minutes / 60);

                if ($totalDuration <= 0) {
                    $this->Flash->error(__('Please enter a valid job duration.'));
                    return $this->redirect($this->referer());
                }

                if (empty($data['rate'])) {
                    $this->Flash->error(__('Please enter an hourly rate.'));
                    return $this->redirect($this->referer());
                }

                $data['duration'] = $totalDuration;
                $data['estimate'] = $data['rate'] * $totalDuration;
            } else {
                if (empty($data['estimate']) || $data['estimate'] <= 0) {
                    $this->Flash->error(__('Please enter a valid job value for a translation job.'));
                    return $this->redirect($this->referer());
                }

                $data['duration'] = 0;
                $data['rate'] = null;
            }

            unset($data['duration_hours'], $data['duration_minutes']);

            $job = $this->Jobs->patchEntity($job, $data);

            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been updated.'));
                return $this->redirect($this->referer() ?: ['action' => 'index']);
            }

            $errors = $job->getErrors();
            if (!empty($errors['dateStartTime']['notOnBlockedDay'])) {
                $this->Flash->error($errors['dateStartTime']['notOnBlockedDay']);
                return $this->redirect(['action' => 'index']);
            }

        $this->Flash->error(__('The job could not be saved. Please, try again.'));
        }

        $clients = $this->Jobs->Clients->find('list')->toArray();
        $this->set(compact('job', 'clients'));
    }



    /**
     * Delete method
     *
     * @param string|null $id Job id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $this->request->allowMethod(['post', 'delete']);
        $job = $this->Jobs->get($id);

        if ($job->user_id !== $userId) {
            $this->Flash->error(__('You are not authorized to delete this job.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Jobs->delete($job)) {
            $this->Flash->success(__('The job has been deleted.'));
        } else {
            $this->Flash->error(__('The job could not be deleted. Please try again.'));
        }
        return $this->redirect(['action' => 'list']);
    }

    public function markCompleted($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $this->request->allowMethod(['post']);
        $job = $this->Jobs->get($id);

        if ($job->user_id !== $userId) {
            $this->Flash->error(__('You are not authorized to mark this job as completed.'));
            return $this->redirect(['action' => 'index']);
        }

        $job->status = 'Completed';
        if ($this->Jobs->save($job)) {
            $this->Flash->success(__('The job has been marked as completed.'));
        } else {
            $this->Flash->error(__('The job could not be marked as completed. Please try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function updatePaymentStatus()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $this->request->allowMethod(['post']);
        $jobId = $this->request->getData('job_id');
        $newPaymentStatus = $this->request->getData('paymentStatus');
        if (empty($jobId)) {
            $this->Flash->error(__('Error: No job ID received.'));
            return $this->redirect(['action' => 'index']);
        }
        $job = $this->Jobs->get($jobId);

        if ($job->user_id !== $userId) {
            $this->Flash->error(__('You are not authorized to update the payment status of this job.'));
            return $this->redirect(['action' => 'index']);
        }

        $job->paymentStatus = $newPaymentStatus;
        if ($this->Jobs->save($job)) {
            $this->Flash->success(__('Payment status updated successfully.'));
        } else {
            $this->Flash->error(__('Failed to update payment status. Please try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    /**
     * Schedule method
     *
     * Displays a weekly schedule view (Monday to Sunday) for jobs overlapping a given week.
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function schedule()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId   = $this->request->getSession()->read('Admin.User.id');
        $refDate  = $this->request->getQuery('date') ?: date('Y-m-01');
        $month    = new DateTime($refDate);
        $monthStart = $month->startOfMonth();
        $monthEnd   = $month->endOfMonth();

        // grid boundaries
        $wdStart     = (int)$monthStart->format('N');      // 1=Mon…7=Sun
        $firstGrid   = (clone $monthStart)->subDays($wdStart - 1);
        $wdEnd       = (int)$monthEnd->format('N');
        $lastGrid    = (clone $monthEnd)->addDays(7 - $wdEnd);

        // fetch overlapping jobs
        $jobs = $this->Jobs->find()
            ->where([
                'Jobs.user_id'            => $userId,
                'Jobs.dateStartTime <='   => $lastGrid->format('Y-m-d 23:59:59'),
                'OR' => [
                    ['Jobs.dateEndTime >='    => $firstGrid->format('Y-m-d 00:00:00')],
                    ['Jobs.dateEndTime IS'    => null],
                ]
            ])
            ->all();

        // fetch blocked days
        $blockedTable = $this->fetchTable('BlockedDays');
        $blockedDates = $blockedTable->find()
            ->select(['d' => 'blocked_on'])
            ->where(['user_id' => $userId])
            ->all()
            ->extract('d')
            ->map(fn($dt) => $dt->format('Y-m-d'))
            ->toList();

        // client list for lookup
        $clients = $this->Jobs->Clients
            ->find('list', keyField: 'id', valueField: 'name')
            ->where(['Clients.user_id'=>$userId])
            ->toArray();

        $this->set(compact(
            'jobs',
            'refDate',
            'clients',
            'blockedDates'
        ));
    }

    /**
     * Toggle blocking a day (mark unavailable / available).
     *
     * @param string $date  in "YYYY-MM-DD" format
     */
    public function toggleBlock($date)
    {
        $this->request->allowMethod(['post']);
        $userId = $this->request->getSession()->read('Admin.User.id');
        $blockedTable = $this->fetchTable('BlockedDays');

        // see if this day is already blocked
        $exists = $blockedTable
            ->find()
            ->where(['user_id' => $userId, 'blocked_on' => $date])
            ->first();

        if ($exists) {
            $blockedTable->delete($exists);
            $this->Flash->success("{$date} Marked as available");
        } else {
            $block = $blockedTable->newEntity([
                'user_id'    => $userId,
                'blocked_on' => $date
            ]);
            $blockedTable->save($block);
            $this->Flash->success("{$date} Marked as unavailable");
        }

        // redirect back to the same month view
        return $this->redirect([
        'action' => 'schedule',
        '?'      => ['date' => substr($date, 0, 7) . '-01']
        ]);
    }

    public function revert()
    {
        $this->request->allowMethod(['post']);

        $id = $this->request->getData('id');
        if (!$id) {
            $this->Flash->error(__('Missing job ID.'));
            return $this->redirect($this->referer(['action' => 'list']));
        }

        $job = $this->Jobs->get($id);
        $job->status = 'Upcoming';

        if ($this->Jobs->save($job)) {
            $this->Flash->success(__('The job has been reverted back to upcoming jobs.'));
            $this->request->getSession()->write('JustRevertedJobId', [
                'id' => $job->id,
                'time' => time()
            ]);
            return $this->redirect(['action' => 'index']);
        } else {
            $this->Flash->error(__('The job could not be reverted. Please try again.'));
        }

        return $this->redirect($this->referer(['action' => 'list']));
    }



    public function exportIcs(int $id)
    {
        $this->request->allowMethod(['get']);
        $job = $this->Jobs->get($id, contain: ['Clients']);

        // compute start & end as you already have…
        $start = new FrozenTime($job->dateStartTime);
        if ($job->dateEndTime) {
            $end = new FrozenTime($job->dateEndTime);
        } else {
            $total = (float)$job->duration;
            $hrs   = (int)floor($total);
            $mins  = (int)round(($total - $hrs) * 60);
            $end   = $start->addHours($hrs)->addMinutes($mins);
        }

        // build VEVENT
        $uid         = Text::uuid() . '@yourapp.example';
        $dtstamp     = gmdate('Ymd\THis\Z');
        $dtstart     = $start->format('Ymd\THis\Z');
        $dtend       = $end->format('Ymd\THis\Z');
        $summary     = preg_replace('/[\r\n,]+/', ' ', $job->title);
        $location    = preg_replace('/[\r\n,]+/', ' ', $job->location);
        $description = 'Client: ' . ($job->client->name ?? '—');

        $ics = <<<ICS
    BEGIN:VCALENDAR
    VERSION:2.0
    PRODID:-//YourApp//EN
    BEGIN:VEVENT
    UID:{$uid}
    DTSTAMP:{$dtstamp}
    DTSTART:{$dtstart}
    DTEND:{$dtend}
    SUMMARY:{$summary}
    LOCATION:{$location}
    DESCRIPTION:{$description}
    END:VEVENT
    END:VCALENDAR
    ICS;

        return $this->response
            ->withType('text/calendar')
            ->withStringBody($ics);
    }

    public function calendarFeed(string $token = null)
    {
        // 1) Authenticate: either via session or token
        if ($token) {
            $user = $this->Jobs->Users->findByCalendarToken($token)->firstOrFail();
            $userId = $user->id;
        } else {
            $this->request->getSession()->read('Admin.User') ||
                $this->redirect(['controller'=>'Users','action'=>'login']);
            $userId = $this->request->getSession()->read('Admin.User.id');
        }

        // 2) Pull *future* jobs only
        $now = FrozenTime::now();
        $jobs = $this->Jobs->find()
            ->contain(['Clients'])
            ->where([
                'Jobs.user_id' => $userId,
                'Jobs.dateStartTime >=' => $now
            ])
            ->order(['Jobs.dateStartTime' => 'ASC'])
            ->all();

        // 3) Build the ICS body
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//YourApp//EN',
        ];
        foreach ($jobs as $job) {
            $start = new FrozenTime($job->dateStartTime);
            if ($job->dateEndTime) {
                $end = new FrozenTime($job->dateEndTime);
            } else {
                $dur   = (float)$job->duration;
                $h = (int)floor($dur);
                $m = (int)round(($dur - $h) * 60);
                $end = $start->addHours($h)->addMinutes($m);
            }
            $uid   = Text::uuid() . '@thelanguagedesk.com.au';
            $dtstart = $start->format('Ymd\THis\Z');
            $dtend   = $end->format('Ymd\THis\Z');
            $summary = preg_replace("/[\r\n,]+/", ' ', $job->title);
            $loc     = preg_replace("/[\r\n,]+/", ' ', $job->location);
            $desc    = 'Client: ' . ($job->client->name ?? '—');

            $lines[] = 'BEGIN:VEVENT';
            $lines[] = "UID:{$uid}";
            $lines[] = "DTSTAMP:" . gmdate('Ymd\THis\Z');
            $lines[] = "DTSTART:{$dtstart}";
            $lines[] = "DTEND:{$dtend}";
            $lines[] = "SUMMARY:{$summary}";
            $lines[] = "LOCATION:{$loc}";
            $lines[] = "DESCRIPTION:{$desc}";
            $lines[] = 'END:VEVENT';
        }
        $lines[] = 'END:VCALENDAR';
        $ics = implode("\r\n", $lines) . "\r\n";

        $filename = 'my-jobs-feed.ics';

        // 4) Send as calendar mime‐type
        return $this->response
            ->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->withType('text/calendar')
            ->withStringBody($ics);
    }
}
