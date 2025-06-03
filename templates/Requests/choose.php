<div class="booking-choice section py-5 bg-light" style="min-height: 100vh;">
    <div class="container text-center">
        <h6 class="text-uppercase text-danger fw-bold mb-2">| Booking</h6>
        <h2 class="display-5 fw-bold mb-3">What Service Do You Need?</h2>
        <p class="lead text-muted mb-5">Choose a service to begin your request.</p>

        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="card service-card border-0 shadow-sm h-100">
                    <div class="card-body py-5 px-4 d-flex flex-column align-items-center">
                        <div class="icon-circle mb-4">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Interpreting Service</h4>
                        <p class="text-muted mb-4">
                            Real-time verbal communication in person or remotely. Ideal for appointments, meetings, and live events.
                        </p>
                        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary px-4">
                            Book Interpreting Service
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card service-card border-0 shadow-sm h-100">
                    <div class="card-body py-5 px-4 d-flex flex-column align-items-center">
                        <div class="icon-circle mb-4">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Translating Service</h4>
                        <p class="text-muted mb-4">
                            Written document translation for legal, professional, or personal use — accurate and timely.
                        </p>
                        <a href="<?= $this->Url->build(['action' => 'translation']) ?>" class="btn btn-primary px-4">
                            Book Translating Service
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
