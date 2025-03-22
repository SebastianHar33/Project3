<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\MethodNotAllowedException;

/**
 * Agencies Controller
 *
 * @property \App\Model\Table\AgenciesTable $Agencies
 */
class AgenciesController extends AppController
{
    protected array $paginate = [
        'limit' => 10,
        'order' => [
            'Agencies.created' => 'desc'
        ]
    ];    

    public function index()
    {
        $query = $this->Agencies->find();

        $search = $this->request->getQuery('search');

        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Agencies.name LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $agencies = $this->paginate($query);
        $this->set(compact('agencies'));
    }

    public function view($id = null)
    {
        $agency = $this->Agencies->get($id, contain: ['Jobs']);
        $this->set(compact('agency'));
    }

    public function add()
    {
        $agency = $this->Agencies->newEmptyEntity();
    
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $confirm = $data['confirm_duplicate'] ?? false;
    
            // Get all duplicates that match any of the fields
            $duplicates = $this->Agencies->find()
                ->where([
                    'OR' => [
                        'name' => $data['name'] ?? '',
                        'email' => $data['email'] ?? '',
                        'phone' => $data['phone'] ?? ''
                    ]
                ])
                ->toArray();
    
            $duplicateFields = [];
    
            foreach ($duplicates as $dup) {
                if (($data['name'] ?? '') === $dup->name) {
                    $duplicateFields['name'] = $dup->name;
                }
                if (($data['email'] ?? '') === $dup->email) {
                    $duplicateFields['email'] = $dup->email;
                }
                if (($data['phone'] ?? '') === $dup->phone) {
                    $duplicateFields['phone'] = $dup->phone;
                }
            }
    
            if (!empty($duplicateFields) && !$confirm) {
                // Store duplicates in session and return to trigger modal
                $this->request->getSession()->write('DuplicateFields', $duplicateFields);
                $this->set(compact('agency'));
                return;
            }
    
            // Either no duplicates, or user confirmed to proceed
            $agency = $this->Agencies->patchEntity($agency, $data);
            if ($this->Agencies->save($agency)) {
                $this->Flash->success(__('The agency has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The agency could not be saved. Please, try again.'));
        }
    
        $this->set(compact('agency'));
    }
    

    /**
     * AJAX endpoint for checking duplicates before showing modal
     */
    public function checkDuplicate()
    {
        if (!$this->request->is('ajax')) {
            throw new MethodNotAllowedException();
        }

        $this->request->allowMethod(['post']);
        $this->viewBuilder()->disableAutoLayout();
        $this->autoRender = false;

        $data = $this->request->getData();
        $duplicateFields = [];

        $query = $this->Agencies->find()->where([
            'OR' => [
                'name' => $data['name'] ?? '',
                'email' => $data['email'] ?? '',
                'phone' => $data['phone'] ?? ''
            ]
        ]);

        foreach ($query as $existing) {
            if ($existing->name === ($data['name'] ?? '')) {
                $duplicateFields[] = 'Name';
            }
            if ($existing->email === ($data['email'] ?? '')) {
                $duplicateFields[] = 'Email';
            }
            if ($existing->phone === ($data['phone'] ?? '')) {
                $duplicateFields[] = 'Phone';
            }
        }

        return $this->response->withType('application/json')
            ->withStringBody(json_encode([
                'isDuplicate' => !empty($duplicateFields),
                'fields' => $duplicateFields
            ]));
    }

    public function edit($id = null)
    {
        $agency = $this->Agencies->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $agency = $this->Agencies->patchEntity($agency, $this->request->getData());
            if ($this->Agencies->save($agency)) {
                $this->Flash->success(__('The agency has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The agency could not be saved. Please, try again.'));
        }
        $this->set(compact('agency'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $agency = $this->Agencies->get($id);
        if ($this->Agencies->delete($agency)) {
            $this->Flash->success(__('The agency has been deleted.'));
        } else {
            $this->Flash->error(__('The agency could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
