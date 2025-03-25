<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Target $target
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Target'), ['action' => 'edit', $target->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Target'), ['action' => 'delete', $target->id], ['confirm' => __('Are you sure you want to delete # {0}?', $target->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Target'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Target'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="target view content">
            <h3><?= h($target->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($target->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Target') ?></th>
                    <td><?= $this->Number->format($target->target) ?></td>
                </tr>
                <tr>
                    <th><?= __('Month') ?></th>
                    <td><?= h($target->month) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>