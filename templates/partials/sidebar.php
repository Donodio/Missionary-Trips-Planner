<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Sidebar navigation partial — Sacred Canvas Design
 * Matches Stitch "Participant Dashboard" sidebar
 * Variables available from parent dashboard.php:
 *   $user_display, $user_initials, $avatar_url, $group_name,
 *   $is_leader, $logout_url
 */
$dashboard_url = MTP_Auth::get_dashboard_url();
?>
<aside class="h-screen w-64 fixed left-0 top-0 bg-surface-container-low flex-col p-5 z-40 hidden md:flex">
    <!-- Brand -->
    <div class="px-3 pt-6 pb-8">
        <div class="flex items-center gap-3 mb-1">
            <div class="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined text-lg text-white">flight_takeoff</span>
            </div>
            <div>
                <h1 class="text-sm font-bold text-primary font-headline tracking-tight"><?php esc_html_e( 'Missionary Portal', 'missionary-trips-planner' ); ?></h1>
                <p class="text-[9px] uppercase tracking-[0.15em] text-on-surface-variant font-bold"><?php esc_html_e( 'Global Outreach', 'missionary-trips-planner' ); ?></p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-1">
        <a class="flex items-center gap-3 px-4 py-3 bg-surface-container-lowest shadow-sm rounded-xl text-primary font-bold text-sm transition-all duration-200 hover:translate-x-1" href="<?php echo esc_url( $dashboard_url ); ?>">
            <span class="material-symbols-outlined text-xl">dashboard</span>
            <?php esc_html_e( 'Overview', 'missionary-trips-planner' ); ?>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant rounded-xl text-sm transition-all duration-200 hover:bg-surface-container-lowest/60 hover:translate-x-1" href="#mtp-browse-trips">
            <span class="material-symbols-outlined text-xl">flight_takeoff</span>
            <?php esc_html_e( 'Browse Trips', 'missionary-trips-planner' ); ?>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant rounded-xl text-sm transition-all duration-200 hover:bg-surface-container-lowest/60 hover:translate-x-1" href="#mtp-my-trips-groups" data-tab="trips">
            <span class="material-symbols-outlined text-xl">luggage</span>
            <?php esc_html_e( 'My Trips', 'missionary-trips-planner' ); ?>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant rounded-xl text-sm transition-all duration-200 hover:bg-surface-container-lowest/60 hover:translate-x-1" href="#mtp-my-trips-groups" data-tab="groups">
            <span class="material-symbols-outlined text-xl">groups</span>
            <?php esc_html_e( 'My Groups', 'missionary-trips-planner' ); ?>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant rounded-xl text-sm transition-all duration-200 hover:bg-surface-container-lowest/60 hover:translate-x-1" href="#">
            <span class="material-symbols-outlined text-xl">payments</span>
            <?php esc_html_e( 'Finances', 'missionary-trips-planner' ); ?>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant rounded-xl text-sm transition-all duration-200 hover:bg-surface-container-lowest/60 hover:translate-x-1" href="#">
            <span class="material-symbols-outlined text-xl">settings</span>
            <?php esc_html_e( 'Settings', 'missionary-trips-planner' ); ?>
        </a>
    </nav>

    <!-- User Profile -->
    <div class="mt-auto pt-6">
        <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-surface-container-lowest/50">
            <div class="w-9 h-9 rounded-full bg-primary-container flex items-center justify-center text-white font-bold text-xs overflow-hidden flex-shrink-0">
                <?php if ( $avatar_url ) : ?>
                    <img class="w-full h-full object-cover" src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $user_display ); ?>" />
                <?php else : ?>
                    <?php echo esc_html( $user_initials ); ?>
                <?php endif; ?>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-bold text-on-surface truncate"><?php echo esc_html( $user_display ); ?></p>
                <p class="text-[10px] text-on-surface-variant">
                    <?php echo $is_leader ? esc_html__( 'Group Leader', 'missionary-trips-planner' ) : esc_html__( 'Participant', 'missionary-trips-planner' ); ?>
                </p>
            </div>
        </div>
    </div>
</aside>
