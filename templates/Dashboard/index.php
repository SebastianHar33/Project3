<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dashboard> $dashboard
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
?>

<div class="container-fluid mt-4">

    <div class="mb-4">
            <h2 class="font-weight-bold text-dark">
                <?= $greeting ?>, <?= h($user) ?> <span class="wave">👋</span>
            </h2>
        <p class="text-muted mb-0">Here is what is happening today</p>
    </div>

    <div class="row mb-4 align-items-center">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-calendar-alt fa-2x text-info mr-3"></i>
                    <div>
                        <h6 class="text-muted mb-1">Upcoming Jobs This Week</h6>
                        <h4 class="mb-0 font-weight-bold text-dark"><?= h($upcomingJobsCount) ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <?php if (strtolower($userEmail) === 'taniapineda.stuart@gmail.com'): ?>
            <div class="d-flex justify-content-end flex-wrap">
                <a href="<?= $this->Url->build(['plugin' => 'ContentBlocks', 'controller' => 'ContentBlocks', 'action' => 'index']) ?>"
                   class="btn btn-outline-primary mr-2 mb-2 d-flex align-items-center">
                    <i class="fas fa-edit mr-1"></i> Edit Website Content
                </a>
                <a href="<?= $this->Url->build(['controller' => 'Clients', 'action' => 'add']) ?>"
                   class="btn btn-outline-primary mr-2 mb-2 d-flex align-items-center">
                    <i class="fas fa-user-plus mr-1"></i> Add Client
                </a>
                <a href="<?= $this->Url->build(['controller' => 'Jobs', 'action' => 'index']) ?>"
                   class="btn btn-outline-primary mb-2 d-flex align-items-center">
                    <i class="fas fa-list mr-1"></i> View Upcoming Jobs
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted mb-0">Set Daily Target</h6>
                        <button class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#setDailyTargetModal">
                            Set Daily Target
                        </button>
                    </div>
                    <h4 class="small font-weight-bold">
                        Potential Today: $<?= h(number_format($dailyEarned, 2)) ?>
                        <span class="float-right">$<?= h(number_format($dailyTarget, 2)) ?> Goal</span>
                    </h4>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar <?= $dailyProgress < 50 ? 'bg-warning' : ($dailyProgress < 80 ? 'bg-primary' : 'bg-success') ?>"
                             style="width: <?= h($dailyProgress) ?>%"
                             aria-valuenow="<?= h($dailyProgress) ?>"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                    <small class="text-muted"><?= h(round($dailyProgress, 2)) ?>% of your target reached</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted mb-0">Set Monthly Target</h6>
                        <button class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#SetMonthlyTargetModal">
                            Set Monthly Target
                        </button>
                    </div>
                    <h4 class="small font-weight-bold">
                        Earned This Month: $<?= h(number_format($totalEarned, 2)) ?>
                        <span class="float-right">$<?= h(number_format($targetIncome, 2)) ?> Goal</span>
                    </h4>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar <?= $progress < 50 ? 'bg-warning' : ($progress < 80 ? 'bg-primary' : 'bg-success') ?>"
                             style="width: <?= h($progress) ?>%"
                             aria-valuenow="<?= h($progress) ?>"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                    <small class="text-muted"><?= h(round($progress, 2)) ?>% of your monthly target reached</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="font-weight-bold text-primary mb-0">Scheduled Jobs Today</h6>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($jobsToday)): ?>
                <ul class="list-group list-group-flush">
                    <?php $todayTotalEstimate = 0; ?>
                    <?php foreach ($jobsToday as $job): ?>
                        <?php $jobEstimate = $job->rate * $job->duration; $todayTotalEstimate += $jobEstimate; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= h($clients[$job->agency_id] ?? 'Unknown Client') ?></strong> – <?= h($job->title) ?>
                                <div class="text-muted small mt-1"><strong>Start Time:</strong> <?= h($job->dateStartTime->format('H:i')) ?></div>
                            </div>
                            <span class="badge badge-primary">$<?= number_format($jobEstimate, 2) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                        <strong>Total Estimated</strong>
                        <strong>$<?= number_format($todayTotalEstimate, 2) ?></strong>
                    </li>
                </ul>
            <?php else: ?>
                <div class="p-3">
                    <p class="text-muted mb-0">No jobs scheduled for today.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="setDailyTargetModal" tabindex="-1" role="dialog" aria-labelledby="setDailyTargetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content p-4 shadow border-0">
            <?= $this->Form->create(null, ['url' => ['controller' => 'Dashboard', 'action' => 'setDailyTarget'], 'id' => 'dailyTargetForm']) ?>
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="setDailyTargetModalLabel">Set Daily Target</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <?= $this->Form->control('dailyTarget', [
                    'label' => 'New Daily Target ($)',
                    'class' => 'form-control',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => 0
                ]) ?>
            </div>
            <div class="modal-footer">
                <?= $this->Form->button('Save Target', ['class' => 'btn btn-primary']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>


<div class="modal fade" id="SetMonthlyTargetModal" tabindex="-1" role="dialog" aria-labelledby="SetMonthlyTargetModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content p-4 shadow border-0">
            <?= $this->Form->create(null, ['url' => ['controller' => 'Dashboard', 'action' => 'setTarget'], 'id' => 'monthlyTargetForm']) ?>
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="setMonthlyTargetModalLabel">Set Monthly Target</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <?= $this->Form->control('target', [
                    'label' => 'New Monthly Target ($)',
                    'class' => 'form-control',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => 0
                ]) ?>
            </div>
            <div class="modal-footer">
                <?= $this->Form->button('Save Target', ['class' => 'btn btn-primary']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<div class="modal fade" id="monthlyTargetReachedModal" tabindex="-1" role="dialog" aria-labelledby="monthlyTargetReachedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="monthlyTargetReachedLabel">🎉 Great Work!</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <p class="lead">You've reached your monthly target of <strong>$<?= number_format($targetIncome, 2) ?></strong> 🎯</p>
                <p>Awesome effort this month — take a well-deserved rest! 😌</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-outline-success" data-dismiss="modal">Thanks!</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dailyTargetReachedModal" tabindex="-1" role="dialog" aria-labelledby="dailyTargetReachedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="dailyTargetReachedLabel">🎉 Daily Target Reached!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">💪</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="lead mb-1">
                    You've reached your daily target of
                    <strong>$<?= number_format($dailyTarget, 2) ?></strong> 🌟
                </p>
                <p class="text-muted mb-0">Awesome job today — take a breather! 😎</p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-outline-success px-4 py-2 font-weight-bold" data-dismiss="modal">
                    Thanks!
                </button>
            </div>
        </div>
    </div>
</div>


<?php if (!empty($showTargetPopup)): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            $('#monthlyTargetReachedModal').modal('show');
        });
    </script>
<?php endif; ?>

<?php if (!empty($showDailyTargetPopup)): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            $('#dailyTargetReachedModal').modal('show');
        });
    </script>
<?php endif; ?>
