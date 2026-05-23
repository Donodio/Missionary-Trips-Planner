<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Dashboard template — Sacred Canvas Design
 * Matches Stitch "Participant Dashboard" screen (1cd6e9df16c842d1b68a9c6e77758b44)
 *
 * Variables available from MTP_Dashboard::render():
 *   $user, $user_id, $is_leader, $registrations, $all_registrations,
 *   $user_groups, $waiver_url, $waiver_completed,
 *   $active_trip, $active_group, $trip_cost, $total_paid, $remaining,
 *   $days_until, $trip_date, $trip_location, $members, $group_payments,
 *   $group_total_paid, $group_total_target, $group_member_count,
 *   $group_remaining, $group_percent
 */
$user_display  = $user->display_name;
$user_initials = strtoupper( mb_substr( $user->first_name ?: $user_display, 0, 1 ) . mb_substr( $user->last_name ?: '', 0, 1 ) );
$avatar_url    = get_avatar_url( $user_id, array( 'size' => 80 ) );
$group_name    = $active_group ? $active_group->group_name : '';
$trip_title    = $active_trip ? $active_trip->post_title : __( 'No Trip', 'missionary-trips-planner' );
$percent_paid  = $trip_cost > 0 ? min( 100, round( ( $total_paid / $trip_cost ) * 100 ) ) : 0;
$logout_url    = wp_logout_url( home_url() );
?>
<style>
/* ══════════════════════════════════════════════════════
   Dashboard — Theme Override Styles
   Forces full-width, centered layout on any theme
   ══════════════════════════════════════════════════════ */

/* Hide theme sidebar, post nav, entry meta, widgets, search */
.mtp-dashboard-page #secondary,
.mtp-dashboard-page .sidebar,
.mtp-dashboard-page .widget-area,
.mtp-dashboard-page aside:not(.mtp-dashboard-wrap aside),
.mtp-dashboard-page .post-navigation,
.mtp-dashboard-page .nav-links,
.mtp-dashboard-page .entry-meta,
.mtp-dashboard-page .entry-footer,
.mtp-dashboard-page .post-thumbnail,
.mtp-dashboard-page .ast-single-post-order,
.mtp-dashboard-page .ast-author-box,
.mtp-dashboard-page .comments-area,
.mtp-dashboard-page .ast-breadcrumbs-wrapper,
.mtp-dashboard-page .ast-single-related-posts-container,
.mtp-dashboard-page .search-form,
.mtp-dashboard-page .widget_search,
.mtp-dashboard-page .wp-block-search,
.mtp-dashboard-page [role="search"],
.mtp-dashboard-page form.search-form,
.mtp-dashboard-page .ast-search-menu-icon {
    display: none !important;
}

/* Force every wrapper to full-width */
.mtp-dashboard-page .site-content,
.mtp-dashboard-page .ast-container,
.mtp-dashboard-page .ast-separate-container,
.mtp-dashboard-page .ast-right-sidebar .ast-container,
.mtp-dashboard-page .ast-left-sidebar .ast-container,
.mtp-dashboard-page .ast-two-container,
.mtp-dashboard-page #primary,
.mtp-dashboard-page .content-area,
.mtp-dashboard-page .site-main,
.mtp-dashboard-page main,
.mtp-dashboard-page article,
.mtp-dashboard-page .entry-content,
.mtp-dashboard-page .ast-article-single,
.mtp-dashboard-page .ast-article-post,
.mtp-dashboard-page .ast-article-page,
.mtp-dashboard-page .ast-separate-container .ast-article-single,
.mtp-dashboard-page .ast-separate-container .ast-article-page,
.mtp-dashboard-page .site-content > .ast-container,
.mtp-dashboard-page .page .entry-content {
    width: 100% !important;
    max-width: 100% !important;
    float: none !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-left: auto !important;
    margin-right: auto !important;
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
}

/* Astra separate container */
.mtp-dashboard-page.ast-separate-container .ast-article-single,
.mtp-dashboard-page.ast-separate-container .ast-article-page {
    padding: 0 !important;
}
.mtp-dashboard-page.ast-separate-container #primary {
    padding: 0 !important;
    margin: 0 !important;
}

/* Hide the page title and any theme page-header banner area */
.mtp-dashboard-page .entry-title,
.mtp-dashboard-page .page-title,
.mtp-dashboard-page .ast-archive-description,
.mtp-dashboard-page .page-header,
.mtp-dashboard-page .ast-page-header-section,
.mtp-dashboard-page .wp-block-post-title {
    display: none !important;
}

/* Remove background/padding from the site-content area (the light blue band) */
.mtp-dashboard-page .site-content {
    background: transparent !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}
.mtp-dashboard-page.ast-separate-container .site-content {
    background: transparent !important;
    padding-top: 0 !important;
}

/* Ensure dashboard content is properly contained */
.mtp-dashboard-page .mtp-dashboard-wrap {
    overflow-x: hidden !important;
}
.mtp-dashboard-page .mtp-main-content {
    overflow-x: hidden !important;
    max-width: 100% !important;
}

/* Hide ALL theme search widgets/forms and secondary sidebar */
.mtp-dashboard-page #secondary,
.mtp-dashboard-page .widget-area,
.mtp-dashboard-page .search-form,
.mtp-dashboard-page .widget_search,
.mtp-dashboard-page .wp-block-search,
.mtp-dashboard-page [role="search"]:not(.mtp-dashboard-wrap [role="search"]),
.mtp-dashboard-page form[role="search"],
.mtp-dashboard-page .ast-search-menu-icon,
.mtp-dashboard-page .site-content > .ast-container > #secondary,
.mtp-dashboard-page .site-content .search-form {
    display: none !important;
}

/* Force Astra to use full-width single-column layout (no sidebar) */
.mtp-dashboard-page .ast-container,
.mtp-dashboard-page .ast-right-sidebar #primary,
.mtp-dashboard-page .ast-left-sidebar #primary,
.mtp-dashboard-page .ast-two-container #primary {
    width: 100% !important;
    max-width: 100% !important;
    float: none !important;
}
.mtp-dashboard-page .ast-container {
    display: block !important;
}
/* Override Astra flex/grid that creates two-column sidebar layout */
.mtp-dashboard-page .site-content .ast-container {
    display: block !important;
    flex-wrap: unset !important;
}
.mtp-dashboard-page.ast-right-sidebar .site-content .ast-container,
.mtp-dashboard-page.ast-left-sidebar .site-content .ast-container {
    display: block !important;
    max-width: 100% !important;
}
</style>

