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
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
    }

    h2 {
        color: #1a73e8;
        margin-bottom: 20px;
    }

    .details-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 6px;
        margin: 20px 0;
    }

    .details-box p {
        margin: 10px 0;
        font-size: 15px;
    }

    strong {
        display: inline-block;
        min-width: 120px;
        color: #202124;
    }

    .notes {
        background: #f1f3f4;
        padding: 12px 15px;
        border-radius: 5px;
        margin-top: 10px;
        font-size: 14px;
        white-space: pre-wrap;
    }

    .button-container {
        text-align: center;
        margin-top: 30px;
    }

    .btn {
        display: inline-block;
        background-color: #1a73e8;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 5px;
        font-size: 14px;
    }

    .footer {
        font-size: 13px;
        color: #777;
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
    <h2><?= $this->ContentBlock->text('booking-notification-title') ?></h2>

    <p><?= $this->ContentBlock->text('booking-notification-intro') ?></p>

    <div class="details-box">
        <p><strong>Full Name:</strong> <?= h($name) ?></p>
        <p><strong>Email:</strong> <?= $this->Html->link(h($email), 'mailto:' . h($email)) ?></p>
        <p><strong>Phone:</strong> <?= h($phone) ?></p>
        <p><strong>Date:</strong> <?= h($date) ?></p>
        <p><strong>Reference:</strong> <?= h($reference) ?></p>
        <p><strong>Mode:</strong> <?= h($mode ?? 'N/A') ?></p>

        <?php if (!empty($notes)) : ?>
            <p><strong>Notes:</strong></p>
            <div class="notes"><?= nl2br(h($notes)) ?></div>
        <?php endif; ?>
    </div>

    <div class="button-container">
        <a href="<?= $this->Url->build(['controller' => 'Requests', 'action' => 'view', $id], ['fullBase' => true]) ?>" class="btn" target="_blank">
            <?= $this->ContentBlock->text('contact-form-view-button') ?>
        </a>
    </div>

    <div class="footer">
       <p><?= str_replace('%YEAR%', date('Y'), str_replace('%COMPANY_NAME%', $this->ContentBlock->text('company-name'), $this->ContentBlock->text('email-footer-copyright'))) ?></p>
        <p><?= $this->ContentBlock->text('email-footer-text') ?></p>
    </div>
</div>
</body>
