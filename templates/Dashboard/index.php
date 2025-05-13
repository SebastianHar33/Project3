<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dashboard> $dashboard
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 * @var iterable<\App\Model\Entity\Job> $weekJobs
 */
use Cake\I18n\FrozenTime;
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

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="font-weight-bold text-primary mb-0">This Week’s Schedule</h6>
        </div>
        <div class="card-body p-2">
            <div class="table-responsive calendar-wrapper">
            <table class="table table-bordered text-center mb-0 calendar-table"
                    style="table-layout:fixed; width:100%">
                <thead class="thead-light">
                <tr>
                    <?php
                    $now    = FrozenTime::now();
                    $wd     = (int)$now->format('N');
                    $monday = $now->subDays($wd - 1)->startOfDay();
                    for ($i = 0; $i < 7; $i++):
                        $d = (clone $monday)->addDays($i);
                    ?>
                    <th class="px-1 py-2"><?= h($d->format('D j M')) ?></th>
                    <?php endfor; ?>
                </tr>
                </thead>
                <tbody class="table table-bordered text-left mb-0">
                <tr style="height:100px;">
                    <?php
                    $startOfWeek = $monday;
                    for ($i = 0; $i < 7; $i++):
                        $day    = (clone $startOfWeek)->addDays($i);
                        $dayStr = $day->format('Y-m-d');
                        $isBlocked  = in_array($dayStr, $blockedDays, true);
                    ?>
                    <td class="schedule-cell position-relative <?= $isBlocked ? 'blocked-cell' : '' ?>"
                        style="height:180px; vertical-align:top; overflow:hidden;">

                        <!-- 1) fixed day number -->
                        <div class="day-number">
                            <small class="text-muted"><?= h($day->format('j')) ?></small>
                        </div>

                    <!-- 2) block/unblock control -->
                        <div class="position-absolute" style="bottom:4px; right:4px; z-index:10;">
                            <?php if (!$isBlocked): ?>
                            <?= $this->Form->postLink(
                                    '<i class="fas fa-times" aria-hidden="true"></i>',
                                    ['action' => 'toggleBlock', $dayStr],
                                    [
                                    'class'      => 'block-day-btn block-icon block',
                                    'escape'     => false,
                                    'title'      => 'Mark day as unavailable',
                                    ]
                                ) ?>
                            <?php else: ?>
                            <?= $this->Form->postLink(
                                    '<i class="fas fa-check" aria-hidden="true"></i>',
                                    ['action' => 'toggleBlock', $dayStr],
                                    [
                                    'class'      => 'block-day-btn block-icon unblock',
                                    'escape'     => false,
                                    'title'      => 'Mark day as available',
                                    ]
                                ) ?>
                            <?php endif; ?>
                        </div>

                        <!-- 3) all overlapping jobs -->
                        <?php foreach ($weekJobs as $job):
                            if (empty($job->dateStartTime)) {
                                continue;
                            }
            
                            // 1) break duration into hours + minutes
                            $total = (float)$job->duration;
                            $hrs   = (int) floor($total);
                            $mins  = (int) round(($total - $hrs) * 60);
            
                            // 2) compute start + end once
                            $start = new FrozenTime($job->dateStartTime);
                            $end   = $job->dateEndTime
                                ? new FrozenTime($job->dateEndTime)
                                : (clone $start)->addHours($hrs)->addMinutes($mins);
            
                            // 3) only render if it overlaps this calendar cell
                            if ($start->format('Y-m-d') <= $dayStr && $end->format('Y-m-d') >= $dayStr):
                                $clientName = $job->client->name ?? $clients[$job->agency_id] ?? '—';
                                $startFmt   = $start->format('j M, H:i');
                                $value      = ($job->rate ?? 0) * ($job->duration ?? 0);
            
                                // 4) multi-day marker
                                $startDay  = $start->startOfDay();
                                $endDay    = $end  ->startOfDay();
                                $totalDays = $startDay->diffInDays($endDay) + 1;
            
                                if ($totalDays > 1) {
                                    $dayDate  = new FrozenTime($dayStr);
                                    $dayIndex = $startDay->diffInDays($dayDate) + 1;
                                    $marker   = "{$dayIndex}/{$totalDays}";
                                } else {
                                    $marker = null;
                                }
                        ?>
                            <button
                            type="button"
                            class="schedule-job-card btn btn-sm btn-block btn-info mb-1 text-truncate text-left"
                            data-toggle="modal"
                            data-target="#jobDetailsModal"
                            data-id="<?= $job->id ?>"
                            data-title="<?= h($job->title) ?>"
                            data-agency="<?= h($clientName) ?>"
                            data-agencyid="<?= h($job->agency_id) ?>"
                            data-duration="<?= h($job->duration) ?>"
                            data-starttime="<?= h($job->dateStartTime->format('Y-m-d\TH:i')) ?>"
                            data-address="<?= h($job->location) ?>"
                            data-notes="<?= h($job->notes) ?>"
                            data-type="<?= h($job->client->type ?? '') ?>"
                            data-rate="<?= h($job->rate) ?>"
                            data-estimate="<?= h($job->estimate) ?>"
                            style="font-size:.90rem; white-space:nowrap;"
                            >
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="flex-grow-1 text-truncate">
                                    <i class="fas fa-briefcase mr-1"></i><?= h($job->title) ?>
                                    <?php if ($marker): ?>
                                        <small class="multi-day-marker text-white-50 ml-1">
                                        (<?= h($marker) ?>)
                                        </small>
                                    <?php endif; ?>
                                </span>
                                <?php if ($job->status === 'Completed'): ?>
                                    <i class="fas fa-check-circle completed-icon"></i>
                                <?php elseif ($job->status === 'Cancelled'): ?>
                                    <i class="fas fa-times-circle cancelled-icon"></i>
                                <?php endif; ?>
                            </div>
                            <small class="d-block text-white-50"><?= h($clientName) ?></small>
                            <small class="d-block text-white-50"><?= h($startFmt) ?></small>
                            <?php if ($job->title === 'Translation'): ?>
                                <small class="d-block font-weight-bold">
                                    $<?= h(number_format($job->estimate ?? 0, 2)) ?>
                                </small>
                            <?php else: ?>
                                <small class="d-block font-weight-bold">
                                    $<?= h(number_format($job->rate ?? 0, 2)) ?>
                                </small>
                            <?php endif; ?>
                            </button>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </td>
                    <?php endfor; ?>
                </tr>
                </tbody>
            </table>
            </div>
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

