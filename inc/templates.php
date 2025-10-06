<?php
/**
 * Theme Templates Settings
 * 
 * @package Delivery
 * @since 1.0.0
 */

/**
 * Enqueues styles specifically for 404 error page
 * 
 * Loads custom CSS file only when viewing 404 page
 * to optimize performance and reduce unnecessary loading
 *
 * @since 1.0.0
 * @return void
 */
function page404_styles() {
    if ( is_404() ) {
        wp_enqueue_style( 'error404-styles', get_template_directory_uri() . '/assets/css/error404.css', array(), get_asset_version('/assets/css/error404.css'), 'all' );
    }
}
add_action( 'wp_enqueue_scripts', 'page404_styles' );

/**
 * Enqueues styles specifically for Page or Single page
 * 
 * Loads custom CSS file only when viewing single page
 * to optimize performance and reduce unnecessary loading
 *
 * @since 1.0.0
 * @return void
 */
function post_templates() {

    if ( is_single() ) {
        wp_enqueue_style( 'single-post', get_template_directory_uri() . '/assets/css/single.css', [], get_asset_version('/assets/css/single.css') );
        wp_enqueue_script( 'blur-typing', get_template_directory_uri() . '/assets/js/blur-typing.js', [], get_asset_version('/assets/js/blur-typing.js'), true );
        wp_enqueue_style( 'posts', get_template_directory_uri() . '/assets/css/posts.css', array(), get_asset_version('/assets/css/posts.css'), 'all' );

        if ( has_post_thumbnail() == true ) {
            wp_enqueue_style( 'post-thumbnail', get_template_directory_uri() . '/assets/css/page-thumbnail.css', [], get_asset_version('/assets/css/page-thumbnail.css') );
            wp_enqueue_script( 'parallax-background', get_template_directory_uri() . '/assets/js/parallax-hero.js', [], get_asset_version('/assets/js/parallax-hero.js'), true );
        }

        if ( comments_open() ) {
            wp_enqueue_style( 'custom-comments', get_template_directory_uri() . '/assets/css/comments.css', array(), get_asset_version('/assets/css/comments.css'), 'all' );
        }
    }

    if ( is_page() ) {
        wp_enqueue_style( 'page', get_template_directory_uri() . '/assets/css/page.css', [], get_asset_version('/assets/css/page.css') );
        wp_enqueue_script( 'blur-typing', get_template_directory_uri() . '/assets/js/blur-typing.js', [], get_asset_version('/assets/js/blur-typing.js'), true );
        wp_enqueue_style( 'breadcrumbs', get_template_directory_uri() . '/assets/css/breadcrumbs.css', [], get_asset_version('/assets/css/breadcrumbs.css') );
        if ( has_post_thumbnail() == true ) {
            wp_enqueue_style( 'page-thumbnail', get_template_directory_uri() . '/assets/css/page-thumbnail.css', [], get_asset_version('/assets/css/page-thumbnail.css') );
            wp_enqueue_script( 'parallax-background', get_template_directory_uri() . '/assets/js/parallax-hero.js', [], get_asset_version('/assets/js/parallax-hero.js'), true );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'post_templates' );

/**
 * Enqueues styles specifically for custom templates
 * 
 * Loads custom CSS file only when viewing custom templates
 * to optimize performance and reduce unnecessary loading
 *
 * @since 1.0.0
 * @return void
 */
function templates_styles() {
    $uri = get_template_directory_uri();
        $assets_path = '/assets';

    $enqueue_style = function ( $handle, $path, $media = 'all' ) use ( $uri ) {
        wp_enqueue_style($handle, $uri . $path, [], get_asset_version( $path ), $media);
    };
    $enqueue_script = function ( $handle, $path ) use ( $uri ) {
        wp_enqueue_script($handle, $uri . $path, [], get_asset_version( $path ), true);
    };

    if ( is_page_template( 'templates/contact.php' ) ) {
        $enqueue_style( 'contact', "$assets_path/css/templates/contact.css" );
    }

    if ( is_page_template( 'templates/branches.php' ) ) {
        $enqueue_style( 'branches', "$assets_path/css/templates/branches.css" );
    }

    if ( is_page_template( 'templates/services.php' ) ) {
        $enqueue_style( 'services', "$assets_path/css/templates/services.css" );
        
        if ( have_rows( 'cards_services_repeater' ) ) {
            $enqueue_script( 'slideshow', "$assets_path/js/slideshow.js" );
            $enqueue_style( 'special-services', "$assets_path/css/templates/frontpage/special-services.css" );
        }
        if ( have_rows( 'testimonials_repeater' ) ) {
            $enqueue_script( 'parallax-background-scroll', "$assets_path/js/parallax.js" );
            $enqueue_style( 'testimonials', "$assets_path/css/templates/frontpage/testimonials.css" );
        }
        if ( have_rows( 'help_repeater' ) ) {
            $enqueue_style( 'help', "$assets_path/css/help.css" );
        }
    }

    if ( is_page_template( 'templates/warranty.php' ) ) {
        $enqueue_style( 'warranty', "$assets_path/css/templates/warranty.css" );
        $enqueue_script( 'slideshow', "$assets_path/js/slideshow.js" );
        if ( have_rows( 'testimonials_repeater' ) ) {
            $enqueue_script( 'parallax-background-scroll', "$assets_path/js/parallax.js" );
            $enqueue_style( 'testimonials', "$assets_path/css/templates/frontpage/testimonials.css" );
        }
    }

    if ( is_page_template( 'templates/exports.php' ) ) {
        $enqueue_style( 'exports', "$assets_path/css/templates/exports.css" );
        $enqueue_style( 'posts', "$assets_path/css/posts.css" );
    }

    if ( is_page_template( 'templates/tracking.php' ) ) {
        $enqueue_style( 'traking', "$assets_path/css/templates/tracking.css" );
    }
}
add_action( 'wp_enqueue_scripts', 'templates_styles' );

function posts_styles() {
    if ( is_home() or is_archive() or is_search() ) {

        function unload_parts_header() {
            wp_dequeue_style( 'wp-block-library' );
        }
        add_action( 'wp_enqueue_scripts', 'unload_parts_header', 100 );

        wp_enqueue_style( 'posts', get_template_directory_uri() . '/assets/css/posts.css', array(), get_asset_version('/assets/css/posts.css'), 'all' );
        
        if ( paginate_links() ) {
            wp_enqueue_style( 'pagination', get_template_directory_uri() . '/assets/css/pagination.css', array(), get_asset_version('/assets/css/pagination.css'), 'all' );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'posts_styles' );

/**
 * Frontpage template styles
 * 
 * Loads custom CSS file only when viewing the front page
 * to optimize performance and reduce unnecessary loading
 *
 * @since 1.0.0
 * @return void
 */
function frontpage_template() {
    if ( ! is_front_page() ) return;

    $uri = get_template_directory_uri();
        $assets_path = '/assets';

    $enqueue_style = function ( $handle, $path, $media = 'all' ) use ( $uri ) {
        wp_enqueue_style($handle, $uri . $path, [], get_asset_version( $path ), $media);
    };
    $enqueue_script = function ( $handle, $path ) use ( $uri ) {
        wp_enqueue_script($handle, $uri . $path, [], get_asset_version( $path ), true);
    };

    // Estilos y scripts fijos
    $enqueue_style( 'quote-generator', "$assets_path/css/templates/frontpage/quote-generator.css" );
    $enqueue_script( 'quote-generator-script', "$assets_path/js/quote-generator-script.js" );
    $enqueue_style( 'tracking', "$assets_path/css/templates/tracking.css" );
    $enqueue_script( 'parallax-background', "$assets_path/js/parallax-hero.js" );

    // Obtener número desde el personalizador
    $cotizaciones = get_theme_mod('phone_cotizaciones', '2294155160');

    // Pasarlo a JS
    wp_localize_script( 'quote-generator-script', 'cotizadorData', [ 'whatsapp' => '521' . $cotizaciones,]);

    // Secciones condicionales
    $sections = [
        'hero'             => [ 'condition' => have_rows( 'hero_repeater' ), 'css'           => true, 'js'  => [ 'handle' => 'hero-slideshow', 'src'       => '/assets/js/frontpage/hero-slideshow.js' ] ],
        'posts'            => [ 'condition' => ! empty( get_posts() ), 'css'                 => true, 'js'  => [ 'handle' => 'posts-slideshow',  'src'     => '/assets/js/slideshow.js' ] ], 
        'gallery'          => [ 'condition' => have_rows( 'gallery_repeater' ), 'css'        => true, 'js'  => [ 'handle' => 'gallery-slideshow', 'src'    => '/assets/js/gallery.js' ] ],
        'special-services' => [ 'condition' => have_rows( 'cards_services_repeater' ), 'css' => true ],
        'supply-chain'     => [ 'condition' => have_rows( 'supply_chain_repeater' ), 'css'   => true, 'js'  => [ 'handle' => 'numbers-supply-chain', 'src' => '/assets/js/supply-chain-numbers.js' ] ],
        'about-us'         => [ 'condition' => have_rows( 'about_us_repeater' ), 'css'       => true ],
        'testimonials'     => [ 'condition' => have_rows( 'testimonials_repeater' ), 'css' => true ],
    ];

    foreach ( $sections as $handle => $data ) {
        if ( $data['condition'] ) {
            if ( ! empty( $data['css'] ) ) {
                wp_enqueue_style( $handle, get_template_directory_uri() . "/assets/css/templates/frontpage/{$handle}.css", [], get_asset_version("/assets/css/templates/frontpage/{$handle}.css") );
            }
            if ( ! empty( $data['js'] ) ) {
                $js = $data['js'];
                wp_enqueue_script( $js['handle'], get_template_directory_uri() . $js['src'], [], get_asset_version($js['src']), true );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'frontpage_template' );