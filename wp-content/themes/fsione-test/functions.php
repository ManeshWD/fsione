<?php
/**
 * Theme bootstrap file.
 * 
 * Loads all core theme functionality.
 * No logic should live directly in this file.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load theme core files
require_once get_template_directory() . '/inc/theme-setup.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/acf.php';
require_once get_template_directory() . '/inc/helpers.php';

// Load Mega Menu Walker
require_once get_template_directory() . '/inc/class-mega-menu-walker.php';

// Allow SVG upload
function enable_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'enable_svg_upload');

// Fix SVG preview in media library
function fix_svg_display() {
    echo '<style>
        .attachment-266x266, .thumbnail img {
            width: 100% !important;
            height: auto !important;
        }
    </style>';
}
add_action('admin_head', 'fix_svg_display');


// Add SVG URL field to menu items
function add_svg_field_to_menu_item($item_id, $item) {
    $svg_url = get_post_meta($item_id, '_menu_item_svg_url', true);
    ?>
    <p class="description description-wide">
        <label for="edit-menu-item-svg-<?php echo $item_id; ?>">
            SVG Icon URL<br>
            <input type="text"
                id="edit-menu-item-svg-<?php echo $item_id; ?>"
                name="menu-item-svg-url[<?php echo $item_id; ?>]"
                value="<?php echo esc_attr($svg_url); ?>"
                style="width:100%;" />
        </label>
    </p>
    <?php
}
add_action('wp_nav_menu_item_custom_fields', 'add_svg_field_to_menu_item', 10, 2);

// Save SVG URL
function save_svg_menu_item($menu_id, $menu_item_db_id) {

    if (isset($_POST['menu-item-svg-url'][$menu_item_db_id])) {

        update_post_meta(
            $menu_item_db_id,
            '_menu_item_svg_url',
            esc_url_raw($_POST['menu-item-svg-url'][$menu_item_db_id])
        );
    }
}
add_action('wp_update_nav_menu_item', 'save_svg_menu_item', 10, 2);



