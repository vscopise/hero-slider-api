jQuery(function ($) {

    let frame;

    $('#hero-slider-table').on('click', '.select-image', function (e) {
        e.preventDefault();

        const button = $(this);
        const row = button.closest('tr');

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Seleccionar imagen',
            button: { text: 'Usar imagen' },
            multiple: false
        });

        frame.on('select', function () {
            const attachment = frame.state().get('selection').first().toJSON();

            row.find('img').remove();
            row.find('input[type="hidden"]').val(attachment.id);

            $('<img>', {
                src: attachment.sizes.medium.url,
                style: 'max-width:150px;display:block;margin-bottom:8px;'
            }).prependTo(row.find('td').first());
        });

        frame.open();
    });

    $('#add-slide').on('click', function (e) {
        e.preventDefault();

        const index = $('#hero-slider-table tbody tr').length;

        $('#hero-slider-table tbody').append(`
            <tr>
                <td>
                    <input type="hidden" name="hero_slider_items[${index}][image_id]" value="">
                    <button class="button select-image">Seleccionar imagen</button>
                </td>
                <td>
                    <input type="text" name="hero_slider_items[${index}][url]" style="width:100%">
                </td>
                <td>
                    <button class="button remove-row">✕</button>
                </td>
            </tr>
        `);
    });

    $('#hero-slider-table').on('click', '.remove-row', function (e) {
        e.preventDefault();
        $(this).closest('tr').remove();
    });

});
