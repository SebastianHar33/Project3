<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="success-page section py-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-12 col-md-10 col-lg-8">

                <div class="icon-check mb-4">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745;"></i>
                </div>

                <div class="section-heading mb-4">
                    <h2 class="mb-3 font-weight-bold">Thank You!</h2>
                    <p class="lead text-muted">
                        Your inquiry has been successfully submitted.
                    </p>
                </div>

                <a href="<?= $this->Url->build('/') ?>" class="btn btn-primary btn-lg mt-3 px-4 py-2">
                    Return to Home
                </a>

            </div>
        </div>
    </div>
</div>
