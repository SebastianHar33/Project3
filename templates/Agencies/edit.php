<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Agency $agency
 */
?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <h1 class="page-header-title"><?= __('Edit Agency') ?></h1>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <div class="row gx-3 gy-4">
        <!-- Side Navigation -->
        <div class="col-12 col-md-3">
            <aside class="card h-100">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?= __('Actions') ?></h4>
                </div>
                <div class="card-body">
                    <?= $this->Form->postLink(
                        __('Delete'),
                        ['action' => 'delete', $agency->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $agency->id),
                            'class' => 'btn btn-outline-danger w-100 mb-2'
                        ]
                    ) ?>
                    <?= $this->Html->link(__('List Agencies'), ['action' => 'index'], [
                        'class' => 'btn btn-outline-primary w-100'
                    ]) ?>
                </div>
            </aside>
        </div>
        <!-- End Side Navigation -->

        <!-- Main Form -->
        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?= __('Edit Agency') ?></h4>
                </div>
                <div class="card-body">
                    <?= $this->Form->create($agency) ?>
                    <fieldset>
                        <legend><?= __('Agency Details') ?></legend>
                        <div class="row gx-2 gy-3">
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('name', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Name'), 'class' => 'form-label']
                                ]) ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('email', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Email'), 'class' => 'form-label']
                                ]) ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('phone', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Phone'), 'class' => 'form-label']
                                ]) ?>
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-4">
                        <?= $this->Form->button(__('Submit'), [
                            'class' => 'btn btn-primary w-100 w-sm-auto'
                        ]) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
        <!-- End Main Form -->
    </div>
</div>
