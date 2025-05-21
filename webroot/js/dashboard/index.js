console.log('dashboard/index.js loaded');


if (showTargetPopup) {
    document.addEventListener("DOMContentLoaded", function () {
        $('#monthlyTargetReachedModal').modal('show');
    });
}

if (showDailyTargetPopup) {
    document.addEventListener("DOMContentLoaded", function () {
        $('#dailyTargetReachedModal').modal('show');
    });
}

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
            const estimate = button.data('estimate') || (rate * duration).toFixed(2);
            const type = button.data('type');
            const tpl = modal.find('#exportIcsBtn').data('url-template');
            const token = '<?= h($this->request->getSession()->read("Admin.User.calendar_token")) ?>';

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
            const reference = button.data('reference') || '';
            modal.find('#editReferenceQuick').val(reference);

            modal.find('#jobReference').text(reference);

            // modal.find('#jobNotes').html(notes ? notes.replace(/(https?:\/\/[^\s]+)/g, '<a href=\"$1\" target=\"_blank\">$1</a>') : 'No notes');
            modal.find('#jobNotes').html(notes);
            modal.find('#editNotesQuick').val(notes);

            $('.editable-input').addClass('d-none');
            $('.form-display').removeClass('d-none');
            $('#saveQuickEditBtn').addClass('d-none');
        });
        $('#toggleEditBtn').on('click', function () {
            $('.editable-input').toggleClass('d-none');
            $('.form-display').toggleClass('d-none');
            $('#saveQuickEditBtn').toggleClass('d-none');
        });
    });
    $('#jobDetailsModal').on('hidden.bs.modal', function () {
        $('.editable-input').addClass('d-none');
        $('.editable-view').removeClass('d-none');
        $('#saveQuickEditBtn').addClass('d-none');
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


    $(document).ready(function () {
        function handleEditJobModeChange() {
            const mode = $('#editTitleQuick').val();

            // inputs
            const $rateInput    = $('#editRateQuick');
            const $hoursInput   = $('#editDurationHoursQuick');
            const $minsInput    = $('#editDurationMinutesQuick');
            const $valueInput   = $('#editJobValueQuick');

            // display paragraphs
            const $rateDisplay  = $('#jobRate').closest('.col-md-6');
            const $durDisplay   = $('#jobDuration').closest('.col-md-6');
            const $valDisplay   = $('#jobValueDisplay').closest('.col-md-6');

            if (mode === 'Translation') {
            // disable/clear form inputs
            $rateInput.prop('disabled', true).val('');
            $hoursInput.prop('disabled', true).val('');
            $minsInput.prop('disabled', true).val('');
            $valueInput.prop('disabled', false);

            // hide display of rate & duration
            $rateDisplay.hide();
            $durDisplay.hide();
            // show display of estimate
            $valDisplay.show();
            } else {
            // re-enable form inputs
            $rateInput.prop('disabled', false);
            $hoursInput.prop('disabled', false);
            $minsInput.prop('disabled', false);
            $valueInput.prop('disabled', true).val('');

            // show display of rate & duration
            $rateDisplay.show();
            $durDisplay.show();
            // hide display of estimate
            $valDisplay.hide();
            }
        }

        // bind it up
        $('#editTitleQuick').on('change', handleEditJobModeChange);
        $('#jobDetailsModal').on('shown.bs.modal', handleEditJobModeChange);

        // initial call in case the modal is already open
        handleEditJobModeChange();
    });
