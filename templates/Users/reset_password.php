<?php
/**
 * @var \App\View\AppView $this
 * @var string $token
 */
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block bg-password-image"
                             style="background: url('<?= $this->Url->image('/img/reset-password-bg.jpg') ?>');
                                 background-position: center;
                                 background-size: cover;">
                        </div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-2">Reset Password</h1>
                                    <p class="mb-4">Please enter and confirm your new password.</p>
                                </div>

                                <?= $this->Form->create(null, ['class' => 'user', 'id' => 'resetForm']) ?>
                                <?= $this->Form->hidden('token', ['value' => $token]) ?>

                                <div class="form-group position-relative">
                                    <?= $this->Form->control('password', [
                                        'class' => 'form-control form-control-user',
                                        'placeholder' => 'New Password',
                                        'label' => false,
                                        'required' => true,
                                        'type' => 'password',
                                        'id' => 'password'
                                    ]) ?>
                                    <span class="position-absolute" style="top: 50%; right: 20px; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('password', this)">
        <i class="fa fa-eye-slash text-muted"></i>
    </span>
                                    <div class="password-strength-meter mt-2">
                                        <div id="strength-meter-fill" class="password-strength-meter-fill"></div>
                                    </div>
                                    <div id="password-strength-text" class="password-strength-text small text-right mt-1"></div>
                                    <div class="password-rules small text-muted mt-2">
                                        <div id="rule-length" class="password-rule"><i class="fa fa-circle mr-1"></i>At least 8 characters</div>
                                        <div id="rule-uppercase" class="password-rule"><i class="fa fa-circle mr-1"></i>One uppercase letter</div>
                                        <div id="rule-lowercase" class="password-rule"><i class="fa fa-circle mr-1"></i>One lowercase letter</div>
                                        <div id="rule-number" class="password-rule"><i class="fa fa-circle mr-1"></i>One number</div>
                                        <div id="rule-special" class="password-rule"><i class="fa fa-circle mr-1"></i>One special character</div>
                                    </div>
                                </div>


                                <div class="form-group position-relative">
                                    <?= $this->Form->control('confirm_password', [
                                        'class' => 'form-control form-control-user',
                                        'placeholder' => 'Confirm New Password',
                                        'label' => false,
                                        'required' => true,
                                        'type' => 'password',
                                        'id' => 'confirmPassword'
                                    ]) ?>
                                    <span class="position-absolute" style="top: 50%; right: 20px; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword('confirmPassword', this)">
                                        <i class="fa fa-eye-slash text-muted"></i>
                                    </span>
                                </div>

                                <?= $this->Form->button('Reset Password', [
                                    'class' => 'btn btn-primary btn-user btn-block'
                                ]) ?>
                                <?= $this->Form->end() ?>

                                <hr>
                                <div class="text-center">
                                    <?= $this->Html->link('Create an Account!', ['action' => 'register'], ['class' => 'small']) ?>
                                </div>
                                <div class="text-center">
                                    <?= $this->Html->link('Back to Login', ['action' => 'login'], ['class' => 'small']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
