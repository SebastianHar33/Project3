<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Job $job
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Jobs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jobs form content">
            <?= $this->Form->create($job) ?>
            <fieldset>
                <legend><?= __('Add Job') ?></legend>
                <?php
                    echo $this->Form->control('agency_id', ['options' => $agencies, 'empty' => true]);
                    echo $this->Form->control('title');
                    // Removed the "type" control here because the job's type is now derived from the associated client.
                    echo $this->Form->control('location');
                    echo $this->Form->control('dateStartTime', ['empty' => true]);
                    echo $this->Form->control('dateEndTime', ['empty' => true]);
                    echo $this->Form->control('rate');
                    echo $this->Form->control('duration');
                    echo $this->Form->control('status');
                    echo $this->Form->control('estimate');
                    echo $this->Form->control('notes');
                    echo $this->Form->control('paymentStatus');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>