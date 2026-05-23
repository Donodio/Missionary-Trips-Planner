<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Settings {

    const OPTION_WAIVER_URL      = 'mtp_waiver_form_url';
    const OPTION_LOGIN_PAGE_ID    = 'mtp_login_page_id';
    const OPTION_REGISTER_PAGE_ID = 'mtp_register_page_id';
    const OPTION_DASHBOARD_PAGE_ID = 'mtp_dashboard_page_id';

    public static function init() {
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
    }

    public static function register_settings() {
        register_setting( 'mtp_settings_group', self::OPTION_WAIVER_URL, array(
            'type'              => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => '',
        ) );
        register_setting( 'mtp_settings_group', self::OPTION_LOGIN_PAGE_ID, array(
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 0,
        ) );
        register_setting( 'mtp_settings_group', self::OPTION_REGISTER_PAGE_ID, array(
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 0,
        ) );
        register_setting( 'mtp_settings_group', self::OPTION_DASHBOARD_PAGE_ID, array(
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 0,
        ) );

        add_settings_section(
            'mtp_general_section',
            __( 'General Settings', 'missionary-trips-planner' ),
            '__return_null',
            'mtp-settings'
        );

        add_settings_field(
            self::OPTION_WAIVER_URL,
            __( 'Waiver / Disclaimer Form URL', 'missionary-trips-planner' ),
            array( __CLASS__, 'render_waiver_url_field' ),
            'mtp-settings',
            'mtp_general_section'
        );

        add_settings_section(
            'mtp_pages_section',
            __( 'Page Assignments', 'missionary-trips-planner' ),
            array( __CLASS__, 'render_pages_section_description' ),
            'mtp-settings'
        );

        add_settings_field(
            self::OPTION_LOGIN_PAGE_ID,
            __( 'Login Page', 'missionary-trips-planner' ),
            array( __CLASS__, 'render_page_dropdown' ),
            'mtp-settings',
            'mtp_pages_section',
            array( 'option_name' => self::OPTION_LOGIN_PAGE_ID, 'description' => __( 'The page containing your login form (or the [mission_login] shortcode).', 'missionary-trips-planner' ) )
        );

        add_settings_field(
            self::OPTION_REGISTER_PAGE_ID,
            __( 'Registration Page', 'missionary-trips-planner' ),
            array( __CLASS__, 'render_page_dropdown' ),
            'mtp-settings',
            'mtp_pages_section',
            array( 'option_name' => self::OPTION_REGISTER_PAGE_ID, 'description' => __( 'The page containing your registration form (or the [mission_register] shortcode).', 'missionary-trips-planner' ) )
        );

        add_settings_field(
            self::OPTION_DASHBOARD_PAGE_ID,
            __( 'Dashboard Page', 'missionary-trips-planner' ),
            array( __CLASS__, 'render_page_dropdown' ),
            'mtp-settings',
            'mtp_pages_section',
            array( 'option_name' => self::OPTION_DASHBOARD_PAGE_ID, 'description' => __( 'The page containing the participant dashboard (or the [mission_dashboard] shortcode).', 'missionary-trips-planner' ) )
        );
    }

    public static function render_pages_section_description() {
        echo '<p>' . esc_html__( 'Select which pages are used for login, registration, and the participant dashboard. This ensures all buttons, links, and redirects point to the correct pages — especially important when using Elementor or other page builders.', 'missionary-trips-planner' ) . '</p>';
    }

    public static function render_page_dropdown( $args ) {
        $option_name = $args['option_name'];
        $description = $args['description'] ?? '';
        $selected    = (int) get_option( $option_name, 0 );

        $pages = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'post_title' ) );
        ?>
        <select name="<?php echo esc_attr( $option_name ); ?>" style="min-width:300px;">
            <option value="0"><?php esc_html_e( '— Select a page —', 'missionary-trips-planner' ); ?></option>
            <?php foreach ( $pages as $page ) : ?>
                <option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( $selected, $page->ID ); ?>>
                    <?php echo esc_html( $page->post_title ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ( $description ) : ?>
            <p class="description"><?php echo esc_html( $description ); ?></p>
        <?php endif;
    }

    public static function render_waiver_url_field() {
        $value = get_option( self::OPTION_WAIVER_URL, '' );
        ?>
        <input type="url" name="<?php echo esc_attr( self::OPTION_WAIVER_URL ); ?>"
               value="<?php echo esc_attr( $value ); ?>"
               class="regular-text" style="width:100%;max-width:600px;"
               placeholder="https://docs.google.com/forms/d/e/..." />
        <p class="description">
            <?php esc_html_e( 'Paste the full Google Forms URL here. This form will be displayed on every participant\'s dashboard as a required waiver/disclaimer form they must complete before departure.', 'missionary-trips-planner' ); ?>
        </p>
        <?php
    }

    public static function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Mission Trips Settings', 'missionary-trips-planner' ); ?></h1>

            <?php if ( isset( $_GET['settings-updated'] ) && $_GET['settings-updated'] ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php esc_html_e( 'Settings saved.', 'missionary-trips-planner' ); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="options.php">
                <?php
                settings_fields( 'mtp_settings_group' );
                do_settings_sections( 'mtp-settings' );
                submit_button( __( 'Save Settings', 'missionary-trips-planner' ) );
                ?>
            </form>

            <?php
            $url = get_option( self::OPTION_WAIVER_URL, '' );
            if ( $url ) :
            ?>
                <div style="margin-top:20px;background:#fff;padding:20px;border-radius:12px;border:1px solid #e0e0e0;">
                    <h3 style="margin-top:0;"><?php esc_html_e( 'Form Preview', 'missionary-trips-planner' ); ?></h3>
                    <iframe src="<?php echo esc_url( $url ); ?>" width="100%" height="500" frameborder="0" marginheight="0" marginwidth="0" style="border-radius:8px;border:1px solid #e0e0e0;">
                        <?php esc_html_e( 'Loading…', 'missionary-trips-planner' ); ?>
                    </iframe>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Get the saved waiver form URL.
     */
    public static function get_waiver_url() {
        return get_option( self::OPTION_WAIVER_URL, '' );
    }

    public static function get_login_page_id() {
        return (int) get_option( self::OPTION_LOGIN_PAGE_ID, 0 );
    }

    public static function get_register_page_id() {
        return (int) get_option( self::OPTION_REGISTER_PAGE_ID, 0 );
    }

    public static function get_dashboard_page_id() {
        return (int) get_option( self::OPTION_DASHBOARD_PAGE_ID, 0 );
    }
}
