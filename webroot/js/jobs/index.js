$(document).ready(function() {
    $('.toggle-edit').on('click', function () {
        const target = $(this).data('target');
        $('#saveQuickEditBtn').removeClass('d-none');
        $('#job' + target).toggleClass('d-none');
        $('#edit' + target + 'Quick').toggleClass('d-none');
    });

    $('#jobDetailsModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const modal = $(this);

        const jobId = button.data('id');
        const title = button.data('title');
        const agency = button.data('agency');
        const agencyId = button.data('agencyid');
        const startTime = button.data('starttime');
        const duration = parseFloat(button.data('duration'));
        const rate = button.data('rate');
        const address = button.data('address');
        const notes = button.data('notes') || 'No notes';
        const type = button.data('type');
        const tpl = modal.find('#exportIcsBtn').data('url-template');
        const token = '<?= h($this->request->getSession()->read("Admin.User.calendar_token")) ?>';
        const estimate = button.data('estimate');

        const startDt = new Date(startTime);
        const endDt   = new Date(startDt.getTime() + duration * 3600 * 1000);
        const filesJson = document.getElementById('job-files-' + jobId)?.textContent;
        const files = filesJson ? JSON.parse(filesJson) : [];

        const $fileList = modal.find('#jobFileList');
        $fileList.empty();

        if (files.length > 0) {
            modal.find('#jobFilesSection').show();
            files.forEach(file => {
                const link = $('<a>')
                    .attr('href', '/uploads/' + file.file_path)
                    .attr('target', '_blank')
                    .text(file.file_name);
                $fileList.append($('<li>').append(link));
            });
        } else {
            modal.find('#jobFilesSection').hide();
        }
        function fmt(d) {
            const z = (n) => String(n).padStart(2,'0');
            return d.getFullYear()
            + z(d.getMonth()+1)
            + z(d.getDate())
            + 'T' + z(d.getHours())
            + z(d.getMinutes())
            + z(d.getSeconds());
        }

        const dates = fmt(startDt) + '/' + fmt(endDt);
        const tpl2  = modal.find('#addGoogleBtn').data('url-template');
        const url  = tpl2
            .replace('__TEXT__',    encodeURIComponent(agency))
            .replace('__DATES__',   encodeURIComponent(dates))
            .replace('__DETAILS__', encodeURIComponent(notes))
            .replace('__LOCATION__', encodeURIComponent(address));

        modal.find('#addGoogleBtn').attr('href', url);

        modal.find('#exportIcsBtn').attr('href', tpl.replace('__ID__', jobId));

        modal.find('#editJobIdQuick').val(jobId);
        modal.find('#jobTitle').text(title);
        modal.find('#editTitleQuick').val(title);

        modal.find('#jobAgency').text(agency);
        modal.find('#editClientQuick').val(agencyId);

        modal.find('#jobType').text(type);
        modal.find('#jobValueDisplay').text('$' + estimate);
        modal.find('#editJobValueQuick').val(estimate);

        modal.find('#jobReference').text(button.data('reference') || '—');
        modal.find('#editReferenceQuick').val(button.data('reference') || '');

        modal.find('#editStartTimeQuick').val(startTime);
        const formatted = new Date(startTime).toLocaleString('en-AU', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
        });
        modal.find('#jobStartTime').text(formatted);

        if (title === 'Translation') {
            modal.find('label[for="editStartTimeQuick"]').text('Deadline');
            modal.find('#jobStartTime').prev('label').text('Deadline');

            modal.find('#jobRate').closest('.mb-4').addClass('d-none');
            modal.find('#jobDuration').closest('.mb-4').addClass('d-none');
            modal.find('#jobValueDisplay').closest('.mb-4').removeClass('d-none');

            $('#editStartTimeQuick').prop('disabled', true);
        } else {
            modal.find('label[for="editStartTimeQuick"]').text('Start Time');
            modal.find('#jobStartTime').prev('label').text('Start Time');

            modal.find('#jobRate').closest('.mb-4').removeClass('d-none');
            modal.find('#jobDuration').closest('.mb-4').removeClass('d-none');
            modal.find('#jobValueDisplay').closest('.mb-4').addClass('d-none');

            $('#editStartTimeQuick').prop('disabled', false);
        }

        const floatDuration = parseFloat(duration);
        const hrs = Math.floor(floatDuration);
        const mins = Math.round((floatDuration - hrs) * 60);
        const durationText = `${hrs} hr${hrs !== 1 ? 's' : ''}` + (mins > 0 ? ` ${mins} minutes` : '');

        modal.find('#jobDuration').text(durationText);
        modal.find('#editDurationHoursQuick').val(hrs);
        modal.find('#editDurationMinutesQuick').val(mins);


        modal.find('#jobRate').text('$' + rate);
        modal.find('#editRateQuick').val(rate);

        modal.find('#jobValueDisplay').text('$'+ estimate);
        modal.find('#editJobValueQuick').val(estimate);

        modal.find('#jobAddress').text(address);
        modal.find('#editLocationQuick').val(address);

        // modal.find('#jobNotes').html(notes ? notes.replace(/(https?:\/\/[^\s]+)/g, '<a href=\"$1\" target=\"_blank\">$1</a>') : 'No notes');
        modal.find('#jobNotes').html(notes);
        modal.find('#editNotesQuick').val(notes);

        $('.editable-input').addClass('d-none');
        $('.editable-view').removeClass('d-none');
        $('#saveQuickEditBtn').addClass('d-none');
    });
    $('#toggleEditBtn').on('click', function () {
        $('.editable-input').toggleClass('d-none');
        $('.form-display').toggleClass('d-none');
        $('#saveQuickEditBtn').toggleClass('d-none');
    });
});
$('#jobDetailsModal').on('hidden.bs.modal', function () {
    const modal = $(this);
    modal.find('.editable-input').addClass('d-none');
    modal.find('.form-display').removeClass('d-none');
    modal.find('#saveQuickEditBtn').addClass('d-none');
    modal.find('input, select, textarea').prop('disabled', false);
});


