<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Shortcodes {

    private static $header_button_rendered = false;

    public static function init() {
        add_shortcode( 'mission_register', array( 'MTP_Auth', 'render_register_form' ) );
        add_shortcode( 'mission_login', array( 'MTP_Auth', 'render_login_form' ) );
        add_shortcode( 'mission_dashboard', array( 'MTP_Dashboard', 'render' ) );
        add_shortcode( 'mission_trip_dashboard', array( 'MTP_Dashboard', 'render' ) );
        add_shortcode( 'mission_join_trip', array( 'MTP_Groups', 'render_trip_join' ) );
        add_shortcode( 'mission_trips_grid', array( __CLASS__, 'render_trips_grid' ) );
        add_shortcode( 'mission_trip_details', array( __CLASS__, 'render_trip_details' ) );
        add_shortcode( 'mtp_header_button', array( __CLASS__, 'render_header_button' ) );

        // Enable shortcodes in menu items
        add_filter( 'wp_nav_menu_items', array( __CLASS__, 'process_menu_shortcodes' ), 10, 2 );
    }

    /**
     * Process shortcodes in menu items.
     */
    public static function process_menu_shortcodes( $items, $args ) {
        return do_shortcode( $items );
    }

    /**
     * Render header login/profile button.
     *
     * Logged-out  → "Log In" + "Sign Up" buttons.
     * Logged-in   → avatar pill with dropdown (Dashboard, My Trips, My Groups, Admin, Log Out).
     *
     * Fully self-contained: inline styles + inline JS so it works inside
     * Elementor Shortcode widget, theme headers, menus, or any context.
     *
     * Usage: [mtp_header_button]
     */
    public static function render_header_button( $atts ) {
        $atts = shortcode_atts( array(
            'style' => 'default',
        ), $atts, 'mtp_header_button' );

        $uid = 'mtp-hb-' . wp_unique_id();

        ob_start();

        if ( is_user_logged_in() ) {
            $user          = wp_get_current_user();
            $user_display  = $user->display_name;
            $first         = $user->first_name ?: $user_display;
            $user_initials = strtoupper( mb_substr( $first, 0, 1 ) . mb_substr( $user->last_name ?: '', 0, 1 ) );
            $avatar_url    = get_avatar_url( $user->ID, array( 'size' => 64 ) );
            $dashboard_url = MTP_Auth::get_dashboard_url();
            $logout_url    = wp_logout_url( home_url() );
            ?>
            <div id="<?php echo esc_attr( $uid ); ?>" class="mtp-header-btn-wrap" style="position:relative;display:inline-block;font-family:Inter,system-ui,sans-serif;line-height:1.4;">
                <button type="button" class="mtp-hb-toggle" style="display:inline-flex;align-items:center;justify-content:center;padding:0;border-radius:50%;border:1px solid #e1e3e4;background:#fff;cursor:pointer;transition:all 0.2s;line-height:1;width:40px;height:40px;" aria-expanded="false" aria-haspopup="true">
                    <span style="width:32px;height:32px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#001c40;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;">
                        <?php if ( $avatar_url ) : ?>
                            <img src="<?php echo esc_url( $avatar_url ); ?>" alt="" style="width:100%;height:100%;object-fit:cover;" />
                        <?php else : ?>
                            <?php echo esc_html( $user_initials ); ?>
                        <?php endif; ?>
                    </span>
                </button>

                <div class="mtp-hb-dropdown" style="display:none;position:absolute;right:0;top:calc(100% + 6px);min-width:220px;background:#fff;border-radius:16px;box-shadow:0 10px 40px -10px rgba(0,0,0,0.15),0 0 0 1px rgba(0,0,0,0.04);padding:8px;z-index:99999;font-size:13px;">
                    <div style="padding:12px 14px 10px;border-bottom:1px solid #f0f1f2;margin-bottom:4px;">
                        <p style="font-weight:700;color:#191c1d;margin:0 0 2px;font-size:13px;"><?php echo esc_html( $user_display ); ?></p>
                        <p style="color:#74777f;margin:0;font-size:11px;"><?php echo esc_html( $user->user_email ); ?></p>
                    </div>

                    <?php if ( $dashboard_url ) : ?>
                    <a href="<?php echo esc_url( $dashboard_url ); ?>" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#191c1d;text-decoration:none;font-weight:500;transition:background 0.15s;" onmouseover="this.style.background='#f3f4f5'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;color:#44474e;">dashboard</span>
                        <?php esc_html_e( 'Dashboard', 'missionary-trips-planner' ); ?>
                    </a>
                    <a href="<?php echo esc_url( $dashboard_url ); ?>#mtp-my-trips-groups" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#191c1d;text-decoration:none;font-weight:500;transition:background 0.15s;" onmouseover="this.style.background='#f3f4f5'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;color:#44474e;">luggage</span>
                        <?php esc_html_e( 'My Trips', 'missionary-trips-planner' ); ?>
                    </a>
                    <a href="<?php echo esc_url( $dashboard_url ); ?>#mtp-my-trips-groups" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#191c1d;text-decoration:none;font-weight:500;transition:background 0.15s;" onmouseover="this.style.background='#f3f4f5'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;color:#44474e;">groups</span>
                        <?php esc_html_e( 'My Groups', 'missionary-trips-planner' ); ?>
                    </a>
                    <?php endif; ?>

                    <?php if ( current_user_can( 'manage_options' ) ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=mtp-dashboard' ) ); ?>" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#191c1d;text-decoration:none;font-weight:500;transition:background 0.15s;" onmouseover="this.style.background='#f3f4f5'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;color:#44474e;">admin_panel_settings</span>
                        <?php esc_html_e( 'Admin Panel', 'missionary-trips-planner' ); ?>
                    </a>
                    <?php endif; ?>

                    <div style="border-top:1px solid #f0f1f2;margin:4px 0;"></div>

                    <a href="<?php echo esc_url( $logout_url ); ?>" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#ba1a1a;text-decoration:none;font-weight:600;transition:background 0.15s;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;">logout</span>
                        <?php esc_html_e( 'Log Out', 'missionary-trips-planner' ); ?>
                    </a>
                </div>
            </div>
            <?php
        } else {
            $login_url    = MTP_Auth::get_login_url();
            $register_url = MTP_Auth::get_register_url();
            ?>
            <div id="<?php echo esc_attr( $uid ); ?>" class="mtp-header-btn-wrap" style="position:relative;display:inline-block;font-family:Inter,system-ui,sans-serif;line-height:1.4;">
                <button type="button" class="mtp-hb-toggle" style="display:inline-flex;align-items:center;justify-content:center;padding:0;border-radius:50%;border:1px solid #e1e3e4;background:#fff;cursor:pointer;transition:all 0.2s;line-height:1;width:40px;height:40px;" aria-expanded="false" aria-haspopup="true">
                    <span style="width:32px;height:32px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#74777f;color:#fff;font-size:16px;font-weight:500;flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </span>
                </button>

                <div class="mtp-hb-dropdown" style="display:none;position:absolute;right:0;top:calc(100% + 6px);min-width:180px;background:#fff;border-radius:16px;box-shadow:0 10px 40px -10px rgba(0,0,0,0.15),0 0 0 1px rgba(0,0,0,0.04);padding:8px;z-index:99999;font-size:13px;">
                    <a href="<?php echo esc_url( $register_url ); ?>" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#191c1d;text-decoration:none;font-weight:500;transition:background 0.15s;" onmouseover="this.style.background='#f3f4f5'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;color:#44474e;">person_add</span>
                        <?php esc_html_e( 'Sign Up', 'missionary-trips-planner' ); ?>
                    </a>
                    <a href="<?php echo esc_url( $login_url ); ?>" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:#191c1d;text-decoration:none;font-weight:500;transition:background 0.15s;" onmouseover="this.style.background='#f3f4f5'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:18px;color:#44474e;">login</span>
                        <?php esc_html_e( 'Log In', 'missionary-trips-planner' ); ?>
                    </a>
                </div>
            </div>
            <?php
        }

        // Self-contained inline JS — only output once per page load
        if ( ! self::$header_button_rendered ) {
            self::$header_button_rendered = true;
            ?>
            <style>
                @media(max-width:480px){
                    .mtp-hb-name{display:none!important}
                    .mtp-hb-toggle{padding:4px!important;border-radius:50%!important}
                    .mtp-hb-toggle svg{display:none!important}
                    .mtp-hb-dropdown{position:fixed!important;left:8px!important;right:8px!important;top:auto!important;bottom:8px!important;min-width:auto!important;border-radius:20px!important;box-shadow:0 -10px 60px -10px rgba(0,0,0,0.2),0 0 0 1px rgba(0,0,0,0.04)!important}
                }
                .mtp-hb-toggle:hover{background:#f3f4f5!important}
                .mtp-hb-toggle[aria-expanded="true"]{background:#f3f4f5!important;box-shadow:0 0 0 2px rgba(0,28,64,0.08)}
            </style>
            <script>
            (function(){
                function initMtpHeaderButtons(){
                    document.addEventListener('click',function(e){
                        var toggle=e.target.closest('.mtp-hb-toggle');
                        if(toggle){
                            e.stopPropagation();
                            var dd=toggle.parentElement.querySelector('.mtp-hb-dropdown');
                            if(!dd)return;
                            var open=dd.style.display!=='none';
                            // close all
                            document.querySelectorAll('.mtp-hb-dropdown').forEach(function(d){d.style.display='none';});
                            document.querySelectorAll('.mtp-hb-toggle').forEach(function(t){t.setAttribute('aria-expanded','false');});
                            if(!open){dd.style.display='block';toggle.setAttribute('aria-expanded','true');}
                            return;
                        }
                        if(!e.target.closest('.mtp-hb-dropdown')){
                            document.querySelectorAll('.mtp-hb-dropdown').forEach(function(d){d.style.display='none';});
                            document.querySelectorAll('.mtp-hb-toggle').forEach(function(t){t.setAttribute('aria-expanded','false');});
                        }
                    });
                    document.addEventListener('keydown',function(e){
                        if(e.key==='Escape'){
                            document.querySelectorAll('.mtp-hb-dropdown').forEach(function(d){d.style.display='none';});
                            document.querySelectorAll('.mtp-hb-toggle').forEach(function(t){t.setAttribute('aria-expanded','false');});
                        }
                    });
                }
                if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',initMtpHeaderButtons);}
                else{initMtpHeaderButtons();}
            })();
            </script>
            <?php
        }

        return ob_get_clean();
    }

    /**
     * Render trips grid for homepage.
     * Usage: [mission_trips_grid]
     */
    public static function render_trips_grid( $atts ) {
        $atts = shortcode_atts( array(
            'count'   => -1,
            'columns' => 3,
        ), $atts, 'mission_trips_grid' );

        ob_start();
        include MTP_PLUGIN_DIR . 'templates/trips-grid.php';
        return ob_get_clean();
    }

    /**
     * Render single trip detail page via shortcode.
     * Usage: [mission_trip_details id="158"]
     */
    public static function render_trip_details( $atts ) {
        $atts = shortcode_atts( array( 'id' => 0 ), $atts, 'mission_trip_details' );
        $trip_id = absint( $atts['id'] );
        if ( ! $trip_id ) {
            return '<p class="mtp-error">' . esc_html__( 'No trip specified.', 'missionary-trips-planner' ) . '</p>';
        }
        $trip = get_post( $trip_id );
        if ( ! $trip || 'mtp_trip' !== $trip->post_type ) {
            return '<p class="mtp-error">' . esc_html__( 'Trip not found.', 'missionary-trips-planner' ) . '</p>';
        }
        ob_start();
        include MTP_PLUGIN_DIR . 'templates/single-trip.php';
        return ob_get_clean();
    }
}
