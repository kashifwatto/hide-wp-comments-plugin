<?php
/*
 * Plugin Name:       Hide WP Comments By Kashif Watto
 * Description:       Completely hides comments from all posts (front-end + admin)
 * Version:           1.1.2
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Kashif Watto
 * Author URI:        https://kashifwatto.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hide-wp-comments-by-kashifwatto
 */

if (!defined('ABSPATH')) exit; // Security

// ===========================================================
// ADMIN SETTINGS PAGE (ONE CHECKBOX)
// ===========================================================
add_action('admin_menu', 'hwc_add_settings_page');
function hwc_add_settings_page() {
    add_options_page(
        'Hide WP Comments',
        'Hide WP Comments',
        'manage_options',
        'hide-wp-comments-settings',
        'hwc_render_settings_page'
    );
}

add_action('admin_init', 'hwc_register_settings');
function hwc_register_settings() {
    register_setting('hwc_settings_group', 'hwc_hide_all_comments', 'intval');

    add_settings_section(
        'hwc_section',
        'Hide Comments Settings',
        null,
        'hide-wp-comments-settings'
    );

    add_settings_field(
        'hwc_hide_all_comments',
        'Hide comments ',
        'hwc_checkbox_field',
        'hide-wp-comments-settings',
        'hwc_section'
    );
}

function hwc_checkbox_field() {
    $checked = checked(1, get_option('hwc_hide_all_comments'), false);
    echo "<input type='checkbox' name='hwc_hide_all_comments' value='1' $checked> Enable";
}

// Render settings page
function hwc_render_settings_page() { ?>
    <div class="wrap">
        <h1>Hide WP Comments</h1>
        <form method="post" action="options.php">
            <?php
                settings_fields('hwc_settings_group');
                do_settings_sections('hide-wp-comments-settings');
                submit_button();
            ?>
        </form>
    </div>
<?php }

// ===========================================================
// APPLY FUNCTIONALITY IF CHECKBOX IS ENABLED
// ===========================================================

if (get_option('hwc_hide_all_comments')) {

    // Disable comments on frontend
    add_filter('comments_open', '__return_false', 20, 2);
    add_filter('pings_open', '__return_false', 20, 2);
    add_filter('comments_array', '__return_empty_array', 20, 2);

    add_filter('comments_template', function() {
        return dirname(__FILE__) . '/empty-comments-template.php';
    });

    // Hide comments menu from admin
    add_action('admin_menu', function() {
        remove_menu_page('edit-comments.php');
    });

    // Hide comments from admin bar
    add_action('wp_before_admin_bar_render', function() {
        global $wp_admin_bar;
        $wp_admin_bar->remove_menu('comments');
    });

    // Disable comment support in all post types
    add_action('admin_init', function() {
        foreach (get_post_types() as $type) {
            if (post_type_supports($type, 'comments')) {
                remove_post_type_support($type, 'comments');
                remove_post_type_support($type, 'trackbacks');
            }
        }
    });
}
