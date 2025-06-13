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
                <div class="mb-3">
                    <?= $this->Html->link('<i class="fas fa-arrow-left me-1"></i> Back',
                        ['controller' => 'Requests', 'action' => 'choose'],
                        ['class' => 'btn btn-outline-secondary btn-sm', 'escape' => false]
                    ) ?>
                </div>

                <div class="section-heading text-center mb-5 position-relative">
                    <h6>| Book a Job</h6>
                    <h2><?= $this->ContentBlock->text('booking-heading') ?></h2>
                    <p><?= $this->ContentBlock->text('booking-subheading') ?></p>
                    <p>
                        <?php
                        $contactLink = $this->Url->build([
                            'controller' => 'Landing',
                            'action' => 'index',
                            'plugin' => false,
                            '#' => 'contact'
                        ]);
                        $rawHtml = $this->ContentBlock->html('booking-contact-text');
                        echo str_replace('{{contact-link}}', $contactLink, $rawHtml);
                        ?>
                    </p>
                </div>

                <div class="contact form content shadow-sm p-5 bg-white rounded">
                    <?= $this->Form->create($request, ['type' => 'file', 'id' => 'request-form']) ?>
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('name', [
                                'label' => 'Full Name <span class="text-danger">*</span>',
                                'escape' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Your Full Name',
                                'data-required' => true,
                                'required' => false,
                                'id' => 'name'
                            ]) ?>
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('email', [
                                'label' => 'Email Address <span class="text-danger">*</span>',
                                'escape' => false,
                                'type' => 'email',
                                'class' => 'form-control',
                                'placeholder' => 'Your Email Address',
                                'data-required' => true,
                                'required' => false,
                                ]) ?>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>


                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('phone', [
                                'label' => 'Phone Number <span class="text-danger">*</span>',
                                'escape' => false,
                                'type' => 'tel',
                                'class' => 'form-control',
                                'placeholder' => 'Contact Phone Number',
                                'maxlength' => 10,
                                'onkeypress' => 'return (event.charCode >= 48 && event.charCode <= 57)',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0,10);',
                                'data-required' => true,
                                'required' => false,
                                'id' => 'phone'
                            ]) ?>
                            <div class="invalid-feedback">Please enter your phone number.</div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('mode', [
                                'label' => 'Mode of Appointment <span class="text-danger">*</span>',
                                'escape' => false,
                                'type' => 'select',
                                'options' => [
                                    'Phone' => 'Phone',
                                    'Video' => 'Video',
                                    'On-site' => 'On Site'
                                ],
                                'empty' => 'Select a mode...',
                                'class' => 'form-control',
                                'data-required' => true,
                                'required' => false,
                                ]) ?>
                            <div class="invalid-feedback">Please select a mode.</div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('date', [
                                'label' => 'Booking Date & Time <span class="text-danger">*</span>',
                                'escape' => false,
                                'type' => 'text',
                                'class' => 'form-control datepicker',
                                'placeholder' => 'Select a date',
                                'min' => date('Y-m-d\TH:i', strtotime('+15 days')),
                                'id' => 'appointment-date',
                                'data-required' => true,
                                'required' => false,
                                ]) ?>
                            <div class="invalid-feedback" id="date-error">Please select a date and time.</div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('duration', [
                                'label' => 'Duration (Hours) <span class="text-danger">*</span>',
                                'escape' => false,
                                'type' => 'select',
                                'class' => 'form-control',
                                'options' => $durationOptions,
                                'empty' => 'Select duration...',
                                'data-required' => true,
                                'id' => 'appointment-duration',
                                'required' => false,
                            ]) ?>
                            <div class="invalid-feedback">Please enter your phone number.</div>
                        </div>

                        <div class="col-12 mb-4">
                            <?= $this->Form->control('notes', [
                                'label' => 'Additional Notes',
                                'type' => 'textarea',
                                'rows' => 5,
                                'class' => 'form-control',
                                'placeholder' => 'Any special requests or instructions...',
                                'required' => false,
                            ]) ?>
                        </div>
                        <div class="col-12 mb-4">
                            <?= $this->Form->control('attachments[]', [
                                'type' => 'file',
                                'multiple' => true,
                                'label' => 'Upload Supporting Document',
                                'class' => 'form-control',
                                'required' => false,
                                'accept' => '.pdf,.doc,.docx,.png,.jpg,.jpeg'

                            ]) ?>
                        </div>
                        <?= $this->Form->hidden('status', ['value' => 'pending']) ?>

                        <div class="col-12 text-center mt-3">
                            <?= $this->Form->button('Submit Booking', ['class' => 'btn btn-primary btn-lg px-5']) ?>
                        </div>
                        <div class="col-12 text-center mt-3">
                            <?= $this->Html->link('Need a Translation Instead?',
                                ['controller' => 'Requests', 'action' => 'translation'],
                                ['class' => 'btn btn-outline-dark btn-sm mt-2']
                            ) ?>
                        </div>
                    </div>
                    <?= $this->Form->end() ?>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: none;
    }
</style>
