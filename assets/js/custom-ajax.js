jQuery(document).ready(function ($) {

    $('#customAjaxForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: ajax_object.ajax_url,
            data: {
                action: 'submit_custom_form',
                name: $('input[name="name"]').val(),
                email: $('input[name="email"]').val(),
                message: $('textarea[name="message"]').val(),
            },
            success: function (response) {
                if (response.success) {
                    $('#form-message').html(response.data);
                    $('#customAjaxForm')[0].reset();
                } else {
                    $('#form-message').html(response.data);
                }
            },
            error: function (xhr) {
                $('#form-message').html("Something went wrong!");
                console.log(xhr.responseText);
            }
        });
    });
});