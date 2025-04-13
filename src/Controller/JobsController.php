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

        $queryParams = $this->request->getQueryParams();
        $conditions = ['Jobs.status !=' => 'Completed'];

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
            $conditions['Jobs.rate >='] = $queryParams['pay_min'];
        }
        if (!empty($queryParams['pay_max'])) {
            $conditions['Jobs.rate <='] = $queryParams['pay_max'];
        }
        
        // Ensure we contain the Clients association so that the client type is available.
        $query = $this->Jobs->find()->contain(['Clients']);
        $jobs = $this->paginate($query);
        
        // Apply conditions and order for allJobs.
        $allJobs = $this->Jobs->find()
            ->where($conditions)
            ->contain(['Clients'])
            ->orderBy(['dateStartTime' => 'ASC'])
            ->toArray();
        
        $clients = $this->Jobs->Clients->find('list', ['keyField' => 'id', 'valueField' => 'name'])->toArray();

        $justRevertedId = $this->request->getSession()->read('JustRevertedJobId');
        $this->request->getSession()->delete('JustRevertedJobId');
        $justAddedId = $this->request->getSession()->read('JustAddedJobId');
        $this->request->getSession()->delete('JustAddedJobId');

        $this->set(compact('jobs', 'allJobs', 'clients', 'justRevertedId', 'justAddedId'));

        // Loop through each job to set additional display properties.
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
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $query = $this->Jobs->find()->contain(['Clients']);

        $this->paginate = [
            'limit' => 10,
            'order' => ['dateStartTime' => 'ASC']
        ];

        $jobs = $this->paginate($this->Jobs->find()->where(['status' => 'Completed'])->contain(['Clients']));

        $allJobs = $this->Jobs->find()->toArray();
        $clients = $this->Jobs->Clients->find('list', ['keyField' => 'id', 'valueField' => 'name'])->toArray();

        $this->set(compact('jobs', 'allJobs', 'clients'));
    }

    public function view($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $job = $this->Jobs->get($id, ['contain' => ['Clients']]);
        $this->set(compact('job'));
    }

    public function add()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $job = $this->Jobs->newEmptyEntity();
        if ($this->request->is('post')) {
            $job = $this->Jobs->patchEntity($job, $this->request->getData());
            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been saved.'));
                $this->request->getSession()->write('JustAddedJobId', $job->id);
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The job could not be saved. Please, try again.'));
        }

        $clients = $this->Jobs->Clients->find('list')->toArray();
        $this->set(compact('job', 'clients'));
    }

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
            $job = $this->Jobs->patchEntity($job, $this->request->getData());
            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been updated.'));
                return $this->redirect($this->referer() ?: ['action' => 'index']);
            }
            $this->Flash->error(__('The job could not be updated. Please try again.'));
        }

        $clients = $this->Jobs->Clients->find('list')->all()->toArray();
        $this->set(compact('job', 'clients'));
    }

    public function delete($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $this->request->allowMethod(['post', 'delete']);
        $job = $this->Jobs->get($id);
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
        $this->request->allowMethod(['post']);
        $job = $this->Jobs->get($id);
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
        $this->request->allowMethod(['post']);
        $jobId = $this->request->getData('job_id');
        $newPaymentStatus = $this->request->getData('paymentStatus');
        if (empty($jobId)) {
            $this->Flash->error(__('Error: No job ID received.'));
            return $this->redirect(['action' => 'index']);
        }
        $job = $this->Jobs->get($jobId);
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
        // Use a date from query string or default to today.
        $refDate = $this->request->getQuery('date') ?: date('Y-m-d');
        $date = new FrozenTime($refDate);
        // Calculate start of week (Monday) and end of week (Sunday)
        $dayOfWeek = (int)$date->format('N'); // 1 (Monday) to 7 (Sunday)
        $startOfWeek = clone $date;
        $startOfWeek->subDays($dayOfWeek - 1);
        $endOfWeek = clone $startOfWeek;
        $endOfWeek->addDays(6);
        // Fetch jobs overlapping this week.
        $jobs = $this->Jobs->find()
            ->where([
                'dateStartTime <=' => $endOfWeek->format('Y-m-d 23:59:59'),
                'dateEndTime >=' => $startOfWeek->format('Y-m-d 00:00:00')
            ])
            ->all();
        $this->set(compact('jobs', 'startOfWeek', 'endOfWeek', 'refDate'));
    }
        
    public function revert($id = null)
    {
        $this->request->allowMethod(['post']);
        $job = $this->Jobs->get($id);
        $job->status = 'Pending';

        if ($this->Jobs->save($job)) {
            $this->Flash->success(__('The job has been reverted to pending.'));
            $this->request->getSession()->write('JustRevertedJobId', $job->id);
            return $this->redirect(['action' => 'index']);
        } else {
            $this->Flash->error(__('The job could not be reverted. Please, try again.'));
        }

        return $this->redirect($this->referer(['action' => 'completed']));
    }

}