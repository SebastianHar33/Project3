document.addEventListener('DOMContentLoaded', function () {
    // Get date control
    const dateInput = document.getElementById('date-picker');
    const dateError = document.getElementById('date-error');
    const form = document.getElementById('request-form');

    // Set current date and two weeks later
    const now = new Date();
    now.setHours(0, 0, 0, 0); // Set time to midnight

    const twoWeeksLater = new Date();
    twoWeeksLater.setDate(now.getDate() + 14);
    twoWeeksLater.setHours(0, 0, 0, 0); // Set time to midnight

    flatpickr('#date-picker', {
        enableTime: true,
        time_24hr: true,
        dateFormat: 'Y-m-d H:i',
        minDate: new Date().fp_incr(15),
        minTime: "08:00",
        maxTime: "23:59",
        disable: blockedDatesArray || [],
        onChange: validateDate
    });


    // Format to yyyy-mm-dd format (for date input control)
    function formatDateForInput(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    // Array of blocked dates
    const blockedDates = blockedDatesArray || [];

    // Check if date is in blocked dates list
    function isDateBlocked(date) {
        const formattedDate = formatDateForInput(date);
        return blockedDates.includes(formattedDate);
    }

    // Validate date input
    function validateDate() {
        // Check if date is empty
        if (!dateInput.value) {
            dateError.textContent = 'Please select a date';
            dateError.style.display = 'block';
            dateInput.classList.add('is-invalid');
            return false;
        }

        const selectedDate = new Date(dateInput.value);
        const now = new Date(); // current time for comparison
        const selectedHours = selectedDate.getHours();
        const selectedMinutes = selectedDate.getMinutes();

        // Check if it's a valid date
        if (isNaN(selectedDate.getTime())) {
            dateError.textContent = 'Please select a valid date';
            dateError.style.display = 'block';
            dateInput.classList.add('is-invalid');
            return false;
        }

        // Check if selected date is in the past
        if (selectedDate < now) {
            dateError.textContent = 'Cannot select a date before today';
            dateError.style.display = 'block';
            dateInput.classList.add('is-invalid');
            return false;
        }

        // Check if time is outside allowed range (before 09:00 or after 23:59)
        if (selectedHours < 9 || (selectedHours === 0 && selectedMinutes === 0)) {
            dateError.textContent = 'Time must be between 09:00 and 23:59';
            dateError.style.display = 'block';
            dateInput.classList.add('is-invalid');
            return false;
        }

        // Check if date is blocked
        if (isDateBlocked(selectedDate)) {
            dateError.textContent = 'This date is unavailable, please select another date';
            dateError.style.display = 'block';
            dateInput.classList.add('is-invalid');
            return false;
        }

        // Clear error if valid
        dateError.style.display = 'none';
        dateInput.classList.remove('is-invalid');
        dateInput.classList.add('is-valid');
        return true;
    }


    // Validate generic input fields (name, email, phone)
    function validateField(input) {
        const value = input.value.trim();
        const errorDiv = input.closest('.mb-4')?.querySelector('.invalid-feedback');
        const isRequired = input.dataset.required !== undefined;
        let isValid = true;

        // Validate required inputs
        if (isRequired) {
            if (
                input.tagName === 'SELECT' && value === '' ||
                input.type === 'email' && !/^\S+@\S+\.\S+$/.test(value) ||
                input.type === 'tel' && (!/^\d{8,10}$/.test(value)) ||
                value === ''
            ) {
                isValid = false;
            }
        }

        // Show or hide error message
        if (!isValid) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            if (errorDiv) {
                if (input.name === 'name') {
                    errorDiv.textContent = 'Please enter your full name.';
                } else if (input.type === 'email') {
                    errorDiv.textContent = 'Please enter a valid email address.';
                } else if (input.type === 'tel') {
                    errorDiv.textContent = 'Please enter a valid phone number.';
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

    // Listen for date change events
    if (dateInput) {
        dateInput.addEventListener('change', validateDate);
    }

    // Validate before form submission
    if (form) {
        // Add real-time validation to all required fields
        const requiredFields = form.querySelectorAll('[data-required]');

        requiredFields.forEach(input => {
            input.addEventListener('input', () => validateField(input));
            input.addEventListener('change', () => validateField(input));
        });

        form.addEventListener('submit', function (e) {
            let isValid = true;
            let firstInvalid = null;

            // Validate required fields
            requiredFields.forEach(field => {
                if (!validateField(field)) {
                    if (!firstInvalid) firstInvalid = field;
                    isValid = false;
                }
            });

            // Validate date field
            if (!validateDate()) {
                if (!firstInvalid) firstInvalid = dateInput;
                isValid = false;
            }

            // Prevent submission and scroll to first error
            if (!isValid) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                if (firstInvalid) firstInvalid.focus();
            }
        });
    }
});