<div class="mtp-dashboard-wrap bg-surface font-body text-on-surface antialiased" style="position:relative;">

    <!-- Floating Nav (Mobile) -->
    <nav class="md:hidden sticky top-0 z-50 bg-surface-container-lowest/80 backdrop-blur-xl px-4 flex items-center justify-between h-14">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-md bg-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined text-sm text-white">flight_takeoff</span>
            </div>
            <span class="text-xs font-bold font-headline text-primary"><?php esc_html_e( 'Portal', 'missionary-trips-planner' ); ?></span>
        </div>
        <a href="<?php echo esc_url( $logout_url ); ?>" class="text-xs font-bold text-on-surface-variant"><?php esc_html_e( 'Log Out', 'missionary-trips-planner' ); ?></a>
    </nav>

    <!-- Sidebar Navigation (desktop) -->
    <?php include MTP_PLUGIN_DIR . 'templates/partials/sidebar.php'; ?>

    <!-- Main Content Canvas -->
    <div class="mtp-main-content md:ml-64 min-h-screen relative py-6 sm:py-8 lg:py-10" style="box-sizing: border-box; padding-left: clamp(24px, 4vw, 48px); padding-right: clamp(24px, 4vw, 48px);">

        <!-- Top App Bar -->
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <?php if ( $is_leader && $group_name ) : ?>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-black font-headline tracking-tight text-primary leading-tight">
                        <?php echo esc_html( $group_name ); ?>
                    </h2>
                <?php else : ?>
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Mission Dashboard', 'missionary-trips-planner' ); ?></p>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-black font-headline tracking-tight text-primary leading-tight">
                        <?php printf( esc_html__( 'Welcome back, %s', 'missionary-trips-planner' ), esc_html( $user->first_name ?: $user_display ) ); ?>
                    </h2>
                <?php endif; ?>
                <?php if ( $active_trip ) : ?>
                    <p class="text-on-surface-variant mt-2 text-sm">
                        <?php if ( $is_leader ) : ?>
                            <?php printf( esc_html__( 'Managing %s', 'missionary-trips-planner' ), '<strong>' . esc_html( $trip_title ) . '</strong>' ); ?>
                        <?php else : ?>
                            <?php printf( esc_html__( 'Your preparation for %s is well underway.', 'missionary-trips-planner' ), '<strong>' . esc_html( $trip_title ) . '</strong>' ); ?>
                        <?php endif; ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="hidden md:flex items-center gap-3">
                <a href="<?php echo esc_url( $logout_url ); ?>" class="px-5 py-2.5 rounded-xl bg-surface-container-high text-on-surface font-bold text-xs transition-all hover:bg-surface-container-highest">
                    <?php esc_html_e( 'Log Out', 'missionary-trips-planner' ); ?>
                </a>
            </div>
        </header>

        <?php
        // ═══════════════════════════════════════════════════════════
        // SECTION 2: TABBED MY TRIPS / MY GROUPS
        // ═══════════════════════════════════════════════════════════
        $has_trips  = ! empty( $all_registrations );
        $has_groups = ! empty( $user_groups );
        if ( $has_trips || $has_groups ) :
        ?>
        <div id="mtp-my-trips-groups" class="mb-12">
            <!-- Tab Header -->
            <div class="flex items-center gap-1 mb-6 bg-surface-container-low rounded-xl p-1 overflow-x-auto no-scrollbar">
                <button type="button" class="mtp-tab-btn flex-1 min-w-0 flex items-center justify-center gap-2 px-4 sm:px-6 py-3 rounded-lg text-sm font-bold transition-all whitespace-nowrap active bg-surface-container-lowest shadow-sm text-primary" data-tab="trips">
                    <span class="material-symbols-outlined text-lg">luggage</span>
                    <span><?php esc_html_e( 'My Trips', 'missionary-trips-planner' ); ?></span>
                    <?php if ( $has_trips ) : ?>
                        <span class="ml-1 px-2 py-0.5 rounded-full bg-primary-container text-white text-[10px] font-bold"><?php echo count( $all_registrations ); ?></span>
                    <?php endif; ?>
                </button>
                <button type="button" class="mtp-tab-btn flex-1 min-w-0 flex items-center justify-center gap-2 px-4 sm:px-6 py-3 rounded-lg text-sm font-bold transition-all whitespace-nowrap text-on-surface-variant hover:text-primary" data-tab="groups">
                    <span class="material-symbols-outlined text-lg">groups</span>
                    <span><?php esc_html_e( 'My Groups', 'missionary-trips-planner' ); ?></span>
                    <?php if ( $has_groups ) : ?>
                        <span class="ml-1 px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant text-[10px] font-bold"><?php echo count( $user_groups ); ?></span>
                    <?php endif; ?>
                </button>
            </div>

            <!-- MY TRIPS TAB -->
            <div id="mtp-tab-trips" class="mtp-tab-content">
                <?php if ( $has_trips ) : ?>
                <div class="space-y-4">
                    <?php foreach ( $all_registrations as $reg ) :
                        $reg_trip = get_post( $reg->trip_id );
                        if ( ! $reg_trip ) continue;
                        $reg_thumb    = get_the_post_thumbnail_url( $reg_trip->ID, 'medium' );
                        $reg_location = get_post_meta( $reg_trip->ID, '_mtp_trip_location', true );
                        $reg_date     = get_post_meta( $reg_trip->ID, '_mtp_trip_date', true );
                        $reg_cost     = get_post_meta( $reg_trip->ID, '_mtp_trip_cost', true );
                        $reg_duration = get_post_meta( $reg_trip->ID, '_mtp_trip_duration', true );
                        $reg_group    = $reg->group_id ? MTP_Database::get_group( $reg->group_id ) : null;
                        $reg_paid     = MTP_Database::get_user_total_paid( $user_id, $reg_trip->ID );
                    ?>
                        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
                            <div class="flex flex-col sm:flex-row">
                                <!-- Image -->
                                <div class="w-full sm:w-40 md:w-52 h-40 sm:h-auto flex-shrink-0 overflow-hidden">
                                    <?php if ( $reg_thumb ) : ?>
                                        <img src="<?php echo esc_url( $reg_thumb ); ?>" alt="<?php echo esc_attr( $reg_trip->post_title ); ?>" class="w-full h-full object-cover" />
                                    <?php else : ?>
                                        <div class="w-full h-full bg-surface-container flex items-center justify-center min-h-[120px]">
                                            <span class="material-symbols-outlined text-3xl text-outline-variant">flight_takeoff</span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Details -->
                                <div class="flex-1 p-4 sm:p-5 md:p-6 flex flex-col justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                            <a href="<?php echo esc_url( get_permalink( $reg_trip->ID ) ); ?>" class="text-base sm:text-lg font-bold font-headline text-primary hover:underline"><?php echo esc_html( $reg_trip->post_title ); ?></a>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider flex-shrink-0">
                                                <span class="material-symbols-outlined text-xs">check_circle</span>
                                                <?php esc_html_e( 'Joined', 'missionary-trips-planner' ); ?>
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-on-surface-variant">
                                            <?php if ( $reg_location ) : ?>
                                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary-container">location_on</span><?php echo esc_html( $reg_location ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $reg_date ) : ?>
                                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary-container">calendar_today</span><?php echo esc_html( date_i18n( 'M j, Y', strtotime( $reg_date ) ) ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( $reg_duration ) : ?>
                                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary-container">schedule</span><?php echo esc_html( $reg_duration ); ?>d</span>
                                            <?php endif; ?>
                                            <?php if ( $reg_group ) : ?>
                                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary-container">group</span><?php echo esc_html( $reg_group->group_name ); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-surface-container-high">
                                        <?php if ( $reg_cost && (float) $reg_cost > 0 ) : ?>
                                            <div class="flex items-center gap-2 mr-auto">
                                                <div class="w-20 h-1.5 rounded-full bg-surface-container-high overflow-hidden">
                                                    <?php $pay_pct = (float) $reg_cost > 0 ? min( 100, round( ( $reg_paid / (float) $reg_cost ) * 100 ) ) : 0; ?>
                                                    <div class="h-full rounded-full bg-green-500 transition-all" style="width: <?php echo esc_attr( $pay_pct ); ?>%"></div>
                                                </div>
                                                <span class="text-[10px] font-bold text-on-surface-variant">$<?php echo esc_html( number_format( $reg_paid, 0 ) ); ?>/$<?php echo esc_html( number_format( (float) $reg_cost, 0 ) ); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <button type="button"
                                                class="mtp-leave-trip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-50 text-red-600 font-bold text-xs hover:bg-red-100 active:scale-95 transition-all border-none cursor-pointer min-h-[40px]"
                                                data-trip-id="<?php echo esc_attr( $reg_trip->ID ); ?>"
                                                data-trip-title="<?php echo esc_attr( $reg_trip->post_title ); ?>">
                                            <span class="material-symbols-outlined text-sm">logout</span>
                                            <?php esc_html_e( 'Leave Trip', 'missionary-trips-planner' ); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                <div class="bg-surface-container-lowest rounded-2xl p-8 sm:p-12 text-center">
                    <span class="material-symbols-outlined text-4xl text-outline-variant mb-3">luggage</span>
                    <h4 class="text-lg font-bold font-headline text-primary mb-1"><?php esc_html_e( 'No Trips Yet', 'missionary-trips-planner' ); ?></h4>
                    <p class="text-sm text-on-surface-variant"><?php esc_html_e( 'Browse available trips below and join one to get started.', 'missionary-trips-planner' ); ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- MY GROUPS TAB -->
            <div id="mtp-tab-groups" class="mtp-tab-content hidden">
                <?php if ( $has_groups ) : ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    <?php foreach ( $user_groups as $ug ) :
                        $is_ug_leader = ( (int) $ug->leader_user_id === $user_id );
                    ?>
                        <div class="bg-surface-container-lowest rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col">
                            <div class="flex items-start justify-between mb-3">
                                <div class="w-10 h-10 rounded-xl bg-primary-container/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-lg text-primary-container">group</span>
                                </div>
                                <?php if ( $is_ug_leader ) : ?>
                                    <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 text-[9px] font-bold uppercase tracking-wider"><?php esc_html_e( 'Leader', 'missionary-trips-planner' ); ?></span>
                                <?php else : ?>
                                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[9px] font-bold uppercase tracking-wider"><?php esc_html_e( 'Member', 'missionary-trips-planner' ); ?></span>
                                <?php endif; ?>
                            </div>
                            <h4 class="text-base font-bold font-headline text-primary mb-1"><?php echo esc_html( $ug->group_name ); ?></h4>
                            <p class="text-xs text-on-surface-variant mb-3"><?php echo esc_html( $ug->trip_title ?: __( 'No trip assigned', 'missionary-trips-planner' ) ); ?></p>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant pt-3 border-t border-surface-container-high mt-auto">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">people</span><?php printf( esc_html__( '%d members', 'missionary-trips-planner' ), (int) $ug->member_count ); ?></span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">person</span><?php echo esc_html( $ug->leader_name ); ?></span>
                                <?php if ( ! $is_ug_leader ) : ?>
                                <button type="button"
                                        class="mtp-leave-group-btn ml-auto inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 font-bold text-[10px] hover:bg-red-100 active:scale-95 transition-all border-none cursor-pointer min-h-[32px]"
                                        data-group-id="<?php echo esc_attr( $ug->id ); ?>"
                                        data-group-name="<?php echo esc_attr( $ug->group_name ); ?>">
                                    <span class="material-symbols-outlined text-xs">logout</span>
                                    <?php esc_html_e( 'Leave', 'missionary-trips-planner' ); ?>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                <div class="bg-surface-container-lowest rounded-2xl p-8 sm:p-12 text-center">
                    <span class="material-symbols-outlined text-4xl text-outline-variant mb-3">groups</span>
                    <h4 class="text-lg font-bold font-headline text-primary mb-1"><?php esc_html_e( 'No Groups Yet', 'missionary-trips-planner' ); ?></h4>
                    <p class="text-sm text-on-surface-variant"><?php esc_html_e( 'Join a trip and select a group to get started.', 'missionary-trips-planner' ); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php
        // ═══════════════════════════════════════════════════════════
        // SECTION 4: BROWSE AVAILABLE TRIPS (always shown on dashboard)
        // ═══════════════════════════════════════════════════════════
        $available_trips = get_posts( array(
            'post_type'      => 'mtp_trip',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => array(
                array(
                    'key'     => '_mtp_trip_date',
                    'value'   => date( 'Y-m-d' ),
                    'compare' => '>=',
                    'type'    => 'DATE',
                ),
            ),
            'orderby'        => 'meta_value',
            'meta_key'       => '_mtp_trip_date',
            'order'          => 'ASC',
        ) );
        ?>

        <?php if ( ! $active_trip ) : ?>

        <div id="mtp-browse-trips" class="mb-10">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-2xl font-bold font-headline text-primary flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">explore</span>
                    <?php esc_html_e( 'Browse Available Trips', 'missionary-trips-planner' ); ?>
                </h3>
                <p class="text-sm text-on-surface-variant font-bold"><?php printf( esc_html__( '%d trips', 'missionary-trips-planner' ), count( $available_trips ) ); ?></p>
            </div>

            <?php if ( empty( $available_trips ) ) : ?>
                <div class="bg-surface-container-lowest rounded-3xl p-12 shadow-sm text-center max-w-xl mx-auto">
                    <span class="material-symbols-outlined text-6xl text-outline-variant mb-4">flight_takeoff</span>
                    <h3 class="text-2xl font-bold font-headline text-primary mb-2"><?php esc_html_e( 'No Trips Available', 'missionary-trips-planner' ); ?></h3>
                    <p class="text-on-surface-variant text-sm"><?php esc_html_e( 'There are no upcoming mission trips at this time. Please check back later.', 'missionary-trips-planner' ); ?></p>
                </div>
            <?php else : ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
                    <?php foreach ( $available_trips as $trip ) :
                        $trip_thumb      = get_the_post_thumbnail_url( $trip->ID, 'medium_large' );
                        $trip_location   = get_post_meta( $trip->ID, '_mtp_trip_location', true );
                        $trip_date_val   = get_post_meta( $trip->ID, '_mtp_trip_date', true );
                        $trip_cost_val   = get_post_meta( $trip->ID, '_mtp_trip_cost', true );
                        $trip_duration   = get_post_meta( $trip->ID, '_mtp_trip_duration', true );
                        $trip_max        = get_post_meta( $trip->ID, '_mtp_trip_max_participants', true );
                        $trip_excerpt    = get_the_excerpt( $trip );
                        $already_joined  = MTP_Database::get_user_registration( $user_id, $trip->ID );
                        $trip_reg_count  = MTP_Database::count_trip_registrations( $trip->ID );
                    ?>
                        <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group flex flex-col">
                            <!-- Image (linked to trip detail) -->
                            <a href="<?php echo esc_url( get_permalink( $trip->ID ) ); ?>" class="block relative h-44 sm:h-48 overflow-hidden flex-shrink-0">
                                <?php if ( $trip_thumb ) : ?>
                                    <img src="<?php echo esc_url( $trip_thumb ); ?>" alt="<?php echo esc_attr( $trip->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                <?php else : ?>
                                    <div class="w-full h-full bg-surface-container flex items-center justify-center">
                                        <span class="material-symbols-outlined text-5xl text-outline-variant">flight_takeoff</span>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                                <?php if ( $trip_date_val ) : ?>
                                    <div class="absolute top-3 left-3 px-3 py-1.5 rounded-lg bg-white/90 backdrop-blur-sm text-[11px] font-bold text-primary shadow-sm">
                                        <span class="material-symbols-outlined text-xs align-middle mr-0.5">calendar_today</span>
                                        <?php echo esc_html( date_i18n( 'M j, Y', strtotime( $trip_date_val ) ) ); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ( $already_joined ) : ?>
                                    <div class="absolute top-3 right-3 px-3 py-1.5 rounded-lg bg-green-500/90 backdrop-blur-sm text-[10px] font-bold text-white uppercase tracking-wider shadow-sm">
                                        <span class="material-symbols-outlined text-xs align-middle mr-0.5">check_circle</span>
                                        <?php esc_html_e( 'Joined', 'missionary-trips-planner' ); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ( $trip_cost_val ) : ?>
                                    <div class="absolute bottom-3 left-3">
                                        <p class="text-xl font-black font-headline text-white drop-shadow-lg">$<?php echo esc_html( number_format( (float) $trip_cost_val, 0 ) ); ?></p>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <!-- Content -->
                            <div class="p-5 sm:p-6 flex flex-col flex-1">
                                <a href="<?php echo esc_url( get_permalink( $trip->ID ) ); ?>" class="text-base sm:text-lg font-bold font-headline text-primary mb-1.5 hover:underline"><?php echo esc_html( $trip->post_title ); ?></a>
                                <p class="text-xs sm:text-sm text-on-surface-variant mb-4 line-clamp-2 leading-relaxed"><?php echo esc_html( $trip_excerpt ?: __( 'Join us on this mission trip to make a difference.', 'missionary-trips-planner' ) ); ?></p>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] text-on-surface-variant mb-5">
                                    <?php if ( $trip_location ) : ?>
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm text-primary-container">location_on</span>
                                            <?php echo esc_html( $trip_location ); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ( $trip_duration ) : ?>
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm text-primary-container">schedule</span>
                                            <?php echo esc_html( $trip_duration ); ?>d
                                        </span>
                                    <?php endif; ?>
                                    <?php if ( $trip_max ) : ?>
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm text-primary-container">people</span>
                                            <?php printf( '%d/%d', $trip_reg_count, (int) $trip_max ); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high mt-auto">
                                    <?php if ( $already_joined ) : ?>
                                        <span class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-green-50 text-green-700 font-bold text-xs">
                                            <span class="material-symbols-outlined text-sm">check_circle</span>
                                            <?php esc_html_e( 'Registered', 'missionary-trips-planner' ); ?>
                                        </span>
                                    <?php else : ?>
                                        <button type="button"
                                                class="mtp-quick-join-btn inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary-container text-white font-bold text-xs shadow-lg shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-all border-none cursor-pointer min-h-[44px]"
                                                data-trip-id="<?php echo esc_attr( $trip->ID ); ?>"
                                                data-trip-title="<?php echo esc_attr( $trip->post_title ); ?>">
                                            <span class="material-symbols-outlined text-sm">flight_takeoff</span>
                                            <?php esc_html_e( 'Join Trip', 'missionary-trips-planner' ); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php else : ?>

            <!-- Trip Info Banner -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 md:p-8 shadow-sm mb-8 flex flex-col md:flex-row md:items-center gap-6">
                <?php $thumb = get_the_post_thumbnail_url( $active_trip->ID, 'medium' ); ?>
                <?php if ( $thumb ) : ?>
                    <div class="w-full md:w-32 h-24 md:h-20 rounded-2xl overflow-hidden flex-shrink-0">
                        <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $trip_title ); ?>" class="w-full h-full object-cover" />
                    </div>
                <?php endif; ?>
                <div class="flex-1 min-w-0">
                    <h3 class="text-xl font-bold font-headline text-primary"><?php echo esc_html( $trip_title ); ?></h3>
                    <p class="text-sm text-on-surface-variant mt-1">
                        <?php if ( $trip_location ) echo esc_html( $trip_location ); ?>
                        <?php if ( $trip_location && $trip_date ) echo ' · '; ?>
                        <?php if ( $trip_date ) : ?>
                            <?php echo esc_html( $trip_location ? '' : '' ); ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="flex items-center gap-4 sm:gap-6 flex-shrink-0">
                    <?php if ( $trip_date ) : ?>
                        <div class="text-center">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"><?php esc_html_e( 'Departure Date', 'missionary-trips-planner' ); ?></p>
                            <p class="text-sm font-bold text-primary mt-1"><?php echo esc_html( date_i18n( 'F j, Y', strtotime( $trip_date ) ) ); ?></p>
                        </div>
                    <?php endif; ?>
                    <button type="button"
                            class="mtp-leave-trip-btn inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-50 text-red-600 font-bold text-xs hover:bg-red-100 active:scale-95 transition-all border-none cursor-pointer min-h-[40px]"
                            data-trip-id="<?php echo esc_attr( $active_trip->ID ); ?>"
                            data-trip-title="<?php echo esc_attr( $trip_title ); ?>">
                        <span class="material-symbols-outlined text-sm">logout</span>
                        <?php esc_html_e( 'Leave Trip', 'missionary-trips-planner' ); ?>
                    </button>
                </div>
            </div>

            <!-- Waiver / Disclaimer Form -->
            <?php if ( $waiver_url ) : ?>
            <div id="mtp-waiver-card" class="mb-8 rounded-3xl shadow-sm overflow-hidden <?php echo $waiver_completed ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'; ?>">
                <?php if ( $waiver_completed ) : ?>
                    <!-- Completed State -->
                    <div class="p-6 md:p-8 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-2xl text-green-600">verified</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold font-headline text-green-800"><?php esc_html_e( 'Waiver Form Completed', 'missionary-trips-planner' ); ?></h3>
                            <p class="text-xs text-green-600 mt-0.5">
                                <?php printf( esc_html__( 'Completed on %s', 'missionary-trips-planner' ), esc_html( date_i18n( 'F j, Y \a\t g:i A', (int) $waiver_completed ) ) ); ?>
                            </p>
                        </div>
                        <a href="<?php echo esc_url( $waiver_url ); ?>" target="_blank" rel="noopener noreferrer"
                           class="hidden md:inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-green-100 text-green-700 text-xs font-bold hover:bg-green-200 transition-colors">
                            <span class="material-symbols-outlined text-sm">open_in_new</span>
                            <?php esc_html_e( 'View Form', 'missionary-trips-planner' ); ?>
                        </a>
                    </div>
                <?php else : ?>
                    <!-- Incomplete State -->
                    <div class="p-6 md:p-8">
                        <div class="flex items-start gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-2xl text-red-600">assignment_late</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-bold font-headline text-red-800"><?php esc_html_e( 'Required: Complete Waiver & Disclaimer Form', 'missionary-trips-planner' ); ?></h3>
                                <p class="text-xs text-red-600 mt-1 leading-relaxed">
                                    <?php esc_html_e( 'You must complete the waiver and disclaimer form below before you are eligible for this trip. This form contains important legal information, health disclaimers, and emergency contact details.', 'missionary-trips-planner' ); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Embedded Google Form -->
                        <div class="rounded-2xl overflow-hidden border border-red-200 bg-white mb-6">
                            <iframe src="<?php echo esc_url( $waiver_url ); ?>"
                                    width="100%" height="600" frameborder="0" marginheight="0" marginwidth="0"
                                    class="w-full block"
                                    style="min-height:600px;">
                                <?php esc_html_e( 'Loading form…', 'missionary-trips-planner' ); ?>
                            </iframe>
                        </div>

                        <!-- External link fallback -->
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <a href="<?php echo esc_url( $waiver_url ); ?>" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:text-red-800 transition-colors">
                                <span class="material-symbols-outlined text-sm">open_in_new</span>
                                <?php esc_html_e( 'Open form in new tab', 'missionary-trips-planner' ); ?>
                            </a>
                            <div class="flex-1"></div>
                            <form id="mtp-waiver-form" class="flex items-center gap-3">
                                <input type="hidden" name="action" value="mtp_mark_waiver_complete" />
                                <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />
                                <label class="flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" id="mtp-waiver-confirm" class="rounded text-primary-container focus:ring-primary-container" required />
                                    <span class="text-xs font-bold text-on-surface"><?php esc_html_e( 'I have completed this form', 'missionary-trips-planner' ); ?></span>
                                </label>
                                <button type="submit" id="mtp-waiver-submit"
                                        class="px-6 py-2.5 rounded-xl bg-primary-container text-white font-bold text-xs shadow-lg shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-all border-none cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:scale-100"
                                        disabled>
                                    <?php esc_html_e( 'Confirm', 'missionary-trips-planner' ); ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-12 gap-6 md:gap-8">

                <?php if ( $is_leader && ! empty( $group_payments ) ) : ?>
                    <!-- LEADER: Group Financial Progress -->
                    <?php include MTP_PLUGIN_DIR . 'templates/dashboard-leader.php'; ?>
                <?php else : ?>
                    <!-- USER: Make Payment Card -->
                    <?php include MTP_PLUGIN_DIR . 'templates/dashboard-overview.php'; ?>
                <?php endif; ?>

                <!-- Countdown Orb -->
                <div class="col-span-12 lg:col-span-4 bg-primary-container text-white rounded-3xl p-8 flex flex-col items-center justify-center text-center relative overflow-hidden shadow-2xl shadow-primary-container/20">
                    <div class="w-28 h-28 rounded-full border-[8px] border-white/10 flex items-center justify-center mb-5 relative">
                        <div class="absolute inset-0 rounded-full border-[8px] border-tertiary-container border-t-transparent border-r-transparent rotate-[45deg]"></div>
                        <span class="text-3xl font-black font-headline"><?php echo esc_html( $days_until ); ?></span>
                    </div>
                    <h4 class="text-base font-bold mb-1"><?php esc_html_e( 'Days to Departure', 'missionary-trips-planner' ); ?></h4>
                    <p class="text-[11px] text-white/50 leading-relaxed px-4">
                        <?php if ( $trip_location ) : ?>
                            <?php echo esc_html( $trip_location ); ?>
                        <?php endif; ?>
                        <?php if ( $trip_date ) : ?>
                            <br/><?php echo esc_html( date_i18n( 'F j, Y', strtotime( $trip_date ) ) ); ?>
                        <?php endif; ?>
                    </p>
                    <div class="absolute bottom-0 right-0 p-3 opacity-5">
                        <span class="material-symbols-outlined text-[6rem]">flight_takeoff</span>
                    </div>
                </div>

                <?php if ( $is_leader && ! empty( $members ) ) : ?>
                    <!-- LEADER: Members Table -->
                    <div class="col-span-12 bg-surface-container-lowest rounded-3xl shadow-sm overflow-hidden">
                        <div class="px-4 sm:px-6 lg:px-8 py-4 sm:py-6 flex items-center justify-between">
                            <h3 class="text-base sm:text-lg font-bold font-headline"><?php esc_html_e( 'Team Members', 'missionary-trips-planner' ); ?></h3>
                            <span class="text-xs text-on-surface-variant font-bold"><?php printf( esc_html__( '%d members', 'missionary-trips-planner' ), $group_member_count ); ?></span>
                        </div>
                        <!-- Mobile: card list -->
                        <div class="md:hidden">
                            <?php foreach ( $group_payments as $gp ) :
                                $member_balance = max( 0, $trip_cost - (float) $gp->total_paid );
                                include MTP_PLUGIN_DIR . 'templates/partials/member-row.php';
                            endforeach; ?>
                        </div>
                        <!-- Desktop: table -->
                        <div class="overflow-x-auto hidden md:block">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-surface-container-low/30">
                                        <th class="px-4 sm:px-6 lg:px-8 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest"><?php esc_html_e( 'Name', 'missionary-trips-planner' ); ?></th>
                                        <th class="px-4 sm:px-6 lg:px-8 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest"><?php esc_html_e( 'Payment Status', 'missionary-trips-planner' ); ?></th>
                                        <th class="px-4 sm:px-6 lg:px-8 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest"><?php esc_html_e( 'Balance', 'missionary-trips-planner' ); ?></th>
                                        <th class="px-4 sm:px-6 lg:px-8 py-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-right"><?php esc_html_e( 'Actions', 'missionary-trips-planner' ); ?></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-surface-container-low">
                                    <?php foreach ( $group_payments as $gp ) :
                                        $member_balance = max( 0, $trip_cost - (float) $gp->total_paid );
                                        include MTP_PLUGIN_DIR . 'templates/partials/member-row.php';
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ( $is_leader ) : ?>
                    <!-- LEADER: Admin Checklist + Recent Updates -->
                    <div class="col-span-12 lg:col-span-6 bg-surface-container-lowest rounded-3xl p-8 shadow-sm">
                        <h3 class="text-lg font-bold font-headline flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary-container">checklist</span>
                            <?php esc_html_e( 'Admin Checklist', 'missionary-trips-planner' ); ?>
                        </h3>
                        <div class="space-y-4">
                            <?php
                            // Checklist items — dynamic based on group data
                            $checklist = array();

                            // Vaccination / docs check
                            $checklist[] = array(
                                'icon'     => 'vaccines',
                                'title'    => __( 'Vaccination Records', 'missionary-trips-planner' ),
                                'desc'     => sprintf( __( '%d members still need to upload their Yellow Fever certificates.', 'missionary-trips-planner' ), max( 0, $group_member_count - min( $group_member_count, 3 ) ) ),
                                'done'     => false,
                                'color'    => 'text-secondary',
                            );

                            // Flight booking
                            $checklist[] = array(
                                'icon'     => 'flight',
                                'title'    => __( 'Flight Booking Complete', 'missionary-trips-planner' ),
                                'desc'     => __( 'Group tickets issued.', 'missionary-trips-planner' ),
                                'done'     => true,
                                'color'    => 'text-tertiary-container',
                            );

                            // Insurance
                            $checklist[] = array(
                                'icon'     => 'verified_user',
                                'title'    => __( 'Insurance Verification', 'missionary-trips-planner' ),
                                'desc'     => __( 'Verify travel insurance for the final 2 members.', 'missionary-trips-planner' ),
                                'done'     => false,
                                'color'    => 'text-secondary',
                            );

                            foreach ( $checklist as $item ) :
                            ?>
                                <div class="flex items-start gap-4 p-4 rounded-2xl <?php echo $item['done'] ? 'bg-green-50/50' : 'bg-surface-container-low'; ?>">
                                    <div class="w-10 h-10 rounded-xl <?php echo $item['done'] ? 'bg-green-100' : 'bg-surface-container-lowest'; ?> flex items-center justify-center flex-shrink-0">
                                        <?php if ( $item['done'] ) : ?>
                                            <span class="material-symbols-outlined text-lg text-green-600">check_circle</span>
                                        <?php else : ?>
                                            <span class="material-symbols-outlined text-lg <?php echo esc_attr( $item['color'] ); ?>"><?php echo esc_html( $item['icon'] ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-on-surface <?php echo $item['done'] ? 'line-through opacity-60' : ''; ?>"><?php echo esc_html( $item['title'] ); ?></p>
                                        <p class="text-[11px] text-on-surface-variant mt-0.5"><?php echo esc_html( $item['desc'] ); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- LEADER: Recent Updates -->
                    <div class="col-span-12 lg:col-span-6 bg-surface-container-lowest rounded-3xl p-8 shadow-sm">
                        <h3 class="text-lg font-bold font-headline flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary-container">notifications</span>
                            <?php esc_html_e( 'Recent Updates', 'missionary-trips-planner' ); ?>
                        </h3>
                        <div class="space-y-4">
                            <!-- Message from mission base -->
                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-surface-container-low">
                                <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-lg text-primary-container">chat_bubble</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-on-surface"><?php esc_html_e( 'Message from Mission Base', 'missionary-trips-planner' ); ?></p>
                                    <p class="text-[11px] text-on-surface-variant mt-0.5 italic"><?php esc_html_e( '"We have confirmed the guesthouse availability for your dates..."', 'missionary-trips-planner' ); ?></p>
                                </div>
                            </div>

                            <?php
                            // Show latest payments from group members as updates
                            if ( ! empty( $group_payments ) ) :
                                $update_count = 0;
                                foreach ( $group_payments as $gp_update ) :
                                    if ( (float) $gp_update->total_paid > 0 && $update_count < 2 ) :
                                        $update_count++;
                            ?>
                                <div class="flex items-start gap-4 p-4 rounded-2xl bg-surface-container-low">
                                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-lg text-green-600">payments</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-on-surface">
                                            <?php printf( esc_html__( 'New Payment: %s', 'missionary-trips-planner' ), esc_html( $gp_update->display_name ) ); ?>
                                        </p>
                                        <p class="text-[11px] text-on-surface-variant mt-0.5">
                                            <?php printf( esc_html__( '$%s received successfully.', 'missionary-trips-planner' ), esc_html( number_format( (float) $gp_update->total_paid, 0 ) ) ); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php
                                    endif;
                                endforeach;
                            endif;
                            ?>

                            <?php if ( empty( $group_payments ) || $update_count === 0 ) : ?>
                                <div class="p-4 rounded-2xl bg-surface-container-low text-center">
                                    <p class="text-sm text-on-surface-variant"><?php esc_html_e( 'No recent updates yet.', 'missionary-trips-planner' ); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Payment History (participant only) -->
                <?php if ( ! $is_leader ) : ?>
                <div class="col-span-12 bg-surface-container-lowest rounded-3xl shadow-sm overflow-hidden">
                    <div class="px-8 py-6 flex items-center justify-between">
                        <h3 class="text-lg font-bold font-headline flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-container">receipt_long</span>
                            <?php esc_html_e( 'Payment History', 'missionary-trips-planner' ); ?>
                        </h3>
                    </div>
                    <?php
                    $my_payments = MTP_Database::get_user_payments( $user_id, $active_trip->ID );
                    if ( empty( $my_payments ) ) :
                    ?>
                        <div class="px-8 pb-8">
                            <div class="bg-surface-container-low rounded-2xl p-6 text-center">
                                <span class="material-symbols-outlined text-3xl text-outline-variant mb-2">receipt_long</span>
                                <p class="text-sm text-on-surface-variant"><?php esc_html_e( 'No payments recorded yet. Your payment history will appear here.', 'missionary-trips-planner' ); ?></p>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="px-8 pb-8 space-y-3">
                            <?php foreach ( $my_payments as $pay ) : ?>
                                <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-xl">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary-container text-lg">payments</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-on-surface">$<?php echo esc_html( number_format( (float) $pay->amount, 2 ) ); ?></p>
                                            <p class="text-[10px] text-on-surface-variant"><?php echo esc_html( date_i18n( 'M j, Y', strtotime( $pay->payment_date ) ) ); ?></p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-lg bg-green-50 text-green-700 text-[10px] font-bold uppercase tracking-wider"><?php echo esc_html( ucfirst( $pay->status ) ); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            <!-- Browse More Trips (for users with active trip) -->
            <?php if ( ! empty( $available_trips ) ) : ?>
            <div id="mtp-browse-trips" class="mt-12 pt-10 border-t border-surface-container-high">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-bold font-headline text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary-container">explore</span>
                        <?php esc_html_e( 'Browse More Trips', 'missionary-trips-planner' ); ?>
                    </h3>
                    <p class="text-sm text-on-surface-variant font-bold"><?php printf( esc_html__( '%d available', 'missionary-trips-planner' ), count( $available_trips ) ); ?></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
                    <?php foreach ( $available_trips as $trip ) :
                        $trip_thumb      = get_the_post_thumbnail_url( $trip->ID, 'medium_large' );
                        $o_trip_location = get_post_meta( $trip->ID, '_mtp_trip_location', true );
                        $o_trip_date     = get_post_meta( $trip->ID, '_mtp_trip_date', true );
                        $o_trip_cost     = get_post_meta( $trip->ID, '_mtp_trip_cost', true );
                        $o_trip_duration = get_post_meta( $trip->ID, '_mtp_trip_duration', true );
                        $o_trip_excerpt  = get_the_excerpt( $trip );
                        $o_already_joined = MTP_Database::get_user_registration( $user_id, $trip->ID );
                    ?>
                        <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group flex flex-col">
                            <a href="<?php echo esc_url( get_permalink( $trip->ID ) ); ?>" class="block relative h-44 sm:h-48 overflow-hidden flex-shrink-0">
                                <?php if ( $trip_thumb ) : ?>
                                    <img src="<?php echo esc_url( $trip_thumb ); ?>" alt="<?php echo esc_attr( $trip->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                <?php else : ?>
                                    <div class="w-full h-full bg-surface-container flex items-center justify-center">
                                        <span class="material-symbols-outlined text-5xl text-outline-variant">flight_takeoff</span>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                                <?php if ( $o_trip_date ) : ?>
                                    <div class="absolute top-3 left-3 px-3 py-1.5 rounded-lg bg-white/90 backdrop-blur-sm text-[11px] font-bold text-primary shadow-sm">
                                        <span class="material-symbols-outlined text-xs align-middle mr-0.5">calendar_today</span>
                                        <?php echo esc_html( date_i18n( 'M j, Y', strtotime( $o_trip_date ) ) ); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ( $o_already_joined ) : ?>
                                    <div class="absolute top-3 right-3 px-3 py-1.5 rounded-lg bg-green-500/90 backdrop-blur-sm text-[10px] font-bold text-white uppercase tracking-wider shadow-sm">
                                        <span class="material-symbols-outlined text-xs align-middle mr-0.5">check_circle</span>
                                        <?php esc_html_e( 'Joined', 'missionary-trips-planner' ); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ( $o_trip_cost ) : ?>
                                    <div class="absolute bottom-3 left-3">
                                        <p class="text-xl font-black font-headline text-white drop-shadow-lg">$<?php echo esc_html( number_format( (float) $o_trip_cost, 0 ) ); ?></p>
                                    </div>
                                <?php endif; ?>
                            </a>
                            <div class="p-5 sm:p-6 flex flex-col flex-1">
                                <a href="<?php echo esc_url( get_permalink( $trip->ID ) ); ?>" class="text-base sm:text-lg font-bold font-headline text-primary mb-1.5 hover:underline"><?php echo esc_html( $trip->post_title ); ?></a>
                                <p class="text-xs sm:text-sm text-on-surface-variant mb-4 line-clamp-2 leading-relaxed"><?php echo esc_html( $o_trip_excerpt ?: __( 'Join us on this mission trip.', 'missionary-trips-planner' ) ); ?></p>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] text-on-surface-variant mb-5">
                                    <?php if ( $o_trip_location ) : ?>
                                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary-container">location_on</span><?php echo esc_html( $o_trip_location ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( $o_trip_duration ) : ?>
                                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary-container">schedule</span><?php echo esc_html( $o_trip_duration ); ?>d</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high mt-auto">
                                    <?php if ( $o_already_joined ) : ?>
                                        <span class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-green-50 text-green-700 font-bold text-xs">
                                            <span class="material-symbols-outlined text-sm">check_circle</span>
                                            <?php esc_html_e( 'Registered', 'missionary-trips-planner' ); ?>
                                        </span>
                                    <?php else : ?>
                                        <button type="button"
                                                class="mtp-quick-join-btn inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary-container text-white font-bold text-xs shadow-lg shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-all border-none cursor-pointer min-h-[44px]"
                                                data-trip-id="<?php echo esc_attr( $trip->ID ); ?>"
                                                data-trip-title="<?php echo esc_attr( $trip->post_title ); ?>">
                                            <span class="material-symbols-outlined text-sm">flight_takeoff</span>
                                            <?php esc_html_e( 'Join Trip', 'missionary-trips-planner' ); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        <?php endif; ?>

        <!-- Footer -->
        <footer class="mt-16 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'About', 'missionary-trips-planner' ); ?></a>
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Privacy', 'missionary-trips-planner' ); ?></a>
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Terms', 'missionary-trips-planner' ); ?></a>
                <a href="#" class="text-[10px] text-on-surface-variant hover:text-primary transition-colors"><?php esc_html_e( 'Contact', 'missionary-trips-planner' ); ?></a>
            </div>
            <p class="text-[10px] text-outline">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Sacred Canvas Missions. All rights reserved.', 'missionary-trips-planner' ); ?></p>
        </footer>

    </div>

    <!-- Mobile Nav Bar -->
    <?php include MTP_PLUGIN_DIR . 'templates/partials/mobile-nav.php'; ?>

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- JOIN TRIP MODAL (waiver-first: shows Google Form if not done)  -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <?php if ( is_user_logged_in() ) : ?>
    <div id="mtp-quick-join-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="mtp-quick-join-overlay"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-surface-container-lowest rounded-3xl shadow-2xl w-full max-w-2xl relative my-8">
                <button type="button" id="mtp-quick-join-close" class="absolute top-4 right-4 z-10 w-9 h-9 flex items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest transition-colors border-none cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>

                <!-- Step indicator -->
                <div class="px-8 pt-8 pb-4">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-12 h-12 rounded-2xl bg-primary-container/10 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-2xl text-primary-container">flight_takeoff</span>
                        </div>
                        <div>
                            <h2 id="mtp-quick-join-title" class="text-xl font-extrabold font-headline tracking-tight text-primary"><?php esc_html_e( 'Join Mission Trip', 'missionary-trips-planner' ); ?></h2>
                            <p id="mtp-quick-join-subtitle" class="text-on-surface-variant text-sm mt-0.5"></p>
                        </div>
                    </div>
                </div>

                <div id="mtp-quick-join-messages" class="hidden mx-8 mb-4 p-4 rounded-xl text-sm font-medium"></div>

                <!-- WAIVER STEP (shown if waiver not completed) -->
                <div id="mtp-join-waiver-step" class="<?php echo $waiver_completed ? 'hidden' : ''; ?>">
                    <div class="px-8 pb-4">
                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 mb-4">
                            <p class="text-sm text-amber-800 font-medium">
                                <span class="material-symbols-outlined text-sm align-middle mr-1">info</span>
                                <?php esc_html_e( 'You must complete the waiver form below before you can join any trip. Fill it out and click Submit inside the form, then confirm below.', 'missionary-trips-planner' ); ?>
                            </p>
                        </div>
                    </div>
                    <?php if ( $waiver_url ) : ?>
                    <div class="mx-8 rounded-2xl overflow-hidden border border-surface-container-high bg-white mb-4">
                        <iframe src="<?php echo esc_url( $waiver_url ); ?>"
                                width="100%" height="550" frameborder="0" marginheight="0" marginwidth="0"
                                class="w-full block"
                                style="min-height:400px; max-height:65vh;">
                            <?php esc_html_e( 'Loading form...', 'missionary-trips-planner' ); ?>
                        </iframe>
                    </div>
                    <div class="px-8 pb-6">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <a href="<?php echo esc_url( $waiver_url ); ?>" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-container hover:underline">
                                <span class="material-symbols-outlined text-sm">open_in_new</span>
                                <?php esc_html_e( 'Open in new tab', 'missionary-trips-planner' ); ?>
                            </a>
                            <div class="flex-1"></div>
                            <form id="mtp-modal-waiver-form" class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                <input type="hidden" name="action" value="mtp_mark_waiver_complete" />
                                <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />
                                <label class="flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" id="mtp-modal-waiver-confirm" class="w-5 h-5 rounded text-primary-container focus:ring-primary-container" required />
                                    <span class="text-xs font-bold text-on-surface"><?php esc_html_e( 'I have submitted this form', 'missionary-trips-planner' ); ?></span>
                                </label>
                                <button type="submit" id="mtp-modal-waiver-submit"
                                        class="px-6 py-2.5 rounded-xl bg-primary-container text-white font-bold text-xs shadow-lg shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-all border-none cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:scale-100"
                                        disabled>
                                    <?php esc_html_e( 'Confirm & Proceed', 'missionary-trips-planner' ); ?>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- JOIN STEP (shown after waiver is done) -->
                <div id="mtp-join-confirm-step" class="<?php echo $waiver_completed ? '' : 'hidden'; ?> px-8 pb-8">
                    <div class="p-4 rounded-xl bg-green-50 border border-green-200 mb-6">
                        <p class="text-sm text-green-800 font-medium">
                            <span class="material-symbols-outlined text-sm align-middle mr-1">verified</span>
                            <?php esc_html_e( 'Waiver completed! You can now join this trip.', 'missionary-trips-planner' ); ?>
                        </p>
                    </div>

                    <!-- Optional group selection -->
                    <div id="mtp-quick-join-group-wrap" class="hidden mb-6">
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-3"><?php esc_html_e( 'Select a Group (Optional)', 'missionary-trips-planner' ); ?></p>
                        <select id="mtp-quick-join-group" name="group_id" class="w-full px-4 py-3 rounded-xl bg-surface-container-low border-none text-sm focus:ring-2 focus:ring-primary-container/30">
                            <option value=""><?php esc_html_e( 'No group / Independent', 'missionary-trips-planner' ); ?></option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="button" id="mtp-quick-join-cancel"
                                class="flex-1 py-3.5 rounded-xl bg-surface-container-high text-on-surface font-bold text-sm transition-all hover:bg-surface-container-highest border-none cursor-pointer">
                            <?php esc_html_e( 'Cancel', 'missionary-trips-planner' ); ?>
                        </button>
                        <button type="button" id="mtp-quick-join-confirm"
                                class="flex-1 py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95 border-none cursor-pointer">
                            <span class="mtp-btn-text"><?php esc_html_e( 'Join This Trip', 'missionary-trips-planner' ); ?></span>
                            <span class="mtp-btn-loading hidden inline-flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                <?php esc_html_e( 'Joining...', 'missionary-trips-planner' ); ?>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- LEAVE TRIP CONFIRMATION MODAL                                  -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <div id="mtp-leave-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="mtp-leave-overlay"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-3xl shadow-2xl w-full max-w-sm relative">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-5">
                        <span class="material-symbols-outlined text-3xl text-red-500">warning</span>
                    </div>
                    <h2 class="text-lg font-extrabold font-headline tracking-tight text-primary mb-2"><?php esc_html_e( 'Leave Trip?', 'missionary-trips-planner' ); ?></h2>
                    <p id="mtp-leave-trip-name" class="text-on-surface-variant text-sm mb-2 font-bold"></p>
                    <p class="text-on-surface-variant text-xs mb-6 leading-relaxed">
                        <?php esc_html_e( 'Are you sure you want to leave this trip? You will be removed from the trip and any group you were part of.', 'missionary-trips-planner' ); ?>
                    </p>

                    <div id="mtp-leave-messages" class="hidden mb-4 p-4 rounded-xl text-sm font-medium"></div>

                    <div class="flex gap-3">
                        <button type="button" id="mtp-leave-cancel"
                                class="flex-1 py-3 rounded-xl bg-surface-container-high text-on-surface font-bold text-sm transition-all hover:bg-surface-container-highest border-none cursor-pointer">
                            <?php esc_html_e( 'Keep Trip', 'missionary-trips-planner' ); ?>
                        </button>
                        <button type="button" id="mtp-leave-confirm"
                                class="flex-1 py-3 rounded-xl bg-red-500 text-white font-bold text-sm shadow-lg shadow-red-500/20 transition-all hover:bg-red-600 active:scale-95 border-none cursor-pointer">
                            <span class="mtp-btn-text"><?php esc_html_e( 'Leave Trip', 'missionary-trips-planner' ); ?></span>
                            <span class="mtp-btn-loading hidden inline-flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                <?php esc_html_e( 'Leaving...', 'missionary-trips-planner' ); ?>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
