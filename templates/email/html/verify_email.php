<?php
/**
 * @var \App\View\AppView $this
 * @var string $verifyUrl
 * @var \App\Model\Entity\User $user
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $this->ContentBlock->text('verify-email-title') ?></title>
    <style>
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
            padding: 40px 30px;
        }
        .email-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .email-header h2 {
            margin: 0;
            color: #222;
        }
        .email-body {
            font-size: 16px;
            line-height: 1.6;
        }
        .email-button {
            display: inline-block;
            background-color: #007bff;
            color: #fff;
            padding: 14px 24px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .email-footer {
            font-size: 13px;
            color: #777;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
            text-align: center;
        }
        @media only screen and (max-width: 600px) {
            .email-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
<div class="email-wrapper">
    <div class="email-container">
        <div class="email-header">
            <h2><?= $this->ContentBlock->text('verify-email-title') ?></h2>
        </div>

        <div class="email-body">
            <p>Hi <?= h($user->name) ?>,</p>

            <p><?= $this->ContentBlock->text('verify-email-intro') ?></p>

            <p style="text-align: center;">
                <a href="<?= h($verifyUrl) ?>" class="email-button"><?= $this->ContentBlock->text('verify-email-button') ?></a>
            </p>
            
            <p><?= $this->ContentBlock->text('verify-email-help') ?></p>
            <p><a href="<?= h($verifyUrl) ?>"><?= h($verifyUrl) ?></a></p>
        </div>

        <div class="email-footer">
            <p><?= $this->ContentBlock->text('reset-password-expiry') ?></p>
            <p><?= $this->ContentBlock->text('verify-email-ignore') ?></p>
           <p><?= str_replace('%YEAR%', date('Y'), str_replace('%COMPANY_NAME%', $this->ContentBlock->text('company-name'), $this->ContentBlock->text('email-footer-copyright'))) ?></p>
        </div>
    </div>
</div>
</body>
</html>
