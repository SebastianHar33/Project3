<?php
/**
 * @var \App\Model\Entity\User $user
 * @var string $resetUrl
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Your Password</title>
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
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            padding: 40px 30px;
        }

        h2 {
            color: #1a1a1a;
            margin-bottom: 20px;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin: 16px 0;
        }

        .button-container {
            text-align: center;
            margin: 30px 0;
        }

        .email-button {
            display: inline-block;
            padding: 14px 28px;
            background-color: #1a73e8;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
        }

        .footer {
            font-size: 13px;
            color: #888;
            margin-top: 40px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="email-container">
    <h2>Hello <?= h($user->name) ?>,</h2>

    <p>You recently requested to reset your password. Click the button below to proceed:</p>

    <div class="button-container">
        <a href="<?= h($resetUrl) ?>" class="email-button">Reset Password</a>
    </div>

    <div class="footer">
        <p>This link will expire in 1 hour.</p>
        <p>If you didn’t request a password reset, you can safely ignore this email.</p>
    </div>
</div>
</body>
</html>
