<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dashboard> $dashboard
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
?>

<body>
<!-- Page Content-->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <h3 style="font-size:20px;margin-top:12px;"
            <span>Welcome <i class="fa-regular fa-face-smile"></i> <?= h($this->request->getSession()->read('Admin.User.name')) ?>!</span>
            
        </h3>
    </div>
    <div class="row">

        <!-- Pending Requests Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-lg font-weight-bold text-warning text-uppercase mb-1">
                                Number of Pending Jobs
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $this->html->link(h($pendingCount), ["controller"=>"Jobs","action"=>"index"])?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-lg font-weight-bold text-success text-uppercase mb-1">
                                Number of Completed Jobs
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $this->html->link(h($completedCount), ["controller"=>"Jobs","action"=>"list"])?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        🎨 Website Customization Guide
                    </h6>
                </div>
                <div class="card-body">
                    <p>Customize and manage your website content easily:</p>
                    <ul class="list-unstyled">
                        <li>🖋 <strong>Title & Name:</strong> Update the website title and business name.</li>
                        <li>🌟 <strong>Logo & Branding:</strong> Change the website logo for a fresh look.</li>
                        <li>📄 <strong>Content Updates:</strong> Modify text and sections on your pages.</li>
                    </ul>
                    <a href="<?= $this->Url->build(['plugin' => 'ContentBlocks', 'controller' => 'ContentBlocks', 'action' => 'index']) ?>" class="btn btn-primary">
                        Edit Website Content
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4" style="width: 50%;">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Earning Progress</h6>
                </div>
                <div class="card-body">
                    <h4 class="small font-weight-bold">Total Earned: $<?= h(number_format($totalEarned, 2)) ?>
                        <span class="float-right">$<?= h(number_format($targetIncome, 2)) ?> Goal</span>
                    </h4> 
                    <div class="progress mb-4">
                        <div class="progress-bar
                        <?= $progress < 50 ? 'bg-warning' : ($progress < 80 ? 'bg-primary' : 'bg-success') ?>"
                             role="progressbar"
                             style="width: <?= h($progress) ?>%"
                             aria-valuenow="<?= h($progress) ?>"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            <?= h(round($progress, 2)) ?>%
                        </div>
                    </div>
                    <button class="btn btn-outline-primary btn-sm float-right" data-toggle="modal" data-target="#setTargetModal">
                        Set Target
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow mb-4" style="width: 50%;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daily Progress (<?= h($now->format('l, M j')) ?>)</h6>
        </div>
        <div class="card-body">
            <h4 class="small font-weight-bold">Potential Today: $<?= h(number_format($dailyEarned, 2)) ?>
                <span class="float-right">$<?= h(number_format($dailyTarget, 2)) ?> Goal</span>
            </h4>
            <div class="progress mb-4" >
                <div class="progress-bar
            <?= $dailyProgress < 50 ? 'bg-warning' : ($dailyProgress < 80 ? 'bg-primary' : 'bg-success') ?>"
                     role="progressbar"
                     style="width: <?= h($dailyProgress) ?>%"
                     aria-valuenow="<?= h($dailyProgress) ?>"
                     aria-valuemin="0"
                     aria-valuemax="100">
                    <?= h(round($dailyProgress, 2)) ?>%
                </div>
            </div>
            <button class="btn btn-outline-primary btn-sm float-right" data-toggle="modal" data-target="#setDailyTargetModal">
                Set Daily Target
            </button>

        </div>
    </div>


    <div class="row">
        <!-- Pending Jobs List -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pending Jobs</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($latestPendingJobs)): ?>
                        <ul class="list-group">
                            <?php foreach ($latestPendingJobs as $job): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= h($job->title) ?> <?= h($job->type) ?> - <?= h($job->created->format('Y-m-d H:i')) ?>
                                    <button
                                        class="btn btn-primary btn-sm view-job-modal"
                                        data-title="<?= h($job->title) ?>"
                                        data-agency="<?= h($clients[$job->agency_id]) ?>"
                                        data-duration="<?= h($job->duration) ?>"
                                        data-starttime="<?= h($job->dateStartTime) ?>"
                                        data-address="<?= h($job->location) ?>"
                                        data-notes="<?= h($job->notes) ?>"
                                        data-type="<?= h($job->type) ?>">
                                        View
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No pending jobs found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Completed Jobs List -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Completed Jobs</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($latestCompletedJobs)): ?>
                        <ul class="list-group">
                            <?php foreach ($latestCompletedJobs as $job): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= h($job->title) ?> <?= h($job->type)?> - <?= h($job->created->format('Y-m-d H:i')) ?>
                                    <button
                                        class="btn btn-primary btn-sm view-job-modal"
                                        data-title="<?= h($job->title) ?>"
                                        data-agency="<?= h($clients[$job->agency_id]) ?>"
                                        data-duration="<?= h($job->duration) ?>"
                                        data-starttime="<?= h($job->dateStartTime) ?>"
                                        data-address="<?= h($job->location) ?>"
                                        data-notes="<?= h($job->notes) ?>"
                                        data-type="<?= h($job->type) ?>">
                                        View
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No completed jobs found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="jobDetailsModal" tabindex="-1" role="dialog" aria-labelledby="jobDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content rounded-lg shadow-sm border-0">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title font-weight-bold" id="jobDetailsLabel">📄 Job Details</h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 pt-2 pb-4">
                <div class="mb-2"><small class="text-muted">Client</small><p class="h6" id="jobAgency"></p></div>
                <div class="mb-2"><small class="text-muted">Duration</small><p class="h6"><span id="jobDuration"></span> hours</p></div>
                <div class="mb-2"><small class="text-muted">Start Time</small><p class="h6" id="jobStartTime"></p></div>
                <div class="mb-2"><small class="text-muted">Address</small><p class="h6" id="jobAddress"></p></div>
                <div class="mb-2"><small class="text-muted">Job Type</small><p class="h6" id="jobType"></p></div>
                <div class="mb-2"><small class="text-muted">Notes</small><p class="bg-light p-2 rounded text-dark" id="jobNotes"></p></div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="targetReachedModal" tabindex="-1" role="dialog" aria-labelledby="targetReachedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="targetReachedLabel">🎉 Target Reached!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="lead">Congratulations! You’ve reached your earnings goal of <strong>$<?= number_format($targetIncome, 2) ?></strong> this month. 🥳</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="setDailyTargetModal" tabindex="-1" role="dialog" aria-labelledby="setDailyTargetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="setDailyTargetLabel">Set Daily Target</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <?= $this->Form->create(null, ['url' => ['controller' => 'Dashboard', 'action' => 'setDailyTarget'], 'id' => 'dailyTargetForm']) ?>
                <div class="form-group">
                    <?= $this->Form->control('dailyTarget', ['label' => 'New Daily Target ($)', 'class' => 'form-control', 'type' => 'number', 'step' => '0.01', 'min' => 0]) ?>
                </div>
                <div class="text-end">
                    <?= $this->Form->button('Save Target', ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dailyTargetReachedModal" tabindex="-1" role="dialog" aria-labelledby="dailyTargetReachedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="dailyTargetReachedLabel">🎯 Daily Target Reached!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="lead">Nice work! You’ve hit your goal of <strong>$<?= number_format($dailyTarget, 2) ?></strong> for today. 🚀</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" data-dismiss="modal">Awesome!</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="setTargetModal" tabindex="-1" role="dialog" aria-labelledby="setTargetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="setTargetLabel">Set Monthly Target</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <?= $this->Form->create(null, ['url' => ['controller' => 'Dashboard', 'action' => 'setTarget'], 'id' => 'targetForm']) ?>
                <div class="form-group">
                    <?= $this->Form->control('target', ['label' => 'New Monthly Target ($)', 'class' => 'form-control', 'type' => 'number', 'step' => '0.01', 'min' => 0]) ?>
                </div>
                <div class="text-end">
                    <?= $this->Form->button('Save Target', ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const progress = <?= json_encode($progress) ?>;
        if (progress >= 100) {
            $('#targetReachedModal').modal('show');
        }

        const dailyProgress = <?= json_encode($dailyProgress) ?>;
        if (dailyProgress >= 100) {
            $('#dailyTargetReachedModal').modal('show');
        }

        $('.view-job-modal').on('click', function () {
            const modal = $('#jobDetailsModal');
            modal.find('.modal-title').text($(this).data('title'));
            modal.find('#jobAgency').text($(this).data('agency'));
            modal.find('#jobDuration').text($(this).data('duration'));
            modal.find('#jobStartTime').text($(this).data('starttime'));
            modal.find('#jobAddress').text($(this).data('address'));
            modal.find('#jobType').text($(this).data('type'));

            const notes = $(this).data('notes');
            const noteEl = modal.find('#jobNotes');
            if (notes) {
                const parsed = notes.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank">$1</a>');
                noteEl.html(parsed);
            } else {
                noteEl.text('No notes.');
            }

            modal.modal('show');
        });
    });

</script>

</body>



