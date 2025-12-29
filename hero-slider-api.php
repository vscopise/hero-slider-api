<?php
/**
 * Plugin Name: Hero Slider API
 * Description: Hero slider configurable desde Media Library y expuesto vía REST API.
 * Version: 1.1
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Registrar opción
 */
add_action( 'admin_init', function () {
    register_setting(
        'hero_slider_group',
        'hero_slider_items',
        [
            'type' => 'array',
            'sanitize_callback' => 'hero_slider_sanitize'
        ]
    );
});

/**
 * Sanitización
 */
function hero_slider_sanitize( $items ) {
    $clean = [];

    if ( is_array( $items ) ) {
        foreach ( $items as $item ) {
            if ( isset( $item['image_id'], $item['url'] ) ) {
                $clean[] = [
                    'image_id' => absint( $item['image_id'] ),
                    'url'      => esc_url_raw( $item['url'] ),
                ];
            }
        }
    }

    return $clean;
}

/**
 * Menú (Admin + Editor)
 */
add_action( 'admin_menu', function () {
    add_options_page(
        'Hero Slider',
        'Hero Slider',
        'edit_pages',
        'hero-slider',
        'hero_slider_admin_page'
    );
});

/**
 * Admin UI
 */
function hero_slider_admin_page() {
    $items = get_option( 'hero_slider_items', [] );
    ?>
    <div class="wrap">
        <h1>Hero Slider</h1>

        <form method="post" action="options.php">
            <?php settings_fields( 'hero_slider_group' ); ?>

            <table class="widefat" id="hero-slider-table">
                <thead>
                <tr>
                    <th>Imagen</th>
                    <th>URL</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ( $items as $index => $item ) :
                    $image_url = wp_get_attachment_image_url( $item['image_id'], 'medium' );
                    ?>
                    <tr>
                        <td>
                            <img src="<?php echo esc_url( $image_url ); ?>" style="max-width:150px;display:block;margin-bottom:8px;">
                            <input type="hidden" name="hero_slider_items[<?php echo $index; ?>][image_id]" value="<?php echo esc_attr( $item['image_id'] ); ?>">
                            <button class="button select-image">Seleccionar imagen</button>
                        </td>
                        <td>
                            <input type="text"
                                   name="hero_slider_items[<?php echo $index; ?>][url]"
                                   value="<?php echo esc_attr( $item['url'] ); ?>"
                                   style="width:100%">
                        </td>
                        <td>
                            <button class="button remove-row">✕</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <p>
                <button class="button" id="add-slide">+ Agregar slide</button>
            </p>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Scripts Media Library
 */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( $hook !== 'settings_page_hero-slider' ) return;

    wp_enqueue_media();
    wp_enqueue_script(
        'hero-slider-admin',
        plugin_dir_url( __FILE__ ) . 'hero-slider.js',
        [ 'jquery' ],
        null,
        true
    );
});

/**
 * Registrar endpoint REST
 */
function hero_slider_register_rest_endpoint() {
    register_rest_route(
        'hero-slider/v1',
        '/slides',
        [
            'methods'  => 'GET',
            'callback' => 'hero_slider_rest_callback',
            'permission_callback' => '__return_true'
        ]
    );
}
add_action( 'rest_api_init', 'hero_slider_register_rest_endpoint' );

/**
 * Callback del endpoint
 */
function hero_slider_rest_callback() {
    $items = get_option( 'hero_slider_items', [] );

    return rest_ensure_response( $items );
}