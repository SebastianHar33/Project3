<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequestFile $requestFile
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Request File'), ['action' => 'edit', $requestFile->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Request File'), ['action' => 'delete', $requestFile->id], ['confirm' => __('Are you sure you want to delete # {0}?', $requestFile->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Request Files'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Request File'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requestFiles view content">
            <h3><?= h($requestFile->file_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Request') ?></th>
                    <td><?= $requestFile->hasValue('request') ? $this->Html->link($requestFile->request->name, ['controller' => 'Requests', 'action' => 'view', $requestFile->request->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('File Name') ?></th>
                    <td><?= h($requestFile->file_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('File Path') ?></th>
                    <td><?= h($requestFile->file_path) ?></td>
                </tr>
                <tr>
                    <th><?= __('Mime Type') ?></th>
                    <td><?= h($requestFile->mime_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($requestFile->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($requestFile->created) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>