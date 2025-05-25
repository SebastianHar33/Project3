<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="success-page section py-5 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 text-center">

                <div class="icon-check mb-4">
                    <i class="fas fa-check-circle" style="font-size: 80px; color: #28a745;"></i>
                </div>

                <div class="section-heading mb-4">
                    <h2 class="mb-3 font-weight-bold">Thank You!</h2>
                    <p class="lead text-muted">
                        Your request has been successfully submitted.
                    </p>
                    <p class="text-muted">
                        Please wait for the confirmation email that your job has been accepted.
                    </p>

                    <?php if (!empty($reference)): ?>
                        <div class="alert alert-success d-inline-block mt-4 px-4 py-3" style="font-size: 1.1rem;">
                            <strong>Booking Reference:</strong> <?= h($reference) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <a href="<?= $this->Url->build('/') ?>" class="btn btn-primary btn-lg mt-3 px-4 py-2">
                    Return to Home
                </a>

            </div>
        </div>
    </div>
</div>
