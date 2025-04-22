<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<!-- 添加reCAPTCHA脚本 -->
<script src="https://www.google.com/recaptcha/api.js?render=6Ld1vBorAAAAAEvpOtccOkYWgCogTY8LhwDyM_jW"></script>

<style>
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

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #888;
        font-size: 18px;
    }
    
    .toggle-password-icon {
     position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-270%);
        cursor: pointer;
        color: #888;
        font-size: 18px;
    }


    /* 密码强度指示器样式 */
    .password-strength-meter {
        height: 5px;
        width: 100%;
        background: #DDD;
        margin-top: 8px;
        border-radius: 3px;
    }
    
    .password-strength-meter-fill {
        height: 100%;
        border-radius: 3px;
        transition: width 0.3s ease, background-color 0.3s ease;
    }
    
    .strength-weak {
        background-color: #ff4d4d;
        width: 25%;
    }
    
    .strength-medium {
        background-color: #ffa64d;
        width: 50%;
    }
    
    .strength-strong {
        background-color: #2ecc71;
        width: 75%;
    }
    
    .strength-hard {
        background-color: #27ae60;
        width: 100%;
    }
    
    .password-rules {
        margin-top: 10px;
        font-size: 12px;
        color: #666;
    }
    
    .password-rule {
        display: flex;
        align-items: center;
        margin-bottom: 3px;
    }
    
    .rule-icon {
        margin-right: 5px;
        font-size: 12px;
    }
    
    .rule-valid {
        color: #4CAF50;
    }
    
    .rule-invalid {
        color: #999;
    }
    
    .password-strength-text {
        font-size: 12px;
        margin-top: 5px;
        text-align: right;
    }
    
    .error-message {
        color: #d93025;
        font-weight: bold;
        font-size: 13px;
        margin-top: 5px;
        display: none;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                        </div>
                        <?= $this->Form->create($user, ['class' => 'user', 'id' => 'registerForm']) ?>

                        <div class="form-group">
                            <?= $this->Form->control('name', [
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="name">Name</label>
                        </div>

                        <div class="form-group">
                            <?= $this->Form->control('email', [
                                'type' => 'email',
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}',
                                    'inputContainerError' => '{{content}}',
                                ],
                                'error' => false
                            ]) ?>
                            <label for="email">Email Address</label>
                        </div>

                        <div class="form-group">
                            <?= $this->Form->control('password', [
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'id' => 'password',
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="password">Password</label>
                            <span class="toggle-password-icon" onclick="togglePassword('password', this)">
                                <i class="fa fa-eye-slash" aria-hidden="true"></i>
                            </span>
                            <div class="password-strength-meter">
                                <div id="strength-meter-fill" class="password-strength-meter-fill"></div>
                            </div>
                            <div id="password-strength-text" class="password-strength-text"></div>
                            <div class="password-rules">
                                <div id="rule-length" class="password-rule">
                                    <span class="rule-icon"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                    <span>At least 8 characters</span>
                                </div>
                                <div id="rule-uppercase" class="password-rule">
                                    <span class="rule-icon"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                    <span>At least one uppercase letter</span>
                                </div>
                                <div id="rule-lowercase" class="password-rule">
                                    <span class="rule-icon"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                    <span>At least one lowercase letter</span>
                                </div>
                                <div id="rule-number" class="password-rule">
                                    <span class="rule-icon"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                    <span>At least one number</span>
                                </div>
                                <div id="rule-special" class="password-rule">
                                    <span class="rule-icon"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                    <span>At least one special character</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <?= $this->Form->control('confirm_password', [
                                'type' => 'password',
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'id' => 'confirmPassword',
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="confirmPassword">Confirm</label>
                            <span class="toggle-password" onclick="togglePassword('confirmPassword', this)">
                                <i class="fa fa-eye-slash" aria-hidden="true"></i>
                            </span>
                        </div>

                        <!-- 添加隐藏的reCAPTCHA token输入字段 -->
                        <?= $this->Form->hidden('g-recaptcha-response', ['id' => 'g-recaptcha-response']) ?>

                        <?= $this->Form->button('Register Account', [
                            'class' => 'btn btn-primary btn-user btn-block',
                            'id' => 'registerButton',
                            'type' => 'button'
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
                            <?= $this->Html->link('Already have an account? Login!', [
                                'controller' => 'Users',
                                'action' => 'login'
                            ], ['class' => 'small']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 初始密码字段的引用
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('confirmPassword');
        const registerButton = document.getElementById('registerButton');
        
        // 初始化时检查一次密码强度（如果有值）
        if (passwordField && passwordField.value) {
            checkPasswordStrength(passwordField.value);
        }
        
        // 添加输入事件监听器（不依赖于HTML的oninput属性）
        if (passwordField) {
            passwordField.addEventListener('input', function() {
                checkPasswordStrength(this.value);
            });
        }

        // 为注册按钮添加点击事件
        if (registerButton) {
            registerButton.addEventListener('click', function(e) {
                if (validateForm()) {
                    // 执行reCAPTCHA验证
                    grecaptcha.ready(function() {
                        grecaptcha.execute('6Ld1vBorAAAAAEvpOtccOkYWgCogTY8LhwDyM_jW', {action: 'register'}).then(function(token) {
                            // 设置表单中的token值
                            document.getElementById('g-recaptcha-response').value = token;
                            
                            // 提交表单
                            document.getElementById('registerForm').submit();
                        });
                    });
                }
            });
        }
    });
    
    function validateForm() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const nameField = document.getElementById('name');
        const emailField = document.getElementById('email');
        
        // 清除之前的错误消息
        clearErrorMessages();
        
        let isValid = true;
        
        // 检查姓名字段
        if (!nameField.value.trim()) {
            showError(nameField, 'Please enter your name');
            isValid = false;
        }
        
        // 检查电子邮件字段
        if (!emailField.value.trim()) {
            showError(emailField, 'Please enter your email address');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value.trim())) {
            showError(emailField, 'Please enter a valid email address');
            isValid = false;
        }
        
        // 检查密码强度
        const strengthScore = calculatePasswordStrength(password);
        if (strengthScore < 6) {
            showError(document.getElementById('password'), 'Password is too weak. Please follow the password requirements');
            isValid = false;
        }
        
        // 检查两个密码是否匹配
        if (password !== confirmPassword) {
            showError(document.getElementById('confirmPassword'), 'Passwords do not match');
            isValid = false;
        }
        
        return isValid;
    }
    
    function showError(field, message) {
        // 检查是否已存在错误消息
        let errorDiv = field.nextElementSibling.nextElementSibling;
        if (!errorDiv || !errorDiv.classList.contains('error-message')) {
            // 创建错误消息元素
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            field.parentNode.appendChild(errorDiv);
        }
        
        // 显示错误消息
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
        
        // 给输入字段添加错误样式
        field.style.borderColor = '#d93025';
    }
    
    function clearErrorMessages() {
        // 移除所有错误消息和样式
        const errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(function(errorMsg) {
            errorMsg.style.display = 'none';
        });
        
        // 重置输入字段样式
        const formInputs = document.querySelectorAll('.form-control');
        formInputs.forEach(function(input) {
            input.style.borderColor = '#dadce0';
        });
    }
    
    function togglePassword(inputId, el) {
        const input = document.getElementById(inputId);
        const icon = el.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }
    
    function checkPasswordStrength(password) {
        // 更新密码规则指示器
        updatePasswordRules(password);
        
        // 计算密码强度
        let strength = calculatePasswordStrength(password);
        
        // 更新强度指示器
        updateStrengthMeter(strength);
    }
    
    function updatePasswordRules(password) {
        // 检查不同的密码规则
        const hasMinLength = password.length >= 8;
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
        
        // 更新每个规则的视觉指示
        updateRuleIndicator('rule-length', hasMinLength);
        updateRuleIndicator('rule-uppercase', hasUppercase);
        updateRuleIndicator('rule-lowercase', hasLowercase);
        updateRuleIndicator('rule-number', hasNumber);
        updateRuleIndicator('rule-special', hasSpecial);
    }
    
    function updateRuleIndicator(ruleId, isValid) {
        const ruleElement = document.getElementById(ruleId);
        const iconElement = ruleElement.querySelector('.rule-icon i');
        
        if (isValid) {
            ruleElement.classList.add('rule-valid');
            ruleElement.classList.remove('rule-invalid');
            iconElement.classList.remove('fa-circle');
            iconElement.classList.add('fa-check-circle');
        } else {
            ruleElement.classList.add('rule-invalid');
            ruleElement.classList.remove('rule-valid');
            iconElement.classList.remove('fa-check-circle');
            iconElement.classList.add('fa-circle');
        }
    }
    
    function calculatePasswordStrength(password) {
        if (!password) return 0;
        
        let score = 0;
        
        // 密码长度
        if (password.length >= 8) score += 1;
        if (password.length >= 12) score += 1;
        if (password.length >= 16) score += 1;
        
        // 字符类型多样性
        if (/[A-Z]/.test(password)) score += 1;
        if (/[a-z]/.test(password)) score += 1;
        if (/[0-9]/.test(password)) score += 1;
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score += 1;
        
        // 检查混合程度
        const hasVariety = (/[A-Z]/.test(password) && /[a-z]/.test(password) && 
                          /[0-9]/.test(password) && /[!@#$%^&*(),.?":{}|<>]/.test(password));
        if (hasVariety) score += 2;
        
        // 检查是否有连续的数字或字母
        const hasSequential = /(012|123|234|345|456|567|678|789|abc|bcd|cde|def|efg|fgh|ghi|hij|ijk|jkl|klm|lmn|mno|nop|opq|pqr|qrs|rst|stu|tuv|uvw|vwx|wxy|xyz)/i.test(password);
        if (!hasSequential) score += 1;
        
        // 计算最终强度(0-10)
        return Math.min(10, score);
    }
    
    function updateStrengthMeter(strength) {
        const meterFill = document.getElementById('strength-meter-fill');
        const strengthText = document.getElementById('password-strength-text');
        
        // 移除所有之前的类
        meterFill.classList.remove('strength-weak', 'strength-medium', 'strength-strong', 'strength-hard');
        
        // 基于强度设置宽度和样式
        if (strength === 0) {
            meterFill.style.width = '0';
            strengthText.textContent = '';
        } else if (strength < 4) {
            meterFill.classList.add('strength-weak');
            strengthText.textContent = 'Weak';
            strengthText.style.color = '#ff4d4d';
        } else if (strength < 6) {
            meterFill.classList.add('strength-medium');
            strengthText.textContent = 'Medium';
            strengthText.style.color = '#ffa64d';
        } else if (strength < 8) {
            meterFill.classList.add('strength-strong');
            strengthText.textContent = 'Strong';
            strengthText.style.color = '#2ecc71';
        } else {
            meterFill.classList.add('strength-hard');
            strengthText.textContent = 'Hard';
            strengthText.style.color = '#27ae60';
        }
    }
</script>
