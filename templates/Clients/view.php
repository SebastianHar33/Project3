<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
$clients = $clients ?? []; // make sure $clients is available for modal data
?>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <h1 class="page-header-title"><?= h($client->name) ?></h1>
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
                    <?= $this->Html->link(__('Edit Client'), ['action' => 'edit', $client->id], ['class' => 'btn btn-outline-primary w-100 mb-2']) ?>
                    <?= $this->Form->postLink(__('Delete Client'), ['action' => 'delete', $client->id], [
                        'confirm' => __('Are you sure you want to delete {0}?', $client->name),
                        'class' => 'btn btn-outline-danger w-100 mb-2'
                    ]) ?>
                    <?= $this->Html->link(__('List Clients'), ['action' => 'index'], ['class' => 'btn btn-outline-primary w-100 mb-2']) ?>
                    <?= $this->Html->link(__('New Client'), ['action' => 'add'], ['class' => 'btn btn-outline-success w-100']) ?>
                </div>
            </aside>
        </div>

        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Client Details</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Name</th>
                            <td><?= h($client->name) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= h($client->email) ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?= h($client->phone) ?></td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td><?= h($client->type) ?></td>
                        </tr>
                        <tr>
                            <th>Id</th>
                            <td><?= $this->Number->format($client->id) ?></td>
                        </tr>
                        <tr>
                            <th>Created</th>
                            <td><?= h($client->created) ?></td>
                        </tr>
                        <tr>
                            <th>Modified</th>
                            <td><?= h($client->modified) ?></td>
                        </tr>
                    </table>

                    <?php if (!empty($client->jobs)): ?>
                        <div class="related mt-4">
                            <h4>Related Jobs</h4>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Job Mode</th>
                                            <th>Client Type</th>
                                            <th>Pay</th>
                                            <th>Duration</th>
                                            <th>Start Time</th>
                                            <th>Status</th>
                                            <th class="actions">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($client->jobs as $job): ?>
                                            <tr>
                                                <td><?= h($job->title) ?></td>
                                                <td><?= h($client->type) ?></td>
                                                <td>$<?= h($job->rate) ?></td>
                                                <td><?= h($job->duration) ?> hrs</td>
                                                <td><?= h($job->dateStartTime) ?></td>
                                                <td><?= h($job->status ?? 'Upcoming') ?></td>
                                                <td>
                                                    <button class="btn btn-primary"
                                                            data-toggle="modal"
                                                            data-target="#jobDetailsModal"
                                                            data-title="<?= h($job->title) ?>"
                                                            data-client="<?= h($client->name) ?>"
                                                            data-duration="<?= h($job->duration) ?>"
                                                            data-address="<?= h($job->location) ?>"
                                                            data-starttime="<?= h($job->dateStartTime) ?>"
                                                            data-notes="<?= h($job->notes) ?>"
                                                            data-type="<?= h($client->type) ?>">
                                                        <i class="fa fa-eye mr-1"></i> View
                                                    </button>
                                                    <?= $this->Html->link('Edit', ['controller' => 'Jobs', 'action' => 'edit', $job->id], ['class' => 'btn btn-warning']) ?>
                                                    <?= $this->Form->postLink('Delete', ['controller' => 'Jobs', 'action' => 'delete', $job->id], [
                                                        'confirm' => __('Are you sure you want to delete # {0}?', $job->id),
                                                        'class' => 'btn btn-danger'
                                                    ]) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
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

<?= $this->Html->scriptBlock("$(document).ready(function () {
    $('#jobDetailsModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        $('#jobDetailsLabel').text(button.data('title'));
        $('#jobAgency').text(button.data('client'));
        $('#jobDuration').text(button.data('duration'));
        $('#jobStartTime').text(button.data('starttime'));
        $('#jobAddress').text(button.data('address'));
        $('#jobType').text(button.data('type'));

        var notes = button.data('notes');
        var jobNote = $('#jobNotes');
        if (notes) {
            var urlPattern = /(https?:\\/\\/[^\s]+)/g;
            var urlNote = notes.replace(urlPattern, '<a href=\"$1\" target=\"_blank\">$1</a>');
            jobNote.html(urlNote);
        } else {
            jobNote.text('No notes.');
        }
    });
});") ?>