<script>
/* Force all parent containers of the dashboard to full-width and hide search/sidebar */
(function() {
    var el = document.querySelector('.mtp-dashboard-wrap');
    if (!el) return;
    document.body.classList.add('mtp-dashboard-page');
    /* Walk up and force full-width on every wrapper */
    var p = el.parentElement;
    while (p && p.tagName !== 'BODY' && p.tagName !== 'HTML') {
        p.style.setProperty('max-width', '100%', 'important');
        p.style.setProperty('width', '100%', 'important');
        p.style.setProperty('padding-left', '0', 'important');
        p.style.setProperty('padding-right', '0', 'important');
        p.style.setProperty('margin-left', '0', 'important');
        p.style.setProperty('margin-right', '0', 'important');
        p.style.setProperty('float', 'none', 'important');
        p.style.setProperty('display', 'block', 'important');
        p.style.setProperty('overflow-x', 'hidden', 'important');
        p = p.parentElement;
    }
    /* Hide #secondary (theme sidebar with search widget) */
    var secondary = document.getElementById('secondary');
    if (secondary) secondary.style.setProperty('display', 'none', 'important');
    /* Hide any search widgets or forms outside the dashboard */
    var searchEls = document.querySelectorAll('.search-form, .widget_search, .wp-block-search, [role="search"], form.search-form, .ast-search-menu-icon, .widget-area');
    searchEls.forEach(function(s) {
        if (!el.contains(s)) {
            s.style.setProperty('display', 'none', 'important');
        }
    });
})();
</script>
<?php
// Dashboard JS: Join flow (waiver-first), Leave trip, Browse Trips scroll
add_action( 'wp_footer', function() {
    if ( ! is_user_logged_in() ) return;
    ?>
    <script>
    jQuery(document).ready(function($) {
        var currentJoinTripId = null;
        var currentLeaveTripId = null;

        /* ─── BROWSE TRIPS: sidebar link scrolls to section ─── */
        $(document).on('click', 'a[href="#mtp-browse-trips"]', function(e) {
            e.preventDefault();
            var $target = $('#mtp-browse-trips');
            if ($target.length) {
                $('html, body').animate({ scrollTop: $target.offset().top - 80 }, 400);
            }
        });

        /* ─── JOIN TRIP FLOW ─── */
        $(document).on('click', '.mtp-quick-join-btn', function(e) {
            e.preventDefault();
            currentJoinTripId = $(this).data('trip-id');
            var tripTitle = $(this).data('trip-title');

            $('#mtp-quick-join-title').text(tripTitle);
            $('#mtp-quick-join-subtitle').text('<?php echo esc_js( __( 'Complete the steps below to join this trip.', 'missionary-trips-planner' ) ); ?>');
            $('#mtp-quick-join-messages').addClass('hidden').text('');
            $('#mtp-quick-join-confirm .mtp-btn-text').removeClass('hidden');
            $('#mtp-quick-join-confirm .mtp-btn-loading').addClass('hidden');
            $('#mtp-quick-join-confirm').prop('disabled', false);

            // Load groups for this trip
            $.ajax({
                url: mtpAjax.ajaxurl,
                type: 'POST',
                data: { action: 'mtp_get_trip_groups', nonce: mtpAjax.nonce, trip_id: currentJoinTripId },
                success: function(res) {
                    var $select = $('#mtp-quick-join-group');
                    $select.find('option:not(:first)').remove();
                    if (res.success && res.data.groups && res.data.groups.length > 0) {
                        res.data.groups.forEach(function(g) {
                            $select.append('<option value="' + g.id + '">' + g.group_name + ' (' + g.member_count + ' members)</option>');
                        });
                        $('#mtp-quick-join-group-wrap').removeClass('hidden');
                    } else {
                        $('#mtp-quick-join-group-wrap').addClass('hidden');
                    }
                }
            });

            $('#mtp-quick-join-modal').removeClass('hidden');
            $('body').css('overflow', 'hidden');
        });

        // Close join modal
        function closeJoinModal() {
            $('#mtp-quick-join-modal').addClass('hidden');
            $('body').css('overflow', '');
            currentJoinTripId = null;
        }
        $('#mtp-quick-join-close, #mtp-quick-join-overlay, #mtp-quick-join-cancel').on('click', closeJoinModal);

        // Modal waiver form: checkbox enables button
        $('#mtp-modal-waiver-confirm').on('change', function() {
            $('#mtp-modal-waiver-submit').prop('disabled', !this.checked);
        });

        // Modal waiver form: submit confirms waiver then shows join step
        $('#mtp-modal-waiver-form').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#mtp-modal-waiver-submit');
            $btn.addClass('mtp-loading').prop('disabled', true);

            $.ajax({
                url: mtpAjax.ajaxurl,
                type: 'POST',
                data: {
                    action: 'mtp_mark_waiver_complete',
                    nonce: mtpAjax.nonce
                },
                success: function(res) {
                    $btn.removeClass('mtp-loading');
                    if (res.success) {
                        // Hide waiver step, show join step
                        $('#mtp-join-waiver-step').addClass('hidden');
                        $('#mtp-join-confirm-step').removeClass('hidden');
                        // Also update the main page waiver section if visible
                        $('#mtp-waiver-section').fadeOut(300);
                    } else {
                        $btn.prop('disabled', false);
                    }
                },
                error: function() {
                    $btn.removeClass('mtp-loading').prop('disabled', false);
                }
            });
        });

        // Confirm join (after waiver)
        $('#mtp-quick-join-confirm').on('click', function() {
            if (!currentJoinTripId) return;
            var $btn = $(this);
            $btn.prop('disabled', true);
            $btn.find('.mtp-btn-text').addClass('hidden');
            $btn.find('.mtp-btn-loading').removeClass('hidden');

            var groupId = $('#mtp-quick-join-group').val() || '';

            $.ajax({
                url: mtpAjax.ajaxurl,
                type: 'POST',
                data: {
                    action: 'mtp_quick_join_trip',
                    nonce: mtpAjax.nonce,
                    trip_id: currentJoinTripId,
                    group_id: groupId
                },
                success: function(res) {
                    if (res.success) {
                        $('#mtp-quick-join-messages')
                            .removeClass('hidden bg-red-50 text-red-700')
                            .addClass('bg-green-50 text-green-700')
                            .html('<span class="material-symbols-outlined text-sm align-middle mr-1">check_circle</span> ' + res.data.message);
                        setTimeout(function() { window.location.reload(); }, 1200);
                    } else {
                        $('#mtp-quick-join-messages')
                            .removeClass('hidden bg-green-50 text-green-700')
                            .addClass('bg-red-50 text-red-700')
                            .text(res.data.message);
                        $btn.prop('disabled', false);
                        $btn.find('.mtp-btn-text').removeClass('hidden');
                        $btn.find('.mtp-btn-loading').addClass('hidden');
                    }
                },
                error: function() {
                    $('#mtp-quick-join-messages')
                        .removeClass('hidden bg-green-50 text-green-700')
                        .addClass('bg-red-50 text-red-700')
                        .text('Something went wrong. Please try again.');
                    $btn.prop('disabled', false);
                    $btn.find('.mtp-btn-text').removeClass('hidden');
                    $btn.find('.mtp-btn-loading').addClass('hidden');
                }
            });
        });

        /* ─── LEAVE TRIP FLOW ─── */
        $(document).on('click', '.mtp-leave-trip-btn', function(e) {
            e.preventDefault();
            currentLeaveTripId = $(this).data('trip-id');
            var tripTitle = $(this).data('trip-title');

            $('#mtp-leave-trip-name').text(tripTitle);
            $('#mtp-leave-messages').addClass('hidden').text('');
            $('#mtp-leave-confirm .mtp-btn-text').removeClass('hidden');
            $('#mtp-leave-confirm .mtp-btn-loading').addClass('hidden');
            $('#mtp-leave-confirm').prop('disabled', false);

            $('#mtp-leave-modal').removeClass('hidden');
            $('body').css('overflow', 'hidden');
        });

        function closeLeaveModal() {
            $('#mtp-leave-modal').addClass('hidden');
            $('body').css('overflow', '');
            currentLeaveTripId = null;
        }
        $('#mtp-leave-cancel, #mtp-leave-overlay').on('click', closeLeaveModal);

        $('#mtp-leave-confirm').on('click', function() {
            if (!currentLeaveTripId) return;
            var $btn = $(this);
            $btn.prop('disabled', true);
            $btn.find('.mtp-btn-text').addClass('hidden');
            $btn.find('.mtp-btn-loading').removeClass('hidden');

            $.ajax({
                url: mtpAjax.ajaxurl,
                type: 'POST',
                data: {
                    action: 'mtp_leave_trip',
                    nonce: mtpAjax.nonce,
                    trip_id: currentLeaveTripId
                },
                success: function(res) {
                    if (res.success) {
                        $('#mtp-leave-messages')
                            .removeClass('hidden bg-red-50 text-red-700')
                            .addClass('bg-green-50 text-green-700')
                            .html('<span class="material-symbols-outlined text-sm align-middle mr-1">check_circle</span> ' + res.data.message);
                        setTimeout(function() { window.location.reload(); }, 1000);
                    } else {
                        $('#mtp-leave-messages')
                            .removeClass('hidden bg-green-50 text-green-700')
                            .addClass('bg-red-50 text-red-700')
                            .text(res.data.message);
                        $btn.prop('disabled', false);
                        $btn.find('.mtp-btn-text').removeClass('hidden');
                        $btn.find('.mtp-btn-loading').addClass('hidden');
                    }
                },
                error: function() {
                    $('#mtp-leave-messages')
                        .removeClass('hidden bg-green-50 text-green-700')
                        .addClass('bg-red-50 text-red-700')
                        .text('Something went wrong.');
                    $btn.prop('disabled', false);
                    $btn.find('.mtp-btn-text').removeClass('hidden');
                    $btn.find('.mtp-btn-loading').addClass('hidden');
                }
            });
        });

        /* ─── TAB SWITCHING (My Trips / My Groups) ─── */
        $(document).on('click', '.mtp-tab-btn', function() {
            var tab = $(this).data('tab');
            // Update tab button styles
            $('.mtp-tab-btn').removeClass('active bg-surface-container-lowest shadow-sm text-primary').addClass('text-on-surface-variant');
            $(this).addClass('active bg-surface-container-lowest shadow-sm text-primary').removeClass('text-on-surface-variant');
            // Update badge styles
            $('.mtp-tab-btn .rounded-full').removeClass('bg-primary-container text-white').addClass('bg-surface-container-high text-on-surface-variant');
            $(this).find('.rounded-full').removeClass('bg-surface-container-high text-on-surface-variant').addClass('bg-primary-container text-white');
            // Show/hide tab content
            $('.mtp-tab-content').addClass('hidden');
            $('#mtp-tab-' + tab).removeClass('hidden');
        });

        /* ─── SIDEBAR NAV: My Trips / My Groups links switch tabs ─── */
        $(document).on('click', 'a[href="#mtp-my-trips-groups"]', function(e) {
            e.preventDefault();
            var tab = $(this).data('tab');
            var $section = $('#mtp-my-trips-groups');
            if ($section.length) {
                // Activate the correct tab
                if (tab) {
                    $('.mtp-tab-btn[data-tab="' + tab + '"]').trigger('click');
                }
                $('html, body').animate({ scrollTop: $section.offset().top - 80 }, 400);
            }
        });

        /* ─── LEAVE GROUP FLOW ─── */
        var currentLeaveGroupId = null;
        $(document).on('click', '.mtp-leave-group-btn', function(e) {
            e.preventDefault();
            currentLeaveGroupId = $(this).data('group-id');
            var groupName = $(this).data('group-name');
            if (!confirm('Are you sure you want to leave "' + groupName + '"?')) {
                currentLeaveGroupId = null;
                return;
            }
            var $btn = $(this);
            $btn.addClass('mtp-loading').prop('disabled', true);

            $.ajax({
                url: mtpAjax.ajaxurl,
                type: 'POST',
                data: {
                    action: 'mtp_leave_group',
                    nonce: mtpAjax.nonce,
                    group_id: currentLeaveGroupId
                },
                success: function(res) {
                    if (res.success) {
                        $btn.closest('.bg-surface-container-lowest').fadeOut(300, function() {
                            $(this).remove();
                        });
                        setTimeout(function() { window.location.reload(); }, 800);
                    } else {
                        alert(res.data.message || 'Failed to leave group.');
                        $btn.removeClass('mtp-loading').prop('disabled', false);
                    }
                },
                error: function() {
                    alert('Something went wrong. Please try again.');
                    $btn.removeClass('mtp-loading').prop('disabled', false);
                }
            });
        });

        /* ─── ESCAPE KEY closes any open modal ─── */
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                closeJoinModal();
                closeLeaveModal();
            }
        });
    });
    </script>
    <?php
}, 100 );
?>
