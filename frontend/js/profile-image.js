$(document).on('click', '#profilePicture', function(e) {
    e.preventDefault();

    $.ajax({
        url:   (`/cpanelms/cpanellast/public/student/profile/image/show`),
        type: 'get',
     
        success: function(data) {

            $('#show_profile').html(data);
            // $('#edit-content').empty();
            // $('#edit-content').html(data);
            $('#editModal').modal('show');
        },
    });
});



