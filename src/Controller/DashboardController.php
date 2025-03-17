<?php


namespace App\Controller;


use Cake\View\View;

/**
 * @property \App\Model\Table\JobsTable $Jobs
 */
class DashboardController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('Jobs'); // Load the Jobs model
    }
    public function index()
    {
        $this->viewBuilder()->setLayout('default');

        // Ensure the model is loaded before using it
        if (!$this->Jobs) {
            throw new \Exception("Jobs model not loaded!");
        }

        // Fetch pending and completed jobs count
        $pendingCount = $this->Jobs->find()->where(['status' => 'pending'])->count();
        $completedCount = $this->Jobs->find()->where(['status' => 'completed'])->count();

        // Fetch latest pending jobs
        $latestPendingJobs = $this->Jobs->find()
            ->where(['status' => 'pending'])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        // Fetch latest completed jobs
        $latestCompletedJobs = $this->Jobs->find()
            ->where(['status' => 'completed'])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        $this->set(compact('pendingCount', 'completedCount', 'latestPendingJobs', 'latestCompletedJobs'));

    }
}
