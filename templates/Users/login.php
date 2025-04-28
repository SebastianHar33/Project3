<?php
/**
 * @var \App\View\AppView $this
 */
?>
<style>
    body {
        background: #f1f1f1;
        font-family: 'Roboto', sans-serif;
    }

    .card {
        border-radius: 12px;
    }

    .form-control {
        border: 1px solid #dadce0;
        border-radius: 4px;
        font-size: 16px;
        padding: 20px 12px;
        background: white;
        width: 100%;
        min-height: 56px;
    }

    .form-group {
        position: relative;
        margin-bottom: 30px;
    }

    .form-group label {
        position: absolute;
        top: 18px;
        left: 12px;
        background: white;
        padding: 0 4px;
        color: #80868b;
        font-size: 16px;
        transition: all .2s ease;
        pointer-events: none;
    }

    .form-control:focus ~ label,
    .form-control:not(:placeholder-shown) ~ label {
        top: -8px;
        left: 8px;
        font-size: 12px;
        color: #1a73e8;
    }

    .btn-user {
        background: #1a73e8;
        border: none;
        font-weight: 500;
    }

    .btn-user:hover {
        background: #1669c1;
    }

    .text-center h1 {
        font-weight: 400;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #888;
        font-size: 18px;
    }
    
    .error-message {
        color: #d93025;
        font-weight: bold;
        font-size: 13px;
        margin-top: 5px;
        display: none;
    }
    
    .form-control.has-error {
        border-color: #d93025;
    }
    
    .form-group label.has-error {
        color: #d93025;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="p-5">
                        <div class="text-center mb-4">
                            <?= $this->ContentBlock->image('logo', ['style' => 'max-width: 100px; height: auto;']) ?>
                            <h1 class="h4 text-gray-900 mt-3">Welcome to Easyworks!</h1>
                        </div>

                        <?= $this->Form->create(null, ['class' => 'user', 'id' => 'loginForm']) ?>
                        <div class="form-group">
                            <?= $this->Form->control('email', [
                                'type' => 'email',
                                'id' => 'email',
                                'label' => false,
                                'required' => true,
                                'placeholder' => ' ',
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="email" id="emailLabel">Email</label>
                            <div id="emailError" class="error-message">Please enter a valid email address</div>
                        </div>

                        <div class="form-group">
                            <?= $this->Form->control('password', [
                                'id' => 'password',
                                'label' => false,
                                'required' => true,
                                'placeholder' => ' ',
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="password" id="passwordLabel">Password</label>
                            <span class="toggle-password" onclick="togglePassword(this)">
                                <i class="fa fa-eye" id="toggleIcon"></i>
                            </span>
                            <div id="passwordError" class="error-message">Please enter your password</div>
                        </div>

                        <?= $this->Form->button('Login', [
                            'class' => 'btn btn-primary btn-user btn-block',
                            'type' => 'button',
                            'id' => 'loginButton',
                            'onclick' => 'validateForm()'
                        ]) ?>
                        <?= $this->Form->end() ?>
                        <hr>
                        <div class="text-center">
                            <?= $this->Html->link('Forgot Password?', [
                                'controller' => 'Users',
                                'action' => 'forgotPassword'
                            ], ['class' => 'small']) ?>
                        </div>
                        <div class="text-center">
                            <?= $this->Html->link('Create an Account!', [
                                'controller' => 'Users',
                                'action' => 'register'
                            ], ['class' => 'small']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(el) {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    function validateForm() {
        let isValid = true;
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const emailLabel = document.getElementById('emailLabel');
        const passwordLabel = document.getElementById('passwordLabel');
        
        // 重置所有错误状态
        email.classList.remove('has-error');
        password.classList.remove('has-error');
        emailLabel.classList.remove('has-error');
        passwordLabel.classList.remove('has-error');
        emailError.style.display = 'none';
        passwordError.style.display = 'none';
        
        // 验证邮箱
        if (!email.value.trim()) {
            email.classList.add('has-error');
            emailLabel.classList.add('has-error');
            emailError.textContent = 'Please enter your email address';
            emailError.style.display = 'block';
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            email.classList.add('has-error');
            emailLabel.classList.add('has-error');
            emailError.textContent = 'Please enter a valid email address';
            emailError.style.display = 'block';
            isValid = false;
        }
        
        // 验证密码
        if (!password.value.trim()) {
            password.classList.add('has-error');
            passwordLabel.classList.add('has-error');
            passwordError.style.display = 'block';
            isValid = false;
        }
        
        if (isValid) {
            document.getElementById('loginForm').submit();
        }
    }
    
    // 添加回车键提交表单功能
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginForm');
        const inputs = form.querySelectorAll('input');
        
        inputs.forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    validateForm();
                }
            });
        });
    });
</script>
