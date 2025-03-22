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
            ->where(['status !=' => 'completed'])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        // Fetch latest completed jobs
        $latestCompletedJobs = $jobsTable->find()
            ->where(['status' => 'completed'])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        // Retrieve target income (User-defined or default)
        $targetIncome = 2000; // Default, replace with DB fetch if needed

        // Calculate total earned amount (sum of rate * duration)
        $totalEarned = $jobsTable->find()
            ->select(['total' => 'SUM(rate * duration)'])
            ->where(['status' => 'completed'])
            ->first()
            ->total ?? 0;

        // Calculate progress percentage
        $progress = $targetIncome > 0 ? ($totalEarned / $targetIncome) * 100 : 0;
        $progress = min($progress, 100); // Ensure it doesn't exceed 100%

        $this->set(compact('pendingCount', 'completedCount', 'latestPendingJobs', 'latestCompletedJobs', 'totalEarned', 'targetIncome', 'progress'));
    }
}

