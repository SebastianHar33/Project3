<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Collection\CollectionInterface|\App\Model\Entity\Job[] $jobs
 * @var string $refDate    // in "YYYY-MM-DD" or "YYYY-MM-01" format
 */
use Cake\I18n\FrozenTime;

// 1) Interpret the picker date as the month
$monthDate  = new FrozenTime($refDate);
$monthStart = $monthDate->startOfMonth();
$monthEnd   = $monthDate->endOfMonth();

// 2) Back up to Monday ≤ 1st, and forward to Sunday ≥ last
$wdStart       = (int)$monthStart->format('N');           // 1=Mon…7=Sun
$firstWeekDay  = $monthStart->subDays($wdStart - 1);
$wdEnd         = (int)$monthEnd->format('N');
$lastWeekDay   = $monthEnd->addDays(7 - $wdEnd);

// 3) Build as many 7-day rows as needed
$weeks = [];
$current = clone $firstWeekDay;
while ($current <= $lastWeekDay) {
    $row = [];
    for ($d = 0; $d < 7; $d++) {
        $row[]    = clone $current;
        $current  = $current->addDays(1);
    }
    $weeks[] = $row;
}

// 4) Prev/Next URLs
$prevMonth = $monthStart->modify('-1 month')->format('Y-m');
$nextMonth = $monthStart->modify('+1 month')->format('Y-m');
?>
<div class="container my-4">
  <h1 class="mb-4">Schedule for <?= h($monthStart->format('F Y')) ?></h1>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <?= $this->Html->link(
         '« Previous',
         ['action'=>'schedule','?' => ['date'=> $prevMonth . '-01']],
         ['class'=>'btn btn-outline-primary']
       ) ?>
    <form method="get" class="d-inline-block">
      <div class="input-group">
        <input
          type="month"
          name="date"
          value="<?= h($monthStart->format('Y-m')) ?>"
          class="form-control"
        >
        <div class="input-group-append">
          <button class="btn btn-outline-secondary">Go</button>
        </div>
      </div>
    </form>
    <?= $this->Html->link(
         'Next »',
         ['action'=>'schedule','?' => ['date'=> $nextMonth . '-01']],
         ['class'=>'btn btn-outline-primary']
       ) ?>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center"
           style="table-layout:fixed; width:100%">
      <thead class="thead-light">
        <tr>
          <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow): ?>
            <th style="width:14.285%"><?= $dow ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($weeks as $week): ?>
          <tr>
            <?php foreach ($week as $day):
              $dayStr = $day->format('Y-m-d');
            ?>
              <td style="height:180px; vertical-align:top; overflow:hidden;">
                <small class="text-muted"><?= $day->format('j') ?></small>
                <?php foreach ($jobs as $job):
                  $js = new FrozenTime($job->dateStartTime);
                  $je = $job->dateEndTime
                        ? new FrozenTime($job->dateEndTime)
                        : (clone $js)->addHours($job->duration);

                  if ($js->format('Y-m-d') <= $dayStr
                   && $je->format('Y-m-d') >= $dayStr): ?>
                    <button
                      type="button"
                      class="btn schedule-job-card p-1 mb-1 text-left bg-info text-white rounded"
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
                        data-type="<?= h(isset($job->client) ? $job->client->type : 'N/A') ?>"
                        data-rate="<?= h($job->rate) ?>">
                      <?= h($job->title) ?>
                      <?php if (!empty($job->client->type)): ?>
                        <span class="badge badge-light ml-1"><?= h($job->client->type) ?></span>
                      <?php endif; ?>
                      <?php if ($job->status === 'Completed'): ?>
                          <i class="fas fa-check-circle completed-icon ml-1" title="Completed"></i>
                      <?php endif; ?>
                    </button>
                <?php endif; endforeach; ?>
              </td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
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
                    <!-- Removed the select control for job type; only display value -->
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Type</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobType"></p>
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
                        <p class="form-display h6 mb-0" id="jobDuration"></p>
                    </div>


                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Job Value</label>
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
                            'required' => true,
                            'templates' => [
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please select a Job Mode</div></div>'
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
                    <!-- Removed Job Type selection from the Add Job modal -->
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
                                    'required' => true,
                                    'id' => 'durationHours',
                                    'templates' => [
                                        'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Please enter a value from 0 to 12 </div></div>'
                                    ]
                                ]) ?>
                            </div>
                            <div class="col">
                                <?= $this->Form->control('duration_minutes', [
                                    'label' => 'Minutes',
                                    'type' => 'select',
                                    'options' => ['0' => '0', '15' => '15', '30' => '30', '45' => '45'],
                                    'class' => 'form-control',
                                    'required' => true,
                                    'id' => 'durationMinutes',
                                ]) ?>
                            </div>
                        </div>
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
                                'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Pay must be between $1 and $9999 per hour</div></div>'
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
                            'class' => 'form-control'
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

    .completed-icon {
        color: #28a745;
        -webkit-text-stroke: 0.5px #000;
        text-stroke: 1px #000;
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
            const duration = button.data('duration');
            const rate = button.data('rate');
            const address = button.data('address');
            const notes = button.data('notes');
            const type = button.data('type');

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

            modal.find('#jobAddress').text(address);
            modal.find('#editLocationQuick').val(address);

            modal.find('#jobNotes').html(notes ? notes.replace(/(https?:\/\/[^\s]+)/g, '<a href=\"$1\" target=\"_blank\">$1</a>') : 'No notes');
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
        $('.editable-view').removeClass('d-none');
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
                const $field = $(this);
                if (!this.checkValidity()) {
                    $field.addClass('is-invalid');

                    $field.off('input change').on('input change', function () {
                        $field.removeClass('is-invalid');
                    });

                    isValid = false;
                } else {
                    $field.removeClass('is-invalid');
                }
            });

            return isValid;
        }

        $(document).on('blur', ':input', function () {
            if (this.checkValidity()) {
                $(this).removeClass('is-invalid');
            }
        });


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
        // No changes to job type here, as it is removed from the add job modal.
    });

    $('input[name="type"]').each(function () {
        if ($(this).is(':checked')) {
            $(this).closest('label').addClass('active');
        }
    });
</script>
