    // For Client Quick Edit Modal
    $(document).ready(function () {
        var  ROWTYPE = 'Agency'
         $('#clientDetailsModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const modal = $(this);
        // Retrieve client data from button data attributes
        const id = button.data('id');
        const name = button.data('name');
        const email = button.data('email');
        const phone = button.data('phone');
        const type = button.data('type');
        ROWTYPE = type
        const relatedJobsHTML = button.data('related-jobs');
        // Set data in modal view fields
        modal.find('#editClientIdQuick').val(id);
        modal.find('#clientNameDisplay').text(name);
        modal.find('#editClientNameQuick').val(name);
        modal.find('#clientEmailDisplay').text(email);
        modal.find('#editClientEmailQuick').val(email);
        modal.find('#clientPhoneDisplay').text(phone);
        modal.find('#editClientPhoneQuick').val(phone);
        modal.find('#clientTypeDisplay').text(type);
        // Set radio group value for editing type
        modal.find('input[name="type"]').each(function(){
            console.log($(this).val());
            if ($(this).val() === type) {
                $(this).prop('checked', true);
            } else {
                $(this).prop('checked', false);
            }
        });
        // Hide edit inputs by default within this modal
        modal.find('.editable-input').addClass('d-none');
        modal.find('.form-display').removeClass('d-none');
        $('#saveClientQuickEditBtn').addClass('d-none');

        // Load the related jobs into the container
        if (relatedJobsHTML && relatedJobsHTML.trim() !== '') {
            $('#relatedJobsContainer').html(relatedJobsHTML);
        } else {
            $('#relatedJobsContainer').html('<p class="text-muted">No related jobs found.</p>');
        }
    });

    $('#toggleClientEditBtn').on('click', function () {
        // Toggle editable inputs and static display within the modal
        $('#clientDetailsModal .editable-input').toggleClass('d-none');
        $('#clientDetailsModal .form-display').toggleClass('d-none');
        $('#saveClientQuickEditBtn').toggleClass('d-none');
        console.log('click edit')
        console.log(ROWTYPE)
        console.log($("#edit_agency"))
        console.log($("#edit_agency_show"))
        if(ROWTYPE.toLowerCase() == "agency") {
            console.log(1)
                $("#edit_agency_show").addClass('active');
                $("#edit_agency").prop('checked', true);
            }
            if(ROWTYPE.toLowerCase()  == "private") {
            console.log(2)
            $("#edit_private_show").addClass('active');

                $("edit_private").prop('checked', true);
            }
    });
});

// For Add Client form, restrict phone input to digits only
document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('addClientForm').querySelector('input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
    }
});

// Custom Delete Confirmation Modal JS
$(document).ready(function() {
    let deleteUrl = '';
    $('.custom-delete').on('click', function(e) {
        e.preventDefault();
        deleteUrl = $(this).data('url');
        const clientName = $(this).data('name');
        $('#deleteConfirmationMessage').text('Are you sure you want to delete ' + clientName + '?');
        $('#deleteConfirmationModal').modal('show');
    });
    $('#confirmDeleteButton').on('click', function() {
        // Create a form and submit it using POST
        const form = $('<form>', {
            'method': 'post',
            'action': deleteUrl
        });

        form.append($('<input>', {
            type: 'hidden',
            name: '_method',
            value: 'DELETE'
        }));

        // Append CSRF token from meta tag if available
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
$(document).ready(function(){
    $('#relatedJobsTable').DataTable({
        "paging": true,
        "ordering": true,
        "info": false,
        "searching": false,
        "lengthChange": false
    });
});
