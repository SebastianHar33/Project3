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
            <div class="input-group shadow-sm mb-3 align-items-stretch">
                <input type="search" name="search" class="form-control me-2"
                       style="min-width: 220px; font-weight: 500;"
                       placeholder="Search jobs" value="<?= h($this->request->getQuery('search')) ?>" />

                <select name="title" class="form-control me-2" style="max-width: 140px;">
                    <option value=""><?= __('All Modes') ?></option>
                    <option value="Phone" <?= $this->request->getQuery('title') === 'Phone' ? 'selected' : '' ?>>Phone</option>
                    <option value="On Site" <?= $this->request->getQuery('title') === 'On Site' ? 'selected' : '' ?>>On Site</option>
                    <option value="Video" <?= $this->request->getQuery('title') === 'Video' ? 'selected' : '' ?>>Video</option>
                    <option value="Translation" <?= $this->request->getQuery('title') === 'Translation' ? 'selected' : '' ?>>Translation</option>
                </select>

                <select name="payment_status" class="form-control me-2" style="max-width: 140px;">
                    <option value=""><?= __('Payment') ?></option>
                    <option value="Paid" <?= $this->request->getQuery('payment_status') === 'Paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="Invoiced" <?= $this->request->getQuery('payment_status') === 'Invoiced' ? 'selected' : '' ?>>Invoiced</option>
                    <option value="Billable" <?= $this->request->getQuery('payment_status') === 'Billable' ? 'selected' : '' ?>>Billable</option>
                </select>

                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
                <?= $this->Html->link(__('Reset'), ['action' => 'list'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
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
                        <th><?= __('Job Value') ?></th>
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
                            <td>
                                <?php if ($job->title === 'Translation'): ?>
                                    $<?= h($job->estimate) ?>
                                <?php else: ?>
                                    $<?= h($job->rate) ?>/hr
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-success"><?= h($job->status) ?></span></td>
                            <td><span class="badge badge-info"><?= h($job->paymentStatus ?: 'Billable') ?></span></td>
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
                                            data-estimate="<?= h($job->estimate) ?>"
                                            data-reference="<?= h($job->reference) ?>"
                                    >
                                        View
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning"
                                            data-toggle="modal"
                                            data-target="#revertConfirmModal"
                                            data-id="<?= h($job->id) ?>"
                                            data-client="<?= h($clients[$job->agency_id] ?? '-') ?>">
                                        Revert
                                    </button>
                                </div>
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
            <?= $this->Form->create(null, [
                'url' => ['controller' => 'Jobs', 'action' => 'edit'],
                'id' => 'quickEditForm',
                'type' => 'post'
            ]) ?>
            <?= $this->Form->control('id', ['type' => 'hidden', 'id' => 'editJobIdQuick']) ?>
            <!-- Do NOT wipe this CSRF token -->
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
                    <!-- Make sure there's no .form-display class here so it's always visible -->
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Type</label>
                        <div class="position-relative">
                            <!-- A read-only paragraph (never hidden on edit) -->
                            <p class="h6 mb-0" id="jobType"></p>
                        </div>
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
                        <label id="jobStartTimeLabel" class="text-muted small">Start Time</label>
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

                    <div class="col-md-6 mb-4 d-none" id="jobValueGroup">
                        <label class="text-muted small">Job Value ($)</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="jobValueDisplay"></p>
                            <input type="number" step="0.01" min="1" class="form-control d-none editable-input" id="editJobValueQuick" name="estimate" />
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
<div class="modal fade" id="revertConfirmModal" tabindex="-1" role="dialog" aria-labelledby="revertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow rounded-lg">
            <?= $this->Form->create(null, [
                'url' => ['controller' => 'Jobs', 'action' => 'revert'],
                'id' => 'revertForm',
                'type' => 'post'
            ]) ?>
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="revertModalLabel"><i class="fas fa-undo-alt mr-2"></i>Confirm Revert</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="revertModalText">Are you sure you want to revert this job?</p>
                <?= $this->Form->control('id', ['type' => 'hidden', 'id' => 'revertJobId', 'label' => false]) ?>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <?= $this->Form->button('Yes, Revert', ['class' => 'btn btn-warning']) ?>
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
        $('#jobDetailsModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const modal = $(this);
            modal.find('input:not([type="hidden"]), select, textarea').val('');
            modal.find('.form-display').text('');
            modal.find('#jobValueGroup').addClass('d-none');

            const jobId = button.data('id');
            const title = button.data('title');
            const agency = button.data('agency');
            const agencyId = button.data('agencyid');
            const type = button.data('type');
            const startTime = button.data('starttime');
            const duration = parseFloat(button.data('duration')) || 0;
            const rate = button.data('rate');
            const address = button.data('address');
            const notes = button.data('notes') || 'No notes';
            const estimate = button.data('estimate');
            let paymentStatus = button.data('paymentstatus') || 'Billable';

            const isTranslation = title === 'Translation';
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
            if (isTranslation) {
                modal.find('#jobValueGroup').removeClass('d-none');
                modal.find('#jobValueDisplay').text('$' + estimate);
                modal.find('#editJobValueQuick').val(estimate).prop('disabled', false);

                modal.find('#jobRate').closest('.mb-4').addClass('d-none');
                modal.find('#jobDuration').closest('.mb-4').addClass('d-none');

                modal.find('label[for="editStartTimeQuick"]').text('Deadline');
                modal.find('#jobStartTimeLabel').text('Deadline');
                $('#editStartTimeQuick').prop('disabled', true);
                modal.find('#jobStartTime').text(new Date(startTime).toLocaleDateString('en-AU'));

            } else {
                modal.find('#jobValueGroup').addClass('d-none');
                modal.find('#editJobValueQuick').val('').prop('disabled', true);

                modal.find('#jobRate').closest('.mb-4').removeClass('d-none');
                modal.find('#jobDuration').closest('.mb-4').removeClass('d-none');

                modal.find('label[for="editStartTimeQuick"]').text('Start Time');
                modal.find('#jobStartTimeLabel').text('Start Time');
                $('#editStartTimeQuick').prop('disabled', false);


                const hrs = Math.floor(duration);
                const mins = Math.round((duration - hrs) * 60);
                const durationText = `${hrs} hr${hrs !== 1 ? 's' : ''}${mins ? ' ' + mins + ' minutes' : ''}`;
                modal.find('#jobDuration').text(durationText);
                modal.find('#editDurationHoursQuick').val(hrs);
                modal.find('#editDurationMinutesQuick').val(mins);


                modal.find('#jobRate').text('$' + rate);
                modal.find('#editRateQuick').val(rate);

                const formatted = new Date(startTime).toLocaleString('en-AU', {
                    day: '2-digit', month: '2-digit', year: 'numeric',
                    hour: 'numeric', minute: '2-digit', hour12: true
                });
                modal.find('#jobStartTime').text(formatted);
            }

            modal.find('#editJobIdQuick').val(jobId);
            modal.find('#jobTitle').text(title);
            modal.find('#editTitleQuick').val(title);
            modal.find('#jobAgency').text(agency);
            modal.find('#editClientQuick').val(agencyId);
            modal.find('#jobType').text(type);
            modal.find('#editStartTimeQuick').val(startTime);
            modal.find('#jobAddress').text(address);
            modal.find('#editLocationQuick').val(address);
            modal.find('#jobNotes').html(notes);
            modal.find('#editNotesQuick').val(notes);
            modal.find('#jobPaymentStatus').text(paymentStatus);
            modal.find('#editPaymentStatusQuick').val(paymentStatus);
            const reference = button.data('reference') || '—';
            modal.find('#jobReference').text(reference);
            modal.find('#editReferenceQuick').val(reference);
            modal.find('.editable-input').addClass('d-none');
            modal.find('.form-display').removeClass('d-none');
            modal.find('#saveQuickEditBtn').addClass('d-none');
        });

        $('#toggleEditBtn').on('click', function () {
            $('.editable-input').toggleClass('d-none');
            $('.form-display').toggleClass('d-none');
            $('#saveQuickEditBtn').toggleClass('d-none');
        });

        $('#jobDetailsModal').on('hidden.bs.modal', function () {
            const modal = $(this);
            modal.find('.editable-input').addClass('d-none');
            modal.find('.form-display').removeClass('d-none');
            modal.find('#saveQuickEditBtn').addClass('d-none');
            modal.find('input, select, textarea').prop('disabled', false);
        });

        $('#editTitleQuick').on('change', function () {
            const isTranslation = $(this).val() === 'Translation';

            if (isTranslation) {
                $('#jobValueGroup').removeClass('d-none');
                $('#editJobValueQuick').prop('disabled', false);

                $('#editRateQuick, #editDurationHoursQuick, #editDurationMinutesQuick').prop('disabled', true);
            } else {
                $('#jobValueGroup').addClass('d-none');
                $('#editJobValueQuick').val('').prop('disabled', true);

                $('#editRateQuick, #editDurationHoursQuick, #editDurationMinutesQuick').prop('disabled', false);
            }
        });

        $('#jobDetailsModal').on('shown.bs.modal', function () {
            $('#editTitleQuick').trigger('change');
        });
    });

    $('#revertConfirmModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const jobId = button.data('id');
        const client = button.data('client');

        const modal = $(this);
        modal.find('#revertJobId').val(jobId);
        modal.find('#revertModalText').text(`Are you sure you want to revert the job for ${client}?`);
    });

</script>

