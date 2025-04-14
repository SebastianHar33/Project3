<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Job $job
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Job'), ['action' => 'edit', $job->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Job'), ['action' => 'delete', $job->id], ['confirm' => __('Are you sure you want to delete # {0}?', $job->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Jobs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Job'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jobs view content">
            <h3><?= h($job->title) ?></h3>
            <table>
                <tr>
                    <th><?= __('Client') ?></th>
                    <td>
                        <?= $job->has('agency') ? $this->Html->link(
                            $job->agency->name,
                            ['controller' => 'Clients', 'action' => 'view', $job->agency->id]
                        ) : '' ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Title') ?></th>
                    <td><?= h($job->title) ?></td>
                </tr>
                <tr>
                    <th><?= __('Client Type') ?></th>
                    <td>
                        <?= $job->has('agency') && isset($job->agency->type) ? h($job->agency->type) : '' ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Location') ?></th>
                    <td><?= h($job->location) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($job->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('PaymentStatus') ?></th>
                    <td><?= h($job->paymentStatus) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($job->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Rate') ?></th>
                    <td><?= $job->rate === null ? '' : $this->Number->format($job->rate) ?></td>
                </tr>
                <tr>
                    <th><?= __('Duration') ?></th>
                    <td><?= $job->duration === null ? '' : $this->Number->format($job->duration) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estimate') ?></th>
                    <td><?= $job->estimate === null ? '' : $this->Number->format($job->estimate) ?></td>
                </tr>
                <tr>
                    <th><?= __('DateStartTime') ?></th>
                    <td><?= h($job->dateStartTime) ?></td>
                </tr>
                <tr>
                    <th><?= __('DateEndTime') ?></th>
                    <td><?= h($job->dateEndTime) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($job->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($job->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($job->notes)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
