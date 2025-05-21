<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <?= $this->Html->css('admin/login') ?>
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
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js" integrity="sha512-VK2zcvntEufaimc+efOYi622VN5ZacdnufnmX7zIhCPmjhKnOi9ZDMtg1/ug5l183f19gG1/cBstPO4D8N/Img==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html> 