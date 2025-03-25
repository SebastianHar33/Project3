<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Payment Controller
 *
 * @property \App\Model\Table\PaymentTable $Payment
 */
class PaymentController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $paymentform = $this->Payment->newEmptyEntity();
        $payment = array();
        $queryData = array('status' => 'completed');
        if ($this->request->is('post')) {
            $date = $this->request->getData("created");
            if($date){
                list($year, $month) = explode("-", $date);
                $queryData = [
                    'status' => 'completed',
                    'YEAR(dateStartTime)' => $year,
                    'MONTH(dateStartTime)' => $month,
                ];
                $payment = $this->fetchTable("Jobs")->find()->where([
                    'YEAR(dateStartTime)' => $year,
                    'MONTH(dateStartTime)' => $month,
                ])->all();
            }
        }
        $targetIncome = 2000; // Default, replace with DB fetch if needed
        $totalEarned = $this->fetchTable("Jobs")->find()



        ->select(['total' => 'SUM(rate * duration)'])
        ->where($queryData)
        ->first()
        ->total ?? 0;
      
        $progress = $targetIncome > 0 ? ($totalEarned / $targetIncome) * 100 : 0;
        $progress = min($progress, 100); // Ensure it doesn't exceed 100%
        //$payment = $this->fetchTable("Jobs")->find()->all();
      
        $this->set(compact('targetIncome','totalEarned','progress','payment', "paymentform"));
    }

    /**
     * View method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $payment = $this->Payment->get($id, contain: ['Users']);
        $this->set(compact('payment'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $payment = $this->Payment->newEmptyEntity();
        if ($this->request->is('post')) {
            $payment = $this->Payment->patchEntity($payment, $this->request->getData());
            if ($this->Payment->save($payment)) {
                $this->Flash->success(__('The payment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The payment could not be saved. Please, try again.'));
        }
        $users = $this->Payment->Users->find('list', limit: 200)->all();
        $this->set(compact('payment', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $payment = $this->Payment->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $payment = $this->Payment->patchEntity($payment, $this->request->getData());
            if ($this->Payment->save($payment)) {
                $this->Flash->success(__('The payment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The payment could not be saved. Please, try again.'));
        }
        $users = $this->Payment->Users->find('list', limit: 200)->all();
        $this->set(compact('payment', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $payment = $this->Payment->get($id);
        if ($this->Payment->delete($payment)) {
            $this->Flash->success(__('The payment has been deleted.'));
        } else {
            $this->Flash->error(__('The payment could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
