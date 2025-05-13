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

<div class="container-fluid mt-4">
  <h1 class="mb-4">Schedule for <?= h($monthStart->format('F Y')) ?></h1>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <?= $this->Html->link('Previous',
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
    <?= $this->Html->link('Next',
          ['action'=>'schedule','?' => ['date'=> $nextMonth . '-01']],
          ['class'=>'btn btn-outline-primary']
        ) ?>
  </div>

  <div class="table-responsive calendar-wrapper">
  <table class="table table-bordered text-center mb-0 calendar-table"
         style="table-layout:fixed; width:100%">
    <thead class="thead-light">
      <tr>
        <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow): ?>
          <th style="width:14.285%"><?= h($dow) ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($weeks as $week): ?>
      <tr>
        <?php foreach ($week as $day):
          $dayStr    = $day->format('Y-m-d');
          $isBlocked = in_array($dayStr, $blockedDates, true);
        ?>

        <td class="schedule-cell position-relative <?= $isBlocked ? 'blocked-cell' : '' ?>"
            style="height:180px; vertical-align:top; overflow:hidden;">

            <!-- 1) fixed day number -->
            <div class="position-absolute" style="top:4px; left:4px; z-index:10;">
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

            <!-- 3) jobs overlapping this day -->
            <?php foreach ($jobs as $job):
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
              class="schedule-job-card btn btn-sm btn-block btn-info mb-1 text-left text-truncate"
              data-toggle="modal" data-target="#jobDetailsModal"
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
          <?php endif; endforeach; ?>
        </td>
        <?php endforeach; ?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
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

    .schedule-job-card.btn-info {
        background-color: #17a2b8;
        border-color:rgb(6, 70, 79);
        color: #fff;
        transition: background-color .2s, color .2s;
    }

    .day-number {
        position: absolute;
        top: 4px;
        left: 4px;
        z-index: 10;
    }
    
    .schedule-job-card {
        display: block;
        margin-top: 24px;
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