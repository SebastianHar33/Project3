document.addEventListener('DOMContentLoaded', function() {
    // Get date control
    const dateInput = document.getElementById('date-picker');
    const dateError = document.getElementById('date-error');
    const form = document.querySelector('form');

    // Set current date and two weeks later
    const now = new Date();
    now.setHours(0, 0, 0, 0); // Set time to midnight

    const twoWeeksLater = new Date();
    twoWeeksLater.setDate(now.getDate() + 14);
    twoWeeksLater.setHours(0, 0, 0, 0);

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

    // Check if date is valid
    function isDateValid(date) {
        // Reset time part to midnight to compare only date parts
        const selectedDate = new Date(date);
        selectedDate.setHours(0, 0, 0, 0);

        // Check if it's a valid date
        if (isNaN(selectedDate.getTime())) {
            return false;
        }

        // Check if it's within allowed range
        if (selectedDate < now || selectedDate > twoWeeksLater) {
            return false;
        }

        // Check if it's in blocked dates list
        if (isDateBlocked(selectedDate)) {
            return false;
        }

        return true;
    }

    // Date change event
    if (dateInput) {
        dateInput.addEventListener('change', function() {
            validateDate();
        });
    }

    // Validate date
    function validateDate() {
        if (!dateInput.value) {
            dateError.textContent = 'Please select a date';
            dateError.style.display = 'block';
            return false;
        }

        const selectedDate = new Date(dateInput.value);
        selectedDate.setHours(0, 0, 0, 0); // Set time to midnight

        if (isNaN(selectedDate.getTime())) {
            dateError.textContent = 'Please select a valid date';
            dateError.style.display = 'block';
            return false;
        }

        if (selectedDate < now) {
            dateError.textContent = 'Cannot select a date before today';
            dateError.style.display = 'block';
            return false;
        }

        if (isDateBlocked(selectedDate)) {
            dateError.textContent = 'This date is unavailable, please select another date';
            dateError.style.display = 'block';
            return false;
        }

        dateError.style.display = 'none';
        return true;
    }

    // Validate before form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateDate()) {
                e.preventDefault();
            }
        });
    }
}); 