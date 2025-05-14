<div class="booking-choice section py-5 bg-light" style="min-height: 100vh;">
<div class="container text-center">
        <h2 class="mb-3 display-5 fw-semibold">What Service Do You Need?</h2>
        <p class="lead mb-5 text-muted">Choose a service to begin your request.</p>

        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                    <div class="card-body py-5">
                        <div class="mb-4">
                            <i class="fas fa-headset fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title mb-3">Interpretation Service</h4>
                        <p class="card-text text-muted mb-4">
                            Real-time verbal communication in person or remotely. Ideal for appointments, meetings, and live events.
                        </p>
                        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-outline-primary px-4">Book Interpretation</a>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                    <div class="card-body py-5">
                        <div class="mb-4">
                            <i class="fas fa-file-alt fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title mb-3">Translation Service</h4>
                        <p class="card-text text-muted mb-4">
                            Written document translation for legal, professional, or personal use — accurate and timely.
                        </p>
                        <a href="<?= $this->Url->build(['action' => 'translation']) ?>" class="btn btn-outline-primary px-4">Request Translation</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
