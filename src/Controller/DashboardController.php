<?php


namespace App\Controller;


use App\Controller\AppController;

/**
 * Dashboard Controller
 *
 * @property \App\Model\Table\JobsTable $Jobs
 */

class DashboardController extends AppController
{
    public function index()
    {
        $this->viewBuilder()->setLayout('default');

        $jobsTable = $this->fetchTable('Jobs');

        // Fetch pending and completed jobs count
        $pendingCount = $jobsTable->find()->where(['status' => 'pending'])->count();
        $completedCount = $jobsTable->find()->where(['status' => 'completed'])->count();

        // Fetch latest pending jobs
        $latestPendingJobs = $jobsTable->find()
            ->where(['status' => 'pending'])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        // Fetch latest completed jobs
        $latestCompletedJobs = $jobsTable->find()
            ->where(['status' => 'completed'])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        $this->set(compact('pendingCount', 'completedCount', 'latestPendingJobs', 'latestCompletedJobs'));
    }
}
