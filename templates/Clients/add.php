<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
$session = $this->getRequest()->getSession();
$duplicates = $session->read('DuplicateFields');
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
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Clients'), ['controller' => 'Clients', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Add Client') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Add Client') ?></h1>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
            </div>
        </div>
    </div>

    <div class="row gx-3 gy-4">
        <!-- Side Nav -->
        <div class="col-12 col-md-3">
            <aside class="card h-100">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?= __('Actions') ?></h4>
                </div>
                <div class="card-body">
                    <?= $this->Html->link(__('List Clients'), ['action' => 'index'], [
                        'class' => 'btn btn-outline-primary w-100'
                    ]) ?>
                </div>
            </aside>
        </div>

        <!-- Main Form Column -->
        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?= __('Add Client') ?></h4>
                </div>
                <div class="card-body">
                    <?= $this->Form->create($client, ['id' => 'agencyForm']) ?>
                    <fieldset>
                        <legend><?= __('Client Details') ?></legend>
                        <div class="row gx-2 gy-3">
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('name', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Name'), 'class' => 'form-label'],
                                    'placeholder' => 'Name of Client/Agency'
                                ]) ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('email', [
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Email'), 'class' => 'form-label'],
                                    'placeholder' => 'example@example.com'
                                ]) ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <?= $this->Form->control('phone', [
                                    'type' => 'text',
                                    'id' => 'phoneInput',
                                    'class' => 'form-control',
                                    'label' => ['text' => __('Phone'), 'class' => 'form-label'],
                                    'maxlength' => 10,
                                    'minlength' => 8,
                                    'pattern' => '[0-9]{8,10}',
                                    'title' => __('Phone number must be 8–10 digits'),
                                    'placeholder' => '04XXXXXXXX'
                                ]) ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label"><?= __('Type') ?></label>
                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                        <label class="btn btn-outline-primary flex-fill <?= ($client === 'Agency') ? 'active' : '' ?>">
                                            <input type="radio" name="type" value="Agency" autocomplete="off" required <?= ($client === 'Agency') ? 'checked' : '' ?>>
                                            <?= __('Agency') ?>
                                        </label>
                                        <label class="btn btn-outline-primary flex-fill <?= ($client === 'Private') ? 'active' : '' ?>">
                                            <input type="radio" name="type" value="Private" autocomplete="off" required <?= ($client === 'Private') ? 'checked' : '' ?>>
                                            <?= __('Private') ?>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-4">
                        <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary w-100 w-sm-auto']) ?>
                    </div>
                    <?= $this->Form->hidden('confirm_duplicate', ['value' => '0', 'id' => 'confirmDuplicate']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Duplicate Confirmation -->
<?php if (!empty($duplicates)): ?>
<div class="modal fade" id="duplicateModal" tabindex="-1" aria-labelledby="duplicateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header">
                <h5 class="modal-title" id="duplicateModalLabel"><?= __('Duplicate Detected') ?></h5>
            </div>
            <div class="modal-body">
                <p><?= __('The following field(s) already exist:') ?></p>
                <ul>
                    <?php foreach ($duplicates as $field => $value): ?>
                        <li><strong><?= ucfirst($field) ?>:</strong> <?= h($value) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><?= __('Do you still want to add this client?') ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelAddBtn"><?= __('Cancel') ?></button>
                <button type="button" class="btn btn-primary" id="confirmAddBtn"><?= __('Yes, Add Anyway') ?></button>
            </div>
        </div>
    </div>
</div>
<?php $session->delete('DuplicateFields'); ?>
<?php endif; ?>

<!-- JS Section -->
<?= $this->Html->scriptBlock("
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('agencyForm');
        const phoneInput = document.getElementById('phoneInput');

        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                // Remove any non-digit characters and limit to 10 digits
                this.value = this.value.replace(/[^\\d]/g, '').slice(0, 10);
            });
        }

        const modalEl = document.getElementById('duplicateModal');
        if (modalEl) {
            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            document.getElementById('confirmAddBtn')?.addEventListener('click', function () {
                document.getElementById('confirmDuplicate').value = '1';
                bsModal.hide();
                form.submit();
            });

            document.getElementById('cancelAddBtn')?.addEventListener('click', function () {
                bsModal.hide();
            });
        }
    });
") ?>
