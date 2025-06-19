<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class JobMailer extends Mailer
{
    public function jobCancelled($job, string $reason)
    {
        $email = $job->client->email ?? null;

        $this
            ->setTo($email)
            ->setFrom(['hello@thelanguagedesk.com.au' => 'The Language Desk'])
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
