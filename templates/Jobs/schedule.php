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

// 5) Today
$todayStr = FrozenTime::now()->format('Y-m-d');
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
                    <li class="breadcrumb-item active" aria-current="page"><?= __('Schedule') ?></li>
                </ol>
            </nav>
            <h1 class="mb-4">Schedule for <?= h($monthStart->format('F Y')) ?></h1>
        </div>
    </div>
</div>
</div>
<div class="container-fluid mt-4">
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

        <td class="schedule-cell position-relative
            <?= $isBlocked ? 'blocked-cell' : '' ?>
            <?= $dayStr === $todayStr ? ' today-cell' : '' ?>"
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
              data-reference="<?= h($job->reference) ?>"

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
                <?php if (!empty($job->request) && !empty($job->request->request_files)): ?>
                    <script type="application/json" id="job-files-<?= h($job->id) ?>">
        <?= json_encode(array_map(function ($file) {
                            return [
                                'file_name' => $file->original_name ?? $file->file_name ?? $file->filename,
                                'file_path' => $file->file_path ?? $file->filename,
                            ];
                        }, $job->request->request_files)) ?>
    </script>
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
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Reference</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobReference"></p>
                            <input type="text" class="form-control d-none editable-input" id="editReferenceQuick" name="reference" />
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

                <div class="form-group mt-4" id="jobFilesSection" style="display:none;">
                    <label class="text-muted small">Uploaded Files</label>
                    <ul class="list-unstyled mb-0" id="jobFileList"></ul>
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

    .today-cell {
        border: 2px solid #28a745;
        box-shadow: inset 0 0 0 3px #28a745;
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
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
            const reference = button.data('reference') || '—';
            modal.find('#jobReference').text(reference);
            modal.find('#editReferenceQuick').val(reference);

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

            // inputs
            const $rateInput    = $('#editRateQuick');
            const $hoursInput   = $('#editDurationHoursQuick');
            const $minsInput    = $('#editDurationMinutesQuick');
            const $valueInput   = $('#editJobValueQuick');

            // display paragraphs
            const $rateDisplay  = $('#jobRate').closest('.col-md-6');
            const $durDisplay   = $('#jobDuration').closest('.col-md-6');
            const $valDisplay   = $('#jobValueDisplay').closest('.col-md-6');

            if (mode === 'Translation') {
            // disable/clear form inputs
            $rateInput.prop('disabled', true).val('');
            $hoursInput.prop('disabled', true).val('');
            $minsInput.prop('disabled', true).val('');
            $valueInput.prop('disabled', false);

            // hide display of rate & duration
            $rateDisplay.hide();
            $durDisplay.hide();
            // show display of estimate
            $valDisplay.show();
            } else {
            // re-enable form inputs
            $rateInput.prop('disabled', false);
            $hoursInput.prop('disabled', false);
            $minsInput.prop('disabled', false);
            $valueInput.prop('disabled', true).val('');

            // show display of rate & duration
            $rateDisplay.show();
            $durDisplay.show();
            // hide display of estimate
            $valDisplay.hide();
            }
        }

        // bind it up
        $('#editTitleQuick').on('change', handleEditJobModeChange);
        $('#jobDetailsModal').on('shown.bs.modal', handleEditJobModeChange);

        // initial call in case the modal is already open
        handleEditJobModeChange();
    });
</script>
