$(document).ready(function() {
    let acceptUrl = '';
    $('.custom-accept').on('click', function(e) {
        e.preventDefault();
        acceptUrl = $(this).data('url');
        const requestName = $(this).data('name');
        $('#acceptConfirmationMessage').text('Are you sure you want to accept this request from ' + requestName + '?');
        $('#acceptConfirmationModal').modal('show');
    });

    $('#confirmAcceptButton').on('click', function() {
        const form = $('<form>', {
            'method': 'post',
            'action': acceptUrl
        });
        const csrfToken = $('meta[name="csrfToken"]').attr('content');
        if (csrfToken) {
            form.append($('<input>', {
                'type': 'hidden',
                'name': '_csrfToken',
                'value': csrfToken
            }));
        }
        form.appendTo('body').submit();
    });
});

$(document).ready(function() {
    let rejectUrl = '';
    $('.custom-reject').on('click', function(e) {
        e.preventDefault();
        rejectUrl = $(this).data('url');
        const requestName = $(this).data('name');
        $('#rejectConfirmationMessage').text('Are you sure you want to reject ' + requestName + '?');
        $('#rejectConfirmationModal').modal('show');
    });

    $(document).ready(function () {
        let rejectUrl = '';
        $('.custom-reject').on('click', function (e) {
            e.preventDefault();
            rejectUrl = $(this).data('url');
            const requestName = $(this).data('name');
            $('#rejectReasonInput').val('');
            $('#rejectConfirmationMessage').text('Are you sure you want to reject ' + requestName + '?');
            $('#rejectConfirmationModal').modal('show');
        });

        $('#confirmRejectButton').on('click', function () {
            const reason = $('#rejectReasonInput').val().trim();
            if (!reason) {
                alert('Please enter a reason for rejection.');
                return;
            }

            const form = $('<form>', {
                method: 'post',
                action: rejectUrl
            });

            const csrfToken = $('meta[name="csrfToken"]').attr('content');
            if (csrfToken) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_csrfToken',
                    value: csrfToken
                }));
            }

            form.append($('<input>', {
                type: 'hidden',
                name: 'rejection_reason',
                value: reason
            }));

            form.appendTo('body').submit();
        });
    });
});
