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
        color: #d93025;
        margin-bottom: 20px;
        font-size: 20px;
    }

    p {
        font-size: 16px;
        line-height: 1.6;
        margin: 16px 0;
    }

    .details-box {
        background: #f9f9f9;
        padding: 15px 20px;
        border-radius: 6px;
        margin: 20px 0;
    }

    .details-box p {
        margin: 8px 0;
    }

    blockquote {
        background-color: #f1f1f1;
        padding: 12px 16px;
        margin: 12px 0;
        color: #444;
        font-size: 15px;
        border-radius: 4px;
    }

    .footer {
        font-size: 13px;
        color: #777;
        margin-top: 30px;
        text-align: center;
    }
</style>

<body>
<div class="email-container">
    <h2><?= $this->ContentBlock->text('job-cancelled-title') ?></h2>

    <p>Dear <?= h($job->client->name ?? 'Client') ?>,</p>

    <p><?= $this->ContentBlock->text('job-cancelled-intro') ?></p>

    <div class="details-box">
        <p><strong>Job Title:</strong> <?= h($job->title) ?></p>
        <p><strong>Scheduled Time:</strong> <?= h($job->dateStartTime->format('d/m/Y h:i A')) ?></p>
        <p><strong>Location:</strong> <?= h($job->location) ?></p>
    </div>

    <p><strong>Reason for Cancellation:</strong></p>
    <blockquote><?= nl2br(h($reason)) ?></blockquote>

    <p><?= $this->ContentBlock->text('job-cancelled-apology') ?></p>

    <div class="footer">
        <p><?= $this->ContentBlock->text('booking-confirmation-signature') ?><br><strong><?= $this->ContentBlock->text('company-name') ?></strong></p>
       <p><?= str_replace('%YEAR%', date('Y'), str_replace('%COMPANY_NAME%', $this->ContentBlock->text('company-name'), $this->ContentBlock->text('email-footer-copyright'))) ?></p>
        <p><?= $this->ContentBlock->text('email-footer-text') ?></p>
    </div>
</div>
</body>
