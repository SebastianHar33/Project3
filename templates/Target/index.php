<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Target> $target
 */
?>
<div class="target index content">
    <?= $this->Html->link(__('New Target'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Target') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('target') ?></th>
                    <th><?= $this->Paginator->sort('month') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($target as $target): ?>
                <tr>
                    <td><?= $this->Number->format($target->id) ?></td>
                    <td><?= $this->Number->format($target->target) ?></td>
                    <td><?= h($target->month) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $target->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $target->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $target->id], ['confirm' => __('Are you sure you want to delete # {0}?', $target->id)]) ?>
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