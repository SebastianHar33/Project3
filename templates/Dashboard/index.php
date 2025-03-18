<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dashboard> $dashboard
 */
?>
<!DOCTYPE html>
<html lang="en">
<body>
<!-- Page Content-->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>
    <div class="row">

        <!-- Pending Requests Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Number of Pending Jobs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= h($pendingCount) ?>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Number of Completed Jobs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= h($completedCount) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Earnings Progress</h6>
                </div>
                <div class="card-body">
                    <h4 class="small font-weight-bold">Total Earned: $<?= h(number_format($totalEarned, 2)) ?>
                        <span class="float-right">$<?= h(number_format($targetIncome, 2)) ?> Goal</span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar
                        <?= $progress < 50 ? 'bg-danger' : ($progress < 80 ? 'bg-warning' : 'bg-success') ?>"
                             role="progressbar"
                             style="width: <?= h($progress) ?>%"
                             aria-valuenow="<?= h($progress) ?>"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            <?= h(round($progress, 2)) ?>%
                        </div>
                    </div>
                    <form method="post" action="<?= $this->Url->build(['action' => 'setTarget']) ?>">
                        <label for="targetIncome">Set Your Target Income:</label>
                        <input type="number" name="targetIncome" id="targetIncome" class="form-control mb-2" value="<?= h($targetIncome) ?>" required>
                        <button type="submit" class="btn btn-primary">Update Target</button>
                    </form>
                </div>
            </div>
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
                                    <?= $this->Html->link('View', ['controller' => 'Jobs', 'action' => 'view', $job->id], ['class' => 'btn btn-primary btn-sm']) ?>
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
                                    <?= $this->Html->link('View', ['controller' => 'Jobs', 'action' => 'view', $job->id], ['class' => 'btn btn-primary btn-sm']) ?>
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


    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Welcome to the Dashboard! Here’s a quick guide to help you navigate!</h6>
                </div>
                <div class="card-body">
                    <h6><strong><?= $this->Html->link('Content Management', ['plugin' => 'ContentBlocks', 'controller' => 'ContentBlocks', 'action' => 'index']) ?>
                            :</strong> Manage the content of the website. Change the title, name, logo, etc to your liking.</h6>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

