<?php

namespace App\Controller;

use App\Controller\AppController;

class LandingController extends AppController
{
    public function index()
    {
        $this->viewBuilder()->setLayout('landing');
        $contact = $this->fetchTable('Contact')->newEmptyEntity();

        if ($this->request->is('post')) {
            $contact = $this->fetchTable('Contact')->patchEntity($contact, $this->request->getData());

            if ($this->fetchTable('Contact')->save($contact)) {
                $this->Flash->success(__('Thank you! Your message has been sent.'));

                return $this->redirect(['action' => 'success']);
            }
            $this->Flash->error(__('Sorry, there was an issue submitting the form.'));
        }

        $this->set(compact('contact'));
    }
    public function success()
    {
        $this->viewBuilder()->setLayout('landing');
    }
}
