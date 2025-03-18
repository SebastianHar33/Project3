<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Agency> $agencies
 */
?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Agencies') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Agencies') ?></h1>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Row: Search + New Agency Button -->
    <div class="row mb-3 gx-2 gy-2">
        <div class="col-12 col-sm-6">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi-search"></i>
                </span>
                <input
                    type="search"
                    class="form-control"
                    placeholder="<?= __('Search Agencies') ?>"
                    aria-label="<?= __('Search Agencies') ?>"
                />
            </div>
        </div>
        <div class="col-12 col-sm-6 text-sm-end">
            <!-- Use w-100 on small devices to make the button full-width, and revert to auto width on larger screens -->
            <?= $this->Html->link(__('New Agency'), ['action' => 'add'], ['class' => 'btn btn-primary w-100 w-sm-auto']) ?>
        </div>
    </div>
    <!-- End Row -->

    <!-- Agencies Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= __('Agencies') ?></h5>
        </div>
        <div class="card-body p-0">
            <!-- .table-responsive adds a horizontal scrollbar on smaller devices -->
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th><?= $this->Paginator->sort('id') ?></th>
                            <th><?= $this->Paginator->sort('name') ?></th>
                            <th><?= $this->Paginator->sort('email') ?></th>
                            <th><?= $this->Paginator->sort('phone') ?></th>
                            <th><?= $this->Paginator->sort('created') ?></th>
                            <th><?= $this->Paginator->sort('modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agencies as $agency): ?>
                            <tr>
                                <td><?= $this->Number->format($agency->id) ?></td>
                                <td><?= h($agency->name) ?></td>
                                <td><?= h($agency->email) ?></td>
                                <td><?= h($agency->phone) ?></td>
                                <td><?= h($agency->created) ?></td>
                                <td><?= h($agency->modified) ?></td>
                                <td class="actions">
                                    <?= $this->Html->link(__('View'), ['action' => 'view', $agency->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $agency->id], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $agency->id], [
                                        'class'   => 'btn btn-outline-danger btn-sm',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $agency->id)
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($agencies)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <?= __('No agencies found.') ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
            <div class="row justify-content-center justify-content-sm-between align-items-sm-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <div class="d-flex justify-content-center justify-content-sm-start align-items-center">
                        <small class="me-2"><?= __('Showing:') ?></small>
                        <small class="text-secondary me-2">
                            <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?>
                        </small>
                    </div>
                </div>
                <div class="col-sm-auto">
                    <ul class="pagination mb-0">
                        <?= $this->Paginator->first('<< ' . __('first')) ?>
                        <?= $this->Paginator->prev('< ' . __('previous')) ?>
                        <?= $this->Paginator->numbers() ?>
                        <?= $this->Paginator->next(__('next') . ' >') ?>
                        <?= $this->Paginator->last(__('last') . ' >>') ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
