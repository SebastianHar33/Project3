<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contact $contact
 */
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
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Enquiry'), ['controller' => 'Contact', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('View') ?></li>
                    </ol>
                </nav>
                <h1 class="page-header-title"><?= h($contact->name) ?></h1>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
            </div>
        </div>
    </div>

    <div class="row gx-3 gy-4">
        <div class="col-12 col-md-3">
            <aside class="card h-100">
                <div class="card-header">
                    <h4 class="card-title mb-0">Actions</h4>
                </div>
                <div class="card-body">
                    <?php if (!$contact->archived): ?>
                        <button type="button"
                                class="btn btn-outline-danger w-100 mb-2 custom-delete"
                                data-url="<?= $this->Url->build(['action' => 'archive', $contact->id]) ?>"
                                data-name="<?= h($contact->name) ?>">
                            <?= __('Archive Enquiry') ?>
                        </button>
                    <?php else: ?>
                        <?= $this->Html->link(__('Revert Enquiry'), ['action' => 'revert', $contact->id], [
                            'class' => 'btn btn-outline-warning w-100 mb-2',
                            'confirm' => __('Are you sure you want to restore this enquiry?')
                        ]) ?>
                    <?php endif; ?>


                    <?= $this->Html->link(__('Back to Enquiries'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary w-100 mb-2']) ?>

                    <?php if (!$contact->sent && !$contact->archived): ?>
                        <?= $this->Html->link(__('Mark as Sent'), ['action' => 'mark', $contact->id], ['class' => 'btn btn-success w-100']) ?>
                    <?php elseif ($contact->sent): ?>
                        <?= $this->Html->link(__('Remove Marked as Sent'), ['action' => 'remove', $contact->id], ['class' => 'btn btn-secondary w-100']) ?>
                    <?php elseif ($contact->archived): ?>
                        <button class="btn btn-secondary w-100" hidden><?= __('Cannot mark as sent (archived)') ?></button>
                    <?php endif; ?>


                </div>

            </aside>
        </div>

        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Enquiry Details</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Name</th>
                            <td><?= h($contact->name) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= h($contact->email) ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?= h($contact->phone) ?></td>
                        </tr>
                        <tr>
                            <th>Subject</th>
                            <td><?= h($contact->subject) ?></td>
                        </tr>
                        <tr>
                            <th>Received On</th>
                            <td><?= h($contact->created) ?></td>
                        </tr>
                        <tr>
                            <th>Marked as Sent?</th>
                            <td>
                                <?php if ($contact->sent): ?>
                                    Yes
                                <?php else: ?>
                                    No
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <h5>Message</h5>
                        <div class="p-3 bg-light border rounded">
                            <?= $this->Text->autoParagraph(h($contact->text)); ?>
                        </div>
                    </div>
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
