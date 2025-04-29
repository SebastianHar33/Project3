<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contact $contact
 */
?>
<section id="home" class="main-banner">
    <div class="owl-carousel owl-banner">
        <div class="item" style="position: relative; background: url('<?= $this->Url->image("interpreter.jpg") ?>') center center/cover no-repeat;">
            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
            <div class="header-text" style="position: relative; z-index: 2;">
                <h2>Professional Language Support</h2>
                <p>Bridging communication gaps with expertise and care.</p>
            </div>
        </div>
        <div class="item" style="position: relative; background: url('<?= $this->Url->image("contact.jpg") ?>') center center/cover no-repeat;">
            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
            <div class="header-text" style="position: relative; z-index: 2;">
                <h2>Contact Us</h2>
                <p>We're here to answer your questions and support your needs.</p>
            </div>
        </div>
        <div class="item" style="background: url('<?= $this->Url->image("images/banner-02.jpg") ?>') center center/cover no-repeat;">
            <div class="header-text">
                <h2>Certified NAATI Interpreter</h2>
                <p>Specialized in Medical, Legal, and Community settings.</p>
            </div>
        </div>
        <div class="item" style="background: url('<?= $this->Url->image("images/banner-03.jpg") ?>') center center/cover no-repeat;">
            <div class="header-text">
                <h2>Available Across Australia</h2>
                <p>Phone, Video, and On-site appointments tailored to you.</p>
            </div>
        </div>
    </div>
</section>


<section id="about" class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="<?= $this->Url->image("profile.jpg") ?>" class="img-fluid rounded" alt="About Tania">
            </div>
            <div class="col-lg-6">
                <div class="section-heading">
                    <h6>| About Me</h6>
                    <h2>Spanish Interpreter & Translator</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin at pellentesque turpis, ac euismod arcu. Nulla laoreet mollis ornare. In risus orci, blandit vitae tristique non, euismod sit amet arcu. Aliquam malesuada laoreet nibh a ultrices. Cras auctor turpis ac velit bibendum, at dictum elit commodo. Curabitur pretium efficitur volutpat. Nunc laoreet mi eu justo sagittis viverra. Mauris eleifend mauris id lectus consectetur, eget malesuada enim bibendum. Nunc scelerisque eget ligula ac varius. Donec at semper neque, et laoreet ex. Sed at laoreet velit, non porta dolor. Nunc pharetra ex et vehicula condimentum. Pellentesque tristique vel felis cursus blandit. Phasellus sollicitudin mi sed augue sodales suscipit.</p>
                    <ul>
                        <li>Lorem ipsum dolor sit amet</li>
                        <li>Lorem ipsum dolor sit amet</li>
                        <li>Lorem ipsum dolor sit amet</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="services" class="fun-facts bg-light py-5">
    <div class="container text-center">
        <div class="section-heading mb-5">
            <h6>| Services</h6>
            <h2>Language Support Tailored for You</h2>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="counter">
                    <h4>Lorem ipsum dolor sit amet</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="counter">
                    <h4>Lorem ipsum dolor sit amet</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="counter">
                    <h4>Lorem ipsum dolor sit amet</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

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
                            <h6>010-020-0340<br><span>Phone Number</span></h6>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="item email d-flex align-items-center">
                            <img src="<?= $this->Url->image('images/email-icon.png') ?>" alt="Email Icon" style="max-width: 52px; margin-right:15px;">
                            <h6>info@villa.co<br><span>Business Email</span></h6>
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
                                'placeholder' => 'Your Phone Number...'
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




