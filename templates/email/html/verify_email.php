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
    <title>Email Verification</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .email-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .email-button {
            display: inline-block;
            background: #1a73e8;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .email-footer {
            font-size: 13px;
            color: #777;
            margin-top: 40px;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <h2>Confirm Your Email</h2>
    </div>

    <p>Hi <?= h($user->name) ?>,</p>

    <p>Thank you for registering. Please verify your email address to activate your account.</p>

    <p style="text-align: center;">
        <a href="<?= h($verifyUrl) ?>" class="email-button">Verify Email</a>
    </p>

    <p>If the button doesn't work, you can copy and paste the following link into your browser:</p>
    <p style="word-break: break-all;"><?= h($verifyUrl) ?></p>

    <div class="email-footer">
        <p>This link will expire in 24 hours.</p>
        <p>If you did not sign up, you can safely ignore this email.</p>
    </div>
</div>
</body>
</html>
