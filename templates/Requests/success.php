<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="success-page section py-5">
    <div class="container text-center">

        <div class="icon-check mb-4">
            <i class="fas fa-check-circle" style="font-size: 80px; color: #28a745;"></i>
        </div>

        <div class="section-heading mb-4">
            <h2 class="mb-3" style="font-weight: 700;">Thank You!</h2>
            <p class="lead" style="font-size: 20px; color: #555;">
                Your request has been successfully submitted.
            </p>

            <?php if (!empty($reference)): ?>
                <div class="alert alert-success d-inline-block mt-4 px-4 py-3" style="font-size: 18px;">
                    <strong>Booking Reference:</strong> <?= h($reference) ?>
                </div>
            <?php endif; ?>
        </div>
        <a href="<?= $this->Url->build('/') ?>" class="btn btn-primary btn-lg mt-4 px-5 py-3">
            Return to Home
        </a>

    </div>
</div>

