<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequestFile $requestFile
 * @var string[]|\Cake\Collection\CollectionInterface $requests
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $requestFile->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $requestFile->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Request Files'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requestFiles form content">
            <?= $this->Form->create($requestFile) ?>
            <fieldset>
                <legend><?= __('Edit Request File') ?></legend>
                <?php
                    echo $this->Form->control('request_id', ['options' => $requests]);
                    echo $this->Form->control('file_name');
                    echo $this->Form->control('file_path');
                    echo $this->Form->control('mime_type');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
