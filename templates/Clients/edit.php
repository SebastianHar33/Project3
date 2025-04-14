<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <h1 class="page-header-title"><?= __('Edit Client') ?></h1>
            </div>
        </div>
    </div>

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
                        ['action' => 'delete', $client->id],
                        [
                            'confirm' => __('Are you sure you want to delete {0}?', $client->name),
                            'class' => 'btn btn-outline-danger w-100 mb-2'
                        ]
                    ) ?>
                    <?= $this->Html->link(__('List Clients'), ['action' => 'index'], [
                        'class' => 'btn btn-outline-primary w-100'
                    ]) ?>
                </div>
            </aside>
        </div>

        <!-- Main Form -->
        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?= __('Edit Client') ?></h4>
                </div>
                <div class="card-body">
                    <?= $this->Form->create($client, ['id' => 'agencyEditForm']) ?>
                    <fieldset>
                        <legend><?= __('Client Details') ?></legend>
                        <div class="row gx-2 gy-3">
                            <!-- Name Input -->
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('name', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Name'), 'class' => 'form-label']
                                ]) ?>
                            </div>
                            <!-- Email Input -->
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('email', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Email'), 'class' => 'form-label']
                                ]) ?>
                            </div>
                            <!-- Phone Input -->
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('phone', [
                                    'type' => 'tel',
                                    'id' => 'phoneInput',
                                    'class' => 'form-control mb-2',
                                    'label' => ['text' => __('Phone'), 'class' => 'form-label'],
                                    'maxlength' => 10,
                                    'minlength' => 8,
                                    'pattern' => '[0-9]{8,10}',
                                    'title' => __('Phone number must be 8–10 digits')
                                ]) ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <!-- Multiple choice for client type using radio buttons, stacked vertically -->
                                <div class="mb-2">
                                    <label class="form-label"><?= __('Type') ?></label>
                                    <?= $this->Form->control('type', [
                                        'type' => 'radio',
                                        'options' => [
                                            'Agency' => 'Agency',
                                            'Private' => 'Private'
                                        ],
                                        'legend' => false,
                                        'label' => false,
                                        'templates' => [
                                            'radioWrapper' => '<div class="form-check mb-2">{{label}}</div>',
                                            'radio' => '<input type="radio" name="{{name}}" value="{{value}}"{{attrs}} class="form-check-input"/>',
                                            'radioLabel' => '<label class="form-check-label" for="{{id}}">{{text}}</label>',
                                        ]
                                    ]) ?>
                                </div>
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
    </div>
</div>

<!-- JS: Restrict to digits only -->
<?= $this->Html->scriptBlock("
    document.addEventListener('DOMContentLoaded', function () {
        const phoneInput = document.getElementById('phoneInput');
        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                this.value = this.value.replace(/[^\\d]/g, '').slice(0, 10);
            });
        }
    });
") ?>
