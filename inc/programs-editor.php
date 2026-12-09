
<?php
/**
 * React Program Editor integration.
 *
 * @package University_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the Program Editor metabox.
 */
function university_register_program_editor_metabox() {

    add_meta_box(
        'university-program-editor-metabox',
        'Program Details',
        'university_render_program_editor',
        'program',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes_program', 'university_register_program_editor_metabox' );

/**
 * Render the React editor mount point.
 *
 * @param WP_Post $post Current post.
 */
function university_render_program_editor( $post ) {

    printf(
        '<div id="university-program-editor" data-post-id="%d">
            <p>Loading Program Editor...</p>
        </div>',
        absint( $post->ID )
    );
}

/**
 * Load React editor assets on Program edit screens.
 *
 * @param string $hook Current admin page hook.
 */
function university_enqueue_program_editor( $hook ) {

    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
        return;
    }

    $screen = get_current_screen();

    if ( ! $screen || 'program' !== $screen->post_type ) {
        return;
    }

    $asset_file = get_template_directory() . '/build/programs-editor.asset.php';

    if ( ! file_exists( $asset_file ) ) {
        return;
    }

    $asset = require $asset_file;

    wp_enqueue_media();

    wp_enqueue_style(
        'university-program-editor',
        get_template_directory_uri() . '/build/programs-editor.css',
        array(),
        $asset['version']
    );

    wp_enqueue_script(
        'university-program-editor',
        get_template_directory_uri() . '/build/programs-editor.js',
        $asset['dependencies'],
        $asset['version'],
        true
    );
}
add_action( 'admin_enqueue_scripts', 'university_enqueue_program_editor' );
