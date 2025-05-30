<?php
/**
 * @var \App\View\AppView $this
 */
?>
<head>
    <link rel="icon" type="image/png" href="<?= $this->Url->build('/img/easyworks-logo-version-3.0.png') ?>?v=<?= time() ?>">
</head>
<?= $this->Html->css('users/login') ?>
<?= $this->Html->script('users/login') ?>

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
