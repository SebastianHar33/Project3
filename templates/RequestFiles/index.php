<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\RequestFile> $requestFiles
 */
?>
<div class="requestFiles index content">
    <?= $this->Html->link(__('New Request File'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Request Files') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('request_id') ?></th>
                    <th><?= $this->Paginator->sort('file_name') ?></th>
                    <th><?= $this->Paginator->sort('file_path') ?></th>
                    <th><?= $this->Paginator->sort('mime_type') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requestFiles as $requestFile): ?>
                <tr>
                    <td><?= $this->Number->format($requestFile->id) ?></td>
                    <td><?= $requestFile->hasValue('request') ? $this->Html->link($requestFile->request->name, ['controller' => 'Requests', 'action' => 'view', $requestFile->request->id]) : '' ?></td>
                    <td><?= h($requestFile->file_name) ?></td>
                    <td><?= h($requestFile->file_path) ?></td>
                    <td><?= h($requestFile->mime_type) ?></td>
                    <td><?= h($requestFile->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $requestFile->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $requestFile->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $requestFile->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $requestFile->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>