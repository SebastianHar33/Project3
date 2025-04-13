<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 text-dark d-flex align-items-center">
            <i class="fas fa-pen-alt text-primary mr-2"></i> Edit Job:
            <span class="ml-2 font-weight-normal text-muted"><?= h($clients[$job->agency_id] ?? 'Client') ?></span>
        </h1>
        <div>
            <?= $this->Html->link('<i class="fas fa-briefcase mr-1"></i> Upcoming Jobs', ['action' => 'index'], [
                'class' => 'btn btn-outline-primary btn-sm mr-2',
                'escape' => false
            ]) ?>
            <?= $this->Html->link('<i class="fas fa-check-circle mr-1"></i> Completed Jobs', ['action' => 'list'], [
                'class' => 'btn btn-outline-success btn-sm',
                'escape' => false
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom-0">
            <h6 class="mb-0 font-weight-bold text-secondary">
                <i class="fas fa-edit mr-1"></i> Update Job Details
            </h6>
        </div>

        <div class="card-body">
            <?= $this->Form->create($job, ['class' => 'needs-validation']) ?>

            <div class="form-group">
                <label class="text-muted font-weight-bold">
                    <i class="fas fa-calendar-alt mr-1"></i> Start Date & Time
                </label>
                <?= $this->Form->control('dateStartTime', [
                    'label' => false,
                    'type' => 'datetime-local',
                    'class' => 'form-control rounded',
                    'value' => $job->dateStartTime ? $job->dateStartTime->format('Y-m-d\TH:i') : null,
                    'required' => true
                ]) ?>
            </div>

            <div class="form-group">
                <label class="text-muted font-weight-bold">
                    <i class="fas fa-dollar-sign mr-1"></i> Pay Rate per hour ($)
                </label>
                <?= $this->Form->control('rate', [
                    'label' => false,
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => 1,
                    'max' => 9999,
                    'class' => 'form-control rounded',
                    'placeholder' => 'Enter hourly rate',
                    'required' => true
                ]) ?>
            </div>

            <div class="form-group">
                <label class="text-muted font-weight-bold">
                    <i class="fas fa-hourglass-half mr-1"></i> Duration (Hours)
                </label>
                <?= $this->Form->control('duration', [
                    'label' => false,
                    'type' => 'number',
                    'min' => 1,
                    'max' => 12,
                    'class' => 'form-control rounded',
                    'placeholder' => 'Enter job duration',
                    'required' => true
                ]) ?>
            </div>

            <div class="form-group">
                <label class="text-muted font-weight-bold">
                    <i class="fas fa-receipt mr-1"></i> Payment Status
                </label>
                <?= $this->Form->control('paymentStatus', [
                    'label' => false,
                    'options' => ['Received' => 'Received', 'Invoiced' => 'Invoiced', 'Billable' => 'Billable'],
                    'empty' => 'Select Payment Status',
                    'class' => 'form-control rounded'
                ]) ?>
            </div>

            <!-- Display the associated client's type as read-only -->
            <div class="form-group">
                <label class="text-muted font-weight-bold">
                    <i class="fas fa-info-circle mr-1"></i> Client Type
                </label>
                <input type="text" class="form-control rounded" value="<?= h($job->client->type ?? 'Not set') ?>" readonly>
            </div>

            <div class="mt-4 text-right">
                <?= $this->Form->button('Save Changes', [
                    'class' => 'btn btn-success px-4',
                    'escape' => false
                ]) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>