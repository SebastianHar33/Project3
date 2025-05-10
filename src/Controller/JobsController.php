<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\FrozenTime;
use Cake\I18n\DateTime;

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
        $queryParams = $this->request->getQueryParams(); // ← renamed here
    
        $conditions = [
            'Jobs.status !=' => 'Completed',
            'Jobs.user_id'   => $userId,
            "Jobs.paymentStatus IS" => NULL
        ];
       
        if (!empty($queryParams['month'])) {
            $monthStart = new \DateTime($queryParams['month'] . '-01');
            $monthEnd   = clone $monthStart;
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
        // now this will actually fire:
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
            $conditions['Jobs.rate >='] = $queryParams['pay_min'];
        }
        if (!empty($queryParams['pay_max'])) {
            $conditions['Jobs.rate <='] = $queryParams['pay_max'];
        }
    
        $jobsQuery = $this->Jobs->find()
            ->contain(['Clients'])
            ->where($conditions);
    
        $jobs = $this->paginate($jobsQuery);
    
        $allJobs = $this->Jobs->find()
            ->contain(['Clients'])
            ->where($conditions)
            ->orderBy(['dateStartTime' => 'ASC'])
            ->toArray();
    
        $clients = $this->Jobs->Clients
            ->find('list', ['keyField' => 'id', 'valueField' => 'name'])
            ->where(['user_id' => $userId])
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
    
            $job->type_class = ($job->client->type ?? '') === 'Agency' ? 'primary' : 'warning';
        }
    }    

    public function list()
    {
        $userId = $this->request->getSession()->read('Admin.User.id');
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        if ($this->request->is('post')) {
            $paymentStatus = $this->request->getData("paymentStatus");

            if($paymentStatus == "all"){
                $conditions = [
                    'Jobs.user_id' => $userId
                ];
            }else{
                $conditions = [
                    'Jobs.user_id' => $userId,
                    'paymentStatus' => $paymentStatus
                ];
            }
            $jobs = $this->Jobs->find()
            ->contain(['Clients'])
            ->where($conditions)
            ->orderBy(['Jobs.dateStartTime' => 'DESC'])
            ->all();
        }else{
            $jobs = $this->Jobs->find()
            ->contain(['Clients'])
            ->where([
                'Jobs.user_id' => $userId])
            ->orderBy(['Jobs.dateStartTime' => 'DESC'])
            ->all();
        }
       
       
        
        $allJobs = $this->Jobs->find()
            ->where(['user_id' => $userId])
            ->toArray();
        $clients = $this->Jobs->Clients->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('jobs','allJobs', 'clients'));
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
    }

    public function add()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $job = $this->Jobs->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $hours = isset($data['duration_hours']) && $data['duration_hours'] !== '' ? (int)$data['duration_hours'] : 0;
            $minutes = isset($data['duration_minutes']) && $data['duration_minutes'] !== '' ? (int)$data['duration_minutes'] : 0;

            $data['duration'] = $hours + ($minutes / 60);
            unset($data['duration_hours'], $data['duration_minutes']);

            $data['user_id'] = $this->request->getSession()->read('Admin.User.id');

            $job = $this->Jobs->patchEntity($job, $data);

            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been saved.'));
                $this->request->getSession()->write('JustAddedJobId', [
                    'id' => $job->id,
                    'time' => time()
                ]);
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The job could not be saved. Please, try again.'));
        }

        $clients = $this->Jobs->Clients->find('list')->toArray();
        $this->set(compact('job', 'clients'));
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
        'paymentStatus'      => ($type === 'with_pay' ? 'cancelled_with_pay' : 'cancelled_no_pay'),
        'cancel_type' => $type,
    ]);

    
    if ($this->Jobs->save($job)) {
        $this->Flash->success('jobs have been cancelled：' . ($type === 'with_pay' ? 'with pay' : 'without pay'));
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

            $hours = isset($data['duration_hours']) && $data['duration_hours'] !== '' ? (int)$data['duration_hours'] : 0;
            $minutes = isset($data['duration_minutes']) && $data['duration_minutes'] !== '' ? (int)$data['duration_minutes'] : 0;
            $totalDuration = $hours + ($minutes / 60);

            if ($totalDuration <= 0) {
                $this->Flash->error(__('Please enter a valid job duration.'));
                return $this->redirect($this->referer());
            }

            $data['duration'] = $totalDuration;
            unset($data['duration_hours'], $data['duration_minutes']);

            $job = $this->Jobs->patchEntity($job, $data);

            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been updated.'));
                return $this->redirect($this->referer() ?: ['action' => 'index']);
            }
            $this->Flash->error(__('The job could not be updated. Please try again.'));
        }

        $clients = $this->Jobs->Clients->find('list')->all()->toArray();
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
    /*
    public function schedule()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        // 1) Treat refDate as the 1st of the month by default
        $refDate   = $this->request->getQuery('date') ?: date('Y-m-01');
        $monthDate = new FrozenTime($refDate);
        $monthStart = $monthDate->startOfMonth();
        $monthEnd   = $monthDate->endOfMonth();

        // 2) Find the Monday on or before the 1st, and the Sunday on or after the last
        $weekdayStart   = (int)$monthStart->format('N');   // 1=Mon … 7=Sun
        $firstGridDay   = (clone $monthStart)->subDays($weekdayStart - 1);

        $weekdayEnd     = (int)$monthEnd->format('N');
        $lastGridDay    = (clone $monthEnd)->addDays(7 - $weekdayEnd);

        // 3) Fetch all jobs overlapping that full span
        $userId = $this->request->getSession()->read('Admin.User.id');
        $jobs = $this->Jobs->find()
            ->contain(['Clients'])
            ->where([
                'Jobs.user_id'                 => $userId,
                'Jobs.dateStartTime <='        => $lastGridDay->format('Y-m-d 23:59:59'),
                'OR' => [
                    ['Jobs.dateEndTime >='    => $firstGridDay->format('Y-m-d 00:00:00')],
                    ['Jobs.dateEndTime IS'    => null],
                ]
            ])
            ->order(['Jobs.dateStartTime' => 'ASC'])
            ->all();

        $clients = $this->Jobs->Clients
            ->find('list', [
              'keyField' => 'id',
              'valueField' => 'name'
            ])
            ->where(['Clients.user_id' => $userId])
            ->toArray();
        
        $this->set(compact('jobs', 'refDate', 'clients'));
    }
    */

    public function revert($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $this->request->allowMethod(['post']);
        $job = $this->Jobs->get($id);

        if ($job->user_id !== $userId) {
            $this->Flash->error(__('You are not authorized to revert this job.'));
            return $this->redirect(['action' => 'index']);
        }

        $job->status = 'upcoming';

        if ($this->Jobs->save($job)) {
            $this->Flash->success(__('The job has been reverted back to upcoming jobs .'));
            $this->request->getSession()->write('JustRevertedJobId', [
                'id' => $job->id,
                'time' => time()
            ]);
            return $this->redirect(['action' => 'index']);
        } else {
            $this->Flash->error(__('The job could not be reverted. Please, try again.'));
        }

        return $this->redirect($this->referer(['action' => 'completed']));
    }
}
