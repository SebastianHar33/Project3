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
        font-size: 16px;
        line-height: 1.6;
        margin: 16px 0;
    }

    .details-box {
        background: #f1f3f4;
        padding: 15px 20px;
        border-radius: 6px;
        margin: 20px 0;
    }

    .footer {
        font-size: 13px;
        color: #777;
        margin-top: 30px;
    }
</style>
<body>
<div class="email-container">
    <h2>Translation Request Received</h2>

    <p>Dear <?= h($name) ?>,</p>

    <p>Thank you for submitting your translation request. We've successfully received your booking and will begin reviewing it shortly.</p>

    <div class="details-box">
        <p><strong>Reference:</strong> <?= h($reference) ?></p>
        <p><strong>Deadline Date:</strong> <?= h($date) ?></p>
        <p><strong>Mode:</strong> <?= h($mode) ?></p>
        <p><strong>Notes:</strong> <?= h($notes) ?></p>
    </div>

    <p>If we need any additional information, we’ll be in touch. In the meantime, feel free to reply to this email if you have any questions.</p>

    <div class="footer">
        <p>Kind regards,<br>EasyWorks Translation Team</p>
    </div>
</div>
</body>
