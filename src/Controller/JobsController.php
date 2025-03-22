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
        $query = $this->Jobs->find()
            ->contain(['Agencies']);
        $jobs = $this->paginate($query);
        $allJobs = $this->Jobs
            ->find()
            ->orderBy(['dateStartTime' => 'ASC'])
            ->toArray();
        $agencies = $this->Jobs->Agencies->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('jobs', 'allJobs', 'agencies'));


        foreach ($allJobs as $job) {
            $startTime = new DateTime($job->dateStartTime);
            $job->status_label = $startTime->isPast() ? 'Past' : 'Upcoming';
            $job->status_class = $job->status_label === 'Upcoming' ? 'success' : 'secondary';

            $job->type_class = $job->type === 'Agency' ? 'primary' : 'warning';
        }

    }
    public function list()
    {
        $query = $this->Jobs->find()
            ->contain(['Agencies']);

        $this->paginate = [
            'limit' => 5,
            'order' => ['dateStartTime' => 'ASC']
        ];

        $jobs = $this->paginate($this->Jobs->find()->where(['status' => 'Completed']));


        $allJobs = $this->Jobs->find()->toArray();
        $agencies = $this->Jobs->Agencies->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('jobs', 'allJobs', 'agencies'));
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
        $job = $this->Jobs->get($id, contain: ['Agencies']);
        $this->set(compact('job'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $job = $this->Jobs->newEmptyEntity();
        if ($this->request->is('post')) {
            $job = $this->Jobs->patchEntity($job, $this->request->getData());
            if ($this->Jobs->save($job)) {
                return $this->redirect(['action' => 'index']);
            }
        }
        $agencies = $this->Jobs->Agencies->find('list', limit: 200)->all();
        $this->set(compact('job', 'agencies'));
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
        $job = $this->Jobs->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $job = $this->Jobs->patchEntity($job, $this->request->getData());
            if ($this->Jobs->save($job)) {

                return $this->redirect(['action' => 'list']);
            }
        }
        $agencies = $this->Jobs->Agencies->find('list', limit: 200)->all();
        $this->set(compact('job', 'agencies'));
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
        $this->request->allowMethod(['post', 'delete']);
        $job = $this->Jobs->get($id);
        if ($this->Jobs->delete($job)) {
            //include flash

        } else {
            //include flash

        }

        return $this->redirect(['action' => 'list']);
    }
    public function markCompleted($id = null)
    {
        $this->request->allowMethod(['post']);
        $job = $this->Jobs->get($id);
        $job->status = 'Completed';
        if ($this->Jobs->save($job)) {
            //include flash
        } else {
            //include flash
        }
        return $this->redirect(['action' => 'index']);
    }

    public function updatePaymentStatus()
    {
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
            //include flash
        } else {
            //include flash
        }

        return $this->redirect(['action' => 'index']);
    }



}
