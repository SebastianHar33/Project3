<?php
/**
 * @var \App\View\AppView $this
 * @var string $token
 */
?>
<?= $this->Html->css('users/reset_password') ?>
<?= $this->Html->script('users/reset_password') ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Reset Your Password</h1>
                            <p class="mb-4">Please enter and confirm your new password.</p>
                        </div>

                        <?= $this->Form->create(null, ['id' => 'resetForm', 'class' => 'user']) ?>
                        <?= $this->Form->hidden('token', ['value' => $token]) ?>

                        <div class="form-group position-relative">
                            <?= $this->Form->control('password', [
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'id' => 'password',
                                'class' => 'form-control',
                                'templates' => ['inputContainer' => '{{content}}']
                            ]) ?>
                            <label for="password">New Password</label>
                            <span class="toggle-password" onclick="togglePassword('password', this)">
                                <i class="fa fa-eye-slash" aria-hidden="true"></i>
                            </span>

                            <div class="password-strength-meter mt-2">
                                <div id="strength-meter-fill" class="password-strength-meter-fill"></div>
                            </div>
                            <div id="password-strength-text" class="password-strength-text"></div>
                            <div class="password-rules">
                                <div id="rule-length" class="password-rule"><span class="rule-icon"><i class="fa fa-circle"></i></span>At least 8 characters</div>
                                <div id="rule-uppercase" class="password-rule"><span class="rule-icon"><i class="fa fa-circle"></i></span>One uppercase letter</div>
                                <div id="rule-lowercase" class="password-rule"><span class="rule-icon"><i class="fa fa-circle"></i></span>One lowercase letter</div>
                                <div id="rule-number" class="password-rule"><span class="rule-icon"><i class="fa fa-circle"></i></span>One number</div>
                                <div id="rule-special" class="password-rule"><span class="rule-icon"><i class="fa fa-circle"></i></span>One special character</div>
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
                                'templates' => ['inputContainer' => '{{content}}']
                            ]) ?>
                            <label for="confirmPassword">Confirm Password</label>
                            <span class="toggle-password" onclick="togglePassword('confirmPassword', this)">
                                <i class="fa fa-eye-slash" aria-hidden="true"></i>
                            </span>
                        </div>

                        <?= $this->Form->button('Reset Password', ['class' => 'btn btn-primary btn-user btn-block']) ?>
                        <?= $this->Form->end() ?>

                        <hr>
                        <div class="text-center">
                            <?= $this->Html->link('Back to login', ['action' => 'login'], ['class' => 'small']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
