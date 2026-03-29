$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        const data = {
            username: $('#username').val(),
            password: $('#password').val()
        };
        $.ajax({
            url: 'assets/php/login.php',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    localStorage.setItem('session_token', response.token);
                    window.location.href = 'profile.html';
                } else {
                    $('#loginMsg').html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function() {
                $('#loginMsg').html('<div class="alert alert-danger">Server error. Please try again.</div>');
            }
        });
    });
});
