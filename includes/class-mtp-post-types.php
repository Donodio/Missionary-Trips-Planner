<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Post_Types {

    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_post_types' ) );
        add_action( 'add_meta_boxes', array( __CLASS__, 'add_trip_meta_boxes' ) );
        add_action( 'save_post_mtp_trip', array( __CLASS__, 'save_trip_meta' ) );
        add_filter( 'manage_mtp_trip_posts_columns', array( __CLASS__, 'trip_columns' ) );
        add_action( 'manage_mtp_trip_posts_custom_column', array( __CLASS__, 'trip_column_content' ), 10, 2 );
        add_filter( 'single_template', array( __CLASS__, 'single_trip_template' ) );
        add_filter( 'the_content', array( __CLASS__, 'inject_trip_detail_content' ) );
    }

    /**
     * Use our plugin template for single mtp_trip posts.
     */
    public static function single_trip_template( $template ) {
        if ( is_singular( 'mtp_trip' ) ) {
            $plugin_template = MTP_PLUGIN_DIR . 'templates/single-mtp_trip.php';
            if ( file_exists( $plugin_template ) ) {
                return $plugin_template;
            }
        }
        return $template;
    }

    /**
     * Inject the trip detail layout when viewing a single mtp_trip
     * inside the theme's default template (fallback if single_template isn't used).
     */
    public static function inject_trip_detail_content( $content ) {
        if ( ! is_singular( 'mtp_trip' ) || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }
        // Remove this filter before including the template to prevent
        // infinite recursion when the template calls apply_filters('the_content').
        remove_filter( 'the_content', array( __CLASS__, 'inject_trip_detail_content' ) );

        ob_start();
        $trip_id = get_the_ID();
        include MTP_PLUGIN_DIR . 'templates/single-trip.php';
        $output = ob_get_clean();

        // Re-add the filter for any subsequent posts in the loop.
        add_filter( 'the_content', array( __CLASS__, 'inject_trip_detail_content' ) );

        return $output;
    }

    public static function register_post_types() {
        register_post_type( 'mtp_trip', array(
            'labels' => array(
                'name'               => __( 'Mission Trips', 'missionary-trips-planner' ),
                'singular_name'      => __( 'Mission Trip', 'missionary-trips-planner' ),
                'add_new'            => __( 'Add New Trip', 'missionary-trips-planner' ),
                'add_new_item'       => __( 'Add New Mission Trip', 'missionary-trips-planner' ),
                'edit_item'          => __( 'Edit Mission Trip', 'missionary-trips-planner' ),
                'new_item'           => __( 'New Mission Trip', 'missionary-trips-planner' ),
                'view_item'          => __( 'View Mission Trip', 'missionary-trips-planner' ),
                'search_items'       => __( 'Search Mission Trips', 'missionary-trips-planner' ),
                'not_found'          => __( 'No mission trips found', 'missionary-trips-planner' ),
                'not_found_in_trash' => __( 'No mission trips found in trash', 'missionary-trips-planner' ),
                'menu_name'          => __( 'Mission Trips', 'missionary-trips-planner' ),
            ),
            'public'       => true,
            'has_archive'  => true,
            'rewrite'      => array( 'slug' => 'mission-trips' ),
            'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'show_in_menu' => 'mtp-dashboard',
            'show_in_rest' => true,
        ) );
    }

    public static function add_trip_meta_boxes() {
        add_meta_box(
            'mtp_trip_details',
            __( 'Trip Details', 'missionary-trips-planner' ),
            array( __CLASS__, 'render_trip_meta_box' ),
            'mtp_trip',
            'normal',
            'high'
        );
    }

    public static function render_trip_meta_box( $post ) {
        wp_nonce_field( 'mtp_save_trip_meta', 'mtp_trip_meta_nonce' );

        $trip_date    = get_post_meta( $post->ID, '_mtp_trip_date', true );
        $trip_end     = get_post_meta( $post->ID, '_mtp_trip_end_date', true );
        $trip_cost    = get_post_meta( $post->ID, '_mtp_trip_cost', true );
        $trip_location = get_post_meta( $post->ID, '_mtp_trip_location', true );
        $trip_max     = get_post_meta( $post->ID, '_mtp_trip_max_participants', true );
        ?>
        <table class="form-table">
            <tr>
                <th><label for="mtp_trip_date"><?php esc_html_e( 'Departure Date', 'missionary-trips-planner' ); ?></label></th>
                <td><input type="date" id="mtp_trip_date" name="mtp_trip_date" value="<?php echo esc_attr( $trip_date ); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="mtp_trip_end_date"><?php esc_html_e( 'Return Date', 'missionary-trips-planner' ); ?></label></th>
                <td><input type="date" id="mtp_trip_end_date" name="mtp_trip_end_date" value="<?php echo esc_attr( $trip_end ); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="mtp_trip_cost"><?php esc_html_e( 'Cost Per Person ($)', 'missionary-trips-planner' ); ?></label></th>
                <td><input type="number" id="mtp_trip_cost" name="mtp_trip_cost" value="<?php echo esc_attr( $trip_cost ); ?>" class="regular-text" step="0.01" min="0" /></td>
            </tr>
            <tr>
                <th><label for="mtp_trip_location"><?php esc_html_e( 'Location', 'missionary-trips-planner' ); ?></label></th>
                <td><input type="text" id="mtp_trip_location" name="mtp_trip_location" value="<?php echo esc_attr( $trip_location ); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="mtp_trip_max_participants"><?php esc_html_e( 'Max Participants', 'missionary-trips-planner' ); ?></label></th>
                <td><input type="number" id="mtp_trip_max_participants" name="mtp_trip_max_participants" value="<?php echo esc_attr( $trip_max ); ?>" class="regular-text" min="0" /></td>
            </tr>
        </table>
        <?php
    }

    public static function save_trip_meta( $post_id ) {
        if ( ! isset( $_POST['mtp_trip_meta_nonce'] ) || ! wp_verify_nonce( $_POST['mtp_trip_meta_nonce'], 'mtp_save_trip_meta' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $fields = array(
            'mtp_trip_date'             => 'sanitize_text_field',
            'mtp_trip_end_date'         => 'sanitize_text_field',
            'mtp_trip_cost'             => 'floatval',
            'mtp_trip_location'         => 'sanitize_text_field',
            'mtp_trip_max_participants' => 'absint',
        );

        foreach ( $fields as $field => $sanitize ) {
            if ( isset( $_POST[ $field ] ) ) {
                update_post_meta( $post_id, '_' . $field, $sanitize( $_POST[ $field ] ) );
            }
        }
    }

    public static function trip_columns( $columns ) {
        $new = array();
        foreach ( $columns as $key => $val ) {
            if ( 'cb' === $key ) {
                $new[ $key ] = $val;
                $new['trip_id'] = __( 'Trip ID', 'missionary-trips-planner' );
                continue;
            }
            $new[ $key ] = $val;
            if ( 'title' === $key ) {
                $new['trip_shortcode'] = __( 'Shortcode', 'missionary-trips-planner' );
                $new['trip_location']  = __( 'Location', 'missionary-trips-planner' );
                $new['trip_date']      = __( 'Departure', 'missionary-trips-planner' );
                $new['trip_cost']      = __( 'Cost', 'missionary-trips-planner' );
                $new['trip_registered'] = __( 'Registered', 'missionary-trips-planner' );
            }
        }
        return $new;
    }

    public static function trip_column_content( $column, $post_id ) {
        switch ( $column ) {
            case 'trip_id':
                echo '<code style="background:#f0f0f1;padding:2px 8px;border-radius:4px;font-weight:600;">' . esc_html( $post_id ) . '</code>';
                break;
            case 'trip_shortcode':
                echo '<code style="background:#f0f0f1;padding:2px 8px;border-radius:4px;font-size:12px;cursor:pointer;" onclick="navigator.clipboard.writeText(this.textContent)" title="Click to copy">[mission_join_trip id=&quot;' . esc_attr( $post_id ) . '&quot;]</code>';
                break;
            case 'trip_location':
                echo esc_html( get_post_meta( $post_id, '_mtp_trip_location', true ) );
                break;
            case 'trip_date':
                $date = get_post_meta( $post_id, '_mtp_trip_date', true );
                echo $date ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ) : '—';
                break;
            case 'trip_cost':
                $cost = get_post_meta( $post_id, '_mtp_trip_cost', true );
                echo $cost ? '$' . esc_html( number_format( (float) $cost, 2 ) ) : '—';
                break;
            case 'trip_registered':
                echo esc_html( MTP_Database::count_trip_registrations( $post_id ) );
                break;
        }
    }
}
