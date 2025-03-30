<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var iterable<\App\Model\Entity\Job> $jobspag
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
?>

<div class="container mt-4">
    <div class="card-body">
        <h1 class="h3 text-gray-800">Jobs</h1>

        <button class="btn btn-outline-primary mb-3" type="button" data-toggle="collapse" data-target="#advancedFilterCollapse" aria-expanded="false" aria-controls="advancedFilterCollapse">
            <i class="fas fa-filter mr-1"></i> Advanced Search
        </button>

        <div class="collapse" id="advancedFilterCollapse">
            <?= $this->Form->create(null, ['type' => 'get', 'class' => 'card card-body shadow-sm mb-4']) ?>
            <div class="form-row">


                <div class="form-group col-md-3">
                    <?= $this->Form->control('month', [
                        'label' => 'Month',
                        'type' => 'month',
                        'class' => 'form-control',
                        'value' => $this->request->getQuery('month')
                    ]) ?>
                </div>


                <div class="form-group col-md-3">
                    <?= $this->Form->control('agency_id', [
                        'label' => 'Client',
                        'options' => $clients,
                        'empty' => 'All',
                        'class' => 'form-control select2',
                        'value' => $this->request->getQuery('agency_id')
                    ]) ?>
                </div>


                <div class="form-group col-md-3">
                    <?= $this->Form->control('title', [
                        'label' => 'Job Mode',
                        'options' => ['Phone' => 'Phone', 'On Site' => 'On Site', 'Video' => 'Video'],
                        'empty' => 'All',
                        'class' => 'form-control',
                        'value' => $this->request->getQuery('title')
                    ]) ?>
                </div>


                <div class="form-group col-md-3">
                    <?= $this->Form->control('type', [
                        'label' => 'Job Type',
                        'options' => ['Client' => 'Client', 'Private' => 'Private'],
                        'empty' => 'All',
                        'class' => 'form-control',
                        'value' => $this->request->getQuery('type')
                    ]) ?>
                </div>


                <div class="form-group col-md-3">
                    <label>Duration (hrs)</label>
                    <div class="input-group">
                        <?= $this->Form->text('duration_min', [
                            'class' => 'form-control',
                            'placeholder' => 'Min',
                            'value' => $this->request->getQuery('duration_min')
                        ]) ?>
                        <div class="input-group-append input-group-prepend">
                            <span class="input-group-text">–</span>
                        </div>
                        <?= $this->Form->text('duration_max', [
                            'class' => 'form-control',
                            'placeholder' => 'Max',
                            'value' => $this->request->getQuery('duration_max')
                        ]) ?>
                    </div>
                </div>


                <div class="form-group col-md-3">
                    <label>Pay ($)</label>
                    <div class="input-group">
                        <?= $this->Form->text('pay_min', [
                            'class' => 'form-control',
                            'placeholder' => 'Min',
                            'value' => $this->request->getQuery('pay_min')
                        ]) ?>
                        <div class="input-group-append input-group-prepend">
                            <span class="input-group-text">–</span>
                        </div>
                        <?= $this->Form->text('pay_max', [
                            'class' => 'form-control',
                            'placeholder' => 'Max',
                            'value' => $this->request->getQuery('pay_max')
                        ]) ?>
                    </div>
                </div>


                <div class="form-group col-md-3 align-self-end">
                    <?= $this->Form->button('Filter', [
                        'class' => 'btn btn-primary btn-block',
                        'escape' => false
                    ]) ?>
                </div>

                <div class="form-group col-md-3 align-self-end">
                    <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary btn-block">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                </div>

            </div>
            <?= $this->Form->end() ?>
        </div>
        <div class="row">
            <?php if (!empty($allJobs)): ?>
                <?php foreach ($allJobs as $job): ?>
                    <?php if ($job->status !== 'Completed'): ?>
                        <?php
                        $isNew = false;
                        if (!empty($job->created)) {
                            try {
                                $now = new \DateTime();
                                $created = $job->created;
                                $interval = $created->diff($now);
                                $isNew = $interval->h < 1 && $interval->days === 0;
                            } catch (\Exception $e) {
                                $isNew = false;
                            }
                        }
                        ?>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm h-100 job-card <?= $isNew ? 'new-job' : '' ?>">
                                <div class="card-body d-flex flex-column justify-content-between">

                                    <h5 class="card-title font-weight-bold mb-3">
                                        <i class="fas fa-user text-primary mr-2"></i><?= h($clients[$job->agency_id] ?? 'Unknown') ?>
                                        <?php if ($isNew): ?>
                                            <span class="badge badge-success ml-2" data-toggle="tooltip" title="Added recently!">New</span>
                                        <?php endif; ?>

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
                                            <i class="fas fa-briefcase mr-1 text-secondary"></i>
                                            <strong>Job Mode:</strong> <?= h($job->title) ?>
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
                                        <?= $this->Form->create(null, [
                                            'url' => ['action' => 'markCompleted', $job->id],
                                            'method' => 'post',
                                            'style' => 'display:inline;'
                                        ]) ?>
                                        <button type="submit"
                                                class="btn btn-outline-success btn-sm confirm-action"
                                                data-confirm="Are you sure you want to mark the job for <?= h($clients[$job->agency_id]) ?> as complete?">
                                            Mark as Complete
                                        </button>
                                        <?= $this->Form->end() ?>

                                        <button class="btn btn-outline-primary btn-sm mb-2"
                                                data-toggle="modal"
                                                data-target="#jobDetailsModal"
                                                data-id="<?= $job->id ?>"
                                                data-title="<?= h($job->title) ?>"
                                                data-agency="<?= h($clients[$job->agency_id]) ?>"
                                                data-agencyid="<?= $job->agency_id ?>"
                                                data-duration="<?= h($job->duration) ?>"
                                                data-address="<?= h($job->location) ?>"
                                                data-starttime="<?= h($job->dateStartTime->format('Y-m-d\TH:i')) ?>"
                                                data-notes="<?= h($job->notes) ?>"
                                                data-type="<?= h($job->type) ?>"
                                                data-rate="<?= h($job->rate) ?>">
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
        <div class="modal-content border-0 shadow rounded-lg">
            <div class="modal-header bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="jobDetailsLabel">
                    <i class="fas fa-briefcase text-primary mr-2"></i> Job Details
                </h5>
                <div class="btn-group">
                    <button class="btn btn-sm btn-light" id="toggleEditBtn"><i class="fas fa-edit"></i></button>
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
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobType"></p>
                            <select class="form-control d-none editable-input" id="editTypeQuick" name="type">
                                <option value="Client">Client</option>
                                <option value="Private">Private</option>
                            </select>
                        </div>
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
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobDuration"></p>
                            <input type="number" class="form-control d-none editable-input" id="editDurationQuick" name="duration" min="1" max="12" />
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Pay Rate</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobRate"></p>
                            <input type="number" step="0.01" min="1" class="form-control d-none editable-input" id="editRateQuick" name="rate" />
                        </div>
                    </div>


                </div>

                <hr>
                <h6 class="text-primary font-weight-bold mb-3">Location & Notes</h6>
                <div class="form-group mb-4">
                    <label class="text-muted small">Address</label>
                    <div class="position-relative">
                        <p class="form-display h6 mb-0" id="jobAddress"></p>
                        <input type="text" class="form-control d-none editable-input" id="editLocationQuick" name="location" />
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label class="text-muted small d-block mb-2">Notes</label>
                    <div class="position-relative">
                        <div class="p-3 bg-light rounded border-left border-primary form-display" id="jobNotes" style="white-space: pre-wrap;"></div>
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
        <div class="modal-content border-0 shadow-lg rounded-lg">

            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title font-weight-bold d-flex align-items-center">
                    <i class="fas fa-plus text-success mr-2"></i> Create New Job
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
                            'options' => ['On Site' => 'On Site', 'Phone' => 'Phone', 'Video' => 'Video'],
                            'class' => 'form-control',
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
                    <div class="form-group">
                        <div class="form-group">
                            <label class="d-block mb-2 font-weight-bold">Job Type</label>
                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                <label class="btn btn-outline-secondary w-50">
                                    <?= $this->Form->radio('type', [['value' => 'Client', 'text' => '', 'hiddenField' => false]], ['label' => false]) ?>
                                    Client
                                </label>
                                <label class="btn btn-outline-secondary w-50">
                                    <?= $this->Form->radio('type', [['value' => 'Private', 'text' => '', 'hiddenField' => false]], ['label' => false]) ?>
                                    Private
                                </label>
                            </div>

                        </div>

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
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please select a date</div></div>'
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
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please enter a duration between 1 and 12 hours</div></div>'
                            ]
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('rate', [
                            'label' => 'Hourly Pay rate ($)',
                            'class' => 'form-control',
                            'type' => 'number',
                            'placeholder' => 'Enter hourly pay rate',
                            'min' => 1,
                            'max' => 9999,
                            'step' => '0.01',
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Pay must be between $1 and $9999 per hour </div></div>'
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
    .badge-job-type {
        background: #f3f3f3;
        color: #333;
        border-radius: 999px;
        font-weight: 600;
        padding: 0.35em 0.75em;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .badge-status {
        background: #e8ecf1;
        color: #555;
        font-weight: 600;
        padding: 0.35em 0.75em;
        border-radius: 8px;
        font-size: 0.75rem;
    }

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

    .job-card .card-title {
        color: #3A3A3A;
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
    .job-card.new-job {
        box-shadow: 0 0 6px rgba(40, 167, 69, 0.25); /* reduced intensity */
        position: relative;
        z-index: 1;
    }

    .job-card.new-job::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 0.5rem;
        box-shadow: 0 0 10px 2px rgba(40, 167, 69, 0.2); /* softer shadow */
        animation: pulseGlow 2s infinite;
        z-index: -1;
    }

    @keyframes pulseGlow {
        0% { box-shadow: 0 0 10px 2px rgba(40, 167, 69, 0.2); }
        50% { box-shadow: 0 0 12px 3px rgba(40, 167, 69, 0.3); }
        100% { box-shadow: 0 0 10px 2px rgba(40, 167, 69, 0.2); }
    }

    .select2-container--default .select2-selection--single {
        height: 42px;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        color: #495057;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #495057;
        line-height: 28px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 8px;
        right: 8px;
    }

    .select2-results__option--highlighted {
        background-color: #007bff !important;
        color: white;
    }

    .btn-group-toggle .btn {
        padding: 0.6rem 1rem;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .btn-group-toggle .btn input[type="radio"] {
        display: none;
    }

    .btn-group-toggle .btn.active {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }

    .modal-title {
        font-size: 1.25rem;
    }

    .badge-info {
        background-color: #17a2b8;
        color: white;
    }


</style>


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
            const type = button.data('type');
            const startTime = button.data('starttime');
            const duration = button.data('duration');
            const rate = button.data('rate');
            const address = button.data('address');
            const notes = button.data('notes');

            modal.find('#editJobIdQuick').val(jobId);
            modal.find('#jobTitle').text(title);
            modal.find('#editTitleQuick').val(title);

            modal.find('#jobAgency').text(agency);
            modal.find('#editClientQuick').val(agencyId);

            modal.find('#jobType').text(type);
            modal.find('#editTypeQuick').val(type);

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


            modal.find('#jobDuration').text(duration + ' hrs');
            modal.find('#editDurationQuick').val(duration);

            modal.find('#jobRate').text('$' + rate);
            modal.find('#editRateQuick').val(rate);

            modal.find('#jobAddress').text(address);
            modal.find('#editLocationQuick').val(address);

            modal.find('#jobNotes').html(notes ? notes.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank">$1</a>') : 'No notes');
            modal.find('#editNotesQuick').val(notes);

            $('.editable-input').addClass('d-none');
            $('.editable-view').removeClass('d-none');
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
        $('.form-display').removeClass('d-none');
        $('#saveQuickEditBtn').addClass('d-none');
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

        showStep(currentStep);
    });

    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

</script>

<script>
    $('#addJobModal').on('shown.bs.modal', function () {
        $('.select2').select2({
            dropdownParent: $('#addJobModal'),
            width: '100%',
            placeholder: 'Select a client',
            allowClear: true,
            theme: 'default'
        });
    });
    $('input[name="type"]').each(function () {
        if ($(this).is(':checked')) {
            $(this).closest('label').addClass('active');
        }
    });

</script>


