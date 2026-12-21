$(function () {
    const $form = $('#registrationForm');
    const $message = $('#formMessage');
    const $button = $('#submitButton');

    $form.on('submit', function (event) {
        event.preventDefault();
        $form.addClass('was-validated');
        $message.addClass('d-none').removeClass('alert-success alert-danger');

        if (!this.checkValidity()) {
            return;
        }

        $button.prop('disabled', true).text('Submitting...');

        $.ajax({
            url: 'register.php',
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json'
        }).done(function (response) {
            $message
                .removeClass('d-none alert-danger')
                .addClass('alert-success')
                .text(response.message);
            $form[0].reset();
            $form.removeClass('was-validated');
        }).fail(function (xhr) {
            const response = xhr.responseJSON;
            const message = response && response.message
                ? response.message
                : 'Could not submit your registration. Please check the database connection and try again.';
            $message
                .removeClass('d-none alert-success')
                .addClass('alert-danger')
                .text(message);
        }).always(function () {
            $button.prop('disabled', false).text('Submit registration');
        });
    });
});
