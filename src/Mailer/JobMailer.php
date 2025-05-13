<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class JobMailer extends Mailer
{
    public function jobCancelled($job, string $reason)
    {

        $this
            ->setTo(\Cake\Core\Configure::read('ContactEmail.to'))
            ->setFrom('no-reply@easyworks.com')
            ->setSubject('Job Cancellation Notification')
            ->setEmailFormat('both')
            ->setViewVars([
                'job' => $job,
                'reason' => $reason
            ])
            ->viewBuilder()
            ->setTemplate('job_cancelled');
    }
}
