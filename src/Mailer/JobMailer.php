<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class JobMailer extends Mailer
{
    public function jobCancelled($job, string $reason)
    {

        $this
            ->setTo(\Cake\Core\Configure::read('ContactEmail.to'))
            ->setFrom(\Cake\Core\Configure::read('ContactEmail.from'))
            ->setSubject('Job Cancellation Notification')
            ->setEmailFormat('html')
            ->setViewVars([
                'job' => $job,
                'reason' => $reason
            ])
            ->viewBuilder()
            ->setTemplate('job_cancelled')
            ->addHelpers(['ContentBlocks.ContentBlock']);

    }
}
