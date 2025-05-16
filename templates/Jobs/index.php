<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var iterable<\App\Model\Entity\Job> $jobspag
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
    use Cake\I18n\FrozenTime;
?>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Upcoming Jobs') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Upcoming Jobs') ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4 px-3">

    <div class="card-body">

        <button id="fabAddJob"
                class="fab-add-job animate-pulse"
                data-toggle="modal"
                data-target="#addJobModal"
                aria-label="Create New Job"
                title="Create New Job">
            <i class="fas fa-plus"></i>
        </button>

        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-outline-primary" type="button" data-toggle="collapse" data-target="#advancedFilterCollapse" aria-expanded="true" aria-controls="advancedFilterCollapse">
                <i class="fas fa-sliders-h mr-1"></i> Show/Hide
            </button>
        </div>
        <div class="collapse" id="advancedFilterCollapse">
            <?= $this->Form->create(null, ['type' => 'get', 'class' => 'card card-body shadow-sm mb-4']) ?>
            <div class="form-row">
                <!-- [Filter inputs remain unchanged] -->
                <div class="form-group col-md-3">
                    <label><i class="fas fa-calendar-alt mr-1 text-secondary"></i> Month</label>
                    <?= $this->Form->control('month', [
                        'label' => false,
                        'type' => 'month',
                        'class' => 'form-control',
                        'value' => $this->request->getQuery('month')
                    ]) ?>
                </div>
                <div class="form-group col-md-3">
                    <label><i class="fas fa-user mr-1 text-secondary"></i> Client</label>
                    <?= $this->Form->control('agency_id', [
                        'label' => false,
                        'options' => $clients,
                        'empty' => 'All',
                        'class' => 'form-control select2',
                        'value' => $this->request->getQuery('agency_id')
                    ]) ?>
                </div>
                <div class="form-group col-md-3">
                    <label><i class="fas fa-briefcase mr-1 text-secondary"></i> Job Mode</label>
                    <?= $this->Form->control('title', [
                        'label' => false,
                        'options' => ['Phone' => 'Phone', 'On Site' => 'On Site', 'Video' => 'Video', 'Translation' => 'Translation'],
                        'empty' => 'All',
                        'class' => 'form-control',
                        'value' => $this->request->getQuery('title')
                    ]) ?>
                </div>
                <div class="form-group col-md-3">
                    <label><i class="fas fa-tag mr-1 text-secondary"></i> Job Type</label>
                    <?= $this->Form->control('type', [
                        'label' => false,
                        'options' => ['Agency' => 'Agency', 'Private' => 'Private'],
                        'empty' => 'All',
                        'class' => 'form-control',
                        'value' => $this->request->getQuery('type')
                    ]) ?>
                </div>
                <div class="form-group col-md-3">
                    <label><i class="fas fa-clock mr-1 text-secondary"></i> Duration (hrs)</label>
                    <div class="input-group">
                        <?= $this->Form->text('duration_min', ['class' => 'form-control', 'placeholder' => 'Min', 'value' => $this->request->getQuery('duration_min')]) ?>
                        <div class="input-group-append input-group-prepend">
                            <span class="input-group-text">–</span>
                        </div>
                        <?= $this->Form->text('duration_max', ['class' => 'form-control', 'placeholder' => 'Max', 'value' => $this->request->getQuery('duration_max')]) ?>
                    </div>
                </div>
                <div class="form-group col-md-3">
                    <label><i class="fas fa-dollar-sign mr-1 text-secondary"></i> Job Value ($)</label>
                    <div class="input-group">
                        <?= $this->Form->text('pay_min', ['class' => 'form-control', 'placeholder' => 'Min', 'value' => $this->request->getQuery('pay_min')]) ?>
                        <div class="input-group-append input-group-prepend">
                            <span class="input-group-text">–</span>
                        </div>
                        <?= $this->Form->text('pay_max', ['class' => 'form-control', 'placeholder' => 'Max', 'value' => $this->request->getQuery('pay_max')]) ?>
                    </div>
                </div>
                <div class="form-group col-md-3 align-self-end">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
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
                <?php
                $hasJobs = false;
                if (!empty($allJobs)) {
                    foreach ($allJobs as $job) {
                        if ($job->status !== 'Completed') {
                            $hasJobs = true;
                            break;
                        }
                    }
                }
                ?>
                <?php if ($hasJobs): ?>
                    <?php foreach ($allJobs as $job): ?>
                        <?php if ($job->status !== 'Completed'): ?>
                        <?php
                        $isNew = false;
                            $isReverted = isset($justRevertedId['id']) && $job->id == $justRevertedId['id'] && time() - $justRevertedId['time'] <= 60;
                            $isJustAdded = isset($justAddedId['id']) && $job->id == $justAddedId['id'] && time() - $justAddedId['time'] <= 60;

                            if (!empty($job->created)) {
                            try {
                                $now = new \DateTime();
                                $created = $job->created;
                                $interval = $created->diff($now);
                                $isNew = ($interval->i < 1 && $interval->days === 0 && $interval->h === 0) || $isJustAdded;
                            } catch (\Exception $e) {
                                $isNew = $isJustAdded;
                            }
                            $start = new FrozenTime($job->dateStartTime);
                            if ($job->dateEndTime) {
                                $end = new FrozenTime($job->dateEndTime);
                            } else {
                                $total = (float)$job->duration;
                                $hrs   = (int)floor($total);
                                $mins  = (int)round(($total - $hrs) * 60);
                                $end   = $start->addHours($hrs)->addMinutes($mins);
                            }
                        }
                        ?>
                            <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                            <div class="card job-card job-card-modern h-100 <?= ($isNew || $isReverted) ? 'new-job' : '' ?>">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <h5 class="font-weight-bold text-dark d-flex align-items-center mb-2">
                                        <i class="fas fa-user text-primary mr-2"></i><?= h($clients[$job->agency_id] ?? 'Unknown') ?>
                                    </h5>
                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-3 pb-1">
                                        <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
                                            <!-- Retrieve type from associated client -->
                                            <span class="badge badge-pill badge-client-type"><?= h(isset($job->client) ? $job->client->type : 'N/A') ?></span>
                                            <span class="badge badge-pill badge-status"><?= h($job->status_label) ?></span>
                                            <?php if ($isReverted): ?>
                                                <span class="badge badge-info ml-2" data-toggle="tooltip" title="Recently reverted from Completed">Reverted</span>
                                            <?php elseif ($isNew): ?>
                                                <span class="badge badge-success ml-2" data-toggle="tooltip" title="Added recently!">New</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="job-details-list mb-4">
                                        <div class="detail-item">
                                            <i class="fas fa-briefcase text-secondary"></i>
                                            <span class="label">Job Mode:</span>
                                            <span class="value"><?= h($job->title) ?></span>
                                        </div>

                                        <?php if ($job->title === 'Translation'): ?>
                                            <div class="detail-item">
                                                <i class="fas fa-dollar-sign text-secondary"></i>
                                                <span class="label">Job Value:</span>
                                                <span class="value">$<?= h($job->estimate) ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div class="detail-item">
                                                <i class="fas fa-dollar-sign text-secondary"></i>
                                                <span class="label">Hourly Rate:</span>
                                                <span class="value">$<?= h($job->rate) ?></span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fas fa-clock text-secondary"></i>
                                                <span class="label">Duration:</span>
                                                <span class="value">
                <?php
                $duration = $job->duration;
                $hours = is_numeric($duration) ? floor($duration) : 0;
                $minutes = round(($duration - $hours) * 60);
                echo $hours . ' hr' . ($hours != 1 ? 's' : '');
                if ($minutes > 0) echo " $minutes minutes";
                ?>
            </span>
                                            </div>
                                        <?php endif; ?>

                                        <div class="detail-item">
                                            <i class="fas fa-calendar-alt text-secondary"></i>
                                            <span class="label"><?= $job->title === 'Translation' ? 'Deadline:' : 'Start:' ?></span>
                                            <span class="value">
        <?= $job->title === 'Translation'
            ? h($job->dateStartTime->format('d/m/y'))
            : h($job->dateStartTime->format('d/m/y h:i A')) ?>
    </span>
                                        </div>

                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mt-auto pt-3 border-top">
                                        <?= $this->Form->create(null, [
                                            'url' => ['action' => 'markCompleted', $job->id],
                                            'method' => 'post',
                                            'style' => 'display:inline;'
                                        ]) ?>
                                        <button type="submit"
                                                class="icon-btn text-success show-tooltip mx-3"
                                                title="Mark as Complete"
                                                data-confirm="Are you sure you want to mark this job as complete?">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <?= $this->Form->end() ?>

                                        <button class="icon-btn text-primary show-tooltip mx-3"
                                                data-toggle="modal"
                                                data-target="#jobDetailsModal"
                                                title="View Job Details"
                                                data-id="<?= $job->id ?>"
                                                data-title="<?= h($job->title) ?>"
                                                data-agency="<?= h($clients[$job->agency_id]) ?>"
                                                data-agencyid="<?= $job->agency_id ?>"
                                                data-duration="<?= h($job->duration) ?>"
                                                data-address="<?= h($job->location) ?>"
                                                data-starttime="<?= h($job->dateStartTime->format('Y-m-d\TH:i')) ?>"
                                                data-notes="<?= $job->notes ?>"
                                                data-type="<?= h(isset($job->client) ? $job->client->type : 'N/A') ?>"
                                                data-rate="<?= h($job->rate) ?>"
                                                data-estimate="<?= h($job->estimate) ?>"
                                                data-reference="<?= h($job->reference) ?>"
                                        >

                                            <i class="fa fa-circle-info"></i>
                                        </button>

                                        <button class="icon-btn text-danger show-tooltip mx-3"
                                                data-toggle="modal"
                                                data-target="#cancelModal-<?= $job->id ?>"
                                                title="Cancel Job">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center my-5">
                        <div class="p-4 bg-light rounded shadow-sm d-inline-block">
                            <h4 class="text-muted mb-3">
                                <i class="fas fa-clipboard-list text-primary mr-2"></i>No upcoming jobs yet
                            </h4>
                            <p class="text-secondary mb-2">
                                Start by adding a new client, then you’ll be ready to create your new job.
                            </p>
                            <p class="text-muted small">
                                Just tap the <strong><i class="fas fa-plus-circle text-success"></i></strong> button in the bottom right corner!
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php foreach ($allJobs as $job): ?>
                    <div class="modal fade" id="cancelModal-<?= $job->id ?>" tabindex="-1" role="dialog" aria-labelledby="cancelJobLabel-<?= $job->id ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content shadow rounded-lg border-0">
                                <?= $this->Form->create(null, [
                                    'url' => ['action' => 'cancel', $job->id],
                                    'method' => 'post'
                                ]) ?>

                                <div class="modal-header bg-white border-bottom-0">
                                    <h5 class="modal-title font-weight-bold" id="cancelJobLabel-<?= $job->id ?>">
                                        Cancel Job for <?= h($clients[$job->agency_id] ?? 'Unknown') ?>
                                    </h5>
                                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body px-4 py-3">
                                    <div class="mb-3">
                                        <p class="mb-2 font-weight-bold">Please choose the cancellation method:</p>
                                        <?= $this->Form->control('cancel_type', [
                                            'type' => 'select',
                                            'options' => ['with_pay' => 'Cancel with Pay', 'without_pay' => 'Cancel without Pay'],
                                            'label' => false,
                                            'empty' => 'Select a type',
                                            'class' => 'form-control',
                                            'required' => true
                                        ]) ?>
                                    </div>

                                    <div class="mb-3">
                                        <?= $this->Form->control('cancel_reason', [
                                            'type' => 'textarea',
                                            'label' => 'Reason for Cancellation',
                                            'class' => 'form-control',
                                            'required' => true,
                                            'rows' => 4,
                                            'placeholder' => 'Provide a reason for cancelling this job...'
                                        ]) ?>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light border-top-0 d-flex justify-content-between">
                                    <?= $this->Form->button('Confirm Cancellation', [
                                        'escape' => false,
                                        'class' => 'btn btn-danger font-weight-bold'
                                    ]) ?>
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                                        <i class="fas fa-times mr-1"></i> Close
                                    </button>
                                </div>

                                <?= $this->Form->end() ?>
                            </div>
                        </div>
                    </div>

            <?php endforeach; ?>
            <?php foreach ($allJobs as $job): ?>
                <script type="application/json" id="job-files-<?= $job->id ?>">
        <?= json_encode($job->request_files ?? []) ?>
    </script>
            <?php endforeach; ?>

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
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Reference</label>
                        <p class="form-display h6 mb-0" id="jobReference"></p>
                        <input type="text" class="form-control d-none editable-input" id="editReferenceQuick" name="reference" />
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
                <hr>
                <h6 class="text-primary font-weight-bold mb-3">Files</h6>

                <div class="form-group mt-4" id="jobFilesSection">
                    <label class="text-muted small">Uploaded Files</label>
                    <ul class="list-unstyled mb-0" id="jobFileList">
                        <?php foreach ($job->request_files as $file): ?>
                            <li class="d-flex align-items-center justify-content-between mb-2">
                                <a href="<?= $this->Url->build('/uploads/' . h($file->file_path)) ?>" target="_blank">
                                    <?= h($file->file_name) ?>
                                </a>
                                <a href="<?= $this->Url->build('/uploads/' . h($file->file_path)) ?>"
                                   class="btn btn-sm btn-outline-secondary ml-3"
                                   download
                                   title="Download <?= h($file->file_name) ?>">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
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

            <?= $this->Form->create(null, ['url' => ['action' => 'add'], 'id' => 'jobForm', 'onsubmit' => "this.querySelector('button[type=submit]').disabled = true;"
            ]) ?>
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
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please select a job mode.</div></div>'
                            ]
                        ]) ?>

                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('agency_id', [
                            'label' => 'Client',
                            'options' => $clients,
                            'class' => 'form-control select2',
                            'empty' => 'Select a client',
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please select a client</div></div>'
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
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please select a date</div></div>'
                            ]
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
                                    'default' => 0,
                                    'id' => 'durationHours',
                                    'templates' => [
                                        'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please enter number of hours</div></div>'
                                    ]
                                ]) ?>
                            </div>
                            <div class="col">
                                <?= $this->Form->control('duration_minutes', [
                                    'label' => 'Minutes',
                                    'type' => 'select',
                                    'options' => ['0' => '0', '15' => '15', '30' => '30', '45' => '45'],
                                    'class' => 'form-control',
                                    'id' => 'durationMinutes',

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
                                    'max' => 1000,
                                    'step' => '0.01',
                                    'id' => 'hourlyRate',
                                    'placeholder' => 'Enter hourly rate ($)',
                                    'templates' => [
                                        'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please enter a hourly rate</div></div>'
                                    ]
                                ]) ?>
                            </div>
                            <div class="col">
                                <?= $this->Form->control('estimate', [
                                    'label' => 'Job Value',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'min' => 0,
                                    'max' => 1000,
                                    'step' => '0.01',
                                    'id' => 'jobValue',
                                    'placeholder' => 'Enter Job Value ($)',

                                    'templates' => [
                                        'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please enter in a job value</div></div>'
                                    ]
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
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please enter an address</div></div>'
                            ]
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('reference', [
                            'label' => 'Reference Number',
                            'class' => 'form-control',
                            'placeholder' => 'Enter reference number (optional)'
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
    .icon-btn {
        background-color: #f9fafb;
        border: none;
        padding: 0.75rem;
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        font-size: 1.5rem;
    }

    .icon-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
    }

    .icon-btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5); /* blue ring for accessibility */
    }

    .icon-btn.text-success {
        background-color: #d1fae5;
        color: #047857;
    }

    .icon-btn.text-primary {
        background-color: #dbeafe;
        color: #1e3a8a;
    }

    .icon-btn.text-danger {
        background-color: #fee2e2;
        color: #b91c1c;
    }


    .reverted-job {
        animation: pulseRevert 2s ease-in-out;
        box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.3);
        background-color: #e8f5e9 !important;
        transition: background-color 0.5s ease;
    }

    @keyframes pulseRevert {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }
    .fab-add-job {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background-color: #28a745;
        color: white;
        border: none;
        font-size: 1.5rem;
        box-shadow: 0 8px 16px rgba(40, 167, 69, 0.3);
        z-index: 1050;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fab-add-job:hover {
        transform: scale(1.08);
        box-shadow: 0 10px 20px rgba(40, 167, 69, 0.4);
    }

    .fab-add-job:focus {
        outline: none;
        box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2);
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
    }

    .fab-add-job.animate-pulse {
        animation: pulse 2s infinite;
    }

    @media (max-width: 576px) {
        .fab-add-job {
            width: 48px;
            height: 48px;
            font-size: 1.3rem;
            bottom: 1rem;
            right: 1rem;
        }
    }

    .job-card-modern {
        background: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 0 0 1px #ececec, 0 8px 16px rgba(0, 0, 0, 0.03);
        transition: all 0.2s ease;
        padding: 1.5rem;
    }

    .job-card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.05);
    }

    .badge-client-type {
        background-color: #e0f0ff;
        color: #1d4ed8;
        font-weight: 600;
        padding: 0.4em 0.8em;
        font-size: 0.75rem;
        margin-right: 0.3rem;
        margin-bottom: 0.2rem;
    }

    .badge-status {
        background-color: #f3f4f6;
        color: #6b7280;
        font-weight: 600;
        padding: 0.4em 0.8em;
        font-size: 0.75rem;
        margin-right: 0.3rem;
        margin-bottom: 0.2rem;
    }

    .job-card-modern .btn {
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .job-card-modern .btn-outline-primary {
        border: 1px solid #3b82f6;
        color: #3b82f6;
    }

    .job-card-modern .btn-outline-primary:hover {
        background-color: #3b82f6;
        color: #fff;
    }

    .job-card-modern .btn-success {
        background-color: #10b981;
        border: none;
        color: white;
    }

    .job-card-modern .btn-success:hover {
        background-color: #059669;
    }

    .job-details-list {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        font-size: 0.95rem;
        color: #111827;
    }

    .detail-item {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }

    .detail-item i {
        min-width: 20px;
        text-align: center;
        font-size: 1rem;
        color: #6b7280;
    }

    .detail-item .label {
        font-weight: 600;
        margin-right: 0.25rem;
        white-space: nowrap;
    }

    .detail-item .value {
        font-weight: 500;
        color: #374151;
        flex: 1;
    }


    @media (max-width: 576px) {
        .job-card-modern {
            padding: 1rem;
        }
    }

    .job-card-modern ul li {
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .job-card-modern ul li i {
        font-size: 1rem;
        color: #6b7280;
        margin-right: 0.5rem;
    }


    #advancedFilterCollapse .form-group label {
        font-weight: 500;
        font-size: 0.95rem;
        color: #495057;
    }
    #advancedFilterCollapse .input-group-text {
        background-color: #f1f3f5;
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
        box-shadow: 0 0 6px rgba(40, 167, 69, 0.25);
        position: relative;
        z-index: 1;
    }

    .job-card.new-job::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 0.5rem;
        box-shadow: 0 0 10px 2px rgba(40, 167, 69, 0.2);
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
            const startTime = button.data('starttime');
            const duration = parseFloat(button.data('duration'));
            const rate = button.data('rate');
            const address = button.data('address');
            const notes = button.data('notes') || 'No notes';
            const type = button.data('type');
            const tpl = modal.find('#exportIcsBtn').data('url-template');
            const token = '<?= h($this->request->getSession()->read("Admin.User.calendar_token")) ?>';
            const estimate = button.data('estimate');

            const startDt = new Date(startTime);
            const endDt   = new Date(startDt.getTime() + duration * 3600 * 1000);
            const filesJson = document.getElementById('job-files-' + jobId)?.textContent;
            const files = filesJson ? JSON.parse(filesJson) : [];

            const $fileList = modal.find('#jobFileList');
            $fileList.empty();

            if (files.length > 0) {
                modal.find('#jobFilesSection').show();
                files.forEach(file => {
                    const link = $('<a>')
                        .attr('href', '/uploads/' + file.file_path)
                        .attr('target', '_blank')
                        .text(file.file_name);
                    $fileList.append($('<li>').append(link));
                });
            } else {
                modal.find('#jobFilesSection').hide();
            }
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
            modal.find('#jobValueDisplay').text('$' + estimate);
            modal.find('#editJobValueQuick').val(estimate);

            modal.find('#jobReference').text(button.data('reference') || '—');
            modal.find('#editReferenceQuick').val(button.data('reference') || '');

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

            if (title === 'Translation') {
                modal.find('label[for="editStartTimeQuick"]').text('Deadline');
                modal.find('#jobStartTime').prev('label').text('Deadline');

                modal.find('#jobRate').closest('.mb-4').addClass('d-none');
                modal.find('#jobDuration').closest('.mb-4').addClass('d-none');
                modal.find('#jobValueDisplay').closest('.mb-4').removeClass('d-none');

                $('#editStartTimeQuick').prop('disabled', true);
            } else {
                modal.find('label[for="editStartTimeQuick"]').text('Start Time');
                modal.find('#jobStartTime').prev('label').text('Start Time');

                modal.find('#jobRate').closest('.mb-4').removeClass('d-none');
                modal.find('#jobDuration').closest('.mb-4').removeClass('d-none');
                modal.find('#jobValueDisplay').closest('.mb-4').addClass('d-none');

                $('#editStartTimeQuick').prop('disabled', false);
            }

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
        const modal = $(this);
        modal.find('.editable-input').addClass('d-none');
        modal.find('.form-display').removeClass('d-none');
        modal.find('#saveQuickEditBtn').addClass('d-none');
        modal.find('input, select, textarea').prop('disabled', false);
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
            const $stepFields = $('#step-' + step)
                .find(':input[required]')
                .filter(function () {
                    return !$(this).prop('disabled') && $(this).is(':visible');
                });
            let isValid = true;

            $stepFields.each(function () {
                const $field = $(this);
                const val = $field.val();

                if (!this.checkValidity() || val === '') {
                    $field.addClass('is-invalid');

                    $field.off('input change').on('input change', function () {
                        $field.removeClass('is-invalid');
                    });

                    isValid = false;
                } else {
                    $field.removeClass('is-invalid');
                    $field.next('.invalid-feedback').remove();
                }
            });

            return isValid;
        }
        function validatePayFieldsInline() {
            const title = $('#job-title').val();
            const rateField = $('#hourlyRate');
            const jobValueField = $('#jobValue');

            const rateVal = rateField.prop('disabled') ? null : parseFloat(rateField.val());
            const jobValueVal = jobValueField.prop('disabled') ? null : parseFloat(jobValueField.val());

            rateField.removeClass('is-invalid').next('.invalid-feedback').remove();
            jobValueField.removeClass('is-invalid').next('.invalid-feedback').remove();

            if (title === 'Translation') {
                if (!jobValueVal || jobValueVal <= 0) {
                    jobValueField.addClass('is-invalid');
                    jobValueField.after('<div class="invalid-feedback">Job value is required for translation jobs.</div>');
                    return false;
                }
                return true;
            }

            if ((!rateVal || rateVal <= 0) && (!jobValueVal || jobValueVal <= 0)) {
                rateField.addClass('is-invalid');
                rateField.after('<div class="invalid-feedback">Enter either Hourly Rate or Job Value.</div>');
                return false;
            }

            return true;
        }



        $(document).on('blur', ':input', function () {
            if (this.checkValidity()) {
                $(this).removeClass('is-invalid');
            }
        });


        $('#nextStep').click(function () {
            if (validateStep(currentStep)) {
                if (currentStep === 2 && !validatePayFieldsInline()) {
                    return;
                }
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
        $('.show-tooltip').tooltip({
            placement: 'top',
            trigger: 'hover'
        });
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
        // No changes to job type here, as it is removed from the add job modal.
    });

    $('input[name="type"]').each(function () {
        if ($(this).is(':checked')) {
            $(this).closest('label').addClass('active');
        }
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
        function handleJobModeChange() {
            const mode = $('#job-title').val();

            const $hourlyRate = $('#hourlyRate');
            const $jobValue = $('#jobValue');
            const $durationHours = $('#durationHours');
            const $durationMinutes = $('#durationMinutes');

            if (mode === 'Translation') {
                $jobValue.prop('disabled', false).prop('required', true);
                $hourlyRate.prop('disabled', true).prop('required', false).val('');
                $durationHours.prop('disabled', true).prop('required', false).val('');
                $durationMinutes.prop('disabled', true).prop('required', false).val('');
            } else {
                $jobValue.prop('disabled', true).prop('required', false).val('');
                $hourlyRate.prop('disabled', false).prop('required', true);
                $durationHours.prop('disabled', false).prop('required', true);
                $durationMinutes.prop('disabled', false).prop('required', false); // optional
            }
        }
        $('#job-title').on('change', handleJobModeChange);
        handleJobModeChange();


        $('#editTitleQuick').on('change', handleEditJobModeChange);

        $('#jobDetailsModal').on('shown.bs.modal', function () {
            handleEditJobModeChange();
        });
        $('#editTitleQuick').on('change', handleEditJobModeChange);
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const restrictToDecimal = (input) => {
            input.addEventListener('input', function () {
                let val = this.value;
                val = val.replace(/[^0-9.]/g, '');
                const parts = val.split('.');
                if (parts.length > 2) {
                    val = parts[0] + '.' + parts.slice(1).join('');
                }
                this.value = val;
            });
        };

        restrictToDecimal(document.getElementById('hourlyRate'));
        restrictToDecimal(document.getElementById('jobValue'));
    });
    document.addEventListener('DOMContentLoaded', function () {
        const titleField = document.getElementById('job-title');
        const addressField = document.getElementById('location');

        function updateAddressPlaceholder() {
            const mode = titleField.value;
            let placeholder = 'Enter job location';

            if (mode === 'Phone') {
                placeholder = 'Phone Number';
            } else if (mode === 'Video') {
                placeholder = 'Meeting Link';
            } else if (mode === 'Translation') {
                placeholder = 'Home';
            }

            addressField.placeholder = placeholder;
        }

        titleField.addEventListener('change', updateAddressPlaceholder);
        updateAddressPlaceholder(); // initial run
    });

</script>

