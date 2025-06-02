<?php
/**
 * @var \App\View\AppView $this
 */
?>
<?= $this->Html->css('pages/privacy') ?>
<?= $this->Html->script('pages/privacy') ?>
<div class="privacy-page py-5">
    <div class="container">
        <!-- 页面头部 -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3"><?= $this->ContentBlock->text('title') ?></h1>
                <p class="text-muted mb-4"><?= $this->ContentBlock->text('last_updated') ?></p>
                <div class="decorative-line mx-auto" style="width: 80px; height: 4px; background: linear-gradient(90deg, #4A6FFF, #B966E7); margin-bottom: 3rem; border-radius: 2px;"></div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- 内容容器 -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-lg-5 p-4">
                        <!-- 内容区 -->
                        <div class="privacy-content">
                            <!-- 第一部分：介绍 -->
                            <div id="section1" class="privacy-section mb-5">
                                <h3 class="fw-bold mb-4">1. <?= $this->ContentBlock->text('introduction_title') ?></h3>
                                <div class="content-block bg-light p-4 rounded-3 border-start border-primary border-4">
                                    <p class="mb-0"><?= $this->ContentBlock->text('introduction_content') ?></p>
                                </div>
                            </div>
                            
                            <!-- 第二部分 -->
                            <div id="section2" class="privacy-section mb-5">
                                <h3 class="fw-bold mb-4">2. <?= $this->ContentBlock->text('section2_title') ?></h3>
                                <div class="content-block">
                                    <ul class="list-group list-group-flush bg-light rounded-3">
                                        <?php 
                                        $section2List = json_decode($this->ContentBlock->text('section2_list'), true);
                                        foreach ($section2List as $item): 
                                        ?>
                                        <li class="list-group-item bg-light px-4 d-flex align-items-center border-bottom py-3">
                                            <span class="me-3 rounded-circle bg-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px;">
                                                <i class="bi bi-check2 text-white small"></i>
                                            </span>
                                            <?= h($item) ?>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- 第三部分至第七部分 -->
                            <?php 
                            $icons = [
                                'clipboard-data',  // 3. Why We Collect Your Information
                                'shield-lock',     // 4. How We Store and Protect Your Information
                                'share',           // 5. Disclosure of Personal Information
                                'clock-history',   // 6. Data Retention and Your Rights
                                'pencil-square'    // 7. Updates to This Policy
                            ];
                            
                            for ($i = 3; $i <= 7; $i++): 
                                $iconIndex = $i - 3;
                            ?>
                            <div id="section<?= $i ?>" class="privacy-section mb-5">
                                <h3 class="fw-bold mb-4"><?= $i ?>. <?= $this->ContentBlock->text('section' . $i . '_title') ?></h3>
                                <div class="content-block d-flex">
                                    <div class="section-icon d-none d-md-inline-flex align-items-center justify-content-center rounded-circle me-4 flex-shrink-0" style="width: 50px; height: 50px; background: rgba(74, 111, 255, 0.1);">
                                        <i class="bi bi-<?= $icons[$iconIndex] ?> text-primary fs-4"></i>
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
                                        <h6 class="fw-bold mb-1">Have privacy concerns? Contact us</h6>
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
