<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Activator {

    public static function activate() {
        self::create_tables();
        self::create_roles();
        flush_rewrite_rules();
    }

    private static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = array();

        // Groups table
        $sql[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mtp_groups (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            group_name VARCHAR(255) NOT NULL,
            trip_id BIGINT(20) UNSIGNED NOT NULL,
            leader_user_id BIGINT(20) UNSIGNED NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY trip_id (trip_id),
            KEY leader_user_id (leader_user_id)
        ) $charset_collate;";

        // Group members table
        $sql[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mtp_group_members (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            group_id BIGINT(20) UNSIGNED NOT NULL,
            user_id BIGINT(20) UNSIGNED NOT NULL,
            joined_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY group_user (group_id, user_id),
            KEY group_id (group_id),
            KEY user_id (user_id)
        ) $charset_collate;";

        // Trip registrations table
        $sql[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mtp_trip_registrations (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT(20) UNSIGNED NOT NULL,
            trip_id BIGINT(20) UNSIGNED NOT NULL,
            group_id BIGINT(20) UNSIGNED DEFAULT NULL,
            status VARCHAR(20) DEFAULT 'registered',
            registered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY user_trip (user_id, trip_id),
            KEY trip_id (trip_id),
            KEY group_id (group_id)
        ) $charset_collate;";

        // Payments table
        $sql[] = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mtp_payments (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT(20) UNSIGNED NOT NULL,
            trip_id BIGINT(20) UNSIGNED NOT NULL,
            amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            status VARCHAR(20) DEFAULT 'pending',
            payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            notes TEXT DEFAULT NULL,
            recorded_by BIGINT(20) UNSIGNED DEFAULT NULL,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY trip_id (trip_id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        foreach ( $sql as $query ) {
            dbDelta( $query );
        }
    }

    private static function create_roles() {
        add_role( 'mtp_participant', __( 'Mission Participant', 'missionary-trips-planner' ), array(
            'read' => true,
        ) );

        add_role( 'mtp_group_leader', __( 'Mission Group Leader', 'missionary-trips-planner' ), array(
            'read'                => true,
            'mtp_manage_group'    => true,
            'mtp_view_members'    => true,
            'mtp_remove_members'  => true,
        ) );

        // Add capabilities to administrator
        $admin = get_role( 'administrator' );
        if ( $admin ) {
            $admin->add_cap( 'mtp_manage_trips' );
            $admin->add_cap( 'mtp_manage_group' );
            $admin->add_cap( 'mtp_view_members' );
            $admin->add_cap( 'mtp_remove_members' );
            $admin->add_cap( 'mtp_manage_payments' );
        }
    }
}
