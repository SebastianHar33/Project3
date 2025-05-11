<style>
    body {
        margin: 0;
        padding: 30px 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        background-color: #f5f7fa;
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
    <h2>Booking Request Received</h2>

    <p>Dear <?= h($name) ?>,</p>

    <p>Thank you for submitting your job booking request. We’ve successfully received it and will be reviewing the details shortly. You’ll receive a follow-up email once your booking is confirmed.</p>

    <div class="details-box">
        <p><strong>Reference:</strong> <?= h($reference) ?></p>
        <p><strong>Mode:</strong> <?= h($mode) ?></p>
        <p><strong>Date:</strong> <?= h($date) ?></p>
        <p><strong>Duration:</strong> <?= h($duration) ?></p>
        <p><strong>Status:</strong> <?= h($status) ?></p>
        <p><strong>Additional Notes:</strong> <?= h($notes) ?></p>
    </div>

    <p>If you have any questions or need to make changes, simply reply to this email and we’ll be happy to assist you.</p>

    <div class="footer">
        <p>Kind regards,<br>EasyWorks Team</p>
    </div>
</div>
</body>
