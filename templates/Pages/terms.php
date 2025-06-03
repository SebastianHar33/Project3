<?php
/**
 * @var \App\View\AppView $this
 */
?>
<?= $this->Html->css('pages/terms') ?>

<div class="terms-page py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold"><?= $this->ContentBlock->text('title') ?></h1>
            <p class="text-muted small"><?= $this->ContentBlock->text('last_updated') ?></p>
            <div class="mx-auto my-3" style="width: 60px; height: 3px; background: #4A6FFF; border-radius: 2px;"></div>
            <p class="lead max-width-800 mx-auto"><?= $this->ContentBlock->text('introduction_content') ?></p>
            <div class="mt-4">
                <div class="card border-0 shadow-sm d-inline-block bg-light">
                    <div class="card-body py-2 px-3 small text-muted">
                        <?= $this->ContentBlock->text('business_info') ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <section id="section<?= $i ?>" class="mb-5">
                                <h4 class="fw-semibold mb-3"><?= $i ?>. <?= $this->ContentBlock->text("section{$i}_title") ?></h4>
                                <p class="text-muted"><?= $this->ContentBlock->text("section{$i}_content") ?></p>
                            </section>
                        <?php endfor; ?>
                        <section class="mt-5 pt-4 border-top">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light shadow-sm" style="width: 48px; height: 48px;">
                                        <i class="fa-regular fa-envelope fs-5"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Have privacy concerns?</h6>
                                    <p class="mb-0 small">
                                        Email us at
                                        <a href="mailto:<?= $this->ContentBlock->text('contact_email') ?>" class="text-decoration-none text-primary fw-medium">
                                            <?= $this->ContentBlock->text('contact_email') ?>
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <a href="#" class="btn btn-sm btn-dark rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa-solid fa-arrow-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
