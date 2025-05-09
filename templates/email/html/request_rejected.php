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

    .footer {
        font-size: 13px;
        color: #777;
        margin-top: 30px;
    }
</style>
<body>
<div class="email-container">
    <h2>Booking Request Rejected</h2>

    <p>Dear <?= h($name) ?>,</p>

    <p>We regret to inform you that your booking request has been declined. Below are the details of your submission:</p>

    <div class="details-box">
        <p><strong>Reference:</strong> <?= h($reference) ?></p>
        <p><strong>Mode:</strong> <?= h($mode) ?></p>
        <p><strong>Date:</strong> <?= h($date) ?></p>
        <p><strong>Reason for Rejection:</strong> Busy Schedule<br></p>
    </div>

    <p>If you believe this was a mistake or would like to clarify anything, feel free to contact us and we’ll be happy to assist you.</p>

    <div class="footer">
        <p>Kind regards,<br>Tania</p>
    </div>
</div>
</body>

