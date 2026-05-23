<?php
/**
 * Plugin Name: Missionary Trips Planner
 * Plugin URI:  https://sacredcanvas.org
 * Description: A mission trip registration system with group functionality, leader dashboards, and payment tracking.
 * Version:     1.1.1
 * Author:      Sacred Canvas
 * Author URI:  https://sacredcanvas.org
 * Text Domain: missionary-trips-planner
 * Domain Path: /languages
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MTP_VERSION', '1.1.1' );
define( 'MTP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MTP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MTP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Include required files.
 */
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-activator.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-deactivator.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-database.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-post-types.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-auth.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-groups.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-dashboard.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-shortcodes.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-admin.php';
require_once MTP_PLUGIN_DIR . 'includes/class-mtp-settings.php';

/**
 * Activation hook.
 */
register_activation_hook( __FILE__, array( 'MTP_Activator', 'activate' ) );

/**
 * Deactivation hook.
 */
register_deactivation_hook( __FILE__, array( 'MTP_Deactivator', 'deactivate' ) );

/**
 * Initialize the plugin.
 */
function mtp_init() {
    MTP_Post_Types::init();
    MTP_Auth::init();
    MTP_Groups::init();
    MTP_Dashboard::init();
    MTP_Shortcodes::init();

    if ( is_admin() ) {
        MTP_Admin::init();
        MTP_Settings::init();
    }

}
add_action( 'init', 'mtp_init', 0 );

/**
 * Flush rewrite rules when plugin version changes.
 * Runs at init priority 99 so custom post types (registered at priority 10) exist first.
 */
function mtp_maybe_flush_rewrites() {
    $stored_version = get_option( 'mtp_plugin_version', '' );
    if ( $stored_version !== MTP_VERSION ) {
        flush_rewrite_rules();
        update_option( 'mtp_plugin_version', MTP_VERSION );
    }
}
add_action( 'init', 'mtp_maybe_flush_rewrites', 99 );

/**
 * Register Elementor widgets and their assets.
 */
function mtp_register_elementor_widget_styles() {
    wp_register_style(
        'mtp-ew-trips',
        MTP_PLUGIN_URL . 'assets/css/mtp-elementor-widget.css',
        array(),
        MTP_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'mtp_register_elementor_widget_styles' );
add_action( 'elementor/editor/before_enqueue_styles', 'mtp_register_elementor_widget_styles' );

function mtp_register_elementor_widgets( $widgets_manager ) {
    require_once MTP_PLUGIN_DIR . 'includes/widgets/class-mtp-elementor-trips-widget.php';
    require_once MTP_PLUGIN_DIR . 'includes/widgets/class-mtp-elementor-auth-widget.php';
    $widgets_manager->register( new MTP_Elementor_Trips_Widget() );
    $widgets_manager->register( new MTP_Elementor_Auth_Widget() );
}
add_action( 'elementor/widgets/register', 'mtp_register_elementor_widgets' );

/**
 * Enqueue frontend assets.
 */
function mtp_enqueue_frontend_assets() {
    wp_enqueue_style(
        'mtp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&family=Inter:wght@400;500;600&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'mtp-material-icons',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'mtp-frontend',
        MTP_PLUGIN_URL . 'assets/css/mtp-frontend.css',
        array(),
        MTP_VERSION
    );
    wp_enqueue_script(
        'mtp-tailwind',
        'https://cdn.tailwindcss.com?plugins=forms,container-queries',
        array(),
        null,
        false
    );
    wp_enqueue_script(
        'mtp-frontend',
        MTP_PLUGIN_URL . 'assets/js/mtp-frontend.js',
        array( 'jquery' ),
        MTP_VERSION,
        true
    );
    wp_localize_script( 'mtp-frontend', 'mtpAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'mtp_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'mtp_enqueue_frontend_assets' );

/**
 * Add Tailwind config inline after the tailwind script.
 */
function mtp_add_tailwind_config() {
    ?>
    <script>
    if (typeof tailwind !== 'undefined') {
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-tertiary-container": "#4e3e00",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#191c1d",
                        "on-secondary-fixed": "#410006",
                        "surface-dim": "#d9dadb",
                        "on-surface-variant": "#44474e",
                        "inverse-surface": "#2e3132",
                        "surface": "#f8f9fa",
                        "tertiary-fixed-dim": "#eec200",
                        "primary-fixed-dim": "#b1c7f4",
                        "on-secondary": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
                        "surface-container": "#edeeef",
                        "secondary-container": "#e02837",
                        "surface-container-low": "#f3f4f5",
                        "surface-container-high": "#e7e8e9",
                        "tertiary-container": "#cea700",
                        "on-tertiary-fixed": "#231b00",
                        "on-primary-fixed-variant": "#30476d",
                        "on-tertiary": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "secondary": "#bb0023",
                        "outline-variant": "#c4c6cf",
                        "secondary-fixed": "#ffdad8",
                        "on-primary-fixed": "#001b3e",
                        "tertiary-fixed": "#ffe083",
                        "surface-bright": "#f8f9fa",
                        "primary-fixed": "#d6e3ff",
                        "inverse-on-surface": "#f0f1f2",
                        "tertiary": "#735c00",
                        "on-secondary-fixed-variant": "#930019",
                        "surface-container-highest": "#e1e3e4",
                        "surface-variant": "#e1e3e4",
                        "on-tertiary-fixed-variant": "#574500",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "on-background": "#191c1d",
                        "primary": "#000209",
                        "on-primary-container": "#6f85af",
                        "secondary-fixed-dim": "#ffb3b0",
                        "background": "#f8f9fa",
                        "surface-tint": "#495f86",
                        "inverse-primary": "#b1c7f4",
                        "primary-container": "#001c40",
                        "error": "#ba1a1a",
                        "outline": "#74777f"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        };
    }
    </script>
    <?php
}
add_action( 'wp_head', 'mtp_add_tailwind_config', 5 );
