<?php if (!empty($client->jobs)): ?>
    <div class="related mt-4">
        <h4>Related Jobs</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="relatedJobsTable">
                <thead>
                    <tr>
                        <th>Job Mode</th>
                        <th>Client Type</th>
                        <th>Pay</th>
                        <th>Duration</th>
                        <th>Start Time</th>
                        <th>Status</th>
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
                            <td><?= h($job->status ?? 'upcoming') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <p class="text-muted">No related jobs found.</p>
<?php endif; ?>
