<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \Cake\View\View $this
 * @var string $content
 */

$lines = explode("\n", $content);
$text ="";
foreach ($lines as $line) :
    $text .= '<p> ' . h($line) . "</p>\n";
endforeach;

?>

<style>
    body {
        margin: 0;
        padding: 30px 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        background-color: #f4f6f8;
        color: #333;
    }

    .email-container {
        max-width: 600px;
        margin: auto;
        background: #ffffff;
        border-radius: 8px;
        padding: 40px 30px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    }

    h2 {
        color: #1a73e8;
        margin-bottom: 20px;
    }

    p {
        font-size: 15px;
        line-height: 1.6;
        margin: 12px 0;
    }

    .details-box {
        background: #f1f3f4;
        padding: 15px 20px;
        border-radius: 6px;
        margin: 20px 0;
    }

    .button-container {
        text-align: center;
        margin-top: 25px;
    }

    .btn {
        display: inline-block;
        background-color: #1a73e8;
        color: white;
        text-decoration: none;
        font-weight: bold;
        padding: 12px 24px;
        border-radius: 5px;
        font-size: 14px;
    }

    .footer {
        font-size: 12px;
        color: #888;
        margin-top: 40px;
        text-align: center;
    }

    a {
        color: #1a73e8;
        text-decoration: none;
    }
</style>
<body>
<div class="email-container">
    <h2><?= $this->ContentBlock->text('contact-form-title') ?></h2>

    <p><?= $this->ContentBlock->text('contact-form-intro') ?></p>

    <div class="details-box">
        <p><strong>Full Name:</strong> <?= h($name) ?></p>
        <p><strong>Email:</strong> <?= $this->Html->link(h($email), 'mailto:' . h($email)) ?></p>
        <p><strong>Phone:</strong> <?= h($phone) ?></p>
        <p><strong>Date:</strong> <?= $created->format('d/m/Y, g:i A') ?></p>
        <p><strong>Submitted on:</strong> </p>

        <p><strong>Subject:</strong> <?= h($subject) ?></p>
        <div class="details-box">

    <p><strong>Message:</strong></p>
    <?= $text ?>

    <div class="button-container">
        <a href="<?= $this->Url->build(['controller' => 'Contact', 'action' => 'view', $id], ['fullBase' => true]) ?>" class="btn" target="_blank"><?= $this->ContentBlock->text('contact-form-view-button') ?></a>
    </div>

    <div class="footer">
        <p><?= str_replace('%YEAR%', date("Y"), str_replace('%COMPANY_NAME%', $this->ContentBlock->text('company-name'), $this->ContentBlock->text('email-footer-copyright'))) ?></p>
        <p><?= $this->ContentBlock->text('contact-form-footer-note') ?></p>
    </div>
</div>
</body>
