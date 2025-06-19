<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class ContactMailer extends Mailer
{
    public function contactSubmission($contact)
    {
        $this
            ->setTo(['hello@thelanguagedesk.com.au' => 'The Language Desk'])
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setReplyTo($contact->email)
            ->setSubject($contact->subject)
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('contact')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'name'    => $contact->name,
            'email'   => $contact->email,
            'phone'   => $contact->phone,
            'subject' => $contact->subject,
            'content' => $contact->text,
            'created' => $contact->created,
            'id'      => $contact->id,
        ]);
    }
}
