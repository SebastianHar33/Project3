<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Request> $requests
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
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Job Requests') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Job Requests') ?></h1>
            </div>
        </div>
    </div>

    <div class="row mb-4 gx-3 gy-3 align-items-stretch">
        <div class="col-12 col-lg-9">
            <?= $this->Form->create(null, ['type' => 'get']) ?>
            <div class="input-group mb-3 shadow-sm">
                <input type="search" name="search" class="form-control" style="flex: 4;" placeholder="Search Requests"
                       value="<?= h($this->request->getQuery('search')) ?>" aria-label="Search" />
                <select name="mode" class="form-control" style="flex: 1;">
                    <option value=""><?= __('All Modes') ?></option>
                    <option value="Phone" <?= $this->request->getQuery('mode') === 'Phone' ? 'selected' : '' ?>>Phone</option>
                    <option value="On Site" <?= $this->request->getQuery('mode') === 'On Site' ? 'selected' : '' ?>>On Site</option>
                    <option value="Video" <?= $this->request->getQuery('mode') === 'Video' ? 'selected' : '' ?>>Video</option>
                    <option value="Translation" <?= $this->request->getQuery('mode') === 'Translation' ? 'selected' : '' ?>>Translation</option>
                </select>
                <select name="status" class="form-control" style="flex: 1;">
                    <option value=""><?= __('Status') ?></option>
                    <option value="pending" <?= $this->request->getQuery('status') === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Accepted" <?= $this->request->getQuery('status') === 'Accepted' ? 'selected' : '' ?>>Accepted</option>
                </select>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
                <?= $this->Html->link(__('Reset'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
        <div class="col-12 col-lg-3 text-lg-end">
            <?php if ($this->request->getQuery('status') === 'rejected'): ?>
                <?= $this->Html->link('Show Active Requests', ['action' => 'index'], ['class' => 'btn btn-outline-primary w-100 w-lg-auto']) ?>
            <?php else: ?>
                <?= $this->Html->link('Show Rejected Requests', ['action' => 'index', '?' => ['status' => 'rejected']], ['class' => 'btn btn-outline-secondary w-100 w-lg-auto']) ?>
            <?php endif; ?>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= ($this->request->getQuery('status')) === 'rejected' ? __('Rejected Requests') : __('All Requests') ?></h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered table-nowrap text-center mb-0">
                    <thead class="thead-light">
                    <tr>
                        <th><?= __('Reference') ?></th>
                        <th><?= __('Name') ?></th>
                        <th><?= __('Email') ?></th>
                        <th><?= __('Status') ?></th>
                        <th><?= __('Mode') ?></th>
                        <th><?= __('Duration') ?></th>
                        <th><?= __('Requested Date') ?></th>
                        <th><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?= h($request->reference) ?></td>
                            <td><?= h($request->name) ?></td>
                            <td><?= h($request->email) ?></td>
                            <td><?= h(ucfirst($request->status)) ?></td>
                            <td><?= h($request->mode) ?></td>
                            <td><?= h($request->mode === 'Translation' ? '-' : $request->duration . ' hrs') ?></td>
                            <td><?= h($request->created) ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <?= $this->Html->link(__('View'), ['action' => 'view', $request->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                                    <?php if ($request->status !== 'Rejected' && $request->status !== 'Accepted'): ?>
                                        <button type="button"
                                                class="btn btn-outline-success btn-sm custom-accept"
                                                data-url="<?= $this->Url->build(['action' => 'accept', $request->id]) ?>"
                                                data-name="<?= h($request->name) ?>">
                                            <?= __('Accept') ?>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($request->status !== 'Rejected' && $request->status !== 'Accepted'): ?>
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm custom-reject"
                                                data-url="<?= $this->Url->build(['action' => 'reject', $request->id]) ?>"
                                                data-name="<?= h($request->name) ?>">
                                            <?= __('Reject') ?>
                                        </button>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($requests)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted"><?= __('No requests found.') ?></td>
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
<div class="modal fade" id="acceptConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="acceptConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= __('Confirm Acceptance') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="acceptConfirmationMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= __('Cancel') ?></button>
                <button type="button" class="btn btn-success" id="confirmAcceptButton"><?= __('Accept') ?></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="rejectConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= __('Confirm Rejection') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="rejectConfirmationMessage"></p>
                <textarea id="rejectReasonInput" class="form-control mt-3" rows="3" placeholder="Enter reason for rejection..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= __('Cancel') ?></button>
                <button type="button" class="btn btn-danger" id="confirmRejectButton"><?= __('Reject') ?></button>
            </div>
        </div>
    </div>
</div>

<?= $this->Html->scriptBlock(<<<'JS'

$(document).ready(function() {
    let acceptUrl = '';
    $('.custom-accept').on('click', function(e) {
        e.preventDefault();
        acceptUrl = $(this).data('url');
        const requestName = $(this).data('name');
        $('#acceptConfirmationMessage').text('Are you sure you want to accept ' + requestName + '?');
        $('#acceptConfirmationModal').modal('show');
    });

    $('#confirmAcceptButton').on('click', function() {
        const form = $('<form>', {
            'method': 'post',
            'action': acceptUrl
        });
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

    $(document).ready(function() {
        let rejectUrl = '';
        $('.custom-reject').on('click', function(e) {
            e.preventDefault();
            rejectUrl = $(this).data('url');
            const requestName = $(this).data('name');
            $('#rejectConfirmationMessage').text('Are you sure you want to reject ' + requestName + '?');
            $('#rejectConfirmationModal').modal('show');
        });

        $(document).ready(function () {
    let rejectUrl = '';
    $('.custom-reject').on('click', function (e) {
        e.preventDefault();
        rejectUrl = $(this).data('url');
        const requestName = $(this).data('name');
        $('#rejectReasonInput').val('');
        $('#rejectConfirmationMessage').text('Are you sure you want to reject ' + requestName + '?');
        $('#rejectConfirmationModal').modal('show');
    });

    $('#confirmRejectButton').on('click', function () {
        const reason = $('#rejectReasonInput').val().trim();
        if (!reason) {
            alert('Please enter a reason for rejection.');
            return;
        }

        const form = $('<form>', {
            method: 'post',
            action: rejectUrl
        });

        const csrfToken = $('meta[name="csrfToken"]').attr('content');
        if (csrfToken) {
            form.append($('<input>', {
                type: 'hidden',
                name: '_csrfToken',
                value: csrfToken
            }));
        }

        form.append($('<input>', {
            type: 'hidden',
            name: 'rejection_reason',
            value: reason
        }));

        form.appendTo('body').submit();
    });
});

    });
JS
) ?>
