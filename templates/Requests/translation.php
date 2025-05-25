<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
<?= $this->Html->script('requests/translation') ?>
<script>
    // Make blocked dates available to the external JS file
    var blockedDatesArray = <?= json_encode($blockTimeArr ?? []); ?>;
</script>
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
                <div class="section-heading text-center mb-5">

                    <h6>| Book a Translation</h6>
                    <h2>Translation Service Request</h2>
                    <p>Please upload the documents you need translated and specify any deadlines.</p>
                    <p>
                        If you have any questions, feel free to contact us via the
                        <?= $this->Html->link(
                            'contact form here',
                            [
                                'controller' => 'Landing',
                                'action' => 'index',
                                'plugin' => false,
                                '#' => 'contact'
                            ]
                        ) ?>.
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
                                'id' => 'name',
                                'required' => false
                            ]) ?>
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>

                            <div class="col-lg-6 mb-4">
                                <?= $this->Form->control('email', [
                                    'label' => 'Email Address <span class="text-danger">*</span>',
                                    'escape' => false,
                                    'class' => 'form-control',
                                    'placeholder' => 'Your Email Address',
                                    'type' => 'email',
                                    'data-required' => true,
                                    'id' => 'email',
                                    'required' => false
                                ]) ?>
                                <div class="invalid-feedback">Please enter a valid email address.</div>

                            </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('phone', [
                                'label' => 'Phone Number <span class="text-danger">*</span>',
                                'escape' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Contact Phone Number',
                                'maxlength' => 10,
                                'type' => 'tel',
                                'data-required' => true,
                                'id' => 'phone',
                                'onkeypress' => 'return (event.charCode >= 48 && event.charCode <= 57)',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0,10);',
                                'required' => false
                            ]) ?>
                            <div class="invalid-feedback">Please enter a valid phone number.</div>

                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('date', [
                                'label' => 'Deadline (Preferred Completion Date) <span class="text-danger">*</span>',
                                'escape' => false,
                                'type' => 'datetime-local',
                                'class' => 'form-control',
                                'placeholder' => 'Select a deadline',
                                'id' => 'date-picker',
                                'min' => date('Y-m-d', strtotime('+15 days')),
                                'data-required' => true,
                                'required' => false
                            ]) ?>
                            <div id="date-error" class="invalid-feedback">Please select a valid date.</div>

                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('mode', [
                                'label' => 'Mode',
                                'class' => 'form-control',
                                'placeholder' => 'Default: Translation',
                                'value' => 'Translation',
                                'readonly' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('attachments[]', [
                                'type' => 'file',
                                'multiple' => true,
                                'label' => 'Upload Supporting Document',
                                'class' => 'form-control',
                                'accept' => 'application/pdf, image/*, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'required' => false,
                            ]) ?>
                        </div>

                        <div class="col-12 mb-4">
                            <?= $this->Form->control('notes', [
                                'label' => 'Message / Instructions',
                                'type' => 'textarea',
                                'rows' => 5,
                                'class' => 'form-control',
                                'placeholder' => 'Any Additional Message / Instructions...',
                                'required' => false,
                            ]) ?>
                        </div>

                        <?= $this->Form->hidden('status', ['value' => 'pending']) ?>

                        <div class="col-12 text-center">
                            <?= $this->Form->button('Submit Translation Request', ['class' => 'btn btn-primary btn-lg']) ?>
                        </div>
                        <div class="col-12 text-center mt-3">
                            <?= $this->Html->link('Need an Interpreter Instead?',
                                ['controller' => 'Requests', 'action' => 'add'],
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
