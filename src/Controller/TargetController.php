<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Target Controller
 *
 * @property \App\Model\Table\TargetTable $Target
 */
class TargetController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
//    public function index()
//    {
//        $query = $this->Target->find();
//        $target = $this->paginate($query);
//
//        $this->set(compact('target'));
//    }

    /**
     * View method
     *
     * @param string|null $id Target id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
//    public function view($id = null)
//    {
//        $target = $this->Target->get($id, contain: []);
//        $this->set(compact('target'));
//    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
//    public function add()
//    {
//        $target = $this->Target->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $target = $this->Target->patchEntity($target, $this->request->getData());
//            if ($this->Target->save($target)) {
//                $this->Flash->success(__('The target has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The target could not be saved. Please, try again.'));
//        }
//        $this->set(compact('target'));
//    }

    /**
     * Edit method
     *
     * @param string|null $id Target id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
//    public function edit($id = null)
//    {
//        $target = $this->Target->get($id, contain: []);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $target = $this->Target->patchEntity($target, $this->request->getData());
//            if ($this->Target->save($target)) {
//                $this->Flash->success(__('The target has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The target could not be saved. Please, try again.'));
//        }
//        $this->set(compact('target'));
//    }

    /**
     * Delete method
     *
     * @param string|null $id Target id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $target = $this->Target->get($id);
//        if ($this->Target->delete($target)) {
//            $this->Flash->success(__('The target has been deleted.'));
//        } else {
//            $this->Flash->error(__('The target could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }
}
