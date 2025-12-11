$(document).ready(function() {
    $('#submit_upload_avatar').on('click', function() {
        $('#form_upload_avatar').ajaxForm({
            url: window.location.origin + '/ajax',
            resetForm: true,
            dataType: 'json',
            success: function(data) {
                $.each(data, function(index, value) {
                    // если есть ошибки, то выводим блок с ошибками, если ошибок нет,
                    // то скраваем блок с ошибками и выводим блок кадрирования
                    if (value.error != null) {
                        $('#block_error_upload').html(value.error);
                    } else {
                        $('#block_error_upload').html('');
                        $('.fade').addClass('hide-element');
                        $('.organizer__avatar').
                            find('img').
                            attr('src', '/images/avatars/middle/' + value.name);
                        $('.user__avatar').
                            find('img').
                            attr('src', '/images/avatars/mini/' + value.name);
                    }
                });
            },
        });
    });
});
(jQuery);