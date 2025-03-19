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
                        <div class="col-lg-6 d-none d-lg-block bg-password-image" style="background: url('<?= $this->Url->image('/img/reset-password-bg.jpg') ?>'); background-position: center; background-size: cover;"></div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-2">Reset Password</h1>
                                    <p class="mb-4">Please enter your new password.</p>
                                </div>
                                <?= $this->Form->create(null, ['class' => 'user']) ?>
                                <?= $this->Form->hidden('token', ['value' => $token]) ?>
                                <div class="form-group">
                                    <?= $this->Form->control('password', [
                                        'class' => 'form-control form-control-user',
                                        'placeholder' => 'New Password',
                                        'label' => false,
                                        'required' => true
                                    ]) ?>
                                </div>
                                <div class="form-group">
                                    <?= $this->Form->control('confirm_password', [
                                        'class' => 'form-control form-control-user',
                                        'placeholder' => 'Confirm New Password',
                                        'label' => false,
                                        'required' => true,
                                        'type' => 'password'
                                    ]) ?>
                                </div>
                                <?= $this->Form->button('Reset Password', [
                                    'class' => 'btn btn-primary btn-user btn-block'
                                ]) ?>
                                <?= $this->Form->end() ?>
                                <hr>
                                <div class="text-center">
                                    <?= $this->Html->link('Create an Account!', [
                                        'controller' => 'Users',
                                        'action' => 'register'
                                    ], [
                                        'class' => 'small'
                                    ]) ?>
                                </div>
                                <div class="text-center">
                                    <?= $this->Html->link('Already have an account? Login!', [
                                        'controller' => 'Users',
                                        'action' => 'login'
                                    ], [
                                        'class' => 'small'
                                    ]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
