<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
?>
<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 * @var string $statusFilter
 */
?>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Job History') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Job History') ?></h1>
            </div>
        </div>
    </div>
    <div class="row mb-4 gx-3 gy-3 align-items-stretch">
        <div class="col-12 col-lg-9">
            <?= $this->Form->create(null, ['type' => 'get']) ?>
            <div class="input-group h-100 shadow-sm">
                <input type="search" name="search" class="form-control" placeholder="Search jobs"
                       value="<?= h($this->request->getQuery('search')) ?>" aria-label="Search Jobs" />
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
                <?= $this->Html->link(__('Reset'),
                    ['action' => 'list'] + ($statusFilter === 'cancelled' ? ['?' => ['status' => 'cancelled']] : []),
                    ['class' => 'btn btn-outline-secondary'])
                ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
        <div class="col-12 col-lg-3 text-lg-end">
            <?php if ($statusFilter === 'cancelled'): ?>
                <?= $this->Html->link('Show Completed Jobs', ['action' => 'list'], ['class' => 'btn btn-outline-primary w-100 w-lg-auto']) ?>
            <?php else: ?>
                <?= $this->Html->link('Show Cancelled Jobs', ['action' => 'list', '?' => ['status' => 'cancelled']], ['class' => 'btn btn-outline-secondary w-100 w-lg-auto']) ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= $statusFilter === 'cancelled' ? __('Cancelled Jobs') : __('Completed Jobs') ?></h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered table-nowrap text-center mb-0">
                    <thead class="thead-light">
                    <tr>
                        <th><?= __('Mode') ?></th>
                        <th><?= __('Client') ?></th>
                        <th><?= __('Rate') ?></th>
                        <th><?= __('Duration') ?></th>
                        <th><?= __('Start Time') ?></th>
                        <th><?= __('Status') ?></th>
                        <th><?= __('Payment') ?></th>
                        <th><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td><?= h($job->title) ?></td>
                            <td><?= h($clients[$job->agency_id] ?? '-') ?></td>
                            <td>$<?= h($job->rate) ?></td>
                            <td>
                                <?php
                                $hours = floor((float)$job->duration);
                                $minutes = round(((float)$job->duration - $hours) * 60);
                                echo "{$hours} hr" . ($hours != 1 ? 's' : '');
                                if ($minutes) echo " {$minutes} mins";
                                ?>
                            </td>
                            <td><?= h($job->dateStartTime->format('d/m/y, g:i a')) ?></td>
                            <td><span class="badge badge-success"><?= h($job->status) ?></span></td>
                            <td><span class="badge badge-info"><?= h($job->paymentStatus) ?></span></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-toggle="modal"
                                            data-target="#jobDetailsModal"
                                            data-id="<?= h($job->id) ?>"
                                            data-title="<?= h($job->title) ?>"
                                            data-agency="<?= h($clients[$job->agency_id] ?? '-') ?>"
                                            data-agencyid="<?= h($job->agency_id) ?>"
                                            data-type="<?= h($job->client->type ?? '') ?>"
                                            data-starttime="<?= h($job->dateStartTime->format('Y-m-d\TH:i')) ?>"
                                            data-duration="<?= h($job->duration) ?>"
                                            data-rate="<?= h($job->rate) ?>"
                                            data-address="<?= h($job->location) ?>"
                                            data-notes="<?= h($job->notes) ?>"
                                            data-paymentstatus="<?= h($job->paymentStatus) ?>"
                                    >
                                        View
                                    </button>
                                    <?= $this->Form->postLink(__('Revert'), ['action' => 'revert', $job->id], [
                                        'class' => 'btn btn-sm btn-outline-warning',
                                        'confirm' => 'Move this job back to Upcoming?'
                                    ]) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($jobs)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted"><?= __('No jobs found.') ?></td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-auto mb-3 mb-md-0">
                    <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} of {{count}} total')) ?>
                </div>
                <div class="col-md-auto">
                    <nav>
                        <ul class="pagination mb-0">
                            <?= $this->Paginator->prev('<span class="page-link">Prev</span>', ['escape' => false, 'class' => 'page-item']) ?>
                            <?= $this->Paginator->numbers([
                                'modulus' => 3,
                                'templates' => [
                                    'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                                    'current' => '<li class="page-item active"><span class="page-link">{{text}}</span></li>'
                                ]
                            ]) ?>
                            <?= $this->Paginator->next('<span class="page-link">Next</span>', ['escape' => false, 'class' => 'page-item']) ?>
                        </ul>
                    </nav>
                </div>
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
                    <button class="btn btn-large btn-light d-flex align-items-center" id="toggleEditBtn">
                        <i class="fas fa-edit mr-2"></i> Edit
                    </button>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

            <!-- Use the edit action if desired, or if you want to fully remove "type" from editing -->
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
                    <!-- Make sure there's no .form-display class here so it's always visible -->
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Type</label>
                        <div class="position-relative">
                            <!-- A read-only paragraph (never hidden on edit) -->
                            <p class="h6 mb-0" id="jobType"></p>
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
                                        <?php for ($i = 0; $i <= 12; $i++): ?>
                                            <option value="<?= $i ?>"><?= $i ?> hrs</option>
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
                        <label class="text-muted small">Pay Rate</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobRate"></p>
                            <input type="number" step="0.01" min="1" class="form-control d-none editable-input" id="editRateQuick" name="rate" />
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Payment Status</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobPaymentStatus">Not set</p>
                            <select class="form-control d-none editable-input" id="editPaymentStatusQuick" name="paymentStatus">
                                <option value="Paid">Paid</option>
                                <option value="Invoiced">Invoiced</option>
                                <option value="Billable">Billable</option>
                            </select>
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
<?= $this->Form->create(null, [
    'url' => ['controller' => 'Jobs', 'action' => 'list'],
    'method' => 'post'
]) ?>




