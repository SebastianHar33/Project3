<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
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
                        <?= $this->Form->create($user, ['class' => 'user']) ?>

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
                                    'inputContainer' => '{{content}}'
                                ]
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
                            <span class="toggle-password" onclick="togglePassword('password', this)">
                                <i class="fa fa-eye-slash" aria-hidden="true"></i>
                            </span>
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

                        <?= $this->Form->button('Register Account', [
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
</script>
