document.addEventListener('DOMContentLoaded', function() {
    // Get form elements
    const form = document.getElementById('request-form');
    const dateInput = document.getElementById('appointment-date');
    const durationInput = document.getElementById('appointment-duration');
    const dateError = document.getElementById('date-error');

    // Set current date and two weeks later
    const now = new Date();
    const twoWeeksLater = new Date();
    twoWeeksLater.setDate(now.getDate() + 14);


    // Get blocked time slots
    const blockedTimes = blockedTimesArray || [];
    const blockedDates     = window.blockedDates || [];

    flatpickr(dateInput, {
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        minDate: now,
        time_24hr: true,
        minTime: "08:30",
        maxTime: "17:30",
        disable: blockedDates,
        onChange: validateDateTime
    });


    // Format to HTML datetime-local format
    function formatDateForInput(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');

        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    // Check if time slots overlap
    function isTimeOverlapping(startTime, endTime) {
        // Loop through all blocked time slots
        for (const blockedTime of blockedTimes) {
            const blockedStart = new Date(blockedTime.start);
            const blockedEnd = new Date(blockedTime.end);

            // Check for overlap:
            // 1. Start time falls within blocked range
            // 2. End time falls within blocked range
            // 3. Start time is before blocked start and end time is after blocked end (contains blocked range)
            if (
                (startTime >= blockedStart && startTime < blockedEnd) ||
                (endTime > blockedStart && endTime <= blockedEnd) ||
                (startTime <= blockedStart && endTime >= blockedEnd)
            ) {
                return true;
            }
        }

        return false;
    }

    // Validate date and time
    function validateDateTime() {
        const selectedDateTime = new Date(dateInput.value);
        const durationHours = parseFloat(durationInput.value) || 0;

        if (!dateInput.value) {
            dateInput.classList.add('is-invalid');
            dateError.textContent = 'Please select a date and time';
            dateError.style.display = 'block';
            return false;
        }

        if (isNaN(selectedDateTime.getTime())) {
            dateInput.classList.add('is-invalid');
            dateError.textContent = 'Please select a valid date and time';
            dateError.style.display = 'block';
            return false;
        }

        if (selectedDateTime < now) {
            dateInput.classList.add('is-invalid');
            dateError.textContent = 'Cannot select a time before current time';
            dateError.style.display = 'block';
            return false;
        }

        if (durationHours <= 0) {
            dateInput.classList.add('is-invalid');
            dateError.textContent = 'Please enter a valid duration';
            dateError.style.display = 'block';
            return false;
        }

        const endDateTime = new Date(selectedDateTime);
        endDateTime.setTime(endDateTime.getTime() + (durationHours * 60 * 60 * 1000));

        if (isTimeOverlapping(selectedDateTime, endDateTime)) {
            dateInput.classList.add('is-invalid');
            dateError.textContent = 'This time slot overlaps with existing appointments. Please select another time';
            dateError.style.display = 'block';
            return false;
        }

        dateInput.classList.remove('is-invalid');
        dateError.style.display = 'none';
        return true;
    }


    // Listen for date change events
    if (dateInput) {
        dateInput.addEventListener('change', validateDateTime);
    }

    // Listen for duration change events
    if (durationInput) {
        durationInput.addEventListener('change', validateDateTime);
    }

    // Validate before form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            let firstInvalid = null;

            const requiredFields = form.querySelectorAll('[data-required]');

            requiredFields.forEach(field => {
                if (!validateField(field)) {
                    if (!firstInvalid) firstInvalid = field;
                    isValid = false;
                }
            });

            if (!validateDateTime()) {
                if (!firstInvalid) firstInvalid = dateInput;
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                if (firstInvalid) firstInvalid.focus();
            }
        });
        document.querySelectorAll('[data-required]').forEach(input => {
            input.addEventListener('input', () => validateField(input));
            input.addEventListener('change', () => validateField(input));
        });

    }
    function validateField(input) {
        const value = input.value.trim();
        const errorDiv = input.closest('.mb-4')?.querySelector('.invalid-feedback');
        const isRequired = input.dataset.required !== undefined;
        let isValid = true;

        if (isRequired) {
            if (
                input.tagName === 'SELECT' && (value === '' || value === 'Select a mode...') ||
                input.type === 'email' && !/^\S+@\S+\.\S+$/.test(value) ||
                input.type === 'tel' && (!/^\d{8,10}$/.test(value)) ||
                value === ''
            ) {
                isValid = false;
            }
        }

        if (!isValid) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            if (errorDiv) {
                if (input.id === 'name') {
                    errorDiv.textContent = 'Please enter your full name.';
                } else if (input.type === 'email') {
                    errorDiv.textContent = 'Please enter a valid email address.';
                } else if (input.type === 'tel') {
                    errorDiv.textContent = 'Please enter a valid phone number.';
                } else if (input.id === 'appointment-duration') {
                    errorDiv.textContent = 'Please select a duration.';
                } else if (input.tagName === 'SELECT') {
                    errorDiv.textContent = 'Please select a mode.';
                } else {
                    errorDiv.textContent = 'This field is required.';
                }
                errorDiv.style.display = 'block';
            }
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            if (errorDiv) {
                errorDiv.style.display = 'none';
            }
        }

        return isValid;
    }


});
