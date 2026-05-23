<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Dashboard {

    public static function init() {
        add_action( 'wp_ajax_mtp_get_dashboard_tab', array( __CLASS__, 'ajax_get_tab' ) );
        add_action( 'wp_ajax_mtp_mark_waiver_complete', array( __CLASS__, 'ajax_mark_waiver_complete' ) );

        // Add body class on dashboard page so theme-override CSS works before JS runs
        add_filter( 'body_class', array( __CLASS__, 'add_dashboard_body_class' ) );
    }

    public static function add_dashboard_body_class( $classes ) {
        if ( ! is_singular() ) {
            return $classes;
        }
        $post = get_queried_object();
        if ( $post && ( has_shortcode( $post->post_content, 'mission_dashboard' ) || has_shortcode( $post->post_content, 'mission_trip_dashboard' ) ) ) {
            $classes[] = 'mtp-dashboard-page';
        }
        return $classes;
    }

    public static function render( $atts ) {
        if ( ! is_user_logged_in() ) {
            return '<p class="mtp-error">' . __( 'Please log in to view your dashboard.', 'missionary-trips-planner' ) . '</p>';
        }

        $user_id   = get_current_user_id();
        $user      = wp_get_current_user();
        $is_leader = MTP_Database::is_any_group_leader( $user_id );

        // Get user's registrations
        $registrations = MTP_Database::get_user_registrations( $user_id );

        // Get the first/active trip
        $active_trip    = null;
        $active_group   = null;
        $trip_cost      = 0;
        $total_paid     = 0;
        $remaining      = 0;
        $days_until     = 0;
        $trip_date      = '';
        $trip_location  = '';
        $members        = array();
        $group_payments = array();

        if ( ! empty( $registrations ) ) {
            $reg = $registrations[0];
            $active_trip = get_post( $reg->trip_id );

            if ( $active_trip ) {
                $trip_cost     = (float) get_post_meta( $active_trip->ID, '_mtp_trip_cost', true );
                $trip_date     = get_post_meta( $active_trip->ID, '_mtp_trip_date', true );
                $trip_location = get_post_meta( $active_trip->ID, '_mtp_trip_location', true );
                $total_paid    = MTP_Database::get_user_total_paid( $user_id, $active_trip->ID );
                $remaining     = max( 0, $trip_cost - $total_paid );

                if ( $trip_date ) {
                    $trip_ts   = strtotime( $trip_date );
                    $now_ts    = current_time( 'timestamp' );
                    $days_until = max( 0, (int) floor( ( $trip_ts - $now_ts ) / DAY_IN_SECONDS ) );
                }

                // Get group info
                if ( $reg->group_id ) {
                    $active_group = MTP_Database::get_group( $reg->group_id );
                }

                // If leader, get led groups for this trip
                if ( $is_leader ) {
                    $led_groups = MTP_Database::get_user_led_groups( $user_id );
                    foreach ( $led_groups as $lg ) {
                        if ( (int) $lg->trip_id === (int) $active_trip->ID ) {
                            $active_group   = $lg;
                            $members        = MTP_Database::get_group_members( $lg->id );
                            $group_payments = MTP_Database::get_group_payments_summary( $lg->id );
                            break;
                        }
                    }
                }
            }
        }

        // Calculate group financial totals for leader
        $group_total_paid   = 0;
        $group_total_target = 0;
        $group_member_count = 0;
        if ( $is_leader && ! empty( $group_payments ) ) {
            $group_member_count = count( $group_payments );
            $group_total_target = $group_member_count * $trip_cost;
            foreach ( $group_payments as $gp ) {
                $group_total_paid += (float) $gp->total_paid;
            }
        }
        $group_remaining   = max( 0, $group_total_target - $group_total_paid );
        $group_percent     = $group_total_target > 0 ? min( 100, round( ( $group_total_paid / $group_total_target ) * 100 ) ) : 0;

        // All registrations for "My Trips" display
        $all_registrations = $registrations;

        // All groups user belongs to
        $user_groups = MTP_Database::get_user_groups( $user_id );

        // Waiver status
        $waiver_url       = MTP_Settings::get_waiver_url();
        $waiver_completed = get_user_meta( $user_id, '_mtp_waiver_completed', true );

        ob_start();
        include MTP_PLUGIN_DIR . 'templates/dashboard.php';
        return ob_get_clean();
    }

    public static function ajax_get_tab() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );
        // Placeholder for future tabbed dashboard AJAX
        wp_send_json_success();
    }

    public static function ajax_mark_waiver_complete() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id = get_current_user_id();
        update_user_meta( $user_id, '_mtp_waiver_completed', current_time( 'timestamp' ) );

        wp_send_json_success( array(
            'message' => __( 'Waiver form marked as completed. Thank you!', 'missionary-trips-planner' ),
        ) );
    }
}
