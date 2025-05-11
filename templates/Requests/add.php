<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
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
                    <?= $this->Form->create($request, ['type' => 'file']) ?>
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
                                'type' => 'number',
                                'class' => 'form-control',
                                'placeholder' => 'Contact Phone Number',
                                'maxlength' => 10,
                                'pattern' => '[0-9]{10}',
                                'title' => 'Please enter a valid 10 digit phone number'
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
                                'label' => 'Appointment Date & Time',
                                'type' => 'datetime-local',
                                'class' => 'form-control',
                                'min' => date('Y-m-d')
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('duration', [
                                'label' => 'Duration (in hours)',
                                'class' => 'form-control',
                                'placeholder' => 'e.g. 1.5'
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
                            <?= $this->Form->control('attachment', [
                                'type' => 'file',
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
