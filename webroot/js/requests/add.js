document.addEventListener('DOMContentLoaded', function() {
    // Get form elements
    const form = document.getElementById('request-form');
    const dateInput = document.getElementById('appointment-date');
    const durationInput = document.getElementById('appointment-duration');
    const dateError = document.getElementById('date-error');

    // Get blocked time slots
    const blockedTimes = blockedTimesArray || [];
    const blockedDates     = window.blockedDates || [];

    // Set current date and two weeks later
    const now = new Date();
    const twoWeeksLater = new Date();
    twoWeeksLater.setDate(now.getDate() + 14);

    flatpickr(dateInput, {
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        minDate: now,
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
        // Get selected date time and duration
        const selectedDateTime = new Date(dateInput.value);
        const durationHours = parseFloat(durationInput.value) || 0;

        if (!dateInput.value) {
            dateError.textContent = 'Please select a date and time';
            dateError.style.display = 'block';
            return false;
        }

        if (isNaN(selectedDateTime.getTime())) {
            dateError.textContent = 'Please select a valid date and time';
            dateError.style.display = 'block';
            return false;
        }

        if (selectedDateTime < now) {
            dateError.textContent = 'Cannot select a time before current time';
            dateError.style.display = 'block';
            return false;
        }


        if (durationHours <= 0) {
            dateError.textContent = 'Please enter a valid duration';
            dateError.style.display = 'block';
            return false;
        }

        // Calculate end time
        const endDateTime = new Date(selectedDateTime);
        endDateTime.setTime(endDateTime.getTime() + (durationHours * 60 * 60 * 1000));

        // Check if time slot overlaps
        if (isTimeOverlapping(selectedDateTime, endDateTime)) {
            dateError.textContent = 'This time slot overlaps with existing appointments. Please select another time';
            dateError.style.display = 'block';
            return false;
        }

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
            if (!validateDateTime()) {
                e.preventDefault();
            }
        });
    }
}); 