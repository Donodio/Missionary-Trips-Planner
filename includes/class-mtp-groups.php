<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Groups {

    public static function init() {
        add_action( 'wp_ajax_mtp_create_group', array( __CLASS__, 'ajax_create_group' ) );
        add_action( 'wp_ajax_mtp_join_group', array( __CLASS__, 'ajax_join_group' ) );
        add_action( 'wp_ajax_mtp_remove_member', array( __CLASS__, 'ajax_remove_member' ) );
        add_action( 'wp_ajax_mtp_join_trip', array( __CLASS__, 'ajax_join_trip' ) );
        add_action( 'wp_ajax_nopriv_mtp_register_and_join', array( __CLASS__, 'ajax_register_and_join' ) );
        add_action( 'wp_ajax_nopriv_mtp_login_and_join', array( __CLASS__, 'ajax_login_and_join' ) );
        add_action( 'wp_ajax_mtp_get_trip_groups', array( __CLASS__, 'ajax_get_trip_groups' ) );
        add_action( 'wp_ajax_nopriv_mtp_get_trip_groups', array( __CLASS__, 'ajax_get_trip_groups' ) );
        add_action( 'wp_ajax_mtp_quick_join_trip', array( __CLASS__, 'ajax_quick_join_trip' ) );
        add_action( 'wp_ajax_mtp_leave_trip', array( __CLASS__, 'ajax_leave_trip' ) );
        add_action( 'wp_ajax_mtp_leave_group', array( __CLASS__, 'ajax_leave_group' ) );
    }

    public static function ajax_get_trip_groups() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        $trip_id = absint( $_POST['trip_id'] ?? 0 );
        if ( ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid trip.', 'missionary-trips-planner' ) ) );
        }

        $groups = MTP_Database::get_trip_groups( $trip_id );

        // Format for JSON
        $formatted = array();
        foreach ( $groups as $g ) {
            $formatted[] = array(
                'id'            => $g->id,
                'group_name'    => $g->group_name,
                'member_count'  => $g->member_count,
                'leader_name'   => $g->leader_name,
            );
        }

        wp_send_json_success( array( 'groups' => $formatted ) );
    }

    public static function ajax_quick_join_trip() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id  = get_current_user_id();
        $trip_id  = absint( $_POST['trip_id'] ?? 0 );
        $group_id = absint( $_POST['group_id'] ?? 0 );

        if ( ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid trip.', 'missionary-trips-planner' ) ) );
        }

        // Waiver must be completed first
        $waiver_url = MTP_Settings::get_waiver_url();
        $waiver_done = get_user_meta( $user_id, '_mtp_waiver_completed', true );
        if ( $waiver_url && ! $waiver_done ) {
            wp_send_json_error( array( 'message' => __( 'You must complete the waiver form before joining a trip.', 'missionary-trips-planner' ) ) );
        }

        // Check if already registered
        $existing = MTP_Database::get_user_registration( $user_id, $trip_id );
        if ( $existing ) {
            wp_send_json_error( array( 'message' => __( 'You are already registered for this trip.', 'missionary-trips-planner' ) ) );
        }

        // Check max participants
        $max = get_post_meta( $trip_id, '_mtp_trip_max_participants', true );
        if ( $max && MTP_Database::count_trip_registrations( $trip_id ) >= (int) $max ) {
            wp_send_json_error( array( 'message' => __( 'This trip is full.', 'missionary-trips-planner' ) ) );
        }

        // If a group was selected, add user to that group
        $final_group_id = null;
        if ( $group_id ) {
            $group = MTP_Database::get_group( $group_id );
            if ( $group && (int) $group->trip_id === $trip_id ) {
                MTP_Database::add_group_member( $group_id, $user_id );
                $final_group_id = $group_id;
            }
        }

        // Register for trip
        MTP_Database::register_user_for_trip( $user_id, $trip_id, $final_group_id );

        wp_send_json_success( array(
            'message' => __( 'You have successfully joined this trip!', 'missionary-trips-planner' ),
        ) );
    }

    public static function ajax_leave_trip() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id = get_current_user_id();
        $trip_id = absint( $_POST['trip_id'] ?? 0 );

        if ( ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid trip.', 'missionary-trips-planner' ) ) );
        }

        // Check registration exists
        $existing = MTP_Database::get_user_registration( $user_id, $trip_id );
        if ( ! $existing ) {
            wp_send_json_error( array( 'message' => __( 'You are not registered for this trip.', 'missionary-trips-planner' ) ) );
        }

        // Remove from group if in one
        if ( $existing->group_id ) {
            MTP_Database::remove_group_member( $existing->group_id, $user_id );
        }

        // Delete registration
        MTP_Database::delete_user_registration( $user_id, $trip_id );

        wp_send_json_success( array(
            'message' => __( 'You have left this trip.', 'missionary-trips-planner' ),
        ) );
    }

    public static function ajax_leave_group() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id  = get_current_user_id();
        $group_id = absint( $_POST['group_id'] ?? 0 );

        if ( ! $group_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid group.', 'missionary-trips-planner' ) ) );
        }

        // Cannot leave if you are the leader
        $group = MTP_Database::get_group( $group_id );
        if ( $group && (int) $group->leader_user_id === $user_id ) {
            wp_send_json_error( array( 'message' => __( 'You cannot leave a group you lead. Transfer leadership first.', 'missionary-trips-planner' ) ) );
        }

        MTP_Database::remove_group_member( $group_id, $user_id );

        wp_send_json_success( array(
            'message' => __( 'You have left this group.', 'missionary-trips-planner' ),
        ) );
    }

    public static function render_trip_join( $atts ) {
        $atts = shortcode_atts( array(
            'id' => 0,
        ), $atts, 'mission_join_trip' );

        $trip_id = absint( $atts['id'] );
        if ( ! $trip_id ) {
            return '<p class="mtp-error">' . __( 'No trip specified.', 'missionary-trips-planner' ) . '</p>';
        }

        $trip = get_post( $trip_id );
        if ( ! $trip || 'mtp_trip' !== $trip->post_type ) {
            return '<p class="mtp-error">' . __( 'Trip not found.', 'missionary-trips-planner' ) . '</p>';
        }

        // Gather trip display data
        $thumbnail_url = get_the_post_thumbnail_url( $trip_id, 'large' );
        $trip_title    = $trip->post_title;
        $trip_excerpt  = $trip->post_excerpt ? $trip->post_excerpt : wp_trim_words( $trip->post_content, 30, '...' );
        $trip_cost     = get_post_meta( $trip_id, '_mtp_trip_cost', true );
        $trip_location = get_post_meta( $trip_id, '_mtp_trip_location', true );
        $trip_date     = get_post_meta( $trip_id, '_mtp_trip_date', true );

        // If not logged in, show register/login prompt with trip card
        if ( ! is_user_logged_in() ) {
            ob_start();
            $register_url = MTP_Auth::get_register_url();
            $login_url    = MTP_Auth::get_login_url();
            ?>
            <div class="mtp-join-prompt bg-surface-container-lowest rounded-3xl shadow-sm overflow-hidden max-w-lg mx-auto">
                <?php if ( $thumbnail_url ) : ?>
                    <div class="w-full h-56 overflow-hidden">
                        <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $trip_title ); ?>" class="w-full h-full object-cover" />
                    </div>
                <?php endif; ?>
                <div class="p-8 text-center">
                    <h3 class="text-2xl font-bold font-headline mb-2 text-primary"><?php echo esc_html( $trip_title ); ?></h3>
                    <?php if ( $trip_excerpt ) : ?>
                        <p class="text-on-surface-variant text-sm mb-4"><?php echo esc_html( $trip_excerpt ); ?></p>
                    <?php endif; ?>
                    <div class="flex items-center justify-center gap-4 mb-6 flex-wrap">
                        <?php if ( $trip_location ) : ?>
                            <span class="flex items-center gap-1 text-xs text-on-surface-variant">
                                <span class="material-symbols-outlined text-sm">location_on</span>
                                <?php echo esc_html( $trip_location ); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ( $trip_date ) : ?>
                            <span class="flex items-center gap-1 text-xs text-on-surface-variant">
                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                <?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $trip_date ) ) ); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ( $trip_cost ) : ?>
                            <span class="flex items-center gap-1 text-xs text-on-surface-variant">
                                <span class="material-symbols-outlined text-sm">payments</span>
                                $<?php echo esc_html( number_format( (float) $trip_cost, 2 ) ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="text-on-surface-variant text-xs mb-6"><?php esc_html_e( 'Create an account or log in to join this mission trip.', 'missionary-trips-planner' ); ?></p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="<?php echo esc_url( add_query_arg( 'trip_id', $trip_id, $register_url ) ); ?>"
                           class="px-8 py-3 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-all">
                            <?php esc_html_e( 'Register & Join', 'missionary-trips-planner' ); ?>
                        </a>
                        <a href="<?php echo esc_url( $login_url ); ?>"
                           class="px-8 py-3 rounded-xl bg-surface-container-highest text-on-surface font-bold text-sm hover:bg-surface-container-high transition-all">
                            <?php esc_html_e( 'Log In', 'missionary-trips-planner' ); ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        $user_id = get_current_user_id();
        $registration = MTP_Database::get_user_registration( $user_id, $trip_id );

        // Already registered — show trip card with "already joined" state
        if ( $registration ) {
            $dashboard_url = MTP_Auth::get_dashboard_url();
            ob_start();
            ?>
            <div class="mtp-already-joined bg-surface-container-lowest rounded-3xl shadow-sm overflow-hidden max-w-lg mx-auto">
                <?php if ( $thumbnail_url ) : ?>
                    <div class="w-full h-56 overflow-hidden">
                        <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $trip_title ); ?>" class="w-full h-full object-cover" />
                    </div>
                <?php endif; ?>
                <div class="p-8 text-center">
                    <span class="material-symbols-outlined text-5xl text-green-500 mb-4">check_circle</span>
                    <h3 class="text-xl font-bold font-headline mb-2 text-primary"><?php echo esc_html( $trip_title ); ?></h3>
                    <?php if ( $trip_excerpt ) : ?>
                        <p class="text-on-surface-variant text-sm mb-4"><?php echo esc_html( $trip_excerpt ); ?></p>
                    <?php endif; ?>
                    <p class="text-on-surface-variant text-sm mb-6"><?php esc_html_e( 'You are already registered for this trip.', 'missionary-trips-planner' ); ?></p>
                    <a href="<?php echo esc_url( $dashboard_url ); ?>" class="px-8 py-3 rounded-xl bg-primary-container text-white font-bold text-sm inline-block hover:scale-[1.02] active:scale-95 transition-all">
                        <?php esc_html_e( 'Go to Dashboard', 'missionary-trips-planner' ); ?>
                    </a>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }

        // Show trip join form with group selection
        ob_start();
        $groups = MTP_Database::get_trip_groups( $trip_id );
        include MTP_PLUGIN_DIR . 'templates/trip-join.php';
        return ob_get_clean();
    }

    public static function ajax_join_trip() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id      = get_current_user_id();
        $trip_id      = absint( $_POST['trip_id'] ?? 0 );
        $group_action = sanitize_text_field( $_POST['group_action'] ?? '' );
        $group_id     = absint( $_POST['group_id'] ?? 0 );
        $group_name   = sanitize_text_field( $_POST['group_name'] ?? '' );

        // Personal info fields
        $first_name = sanitize_text_field( $_POST['first_name'] ?? '' );
        $last_name  = sanitize_text_field( $_POST['last_name'] ?? '' );
        $email      = sanitize_email( $_POST['email'] ?? '' );
        $phone      = sanitize_text_field( $_POST['phone'] ?? '' );
        $address    = sanitize_text_field( $_POST['address'] ?? '' );
        $church     = sanitize_text_field( $_POST['church'] ?? '' );
        $bio        = sanitize_textarea_field( $_POST['bio'] ?? '' );

        if ( ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid trip.', 'missionary-trips-planner' ) ) );
        }

        // Validate required personal info
        if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $phone ) || empty( $address ) || empty( $church ) ) {
            wp_send_json_error( array( 'message' => __( 'Please fill in all required fields.', 'missionary-trips-planner' ) ) );
        }

        // Validate group selection
        if ( ! in_array( $group_action, array( 'join', 'create', 'none' ), true ) ) {
            wp_send_json_error( array( 'message' => __( 'Please choose a group option.', 'missionary-trips-planner' ) ) );
        }

        if ( 'join' === $group_action && ! $group_id ) {
            wp_send_json_error( array( 'message' => __( 'Please select a group to join.', 'missionary-trips-planner' ) ) );
        }

        if ( 'create' === $group_action && empty( $group_name ) ) {
            wp_send_json_error( array( 'message' => __( 'Please enter a name for your new group.', 'missionary-trips-planner' ) ) );
        }

        // Check max participants
        $max = get_post_meta( $trip_id, '_mtp_trip_max_participants', true );
        if ( $max && MTP_Database::count_trip_registrations( $trip_id ) >= (int) $max ) {
            wp_send_json_error( array( 'message' => __( 'This trip is full.', 'missionary-trips-planner' ) ) );
        }

        // Save personal info to user meta
        update_user_meta( $user_id, 'first_name', $first_name );
        update_user_meta( $user_id, 'last_name', $last_name );
        wp_update_user( array( 'ID' => $user_id, 'display_name' => $first_name . ' ' . $last_name ) );
        if ( $email !== wp_get_current_user()->user_email ) {
            wp_update_user( array( 'ID' => $user_id, 'user_email' => $email ) );
        }
        update_user_meta( $user_id, '_mtp_phone', $phone );
        update_user_meta( $user_id, '_mtp_address', $address );
        update_user_meta( $user_id, '_mtp_church', $church );
        update_user_meta( $user_id, '_mtp_bio', $bio );

        // Handle group
        $final_group_id = null;
        if ( 'create' === $group_action ) {
            $final_group_id = MTP_Database::create_group( $group_name, $trip_id, $user_id );
            if ( $final_group_id ) {
                MTP_Database::add_group_member( $final_group_id, $user_id );
                $user = new \WP_User( $user_id );
                $user->set_role( 'mtp_group_leader' );
            }
        } elseif ( 'join' === $group_action ) {
            $group = MTP_Database::get_group( $group_id );
            if ( $group && (int) $group->trip_id === $trip_id ) {
                MTP_Database::add_group_member( $group_id, $user_id );
                $final_group_id = $group_id;
            } else {
                wp_send_json_error( array( 'message' => __( 'Invalid group selection.', 'missionary-trips-planner' ) ) );
            }
        }
        // 'none' — no group, $final_group_id stays null

        // Register for trip
        MTP_Database::register_user_for_trip( $user_id, $trip_id, $final_group_id );

        $dashboard_url = MTP_Auth::get_dashboard_url();

        wp_send_json_success( array(
            'message'  => __( 'You have been registered for the trip!', 'missionary-trips-planner' ),
            'redirect' => $dashboard_url ? $dashboard_url : home_url(),
        ) );
    }

    public static function ajax_create_group() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id    = get_current_user_id();
        $trip_id    = absint( $_POST['trip_id'] ?? 0 );
        $group_name = sanitize_text_field( $_POST['group_name'] ?? '' );

        if ( ! $trip_id || empty( $group_name ) ) {
            wp_send_json_error( array( 'message' => __( 'Trip ID and group name are required.', 'missionary-trips-planner' ) ) );
        }

        $group_id = MTP_Database::create_group( $group_name, $trip_id, $user_id );
        if ( ! $group_id ) {
            wp_send_json_error( array( 'message' => __( 'Failed to create group.', 'missionary-trips-planner' ) ) );
        }

        MTP_Database::add_group_member( $group_id, $user_id );

        // Upgrade role
        $user = new WP_User( $user_id );
        $user->set_role( 'mtp_group_leader' );

        // Update registration with group
        global $wpdb;
        $wpdb->update(
            "{$wpdb->prefix}mtp_trip_registrations",
            array( 'group_id' => $group_id ),
            array( 'user_id' => $user_id, 'trip_id' => $trip_id ),
            array( '%d' ),
            array( '%d', '%d' )
        );

        wp_send_json_success( array(
            'message'  => __( 'Group created successfully!', 'missionary-trips-planner' ),
            'group_id' => $group_id,
        ) );
    }

    public static function ajax_join_group() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $user_id  = get_current_user_id();
        $group_id = absint( $_POST['group_id'] ?? 0 );

        if ( ! $group_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid group.', 'missionary-trips-planner' ) ) );
        }

        $group = MTP_Database::get_group( $group_id );
        if ( ! $group ) {
            wp_send_json_error( array( 'message' => __( 'Group not found.', 'missionary-trips-planner' ) ) );
        }

        MTP_Database::add_group_member( $group_id, $user_id );

        // Update registration
        global $wpdb;
        $wpdb->update(
            "{$wpdb->prefix}mtp_trip_registrations",
            array( 'group_id' => $group_id ),
            array( 'user_id' => $user_id, 'trip_id' => $group->trip_id ),
            array( '%d' ),
            array( '%d', '%d' )
        );

        wp_send_json_success( array( 'message' => __( 'Joined group successfully!', 'missionary-trips-planner' ) ) );
    }

    public static function ajax_remove_member() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in.', 'missionary-trips-planner' ) ) );
        }

        $current_user = get_current_user_id();
        $group_id     = absint( $_POST['group_id'] ?? 0 );
        $member_id    = absint( $_POST['member_id'] ?? 0 );

        if ( ! $group_id || ! $member_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid request.', 'missionary-trips-planner' ) ) );
        }

        // Only group leader or admin can remove members
        if ( ! MTP_Database::is_group_leader( $current_user, $group_id ) && ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'You do not have permission to remove members.', 'missionary-trips-planner' ) ) );
        }

        // Cannot remove yourself as leader
        $group = MTP_Database::get_group( $group_id );
        if ( $group && (int) $group->leader_user_id === $member_id ) {
            wp_send_json_error( array( 'message' => __( 'The group leader cannot be removed.', 'missionary-trips-planner' ) ) );
        }

        MTP_Database::remove_group_member( $group_id, $member_id );

        // Update registration to remove group association
        global $wpdb;
        $wpdb->update(
            "{$wpdb->prefix}mtp_trip_registrations",
            array( 'group_id' => null ),
            array( 'user_id' => $member_id, 'trip_id' => $group->trip_id ),
            array( '%d' ),
            array( '%d', '%d' )
        );

        wp_send_json_success( array( 'message' => __( 'Member removed from group.', 'missionary-trips-planner' ) ) );
    }

    /**
     * Helper: handle group creation/joining and return the final group ID.
     */
    private static function resolve_group( $group_action, $group_id, $group_name, $trip_id, $user_id ) {
        if ( 'create' === $group_action ) {
            if ( empty( $group_name ) ) {
                wp_send_json_error( array( 'message' => __( 'Please enter a name for your new group.', 'missionary-trips-planner' ) ) );
            }
            $new_group_id = MTP_Database::create_group( $group_name, $trip_id, $user_id );
            if ( $new_group_id ) {
                MTP_Database::add_group_member( $new_group_id, $user_id );
                $user = new \WP_User( $user_id );
                $user->set_role( 'mtp_group_leader' );
            }
            return $new_group_id;
        }

        if ( 'join' === $group_action ) {
            if ( ! $group_id ) {
                wp_send_json_error( array( 'message' => __( 'Please select a group to join.', 'missionary-trips-planner' ) ) );
            }
            $group = MTP_Database::get_group( $group_id );
            if ( ! $group || (int) $group->trip_id !== $trip_id ) {
                wp_send_json_error( array( 'message' => __( 'Invalid group selection.', 'missionary-trips-planner' ) ) );
            }
            MTP_Database::add_group_member( $group_id, $user_id );
            return $group_id;
        }

        // 'none' — join without a group
        if ( 'none' === $group_action ) {
            return null;
        }

        wp_send_json_error( array( 'message' => __( 'Please choose a group option.', 'missionary-trips-planner' ) ) );
    }

    /**
     * Guest: Register a new account + save personal info + join group + register for trip.
     */
    public static function ajax_register_and_join() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        $first_name   = sanitize_text_field( $_POST['first_name'] ?? '' );
        $last_name    = sanitize_text_field( $_POST['last_name'] ?? '' );
        $email        = sanitize_email( $_POST['email'] ?? '' );
        $password     = $_POST['password'] ?? '';
        $phone        = sanitize_text_field( $_POST['phone'] ?? '' );
        $address      = sanitize_text_field( $_POST['address'] ?? '' );
        $church       = sanitize_text_field( $_POST['church'] ?? '' );
        $bio          = sanitize_textarea_field( $_POST['bio'] ?? '' );
        $trip_id      = absint( $_POST['trip_id'] ?? 0 );
        $group_action = sanitize_text_field( $_POST['group_action'] ?? '' );
        $group_id     = absint( $_POST['group_id'] ?? 0 );
        $group_name   = sanitize_text_field( $_POST['group_name'] ?? '' );

        // Validate required fields
        if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $password ) ) {
            wp_send_json_error( array( 'message' => __( 'First name, last name, email, and password are required.', 'missionary-trips-planner' ) ) );
        }
        if ( empty( $phone ) || empty( $address ) || empty( $church ) ) {
            wp_send_json_error( array( 'message' => __( 'Phone, address, and church are required.', 'missionary-trips-planner' ) ) );
        }
        if ( strlen( $password ) < 6 ) {
            wp_send_json_error( array( 'message' => __( 'Password must be at least 6 characters.', 'missionary-trips-planner' ) ) );
        }
        if ( ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid trip.', 'missionary-trips-planner' ) ) );
        }
        if ( email_exists( $email ) ) {
            wp_send_json_error( array( 'message' => __( 'An account with this email already exists. Please use the Log In tab.', 'missionary-trips-planner' ) ) );
        }

        // Check trip capacity
        $max = get_post_meta( $trip_id, '_mtp_trip_max_participants', true );
        if ( $max && MTP_Database::count_trip_registrations( $trip_id ) >= (int) $max ) {
            wp_send_json_error( array( 'message' => __( 'This trip is full.', 'missionary-trips-planner' ) ) );
        }

        // Create username
        $username = sanitize_user( strtolower( $first_name . '.' . $last_name ) );
        $base     = $username;
        $i        = 1;
        while ( username_exists( $username ) ) {
            $username = $base . $i;
            $i++;
        }

        // Create user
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

        // Save personal info
        update_user_meta( $user_id, '_mtp_phone', $phone );
        update_user_meta( $user_id, '_mtp_address', $address );
        update_user_meta( $user_id, '_mtp_church', $church );
        update_user_meta( $user_id, '_mtp_bio', $bio );

        // Handle group
        $final_group_id = self::resolve_group( $group_action, $group_id, $group_name, $trip_id, $user_id );

        // Register for trip
        MTP_Database::register_user_for_trip( $user_id, $trip_id, $final_group_id );

        // Log in
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id, true );

        $dashboard_url = MTP_Auth::get_dashboard_url();

        wp_send_json_success( array(
            'message'  => __( 'Account created and trip joined!', 'missionary-trips-planner' ),
            'redirect' => $dashboard_url ? $dashboard_url : home_url(),
        ) );
    }

    /**
     * Guest: Log in an existing user + join group + register for trip.
     */
    public static function ajax_login_and_join() {
        check_ajax_referer( 'mtp_nonce', 'nonce' );

        $email        = sanitize_email( $_POST['email'] ?? '' );
        $password     = $_POST['password'] ?? '';
        $trip_id      = absint( $_POST['trip_id'] ?? 0 );
        $group_action = sanitize_text_field( $_POST['group_action'] ?? '' );
        $group_id     = absint( $_POST['group_id'] ?? 0 );
        $group_name   = sanitize_text_field( $_POST['group_name'] ?? '' );

        if ( empty( $email ) || empty( $password ) ) {
            wp_send_json_error( array( 'message' => __( 'Email and password are required.', 'missionary-trips-planner' ) ) );
        }
        if ( ! $trip_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid trip.', 'missionary-trips-planner' ) ) );
        }

        // Authenticate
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

        $user_id = $user->ID;

        // Check if already registered for this trip
        $existing = MTP_Database::get_user_registration( $user_id, $trip_id );
        if ( $existing ) {
            $dashboard_url = MTP_Auth::get_dashboard_url();
            wp_send_json_success( array(
                'message'  => __( 'You are already registered for this trip! Redirecting to dashboard...', 'missionary-trips-planner' ),
                'redirect' => $dashboard_url ? $dashboard_url : home_url(),
            ) );
        }

        // Check trip capacity
        $max = get_post_meta( $trip_id, '_mtp_trip_max_participants', true );
        if ( $max && MTP_Database::count_trip_registrations( $trip_id ) >= (int) $max ) {
            wp_send_json_error( array( 'message' => __( 'This trip is full.', 'missionary-trips-planner' ) ) );
        }

        // Handle group
        $final_group_id = self::resolve_group( $group_action, $group_id, $group_name, $trip_id, $user_id );

        // Register for trip
        MTP_Database::register_user_for_trip( $user_id, $trip_id, $final_group_id );

        $dashboard_url = MTP_Auth::get_dashboard_url();

        wp_send_json_success( array(
            'message'  => __( 'Logged in and trip joined!', 'missionary-trips-planner' ),
            'redirect' => $dashboard_url ? $dashboard_url : home_url(),
        ) );
    }
}
