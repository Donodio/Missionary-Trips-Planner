<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Database {

    /* ───────── TRIP REGISTRATIONS ───────── */

    public static function register_user_for_trip( $user_id, $trip_id, $group_id = null ) {
        global $wpdb;
        return $wpdb->replace(
            "{$wpdb->prefix}mtp_trip_registrations",
            array(
                'user_id'  => absint( $user_id ),
                'trip_id'  => absint( $trip_id ),
                'group_id' => $group_id ? absint( $group_id ) : null,
                'status'   => 'registered',
            ),
            array( '%d', '%d', '%d', '%s' )
        );
    }

    public static function get_user_registration( $user_id, $trip_id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mtp_trip_registrations WHERE user_id = %d AND trip_id = %d",
            $user_id,
            $trip_id
        ) );
    }

    public static function get_user_registrations( $user_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT r.*, p.post_title as trip_title FROM {$wpdb->prefix}mtp_trip_registrations r
             LEFT JOIN {$wpdb->posts} p ON r.trip_id = p.ID
             WHERE r.user_id = %d ORDER BY r.registered_at DESC",
            $user_id
        ) );
    }

    public static function get_trip_registrations( $trip_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT r.*, u.display_name, u.user_email
             FROM {$wpdb->prefix}mtp_trip_registrations r
             LEFT JOIN {$wpdb->users} u ON r.user_id = u.ID
             WHERE r.trip_id = %d ORDER BY r.registered_at ASC",
            $trip_id
        ) );
    }

    public static function delete_user_registration( $user_id, $trip_id ) {
        global $wpdb;
        return $wpdb->delete(
            "{$wpdb->prefix}mtp_trip_registrations",
            array(
                'user_id' => absint( $user_id ),
                'trip_id' => absint( $trip_id ),
            ),
            array( '%d', '%d' )
        );
    }

    public static function count_trip_registrations( $trip_id ) {
        global $wpdb;
        return (int) $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}mtp_trip_registrations WHERE trip_id = %d",
            $trip_id
        ) );
    }

    /* ───────── GROUPS ───────── */

    public static function create_group( $group_name, $trip_id, $leader_user_id ) {
        global $wpdb;
        $wpdb->insert(
            "{$wpdb->prefix}mtp_groups",
            array(
                'group_name'     => sanitize_text_field( $group_name ),
                'trip_id'        => absint( $trip_id ),
                'leader_user_id' => absint( $leader_user_id ),
            ),
            array( '%s', '%d', '%d' )
        );
        return $wpdb->insert_id;
    }

    public static function get_group( $group_id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mtp_groups WHERE id = %d",
            $group_id
        ) );
    }

    public static function get_trip_groups( $trip_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT g.*, u.display_name as leader_name,
                    (SELECT COUNT(*) FROM {$wpdb->prefix}mtp_group_members gm WHERE gm.group_id = g.id) as member_count
             FROM {$wpdb->prefix}mtp_groups g
             LEFT JOIN {$wpdb->users} u ON g.leader_user_id = u.ID
             WHERE g.trip_id = %d ORDER BY g.group_name ASC",
            $trip_id
        ) );
    }

    public static function get_all_groups() {
        global $wpdb;
        return $wpdb->get_results(
            "SELECT g.*, u.display_name as leader_name, p.post_title as trip_title,
                    (SELECT COUNT(*) FROM {$wpdb->prefix}mtp_group_members gm WHERE gm.group_id = g.id) as member_count
             FROM {$wpdb->prefix}mtp_groups g
             LEFT JOIN {$wpdb->users} u ON g.leader_user_id = u.ID
             LEFT JOIN {$wpdb->posts} p ON g.trip_id = p.ID
             ORDER BY g.created_at DESC"
        );
    }

    public static function get_user_led_groups( $user_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT g.*, p.post_title as trip_title,
                    (SELECT COUNT(*) FROM {$wpdb->prefix}mtp_group_members gm WHERE gm.group_id = g.id) as member_count
             FROM {$wpdb->prefix}mtp_groups g
             LEFT JOIN {$wpdb->posts} p ON g.trip_id = p.ID
             WHERE g.leader_user_id = %d ORDER BY g.created_at DESC",
            $user_id
        ) );
    }

    public static function delete_group( $group_id ) {
        global $wpdb;
        $wpdb->delete( "{$wpdb->prefix}mtp_group_members", array( 'group_id' => $group_id ), array( '%d' ) );
        return $wpdb->delete( "{$wpdb->prefix}mtp_groups", array( 'id' => $group_id ), array( '%d' ) );
    }

    /* ───────── GROUP MEMBERS ───────── */

    public static function add_group_member( $group_id, $user_id ) {
        global $wpdb;
        return $wpdb->replace(
            "{$wpdb->prefix}mtp_group_members",
            array(
                'group_id' => absint( $group_id ),
                'user_id'  => absint( $user_id ),
            ),
            array( '%d', '%d' )
        );
    }

    public static function remove_group_member( $group_id, $user_id ) {
        global $wpdb;
        return $wpdb->delete(
            "{$wpdb->prefix}mtp_group_members",
            array(
                'group_id' => absint( $group_id ),
                'user_id'  => absint( $user_id ),
            ),
            array( '%d', '%d' )
        );
    }

    public static function get_group_members( $group_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT gm.*, u.display_name, u.user_email, u.user_registered
             FROM {$wpdb->prefix}mtp_group_members gm
             LEFT JOIN {$wpdb->users} u ON gm.user_id = u.ID
             WHERE gm.group_id = %d ORDER BY gm.joined_at ASC",
            $group_id
        ) );
    }

    public static function get_user_group_for_trip( $user_id, $trip_id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT g.* FROM {$wpdb->prefix}mtp_groups g
             INNER JOIN {$wpdb->prefix}mtp_group_members gm ON g.id = gm.group_id
             WHERE gm.user_id = %d AND g.trip_id = %d",
            $user_id,
            $trip_id
        ) );
    }

    public static function is_group_leader( $user_id, $group_id ) {
        global $wpdb;
        return (bool) $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}mtp_groups WHERE id = %d AND leader_user_id = %d",
            $group_id,
            $user_id
        ) );
    }

    public static function get_user_groups( $user_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT g.*, p.post_title as trip_title, u.display_name as leader_name,
                    (SELECT COUNT(*) FROM {$wpdb->prefix}mtp_group_members gm2 WHERE gm2.group_id = g.id) as member_count
             FROM {$wpdb->prefix}mtp_group_members gm
             INNER JOIN {$wpdb->prefix}mtp_groups g ON gm.group_id = g.id
             LEFT JOIN {$wpdb->posts} p ON g.trip_id = p.ID
             LEFT JOIN {$wpdb->users} u ON g.leader_user_id = u.ID
             WHERE gm.user_id = %d
             ORDER BY g.created_at DESC",
            $user_id
        ) );
    }

    public static function is_any_group_leader( $user_id ) {
        global $wpdb;
        return (bool) $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}mtp_groups WHERE leader_user_id = %d",
            $user_id
        ) );
    }

    /* ───────── PAYMENTS ───────── */

    public static function add_payment( $user_id, $trip_id, $amount, $status = 'completed', $notes = '', $recorded_by = null ) {
        global $wpdb;
        return $wpdb->insert(
            "{$wpdb->prefix}mtp_payments",
            array(
                'user_id'      => absint( $user_id ),
                'trip_id'      => absint( $trip_id ),
                'amount'       => floatval( $amount ),
                'status'       => sanitize_text_field( $status ),
                'notes'        => sanitize_textarea_field( $notes ),
                'recorded_by'  => $recorded_by ? absint( $recorded_by ) : null,
            ),
            array( '%d', '%d', '%f', '%s', '%s', '%d' )
        );
    }

    public static function get_user_payments( $user_id, $trip_id = null ) {
        global $wpdb;
        if ( $trip_id ) {
            return $wpdb->get_results( $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}mtp_payments WHERE user_id = %d AND trip_id = %d AND status = 'completed' ORDER BY payment_date DESC",
                $user_id,
                $trip_id
            ) );
        }
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mtp_payments WHERE user_id = %d AND status = 'completed' ORDER BY payment_date DESC",
            $user_id
        ) );
    }

    public static function get_user_total_paid( $user_id, $trip_id ) {
        global $wpdb;
        $total = $wpdb->get_var( $wpdb->prepare(
            "SELECT SUM(amount) FROM {$wpdb->prefix}mtp_payments WHERE user_id = %d AND trip_id = %d AND status = 'completed'",
            $user_id,
            $trip_id
        ) );
        return $total ? floatval( $total ) : 0.00;
    }

    public static function get_trip_total_paid( $trip_id ) {
        global $wpdb;
        $total = $wpdb->get_var( $wpdb->prepare(
            "SELECT SUM(amount) FROM {$wpdb->prefix}mtp_payments WHERE trip_id = %d AND status = 'completed'",
            $trip_id
        ) );
        return $total ? floatval( $total ) : 0.00;
    }

    public static function get_group_payments_summary( $group_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT gm.user_id, u.display_name, u.user_email,
                    g.trip_id,
                    COALESCE(SUM(pay.amount), 0) as total_paid
             FROM {$wpdb->prefix}mtp_group_members gm
             LEFT JOIN {$wpdb->users} u ON gm.user_id = u.ID
             LEFT JOIN {$wpdb->prefix}mtp_groups g ON gm.group_id = g.id
             LEFT JOIN {$wpdb->prefix}mtp_payments pay ON pay.user_id = gm.user_id AND pay.trip_id = g.trip_id AND pay.status = 'completed'
             WHERE gm.group_id = %d
             GROUP BY gm.user_id, u.display_name, u.user_email, g.trip_id
             ORDER BY u.display_name ASC",
            $group_id
        ) );
    }

    public static function get_all_payments() {
        global $wpdb;
        return $wpdb->get_results(
            "SELECT pay.*, u.display_name, u.user_email, p.post_title as trip_title
             FROM {$wpdb->prefix}mtp_payments pay
             LEFT JOIN {$wpdb->users} u ON pay.user_id = u.ID
             LEFT JOIN {$wpdb->posts} p ON pay.trip_id = p.ID
             ORDER BY pay.payment_date DESC"
        );
    }
}
