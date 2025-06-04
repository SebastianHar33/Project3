<?php
namespace App\Mailer;

use Cake\Mailer\Mailer;

class UserMailer extends Mailer
{
    public function verificationEmail($user, string $verifyUrl)
    {
        $this
            ->setTo($user->email)
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setSubject('Please verify your email address')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('verify_email')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'user' => $user,
            'verifyUrl' => $verifyUrl,
        ]);
    }

    public function passwordReset($user, string $resetUrl)
    {
        $this
            ->setTo($user->email)
            ->setFrom('no-reply@thelanguagedesk.com.au')
            ->setSubject('Reset your password')
            ->setEmailFormat('html')
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('reset_password')
            ->addHelpers(['ContentBlocks.ContentBlock']);


        $this->setViewVars([
            'user' => $user,
            'resetUrl' => $resetUrl,
        ]);
    }
}
