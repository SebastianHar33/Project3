<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
<?= $this->Html->css('https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css') ?>
<?= $this->Html->script('https://cdn.jsdelivr.net/npm/flatpickr') ?>

<?= $this->Html->scriptBlock(
    'window.blockedDates     = ' . json_encode($blockedDatesArr ?? []) . ';
     window.blockedTimesArray = ' . json_encode($blockTimeArr ?? []) . ';'
) ?>

<script>
    // Make blocked times available to the external JS file
    var blockedTimesArray = <?= json_encode($blockTimeArr ?? []); ?>;
    var blockedDates       = <?= json_encode($blockedDatesArr ?? []) ?>;
</script>
<?= $this->Html->script('requests/add') ?>
<div class="booking-page section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-heading text-center mb-5">
                    <h6>| Book a Job</h6>
                    <h2>Interpreter Booking Request</h2>
                    <p>Please fill in the details and we'll get back to you.</p>
                </div>

                <div class="contact form content shadow-sm p-5 bg-white rounded">
                    <?= $this->Form->create($request, ['type' => 'file', 'id' => 'request-form']) ?>
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('name', [
                                'label' => 'Full Name',
                                'class' => 'form-control',
                                'placeholder' => 'Your Full Name',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('email', [
                                'label' => 'Email Address',
                                'type' => 'email',
                                'class' => 'form-control',
                                'placeholder' => 'Your Email Address',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('phone', [
                                'label' => 'Phone Number',
                                'type' => 'tel',
                                'class' => 'form-control',
                                'placeholder' => 'Contact Phone Number',
                                'maxlength' => 10,
                                'onkeypress' => 'return (event.charCode >= 48 && event.charCode <= 57)',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, ""); if(this.value.length > 10) this.value = this.value.slice(0,10);'
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('mode', [
                                'label' => 'Mode of Appointment',
                                'type' => 'select',
                                'options' => [
                                    'Phone' => 'Phone',
                                    'Video' => 'Video',
                                    'On-site' => 'On Site'
                                ],
                                'empty' => 'Select a mode...',
                                'class' => 'form-control',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('date', [
                                'label' => 'Booking Date & Time',
                                'type' => 'text',
                                'class' => 'form-control datepicker',
                                'placeholder' => 'Select a date',
                                'min' => date('Y-m-d\TH:i', strtotime('+15 days')),
                                'id' => 'appointment-date',
                                'required' => true
                            ]) ?>
                            <div id="date-error" class="text-danger" style="display: none;"></div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('duration', [
                                'label' => 'Duration (hours)',
                                'type' => 'number',
                                'class' => 'form-control',
                                'min' => 0.25,
                                'max' => 8,
                                'step' => 0.25,
                                'placeholder' => 'e.g. 1.5',
                                'required' => true,
                                'id' => 'appointment-duration'
                            ]) ?>

                        </div>

                        <div class="col-12 mb-4">
                            <?= $this->Form->control('notes', [
                                'label' => 'Additional Notes',
                                'type' => 'textarea',
                                'rows' => 5,
                                'class' => 'form-control',
                                'placeholder' => 'Any special requests or instructions...'
                            ]) ?>
                        </div>
                        <div class="col-12 mb-4">
                            <?= $this->Form->control('attachments[]', [
                                'type' => 'file',
                                'multiple' => true,
                                'label' => 'Upload Supporting Document (optional)',
                                'class' => 'form-control'
                            ]) ?>
                        </div>
                        <?= $this->Form->hidden('status', ['value' => 'pending']) ?>

                        <div class="col-12 text-center mt-3">
                            <?= $this->Form->button('Submit Booking', ['class' => 'btn btn-primary btn-lg px-5']) ?>
                        </div>
                    </div>
                    <?= $this->Form->end() ?>
                </div>

            </div>
        </div>
    </div>
</div>
