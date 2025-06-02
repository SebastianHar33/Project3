<?php
/**
 * @var \App\View\AppView $this
 */
?>
<?= $this->Html->css('pages/terms') ?>
<?= $this->Html->script('pages/terms', ['block' => true]) ?>
<div class="terms-page py-5">
    <div class="container">
        <!-- 页面头部 -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3"><?= $this->ContentBlock->text('title') ?></h1>
                <p class="text-muted mb-4"><?= $this->ContentBlock->text('last_updated') ?></p>
                <div class="decorative-line mx-auto" style="width: 80px; height: 4px; background: linear-gradient(90deg, #4A6FFF, #B966E7); margin-bottom: 3rem; border-radius: 2px;"></div>
                <div class="mb-4">
                    <p class="lead text-center max-width-800 mx-auto"><?= $this->ContentBlock->text('introduction_content') ?></p>
                </div>
                <div class="business-info mb-4 text-center">
                    <div class="card border-0 shadow-sm d-inline-block mx-auto p-3 bg-light">
                        <div class="card-body py-2">
                            <p class="mb-0 small"><?= $this->ContentBlock->text('business_info') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- 内容容器 -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-lg-5 p-4">
                        <!-- 内容区 -->
                        <div class="terms-content">
                            <?php 
                            // 设置图标
                            $icons = [
                                'info-circle',      // 1. Services Provided
                                'journal-check',    // 2. Booking and Service Requests
                                'person-check',     // 3. Client Responsibilities
                                'calendar-check',   // 4. Delivery and Turnaround
                                'pencil-square',    // 5. Revisions and Errors
                                'lock',             // 6. Confidentiality
                                'shield-check',     // 7. Intellectual Property
                                'exclamation-triangle', // 8. Limitation of Liability
                                'globe',            // 9. Website Use
                                'bank',             // 10. Governing Law
                                'pencil',           // 11. Changes to Terms
                                'envelope'          // 12. Contact
                            ];
                            
                            for ($i = 1; $i <= 12; $i++): 
                            ?>
                            <!-- 第<?= $i ?>部分 -->
                            <div id="section<?= $i ?>" class="terms-section mb-5">
                                <h3 class="fw-bold mb-4"><?= $i ?>. <?= $this->ContentBlock->text('section' . $i . '_title') ?></h3>
                                <div class="content-block d-flex">
                                    <div class="section-icon d-none d-md-inline-flex align-items-center justify-content-center rounded-circle me-4 flex-shrink-0" style="width: 50px; height: 50px; background: rgba(74, 111, 255, 0.1);">
                                        <i class="bi bi-<?= $icons[$i-1] ?> text-primary fs-4"></i>
                                    </div>
                                    <div class="bg-light p-4 rounded-3 border-start border-primary border-4 flex-grow-1">
                                        <p class="mb-0"><?= $this->ContentBlock->text('section' . $i . '_content') ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                            
                            <!-- 联系信息 -->
                            <div class="contact-info mt-5 pt-4 border-top">
                                <div class="alert alert-light d-flex align-items-center p-4 rounded-4 border">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: rgba(74, 111, 255, 0.1);">
                                            <i class="bi bi-envelope-open text-primary fs-4"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Have questions? Contact us</h6>
                                        <p class="mb-0">
                                            Send an email to <a href="mailto:<?= $this->ContentBlock->text('contact_email') ?>" class="text-primary fw-medium"><?= $this->ContentBlock->text('contact_email') ?></a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- 返回顶部按钮 -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="#" class="btn btn-sm btn-primary rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-arrow-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>

</style>
