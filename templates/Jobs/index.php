<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var iterable<\App\Model\Entity\Job> $jobspag
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
?>


<div class="container mt-4">
    <h1 class="h3 text-gray-800">Jobs</h1>
    <div class="card-body">
        <div class="row">
            <?php if (!empty($allJobs)): ?>
                <?php foreach ($allJobs as $job): ?>
                    <?php if ($job->status !== 'Completed'): ?>
                        <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm h-100 job-card">
                                <div class="card-body d-flex flex-column justify-content-between">

                                    <h5 class="card-title font-weight-bold mb-3">
                                        <i class="fas fa-briefcase text-primary mr-2"></i><?= h($job->title) ?>
                                    </h5>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge badge-<?= h($job->type_class) ?>">
                                            <?= h($job->type) ?>
                                        </span>
                                        <span class="badge badge-<?= h($job->status_class) ?>">
                                            <?= h($job->status_label) ?>
                                        </span>
                                    </div>

                                    <ul class="list-unstyled small text-muted mb-4">
                                        <li class="mb-1">
                                            <i class="fas fa-user mr-1 text-secondary"></i>
                                            <strong>Client:</strong> <?= h($clients[$job->agency_id] ?? 'Unknown') ?>
                                        </li>
                                        <li class="mb-1">
                                            <i class="fas fa-dollar-sign mr-1 text-secondary"></i>
                                            <strong>Pay:</strong> $<?= h($job->rate) ?>
                                        </li>
                                        <li class="mb-1">
                                            <i class="fas fa-clock mr-1 text-secondary"></i>
                                            <strong>Duration:</strong> <?= h($job->duration) ?> hrs
                                        </li>
                                        <li>
                                            <i class="fas fa-calendar-alt mr-1 text-secondary"></i>
                                            <strong>Start:</strong> <?= h($job->dateStartTime) ?>
                                        </li>
                                    </ul>

                                    <div class="d-flex flex-wrap justify-content-between">
                                        <?= $this->Form->create(null, ['url' => ['action' => 'markCompleted', $job->id]]) ?>
                                        <?= $this->Form->button('Completed', [
                                            'type' => 'submit',
                                            'class' => 'btn btn-outline-success btn-sm mr-2 mb-2',
                                            'escape' => false,
                                            'confirm' => 'Are you sure you want to mark this job as completed?'
                                        ]) ?>
                                        <?= $this->Form->end() ?>

                                        <button class="btn btn-outline-primary btn-sm mb-2"
                                                data-toggle="modal"
                                                data-target="#jobDetailsModal"
                                                data-title="<?= h($job->title) ?>"
                                                data-agency="<?= h($clients[$job->agency_id]) ?>"
                                                data-duration="<?= h($job->duration) ?>"
                                                data-address="<?= h($job->location) ?>"
                                                data-starttime="<?= h($job->dateStartTime) ?>"
                                                data-notes="<?= h($job->notes) ?>"
                                                data-type="<?= h($job->type) ?>">
                                            <i class="fa fa-eye mr-1"></i> Details
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                <div class="card shadow-sm border-0 job-card h-100 d-flex flex-column justify-content-between">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">

                        <h5 class="card-title font-weight-bold text-success mb-3 d-flex align-items-center">
                            <i class="fas fa-plus-circle fa-lg mr-2"></i> Add New Job
                        </h5>

                        <button class="btn btn-outline-success mt-2" data-toggle="modal" data-target="#addJobModal">
                            <i class="fas fa-plus mr-1"></i> Create Job
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="jobDetailsModal" tabindex="-1" role="dialog" aria-labelledby="jobDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg">

            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="jobDetailsLabel">
                    <i class="fas fa-briefcase text-primary mr-2"></i> Job Details
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body py-4 px-5">

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <small class="text-muted">Client</small>
                        <p class="h6 text-dark mb-0" id="jobAgency"></p>
                    </div>

                    <div class="col-md-6 mb-4">
                        <small class="text-muted">Duration</small>
                        <p class="h6 text-dark mb-0"><span id="jobDuration"></span> hours</p>
                    </div>

                    <div class="col-md-6 mb-4">
                        <small class="text-muted">Start Time</small>
                        <p class="h6 text-dark mb-0" id="jobStartTime"></p>
                    </div>

                    <div class="col-md-6 mb-4">
                        <small class="text-muted">Job Type</small>
                        <p class="h6 text-dark mb-0" id="jobType"></p>
                    </div>

                    <div class="col-12 mb-4">
                        <small class="text-muted">Address</small>
                        <p class="h6 text-dark mb-0" id="jobAddress"></p>
                    </div>

                    <div class="col-12">
                        <small class="text-muted d-block mb-2">Notes</small>
                        <div class="p-3 bg-light rounded border-left border-primary">
                            <p class="mb-0 text-dark" id="jobNotes"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top-0">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addJobModal" tabindex="-1" role="dialog" aria-labelledby="addJobLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg">

            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title font-weight-bold d-flex align-items-center">
                    <i class="fas fa-plus text-success mr-2"></i> Add a New Job
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <?= $this->Form->create(null, ['url' => ['action' => 'add'], 'id' => 'jobForm']) ?>

            <div class="modal-body px-5 pt-4 pb-2">
                <ul class="nav nav-pills justify-content-between mb-4 px-3">
                    <li class="nav-item text-center">
                        <span class="step-circle active">1</span>
                        <small class="d-block mt-1">Basics</small>
                    </li>
                    <li class="nav-item text-center">
                        <span class="step-circle">2</span>
                        <small class="d-block mt-1">Timing</small>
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
                            'options' => ['On Site' => 'On Site', 'Phone' => 'Phone', 'Video' => 'Video'],
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('agency_id', [
                            'label' => 'Client',
                            'options' => $clients,
                            'class' => 'form-control',
                            'empty' => 'Select a client',
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Select Client</div></div>'
                            ]
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('type', [
                            'label' => 'Job Type',
                            'options' => ['Client' => 'Client', 'Private' => 'Private'],
                            'class' => 'form-control',
                            'empty' => 'Select type',
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Select Job Type</div></div>'
                            ]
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
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Select Date</div></div>'
                            ]

                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('duration', [
                            'label' => 'Duration (hours)',
                            'class' => 'form-control',
                            'type' => 'number',
                            'placeholder' => 'Enter Duration in Hours',
                            'min' => 1,
                            'max' => 12,
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Enter Appropriate Duration</div></div>'
                            ]
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('rate', [
                            'label' => 'Pay Rate ($)',
                            'class' => 'form-control',
                            'type' => 'number',
                            'placeholder' => 'Enter Pay Rate',
                            'min' => 1,
                            'max' => 9999,
                            'step' => '0.01',
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Enter Appropriate Pay Rate</div></div>'
                            ]
                        ]) ?>
                    </div>
                </div>

                <div class="form-step animated fadeIn d-none" id="step-3">
                    <div class="form-group">
                        <?= $this->Form->control('location', [
                            'label' => 'Address',
                            'class' => 'form-control',
                            'placeholder' => 'Enter Address',
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Enter Appropriate Address</div></div>'
                            ]
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('notes', [
                            'label' => 'Notes',
                            'placeholder' => 'Enter any additional information',
                            'class' => 'form-control']) ?>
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
    .modal-content {
        border-radius: 1rem;
    }
    .modal-header .modal-title i {
        font-size: 1.2rem;
    }
    .border-left {
        border-left-width: 4px !important;
    }
    .step-circle {
        width: 32px;
        height: 32px;
        background: #e9ecef;
        color: #6c757d;
        border-radius: 50%;
        line-height: 32px;
        display: inline-block;
        font-weight: bold;
    }

    .step-circle.active {
        background: #007bff;
        color: white;
    }

    .form-step {
        transition: all 0.3s ease-in-out;
    }

    .animated.fadeIn {
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
    .job-card {
        transition: transform 0.2s ease-in-out;
        border-left: 4px solid #007bff;
    }

    .job-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.08);
    }

    .job-card .card-title i {
        font-size: 1.1rem;
        vertical-align: middle;
    }

    .job-card .btn {
        min-width: 110px;
    }

    .job-card .btn-sm i {
        margin-right: 4px;
    }
     .add-job-card {
         border-left: 4px solid #28a745;
         background: #f8f9fa;
         transition: background 0.3s ease;
     }

    .add-job-card:hover {
        background: #e9f7ef;
    }

    .add-job-card .btn {
        font-weight: 600;
        padding: 0.75rem 1.5rem;
    }
    @media (max-width: 576px) {
        .card-title {
            font-size: 1rem !important;
        }
        .job-card .btn {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }
        .step-circle {
            width: 24px;
            height: 24px;
            line-height: 24px;
            font-size: 0.75rem;
        }
        .nav-pills .nav-item small {
            font-size: 0.7rem;
        }
        .modal-body {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
    }

</style>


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

<script>
    $(document).ready(function () {
        let currentStep = 1;
        const totalSteps = 3;

        function showStep(step) {
            $('.form-step').addClass('d-none');
            $('#step-' + step).removeClass('d-none');

            $('.step-circle').removeClass('active');
            $('.step-circle').eq(step - 1).addClass('active');

            $('#prevStep').prop('disabled', step === 1);
            $('#nextStep').toggle(step < totalSteps);
            $('#submitJob').toggleClass('d-none', step < totalSteps);
        }
        function validateStep(step) {
            const $stepFields = $('#step-' + step).find(':input[required]');
            let isValid = true;

            $stepFields.each(function () {
                if (!this.checkValidity()) {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            return isValid;
        }

        $('#nextStep').click(function () {
            if (validateStep(currentStep)) {
                currentStep++;
                showStep(currentStep);
            }
        });

        $('#prevStep').click(function () {
            currentStep--;
            showStep(currentStep);
        });

        // Initial setup
        showStep(currentStep);
    });
</script>



