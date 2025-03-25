<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8 col-md-10">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-2">Forgot Your Password?</h1>
                            <p class="mb-4">Enter your email address, username, and new password below to reset your password.</p>
                        </div>
                        <?= $this->Form->create(null, ['class' => 'user']) ?>
                        <div class="form-group">
                            <?= $this->Form->control('email', [
                                'class' => 'form-control form-control-user',
                                'placeholder' => 'Enter Email Address...',
                                'label' => false,
                                'required' => true,
                                'type' => 'email'
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('username', [
                                'class' => 'form-control form-control-user',
                                'placeholder' => 'Enter your Name...',
                                'label' => false,
                                'required' => true
                            ]) ?>
                        </div>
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
