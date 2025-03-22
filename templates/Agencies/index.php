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

    <!-- Search and New Agency Button -->
    <div class="row mb-4 gx-3 gy-3 align-items-stretch">
        <div class="col-12 col-lg-9">
            <?= $this->Form->create(null, ['type' => 'get']) ?>
            <div class="input-group h-100 shadow-sm">
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="<?= __('Search Agencies') ?>"
                    value="<?= h($this->request->getQuery('search')) ?>"
                    aria-label="<?= __('Search Agencies') ?>"
                />
                <button class="btn btn-outline-primary" type="submit" aria-label="<?= __('Search') ?>">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <?= $this->Form->end() ?>
        </div>
        <div class="col-12 col-lg-3 text-lg-end">
            <?= $this->Html->link(__('New Agency'), ['action' => 'add'], [
                'class' => 'btn btn-primary w-100 w-lg-auto h-100 shadow-sm'
            ]) ?>
        </div>
    </div>
    <!-- End Search and New Agency Button -->

    <!-- Agencies Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= __('Agencies') ?></h5>
        </div>
        <div class="card-body p-0">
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
            <div class="row justify-content-between align-items-center">
                <!-- Showing Info & Limit Dropdown -->
                <div class="col-md-auto mb-3 mb-md-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="text-secondary"><?= __('Showing:') ?></span>

                        <?= $this->Form->create(null, ['type' => 'get', 'id' => 'limitForm', 'class' => 'd-inline']) ?>
                        <?= $this->Form->control('limit', [
                            'type' => 'select',
                            'label' => false,
                            'value' => $this->request->getQuery('limit'),
                            'options' => [10 => 10, 15 => 15, 20 => 20],
                            'class' => 'form-select form-select-sm w-auto mx-1',
                            'onchange' => 'document.getElementById("limitForm").submit();'
                        ]) ?>
                        <?= $this->Form->end() ?>

                        <span class="text-secondary"><?= __('of') ?></span>
                        <span class="fw-semibold"><?= $this->Paginator->counter('{{count}}') ?></span>
                    </div>
                </div>

                <!-- Pagination Navigation -->
                <div class="col-md-auto">
                    <nav aria-label="Pagination">
                        <ul class="pagination mb-0">
                            <li class="page-item">
                                <?= $this->Paginator->prev('<span class="page-link">Prev</span>',
                                ['escape' => false, 'tag' => 'li', 'class' => 'page-item']) ?>
                            </li>

                            <?= $this->Paginator->numbers([
                                'modulus' => 3,
                                'first' => 1,
                                'last' => 1,
                                'templates' => [
                                    'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                                    'current' => '<li class="page-item active"><a class="page-link" href="#">{{text}}</a></li>'
                                ]
                            ]) ?>

                            <?= $this->Paginator->next('<span class="page-link">Next</span>',
                            ['escape' => false, 'tag' => 'li', 'class' => 'page-item']) ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
