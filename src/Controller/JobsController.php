<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\DateTime;

/**
 * Jobs Controller
 *
 * @property \App\Model\Table\JobsTable $Jobs
 */
class JobsController extends AppController
{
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

        $query = $this->Jobs->find()
            ->contain(['Clients']);
        $jobs = $this->paginate($query);
        $allJobs = $this->Jobs
            ->find()
            ->orderBy(['dateStartTime' => 'ASC'])
            ->toArray();
        $clients = $this->Jobs->Clients->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('jobs', 'allJobs', 'clients'));


        foreach ($allJobs as $job) {
            $startTime = new DateTime($job->dateStartTime);
            $job->status_label = $startTime->isPast() ? 'Past' : 'Upcoming';
            $job->status_class = $job->status_label === 'Upcoming' ? 'success' : 'secondary';

            $job->type_class = $job->type === 'Client' ? 'primary' : 'warning';
        }

    }
    public function list()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $query = $this->Jobs->find()
            ->contain(['Clients']);

        $this->paginate = [
            'limit' => 5,
            'order' => ['dateStartTime' => 'ASC']
        ];

        $jobs = $this->paginate($this->Jobs->find()->where(['status' => 'Completed']));


        $allJobs = $this->Jobs->find()->toArray();
        $clients = $this->Jobs->Clients->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('jobs', 'allJobs', 'clients'));
    }

    /**
     * View method
     *
     * @param string|null $id Job id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $job = $this->Jobs->get($id, contain: ['Clients']);
        $this->set(compact('job'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
//    public function add()
//    {
//        if (!$this->request->getSession()->read('Admin.User')) {
//            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
//        }
//
//        $job = $this->Jobs->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $job = $this->Jobs->patchEntity($job, $this->request->getData());
//            if ($this->Jobs->save($job)) {
//                return $this->redirect(['action' => 'index']);
//            }
//        }
//        $clients = $this->Jobs->Clients->find('list', limit: 200)->all();
//        $this->set(compact('job', 'clients'));
//    }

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

        $job = $this->Jobs->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $job = $this->Jobs->patchEntity($job, $this->request->getData());
            if ($this->Jobs->save($job)) {
                $this->Flash->success(__('The job has been updated.'));

                return $this->redirect(['action' => 'list']);
            }
            $this->Flash->error(__('The job could not be updated. Please try again.'));

        }
        $clients = $this->Jobs->Clients->find('list', limit: 200)->all();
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



}
