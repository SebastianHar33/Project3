<?php
/**
 * @var \App\View\AppView $this
 */
?>
<?= $this->Html->css('users/forgot_password') ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6">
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
                                'type' => 'email',
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="email">Email</label>
                        </div>

                        <div class="form-group">
                            <?= $this->Form->control('username', [
                                'label' => false,
                                'placeholder' => ' ',
                                'required' => true,
                                'class' => 'form-control',
                                'templates' => [
                                    'inputContainer' => '{{content}}'
                                ]
                            ]) ?>
                            <label for="username">Name</label>
                        </div>

                        <?= $this->Form->button('Forgot Password', [
                            'class' => 'btn btn-primary btn-user btn-block'
                        ]) ?>
                        <?= $this->Form->end() ?>
                        <hr>
                        <div class="text-center">
                            <?= $this->Html->link('Create an Account!', [
                                'controller' => 'Users',
                                'action' => 'register'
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
