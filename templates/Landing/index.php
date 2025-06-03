<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contact $contact
 */
?>
<?= $this->Html->script('landing/index', ['block' => true]) ?>
<section id="home" class="main-banner">
    <div class="owl-carousel owl-banner">
        <div class="item" style="position: relative; background: url('<?= $this->Url->image($this->ContentBlock->imagePath("slide1-image")) ?>') center center/cover no-repeat;">
            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
            <div class="header-text" style="position: relative; z-index: 2; top: 50%; transform: translateY(-50%); text-align: left;">
                <h2><?= $this->ContentBlock->text("slide1-title") ?></h2>
                <p><?= $this->ContentBlock->text("slide1-description") ?></p>
            </div>
        </div>

        <div class="item" style="position: relative; background: url('<?= $this->Url->image($this->ContentBlock->imagePath("slide2-image")) ?>') center center/cover no-repeat;">
            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
            <div class="header-text" style="position: relative; z-index: 2; top: 50%; transform: translateY(-50%); text-align: left;">
                <h2><?= $this->ContentBlock->text("slide2-title") ?></h2>
                <p><?= $this->ContentBlock->text("slide2-description") ?></p>
            </div>
        </div>

        <div class="item" style="position: relative; background: url('<?= $this->Url->image($this->ContentBlock->imagePath("slide3-image")) ?>') center center/cover no-repeat;">
            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
            <div class="header-text" style="position: relative; z-index: 2; top: 50%; transform: translateY(-50%); text-align: left;">
                <h2><?= $this->ContentBlock->text("slide3-title") ?></h2>
                <p><?= $this->ContentBlock->text("slide3-description") ?></p>
            </div>
        </div>

        <div class="item" style="position: relative; background: url('<?= $this->Url->image($this->ContentBlock->imagePath("slide4-image")) ?>') center center/cover no-repeat;">
            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
            <div class="header-text" style="position: relative; z-index: 2; top: 50%; transform: translateY(-50%); text-align: left;">
                <h2><?= $this->ContentBlock->text("slide4-title") ?></h2>
                <p><?= $this->ContentBlock->text("slide4-description") ?></p>
            </div>
        </div>

    </div>
</section>


<section id="about" class="section py-5">
    <div class="container">
        <div class="row align-items-center about-section">
            <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                <img src="<?= $this->Url->image($this->ContentBlock->imagePath("about-image")) ?>"
                     class="img-fluid rounded w-100"
                     alt="About Tania"
                     style="max-height: 100%; object-fit: cover;">
            </div>
            <div class="col-12 col-lg-6">
                <div class="section-heading">
                    <h6 class="text-muted">| About Me</h6>
                    <h2><?= $this->ContentBlock->text("about-title") ?></h2>
                    <div class="text-justify" style="word-break: break-word;">
                        <?= $this->ContentBlock->html("about-description") ?>
                    </div>
                    <ul class="mt-3">
                        <?= $this->ContentBlock->html("about-features") ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


<section id="services" class="py-5 bg-light">
    <div class="container text-center">
        <div class="section-heading mb-5">
            <h6 class="text-uppercase text-danger fw-bold">| Services</h6>
            <h2 class="fw-bold"><?= $this->ContentBlock->text("services-title") ?></h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100 p-4">
                    <div class="icon-circle mx-auto mb-3">
                        <i class="fas fa-language"></i>
                    </div>
                    <h5 class="fw-bold"><?= $this->ContentBlock->text("service1-title") ?></h5>
                    <p class="text-muted small"><?= $this->ContentBlock->text("service1-description") ?></p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100 p-4">
                    <div class="icon-circle mx-auto mb-3">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5 class="fw-bold"><?= $this->ContentBlock->text("service2-title") ?></h5>
                    <p class="text-muted small"><?= $this->ContentBlock->text("service2-description") ?></p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100 p-4">
                    <div class="icon-circle mx-auto mb-3">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h5 class="fw-bold"><?= $this->ContentBlock->text("service3-title") ?></h5>
                    <p class="text-muted small"><?= $this->ContentBlock->text("service3-description") ?></p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100 p-4">
                    <div class="icon-circle mx-auto mb-3">
                        <i class="fas fa-microphone"></i>
                    </div>
                    <h5 class="fw-bold"><?= $this->ContentBlock->text("service4-title") ?></h5>
                    <p class="text-muted small"><?= $this->ContentBlock->text("service4-description") ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="contact-page section" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-heading mb-4">
                    <h6>| Contact Us</h6>
                    <h2><?= $this->ContentBlock->text("contact-title") ?></h2>
                </div>
                <p><?= $this->ContentBlock->text("contact-description") ?></p>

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
                                'label' => 'Full Name <span class="text-danger">*</span>',
                                'escape' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Your Full Name...',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('email', [
                                'label' => 'Email Address <span class="text-danger">*</span>',
                                'escape' => false,
                                'class' => 'form-control',
                                'placeholder' => 'e.g. example@domain.com',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('phone', [
                                'label' => 'Phone Number <span class="text-danger">*</span>',
                                'escape' => false,
                                'class' => 'form-control',
                                'type' => 'tel',
                                'placeholder' => '123-456-7890',
                                'maxlength' => 10,
                                'onkeypress' => 'return (event.charCode >= 48 && event.charCode <= 57)',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, ""); if(this.value.length > 10) this.value = this.value.slice(0,10);'
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('subject', [
                                'label' => 'Subject <span class="text-danger">*</span>',
                                'escape' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Subject...'
                            ]) ?>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <?= $this->Form->control('text', [
                                'label' => 'Message <span class="text-danger">*</span>',
                                'escape' => false,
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



<style>
    .owl-banner .item {
        height: 80vh;
        min-height: 500px;
        position: relative;
        background-size: cover !important;
        background-position: center center !important;
    }

</style>

