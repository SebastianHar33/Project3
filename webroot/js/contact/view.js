$(document).ready(function() {
    let deleteUrl = '';
    $('.custom-delete').on('click', function(e) {
        e.preventDefault();
        deleteUrl = $(this).data('url');
        const contactName = $(this).data('name');
        $('#deleteConfirmationMessage').text('Are you sure you want to archive ' + contactName + '?');
        $('#deleteConfirmationModal').modal('show');
    });

    $('#confirmDeleteButton').on('click', function() {
        const form = $('<form>', {
            'method': 'post',
            'action': deleteUrl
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