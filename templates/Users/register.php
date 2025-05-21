<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<!-- Add reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js?render=6Ld1vBorAAAAAEvpOtccOkYWgCogTY8LhwDyM_jW"></script>
<?= $this->Html->css('users/register') ?>
<?= $this->Html->script('users/register') ?>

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

                        <!-- Add hidden reCAPTCHA token input field -->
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