<!-- Job Details Modal -->
<div class="modal fade" id="jobDetailsModal" tabindex="-1" role="dialog" aria-labelledby="jobDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow rounded-lg">
            <div class="modal-header bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="jobDetailsLabel">
                    <i class="fas fa-briefcase text-primary mr-2"></i> Job Details
                </h5>
                <div class="btn-group">
                    <a
                        href="#"
                        id="addGoogleBtn"
                        data-url-template="https://calendar.google.com/calendar/r/eventedit?text=__TEXT__&dates=__DATES__&details=__DETAILS__&location=__LOCATION__"
                        class="btn btn-large btn-light d-flex align-items-center"
                        target="_blank"
                        rel="noopener noreferrer"
                        >
                        <i class="fas fa-calendar-plus mr-1"></i> Add to Calendar
                    </a>
                    <a 
                        href="#" 
                        id="exportIcsBtn" 
                        data-url-template="<?= h($this->Url->build(['action'=>'exportIcs','__ID__'])) ?>"
                        class="btn btn-large btn-light d-flex align-items-center"
                        >
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Export to iCal
                    </a>
                    <button class="btn btn-large btn-light d-flex align-items-center" id="toggleEditBtn">
                        <i class="fas fa-edit mr-2"></i> Edit
                    </button>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

            <?= $this->Form->create(null, ['url' => ['action' => 'edit'], 'id' => 'quickEditForm']) ?>
            <?= $this->Form->control('id', ['type' => 'hidden', 'id' => 'editJobIdQuick']) ?>

            <div class="modal-body py-4 px-5">
                <h6 class="text-primary font-weight-bold mb-3">Basic Information</h6>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Job Mode</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobTitle"></p>
                            <select class="form-control d-none editable-input" id="editTitleQuick" name="title">
                                <option value="Phone">Phone</option>
                                <option value="On Site">On Site</option>
                                <option value="Video">Video</option>
                                <option value="Translation">Translation</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Client</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobAgency"></p>
                            <select class="form-control d-none editable-input" id="editClientQuick" name="agency_id">
                                <?php foreach ($clients as $id => $name): ?>
                                    <option value="<?= h($id) ?>"><?= h($name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Type</label>
                        <p class="form-display h6 mb-0" id="jobType"></p>
                    </div>
                </div>

                <hr>
                <h6 class="text-primary font-weight-bold mb-3">Time & Payment</h6>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Start Time</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobStartTime"></p>
                            <input type="datetime-local" class="form-control d-none editable-input" id="editStartTimeQuick" name="dateStartTime" />
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Duration</label>
                        <p class="form-display h6 mb-0" id="jobDuration"></p>
                        <div class="position-relative d-none editable-input" id="editDurationGroup">
                            <div class="form-row">
                                <div class="col">
                                    <select class="form-control" name="duration_hours" id="editDurationHoursQuick">
                                        <option value="">Hours</option>
                                        <?php for ($i = 0; $i <= 12; $i++): ?>
                                            <option value="<?= $i ?>"><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <select class="form-control" name="duration_minutes" id="editDurationMinutesQuick">
                                        <option value="0">0 minutes</option>
                                        <option value="15">15 minutes</option>
                                        <option value="30">30 minutes</option>
                                        <option value="45">45 minutes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Hourly Rate ($)</label>
                        <p class="form-display h6 mb-0" id="jobRate"></p>
                        <input type="number" step="0.01" min="1" class="form-control d-none editable-input" id="editRateQuick" name="rate" />
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Job Value ($)</label>
                        <p class="form-display h6 mb-0" id="jobValueDisplay"></p>
                        <input type="number" step="0.01" min="1" class="form-control d-none editable-input" id="editJobValueQuick" name="estimate" />
                    </div>
                </div>

                <hr>
                <h6 class="text-primary font-weight-bold mb-3">Location & Notes</h6>
                <div class="form-group mb-4">
                    <label class="text-muted small">Address</label>
                    <p class="form-display h6 mb-0" id="jobAddress"></p>
                    <input type="text" class="form-control d-none editable-input" id="editLocationQuick" name="location" />
                </div>
                <div class="form-group mb-0">
                    <label class="text-muted small d-block mb-2">Notes</label>
                    <div class="position-relative">
                        <div class="p-3 bg-light rounded form-display" id="jobNotes" style="white-space: pre-wrap;"></div>
                        <textarea class="form-control d-none editable-input" id="editNotesQuick" name="notes" rows="3"></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top-0">
                <button type="submit" class="btn btn-success d-none" id="saveQuickEditBtn">
                    <i class="fas fa-save mr-1"></i> Save Changes
                </button>
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<div class="modal fade" id="addJobModal" tabindex="-1" role="dialog" aria-labelledby="addJobLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 rounded-lg">
            <div class="modal-header bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="modal-title font-weight-bold d-flex align-items-center">
                    <i class="fas fa-plus text-success mr-2"></i> Create New Job
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <?= $this->Form->create(null, ['url' => ['action' => 'add'], 'id' => 'jobForm']) ?>
            <div class="modal-body px-5 pt-4 pb-2">
                <ul class="nav nav-pills justify-content-between mb-4 px-3">
                    <li class="nav-item text-center">
                        <span class="step-circle active">1</span>
                        <small class="d-block mt-1">Job & Client</small>
                    </li>
                    <li class="nav-item text-center">
                        <span class="step-circle">2</span>
                        <small class="d-block mt-1">Date & Rate</small>
                    </li>
                    <li class="nav-item text-center">
                        <span class="step-circle">3</span>
                        <small class="d-block mt-1">Location</small>
                    </li>
                </ul>
                <div class="form-step animated fadeIn" id="step-1">
                    <div class="form-group">
                        <?= $this->Form->control('title', [
                            'label' => 'Job Mode',
                            'options' => ['On Site' => 'On Site', 'Phone' => 'Phone', 'Video' => 'Video', 'Translation' => 'Translation'],
                            'class' => 'form-control',
                            'id' => 'job-title',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('agency_id', [
                            'label' => 'Client',
                            'options' => $clients,
                            'class' => 'form-control select2',
                            'empty' => 'Select a client',
                            'required' => true
                        ]) ?>
                    </div>
                </div>
                <div class="form-step animated fadeIn d-none" id="step-2">
                    <div class="form-group">
                        <?= $this->Form->control('dateStartTime', [
                            'label' => 'Start Time',
                            'type' => 'datetime-local',
                            'class' => 'form-control',
                            'min' => date('Y-m-d\TH:i'),
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <label for="durationGroup">Duration</label>
                        <div class="form-row" id="durationGroup">
                            <div class="col">
                                <?= $this->Form->control('duration_hours', [
                                    'label' => 'Hours',
                                    'type' => 'select',
                                    'options' => ['' => ''] + array_combine(range(0, 12), range(0, 12)),
                                    'class' => 'form-control',
                                    'required' => true,
                                    'default' => 0,
                                    'id' => 'durationHours'
                                ]) ?>
                            </div>
                            <div class="col">
                                <?= $this->Form->control('duration_minutes', [
                                    'label' => 'Minutes',
                                    'type' => 'select',
                                    'options' => ['0' => '0', '15' => '15', '30' => '30', '45' => '45'],
                                    'class' => 'form-control',
                                    'required' => true,
                                    'id' => 'durationMinutes'
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Hourly Rate or Job Value ($)</label>
                        <div class="form-row">
                            <div class="col">
                                <?= $this->Form->control('rate', [
                                    'label' => 'Hourly Rate',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'min' => 0,
                                    'step' => '0.01',
                                    'id' => 'hourlyRate'
                                ]) ?>
                            </div>
                            <div class="col">
                                <?= $this->Form->control('estimate', [
                                    'label' => 'Job Value',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'min' => 0,
                                    'step' => '0.01',
                                    'id' => 'jobValue'
                                ]) ?>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="form-step animated fadeIn d-none" id="step-3">
                    <div class="form-group">
                        <?= $this->Form->control('location', [
                            'label' => 'Address',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('notes', [
                            'label' => 'Notes',
                            'class' => 'form-control',
                            'placeholder' => 'Enter any additional information'
                        ]) ?>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0 d-flex justify-content-between px-4 py-3">
                <button type="button" class="btn btn-outline-secondary" id="prevStep">Back</button>
                <button type="button" class="btn btn-primary" id="nextStep">Next</button>
                <?= $this->Form->button('Submit', ['class' => 'btn btn-success d-none', 'id' => 'submitJob']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
  .schedule-cell {
    position: relative;
    padding-bottom: 2.5rem !important;
    overflow: visible !important;
  }

  .schedule-job-card {
    display: block;
    margin-top: 5px;
    white-space: nowrap;
  }

  .completed-icon {
    color: #28a745;
    -webkit-text-stroke: 0.5px #000;
    text-stroke: 1px #000;
  }

  .cancelled-icon {
        color: #dc3545;
        -webkit-text-stroke: 0.5px #000;
        text-stroke: 1px #000;
    }

  .schedule-job-card.btn-info {
        background-color: #17a2b8;
        border-color:rgb(6, 70, 79);
        color:           #fff;
        transition:      background-color .2s, color .2s;
    }

    .schedule-job-card small {
    white-space: normal !important;
    word-break: break-word;
    }

    .schedule-job-card:hover,
    .schedule-job-card:focus {
        color: #fff !important;
    }

    .schedule-job-card:hover small,
    .schedule-job-card:focus small,
    .schedule-job-card:hover .badge,
    .schedule-job-card:focus .badge {
        color: rgba(255,255,255,0.85) !important;
    }

    .blocked-cell {
        background-color: #f8d7da;
    }

    .block-day-btn {
        position: absolute;
        bottom: 4px;
        right: 4px;
        z-index: 20;
        font-size: 1rem;
        padding: 4px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .block-day-btn.block i {
        color: #dc3545;
    }

    .block-day-btn.unblock i {
        color: #28a745;
    }

    .block-day-btn:hover {
        background: rgba(0,0,0,0.1);
    }

    .multi-day-marker {
        font-size: 0.8rem;
        opacity: 0.85;
        color:rgb(251, 255, 0) !important;
    }

    /* Always allow horizontal scroll on mobile */
    .calendar-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Make the calendar “stick” at a reasonable width so it never squashes too far */
    .calendar-table {
        min-width: 700px;
        table-layout: fixed;
    }


</style>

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

<script>
    $(document).ready(function() {
        $('.toggle-edit').on('click', function () {
            const target = $(this).data('target');
            $('#saveQuickEditBtn').removeClass('d-none');
            $('#job' + target).toggleClass('d-none');
            $('#edit' + target + 'Quick').toggleClass('d-none');
        });

        $('#jobDetailsModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const modal = $(this);

            const jobId = button.data('id');
            const title = button.data('title');
            const agency = button.data('agency');
            const agencyId = button.data('agencyid');
            const startTime = button.data('starttime');
            const duration = parseFloat(button.data('duration'));
            const rate = button.data('rate');
            const address = button.data('address');
            const notes = button.data('notes') || 'No notes';
            const estimate = button.data('estimate') || (rate * duration).toFixed(2);
            const type = button.data('type');
            const tpl = modal.find('#exportIcsBtn').data('url-template');
            const token = '<?= h($this->request->getSession()->read("Admin.User.calendar_token")) ?>';

            const startDt = new Date(startTime);
            const endDt   = new Date(startDt.getTime() + duration * 3600 * 1000);

            function fmt(d) {
                const z = (n) => String(n).padStart(2,'0');
                return d.getFullYear()
                + z(d.getMonth()+1)
                + z(d.getDate())
                + 'T' + z(d.getHours())
                + z(d.getMinutes())
                + z(d.getSeconds());
            }

            const dates = fmt(startDt) + '/' + fmt(endDt);
            const tpl2  = modal.find('#addGoogleBtn').data('url-template');
            const url  = tpl2
                .replace('__TEXT__',    encodeURIComponent(agency))
                .replace('__DATES__',   encodeURIComponent(dates))
                .replace('__DETAILS__', encodeURIComponent(notes))
                .replace('__LOCATION__', encodeURIComponent(address));

            modal.find('#addGoogleBtn').attr('href', url);

            modal.find('#exportIcsBtn').attr('href', tpl.replace('__ID__', jobId));

            modal.find('#editJobIdQuick').val(jobId);
            modal.find('#jobTitle').text(title);
            modal.find('#editTitleQuick').val(title);

            modal.find('#jobAgency').text(agency);
            modal.find('#editClientQuick').val(agencyId);

            modal.find('#jobType').text(type);

            modal.find('#editStartTimeQuick').val(startTime);
            const formatted = new Date(startTime).toLocaleString('en-AU', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
            });
            modal.find('#jobStartTime').text(formatted);

            const floatDuration = parseFloat(duration);
            const hrs = Math.floor(floatDuration);
            const mins = Math.round((floatDuration - hrs) * 60);
            const durationText = `${hrs} hr${hrs !== 1 ? 's' : ''}` + (mins > 0 ? ` ${mins} minutes` : '');

            modal.find('#jobDuration').text(durationText);
            modal.find('#editDurationHoursQuick').val(hrs);
            modal.find('#editDurationMinutesQuick').val(mins);


            modal.find('#jobRate').text('$' + rate);
            modal.find('#editRateQuick').val(rate);

            modal.find('#jobValueDisplay').text('$'+ estimate);
            modal.find('#editJobValueQuick').val(estimate);

            modal.find('#jobAddress').text(address);
            modal.find('#editLocationQuick').val(address);

            // modal.find('#jobNotes').html(notes ? notes.replace(/(https?:\/\/[^\s]+)/g, '<a href=\"$1\" target=\"_blank\">$1</a>') : 'No notes');
            modal.find('#jobNotes').html(notes);
            modal.find('#editNotesQuick').val(notes);

            $('.editable-input').addClass('d-none');
            $('.form-display').removeClass('d-none');
            $('#saveQuickEditBtn').addClass('d-none');
        });
        $('#toggleEditBtn').on('click', function () {
            $('.editable-input').toggleClass('d-none');
            $('.form-display').toggleClass('d-none');
            $('#saveQuickEditBtn').toggleClass('d-none');
        });
    });
    $('#jobDetailsModal').on('hidden.bs.modal', function () {
        $('.editable-input').addClass('d-none');
        $('.editable-view').removeClass('d-none');
        $('#saveQuickEditBtn').addClass('d-none');
    });
</script>
<script>
    $(document).ready(function () {
        function togglePayFields() {
            const rate = parseFloat($('#hourlyRate').val());
            const value = parseFloat($('#jobValue').val());

            if (rate > 0) {
                $('#jobValue').prop('disabled', true).val('');
            } else {
                $('#jobValue').prop('disabled', false);
            }

            if (value > 0) {
                $('#hourlyRate').prop('disabled', true).val('');
            } else {
                $('#hourlyRate').prop('disabled', false);
            }
        }

        $('#hourlyRate, #jobValue').on('input', function () {
            togglePayFields();
        });

        togglePayFields();
    });



    $('#submitJob').on('click', function (e) {
        if (!validatePayFields()) {
            e.preventDefault();
        }
    });

    $(document).ready(function () {
        function handleJobModeChange() {
            const mode = $('#job-title').val();

            const $hourlyRate = $('#hourlyRate');
            const $jobValue = $('#jobValue');
            const $durationHours = $('#durationHours');
            const $durationMinutes = $('#durationMinutes');

            if (mode === 'Translation') {
                $jobValue.prop('disabled', false);
                $hourlyRate.prop('disabled', true).val('');
                $durationHours.prop('disabled', true).val('');
                $durationMinutes.prop('disabled', true).val('');
            } else {
                $hourlyRate.prop('disabled', false);
                $durationHours.prop('disabled', false);
                $durationMinutes.prop('disabled', false);
                $jobValue.prop('disabled', true).val('');
            }
        }

        $('#job-title').on('change', handleJobModeChange);
        handleJobModeChange();
    });


</script>
<script>
    $(document).ready(function () {
        function handleEditJobModeChange() {
            const mode = $('#editTitleQuick').val();

            const $rate = $('#editRateQuick');
            const $jobValue = $('#editJobValueQuick');
            const $hrs = $('#editDurationHoursQuick');
            const $mins = $('#editDurationMinutesQuick');

            if (mode === 'Translation') {
                $rate.prop('disabled', true).val('');
                $hrs.prop('disabled', true).val('');
                $mins.prop('disabled', true).val('');
                $jobValue.prop('disabled', false);
            } else {
                $rate.prop('disabled', false);
                $hrs.prop('disabled', false);
                $mins.prop('disabled', false);
                $jobValue.prop('disabled', true).val('');
            }
        }

        $('#editTitleQuick').on('change', handleEditJobModeChange);

        $('#jobDetailsModal').on('shown.bs.modal', function () {
            handleEditJobModeChange();
        });
        $('#editTitleQuick').on('change', handleEditJobModeChange);
    });
</script>