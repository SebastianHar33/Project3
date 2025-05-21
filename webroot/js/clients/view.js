$('#jobDetailsModal').on('show.bs.modal', function (event) {
    console.log("jobDetailsModal")
    var button = $(event.relatedTarget);
    $('#jobDetailsLabel').text(button.data('title'));
    $('#jobAgency').text(button.data('client'));
    $('#jobDuration').text(button.data('duration'));
    $('#jobStartTime').text(button.data('starttime'));
    $('#jobAddress').text(button.data('address'));
    $('#jobType').text(button.data('type'));

    var notes = button.data('notes');
    var jobNote = $('#jobNotes');
    if (notes) {
        var urlPattern = /(https?:\\/\\/[^\s]+)/g;
        var urlNote = notes.replace(urlPattern, '<a href=\"$1\" target=\"_blank\">$1</a>');
        jobNote.html(urlNote);
    } else {
        jobNote.text('No notes.');
    }
});