<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Single Trip Detail Template — Sacred Canvas Design
 * Matches Stitch "Trip Details" screen (a2c8167ed59248a2a55e3cceea0a3d2e)
 *
 * Variables set by the template loader or shortcode:
 *   $trip_id (int) — The trip post ID
 */
if ( ! isset( $trip_id ) ) {
    $trip_id = get_the_ID();
}

$trip          = get_post( $trip_id );
$thumbnail_url = get_the_post_thumbnail_url( $trip_id, 'full' );
$trip_title    = $trip->post_title;
$trip_content  = apply_filters( 'the_content', $trip->post_content );
$trip_excerpt  = $trip->post_excerpt ? $trip->post_excerpt : wp_trim_words( strip_tags( $trip->post_content ), 50, '...' );

$trip_cost          = get_post_meta( $trip_id, '_mtp_trip_cost', true );
$trip_location      = get_post_meta( $trip_id, '_mtp_trip_location', true );
$trip_date          = get_post_meta( $trip_id, '_mtp_trip_date', true );
$trip_end_date      = get_post_meta( $trip_id, '_mtp_trip_end_date', true );
$trip_max           = get_post_meta( $trip_id, '_mtp_trip_max_participants', true );
$registered_count   = MTP_Database::count_trip_registrations( $trip_id );
$spots_left         = $trip_max ? max( 0, (int) $trip_max - $registered_count ) : null;

// Groups for this trip
$groups       = MTP_Database::get_trip_groups( $trip_id );
$group_count  = count( $groups );

// Date formatting
$date_display = '';
if ( $trip_date ) {
    $date_display = date_i18n( 'F j', strtotime( $trip_date ) );
    if ( $trip_end_date ) {
        $date_display .= ' – ' . date_i18n( 'F j, Y', strtotime( $trip_end_date ) );
    } else {
        $date_display .= ', ' . date_i18n( 'Y', strtotime( $trip_date ) );
    }
}

// Duration
$duration = '';
if ( $trip_date && $trip_end_date ) {
    $d1 = new DateTime( $trip_date );
    $d2 = new DateTime( $trip_end_date );
    $diff = $d1->diff( $d2 );
    if ( $diff->days >= 7 ) {
        $weeks = round( $diff->days / 7 );
        $duration = sprintf( _n( '%d week', '%d weeks', $weeks, 'missionary-trips-planner' ), $weeks );
    } else {
        $duration = sprintf( _n( '%d day', '%d days', $diff->days, 'missionary-trips-planner' ), $diff->days );
    }
}

// Auth URLs
$is_logged_in  = is_user_logged_in();
$register_url  = MTP_Auth::get_register_url();
$login_url     = MTP_Auth::get_login_url();
$dashboard_url = MTP_Auth::get_dashboard_url();

