
$(function () {
    $('#jobDetailsModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const modal = $(this);
        modal.find('input:not([type="hidden"]), select, textarea').val('');
        modal.find('.form-display').text('');
        modal.find('#jobValueGroup').addClass('d-none');

        const jobId = button.data('id');
        const title = button.data('title');
        const agency = button.data('agency');
        const agencyId = button.data('agencyid');
        const type = button.data('type');
        const startTime = button.data('starttime');
        const duration = parseFloat(button.data('duration')) || 0;
        const rate = button.data('rate');
        const address = button.data('address');
        const notes = button.data('notes') || 'No notes';
        const estimate = button.data('estimate');
        let paymentStatus = button.data('paymentstatus') || 'Billable';

        const isTranslation = title === 'Translation';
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
        if (isTranslation) {
            modal.find('#jobValueGroup').removeClass('d-none');
            modal.find('#jobValueDisplay').text('$' + estimate);
            modal.find('#editJobValueQuick').val(estimate).prop('disabled', false);

            modal.find('#jobRate').closest('.mb-4').addClass('d-none');
            modal.find('#jobDuration').closest('.mb-4').addClass('d-none');

            modal.find('label[for="editStartTimeQuick"]').text('Deadline');
            modal.find('#jobStartTimeLabel').text('Deadline');
            $('#editStartTimeQuick').prop('disabled', true);
            modal.find('#jobStartTime').text(new Date(startTime).toLocaleDateString('en-AU'));

        } else {
            modal.find('#jobValueGroup').addClass('d-none');
            modal.find('#editJobValueQuick').val('').prop('disabled', true);

            modal.find('#jobRate').closest('.mb-4').removeClass('d-none');
            modal.find('#jobDuration').closest('.mb-4').removeClass('d-none');

            modal.find('label[for="editStartTimeQuick"]').text('Start Time');
            modal.find('#jobStartTimeLabel').text('Start Time');
            $('#editStartTimeQuick').prop('disabled', false);


            const hrs = Math.floor(duration);
            const mins = Math.round((duration - hrs) * 60);
            const durationText = `${hrs} hr${hrs !== 1 ? 's' : ''}${mins ? ' ' + mins + ' minutes' : ''}`;
            modal.find('#jobDuration').text(durationText);
            modal.find('#editDurationHoursQuick').val(hrs);
            modal.find('#editDurationMinutesQuick').val(mins);


            modal.find('#jobRate').text('$' + rate);
            modal.find('#editRateQuick').val(rate);

            const formatted = new Date(startTime).toLocaleString('en-AU', {
                day: '2-digit', month: '2-digit', year: 'numeric',
                hour: 'numeric', minute: '2-digit', hour12: true
            });
            modal.find('#jobStartTime').text(formatted);
        }

        modal.find('#editJobIdQuick').val(jobId);
        modal.find('#jobTitle').text(title);
        modal.find('#editTitleQuick').val(title);
        modal.find('#jobAgency').text(agency);
        modal.find('#editClientQuick').val(agencyId);
        modal.find('#jobType').text(type);
        modal.find('#editStartTimeQuick').val(startTime);
        modal.find('#jobAddress').text(address);
        modal.find('#editLocationQuick').val(address);
        modal.find('#jobNotes').html(notes);
        modal.find('#editNotesQuick').val(notes);
        modal.find('#jobPaymentStatus').text(paymentStatus);
        modal.find('#editPaymentStatusQuick').val(paymentStatus);
        const reference = button.data('reference') || '—';
        modal.find('#jobReference').text(reference);
        modal.find('#editReferenceQuick').val(reference);
        modal.find('.editable-input').addClass('d-none');
        modal.find('.form-display').removeClass('d-none');
        modal.find('#saveQuickEditBtn').addClass('d-none');
    });

    $('#toggleEditBtn').on('click', function () {
        $('.editable-input').toggleClass('d-none');
        $('.form-display').toggleClass('d-none');
        $('#saveQuickEditBtn').toggleClass('d-none');
    });

    $('#jobDetailsModal').on('hidden.bs.modal', function () {
        const modal = $(this);
        modal.find('.editable-input').addClass('d-none');
        modal.find('.form-display').removeClass('d-none');
        modal.find('#saveQuickEditBtn').addClass('d-none');
        modal.find('input, select, textarea').prop('disabled', false);
    });

    $('#editTitleQuick').on('change', function () {
        const isTranslation = $(this).val() === 'Translation';

        if (isTranslation) {
            $('#jobValueGroup').removeClass('d-none');
            $('#editJobValueQuick').prop('disabled', false);

            $('#editRateQuick, #editDurationHoursQuick, #editDurationMinutesQuick').prop('disabled', true);
        } else {
            $('#jobValueGroup').addClass('d-none');
            $('#editJobValueQuick').val('').prop('disabled', true);

            $('#editRateQuick, #editDurationHoursQuick, #editDurationMinutesQuick').prop('disabled', false);
        }
    });

    $('#jobDetailsModal').on('shown.bs.modal', function () {
        $('#editTitleQuick').trigger('change');
    });
});

$('#revertConfirmModal').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    const jobId = button.data('id');
    const client = button.data('client');

    const modal = $(this);
    modal.find('#revertJobId').val(jobId);
    modal.find('#revertModalText').text(`Are you sure you want to revert the job for ${client}?`);
});