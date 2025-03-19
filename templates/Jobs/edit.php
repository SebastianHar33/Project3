<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Job $job
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 */
?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Edit</h5>
        <div class="">
            <?= $this->Html->link(__('List Current Jobs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Completed Jobs'), ['action' => 'list'], ['class' => 'side-nav-item']) ?>
        </div>
    </div>
    <div class="card-body">
        <div class="inquiry form content">
            <?= $this->Form->create($job, ['class' => 'form-horizontal']) ?>
            <fieldset>
                <?php
                echo $this->Form->control('dateStartTime', [
                    'label' => 'Start Date & Time',
                    'type' => 'datetime-local',
                    'class' => 'form-control',
                    'value' => $job->dateStartTime ? $job->dateStartTime->format('Y-m-d\TH:i') : null
                ]);
                echo $this->Form->control('paymentStatus', [
                    'label' => 'Payment Status',
                    'options' => ['Received' => 'Received', 'Invoiced' => 'Invoiced', 'Billable' => 'Billable'],
                    'empty' => 'Select Payment Status',
                    'class' => 'form-control'
                ]);
                echo $this->Form->control('rate', [
                    'label' => 'Pay Rate ($)',
                    'type' => 'number',
                    'step' => '0.01',
                    'class' => 'form-control'
                ]);
                echo $this->Form->control('duration', [
                    'label' => 'Duration (Hours)',
                    'type' => 'number',
                    'step' => '0.5',
                    'class' => 'form-control'
                ]);
                ?>
            </fieldset>
            </br>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>

</div>

