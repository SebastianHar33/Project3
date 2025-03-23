<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">Edit Job Details</h5>
        <div>
            <?= $this->Html->link(__('Current Jobs'), ['action' => 'index'], ['class' => 'btn btn-outline-primary btn-sm mr-2']) ?>
            <?= $this->Html->link(__('✅ Completed Jobs'), ['action' => 'list'], ['class' => 'btn btn-outline-success btn-sm']) ?>
        </div>
    </div>

    <div class="card-body">
        <?= $this->Form->create($job, ['class' => 'needs-validation']) ?>

        <div class="form-group mb-4">
            <label class="form-label text-muted">Start Date & Time</label>
            <?= $this->Form->control('dateStartTime', [
                'label' => false,
                'type' => 'datetime-local',
                'class' => 'form-control rounded',
                'value' => $job->dateStartTime ? $job->dateStartTime->format('Y-m-d\TH:i') : null,
                'placeholder' => 'Choose start date and time',
                'templates' => [
                    'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Select Date</div></div>'
                ]
            ]) ?>
        </div>

        <div class="form-group mb-4">
            <label class="form-label text-muted">Payment Status</label>
            <?= $this->Form->control('paymentStatus', [
                'label' => false,
                'options' => ['Received' => 'Received', 'Invoiced' => 'Invoiced', 'Billable' => 'Billable'],
                'empty' => 'Select Payment Status',
                'class' => 'form-control rounded'
            ]) ?>
        </div>

        <div class="form-group mb-4">
            <label class="form-label text-muted">Pay Rate ($)</label>
            <?= $this->Form->control('rate', [
                'label' => false,
                'type' => 'number',
                'step' => '0.01',
                'min' => 1,
                'max' => 9999,
                'class' => 'form-control rounded',
                'placeholder' => 'Enter hourly rate',
                'required' => true,
                'templates' => [
                    'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Enter Appropriate Pay Rate</div></div>'
                ]
            ]) ?>
        </div>

        <div class="form-group mb-4">
            <label class="form-label text-muted">Duration (Hours)</label>
            <?= $this->Form->control('duration', [
                'label' => false,
                'type' => 'number',
                'min' => 1,
                'max' => 12,
                'class' => 'form-control rounded',
                'placeholder' => 'Enter job duration',
                'required' => true,
                'templates' => [
                    'inputContainer' => '<div class="form-group">{{content}}<div class="invalid-feedback">Required field: Enter Appropriate Duration</div></div>'
                ]
            ]) ?>
        </div>

        <div class="text-right mt-4">
            <?= $this->Form->button(__('Save Changes'), ['class' => 'btn btn-primary px-4']) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>

