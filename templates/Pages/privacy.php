<?php
/**
 * @var \App\View\AppView $this
 */
?>
<?= $this->Html->css('pages/privacy') ?>
<?= $this->Html->script('pages/privacy') ?>

<div class="privacy-page py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold display-5"><?= $this->ContentBlock->text('title') ?></h1>
            <p class="text-muted small"><?= $this->ContentBlock->text('last_updated') ?></p>
            <div class="mx-auto my-3" style="width: 60px; height: 3px; background: #4A6FFF; border-radius: 2px;"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <section id="section1" class="mb-5">
                            <h4 class="fw-semibold mb-3"><?= $this->ContentBlock->text('introduction_title') ?></h4>
                            <p class="text-muted mb-0"><?= $this->ContentBlock->text('introduction_content') ?></p>
                        </section>
                        <section id="section2" class="mb-5">
                            <h4 class="fw-semibold mb-3"><?= $this->ContentBlock->text('section2_title') ?></h4>
                            <ul class="list-group list-group-flush">
                                <?php
                                $section2List = json_decode($this->ContentBlock->text('section2_list'), true);
                                foreach ($section2List as $item): ?>
                                    <li class="list-group-item px-0 d-flex align-items-start">
                                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                        <span class="text-muted"><?= h($item) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                        <?php
                        for ($i = 3; $i <= 7; $i++): ?>
                            <section id="section<?= $i ?>" class="mb-5">
                                <h4 class="fw-semibold mb-3"><?= $this->ContentBlock->text("section{$i}_title") ?></h4>
                                <p class="text-muted mb-0"><?= $this->ContentBlock->text("section{$i}_content") ?></p>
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
                    <a href="#" class="btn btn-sm btn-primary rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa-solid fa-arrow-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
