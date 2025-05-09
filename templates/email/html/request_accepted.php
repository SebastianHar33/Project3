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
        color: #0f9d58;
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
    <h2>Booking Confirmed</h2>

    <p>Dear <?= h($name) ?>,</p>

    <p>We are pleased to inform you that your job booking request has been <strong>accepted</strong>.</p>

    <div class="details-box">
        <p><strong>Reference:</strong> <?= h($reference) ?></p>
        <p><strong>Mode:</strong> <?= h($mode) ?></p>
        <p><strong>Date:</strong> <?= h($date) ?></p>
        <p><strong>Location:</strong> <?= h($location) ?></p>
    </div>

    <p>We look forward to assisting you. If you have any questions or require further support, please don’t hesitate to contact us.</p>

    <div class="footer">
        <p>Kind regards,<br>EasyWorks Team</p>
    </div>
</div>
</body>