<?= $this->Form->end() ?>

<!-- <div class="modal fade" id="cancelFilterModal" tabindex="-1" role="dialog" aria-labelledby="jobDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title" id="jobDetailsLabel">Filter Cancelled Jobs</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <label for="cancelTypeSelect" class="form-label">Choose Cancel Type:</label>
                <select id="cancelTypeSelect" class="form-control">
                    <option value="">-- Select --</option>
                    <option value="withoutpay">Cancelled Without Pay</option>
                    <option value="withpay">Cancelled With Pay</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Apply Filter</button>
            </div>
        </div>
    </div>
</div> -->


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


    .recently-updated-row {
        position: relative;
        z-index: 1;
        animation: pulseUpdate 2s ease-in-out infinite;
        box-shadow: 0 0 6px rgba(255, 193, 7, 0.25);
    }

    @keyframes pulseUpdate {
        0% { box-shadow: 0 0 8px rgba(40, 167, 69, 0.4); }
        50% { box-shadow: 0 0 14px rgba(40, 167, 69, 0.6); }
        100% { box-shadow: 0 0 8px rgba(40, 167, 69, 0.4); }
    }
</style>

<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    $(document).ready(function () {
        $('#jobDetailsModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const modal = $(this);

            const jobId = button.data('id');
            const title = button.data('title');
            const agency = button.data('agency');
            const agencyId = button.data('agencyid');
            const type = button.data('type'); // from the associated client
            const startTime = button.data('starttime');
            const duration = parseFloat(button.data('duration'));
            const rate = button.data('rate');
            const address = button.data('address');
            const notes = button.data('notes') || 'No notes';
            const paymentStatus = button.data('paymentstatus');

            modal.find('#editJobIdQuick').val(jobId);
            modal.find('#jobTitle').text(title);
            modal.find('#editTitleQuick').val(title);

            modal.find('#jobAgency').text(agency);
            modal.find('#editClientQuick').val(agencyId);

            // Type is always displayed as read only:
            modal.find('#jobType').text(type);

            modal.find('#editStartTimeQuick').val(startTime);
            // Format date/time for display
            const formatted = new Date(startTime).toLocaleString('en-AU', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
            });
            modal.find('#jobStartTime').text(formatted);

            // Duration split to hours and minutes
            const hrs = Math.floor(duration);
            const mins = Math.round((duration - hrs) * 60);
            const durationText = `${hrs} hr${hrs !== 1 ? 's' : ''}` + (mins > 0 ? ` ${mins} minutes` : '');

            modal.find('#jobDuration').text(durationText);
            modal.find('#editDurationHoursQuick').val(hrs);
            modal.find('#editDurationMinutesQuick').val(mins);

            modal.find('#jobRate').text('$' + rate);
            modal.find('#editRateQuick').val(rate);

            modal.find('#jobAddress').text(address);
            modal.find('#editLocationQuick').val(address);

            // modal.find('#jobNotes').html(notes ? notes.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank">$1</a>') : 'No notes');
            modal.find('#jobNotes').html(notes);
            modal.find('#editNotesQuick').val(notes);

            modal.find('#jobPaymentStatus').text(paymentStatus ? paymentStatus : 'Not set');
            modal.find('#editPaymentStatusQuick').val(paymentStatus || '');

            // Hide edit inputs by default
            $('.editable-input').addClass('d-none');
            // Show display paragraphs
            $('.form-display').removeClass('d-none');
            // Hide save button
            $('#saveQuickEditBtn').addClass('d-none');
        });

    });
    $('#toggleEditBtn').on('click', function () {
        $('.form-display').toggleClass('d-none');
        $('.editable-input').toggleClass('d-none');
        $('#saveQuickEditBtn').toggleClass('d-none');
    });
    $('#jobDetailsModal').on('hidden.bs.modal', function () {

        $('#toggleEditBtn').on('click', function () {
            // Toggle all editable inputs vs. displayed text
            $('.editable-input').toggleClass('d-none');
            $('.form-display').toggleClass('d-none');

            // Toggle Save button
            $('#saveQuickEditBtn').toggleClass('d-none');
        });
    });

    // On closing the modal, revert everything to display-only mode
    $('#jobDetailsModal').on('hidden.bs.modal', function () {
        $('.editable-input').addClass('d-none');
        $('.form-display').removeClass('d-none');
        $('#saveQuickEditBtn').addClass('d-none');
    });
</script>

