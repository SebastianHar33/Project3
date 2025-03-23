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
                            <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                        </div>
                        <?= $this->Form->create(null, ['class' => 'user']) ?>
                        <div class="form-group">
                            <?= $this->Form->control('email', [
                                'class' => 'form-control form-control-user',
                                'placeholder' => 'Enter Email Address...',
                                'label' => false,
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('password', [
                                'class' => 'form-control form-control-user',
                                'placeholder' => 'Password',
                                'label' => false,
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                                <input type="checkbox" class="custom-control-input" id="customCheck">
                                <label class="custom-control-label" for="customCheck">Remember Me</label>
                            </div>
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
                            ], [
                                'class' => 'small'
                            ]) ?>
                        </div>
                        <div class="text-center">
                            <?= $this->Html->link('Create an Account!', [
                                'controller' => 'Users',
                                'action' => 'register'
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
