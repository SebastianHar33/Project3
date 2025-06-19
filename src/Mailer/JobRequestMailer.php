<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class JobRequestMailer extends Mailer
{
    public function bookingConfirmation($request)
    {
        $this
            ->setTo($request->email)
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setSubject('Your booking request was received')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('booking_confirmation')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'name' => $request->name,
            'reference' => $request->reference,
            'mode' => $request->mode ?? 'N/A',
            'date' => $request->date,
            'duration' => $request->duration,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);
    }

    public function bookingNotification($request, $adminEmail)
    {
        $this
            ->setTo($adminEmail)
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setSubject('New Job Booking Received')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('booking_notification')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'reference' => $request->reference,
            'mode' => $request->mode,
            'date' => $request->date,
            'notes' => $request->notes,
            'id' => $request->id,
        ]);
    }

    public function translationConfirmation($request)
    {
        $this
            ->setTo($request->email)
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setSubject('Translation booking received')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('translation_confirmation')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'name' => $request->name,
            'reference' => $request->reference,
            'date' => $request->date,
            'mode' => $request->mode ?? 'Translation',
            'notes' => $request->notes,
        ]);
    }

    public function requestRejected($request ,string $reason)
    {
        $this
            ->setTo($request->email)
            ->setFrom(['hello@thelanguagedesk.com.au' => 'The Language Desk'])
            ->setSubject('Booking Request Rejected')
            ->setEmailFormat('html')
            ->setViewVars([
                'name' => $request->name,
                'reference' => $request->reference,
                'mode' => $request->mode,
                'date' => $request->date,
                'reason' => $reason,
            ])
            ->viewBuilder()
            ->setTemplate('request_rejected')
            ->addHelpers(['ContentBlocks.ContentBlock']);

    }

    public function requestAccepted($request)
    {
        $this
            ->setTo($request->email)
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setSubject('Your job booking has been accepted')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('request_accepted')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'name' => $request->name,
            'reference' => $request->reference,
            'mode' => $request->mode,
            'date' => $request->date,
            'location' => $request->location ?? 'TBD',
        ]);
    }




}
