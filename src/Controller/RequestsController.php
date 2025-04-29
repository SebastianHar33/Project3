<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Requests Controller
 *
 * @property \App\Model\Table\RequestsTable $Requests
 */
class RequestsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->viewBuilder()->setLayout('landing');

        $query = $this->Requests->find();
        $requests = $this->paginate($query);

        $this->set(compact('requests'));
    }

    /**
     * View method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('landing');

        $request = $this->Requests->get($id, contain: []);
        $this->set(compact('request'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('landing');

        $request = $this->Requests->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['reference'] = $this->generateReferenceNumber();

            $request = $this->Requests->patchEntity($request, $data);
            if ($this->Requests->save($request)) {
                $this->Flash->success(__('The request has been saved.'));

                return $this->redirect(['action' => 'success', '?' => ['reference' => $request->reference]]);
            }
            $this->Flash->error(__('The request could not be saved. Please, try again.'));
        }
        $this->set(compact('request'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('landing');

        $request = $this->Requests->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $request = $this->Requests->patchEntity($request, $this->request->getData());
            if ($this->Requests->save($request)) {
                $this->Flash->success(__('The request has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request could not be saved. Please, try again.'));
        }
        $this->set(compact('request'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {

        $this->request->allowMethod(['post', 'delete']);
        $request = $this->Requests->get($id);
        if ($this->Requests->delete($request)) {
            $this->Flash->success(__('The request has been deleted.'));
        } else {
            $this->Flash->error(__('The request could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    private function generateReferenceNumber()
    {
        $randomNum = str_pad((string)rand(0, 999), 3, '0', STR_PAD_LEFT);
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $letter1 = $alphabet[rand(0, 25)];
        $letter2 = $alphabet[rand(0, 25)];
        $letter3 = $alphabet[rand(0, 25)];

        return $letter1 . $letter2 . $letter3 . '-' . $randomNum;
    }

    public function success()
    {
        $this->viewBuilder()->setLayout('landing');

        $reference = $this->request->getQuery('reference');

        $this->set(compact('reference'));
    }

}

