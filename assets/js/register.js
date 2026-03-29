$(document).ready(function() {
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        const data = {
            username: $('#username').val(),
            password: $('#password').val(),
            age: $('#age').val(),
            dob: $('#dob').val(),
            contact: $('#contact').val()
        };
        $.ajax({
            url: 'assets/php/register.php',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('#registerMsg').html('<div class="alert alert-success">' + response.message + '</div>');
                    $('#registerForm')[0].reset();
                } else {
                    $('#registerMsg').html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function() {
                $('#registerMsg').html('<div class="alert alert-danger">Server error. Please try again.</div>');
            }
        });
    });
});
