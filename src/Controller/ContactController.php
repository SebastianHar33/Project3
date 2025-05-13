<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\NotFoundException;
use Cake\Mailer\Mailer;
use Cake\Mailer\MailerAwareTrait;

/**
 * Contact Controller
 *
 * @property \App\Model\Table\ContactTable $Contact
 */
class ContactController extends AppController
{
    use MailerAwareTrait;

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $query = $this->Contact->find()
            ->orderBy(['Contact.created' => 'DESC']);

        if (!$this->request->getQuery('archived')) {
            $query->where(['archived' => 0]);
        } else {
            $query->where(['archived' => 1]);
        }
        $sent = $this->request->getQuery('sent');
        if ($sent !== null && $sent !== '') {
            $query->where(['Contact.sent' => (bool)$sent]);
        }


        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Contact.name LIKE' => '%' . $search . '%',
                    'Contact.email LIKE' => '%' . $search . '%',
                    'Contact.phone LIKE' => '%' . $search . '%',
                    'Contact.subject LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $contact = $this->paginate($query);
        $this->set(compact('contact'));
    }

    /**
     * View method
     *
     * @param string|null $id Contact id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        if ($id === null) {
            throw new NotFoundException(__('Invalid enquiry ID'));
        }
        $contact = $this->Contact->get($id, contain: []);
        $this->set(compact('contact'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('landing');

        $contact = $this->Contact->newEmptyEntity();
        if ($this->request->is('post')) {
            $contact = $this->Contact->patchEntity($contact, $this->request->getData());
            if ($this->Contact->save($contact)) {
                $contact = $this->Contact->get($contact->id);

                $this->getMailer('Contact')->send('contactSubmission', [$contact]);

                return $this->redirect(['action' => 'success']);
            }
            $this->Flash->error(__('The contact could not be saved. Please, try again.'));
        }
        $this->set(compact('contact'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Contact id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('landing');

        $contact = $this->Contact->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contact = $this->Contact->patchEntity($contact, $this->request->getData());
            if ($this->Contact->save($contact)) {
                $this->Flash->success(__('The contact has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contact could not be saved. Please, try again.'));
        }
        $this->set(compact('contact'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Contact id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contact = $this->Contact->get($id);
        if ($this->Contact->delete($contact)) {
            $this->Flash->success(__('The contact has been deleted.'));
        } else {
            $this->Flash->error(__('The contact could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function success()
    {
        $this->viewBuilder()->setLayout('landing');
    }

    public function mark($id = null)
    {
        $contact = $this->Contact->get($id);
        if ($contact->sent) {
            $this->Flash->error(__('This inquiry is already marked as sent. '));
        } else {
            $contact->sent = true;
            if ($this->Contact->save($contact)) {
                $this->Flash->success(__('The inquiry has been marked as sent.'));
            } else {
                $this->Flash->error(__('The inquiry could not be marked as sent. Please, try again.'));
            }
        }

        return $this->redirect(['action' => 'index']);
    }


    public function archive($id = null)
    {
        $contact = $this->Contact->get($id);
        $contact->archived = 1;
        if ($this->Contact->save($contact)) {
            $this->Flash->success(__('The inquiry has been archived.'));
        } else {
            $this->Flash->error(__('The inquiry could not be archived. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function revert($id = null)
    {
        $contact = $this->Contact->get($id);
        $contact->archived = 0;
        if ($this->Contact->save($contact)) {
            $this->Flash->success(__('The enquiry has been restored to active.'));
        } else {
            $this->Flash->error(__('The enquiry could not be restored. Please, try again.'));
        }
        return $this->redirect(['action' => 'index', '?' => ['archived' => 1]]);
    }

    public function remove($id = null)
    {
        $contact = $this->Contact->get($id);
        $contact->sent = 0;
        if ($this->Contact->save($contact)) {
            $this->Flash->success(__('Your enquiry has been successfully marked as not sent.'));
        } else {
            $this->Flash->error(__("Failed to remove 'sent' status from the enquiry. Please try again."));
        }
        return $this->redirect(['action' => 'index']);
    }

}
