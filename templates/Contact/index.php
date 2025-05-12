<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Contact> $contact
 */
?>
<div class="container-fluid">
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('Enquiries') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= __('Enquiries') ?></h1>
            </div>
        </div>
    </div>

    <div class="row mb-4 gx-3 gy-3 align-items-stretch">
        <div class="col-12 col-lg-9">
            <?= $this->Form->create(null, ['type' => 'get']) ?>
            <div class="input-group h-100 shadow-sm">
                <input type="search" name="search" class="form-control" placeholder="<?= __('Search Enquiries') ?>"
                       value="<?= h($this->request->getQuery('search')) ?>" aria-label="Search Enquiries" style="flex: 3; font-weight: 500;" />

                <select name="sent" class="form-control" style="flex: 1;">
                    <option value=""><?= __('Sent Status') ?></option>
                    <option value="1" <?= $this->request->getQuery('sent') === '1' ? 'selected' : '' ?>><?= __('Sent') ?></option>
                    <option value="0" <?= $this->request->getQuery('sent') === '0' ? 'selected' : '' ?>><?= __('Not Sent') ?></option>
                </select>

                <?php if ($this->request->getQuery('archived')): ?>
                    <?= $this->Form->hidden('archived', ['value' => '1']) ?>
                <?php endif; ?>

                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                <?php
                $resetParams = ['action' => 'index'];
                if ($this->request->getQuery('archived')) {
                    $resetParams['?'] = ['archived' => 1];
                }
                ?>
                <?= $this->Html->link(__('Reset'), $resetParams, ['class' => 'btn btn-outline-secondary']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
        <div class="col-12 col-lg-3 text-lg-end">
            <?php if ($this->request->getQuery('archived')): ?>
                <?= $this->Html->link('Show Active Enquiries', ['action' => 'index'], ['class' => 'btn btn-primary w-100 w-lg-auto h-100 shadow-sm']) ?>
            <?php else: ?>
                <?= $this->Html->link('Show Archived Enquiries', ['action' => 'index', '?' => ['archived' => 1]], ['class' => 'btn btn-secondary w-100 w-lg-auto h-100 shadow-sm']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= __('Contact Enquiries') ?></h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle mb-0 text-center">
                    <thead class="thead-light">
                    <tr>
                        <th><?= __('Name') ?></th>
                        <th><?= __('Email') ?></th>
                        <th><?= __('Subject') ?></th>
                        <th><?= __('Received') ?></th>
                        <th><?= __('Marked as Sent?') ?></th>
                        <th><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($contact as $entry): ?>
                        <tr>
                            <td><?= h($entry->name) ?></td>
                            <td><?= h($entry->email) ?></td>
                            <td><?= h($entry->subject) ?></td>
                            <td><?= h($entry->created) ?></td>
                            <td>
                                <?php if ($entry->sent): ?>
                                    <span class="badge badge-success">Yes</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <?= $this->Html->link(__('View'), ['action' => 'view', $entry->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>

                                    <?php if (!$entry->sent && !$entry->archived): ?>
                                        <?= $this->Html->link(__('Mark as Sent'), ['action' => 'mark', $entry->id], ['class' => 'btn btn-outline-success btn-sm']) ?>
                                    <?php endif; ?>

                                    <?php if (!$entry->archived): ?>
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm custom-delete"
                                                data-url="<?= $this->Url->build(['action' => 'archive', $entry->id]) ?>"
                                                data-name="<?= h($entry->name) ?>">
                                            <?= __('Archive') ?>
                                        </button>
                                    <?php else: ?>
                                        <?= $this->Html->link(__('Revert'), ['action' => 'revert', $entry->id], [
                                            'class' => 'btn btn-outline-secondary btn-sm',
                                            'confirm' => __('Are you sure you want to restore this enquiry?')
                                        ]) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($contact)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted"><?= __('No Enquiries found.') ?></td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-auto mb-3 mb-md-0">
                    <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?>
                </div>
                <div class="col-md-auto">
                    <nav aria-label="Pagination">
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



<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= __('Confirm Archive') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="deleteConfirmationMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= __('Cancel') ?></button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton"><?= __('Archive') ?></button>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->scriptBlock(<<<'JS'
    $(document).ready(function() {
        let deleteUrl = '';
        $('.custom-delete').on('click', function(e) {
            e.preventDefault();
            deleteUrl = $(this).data('url');
            const contactName = $(this).data('name');
            $('#deleteConfirmationMessage').text('Are you sure you want to archive ' + contactName + '?');
            $('#deleteConfirmationModal').modal('show');
        });

        $('#confirmDeleteButton').on('click', function() {
            const form = $('<form>', {
                'method': 'post',
                'action': deleteUrl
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
JS
) ?>
