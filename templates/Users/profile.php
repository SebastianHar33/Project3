<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('My Profile') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('My Profile') ?></h1>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
                </div>
                <div class="card-body">
                    <?= $this->Form->create($user) ?>
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">Name</label>
                        <div class="col-sm-9">
                            <?= $this->Form->control('name', [
                                'class' => 'form-control',
                                'label' => false,
                                'required' => true
                            ]) ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="email" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <?= $this->Form->control('email', [
                                'class' => 'form-control',
                                'label' => false,
                                'readonly' => true,
                                'disabled' => true
                            ]) ?>
                            <small class="form-text text-muted">Email address cannot be changed as it is used for login.</small>
                        </div>
                    </div>
                    <hr>
                    <h6 class="font-weight-bold">Change Password</h6>
                    <p class="small text-muted mb-3">Leave password fields empty if you don't want to change it.</p>
                    <div class="form-group row">
                        <label for="password" class="col-sm-3 col-form-label">New Password</label>
                        <div class="col-sm-9">
                            <?= $this->Form->control('password', [
                                'class' => 'form-control',
                                'label' => false,
                                'required' => false,
                                'value' => '',
                                'placeholder' => 'Enter new password'
                            ]) ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="confirm_password" class="col-sm-3 col-form-label">Confirm Password</label>
                        <div class="col-sm-9">
                            <?= $this->Form->control('confirm_password', [
                                'class' => 'form-control',
                                'label' => false,
                                'required' => false,
                                'type' => 'password',
                                'value' => '',
                                'placeholder' => 'Confirm new password'
                            ]) ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-9 offset-sm-3">
                            <?= $this->Form->button('Update Profile', [
                                'class' => 'btn btn-primary'
                            ]) ?>
                        </div>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Account Information</h6>
                </div>
                <div class="card-body">
                    <!-- <div class="text-center mb-4">
                        <img class="img-profile rounded-circle" src="<?= $this->Url->image('/img/undraw_profile.svg') ?>" style="width: 150px; height: 150px;">
                    </div> -->
                    <div class="mb-3">
                        <h5 class="font-weight-bold"><?= h($user->name) ?></h5>
                        <p class="text-muted"><?= h($user->email) ?></p>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Account Created:</strong></p>
                        <p class="text-muted"><?= $user->created ? $user->created->format('F d, Y') : 'N/A' ?></p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Last Modified:</strong></p>
                        <p class="text-muted"><?= $user->modified ? $user->modified->format('F d, Y') : 'N/A' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
