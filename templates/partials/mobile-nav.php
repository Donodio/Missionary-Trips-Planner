<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Mobile bottom navigation bar partial — Sacred Canvas Design
 * Matches Stitch "Group Leader Dashboard" mobile footer nav
 */
$dashboard_url = MTP_Auth::get_dashboard_url();
?>
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_-2px_20px_-5px_rgba(0,0,0,0.08)] flex justify-around items-center py-3 px-4 z-50" style="padding-bottom: max(12px, env(safe-area-inset-bottom));">
    <a class="flex flex-col items-center gap-0.5 text-primary-container" href="<?php echo esc_url( $dashboard_url ); ?>">
        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">dashboard</span>
        <span class="text-[9px] font-bold"><?php esc_html_e( 'Home', 'missionary-trips-planner' ); ?></span>
    </a>
    <a class="flex flex-col items-center gap-0.5 text-on-surface-variant" href="#mtp-browse-trips">
        <span class="material-symbols-outlined text-xl">flight_takeoff</span>
        <span class="text-[9px] font-bold"><?php esc_html_e( 'Trips', 'missionary-trips-planner' ); ?></span>
    </a>
    <a class="flex flex-col items-center gap-0.5 text-on-surface-variant" href="#mtp-my-trips-groups" data-tab="groups">
        <span class="material-symbols-outlined text-xl">group</span>
        <span class="text-[9px] font-bold"><?php esc_html_e( 'Groups', 'missionary-trips-planner' ); ?></span>
    </a>
    <a class="flex flex-col items-center gap-0.5 text-on-surface-variant" href="#">
        <span class="material-symbols-outlined text-xl">settings</span>
        <span class="text-[9px] font-bold"><?php esc_html_e( 'Settings', 'missionary-trips-planner' ); ?></span>
    </a>
</div>
