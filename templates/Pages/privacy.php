<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-md-5 p-4">
                    <h1 class="display-5 fw-semibold text-center mb-3"><?= $this->ContentBlock->text('title') ?></h1>
                    <p class="text-muted text-center mb-5"><?= $this->ContentBlock->text('last_updated') ?></p>

                    <div class="mb-4">
                        <h4 class="fw-bold">1. <?= $this->ContentBlock->text('introduction_title') ?></h4>
                        <p><?= $this->ContentBlock->text('introduction_content') ?></p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">2. <?= $this->ContentBlock->text('section2_title') ?></h4>
                        <ul class="ps-3">
                            <?php 
                            $section2List = json_decode($this->ContentBlock->text('section2_list'), true);
                            foreach ($section2List as $item): 
                            ?>
                                <li class="mb-2"><?= h($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">3. <?= $this->ContentBlock->text('section3_title') ?></h4>
                        <p><?= $this->ContentBlock->text('section3_content') ?></p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">4. <?= $this->ContentBlock->text('section4_title') ?></h4>
                        <p><?= $this->ContentBlock->text('section4_content') ?></p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">5. <?= $this->ContentBlock->text('section5_title') ?></h4>
                        <p><?= $this->ContentBlock->text('section5_content') ?></p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">6. <?= $this->ContentBlock->text('section6_title') ?></h4>
                        <p><?= $this->ContentBlock->text('section6_content') ?></p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">7. <?= $this->ContentBlock->text('section7_title') ?></h4>
                        <p><?= $this->ContentBlock->text('section7_content') ?></p>
                    </div>

                    <p class="small text-muted mt-5">
                        For privacy-related concerns, email us at <a href="mailto:<?= $this->ContentBlock->text('contact_email') ?>" class="text-primary text-decoration-underline"><?= $this->ContentBlock->text('contact_email') ?></a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
