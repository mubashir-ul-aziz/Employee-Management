jQuery(document).ready(function ($) {
    $('#upload_image').on('click', function (e) {
        e.preventDefault();

        const frame = wp.media({
            title: 'Select Image',
            button: { text: 'Use this image' },
            multiple: false
        });

        frame.on('select', function () {
            const image = frame.state().get('selection').first().toJSON();
            $('#employee_image').val(image.url);
        });

        frame.open();
    });
});

