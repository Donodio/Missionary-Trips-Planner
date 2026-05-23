<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Elementor Mission Auth Button Widget.
 *
 * Logged-out: renders Log In + Sign Up buttons.
 * Logged-in: renders avatar pill with dropdown menu.
 *
 * Designed for Elementor Pro Theme Builder headers but works anywhere.
 */
class MTP_Elementor_Auth_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'mtp_auth_button';
    }

    public function get_title() {
        return esc_html__( 'Mission Auth Button', 'missionary-trips-planner' );
    }

    public function get_icon() {
        return 'eicon-lock-user';
    }

    public function get_categories() {
        return array( 'general', 'theme-elements' );
    }

    public function get_keywords() {
        return array( 'login', 'signup', 'register', 'auth', 'profile', 'account', 'mission' );
    }

    /* ═══════════════════════════════════════════════
     *  CONTROLS
     * ═══════════════════════════════════════════════ */
    protected function register_controls() {

        /* ── Content ── */
        $this->start_controls_section( 'section_content', array(
            'label' => esc_html__( 'Content', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'login_text', array(
            'label'   => esc_html__( 'Log In Text', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => esc_html__( 'Log In', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'signup_text', array(
            'label'   => esc_html__( 'Sign Up Text', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => esc_html__( 'Sign Up', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'show_signup_icon', array(
            'label'     => esc_html__( 'Show Sign Up Icon', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'show_name', array(
            'label'     => esc_html__( 'Show User Name (Logged In)', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->end_controls_section();

        /* ── Style: Logged-Out Buttons ── */
        $this->start_controls_section( 'section_style_logged_out', array(
            'label' => esc_html__( 'Logged-Out Buttons', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'login_text_color', array(
            'label'     => esc_html__( 'Log In Text Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#191c1d',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-auth-login' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'login_border_color', array(
            'label'     => esc_html__( 'Log In Border Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#e1e3e4',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-auth-login' => 'border-color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'signup_bg_color', array(
            'label'     => esc_html__( 'Sign Up Background', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#001c40',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-auth-signup' => 'background-color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'signup_text_color', array(
            'label'     => esc_html__( 'Sign Up Text Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-auth-signup' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_responsive_control( 'button_gap', array(
            'label'      => esc_html__( 'Gap Between Buttons', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
            'default'    => array( 'size' => 8, 'unit' => 'px' ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-auth-wrap' => 'gap: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        /* ── Style: Logged-In Avatar ── */
        $this->start_controls_section( 'section_style_logged_in', array(
            'label' => esc_html__( 'Logged-In Avatar', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'avatar_bg_color', array(
            'label'     => esc_html__( 'Avatar Background', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#001c40',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-auth-avatar' => 'background-color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'pill_border_color', array(
            'label'     => esc_html__( 'Pill Border Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#e1e3e4',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-auth-toggle' => 'border-color: {{VALUE}};',
            ),
        ) );

        $this->end_controls_section();
    }

    /* ═══════════════════════════════════════════════
     *  RENDER
     * ═══════════════════════════════════════════════ */
    protected function render() {
        $s = $this->get_settings_for_display();

        if ( is_user_logged_in() ) {
            $this->render_logged_in( $s );
        } else {
            $this->render_logged_out( $s );
        }

        $this->render_inline_script();
    }

    private function render_logged_out( $s ) {
        $login_url    = MTP_Auth::get_login_url();
        $register_url = MTP_Auth::get_register_url();
        $login_text   = ! empty( $s['login_text'] ) ? $s['login_text'] : __( 'Log In', 'missionary-trips-planner' );
        $signup_text  = ! empty( $s['signup_text'] ) ? $s['signup_text'] : __( 'Sign Up', 'missionary-trips-planner' );
        ?>
        <div class="mtp-ew-auth-wrap" style="display:inline-flex;align-items:center;font-family:Inter,system-ui,sans-serif;">
            <a href="<?php echo esc_url( $login_url ); ?>" class="mtp-ew-auth-login" style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:999px;border:1px solid;background:transparent;text-decoration:none;font-size:13px;font-weight:600;transition:all 0.2s;line-height:1;">
                <?php echo esc_html( $login_text ); ?>
            </a>
            <a href="<?php echo esc_url( $register_url ); ?>" class="mtp-ew-auth-signup" style="display:inline-flex;align-items:center;gap:6px;padding:8px 20px;border-radius:999px;border:none;text-decoration:none;font-size:13px;font-weight:700;transition:all 0.2s;box-shadow:0 2px 8px rgba(0,28,64,0.15);line-height:1;">
                <?php if ( 'yes' === $s['show_signup_icon'] ) : ?>
                    <span class="material-symbols-outlined" style="font-size:16px;">person_add</span>
                <?php endif; ?>
                <?php echo esc_html( $signup_text ); ?>
            </a>
        </div>
        <?php
    }

    private function render_logged_in( $s ) {
        $user          = wp_get_current_user();
        $user_display  = $user->display_name;
        $first         = $user->first_name ?: $user_display;
        $user_initials = strtoupper( mb_substr( $first, 0, 1 ) . mb_substr( $user->last_name ?: '', 0, 1 ) );
        $avatar_url    = get_avatar_url( $user->ID, array( 'size' => 64 ) );
        $dashboard_url = MTP_Auth::get_dashboard_url();
        $logout_url    = wp_logout_url( home_url() );
        $show_name     = 'yes' === $s['show_name'];
        ?>
        <div class="mtp-ew-auth-wrap" style="position:relative;display:inline-block;font-family:Inter,system-ui,sans-serif;line-height:1.4;">
            <button type="button" class="mtp-ew-auth-toggle mtp-hb-toggle" style="display:inline-flex;align-items:center;gap:8px;padding:6px <?php echo $show_name ? '14px' : '6px'; ?> 6px 6px;border-radius:999px;border:1px solid;background:#fff;cursor:pointer;transition:all 0.2s;font-size:13px;font-weight:600;color:#191c1d;line-height:1;" aria-expanded="false" aria-haspopup="true">
                <span class="mtp-ew-auth-avatar" style="width:32px;height:32px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;">
                    <?php if ( $avatar_url ) : ?>
                        <img src="<?php echo esc_url( $avatar_url ); ?>" alt="" style="width:100%;height:100%;object-fit:cover;" />
                    <?php else : ?>
                        <?php echo esc_html( $user_initials ); ?>
                    <?php endif; ?>
                </span>
                <?php if ( $show_name ) : ?>
                    <span class="mtp-hb-name" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $first ); ?></span>
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" style="flex-shrink:0;opacity:0.5;"><path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?php endif; ?>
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
    }

    private function render_inline_script() {
        static $done = false;
        if ( $done ) {
            return;
        }
        $done = true;
        ?>
        <style>
            .mtp-hb-toggle:hover{background:#f3f4f5!important}
            .mtp-hb-toggle[aria-expanded="true"]{background:#f3f4f5!important;box-shadow:0 0 0 2px rgba(0,28,64,0.08)}
            @media(max-width:480px){
                .mtp-hb-name{display:none!important}
                .mtp-hb-toggle{padding:4px!important;border-radius:50%!important}
                .mtp-hb-toggle svg{display:none!important}
                .mtp-hb-dropdown{position:fixed!important;left:8px!important;right:8px!important;top:auto!important;bottom:8px!important;min-width:auto!important;border-radius:20px!important;box-shadow:0 -10px 60px -10px rgba(0,0,0,0.2),0 0 0 1px rgba(0,0,0,0.04)!important}
            }
        </style>
        <script>
        (function(){
            function initMtpAuthToggle(){
                document.addEventListener('click',function(e){
                    var toggle=e.target.closest('.mtp-hb-toggle');
                    if(toggle){
                        e.stopPropagation();
                        var dd=toggle.parentElement.querySelector('.mtp-hb-dropdown');
                        if(!dd)return;
                        var open=dd.style.display!=='none';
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
            if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',initMtpAuthToggle);}
            else{initMtpAuthToggle();}
        })();
        </script>
        <?php
    }
}
