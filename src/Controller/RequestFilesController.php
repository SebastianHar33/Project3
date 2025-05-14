<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * RequestFiles Controller
 *
 * @property \App\Model\Table\RequestFilesTable $RequestFiles
 */
class RequestFilesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->RequestFiles->find()
            ->contain(['Requests']);
        $requestFiles = $this->paginate($query);

        $this->set(compact('requestFiles'));
    }

    /**
     * View method
     *
     * @param string|null $id Request File id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $requestFile = $this->RequestFiles->get($id, contain: ['Requests']);
        $this->set(compact('requestFile'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $requestFile = $this->RequestFiles->newEmptyEntity();
        if ($this->request->is('post')) {
            $requestFile = $this->RequestFiles->patchEntity($requestFile, $this->request->getData());
            if ($this->RequestFiles->save($requestFile)) {
                $this->Flash->success(__('The request file has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request file could not be saved. Please, try again.'));
        }
        $requests = $this->RequestFiles->Requests->find('list', limit: 200)->all();
        $this->set(compact('requestFile', 'requests'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Request File id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $requestFile = $this->RequestFiles->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $requestFile = $this->RequestFiles->patchEntity($requestFile, $this->request->getData());
            if ($this->RequestFiles->save($requestFile)) {
                $this->Flash->success(__('The request file has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request file could not be saved. Please, try again.'));
        }
        $requests = $this->RequestFiles->Requests->find('list', limit: 200)->all();
        $this->set(compact('requestFile', 'requests'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Request File id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $requestFile = $this->RequestFiles->get($id);
        if ($this->RequestFiles->delete($requestFile)) {
            $this->Flash->success(__('The request file has been deleted.'));
        } else {
            $this->Flash->error(__('The request file could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
