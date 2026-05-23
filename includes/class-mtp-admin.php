<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Admin {

    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'add_menu_pages' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
        add_action( 'wp_ajax_mtp_admin_add_payment', array( __CLASS__, 'ajax_add_payment' ) );
        add_action( 'wp_ajax_mtp_admin_assign_user', array( __CLASS__, 'ajax_assign_user' ) );
    }

    public static function enqueue_admin_assets( $hook ) {
        if ( strpos( $hook, 'mtp-' ) === false && strpos( $hook, 'mission-trips' ) === false ) {
            return;
        }
        wp_enqueue_style( 'mtp-admin', MTP_PLUGIN_URL . 'assets/css/mtp-admin.css', array(), MTP_VERSION );
    }

    public static function add_menu_pages() {
        add_menu_page(
            __( 'Mission Trips', 'missionary-trips-planner' ),
            __( 'Mission Trips', 'missionary-trips-planner' ),
            'manage_options',
            'mtp-dashboard',
            array( __CLASS__, 'render_admin_dashboard' ),
            'dashicons-airplane',
            26
        );

        add_submenu_page(
            'mtp-dashboard',
            __( 'Overview', 'missionary-trips-planner' ),
            __( 'Overview', 'missionary-trips-planner' ),
            'manage_options',
            'mtp-dashboard',
            array( __CLASS__, 'render_admin_dashboard' )
        );

        add_submenu_page(
            'mtp-dashboard',
            __( 'Groups', 'missionary-trips-planner' ),
            __( 'Groups', 'missionary-trips-planner' ),
            'manage_options',
            'mtp-groups',
            array( __CLASS__, 'render_groups_page' )
        );

        add_submenu_page(
            'mtp-dashboard',
            __( 'Registrations', 'missionary-trips-planner' ),
            __( 'Registrations', 'missionary-trips-planner' ),
            'manage_options',
            'mtp-registrations',
            array( __CLASS__, 'render_registrations_page' )
        );

        add_submenu_page(
            'mtp-dashboard',
            __( 'Payments', 'missionary-trips-planner' ),
            __( 'Payments', 'missionary-trips-planner' ),
            'manage_options',
            'mtp-payments',
            array( __CLASS__, 'render_payments_page' )
        );

        add_submenu_page(
            'mtp-dashboard',
            __( 'Settings', 'missionary-trips-planner' ),
            __( 'Settings', 'missionary-trips-planner' ),
            'manage_options',
            'mtp-settings',
            array( 'MTP_Settings', 'render_settings_page' )
        );
    }

    public static function render_admin_dashboard() {
        $trips = get_posts( array(
            'post_type'   => 'mtp_trip',
            'numberposts' => -1,
            'post_status' => 'publish',
        ) );

        $total_registrations = 0;
        $total_collected     = 0;
        foreach ( $trips as $trip ) {
            $total_registrations += MTP_Database::count_trip_registrations( $trip->ID );
            $total_collected     += MTP_Database::get_trip_total_paid( $trip->ID );
        }

        $groups = MTP_Database::get_all_groups();
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Mission Trips Overview', 'missionary-trips-planner' ); ?></h1>

            <div class="mtp-admin-cards" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin:20px 0;">
                <div class="mtp-admin-card" style="background:#fff;padding:20px;border-radius:12px;border:1px solid #e0e0e0;">
                    <h3 style="margin:0 0 4px;color:#666;font-size:12px;text-transform:uppercase;"><?php esc_html_e( 'Active Trips', 'missionary-trips-planner' ); ?></h3>
                    <p style="margin:0;font-size:28px;font-weight:700;color:#001c40;"><?php echo count( $trips ); ?></p>
                </div>
                <div class="mtp-admin-card" style="background:#fff;padding:20px;border-radius:12px;border:1px solid #e0e0e0;">
                    <h3 style="margin:0 0 4px;color:#666;font-size:12px;text-transform:uppercase;"><?php esc_html_e( 'Total Registrations', 'missionary-trips-planner' ); ?></h3>
                    <p style="margin:0;font-size:28px;font-weight:700;color:#001c40;"><?php echo esc_html( $total_registrations ); ?></p>
                </div>
                <div class="mtp-admin-card" style="background:#fff;padding:20px;border-radius:12px;border:1px solid #e0e0e0;">
                    <h3 style="margin:0 0 4px;color:#666;font-size:12px;text-transform:uppercase;"><?php esc_html_e( 'Groups', 'missionary-trips-planner' ); ?></h3>
                    <p style="margin:0;font-size:28px;font-weight:700;color:#001c40;"><?php echo count( $groups ); ?></p>
                </div>
                <div class="mtp-admin-card" style="background:#fff;padding:20px;border-radius:12px;border:1px solid #e0e0e0;">
                    <h3 style="margin:0 0 4px;color:#666;font-size:12px;text-transform:uppercase;"><?php esc_html_e( 'Total Collected', 'missionary-trips-planner' ); ?></h3>
                    <p style="margin:0;font-size:28px;font-weight:700;color:#001c40;">$<?php echo esc_html( number_format( $total_collected, 2 ) ); ?></p>
                </div>
            </div>

            <h2><?php esc_html_e( 'Trips', 'missionary-trips-planner' ); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Trip', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Location', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Date', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Cost', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Registered', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Collected', 'missionary-trips-planner' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $trips ) ) : ?>
                        <tr><td colspan="6"><?php esc_html_e( 'No trips found. Create one under Mission Trips → Add New Trip.', 'missionary-trips-planner' ); ?></td></tr>
                    <?php else : ?>
                        <?php foreach ( $trips as $trip ) :
                            $location  = get_post_meta( $trip->ID, '_mtp_trip_location', true );
                            $date      = get_post_meta( $trip->ID, '_mtp_trip_date', true );
                            $cost      = get_post_meta( $trip->ID, '_mtp_trip_cost', true );
                            $reg_count = MTP_Database::count_trip_registrations( $trip->ID );
                            $collected = MTP_Database::get_trip_total_paid( $trip->ID );
                        ?>
                        <tr>
                            <td><a href="<?php echo esc_url( get_edit_post_link( $trip->ID ) ); ?>"><strong><?php echo esc_html( $trip->post_title ); ?></strong></a></td>
                            <td><?php echo esc_html( $location ); ?></td>
                            <td><?php echo $date ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ) : '—'; ?></td>
                            <td><?php echo $cost ? '$' . esc_html( number_format( (float) $cost, 2 ) ) : '—'; ?></td>
                            <td><?php echo esc_html( $reg_count ); ?></td>
                            <td>$<?php echo esc_html( number_format( $collected, 2 ) ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public static function render_groups_page() {
        $groups = MTP_Database::get_all_groups();
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Groups', 'missionary-trips-planner' ); ?></h1>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Group Name', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Trip', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Leader', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Members', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Created', 'missionary-trips-planner' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $groups ) ) : ?>
                        <tr><td colspan="5"><?php esc_html_e( 'No groups found.', 'missionary-trips-planner' ); ?></td></tr>
                    <?php else : ?>
                        <?php foreach ( $groups as $group ) : ?>
                        <tr>
                            <td><strong><?php echo esc_html( $group->group_name ); ?></strong></td>
                            <td><?php echo esc_html( $group->trip_title ?? '—' ); ?></td>
                            <td><?php echo esc_html( $group->leader_name ?? '—' ); ?></td>
                            <td><?php echo esc_html( $group->member_count ); ?></td>
                            <td><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $group->created_at ) ) ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public static function render_registrations_page() {
        $trips = get_posts( array(
            'post_type'   => 'mtp_trip',
            'numberposts' => -1,
            'post_status' => 'publish',
        ) );

        $selected_trip = isset( $_GET['trip_id'] ) ? absint( $_GET['trip_id'] ) : 0;
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Registrations', 'missionary-trips-planner' ); ?></h1>

            <form method="get" style="margin-bottom:20px;">
                <input type="hidden" name="page" value="mtp-registrations" />
                <select name="trip_id">
                    <option value="0"><?php esc_html_e( 'All Trips', 'missionary-trips-planner' ); ?></option>
                    <?php foreach ( $trips as $trip ) : ?>
                        <option value="<?php echo esc_attr( $trip->ID ); ?>" <?php selected( $selected_trip, $trip->ID ); ?>>
                            <?php echo esc_html( $trip->post_title ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="button"><?php esc_html_e( 'Filter', 'missionary-trips-planner' ); ?></button>
            </form>

            <?php
            $all_registrations = array();
            $target_trips = $selected_trip ? array( get_post( $selected_trip ) ) : $trips;
            foreach ( $target_trips as $trip ) {
                if ( ! $trip ) continue;
                $regs = MTP_Database::get_trip_registrations( $trip->ID );
                foreach ( $regs as $r ) {
                    $r->trip_title = $trip->post_title;
                    $r->trip_cost  = (float) get_post_meta( $trip->ID, '_mtp_trip_cost', true );
                    $r->total_paid = MTP_Database::get_user_total_paid( $r->user_id, $trip->ID );
                    $all_registrations[] = $r;
                }
            }
            ?>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Name', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Email', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Trip', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Paid', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Balance', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Waiver', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Date', 'missionary-trips-planner' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $all_registrations ) ) : ?>
                        <tr><td colspan="8"><?php esc_html_e( 'No registrations found.', 'missionary-trips-planner' ); ?></td></tr>
                    <?php else : ?>
                        <?php foreach ( $all_registrations as $reg ) :
                            $balance = max( 0, $reg->trip_cost - $reg->total_paid );
                        ?>
                        <tr>
                            <td><?php echo esc_html( $reg->display_name ); ?></td>
                            <td><?php echo esc_html( $reg->user_email ); ?></td>
                            <td><?php echo esc_html( $reg->trip_title ); ?></td>
                            <td>$<?php echo esc_html( number_format( $reg->total_paid, 2 ) ); ?></td>
                            <td>$<?php echo esc_html( number_format( $balance, 2 ) ); ?></td>
                            <td><?php echo esc_html( ucfirst( $reg->status ) ); ?></td>
                            <td>
                                <?php
                                $waiver_done = get_user_meta( $reg->user_id, '_mtp_waiver_completed', true );
                                if ( $waiver_done ) :
                                ?>
                                    <span style="color:#16a34a;" title="<?php echo esc_attr( date_i18n( 'F j, Y g:i A', (int) $waiver_done ) ); ?>">&#10003; <?php esc_html_e( 'Done', 'missionary-trips-planner' ); ?></span>
                                <?php else : ?>
                                    <span style="color:#dc2626;">&#10007; <?php esc_html_e( 'Pending', 'missionary-trips-planner' ); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $reg->registered_at ) ) ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public static function render_payments_page() {
        // Handle new payment form
        if ( isset( $_POST['mtp_add_payment_nonce'] ) && wp_verify_nonce( $_POST['mtp_add_payment_nonce'], 'mtp_add_payment' ) ) {
            $pay_user = absint( $_POST['pay_user_id'] ?? 0 );
            $pay_trip = absint( $_POST['pay_trip_id'] ?? 0 );
            $pay_amt  = floatval( $_POST['pay_amount'] ?? 0 );
            $pay_note = sanitize_textarea_field( $_POST['pay_notes'] ?? '' );

            if ( $pay_user && $pay_trip && $pay_amt > 0 ) {
                MTP_Database::add_payment( $pay_user, $pay_trip, $pay_amt, 'completed', $pay_note, get_current_user_id() );
                echo '<div class="notice notice-success"><p>' . esc_html__( 'Payment recorded successfully.', 'missionary-trips-planner' ) . '</p></div>';
            }
        }

        $payments = MTP_Database::get_all_payments();
        $trips = get_posts( array( 'post_type' => 'mtp_trip', 'numberposts' => -1, 'post_status' => 'publish' ) );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Payments', 'missionary-trips-planner' ); ?></h1>

            <div style="background:#fff;padding:20px;border-radius:12px;border:1px solid #e0e0e0;margin-bottom:20px;">
                <h2 style="margin-top:0;"><?php esc_html_e( 'Record Payment', 'missionary-trips-planner' ); ?></h2>
                <form method="post">
                    <?php wp_nonce_field( 'mtp_add_payment', 'mtp_add_payment_nonce' ); ?>
                    <table class="form-table">
                        <tr>
                            <th><label for="pay_user_id"><?php esc_html_e( 'User', 'missionary-trips-planner' ); ?></label></th>
                            <td>
                                <?php wp_dropdown_users( array(
                                    'name'             => 'pay_user_id',
                                    'id'               => 'pay_user_id',
                                    'show_option_none' => __( 'Select User', 'missionary-trips-planner' ),
                                ) ); ?>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="pay_trip_id"><?php esc_html_e( 'Trip', 'missionary-trips-planner' ); ?></label></th>
                            <td>
                                <select name="pay_trip_id" id="pay_trip_id">
                                    <option value=""><?php esc_html_e( 'Select Trip', 'missionary-trips-planner' ); ?></option>
                                    <?php foreach ( $trips as $trip ) : ?>
                                        <option value="<?php echo esc_attr( $trip->ID ); ?>"><?php echo esc_html( $trip->post_title ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="pay_amount"><?php esc_html_e( 'Amount ($)', 'missionary-trips-planner' ); ?></label></th>
                            <td><input type="number" name="pay_amount" id="pay_amount" step="0.01" min="0" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label for="pay_notes"><?php esc_html_e( 'Notes', 'missionary-trips-planner' ); ?></label></th>
                            <td><textarea name="pay_notes" id="pay_notes" class="regular-text" rows="2"></textarea></td>
                        </tr>
                    </table>
                    <p><button type="submit" class="button button-primary"><?php esc_html_e( 'Record Payment', 'missionary-trips-planner' ); ?></button></p>
                </form>
            </div>

            <h2><?php esc_html_e( 'Payment History', 'missionary-trips-planner' ); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Date', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'User', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Trip', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Amount', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'missionary-trips-planner' ); ?></th>
                        <th><?php esc_html_e( 'Notes', 'missionary-trips-planner' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $payments ) ) : ?>
                        <tr><td colspan="6"><?php esc_html_e( 'No payments recorded.', 'missionary-trips-planner' ); ?></td></tr>
                    <?php else : ?>
                        <?php foreach ( $payments as $pay ) : ?>
                        <tr>
                            <td><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $pay->payment_date ) ) ); ?></td>
                            <td><?php echo esc_html( $pay->display_name ); ?> <small>(<?php echo esc_html( $pay->user_email ); ?>)</small></td>
                            <td><?php echo esc_html( $pay->trip_title ?? '—' ); ?></td>
                            <td>$<?php echo esc_html( number_format( (float) $pay->amount, 2 ) ); ?></td>
                            <td><?php echo esc_html( ucfirst( $pay->status ) ); ?></td>
                            <td><?php echo esc_html( $pay->notes ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public static function ajax_add_payment() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'missionary-trips-planner' ) ) );
        }

        $user_id = absint( $_POST['user_id'] ?? 0 );
        $trip_id = absint( $_POST['trip_id'] ?? 0 );
        $amount  = floatval( $_POST['amount'] ?? 0 );
        $notes   = sanitize_textarea_field( $_POST['notes'] ?? '' );

        if ( ! $user_id || ! $trip_id || $amount <= 0 ) {
            wp_send_json_error( array( 'message' => __( 'Invalid payment details.', 'missionary-trips-planner' ) ) );
        }

        MTP_Database::add_payment( $user_id, $trip_id, $amount, 'completed', $notes, get_current_user_id() );

        wp_send_json_success( array( 'message' => __( 'Payment recorded.', 'missionary-trips-planner' ) ) );
    }

    public static function ajax_assign_user() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'missionary-trips-planner' ) ) );
        }

        $user_id  = absint( $_POST['user_id'] ?? 0 );
        $trip_id  = absint( $_POST['trip_id'] ?? 0 );
        $group_id = absint( $_POST['group_id'] ?? 0 );

        if ( ! $user_id || ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'User and trip are required.', 'missionary-trips-planner' ) ) );
        }

        MTP_Database::register_user_for_trip( $user_id, $trip_id, $group_id ?: null );

        if ( $group_id ) {
            MTP_Database::add_group_member( $group_id, $user_id );
        }

        wp_send_json_success( array( 'message' => __( 'User assigned successfully.', 'missionary-trips-planner' ) ) );
    }
}
