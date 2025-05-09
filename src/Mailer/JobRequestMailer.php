<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class JobRequestMailer extends Mailer
{
    public function bookingConfirmation($request)
    {
        $this
            ->setTo($request->email)
            ->setFrom('no-reply@easyworks.com')
            ->setSubject('Your booking request was received')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('booking_confirmation');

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
            ->setFrom('no-reply@easyworks.com')
            ->setSubject('New Job Booking Received')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('booking_notification');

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
            ->setFrom('no-reply@easyworks.com')
            ->setSubject('Translation booking received')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('translation_confirmation');

        $this->setViewVars([
            'name' => $request->name,
            'reference' => $request->reference,
            'date' => $request->date,
            'mode' => $request->mode ?? 'Translation',
            'notes' => $request->notes,
        ]);
    }

    public function requestRejected($request)
    {
        $this
            ->setTo($request->email)
            ->setFrom('no-reply@easyworks.com')
            ->setSubject('Your booking request has been rejected')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('request_rejected');

        $this->setViewVars([
            'name' => $request->name,
            'reference' => $request->reference,
            'mode' => $request->mode,
            'date' => $request->date,
        ]);
    }

    public function requestAccepted($request)
    {
        $this
            ->setTo($request->email)
            ->setFrom('no-reply@easyworks.com')
            ->setSubject('Your job booking has been accepted')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('request_accepted');

        $this->setViewVars([
            'name' => $request->name,
            'reference' => $request->reference,
            'mode' => $request->mode,
            'date' => $request->date,
            'location' => $request->location ?? 'TBD',
        ]);
    }




}
