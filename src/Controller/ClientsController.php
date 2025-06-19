<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\MethodNotAllowedException;

/**
 * Clients Controller
 *
 * @property \App\Model\Table\ClientsTable $Clients
 */
class ClientsController extends AppController
{
    protected array $paginate = [
        'limit' => 10,
        'order' => [
            'Clients.name' => 'asc'
        ]
    ];

    public function index()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        // Load related jobs as well.
        $query = $this->Clients->find()
            ->contain(['Jobs'])
            ->where(['Clients.user_id' => $this->request->getSession()->read('Admin.User.id')]);

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Clients.name LIKE' => '%' . $search . '%',
                    'Clients.type LIKE' => '%' . $search . '%'
                ]
            ]);
        }
        if ($clientType = $this->request->getQuery('type')) {
            $query->where(['Clients.type' => $clientType]);
        }

        $clients = $this->paginate($query);
        $this->set(compact('clients'));
    }

    public function view($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $client = $this->Clients->find()
            ->where([
                'Clients.id' => $id,
                'Clients.user_id' => $this->request->getSession()->read('Admin.User.id')
            ])
            ->contain(['Jobs'])
            ->firstOrFail();
        $this->set(compact('client'));
    }

    public function add()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $client = $this->Clients->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $clientType = $data['type'] ?? '';
            // Set the logged-in user's id in the client record.
            $data['user_id'] = $this->request->getSession()->read('Admin.User.id');

            $confirm = $data['confirm_duplicate'] ?? false;

            // Check for duplicates only for the current user.
            $duplicates = $this->Clients->find()
                ->where([
                    'AND' => [
                        'user_id' => $this->request->getSession()->read('Admin.User.id'),
                        ['OR' => [
                            'name' => $data['name'] ?? '',
                            'email' => $data['email'] ?? '',
                            'phone' => $data['phone'] ?? ''
                        ]]
                    ]
                ])
                ->toArray();

            $duplicateFields = [];
            foreach ($duplicates as $dup) {
                if (strcasecmp($dup->name, $data['name'] ?? '') === 0) {
                    $duplicateFields['name'] = $dup->name;
                }
                if (strcasecmp($dup->email, $data['email'] ?? '') === 0) {
                    $duplicateFields['email'] = $dup->email;
                }
                if (strcasecmp($dup->phone, $data['phone'] ?? '') === 0) {
                    $duplicateFields['phone'] = $dup->phone;
                }
            }

            if (!empty($duplicateFields) && !$confirm) {
                $client = $this->Clients->patchEntity($client, $data);
                $this->request->getSession()->write('DuplicateFields', $duplicateFields);
                $this->set(compact('client', 'clientType'));
                return;
            }


            // Patch the entity – including the new "type" field – and save.
            $client = $this->Clients->patchEntity($client, $data);
            if ($this->Clients->save($client)) {
                $this->Flash->success(__('The client has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The client could not be saved. Please, try again.'));
        }
        $this->set(compact('client'));
    }

    /**
     * AJAX endpoint for checking duplicates before showing modal.
     */
    public function checkDuplicate()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        if (!$this->request->is('ajax')) {
            throw new MethodNotAllowedException();
        }

        $this->request->allowMethod(['post']);
        $this->viewBuilder()->disableAutoLayout();
        $this->autoRender = false;

        $data = $this->request->getData();
        $duplicateFields = [];

        // Ensure the search is applied only to the current user's records.
        $query = $this->Clients->find()->where([
            'AND' => [
                'user_id' => $this->request->getSession()->read('Admin.User.id'),
                ['OR' => [
                    'name' => $data['name'] ?? '',
                    'email' => $data['email'] ?? '',
                    'phone' => $data['phone'] ?? ''
                ]]
            ]
        ]);

        // Use a case‑insensitive comparison for each field.
        foreach ($query as $existing) {
            if (strcasecmp($existing->name, $data['name'] ?? '') === 0) {
                $duplicateFields[] = 'Name';
            }
            if (strcasecmp($existing->email, $data['email'] ?? '') === 0) {
                $duplicateFields[] = 'Email';
            }
            if (strcasecmp($existing->phone, $data['phone'] ?? '') === 0) {
                $duplicateFields[] = 'Phone';
            }
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'isDuplicate' => !empty($duplicateFields),
                'fields' => $duplicateFields
            ]));
    }

    public function edit($id = null)
    {
        // If no id is passed as a parameter, fallback to the form data.
        if ($id === null) {
            $id = $this->request->getData('id');
        }

        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $client = $this->Clients->find()
            ->where([
                'Clients.id' => $id,
                'Clients.user_id' => $this->request->getSession()->read('Admin.User.id')
            ])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $client = $this->Clients->patchEntity($client, $this->request->getData());
            if ($this->Clients->save($client)) {
                $this->Flash->success(__('The client has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The client could not be saved. Please, try again.'));
        }
        $this->set(compact('client'));
    }

    public function delete($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $this->request->allowMethod(['post', 'delete']);
        $client = $this->Clients->find()
            ->where([
                'Clients.id' => $id,
                'Clients.user_id' => $this->request->getSession()->read('Admin.User.id')
            ])
            ->firstOrFail();

        try {
            if ($this->Clients->delete($client)) {
                $this->Flash->success(__('The client has been deleted.'));
                return $this->redirect(['action' => 'index']);

            } else {
                $this->Flash->error(__('The client could not be deleted. Please, try again.'));
                return $this->redirect(['action' => 'index']);
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();

            if (str_contains($errorMessage, 'foreign key constraint fails') ||
                str_contains($errorMessage, 'Integrity constraint violation')) {

                $this->Flash->error(__('This client has associated jobs. Please delete or reassign the jobs before deleting this client.'));
            } else {
                $this->Flash->error(__('The client could not be deleted. Please, try again. error: ' . $errorMessage));
            }


            return $this->redirect(['action' => 'index']);
        }
    }
}
