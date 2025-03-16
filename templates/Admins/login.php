<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- 使用 Cloudflare CDN 引入 Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- 使用 Cloudflare CDN 引入 Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h3 {
            color: #343a40;
            font-weight: 600;
            margin-top: 1rem;
        }
        .login-header .logo {
            font-size: 2.5rem;
            color: #007bff;
        }
        .input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }
        .form-control {
            height: 50px;
            padding-left: 45px;
            border-radius: 5px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.15);
        }
        .btn-login {
            background-color: #007bff;
            border-color: #007bff;
            width: 100%;
            padding: 0.7rem;
            font-weight: 500;
            border-radius: 5px;
            margin-top: 1rem;
        }
        .btn-login:hover {
            background-color: #0069d9;
            border-color: #0062cc;
        }
        .form-check {
            margin-top: -0.5rem;
        }
        .copyright {
            text-align: center;
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <i class="fas fa-lock"></i>
            </div>
            <h3>Login</h3>
        </div>
        
        <?= $this->Flash->render() ?>
        
        <?= $this->Form->create(null, ['class' => 'needs-validation']) ?>
            <div class="input-group">
                <span class="input-icon"><i class="fas fa-user"></i></span>
                <?= $this->Form->control('username', [
                    'class' => 'form-control',
                    'label' => false,
                    'placeholder' => 'Username',
                    'required' => true,
                    'templates' => [
                        'inputContainer' => '{{content}}',
                    ]
                ]) ?>
            </div>
            
            <div class="input-group">
                <span class="input-icon"><i class="fas fa-key"></i></span>
                <?= $this->Form->control('password', [
                    'class' => 'form-control',
                    'label' => false,
                    'placeholder' => 'Password',
                    'required' => true,
                    'templates' => [
                        'inputContainer' => '{{content}}',
                    ]
                ]) ?>
            </div>
            
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="" id="rememberMe" name="remember_me">
                <label class="form-check-label" for="rememberMe">
                    Remember me
                </label>
            </div>
            
            <?= $this->Form->button('<i class="fas fa-sign-in-alt me-2"></i>' . __('Sign In'), [
                'class' => 'btn btn-primary btn-login',
                'escapeTitle' => false
            ]); ?>
        <?= $this->Form->end() ?>
        
    
    </div>

    <!-- 使用 Cloudflare CDN 引入 Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js" integrity="sha512-VK2zcvntEufaimc+efOYi622VN5ZacdnufnmX7zIhCPmjhKnOi9ZDMtg1/ug5l183f19gG1/cBstPO4D8N/Img==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html> 