// Check if current user already registered
$already_registered = false;
if ( $is_logged_in ) {
    $already_registered = (bool) MTP_Database::get_user_registration( get_current_user_id(), $trip_id );
}
?>
<div class="mtp-trip-detail-wrap bg-surface font-body text-on-surface antialiased">

    <!-- Hero Section -->
    <section class="relative">
        <?php if ( $thumbnail_url ) : ?>
            <div class="w-full h-72 md:h-96 lg:h-[28rem] overflow-hidden relative">
                <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $trip_title ); ?>" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/10"></div>

                <!-- Title & meta overlaid on hero image -->
                <div class="absolute inset-0 flex flex-col justify-end">
                    <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-10">
                        <div class="flex items-center gap-3 mb-4 flex-wrap">
                            <?php if ( $trip_location ) : ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm text-xs font-bold text-white">
                                    <span class="material-symbols-outlined text-sm">location_on</span>
                                    <?php echo esc_html( $trip_location ); ?>
                                </span>
                            <?php endif; ?>
                            <?php if ( $date_display ) : ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm text-xs font-bold text-white">
                                    <span class="material-symbols-outlined text-sm">calendar_today</span>
                                    <?php echo esc_html( $date_display ); ?>
                                </span>
                            <?php endif; ?>
                            <?php if ( $duration ) : ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm text-xs font-bold text-white">
                                    <span class="material-symbols-outlined text-sm">schedule</span>
                                    <?php echo esc_html( $duration ); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black font-headline tracking-tight text-white leading-tight drop-shadow-lg">
                            <?php echo esc_html( $trip_title ); ?>
                        </h1>
                    </div>
                </div>
            </div>
        <?php else : ?>
            <div class="w-full bg-gray-900 py-16">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-black font-headline tracking-tight text-white leading-tight">
                        <?php echo esc_html( $trip_title ); ?>
                    </h1>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Main Content -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">

            <!-- Left Column: Trip Description -->
            <div class="lg:col-span-2 space-y-10">

                <!-- Mission Purpose -->
                <div>
                    <h2 class="text-2xl font-bold font-headline text-primary mb-6"><?php esc_html_e( 'Mission Purpose', 'missionary-trips-planner' ); ?></h2>
                    <div class="prose prose-lg max-w-none text-on-surface-variant leading-relaxed space-y-4">
                        <?php if ( $trip_content ) : ?>
                            <?php echo wp_kses_post( $trip_content ); ?>
                        <?php else : ?>
                            <p><?php echo esc_html( $trip_excerpt ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Group Section -->
                <div class="bg-surface-container-low rounded-3xl p-8 md:p-10">
                    <h2 class="text-2xl font-bold font-headline text-primary mb-3"><?php esc_html_e( 'Join a Group or Create One', 'missionary-trips-planner' ); ?></h2>
                    <p class="text-on-surface-variant mb-8"><?php esc_html_e( 'Missions are better together. Connect with an existing local team or lead your own delegation.', 'missionary-trips-planner' ); ?></p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Join Existing -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 md:p-8">
                            <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center mb-5">
                                <span class="material-symbols-outlined text-primary-container">group</span>
                            </div>
                            <h3 class="text-lg font-bold font-headline text-primary mb-2"><?php esc_html_e( 'Join an Existing Team', 'missionary-trips-planner' ); ?></h3>
                            <p class="text-sm text-on-surface-variant mb-5"><?php esc_html_e( 'Browse active groups from your church or region that are already planning to attend this mission. Share the journey with familiar faces.', 'missionary-trips-planner' ); ?></p>
                            <ul class="space-y-2">
                                <li class="flex items-center gap-2 text-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-base text-tertiary-container">check_circle</span>
                                    <?php printf( esc_html( _n( '%d Active Group Found', '%d Active Groups Found', $group_count, 'missionary-trips-planner' ) ), $group_count ); ?>
                                </li>
                                <li class="flex items-center gap-2 text-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-base text-tertiary-container">check_circle</span>
                                    <?php esc_html_e( 'Coordinated travel logistics', 'missionary-trips-planner' ); ?>
                                </li>
                            </ul>
                        </div>

                        <!-- Create New -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 md:p-8">
                            <div class="w-12 h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center mb-5">
                                <span class="material-symbols-outlined text-on-tertiary-fixed-variant">add_circle</span>
                            </div>
                            <h3 class="text-lg font-bold font-headline text-primary mb-2"><?php esc_html_e( 'Lead a New Team', 'missionary-trips-planner' ); ?></h3>
                            <p class="text-sm text-on-surface-variant mb-5"><?php esc_html_e( 'Passionate about leading? Create a new group for your organization or friends. We provide the tools to manage your members and fundraising.', 'missionary-trips-planner' ); ?></p>
                            <ul class="space-y-2">
                                <li class="flex items-center gap-2 text-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-base text-tertiary-container">check_circle</span>
                                    <?php esc_html_e( 'Custom fundraising portal', 'missionary-trips-planner' ); ?>
                                </li>
                                <li class="flex items-center gap-2 text-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-base text-tertiary-container">check_circle</span>
                                    <?php esc_html_e( 'Leadership toolkit included', 'missionary-trips-planner' ); ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Sidebar -->
            <div class="lg:col-span-1">
                <div class="lg:sticky lg:top-24 space-y-6">

                    <!-- Cost Card -->
                    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-2"><?php esc_html_e( 'Total Cost', 'missionary-trips-planner' ); ?></p>
                        <p class="text-4xl font-black font-headline text-primary mb-1">
                            <?php echo $trip_cost ? '$' . esc_html( number_format( (float) $trip_cost, 0 ) ) : esc_html__( 'TBD', 'missionary-trips-planner' ); ?>
                        </p>
                        <p class="text-xs text-on-surface-variant"><?php esc_html_e( 'Includes airfare, lodging, and meals.', 'missionary-trips-planner' ); ?></p>
                    </div>

                    <!-- Availability Card -->
                    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-2"><?php esc_html_e( 'Availability', 'missionary-trips-planner' ); ?></p>
                        <?php if ( $spots_left !== null ) : ?>
                            <p class="text-4xl font-black font-headline <?php echo $spots_left > 0 ? 'text-primary' : 'text-secondary'; ?> mb-1">
                                <?php if ( $spots_left > 0 ) : ?>
                                    <?php printf( esc_html__( '%d Spots Left', 'missionary-trips-planner' ), $spots_left ); ?>
                                <?php else : ?>
                                    <?php esc_html_e( 'Full', 'missionary-trips-planner' ); ?>
                                <?php endif; ?>
                            </p>
                            <p class="text-xs text-on-surface-variant">
                                <?php printf( esc_html__( 'Team size: %d members total.', 'missionary-trips-planner' ), (int) $trip_max ); ?>
                            </p>
                        <?php else : ?>
                            <p class="text-2xl font-black font-headline text-primary mb-1"><?php esc_html_e( 'Open', 'missionary-trips-planner' ); ?></p>
                            <p class="text-xs text-on-surface-variant"><?php printf( esc_html__( '%d registered so far.', 'missionary-trips-planner' ), $registered_count ); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- CTA Card -->
                    <div class="bg-primary-container rounded-3xl p-8 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-12 -mt-12 blur-2xl"></div>
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold font-headline text-on-primary mb-2"><?php esc_html_e( 'Ready to serve?', 'missionary-trips-planner' ); ?></h3>
                            <p class="text-xs text-on-primary/70 mb-6"><?php esc_html_e( 'Secure your place with a $500 deposit. Applications are processed in the order they are received.', 'missionary-trips-planner' ); ?></p>

                            <?php if ( $already_registered ) : ?>
                                <a href="<?php echo esc_url( $dashboard_url ); ?>"
                                   class="w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-xl bg-white text-primary-container font-bold text-sm shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                                    <span class="material-symbols-outlined text-lg">check_circle</span>
                                    <?php esc_html_e( 'Go to Dashboard', 'missionary-trips-planner' ); ?>
                                </a>
                            <?php elseif ( $is_logged_in ) : ?>
                                <button type="button" id="mtp-open-join-modal"
                                   class="mtp-join-cta w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-xl bg-white text-primary-container font-bold text-sm shadow-xl hover:scale-[1.02] active:scale-95 transition-all cursor-pointer border-none"
                                   data-trip-id="<?php echo esc_attr( $trip_id ); ?>">
                                    <span class="material-symbols-outlined text-lg">flight_takeoff</span>
                                    <?php esc_html_e( 'Join This Mission', 'missionary-trips-planner' ); ?>
                                </button>
                            <?php else : ?>
                                <button type="button" id="mtp-open-guest-modal"
                                   class="w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-xl bg-white text-primary-container font-bold text-sm shadow-xl hover:scale-[1.02] active:scale-95 transition-all cursor-pointer border-none"
                                   data-trip-id="<?php echo esc_attr( $trip_id ); ?>">
                                    <span class="material-symbols-outlined text-lg">flight_takeoff</span>
                                    <?php esc_html_e( 'Join This Mission', 'missionary-trips-planner' ); ?>
                                </button>
                            <?php endif; ?>

                            <?php if ( $trip_date ) : ?>
                                <p class="text-[10px] text-on-primary/50 mt-4 font-bold uppercase tracking-wider">
                                    <?php printf( esc_html__( 'Application Deadline: %s', 'missionary-trips-planner' ), esc_html( date_i18n( 'F j, Y', strtotime( $trip_date ) ) ) ); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <?php if ( $is_logged_in && ! $already_registered ) :
        $join_groups   = MTP_Database::get_trip_groups( $trip_id );
        $current_user  = wp_get_current_user();
        $u_first       = get_user_meta( $current_user->ID, 'first_name', true );
        $u_last        = get_user_meta( $current_user->ID, 'last_name', true );
        $u_phone       = get_user_meta( $current_user->ID, '_mtp_phone', true );
        $u_address     = get_user_meta( $current_user->ID, '_mtp_address', true );
        $u_church      = get_user_meta( $current_user->ID, '_mtp_church', true );
        $u_bio         = get_user_meta( $current_user->ID, '_mtp_bio', true );
    ?>
    <!-- Join Trip Modal -->
    <div id="mtp-join-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="mtp-join-modal-overlay"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-surface-container-lowest rounded-3xl shadow-2xl w-full max-w-lg relative my-8">
                <button type="button" id="mtp-close-join-modal" class="absolute top-4 right-4 z-10 w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest transition-colors border-none cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>

                <div class="p-8">
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-extrabold font-headline tracking-tight text-primary"><?php echo esc_html( $trip_title ); ?></h2>
                        <p class="text-on-surface-variant text-sm mt-2"><?php esc_html_e( 'Complete your details to join this mission.', 'missionary-trips-planner' ); ?></p>
                    </div>

                    <div id="mtp-join-messages" class="hidden mb-4 p-4 rounded-xl text-sm font-medium"></div>

                    <form id="mtp-join-trip-form" class="space-y-6">
                        <input type="hidden" name="action" value="mtp_join_trip" />
                        <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />
                        <input type="hidden" name="trip_id" value="<?php echo esc_attr( $trip_id ); ?>" />

                        <!-- Personal Information -->
                        <div>
                            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Personal Information', 'missionary-trips-planner' ); ?></p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="mtp_first_name" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'First Name *', 'missionary-trips-planner' ); ?></label>
                                    <input type="text" name="first_name" id="mtp_first_name" required
                                           value="<?php echo esc_attr( $u_first ); ?>"
                                           class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30"
                                           placeholder="<?php esc_attr_e( 'John', 'missionary-trips-planner' ); ?>" />
                                </div>
                                <div>
                                    <label for="mtp_last_name" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Last Name *', 'missionary-trips-planner' ); ?></label>
                                    <input type="text" name="last_name" id="mtp_last_name" required
                                           value="<?php echo esc_attr( $u_last ); ?>"
                                           class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30"
                                           placeholder="<?php esc_attr_e( 'Doe', 'missionary-trips-planner' ); ?>" />
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                                <div>
                                    <label for="mtp_email" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Email Address *', 'missionary-trips-planner' ); ?></label>
                                    <input type="email" name="email" id="mtp_email" required
                                           value="<?php echo esc_attr( $current_user->user_email ); ?>"
                                           class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30"
                                           placeholder="<?php esc_attr_e( 'john@example.com', 'missionary-trips-planner' ); ?>" />
                                </div>
                                <div>
                                    <label for="mtp_phone" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Phone Number *', 'missionary-trips-planner' ); ?></label>
                                    <input type="tel" name="phone" id="mtp_phone" required
                                           value="<?php echo esc_attr( $u_phone ); ?>"
                                           class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30"
                                           placeholder="<?php esc_attr_e( '+1 (555) 123-4567', 'missionary-trips-planner' ); ?>" />
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="mtp_address" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Address *', 'missionary-trips-planner' ); ?></label>
                                <input type="text" name="address" id="mtp_address" required
                                       value="<?php echo esc_attr( $u_address ); ?>"
                                       class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30"
                                       placeholder="<?php esc_attr_e( '123 Main St, City, State, ZIP', 'missionary-trips-planner' ); ?>" />
                            </div>
                            <div class="mt-3">
                                <label for="mtp_church" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Church / Organization *', 'missionary-trips-planner' ); ?></label>
                                <input type="text" name="church" id="mtp_church" required
                                       value="<?php echo esc_attr( $u_church ); ?>"
                                       class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30"
                                       placeholder="<?php esc_attr_e( 'e.g. Grace Community Church', 'missionary-trips-planner' ); ?>" />
                            </div>
                            <div class="mt-3">
                                <label for="mtp_bio" class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Brief About You', 'missionary-trips-planner' ); ?></label>
                                <textarea name="bio" id="mtp_bio" rows="3"
                                          class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30 resize-none"
                                          placeholder="<?php esc_attr_e( 'Tell us a little about yourself, your skills, and why you want to join this mission...', 'missionary-trips-planner' ); ?>"><?php echo esc_textarea( $u_bio ); ?></textarea>
                            </div>
                        </div>

                        <!-- Group Selection -->
                        <div>
                            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Group Selection', 'missionary-trips-planner' ); ?></p>
                            <div class="space-y-3" id="mtp-join-group-options">
                                <?php if ( ! empty( $join_groups ) ) : ?>
                                <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                    <input type="radio" name="group_action" value="join" class="mt-1 text-primary-container focus:ring-primary-container" />
                                    <div class="flex-1">
                                        <p class="text-sm font-bold"><?php esc_html_e( 'Join an existing group', 'missionary-trips-planner' ); ?></p>
                                        <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'Select a group that is already part of this trip.', 'missionary-trips-planner' ); ?></p>
                                        <select name="group_id" id="mtp-group-select" class="mtp-group-sub mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden">
                                            <option value=""><?php esc_html_e( 'Select group...', 'missionary-trips-planner' ); ?></option>
                                            <?php foreach ( $join_groups as $g ) : ?>
                                                <option value="<?php echo esc_attr( $g->id ); ?>">
                                                    <?php echo esc_html( $g->group_name ); ?> (<?php printf( esc_html__( '%d members', 'missionary-trips-planner' ), $g->member_count ); ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </label>
                                <?php endif; ?>

                                <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                    <input type="radio" name="group_action" value="create" class="mt-1 text-primary-container focus:ring-primary-container" />
                                    <div class="flex-1">
                                        <p class="text-sm font-bold"><?php esc_html_e( 'Create a new group', 'missionary-trips-planner' ); ?></p>
                                        <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'Start a new group and become its leader.', 'missionary-trips-planner' ); ?></p>
                                        <input type="text" name="group_name" id="mtp-group-name"
                                               placeholder="<?php esc_attr_e( 'Group name...', 'missionary-trips-planner' ); ?>"
                                               class="mtp-group-sub mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden" />
                                    </div>
                                </label>

                                <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                    <input type="radio" name="group_action" value="none" class="mt-1 text-primary-container focus:ring-primary-container" checked />
                                    <div>
                                        <p class="text-sm font-bold"><?php esc_html_e( 'Join without a group', 'missionary-trips-planner' ); ?></p>
                                        <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'You can join a group later from your dashboard.', 'missionary-trips-planner' ); ?></p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <button type="submit" id="mtp-join-btn"
                                class="w-full py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95 border-none cursor-pointer">
                            <?php esc_html_e( 'Join This Trip', 'missionary-trips-planner' ); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ( ! $is_logged_in ) :
        $guest_groups = MTP_Database::get_trip_groups( $trip_id );
    ?>
    <!-- Guest Join Modal (Register / Login + Group Selection) -->
    <div id="mtp-guest-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="mtp-guest-modal-overlay"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-surface-container-lowest rounded-3xl shadow-2xl w-full max-w-lg relative my-8">
                <button type="button" id="mtp-close-guest-modal" class="absolute top-4 right-4 z-10 w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest transition-colors border-none cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>

                <div class="p-8">
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-extrabold font-headline tracking-tight text-primary"><?php echo esc_html( $trip_title ); ?></h2>
                    </div>

                    <!-- Tab Switcher -->
                    <div class="flex rounded-xl bg-surface-container-low p-1 mb-6">
                        <button type="button" class="mtp-guest-tab flex-1 py-2 rounded-lg text-sm font-bold transition-all active" data-tab="register">
                            <?php esc_html_e( 'Register', 'missionary-trips-planner' ); ?>
                        </button>
                        <button type="button" class="mtp-guest-tab flex-1 py-2 rounded-lg text-sm font-bold transition-all" data-tab="login">
                            <?php esc_html_e( 'Log In', 'missionary-trips-planner' ); ?>
                        </button>
                    </div>

                    <div id="mtp-guest-messages" class="hidden mb-4 p-4 rounded-xl text-sm font-medium"></div>

                    <!-- ═══ REGISTER TAB ═══ -->
                    <div id="mtp-guest-tab-register" class="mtp-guest-tab-content">
                        <form id="mtp-guest-register-form" class="space-y-5">
                            <input type="hidden" name="action" value="mtp_register_and_join" />
                            <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />
                            <input type="hidden" name="trip_id" value="<?php echo esc_attr( $trip_id ); ?>" />

                            <!-- Account -->
                            <div>
                                <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Create Your Account', 'missionary-trips-planner' ); ?></p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'First Name *', 'missionary-trips-planner' ); ?></label>
                                        <input type="text" name="first_name" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'John', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Last Name *', 'missionary-trips-planner' ); ?></label>
                                        <input type="text" name="last_name" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'Doe', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Email *', 'missionary-trips-planner' ); ?></label>
                                        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'john@example.com', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Password *', 'missionary-trips-planner' ); ?></label>
                                        <input type="password" name="password" required minlength="6" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'Min 6 characters', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Details -->
                            <div>
                                <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Personal Details', 'missionary-trips-planner' ); ?></p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Phone *', 'missionary-trips-planner' ); ?></label>
                                        <input type="tel" name="phone" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( '+1 (555) 123-4567', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Church / Org *', 'missionary-trips-planner' ); ?></label>
                                        <input type="text" name="church" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'Grace Community Church', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Address *', 'missionary-trips-planner' ); ?></label>
                                    <input type="text" name="address" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( '123 Main St, City, State, ZIP', 'missionary-trips-planner' ); ?>" />
                                </div>
                                <div class="mt-3">
                                    <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Brief About You', 'missionary-trips-planner' ); ?></label>
                                    <textarea name="bio" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30 resize-none" placeholder="<?php esc_attr_e( 'Your skills, experience, and why you want to join...', 'missionary-trips-planner' ); ?>"></textarea>
                                </div>
                            </div>

                            <!-- Group Selection -->
                            <div>
                                <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Group Selection', 'missionary-trips-planner' ); ?></p>
                                <div class="space-y-3 mtp-guest-group-options">
                                    <?php if ( ! empty( $guest_groups ) ) : ?>
                                    <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                        <input type="radio" name="group_action" value="join" class="mt-1 text-primary-container focus:ring-primary-container" />
                                        <div class="flex-1">
                                            <p class="text-sm font-bold"><?php esc_html_e( 'Join an existing group', 'missionary-trips-planner' ); ?></p>
                                            <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'Select a group already part of this trip.', 'missionary-trips-planner' ); ?></p>
                                            <select name="group_id" class="mtp-group-sub mtp-guest-group-select mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden">
                                                <option value=""><?php esc_html_e( 'Select group...', 'missionary-trips-planner' ); ?></option>
                                                <?php foreach ( $guest_groups as $g ) : ?>
                                                    <option value="<?php echo esc_attr( $g->id ); ?>">
                                                        <?php echo esc_html( $g->group_name ); ?> (<?php printf( esc_html__( '%d members', 'missionary-trips-planner' ), $g->member_count ); ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </label>
                                    <?php endif; ?>

                                    <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                        <input type="radio" name="group_action" value="create" class="mt-1 text-primary-container focus:ring-primary-container" />
                                        <div class="flex-1">
                                            <p class="text-sm font-bold"><?php esc_html_e( 'Create a new group', 'missionary-trips-planner' ); ?></p>
                                            <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'Start a new group and become its leader.', 'missionary-trips-planner' ); ?></p>
                                            <input type="text" name="group_name" class="mtp-group-sub mtp-guest-group-name mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden" placeholder="<?php esc_attr_e( 'Group name...', 'missionary-trips-planner' ); ?>" />
                                        </div>
                                    </label>

                                    <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                        <input type="radio" name="group_action" value="none" class="mt-1 text-primary-container focus:ring-primary-container" checked />
                                        <div>
                                            <p class="text-sm font-bold"><?php esc_html_e( 'Join without a group', 'missionary-trips-planner' ); ?></p>
                                            <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'You can join a group later from your dashboard.', 'missionary-trips-planner' ); ?></p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="mtp-guest-submit-btn w-full py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95 border-none cursor-pointer">
                                <?php esc_html_e( 'Create Account & Join Trip', 'missionary-trips-planner' ); ?>
                            </button>
                        </form>
                    </div>

                    <!-- ═══ LOGIN TAB ═══ -->
                    <div id="mtp-guest-tab-login" class="mtp-guest-tab-content hidden">
                        <form id="mtp-guest-login-form" class="space-y-5">
                            <input type="hidden" name="action" value="mtp_login_and_join" />
                            <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />
                            <input type="hidden" name="trip_id" value="<?php echo esc_attr( $trip_id ); ?>" />

                            <div>
                                <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Your Account', 'missionary-trips-planner' ); ?></p>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Email Address *', 'missionary-trips-planner' ); ?></label>
                                        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'john@example.com', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-on-surface-variant mb-1"><?php esc_html_e( 'Password *', 'missionary-trips-planner' ); ?></label>
                                        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30" placeholder="<?php esc_attr_e( 'Your password', 'missionary-trips-planner' ); ?>" />
                                    </div>
                                </div>
                            </div>

                            <!-- Group Selection (same as register) -->
                            <div>
                                <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Group Selection', 'missionary-trips-planner' ); ?></p>
                                <div class="space-y-3 mtp-guest-group-options">
                                    <?php if ( ! empty( $guest_groups ) ) : ?>
                                    <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                        <input type="radio" name="group_action" value="join" class="mt-1 text-primary-container focus:ring-primary-container" />
                                        <div class="flex-1">
                                            <p class="text-sm font-bold"><?php esc_html_e( 'Join an existing group', 'missionary-trips-planner' ); ?></p>
                                            <select name="group_id" class="mtp-group-sub mtp-guest-group-select mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden">
                                                <option value=""><?php esc_html_e( 'Select group...', 'missionary-trips-planner' ); ?></option>
                                                <?php foreach ( $guest_groups as $g ) : ?>
                                                    <option value="<?php echo esc_attr( $g->id ); ?>">
                                                        <?php echo esc_html( $g->group_name ); ?> (<?php printf( esc_html__( '%d members', 'missionary-trips-planner' ), $g->member_count ); ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </label>
                                    <?php endif; ?>

                                    <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                        <input type="radio" name="group_action" value="create" class="mt-1 text-primary-container focus:ring-primary-container" />
                                        <div class="flex-1">
                                            <p class="text-sm font-bold"><?php esc_html_e( 'Create a new group', 'missionary-trips-planner' ); ?></p>
                                            <input type="text" name="group_name" class="mtp-group-sub mtp-guest-group-name mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden" placeholder="<?php esc_attr_e( 'Group name...', 'missionary-trips-planner' ); ?>" />
                                        </div>
                                    </label>

                                    <label class="mtp-group-option flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors">
                                        <input type="radio" name="group_action" value="none" class="mt-1 text-primary-container focus:ring-primary-container" checked />
                                        <div>
                                            <p class="text-sm font-bold"><?php esc_html_e( 'Join without a group', 'missionary-trips-planner' ); ?></p>
                                            <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'You can join a group later from your dashboard.', 'missionary-trips-planner' ); ?></p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="mtp-guest-submit-btn w-full py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95 border-none cursor-pointer">
                                <?php esc_html_e( 'Log In & Join Trip', 'missionary-trips-planner' ); ?>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
