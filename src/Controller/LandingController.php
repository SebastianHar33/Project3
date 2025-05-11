<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;
use Cake\Mailer\MailerAwareTrait;

class LandingController extends AppController
{
    use MailerAwareTrait;

    public function index()
    {
        $this->viewBuilder()->setLayout('landing');
        $contact = $this->fetchTable('Contact')->newEmptyEntity();

        if ($this->request->is('post')) {
            $contact = $this->fetchTable('Contact')->patchEntity($contact, $this->request->getData());

            if ($this->fetchTable('Contact')->save($contact)) {
                $contact = $this->fetchTable('Contact')->get($contact->id);

                $this->getMailer('Contact')->send('contactSubmission', [$contact]);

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
