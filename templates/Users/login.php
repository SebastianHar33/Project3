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

                        <?= $this->Form->create(null, ['class' => 'user']) ?>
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
                            <label for="email">Email</label>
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
                            <label for="password">Password</label>
                            <span class="toggle-password" onclick="togglePassword(this)">
                                <i class="fa fa-eye" id="toggleIcon"></i>
                            </span>
                        </div>

                        <?= $this->Form->button('Login', [
                            'class' => 'btn btn-primary btn-user btn-block'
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
</script>
