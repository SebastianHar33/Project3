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
                <h1 class="page-header-title"><?= h($agency->name) ?></h1>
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
                    <?= $this->Html->link(__('Edit Agency'), ['action' => 'edit', $agency->id], [
                        'class' => 'btn btn-outline-primary w-100 mb-2'
                    ]) ?>
                    <?= $this->Form->postLink(
                        __('Delete Agency'),
                        ['action' => 'delete', $agency->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $agency->name),
                            'class' => 'btn btn-outline-danger w-100 mb-2'
                        ]
                    ) ?>
                    <?= $this->Html->link(__('List Agencies'), ['action' => 'index'], [
                        'class' => 'btn btn-outline-primary w-100 mb-2'
                    ]) ?>
                    <?= $this->Html->link(__('New Agency'), ['action' => 'add'], [
                        'class' => 'btn btn-outline-success w-100'
                    ]) ?>
                </div>
            </aside>
        </div>
        <!-- End Side Navigation -->

        <!-- Main Content -->
        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?= __('Agency Details') ?></h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th><?= __('Name') ?></th>
                            <td><?= h($agency->name) ?></td>
                        </tr>
                        <tr>
                            <th><?= __('Email') ?></th>
                            <td><?= h($agency->email) ?></td>
                        </tr>
                        <tr>
                            <th><?= __('Phone') ?></th>
                            <td><?= h($agency->phone) ?></td>
                        </tr>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <td><?= $this->Number->format($agency->id) ?></td>
                        </tr>
                        <tr>
                            <th><?= __('Created') ?></th>
                            <td><?= h($agency->created) ?></td>
                        </tr>
                        <tr>
                            <th><?= __('Modified') ?></th>
                            <td><?= h($agency->modified) ?></td>
                        </tr>
                    </table>

                    <?php if (!empty($agency->jobs)): ?>
                        <div class="related mt-4">
                            <h4><?= __('Related Jobs') ?></h4>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><?= __('Id') ?></th>
                                            <th><?= __('Title') ?></th>
                                            <th><?= __('Type') ?></th>
                                            <th><?= __('Location') ?></th>
                                            <th><?= __('Start Time') ?></th>
                                            <th><?= __('End Time') ?></th>
                                            <th><?= __('Rate') ?></th>
                                            <th><?= __('Status') ?></th>
                                            <th class="actions"><?= __('Actions') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($agency->jobs as $job): ?>
                                            <tr>
                                                <td><?= h($job->id) ?></td>
                                                <td><?= h($job->title) ?></td>
                                                <td><?= h($job->type) ?></td>
                                                <td><?= h($job->location) ?></td>
                                                <td><?= h($job->dateStartTime) ?></td>
                                                <td><?= h($job->dateEndTime) ?></td>
                                                <td><?= h($job->rate) ?></td>
                                                <td><?= h($job->status) ?></td>
                                                <td class="actions">
                                                    <?= $this->Html->link(__('View'), ['controller' => 'Jobs', 'action' => 'view', $job->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                                                    <?= $this->Html->link(__('Edit'), ['controller' => 'Jobs', 'action' => 'edit', $job->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Jobs', 'action' => 'delete', $job->id], ['confirm' => __('Are you sure?'), 'class' => 'btn btn-sm btn-danger']) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- End Main Content -->
    </div>
</div>
