<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Registration form template — Sacred Canvas Design
 * Matches Stitch "Registration Flow" screen (59c0ddbb0b15488aaf1db347e4dd3f39)
 */
$trip_id = isset( $_GET['trip_id'] ) ? absint( $_GET['trip_id'] ) : 0;
$trip    = $trip_id ? get_post( $trip_id ) : null;

$trips = get_posts( array(
    'post_type'   => 'mtp_trip',
    'numberposts' => -1,
    'post_status' => 'publish',
    'orderby'     => 'meta_value',
    'meta_key'    => '_mtp_trip_date',
    'order'       => 'ASC',
) );
?>
<div class="mtp-auth-wrap bg-surface font-body text-on-surface antialiased">
    <div class="min-h-[80vh] py-8 sm:py-16 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-12">

                <!-- Left Column: Inspiration -->
                <div class="lg:col-span-2 flex flex-col justify-center">
                    <div class="mb-8">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-secondary mb-4"><?php esc_html_e( 'Sacred Canvas Missions', 'missionary-trips-planner' ); ?></p>
                        <h1 class="text-4xl md:text-5xl font-black font-headline tracking-tight text-primary leading-tight mb-4">
                            <?php esc_html_e( 'Begin Your Journey.', 'missionary-trips-planner' ); ?>
                        </h1>
                        <p class="text-on-surface-variant leading-relaxed">
                            <?php esc_html_e( 'Join a global community of modern missionaries. Every detail you provide helps us prepare for your impact on the field.', 'missionary-trips-planner' ); ?>
                        </p>
                    </div>

                    <!-- Testimonial Card -->
                    <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hidden lg:block">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center">
                                <span class="text-xs font-bold text-white">DC</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-on-surface"><?php esc_html_e( 'David Chen', 'missionary-trips-planner' ); ?></p>
                                <p class="text-[10px] text-on-surface-variant"><?php esc_html_e( 'Kenya Lead 2024', 'missionary-trips-planner' ); ?></p>
                            </div>
                        </div>
                        <p class="text-sm text-on-surface-variant italic leading-relaxed">
                            <?php esc_html_e( '"This is the start of something beautiful. We\'re here to support you every step of the way."', 'missionary-trips-planner' ); ?>
                        </p>
                    </div>
                </div>

                <!-- Right Column: Registration Form -->
                <div class="lg:col-span-3">
                    <div class="bg-surface-container-lowest rounded-2xl sm:rounded-3xl p-5 sm:p-8 md:p-10 shadow-sm">
                        
                        <!-- Section Header -->
                        <div class="mb-8">
                            <h2 class="text-xl font-bold font-headline text-primary mb-1"><?php esc_html_e( 'Personal Information', 'missionary-trips-planner' ); ?></h2>
                            <p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Tell us who you are. This information will be used for your official credentials.', 'missionary-trips-planner' ); ?></p>
                        </div>

                        <div id="mtp-register-messages" class="hidden mb-6 p-4 rounded-xl text-sm font-medium"></div>

                        <form id="mtp-register-form" class="space-y-5">
                            <input type="hidden" name="action" value="mtp_register" />
                            <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mtp-first-name">
                                        <?php esc_html_e( 'First Name', 'missionary-trips-planner' ); ?>
                                    </label>
                                    <input type="text" id="mtp-first-name" name="first_name" required placeholder="John"
                                           class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mtp-last-name">
                                        <?php esc_html_e( 'Last Name', 'missionary-trips-planner' ); ?>
                                    </label>
                                    <input type="text" id="mtp-last-name" name="last_name" required placeholder="Doe"
                                           class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mtp-email">
                                    <?php esc_html_e( 'Email Address', 'missionary-trips-planner' ); ?>
                                </label>
                                <input type="email" id="mtp-email" name="email" required placeholder="you@example.com"
                                       class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mtp-password">
                                    <?php esc_html_e( 'Password', 'missionary-trips-planner' ); ?>
                                </label>
                                <input type="password" id="mtp-password" name="password" required minlength="6" placeholder="••••••••"
                                       class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                            </div>

                            <!-- Role Selection -->
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-3"><?php esc_html_e( 'I am registering as a...', 'missionary-trips-planner' ); ?></p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label id="mtp-role-member-label" class="mtp-role-option relative flex flex-col items-center gap-2 p-5 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-all border-2 border-primary-container text-center">
                                        <input type="radio" name="register_role" value="member" class="sr-only" checked />
                                        <span class="material-symbols-outlined text-2xl text-primary-container">person</span>
                                        <p class="text-sm font-bold text-on-surface"><?php esc_html_e( 'Trip Member', 'missionary-trips-planner' ); ?></p>
                                        <p class="text-[10px] text-on-surface-variant leading-relaxed"><?php esc_html_e( 'Join a trip and be part of a group', 'missionary-trips-planner' ); ?></p>
                                        <div class="absolute top-2 right-2 w-5 h-5 rounded-full bg-primary-container flex items-center justify-center mtp-role-check">
                                            <span class="material-symbols-outlined text-xs text-white">check</span>
                                        </div>
                                    </label>
                                    <label id="mtp-role-leader-label" class="mtp-role-option relative flex flex-col items-center gap-2 p-5 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-all border-2 border-transparent text-center">
                                        <input type="radio" name="register_role" value="leader" class="sr-only" />
                                        <span class="material-symbols-outlined text-2xl text-tertiary-container">groups</span>
                                        <p class="text-sm font-bold text-on-surface"><?php esc_html_e( 'Group Leader', 'missionary-trips-planner' ); ?></p>
                                        <p class="text-[10px] text-on-surface-variant leading-relaxed"><?php esc_html_e( 'Create & lead a group for a trip', 'missionary-trips-planner' ); ?></p>
                                        <div class="absolute top-2 right-2 w-5 h-5 rounded-full bg-primary-container items-center justify-center mtp-role-check hidden">
                                            <span class="material-symbols-outlined text-xs text-white">check</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2" for="mtp-trip">
                                    <?php esc_html_e( 'Select Mission Trip (Optional)', 'missionary-trips-planner' ); ?>
                                </label>
                                <select id="mtp-trip" name="trip_id"
                                        class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none appearance-none">
                                    <option value=""><?php esc_html_e( 'Choose a trip...', 'missionary-trips-planner' ); ?></option>
                                    <?php foreach ( $trips as $t ) :
                                        $loc  = get_post_meta( $t->ID, '_mtp_trip_location', true );
                                        $date = get_post_meta( $t->ID, '_mtp_trip_date', true );
                                        $label = $t->post_title;
                                        if ( $loc ) $label .= ' — ' . $loc;
                                        if ( $date ) $label .= ' (' . date_i18n( 'M Y', strtotime( $date ) ) . ')';
                                    ?>
                                        <option value="<?php echo esc_attr( $t->ID ); ?>" <?php selected( $trip_id, $t->ID ); ?>>
                                            <?php echo esc_html( $label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Group Selection (for Members only — shown when trip is selected) -->
                            <div id="mtp-member-group-section" class="hidden">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-3"><?php esc_html_e( 'Join a Group (Optional)', 'missionary-trips-planner' ); ?></p>
                                <select id="mtp-member-group-select" name="group_id"
                                        class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none appearance-none">
                                    <option value=""><?php esc_html_e( 'No group / Independent', 'missionary-trips-planner' ); ?></option>
                                </select>
                                <p class="text-[10px] text-on-surface-variant mt-2"><?php esc_html_e( 'You can join a group later from your dashboard.', 'missionary-trips-planner' ); ?></p>
                            </div>

                            <!-- Group Creation (for Leaders only — shown when trip is selected) -->
                            <div id="mtp-leader-group-section" class="hidden">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-3"><?php esc_html_e( 'Create Your Group', 'missionary-trips-planner' ); ?></p>
                                <input type="text" id="mtp-leader-group-name" name="group_name" placeholder="<?php esc_attr_e( 'e.g. Grace Church Team', 'missionary-trips-planner' ); ?>"
                                       class="w-full px-5 py-3.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-fixed/50 transition-all outline-none" />
                                <p class="text-[10px] text-on-surface-variant mt-2"><?php esc_html_e( 'You will be the leader of this group and can manage members.', 'missionary-trips-planner' ); ?></p>
                            </div>

                            <button type="submit" id="mtp-register-btn"
                                    class="w-full py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95 mt-2 border-none cursor-pointer">
                                <?php esc_html_e( 'Create Account & Continue', 'missionary-trips-planner' ); ?>
                            </button>
                        </form>

                        <p class="text-center text-xs text-on-surface-variant mt-8">
                            <?php esc_html_e( 'Already have an account?', 'missionary-trips-planner' ); ?>
                            <a href="<?php echo esc_url( MTP_Auth::get_login_url() ); ?>" class="font-bold text-secondary hover:underline">
                                <?php esc_html_e( 'Log in', 'missionary-trips-planner' ); ?>
                            </a>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-12 pt-8">
                <p class="text-[10px] text-outline">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Sacred Canvas Missions. All rights reserved.', 'missionary-trips-planner' ); ?></p>
                <div class="flex items-center gap-6">
                    <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Privacy Policy', 'missionary-trips-planner' ); ?></a>
                    <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Terms of Service', 'missionary-trips-planner' ); ?></a>
                    <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Support Center', 'missionary-trips-planner' ); ?></a>
                </div>
            </div>

        </div>
    </div>
</div>
