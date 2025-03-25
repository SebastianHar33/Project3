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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $target->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $target->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Target'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="target form content">
            <?= $this->Form->create($target) ?>
            <fieldset>
                <legend><?= __('Edit Target') ?></legend>
                <?php
                    echo $this->Form->control('target');
                    echo $this->Form->control('month');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