$(document).ready(function () {
    let currentStep = 1;
    const totalSteps = 3;

    function showStep(step) {
        $('.form-step').addClass('d-none');
        $('#step-' + step).removeClass('d-none');

        $('.step-circle').removeClass('active');
        $('.step-circle').eq(step - 1).addClass('active');

        $('#prevStep').prop('disabled', step === 1);
        $('#nextStep').toggle(step < totalSteps);
        $('#submitJob').toggleClass('d-none', step < totalSteps);
    }
    function validateStep(step) {
        const $stepFields = $('#step-' + step)
            .find(':input[required]')
            .filter(function () {
                return !$(this).prop('disabled') && $(this).is(':visible');
            });
        let isValid = true;

        $stepFields.each(function () {
            const $field = $(this);
            const val = $field.val();

            if (!this.checkValidity() || val === '') {
                $field.addClass('is-invalid');

                $field.off('input change').on('input change', function () {
                    $field.removeClass('is-invalid');
                });

                isValid = false;
            } else {
                $field.removeClass('is-invalid');
                $field.next('.invalid-feedback').remove();
            }
        });

        return isValid;
    }
    function validatePayFieldsInline() {
        const title = $('#job-title').val();
        const rateField = $('#hourlyRate');
        const jobValueField = $('#jobValue');

        const rateVal = rateField.prop('disabled') ? null : parseFloat(rateField.val());
        const jobValueVal = jobValueField.prop('disabled') ? null : parseFloat(jobValueField.val());

        rateField.removeClass('is-invalid').next('.invalid-feedback').remove();
        jobValueField.removeClass('is-invalid').next('.invalid-feedback').remove();

        if (title === 'Translation') {
            if (!jobValueVal || jobValueVal <= 0) {
                jobValueField.addClass('is-invalid');
                jobValueField.after('<div class="invalid-feedback">Job value is required for translation jobs.</div>');
                return false;
            }
            return true;
        }

        if ((!rateVal || rateVal <= 0) && (!jobValueVal || jobValueVal <= 0)) {
            rateField.addClass('is-invalid');
            rateField.after('<div class="invalid-feedback">Enter either Hourly Rate or Job Value.</div>');
            return false;
        }

        return true;
    }



    $(document).on('blur', ':input', function () {
        if (this.checkValidity()) {
            $(this).removeClass('is-invalid');
        }
    });


    $('#nextStep').click(function () {
        if (validateStep(currentStep)) {
            if (currentStep === 2 && !validatePayFieldsInline()) {
                return;
            }
            currentStep++;
            showStep(currentStep);
        }
    });


    $('#prevStep').click(function () {
        currentStep--;
        showStep(currentStep);
    });

    showStep(currentStep);
});

$(function () {
    $('.show-tooltip').tooltip({
        placement: 'top',
        trigger: 'hover'
    });
});


