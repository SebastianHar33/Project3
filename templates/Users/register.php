<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8 col-md-10">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                        </div>
                        <?= $this->Form->create($user, ['class' => 'user']) ?>
                        <div class="form-group">
                            <?= $this->Form->control('name', [
                                'class' => 'form-control form-control-user',
                                'placeholder' => 'Name',
                                'label' => false,
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('email', [
                                'class' => 'form-control form-control-user',
                                'placeholder' => 'Email Address',
                                'label' => false,
                                'required' => true,
                                'type' => 'email'
                            ]) ?>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <?= $this->Form->control('password', [
                                    'class' => 'form-control form-control-user',
                                    'placeholder' => 'Password',
                                    'label' => false,
                                    'required' => true
                                ]) ?>
                            </div>
                            <div class="col-sm-6">
                                <?= $this->Form->control('confirm_password', [
                                    'class' => 'form-control form-control-user',
                                    'placeholder' => 'Confirm Password',
                                    'label' => false,
                                    'required' => true,
                                    'type' => 'password'
                                ]) ?>
                            </div>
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
