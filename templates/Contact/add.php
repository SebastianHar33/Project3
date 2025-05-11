<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contact $contact
 */
?>
<div class="contact-page section">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="section-heading mb-4">
                    <h6>| Contact Us</h6>
                    <h2>Get In Touch With Us</h2>
                </div>
                <p>If you have any inquiries or need assistance, please feel free to reach out to us. We're happy to help you with interpreting services, bookings, and general questions.</p>

                <div class="row mt-4">
                    <div class="col-lg-12 mb-4">
                        <div class="item phone d-flex align-items-center">
                            <img src="<?= $this->Url->image('images/phone-icon.png') ?>" alt="Phone Icon" style="max-width: 52px; margin-right:15px;">
                            <h6><?= $this->ContentBlock->text("contact-phone") ?><br><span>Phone Number</span></h6>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="item email d-flex align-items-center">
                            <img src="<?= $this->Url->image('images/email-icon.png') ?>" alt="Email Icon" style="max-width: 52px; margin-right:15px;">
                            <h6><?= $this->ContentBlock->text("contact-email") ?><br><span>Business Email</span></h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-flex flex-column justify-content-start">
                <div class="contact form content shadow-sm p-4 bg-white rounded">
                    <?= $this->Form->create($contact, ['id' => 'contact-form']) ?>
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('name', [
                                'label' => 'Full Name',
                                'class' => 'form-control',
                                'placeholder' => 'Your Name...',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('email', [
                                'label' => 'Email Address',
                                'class' => 'form-control',
                                'placeholder' => 'Your E-mail...',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('phone', [
                                'label' => 'Phone Number',
                                'class' => 'form-control',
                                'placeholder' => 'Your Phone Number...',
                                'maxlength' => 10,
                                'pattern' => '[0-9]{10}',
                                'title' => 'Please enter a valid 10 digit phone number'
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('subject', [
                                'label' => 'Subject',
                                'class' => 'form-control',
                                'placeholder' => 'Subject...'
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('text', [
                                'label' => 'Message',
                                'type' => 'textarea',
                                'rows' => 5,
                                'class' => 'form-control',
                                'placeholder' => 'Your Message...'
                            ]) ?>
                        </div>
                        <div class="col-lg-12 text-center">
                            <?= $this->Form->button('Send Message', ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>

        </div>

    </div>
</div>