$('#addJobModal').on('shown.bs.modal', function () {
    $('.select2').select2({
        dropdownParent: $('#addJobModal'),
        width: '100%',
        placeholder: 'Select a client',
        allowClear: true,
        theme: 'default'
    });
    // No changes to job type here, as it is removed from the add job modal.
});

$('input[name="type"]').each(function () {
    if ($(this).is(':checked')) {
        $(this).closest('label').addClass('active');
    }
});

$(document).ready(function () {
    function handleJobModeChange() {
        const mode = $('#job-title').val();

        const $hourlyRate = $('#hourlyRate');
        const $jobValue = $('#jobValue');
        const $durationHours = $('#durationHours');
        const $durationMinutes = $('#durationMinutes');
        const $address = $('#location');
        const $addressGroup = $address.closest('.form-group');

        if (mode === 'Translation') {
            $jobValue.prop('disabled', false).prop('required', true);
            $hourlyRate.prop('disabled', true).prop('required', false).val('');
            $durationHours.prop('disabled', true).prop('required', false).val('');
            $durationMinutes.prop('disabled', true).prop('required', false).val('');
            $address.val('Home').prop('required', false);
            $addressGroup.hide();
        } else {
            $jobValue.prop('disabled', true).prop('required', false).val('');
            $hourlyRate.prop('disabled', false).prop('required', true);
            $durationHours.prop('disabled', false).prop('required', true);
            $durationMinutes.prop('disabled', false).prop('required', false); // optional
            $address.val('').prop('required', true);
            $addressGroup.show();
        }
    }
    $('#job-title').on('change', handleJobModeChange);
    handleJobModeChange();


    $('#editTitleQuick').on('change', handleEditJobModeChange);

    $('#jobDetailsModal').on('shown.bs.modal', function () {
        handleEditJobModeChange();
    });
    $('#editTitleQuick').on('change', handleEditJobModeChange);
});

document.addEventListener('DOMContentLoaded', function () {
    const restrictToDecimal = (input) => {
        input.addEventListener('input', function () {
            let val = this.value;
            val = val.replace(/[^0-9.]/g, '');
            const parts = val.split('.');
            if (parts.length > 2) {
                val = parts[0] + '.' + parts.slice(1).join('');
            }
            this.value = val;
        });
    };

    restrictToDecimal(document.getElementById('hourlyRate'));
    restrictToDecimal(document.getElementById('jobValue'));
});
document.addEventListener('DOMContentLoaded', function () {
    const titleField = document.getElementById('job-title');
    const addressField = document.getElementById('location');

    function updateAddressPlaceholder() {
        const mode = titleField.value;
        let placeholder = 'Enter job location';

        if (mode === 'Phone') {
            placeholder = 'Phone Number';
        } else if (mode === 'Video') {
            placeholder = 'Meeting Link';
        } else if (mode === 'Translation') {
            placeholder = 'Home';
        }

        addressField.placeholder = placeholder;
    }

    titleField.addEventListener('change', updateAddressPlaceholder);
    updateAddressPlaceholder(); // initial run
});

$(document).ready(function () {


    function togglePayFields() {
        const rate = parseFloat($('#hourlyRate').val());
        const value = parseFloat($('#jobValue').val());

        if (rate > 0) {
            $('#jobValue').prop('disabled', true).val('');
        } else {
            $('#jobValue').prop('disabled', false);
        }

        if (value > 0) {
            $('#hourlyRate').prop('disabled', true).val('');
        } else {
            $('#hourlyRate').prop('disabled', false);
        }
    }

    $('#hourlyRate, #jobValue').on('input', function () {
        togglePayFields();
    });

    togglePayFields();
});



$('#submitJob').on('click', function (e) {
    if (!validatePayFields()) {
        e.preventDefault();
    }
});

$(document).ready(function () {
    function handleJobModeChange() {
        const mode = $('#job-title').val();

        const $hourlyRate = $('#hourlyRate');
        const $jobValue = $('#jobValue');
        const $durationHours = $('#durationHours');
        const $durationMinutes = $('#durationMinutes');

        if (mode === 'Translation') {
            $jobValue.prop('disabled', false);
            $hourlyRate.prop('disabled', true).val('');
            $durationHours.prop('disabled', true).val('');
            $durationMinutes.prop('disabled', true).val('');
        } else {
            $hourlyRate.prop('disabled', false);
            $durationHours.prop('disabled', false);
            $durationMinutes.prop('disabled', false);
            $jobValue.prop('disabled', true).val('');
        }
    }

    $('#job-title').on('change', handleJobModeChange);
    handleJobModeChange();
});
