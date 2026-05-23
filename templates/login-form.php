<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Login form template — Sacred Canvas Design
 * Matches Stitch "Login" screen (56ce58fb7df14bd7b0c370b3d7861852)
 */
?>
<div class="mtp-auth-wrap bg-surface font-body text-on-surface antialiased">
    <div class="min-h-[80vh] flex items-center justify-center px-4 sm:px-6 py-8 sm:py-16">
        <div class="w-full max-w-md">

            <!-- Logo & Heading -->
            <div class="text-center mb-10">
                <div class="w-16 h-16 rounded-2xl bg-primary-container flex items-center justify-center mx-auto mb-6 shadow-xl shadow-primary-container/20">
                    <span class="material-symbols-outlined text-3xl text-white">flight_takeoff</span>
                </div>
                <h1 class="text-3xl font-black font-headline tracking-tight text-primary"><?php esc_html_e( 'Sacred Canvas', 'missionary-trips-planner' ); ?></h1>
                <p class="text-sm text-on-surface-variant mt-2"><?php esc_html_e( 'Enter the mission portal', 'missionary-trips-planner' ); ?></p>
            </div>

            <!-- Login Card -->
            <div class="bg-surface-container-lowest rounded-2xl sm:rounded-3xl p-5 sm:p-8 md:p-10 shadow-sm">

                <div id="mtp-login-messages" class="hidden mb-6 p-4 rounded-xl text-sm font-medium"></div>

                <form id="mtp-login-form" class="space-y-5">
                    <input type="hidden" name="action" value="mtp_login" />
                    <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />

                    <div>
                        <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mtp-login-email">
                            <?php esc_html_e( 'Email Address', 'missionary-trips-planner' ); ?>
                        </label>
                        <input type="email" id="mtp-login-email" name="email" required placeholder="you@example.com"
                               class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest" for="mtp-login-password">
                                <?php esc_html_e( 'Password', 'missionary-trips-planner' ); ?>
                            </label>
                            <a href="#" class="text-[10px] font-bold text-primary-container hover:underline"><?php esc_html_e( 'Forgot Password?', 'missionary-trips-planner' ); ?></a>
                        </div>
                        <input type="password" id="mtp-login-password" name="password" required placeholder="••••••••"
                               class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                    </div>

                    <button type="submit" id="mtp-login-btn"
                            class="w-full py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95 mt-2">
                        <?php esc_html_e( 'Sign In', 'missionary-trips-planner' ); ?>
                    </button>
                </form>

                <p class="text-center text-xs text-on-surface-variant mt-8">
                    <?php esc_html_e( "Don't have an account?", 'missionary-trips-planner' ); ?>
                    <a href="<?php echo esc_url( MTP_Auth::get_register_url() ); ?>" class="font-bold text-secondary hover:underline">
                        <?php esc_html_e( 'Register Now', 'missionary-trips-planner' ); ?>
                    </a>
                </p>
            </div>

            <!-- Footer Links -->
            <div class="flex items-center justify-center gap-6 mt-8">
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Privacy Policy', 'missionary-trips-planner' ); ?></a>
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Terms of Service', 'missionary-trips-planner' ); ?></a>
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Support', 'missionary-trips-planner' ); ?></a>
            </div>
            <p class="text-center text-[10px] text-outline mt-4">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Sacred Canvas Missions. All rights reserved.', 'missionary-trips-planner' ); ?></p>

        </div>
    </div>
</div>
