<?php
/**
 * simple_woo functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package simple_woo
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

require 'inc/simple_woo-template-hooks.php';
require 'inc/simple_woo-template-functions.php';

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function simple_woo_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on simple_woo, use a find and replace
		* to change 'simple_woo' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'simple_woo', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'main_menu' => esc_html__( 'Primary', 'simple_woo' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'simple_woo_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'simple_woo_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function simple_woo_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'simple_woo_content_width', 640 );
}
add_action( 'after_setup_theme', 'simple_woo_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function simple_woo_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'simple_woo' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'simple_woo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'simple_woo_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function simple_woo_scripts() {
	wp_enqueue_style( 'simple_woo-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_enqueue_style( 'simple_woo-theme-style', get_template_directory_uri() . '/assets/css/theme-style.css', array(), _S_VERSION );
	wp_enqueue_style( 'simple_woo-theme-wpcf7-style', get_template_directory_uri() . '/assets/css/custom-wpcf7-style.css', array(), _S_VERSION );
	wp_enqueue_style( 'simple_woo-theme-woocommerce-style', get_template_directory_uri() . '/assets/css/woocommerce.css', array(), _S_VERSION );
	wp_enqueue_style( 'simple_woo-swiper-style', get_template_directory_uri() . '/assets/libs/swiper/swiper.min.css', array(), _S_VERSION );
    wp_enqueue_style( 'simple_woo-slider-style', get_template_directory_uri() . '/assets/css/banner.css', array(), _S_VERSION );

    wp_enqueue_script('simple_woo-swiper-script', get_template_directory_uri() . '/assets/libs/swiper/swiper-bundle.min.js', array(), _S_VERSION, true);
    wp_enqueue_script('simple_woo-slider-script', get_template_directory_uri() . '/assets/js/slider.js', array('simple_woo-swiper-script'), _S_VERSION, true);

    wp_enqueue_script('simple_woo-woo-filter-script', get_template_directory_uri() . '/assets/js/woo_filter.js', array(), _S_VERSION, true);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'simple_woo_scripts');

function simple_woo_woocommerce_css() {
    if (!class_exists('WooCommerce')) return;

    wp_enqueue_style(
        'my-theme-woocommerce-custom',
        get_template_directory_uri() . '/assets/css/sf-woo-styles.css',
        array(),
        _S_VERSION
    );
}
add_action('woocommerce_enqueue_styles', 'simple_woo_woocommerce_css');

/**
 * Hide admin bar logo
 */
function simple_woo_hide_admin_bar_wp_logo() {
    echo '<style>
        #wp-admin-bar-wp-logo { display: none !important; }
    </style>';
}
add_action('admin_head', 'simple_woo_hide_admin_bar_wp_logo');

/**
 * Add custom post types to category query
 */
function add_cpt_to_category_query($query) {
    if ($query->is_category() && $query->is_main_query()) {
        $query->set('post_type', ['post', 'news', 'promotion']);
    }
    if ($query->is_tag() && $query->is_main_query() && !is_admin()) {
        $query->set('post_type', ['post', 'news', 'promotion']);
    }
}
add_action('pre_get_posts', 'add_cpt_to_category_query');

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Add custom Gutenberg group
 */
add_filter(
    'block_categories_all',
    function ($categories, $post) {
        $custom_categories = array(
            array(
                'slug' => 'custom4px-theme-blocks',
                'title' => '4px blocks',
                'order' => 0
            ),
        );
        // Объединяем со стандартными
        $all_categories = array_merge($custom_categories, $categories);

        // Сортируем по полю 'order'
        usort($all_categories, function ($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });

        return $all_categories;
    },
    5,
    2
);

/**
 * Add WooCommerce Support
 */
require get_template_directory() . '/inc/woocommerce.php';

/**
 * Add Utils and filters
 */
require get_template_directory() . '/inc/utils.php';

/**
 * Custom post types and taxonomies
 */
require get_template_directory() . '/inc/custom-post-types.php';

/**
 * Add form settings
 */
require get_template_directory() . '/inc/wpcf7.php';

/**
 * Customizer
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Ajax
 */
require get_template_directory() . '/inc/ajax.php';

/**
 * Breadcrumbs
 */
require get_template_directory() . '/inc/breadcrumbs.php';

/**
 * Related posts
 */
require get_template_directory() . '/inc/related-posts.php';
