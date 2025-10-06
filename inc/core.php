<?php
/**
 * Core Theme Setup and Asset Loading
 *
 * Handles theme initialization, feature registration, and asset management:
 * - Navigation menus registration
 * - WordPress core features support
 * - Asset loading with cache busting
 * - Widget areas registration
 *
 * Sets up theme defaults and registers support for various WordPress features
 * 
 * @package Delivery
 * @since 1.0.0
 */

function setup_delivery() {

    /**
     * Register menus
     */
    register_nav_menus(
        array(
            'primary'      => __( 'Desktop Header Menu', 'delivery' ),
            'social'       => __( 'Social Menu', 'delivery' ),
            'contact'      => __( 'Contact Footer Menu', 'delivery' ),
            'services'     => __( 'Services Footer Menu', 'delivery' ),
            'subsidiaries' => __( 'Subsidiaries Footer Menu', 'delivery' ),
        )
    );

    /**
     * Add theme support
     */
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'custom-logo',
        array(
            'height'      => 32,
            'width'       => 172,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    add_theme_support( 'html5',
        apply_filters(
            'chanovera_html5_args',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'widgets',
                'style',
                'script',
            )
        )
    );

    add_theme_support( 'post-formats',
        array(
            'aside',
            'image',
            'video',
            'quote',
            'link',
            'gallery',
            'audio',
            'chat',
        )
    );

    add_theme_support( 'customize-selective-refresh-widgets' );

    add_theme_support( 'post-thumbnails', [ 'post', 'page', 'event', 'export' ] );
    set_post_thumbnail_size( 350, 200, true );

    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    
}
add_action( 'after_setup_theme', 'setup_delivery' );

/**
 * Cache booster
 */
function get_asset_version($file_path) {
    $full_path = get_template_directory() . $file_path;
    return file_exists($full_path) ? filemtime($full_path) : time();
}

/**
 * Enqueues header styles with cache busting
 * 
 * Loads global stylesheet and form-specific styles in the header
 * with automatic versioning based on file modification time.
 */
function load_parts_header() {
    
    wp_register_style( 'global', get_template_directory_uri() . '/style.css', array(), get_asset_version('/style.css'), 'all' ); 
    wp_enqueue_style( 'global' );
     
}
add_action( 'wp_enqueue_scripts', 'load_parts_header' );

/**
 * Enqueues footer assets conditionally
 * 
 * Loads:
 * - Admin styles for logged-in users
 * - Root styles for all users
 * - Global JavaScript with deferred loading
 */
function footer_components() {
    wp_enqueue_script('global-js', get_template_directory_uri() . '/assets/js/global.js', array(), get_asset_version('/assets/js/global.js'), true);
    wp_enqueue_script('animate-in', get_template_directory_uri() . '/assets/js/animate-in.js', array(), get_asset_version('/assets/js/animate-in.js'), true);
    wp_enqueue_style( 'custom-forms', get_template_directory_uri() . '/assets/css/forms.css', array(), get_asset_version('/assets/css/forms.css'), 'all' );
    wp_enqueue_style( 'wp-root', get_template_directory_uri() . '/assets/css/wp-root.css', array(), get_asset_version('/assets/css/wp-root.css'), 'all' );
    if ( is_user_logged_in() ) {
        wp_enqueue_style( 'logged-in', get_template_directory_uri() . '/assets/css/logged-in.css', array(), get_asset_version('/assets/css/logged-in.css'), 'all' );
    }
}
add_action( 'wp_footer', 'footer_components' );