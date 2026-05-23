<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Auth {

    public static function init() {
        add_action( 'wp_ajax_nopriv_mtp_register', array( __CLASS__, 'handle_register' ) );
        add_action( 'wp_ajax_nopriv_mtp_login', array( __CLASS__, 'handle_login' ) );
        add_action( 'wp_ajax_mtp_login', array( __CLASS__, 'handle_login' ) );
        add_action( 'template_redirect', array( __CLASS__, 'protect_dashboard' ) );
    }

    public static function render_register_form( $atts ) {
        if ( is_user_logged_in() ) {
            $dashboard_url = self::get_dashboard_url();
            if ( $dashboard_url ) {
                return '<p class="mtp-notice">' . sprintf(
                    __( 'You are already logged in. <a href="%s">Go to your dashboard</a>.', 'missionary-trips-planner' ),
                    esc_url( $dashboard_url )
                ) . '</p>';
            }
        }

        ob_start();
        include MTP_PLUGIN_DIR . 'templates/register-form.php';
        return ob_get_clean();
    }

    public static function render_login_form( $atts ) {
        if ( is_user_logged_in() ) {
            $dashboard_url = self::get_dashboard_url();
            if ( $dashboard_url ) {
                return '<p class="mtp-notice">' . sprintf(
                    __( 'You are already logged in. <a href="%s">Go to your dashboard</a>.', 'missionary-trips-planner' ),
                    esc_url( $dashboard_url )
                ) . '</p>';
            }
        }

        ob_start();
        include MTP_PLUGIN_DIR . 'templates/login-form.php';
        return ob_get_clean();
    }

    public static function handle_register() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        $first_name    = sanitize_text_field( $_POST['first_name'] ?? '' );
        $last_name     = sanitize_text_field( $_POST['last_name'] ?? '' );
        $email         = sanitize_email( $_POST['email'] ?? '' );
        $password      = $_POST['password'] ?? '';
        $trip_id       = absint( $_POST['trip_id'] ?? 0 );
        $register_role = sanitize_text_field( $_POST['register_role'] ?? 'member' );
        $group_id      = absint( $_POST['group_id'] ?? 0 );
        $group_name    = sanitize_text_field( $_POST['group_name'] ?? '' );

        if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $password ) ) {
            wp_send_json_error( array( 'message' => __( 'All fields are required.', 'missionary-trips-planner' ) ) );
        }

        if ( email_exists( $email ) ) {
            wp_send_json_error( array( 'message' => __( 'An account with this email already exists. Please log in.', 'missionary-trips-planner' ) ) );
        }

        // Leader must provide group name if trip is selected
        if ( $register_role === 'leader' && $trip_id && empty( $group_name ) ) {
            wp_send_json_error( array( 'message' => __( 'Please provide a group name.', 'missionary-trips-planner' ) ) );
        }

        $username = sanitize_user( strtolower( $first_name . '.' . $last_name ) );
        $base_username = $username;
        $counter = 1;
        while ( username_exists( $username ) ) {
            $username = $base_username . $counter;
            $counter++;
        }

        $user_id = wp_create_user( $username, $password, $email );
        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
        }

        wp_update_user( array(
            'ID'           => $user_id,
            'first_name'   => $first_name,
            'last_name'    => $last_name,
            'display_name' => $first_name . ' ' . $last_name,
            'role'         => 'mtp_participant',
        ) );

        // Register for trip if provided
        $final_group_id = null;
        if ( $trip_id ) {
            if ( $register_role === 'leader' && $group_name ) {
                // Create group and make user the leader
                $final_group_id = MTP_Database::create_group( $group_name, $trip_id, $user_id );
                if ( $final_group_id ) {
                    MTP_Database::add_group_member( $final_group_id, $user_id );
                }
            } elseif ( $register_role === 'member' && $group_id ) {
                // Join existing group
                $group = MTP_Database::get_group( $group_id );
                if ( $group && (int) $group->trip_id === $trip_id ) {
                    MTP_Database::add_group_member( $group_id, $user_id );
                    $final_group_id = $group_id;
                }
            }

            MTP_Database::register_user_for_trip( $user_id, $trip_id, $final_group_id );
        }

        // Log the user in
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id, true );

        $redirect = self::get_dashboard_url();

        wp_send_json_success( array(
            'message'  => __( 'Registration successful!', 'missionary-trips-planner' ),
            'redirect' => $redirect ? $redirect : home_url(),
        ) );
    }

    public static function handle_login() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        $email    = sanitize_email( $_POST['email'] ?? '' );
        $password = $_POST['password'] ?? '';

        if ( empty( $email ) || empty( $password ) ) {
            wp_send_json_error( array( 'message' => __( 'Email and password are required.', 'missionary-trips-planner' ) ) );
        }

        $user = get_user_by( 'email', $email );
        if ( ! $user ) {
            wp_send_json_error( array( 'message' => __( 'Invalid email or password.', 'missionary-trips-planner' ) ) );
        }

        $creds = array(
            'user_login'    => $user->user_login,
            'user_password' => $password,
            'remember'      => true,
        );

        $signed_in = wp_signon( $creds, is_ssl() );
        if ( is_wp_error( $signed_in ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid email or password.', 'missionary-trips-planner' ) ) );
        }

        $redirect = self::get_dashboard_url();

        wp_send_json_success( array(
            'message'  => __( 'Login successful!', 'missionary-trips-planner' ),
            'redirect' => $redirect ? $redirect : home_url(),
        ) );
    }

    public static function protect_dashboard() {
        global $post;
        if ( ! $post ) {
            return;
        }
        if ( ( has_shortcode( $post->post_content, 'mission_dashboard' ) || has_shortcode( $post->post_content, 'mission_trip_dashboard' ) ) && ! is_user_logged_in() ) {
            $login_page = self::get_login_url();
            wp_redirect( $login_page ? $login_page : wp_login_url( get_permalink() ) );
            exit;
        }
    }

    public static function get_dashboard_url() {
        // 1. Check settings page assignment (works with Elementor & all page builders)
        $page_id = MTP_Settings::get_dashboard_page_id();
        if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
            return get_permalink( $page_id );
        }

        // 2. Fallback: search post_content for shortcode string
        global $wpdb;
        $page_id = $wpdb->get_var(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND ( post_content LIKE '%[mission_dashboard]%' OR post_content LIKE '%[mission_trip_dashboard]%' ) LIMIT 1"
        );
        return $page_id ? get_permalink( $page_id ) : '';
    }

    public static function get_login_url() {
        // 1. Check settings page assignment
        $page_id = MTP_Settings::get_login_page_id();
        if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
            return get_permalink( $page_id );
        }

        // 2. Fallback: search post_content
        global $wpdb;
        $page_id = $wpdb->get_var(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%[mission_login]%' LIMIT 1"
        );
        return $page_id ? get_permalink( $page_id ) : wp_login_url();
    }

    public static function get_register_url() {
        // 1. Check settings page assignment
        $page_id = MTP_Settings::get_register_page_id();
        if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
            return get_permalink( $page_id );
        }

        // 2. Fallback: search post_content
        global $wpdb;
        $page_id = $wpdb->get_var(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%[mission_register]%' LIMIT 1"
        );
        return $page_id ? get_permalink( $page_id ) : wp_registration_url();
    }
}
