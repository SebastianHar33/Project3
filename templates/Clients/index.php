<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Client> $clients
 */
?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Clients') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Clients') ?></h1>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Search and New Client Button -->
    <div class="row mb-4 gx-3 gy-3 align-items-stretch">
        <div class="col-12 col-lg-9">
            <?= $this->Form->create(null, ['type' => 'get']) ?>
            <div class="input-group h-100 shadow-sm">
                <input type="search" name="search" class="form-control" placeholder="<?= __('Search Enquiries') ?>"
                       value="<?= h($this->request->getQuery('search')) ?>" aria-label="Search Enquiries" style="flex: 3; font-weight: 500;" />

                <select name="type" class="form-control" style="flex: 1;">
                    <option value=""><?= __('Client Type') ?></option>
                    <option value="Agency" <?= $this->request->getQuery('type') === 'Agency' ? 'selected' : '' ?>><?= __('Agency') ?></option>
                    <option value="Private" <?= $this->request->getQuery('type') === 'Private' ? 'selected' : '' ?>><?= __('Private') ?></option>
                </select>
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                <?php
                $resetParams = ['action' => 'index'];
                ?>
                <?= $this->Html->link(__('Reset'), $resetParams, ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
        <div class="col-12 col-lg-3 text-lg-end">
            <!-- Trigger Add Client Modal -->
            <button type="button" class="btn btn-primary w-100 w-lg-auto h-100 shadow-sm" data-toggle="modal" data-target="#addClientModal">
                <?= __('New Client') ?>
            </button>
        </div>
    </div>
    <!-- End Search and New Client Button -->

    <!-- Clients Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= __('Clients') ?></h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle mb-0 text-center">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center"><?= $this->Paginator->sort('name') ?></th>
                            <th class="text-center"><?= $this->Paginator->sort('email') ?></th>
                            <th class="text-center"><?= $this->Paginator->sort('phone') ?></th>
                            <th class="text-center"><?= $this->Paginator->sort('type', 'Type') ?></th>
                            <th class="text-center"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><?= h($client->name) ?></td>
                                <td><?= h($client->email) ?></td>
                                <td><?= h($client->phone) ?></td>
                                <td><?= h($client->type) ?></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        <!-- Single button for View/Edit. Notice the data-related-jobs attribute uses the related_jobs element -->
                                        <button type="button" class="btn btn-outline-primary btn-sm px-3"
                                                data-toggle="modal"
                                                data-target="#clientDetailsModal"
                                                data-id="<?= h($client->id) ?>"
                                                data-name="<?= h($client->name) ?>"
                                                data-email="<?= h($client->email) ?>"
                                                data-phone="<?= h($client->phone) ?>"
                                                data-type="<?= h($client->type) ?>"
                                                data-related-jobs="<?= htmlentities($this->element('related_jobs', ['client' => $client]), ENT_QUOTES) ?>">
                                            <?= __('View') ?>
                                        </button>
                                        <!-- Custom Delete Button -->
                                        <button type="button" class="custom-delete btn btn-outline-danger btn-sm px-3"
                                                data-url="<?= $this->Url->build(['action' => 'delete', $client->id]) ?>"
                                                data-name="<?= h($client->name) ?>">
                                            <?= __('Delete') ?>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($clients)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    <?= __('No clients found.') ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Pagination -->
        <div class="card-footer">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-auto mb-3 mb-md-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="text-secondary"><?= __('Showing:') ?></span>
                        <?= $this->Form->create(null, ['type' => 'get', 'id' => 'limitForm', 'class' => 'd-inline']) ?>
                        <?= $this->Form->control('limit', [
                            'type' => 'select',
                            'label' => false,
                            'value' => $this->request->getQuery('limit'),
                            'options' => [10 => 10, 15 => 15, 20 => 20],
                            'class' => 'form-select form-select-sm w-auto mx-1',
                            'onchange' => 'document.getElementById("limitForm").submit();'
                        ]) ?>
                        <?= $this->Form->end() ?>
                        <span class="text-secondary"><?= __('of') ?></span>
                        <span class="fw-semibold"><?= $this->Paginator->counter('{{count}}') ?></span>
                    </div>
                </div>
                <div class="col-md-auto">
                    <nav aria-label="Pagination">
                        <ul class="pagination mb-0">
                            <li class="page-item">
                                <?= $this->Paginator->prev('<span class="page-link">Prev</span>', ['escape' => false, 'tag' => 'li', 'class' => 'page-item']) ?>
                            </li>
                            <?= $this->Paginator->numbers([
                                'modulus' => 3,
                                'first' => 1,
                                'last' => 1,
                                'templates' => [
                                    'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                                    'current' => '<li class="page-item active"><a class="page-link" href="#">{{text}}</a></li>'
                                ]
                            ]) ?>
                            <?= $this->Paginator->next('<span class="page-link">Next</span>', ['escape' => false, 'tag' => 'li', 'class' => 'page-item']) ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Client Details Modal (for View & Edit) -->
<div class="modal fade" id="clientDetailsModal" tabindex="-1" role="dialog" aria-labelledby="clientDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow rounded-lg">
            <div class="modal-header bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="clientDetailsLabel">
                    <i class="fas fa-user text-primary mr-2"></i> Client Details
                </h5>
                <div class="btn-group">
                    <!-- Toggle Edit Mode -->
                    <button class="btn btn-large btn-light" id="toggleClientEditBtn">
                        <i class="fas fa-edit mr-2"></i> Edit
                    </button>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <?= $this->Form->create(null, ['url' => ['action' => 'edit'], 'id' => 'clientQuickEditForm']) ?>
            <?= $this->Form->control('id', ['type' => 'hidden', 'id' => 'editClientIdQuick']) ?>
            <div class="modal-body py-4 px-5">
                <div class="row">
                    <!-- Name Field -->
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Name</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="clientNameDisplay"></p>
                            <input type="text" class="form-control d-none editable-input" id="editClientNameQuick" name="name" />
                        </div>
                    </div>
                    <!-- Email Field -->
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Email</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="clientEmailDisplay"></p>
                            <input type="email" class="form-control d-none editable-input" id="editClientEmailQuick" name="email" />
                        </div>
                    </div>
                    <!-- Phone Field -->
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small">Phone</label>
                        <div class="position-relative">
                            <p class="form-display h6 mb-0" id="clientPhoneDisplay"></p>
                            <input type="tel" class="form-control d-none editable-input" id="editClientPhoneQuick" name="phone" maxlength="10" minlength="8" pattern="[0-9]{8,10}" title="Phone number must be 8–10 digits" />
                        </div>
                    </div>
                    <!-- Type Field with Segmented Control for Edit Mode -->
                    <div class="col-12 col-sm-6">
                        <label class="text-muted small">Type</label>
                        <div class="position-relative">
                            <!-- Read-only display -->
                            <p class="form-display h6 mb-0" id="clientTypeDisplay"></p>
                            <!-- Editable radio buttons: hidden by default -->
                            <div class="d-none editable-input" id="clientTypeEdit">
                                <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                <label class="btn btn-outline-primary flex-fill" id="edit_agency_show">
                                <input type="radio" name="type" value="Agency" autocomplete="off" required id="edit_agency">
                                <?= __('Agency') ?>
                            </label>
                            <label class="btn btn-outline-primary flex-fill" id="edit_private_show">
                                <input type="radio" name="type" value="Private" autocomplete="off" required id="edit_private">
                                <?= __('Private') ?>
                            </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Related Jobs Section -->
                <div id="relatedJobsContainer" class="mt-4">
                    <!-- The related jobs HTML will be loaded here from the button data attribute -->
                </div>
            </div>
            <div class="modal-footer bg-white border-top-0">
                <button type="submit" class="btn btn-success d-none" id="saveClientQuickEditBtn">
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

<!-- Add Client Modal -->
<div class="modal fade" id="addClientModal" tabindex="-1" role="dialog" aria-labelledby="addClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg">
            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="addClientModalLabel">
                    <i class="fas fa-plus text-success mr-2"></i> Add Client
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <?= $this->Form->create(null, ['url' => ['action' => 'add'], 'id' => 'addClientForm']) ?>
            <div class="modal-body px-5 pt-4 pb-2">
                <fieldset>
                    <legend><?= __('Client Details') ?></legend>
                    <div class="form-group">
                        <?= $this->Form->control('name', [
                            'class' => 'form-control',
                            'label' => ['text' => __('Name'), 'class' => 'form-label'],
                            'placeholder' => 'Client/Agency Name'
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('email', [
                            'class' => 'form-control',
                            'label' => ['text' => __('Email'), 'class' => 'form-label'],
                            'placeholder' => 'example@example.com'
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <?= $this->Form->control('phone', [
                            'type' => 'tel',
                            'class' => 'form-control',
                            'label' => ['text' => __('Phone'), 'class' => 'form-label'],
                            'placeholder' => '04XXXXXXXX'
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= __('Type') ?></label>
                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                            <label class="btn btn-outline-primary flex-fill">
                                <input type="radio" name="type" value="Agency" autocomplete="off" required>
                                <?= __('Agency') ?>
                            </label>
                            <label class="btn btn-outline-primary flex-fill">
                                <input type="radio" name="type" value="Private" autocomplete="off" required>
                                <?= __('Private') ?>
                            </label>
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="modal-footer bg-light border-top-0 d-flex justify-content-between px-4 py-3">
                <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-success']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- Custom Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationLabel"><?= __('Confirm Delete') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="deleteConfirmationMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= __('Cancel') ?></button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton"><?= __('Delete') ?></button>
            </div>
        </div>
    </div>
</div>

<!-- Job Modal HTML (Include this once on the page) -->
<div class="modal fade" id="jobDetailsModal" tabindex="-1" role="dialog" aria-labelledby="jobDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg">
            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="jobDetailsLabel">
                    <i class="fas fa-briefcase text-primary mr-2"></i> Job Details
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal"><span>&times;</span></button>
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


<?= $this->Html->scriptBlock(<<<'JS'
    // For Client Quick Edit Modal
    $(document).ready(function () {
            var  ROWTYPE = 'Agency'
             $('#clientDetailsModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const modal = $(this);
            // Retrieve client data from button data attributes
            const id = button.data('id');
            const name = button.data('name');
            const email = button.data('email');
            const phone = button.data('phone');
            const type = button.data('type');
            ROWTYPE = type
            const relatedJobsHTML = button.data('related-jobs');
            // Set data in modal view fields
            modal.find('#editClientIdQuick').val(id);
            modal.find('#clientNameDisplay').text(name);
            modal.find('#editClientNameQuick').val(name);
            modal.find('#clientEmailDisplay').text(email);
            modal.find('#editClientEmailQuick').val(email);
            modal.find('#clientPhoneDisplay').text(phone);
            modal.find('#editClientPhoneQuick').val(phone);
            modal.find('#clientTypeDisplay').text(type);
            // Set radio group value for editing type
            modal.find('input[name="type"]').each(function(){
                console.log($(this).val());
                if ($(this).val() === type) {
                    $(this).prop('checked', true);
                } else {
                    $(this).prop('checked', false);
                }
            });
            // Hide edit inputs by default within this modal
            modal.find('.editable-input').addClass('d-none');
            modal.find('.form-display').removeClass('d-none');
            $('#saveClientQuickEditBtn').addClass('d-none');

            // Load the related jobs into the container
            if (relatedJobsHTML && relatedJobsHTML.trim() !== '') {
                $('#relatedJobsContainer').html(relatedJobsHTML);
            } else {
                $('#relatedJobsContainer').html('<p class="text-muted">No related jobs found.</p>');
            }
        });

        $('#toggleClientEditBtn').on('click', function () {
            // Toggle editable inputs and static display within the modal
            $('#clientDetailsModal .editable-input').toggleClass('d-none');
            $('#clientDetailsModal .form-display').toggleClass('d-none');
            $('#saveClientQuickEditBtn').toggleClass('d-none');
            console.log('click edit')
            console.log(ROWTYPE)
            console.log($("#edit_agency"))
            console.log($("#edit_agency_show"))
            if(ROWTYPE.toLowerCase() == "agency") {
                console.log(1)
                    $("#edit_agency_show").addClass('active');
                    $("#edit_agency").prop('checked', true);
                }
                if(ROWTYPE.toLowerCase()  == "private") {
                console.log(2)
                $("#edit_private_show").addClass('active');

                    $("edit_private").prop('checked', true);
                }
        });
    });

    // For Add Client form, restrict phone input to digits only
    document.addEventListener('DOMContentLoaded', function () {
        const phoneInput = document.getElementById('addClientForm').querySelector('input[name="phone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });
        }
    });

    // Custom Delete Confirmation Modal JS
    $(document).ready(function() {
        let deleteUrl = '';
        $('.custom-delete').on('click', function(e) {
            e.preventDefault();
            deleteUrl = $(this).data('url');
            const clientName = $(this).data('name');
            $('#deleteConfirmationMessage').text('Are you sure you want to delete ' + clientName + '?');
            $('#deleteConfirmationModal').modal('show');
        });
        $('#confirmDeleteButton').on('click', function() {
            // Create a form and submit it using POST
            const form = $('<form>', {
                'method': 'post',
                'action': deleteUrl
            });
            // Append CSRF token from meta tag if available
            const csrfToken = $('meta[name="csrfToken"]').attr('content');
            if (csrfToken) {
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_csrfToken',
                    'value': csrfToken
                }));
            }
            form.appendTo('body').submit();
        });
    });
    $(document).ready(function(){
        $('#relatedJobsTable').DataTable({
            "paging": true,
            "ordering": true,
            "info": false,
            "searching": false,
            "lengthChange": false
        });
    });
JS
) ?>
