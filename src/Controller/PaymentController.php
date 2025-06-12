<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\DateTime;

class PaymentController extends AppController
{
    public function index()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');

        $paymentform = $this->Payment->newEmptyEntity();
        $selectedDate = DateTime::now();

        if ($this->request->is('post')) {
            $dateInput = $this->request->getData("created");
            if ($dateInput) {
                [$year, $month] = explode("-", $dateInput);
                $selectedDate = DateTime::createFromFormat('Y-m', "$year-$month");
            }
        } else {
            if (isset($this->request->getQueryParams()['created'])) {
                $selectedDate = DateTime::createFromFormat('Y-m', $this->request->getQueryParams()['created']);
            }
        }

        $year = $selectedDate->format('Y');
        $month = $selectedDate->format('m');

        $jobsTable = $this->fetchTable("Jobs");

        $completedJobs = $jobsTable->find()
            ->where([
                'user_id' => $userId,
                'status' => 'Completed',
                'YEAR(dateStartTime)' => $year,
                'MONTH(dateStartTime)' => $month
            ])
            ->all();

        $query = $jobsTable->find()
            ->where([
                'user_id' => $userId,
                'paymentStatus !='   => 'Cancelled without pay',
                'status !=' => 'Upcoming',
                'YEAR(dateStartTime)' => $year,
                'MONTH(dateStartTime)' => $month
            ])
            ->orderBy(['dateStartTime' => 'ASC']);

        $allJobs = $query->all();

        $this->paginate = [
            'limit' => 5,
            'order' => ['dateStartTime' => 'ASC']
        ];
        $payment = $this->paginate($query);

        $pendingJobs = $jobsTable->find()
            ->where([
                'user_id' => $userId,
                'status IN' => ['Upcoming', 'pending', 'Pending'],
                'YEAR(dateStartTime)' => $year,
                'MONTH(dateStartTime)' => $month
            ])
            ->all();

        $cancelJobs = $jobsTable->find()
            ->where([
                'user_id' => $userId,
                'status' => 'Cancelled',
                'paymentStatus' => "Cancelled with pay",
                'YEAR(dateStartTime)' => $year,
                'MONTH(dateStartTime)' => $month
            ])
            ->all();

        $targetRecord = $this->fetchTable('Target')->find()
            ->where([
                'user_id' => $userId,
                'type' => 'monthly',
                'month' => $selectedDate->format('Y-m-01')
            ])
            ->first();

        $targetIncome = $targetRecord->target ?? 0;

        $totalEarned = array_reduce($allJobs->toArray(), function ($sum, $job) {
            if ($job->title === 'Translation') {
                return $sum + $job->estimate;
            }
    
            return $sum + ($job->rate * $job->duration);
        }, 0);
        $prevDate = (clone $selectedDate)->modify('-1 month');

        $prevEarned = $jobsTable->find()
            ->select(['total' => 'SUM(rate * duration)'])
            ->where([
                'user_id' => $userId,
                'status !=' => 'Completed',
                'YEAR(dateStartTime)' => $prevDate->format('Y'),
                'MONTH(dateStartTime)' => $prevDate->format('m')
            ])
            ->first()
            ->total ?? 0;

        $progress = $targetIncome > 0 ? min(100, ($totalEarned / $targetIncome) * 100) : 0;

        $session = $this->request->getSession();
        $monthKey = 'monthlyTargetPopupCount_' . $selectedDate->format('Y-m');
        $monthlyCount = $session->read($monthKey) ?? 0;
        $showMonthlyTargetPopup = false;

        if ($progress >= 100 && $monthlyCount < 2) {
            $showMonthlyTargetPopup = true;
            $session->write($monthKey, $monthlyCount + 1);
        }

        $totalEstimate = 0;
        foreach ($allJobs as $job) {
            $totalEstimate += $job->rate * $job->duration;
        }

        $clients = $this->fetchTable('Clients')->find('list')->toArray();

        $this->set(compact(
            'targetIncome',
            'totalEarned',
            'progress',
            'payment',
            'prevEarned',
            'paymentform',
            'selectedDate',
            'clients',
            'completedJobs',
            "cancelJobs",
            'pendingJobs',
            'totalEstimate',
            'showMonthlyTargetPopup'
        ));
    }

    public function setTarget()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $this->request->allowMethod(['post']);
        $data = $this->request->getData();

        $month = $data['month'] ?? null;
        $targetValue = $data['target'] ?? null;
        $type = $data['type'] ?? 'monthly';

        if (!$month || !is_numeric($targetValue) || $targetValue < 0) {
            $this->Flash->error('Invalid target input.');
            return $this->redirect(['action' => 'index']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $targetTable = $this->fetchTable('Target');

        $existing = $targetTable->find()
            ->where(['type' => $type, 'month' => $month, 'user_id' => $userId])
            ->first();

        if ($existing) {
            $target = $targetTable->patchEntity($existing, [
                'user_id' => $userId,
                'target' => $targetValue,
                'type' => $type,
            ]);
        } else {
            $target = $targetTable->newEntity([
                'user_id' => $userId,
                'month' => $month,
                'target' => $targetValue,
                'type' => $type
            ]);
        }

        if ($targetTable->save($target)) {
            $this->Flash->success("Target for " . (new \DateTime($month))->format('F Y') . " has been saved.");
        } else {
            $this->Flash->error('Failed to save target.');
        }

        return $this->redirect(['action' => 'index', '?' => ['created' => date('Y-m', strtotime($month))]]);
    }




/**
     * View method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
//    public function view($id = null)
//    {
//        $payment = $this->Payment->get($id, contain: ['Users']);
//        $this->set(compact('payment'));
//    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
//    public function add()
//    {
//        $payment = $this->Payment->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $payment = $this->Payment->patchEntity($payment, $this->request->getData());
//            if ($this->Payment->save($payment)) {
//                $this->Flash->success(__('The payment has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The payment could not be saved. Please, try again.'));
//        }
//        $users = $this->Payment->Users->find('list', limit: 200)->all();
//        $this->set(compact('payment', 'users'));
//    }

    /**
     * Edit method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
//    public function edit($id = null)
//    {
//        $payment = $this->Payment->get($id, contain: []);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $payment = $this->Payment->patchEntity($payment, $this->request->getData());
//            if ($this->Payment->save($payment)) {
//                $this->Flash->success(__('The payment has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The payment could not be saved. Please, try again.'));
//        }
//        $users = $this->Payment->Users->find('list', limit: 200)->all();
//        $this->set(compact('payment', 'users'));
//    }

    /**
     * Delete method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $payment = $this->Payment->get($id);
//        if ($this->Payment->delete($payment)) {
//            $this->Flash->success(__('The payment has been deleted.'));
//        } else {
//            $this->Flash->error(__('The payment could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }
}
