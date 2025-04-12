<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\I18n\DateTime;

class DashboardController extends AppController
{
    public function index()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $userId = $this->request->getSession()->read('Admin.User.id');

        $this->viewBuilder()->setLayout('default');

        $jobsTable = $this->fetchTable('Jobs');
        $clientsTable = $this->fetchTable('Clients');
        $targetsTable = $this->fetchTable('Target');

        $clients = $clientsTable->find('list', keyField: 'id', valueField: 'name')->where(['user_id' => $userId])->toArray();

        //$now = new DateTime('2025-04-01');

        $now = DateTime::now();

        $startOfDay = (clone $now)->setTime(0, 0, 0);
        $endOfDay = (clone $now)->setTime(23, 59, 59);

        $today = $now->format('Y-m-d');

        $dailyTargetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $today, 'type' => 'daily'])
            ->first();

        $dailyTarget = $dailyTargetEntity->target ?? 1000;


        $dailyEarned = $jobsTable->find()
            ->select(['total' => 'SUM(rate * duration)'])
            ->where(['user_id' => $userId])
            ->where([
                'OR' => [['status IS' => null], ['status !=' => 'Completed']],
                'dateStartTime >=' => $startOfDay,
                'dateStartTime <=' => $endOfDay
            ])
            ->first()
            ->total ?? 0;

        $dailyProgress = $dailyTarget > 0 ? ($dailyEarned / $dailyTarget) * 100 : 0;
        $dailyProgress = min($dailyProgress, 100);


        $startOfMonth = (clone $now)->modify('first day of this month')->setTime(0, 0, 0);
        $endOfMonth = (clone $now)->modify('last day of this month')->setTime(23, 59, 59);
              
        $targetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $startOfMonth->format('Y-m-d')])
            ->first();

        $targetIncome = $targetEntity->target ?? 2000;

        $totalEarned = $jobsTable->find()
            ->select(['total' => 'SUM(rate * duration)'])
            ->where(['user_id' => $userId])
            ->where([
                //'OR' => [['status IS' => null], ['status !=' => 'Completed']],
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->first()
            ->total ?? 0;


        $progress = $targetIncome > 0 ? ($totalEarned / $targetIncome) * 100 : 0;
        $progress = min($progress, 100);

        $pendingCount = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where([
                'status IS NULL OR status !=' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->count();


        $completedCount = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where(['status' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->count();

        $latestPendingJobs = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where(['status IS NULL OR status !=' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        $latestCompletedJobs = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where(['status' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        $this->set(compact(
            'pendingCount',
            'completedCount',
            'latestPendingJobs',
            'latestCompletedJobs',
            'totalEarned',
            'targetIncome',
            'progress',
            'clients',
            'dailyTarget',
            'dailyEarned',
            'dailyProgress',
            'now'
        ));


    }

    public function setTarget()
    {
        $this->request->allowMethod(['post']);
        $targetsTable = $this->fetchTable('Target');

        $monthDate = DateTime::now()->modify('first day of this month')->format('Y-m-d');
        $target = $this->request->getData('target');
        $userId = $this->request->getSession()->read('Admin.User.id');

        $targetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $monthDate])
            ->first();

        if (!$targetEntity) {
            $targetEntity = $targetsTable->newEntity(['month' => $monthDate]);
        }

        $target['user_id'] = $userId;
        $targetEntity->target = $target;

        if ($targetsTable->save($targetEntity)) {
            $this->Flash->success(__('Monthly target saved.'));
        } else {
            $this->Flash->error(__('Unable to save monthly target.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function setDailyTarget()
    {
        $this->request->allowMethod(['post']);
        $targetsTable = $this->fetchTable('Target');
        $userId = $this->request->getSession()->read('Admin.User.id');
        $today = DateTime::now()->format('Y-m-d');
        $newTarget = $this->request->getData('dailyTarget');

        $targetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $today, 'type' => 'daily'])
            ->first();

        if (!$targetEntity) {
            $targetEntity = $targetsTable->newEntity([
                'month' => $today,
            ]);
        }


        $targetEntity->user_id = $userId;
        $targetEntity->type = 'daily';
        $targetEntity->target = $newTarget;

        if ($targetsTable->save($targetEntity)) {
            $this->Flash->success(__('Daily target saved.'));
        } else {
            $this->Flash->error(__('Unable to save daily target.'));
        }

        return $this->redirect(['action' => 'index']);
    }

}
