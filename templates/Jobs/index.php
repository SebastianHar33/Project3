<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var iterable<\App\Model\Entity\Job> $jobspag
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 */
?>


<div class="container mt-4">
    <h1 class="h3 text-gray-800">Jobs</h1>
    <div class="card-body">
        <div class="row">
            <?php if (!empty($allJobs)): ?>
                <?php foreach ($allJobs as $job): ?>
                    <?php if ($job->status !== 'Completed'): ?>
                <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-left-primary">
                            <div class="card-body">
                                <h5 class="card-title"><?= h($job->title) ?></h5>
                                <p class="card-text">
                                    <strong>Client:</strong> <?= h($agencies[$job->agency_id] ?? 'Unknown') ?><br>
                                    <strong>Pay:</strong> $<?= h($job->rate) ?><br>
                                    <strong>Duration:</strong> <?= h($job->duration) ?> hours<br>
                                    <strong>Start Time:</strong> <?= h($job->dateStartTime) ?>
                                </p>
                                <div class="d-flex">
                                    <?= $this->Form->create(null, ['url' => ['action' => 'markCompleted', $job->id]]) ?>
                                    <?= $this->Form->button('Mark as Completed', [
                                        'type' => 'submit',
                                        'class' => 'btn btn-outline-success',
                                        'confirm' => 'Are you sure you want to mark this job as completed?'
                                    ]) ?>
                                    <?= $this->Form->end() ?>
                                    <button class="btn btn-outline-primary"
                                            data-toggle="modal"
                                            data-target="#jobDetailsModal"
                                            data-title="<?= h($job->title) ?>"
                                            data-agency="<?= h($agencies[$job->agency_id]) ?>"
                                            data-duration="<?= h($job->duration) ?>"
                                            data-address="<?= h($job->location) ?>"
                                            data-starttime="<?= h($job->dateStartTime) ?>"
                                            data-notes="<?= h($job->notes) ?>"
                                            data-type="<?= h($job->type) ?>">
                                        <i class="fa-solid fa-eye"></i> View Details
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-left-success">
                    <div class="card-body text-center">
                        <button class="btn btn-success btn-lg" data-toggle="modal" data-target="#addJobModal">
                            <i class="fa-solid fa-plus"></i> Add Job
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="jobDetailsModal" tabindex="-1" role="dialog" aria-labelledby="jobDetailsLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="jobDetailsLabel">Job Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Client:</strong> <span id="jobAgency"></span></p>
                <p><strong>Duration:</strong> <span id="jobDuration"></span> hours</p>
                <p><strong>Start Time:</strong> <span id="jobStartTime"></span></p>
                <p><strong>Address:</strong> <span id="jobAddress"></span></p>
                <p><strong>Notes:</strong> <span id="jobNotes"></span></p>
                <p><strong>Job Type:</strong> <span id="jobType"></span></p>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addJobModal" tabindex="-1" role="dialog" aria-labelledby="addJobLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addJobLabel">Add Job</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $this->Form->create(null, ['url' => ['action' => 'add']]) ?>
                <div class="mb-3">
                    <?= $this->Form->control('title', ['options' => ['On Site' => 'On Site', 'Phone' => 'Phone', 'Video' => 'Video'], 'class' => 'form-control', 'label' => 'Job Mode']) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('agency_id', ['class' => 'form-control', 'label' => 'Client', 'options' => $agencies, 'empty' => true]) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('rate', ['class' => 'form-control', 'label' => 'Pay']) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('duration', ['class' => 'form-control', 'label' => 'Duration']) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('dateStartTime', ['class' => 'form-control', 'label' => 'Start', 'type' => 'datetime-local']) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('location', ['class' => 'form-control', 'label' => 'Address']) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('notes', ['class' => 'form-control', 'label' => 'Notes']) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('type', [
                        'options' => ['Agency' => 'Agency', 'Private' => 'Private'],
                        'empty' => true,
                        'class' => 'form-control',
                        'label' => 'Job Type'
                    ]) ?>
                </div>


                <div class="text-end">
                    <?= $this->Form->button('Save Job', ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#jobDetailsModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);

            var title = button.data('title');
            var agency = button.data('agency');
            var duration = button.data('duration');
            var startTime = button.data('starttime');
            var address = button.data('address');
            var payStatus = button.data('paystatus');
            var notes = button.data('notes');
            var type = button.data('type');

            var modal = $(this);
            modal.find('.modal-title').text(title);
            modal.find('#jobAgency').text(agency);
            modal.find('#jobDuration').text(duration);
            modal.find('#jobStartTime').text(startTime);
            modal.find('#jobAddress').text(address);
            modal.find('#jobPaymentStatus').text(payStatus);
            modal.find('#jobNotes').text(notes);
            modal.find('#jobType').text(type);

            var jobNote = modal.find('#jobNotes');
            if (notes) {
                var urlPattern = /(https?:\/\/[^\s]+)/g;
                var urlNote = notes.replace(urlPattern, '<a href="$1" target="_blank">$1</a>');

                jobNote.html(urlNote);
            } else {
                jobNote.text('No notes.');
            }

        });
    });

</script>
