<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Job> $jobs
 * @var \Cake\Collection\CollectionInterface|string[] $clients
 */
?>
<body class="d-flex flex-column h-100">
<main class="flex-shrink-0">
    <section class="py-5">

        <div class="jobs index content container-fluid">
            <div class="container px-5 my-5">
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">List of Completed Jobs</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                            <tr>
                                <th><?= $this->Paginator->sort('title', 'Job Mode') ?></th>
                                <th><?= $this->Paginator->sort('agency_id', 'Client') ?></th>
                                <th><?= $this->Paginator->sort('rate', 'Pay') ?></th>
                                <th><?= $this->Paginator->sort('duration', 'Duration (hrs)') ?></th>
                                <th><?= $this->Paginator->sort('dateStartTime', 'Start Time') ?></th>
                                <th><?= $this->Paginator->sort('status', 'Status') ?></th>
                                <th><?= $this->Paginator->sort('paymentStatus', 'Payment Status') ?></th>
                                <th class="actions"><?= __('Actions') ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <?php if ($job->status === 'Completed'): ?>
                                    <tr>
                                        <td><?= h($job->title) ?></td>
                                        <td><?= h($clients[$job->agency_id]) ?></td>
                                        <td>$<?= h($job->rate) ?></td>
                                        <td><?= h($job->duration) ?></td>
                                        <td><?= h($job->dateStartTime) ?></td>
                                        <td><span class="badge badge-success"><?= h($job->status) ?></span></td>
                                        <td><?= h($job->paymentStatus) ?></td>
                                        <td class="actions">
                                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $job->id], ['class' => 'btn btn-warning']) ?>
                                            <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $job->id], ['confirm' => __('Are you sure you want to delete {0}?', $job->dateStartTime),  'class' => 'btn btn-danger btn']) ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        <nav>
                            <ul class="pagination justify-content-center">

                                <?= $this->Paginator->prev(
                                    '<span aria-hidden="true">&laquo;</span><span class="sr-only">Previous</span>',
                                    [
                                        'escape' => false,
                                        'class' => 'page-link',
                                        'tag' => 'a',
                                        'templates' => [
                                            'prevActive' => '<li class="page-item"><a class="page-link" rel="prev" href="{{url}}">{{text}}</a></li>',
                                            'prevDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
                                        ]
                                    ]
                                ) ?>

                                <?= $this->Paginator->numbers([
                                    'modulus' => 5,
                                    'first' => 1,
                                    'last' => 1,
                                    'tag' => 'li',
                                    'class' => 'page-link',
                                    'currentClass' => 'active',
                                    'templates' => [
                                        'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                                        'current' => '<li class="page-item active"><a class="page-link" href="{{url}}">{{text}}</a></li>',
                                        'ellipsis' => '<li class="page-item disabled"><span class="page-link">...</span></li>',
                                    ]
                                ]) ?>

                                <?= $this->Paginator->next(
                                    '<span aria-hidden="true">&raquo;</span><span class="sr-only">Next</span>',
                                    [
                                        'escape' => false,
                                        'class' => 'page-link',
                                        'tag' => 'a',
                                        'templates' => [
                                            'nextActive' => '<li class="page-item"><a class="page-link" rel="next" href="{{url}}">{{text}}</a></li>',
                                            'nextDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
                                        ]
                                    ]
                                ) ?>

                            </ul>
                        </nav>

                        <p class="text-center">
                            <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?>
                        </p>


                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
</body>



