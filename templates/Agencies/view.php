<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Agency $agency
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Agency'), ['action' => 'edit', $agency->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Agency'), ['action' => 'delete', $agency->id], ['confirm' => __('Are you sure you want to delete # {0}?', $agency->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Agencies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Agency'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="agencies view content">
            <h3><?= h($agency->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($agency->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($agency->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone') ?></th>
                    <td><?= h($agency->phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($agency->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($agency->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($agency->modified) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Jobs') ?></h4>
                <?php if (!empty($agency->jobs)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('Title') ?></th>
                            <th><?= __('Type') ?></th>
                            <th><?= __('Location') ?></th>
                            <th><?= __('DateStartTime') ?></th>
                            <th><?= __('DateEndTime') ?></th>
                            <th><?= __('Rate') ?></th>
                            <th><?= __('Duration') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Estimate') ?></th>
                            <th><?= __('Notes') ?></th>
                            <th><?= __('PaymentStatus') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($agency->jobs as $job) : ?>
                        <tr>
                            <td><?= h($job->id) ?></td>
                            <td><?= h($job->agency_id) ?></td>
                            <td><?= h($job->title) ?></td>
                            <td><?= h($job->type) ?></td>
                            <td><?= h($job->location) ?></td>
                            <td><?= h($job->dateStartTime) ?></td>
                            <td><?= h($job->dateEndTime) ?></td>
                            <td><?= h($job->rate) ?></td>
                            <td><?= h($job->duration) ?></td>
                            <td><?= h($job->status) ?></td>
                            <td><?= h($job->estimate) ?></td>
                            <td><?= h($job->notes) ?></td>
                            <td><?= h($job->paymentStatus) ?></td>
                            <td><?= h($job->created) ?></td>
                            <td><?= h($job->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Jobs', 'action' => 'view', $job->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Jobs', 'action' => 'edit', $job->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Jobs', 'action' => 'delete', $job->id], ['confirm' => __('Are you sure you want to delete # {0}?', $job->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>