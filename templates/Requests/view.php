<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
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
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Requests'), ['controller' => 'Requests', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('View') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= h($request->name) ?></h1>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
            </div>
        </div>
    </div>

    <div class="row gx-3 gy-4">
        <div class="col-12 col-md-3">
            <aside class="card h-100">
                <div class="card-header">
                    <h4 class="card-title mb-0">Actions</h4>
                </div>
                <div class="card-body">
                    <?= $this->Html->link(__('Back to Requests'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary w-100 mb-2']) ?>

                    <?php if ($request->status !== 'Accepted' && $request->status !== 'Rejected'): ?>
                        <?= $this->Form->postLink(__('Accept Request'), ['action' => 'accept', $request->id], [
                            'class' => 'btn btn-success w-100 mb-2',
                            'confirm' => __('Are you sure you want to accept this request and create a job?')
                        ]) ?>
                        <?= $this->Form->postLink(__('Reject Request'), ['action' => 'reject', $request->id], [
                            'class' => 'btn btn-danger w-100',
                            'confirm' => __('Are you sure you want to reject this request?')
                        ]) ?>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled><?= __('Action Completed') ?></button>
                    <?php endif; ?>
                </div>
            </aside>
        </div>

        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Request Details</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Name</th>
                            <td><?= h($request->name) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= h($request->email) ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?= h($request->phone) ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if ($request->status === 'Accepted'): ?>
                                    <span class="badge badge-success"><?= __('Accepted') ?></span>
                                <?php elseif ($request->status === 'Rejected'): ?>
                                    <span class="badge badge-danger"><?= __('Rejected') ?></span>
                                <?php else: ?>
                                    <span class="badge badge-warning"><?= __('Pending') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Mode</th>
                            <td><?= h($request->mode) ?></td>
                        </tr>
                        <tr>
                            <th>Reference</th>
                            <td><?= h($request->reference) ?></td>
                        </tr>
                        <?php if (strtolower($request->mode) !== 'translation'): ?>
                            <tr>
                                <th>Duration</th>
                                <td><?= h($request->duration) ?> hrs</td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <th><?= strtolower($request->mode) === 'translation' ? 'Deadline' : 'Start Time' ?></th>
                            <td><?= h($request->date->format($request->mode === 'Translation' ? 'd/m/Y' : 'd/m/Y g:i A')) ?></td>
                        </tr>
                        <tr>
                            <th>Created</th>
                            <td><?= h($request->created->format('d/m/Y g:i A')) ?></td>
                        </tr>
                        <?php if (!empty($request->request_files)): ?>
                            <tr>
                                <th>Uploaded Files</th>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        <?php foreach ($request->request_files as $file): ?>
                                            <li>
                                                <a href="<?= $this->Url->build('/uploads/' . h($file->file_path), ['fullBase' => true]) ?>" target="_blank">
                                                    <?= h($file->file_name) ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                            </tr>
                        <?php endif; ?>


                    </table>

                    <div class="mt-4">
                        <h5>Additional Notes</h5>
                        <div class="p-3 bg-light border rounded">
                            <?= $this->Text->autoParagraph(h($request->notes ?: 'No additional notes.')); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
