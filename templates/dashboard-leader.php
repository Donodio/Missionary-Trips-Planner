<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Leader financial progress card — Sacred Canvas Design
 * Matches Stitch "Group Leader Dashboard" screen (7cb69fa312f94362af459448a79a7a22)
 * Variables inherited from dashboard.php context:
 *   $group_total_paid, $group_total_target, $group_remaining,
 *   $group_percent, $group_member_count, $trip_title, $trip_cost
 */

// Estimate "expected soon" based on members with partial payments
$expected_soon = 0;
if ( ! empty( $group_payments ) ) {
    foreach ( $group_payments as $gp_item ) {
        $paid_so_far = (float) $gp_item->total_paid;
        if ( $paid_so_far > 0 && $paid_so_far < $trip_cost ) {
            $expected_soon += min( $paid_so_far, $trip_cost - $paid_so_far );
        }
    }
}
?>
<!-- Financial Progress (Large Card) -->
<div class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-2xl sm:rounded-3xl p-4 sm:p-8 md:p-10 shadow-sm relative overflow-hidden">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
        <div>
            <h3 class="text-xl font-bold font-headline text-primary"><?php esc_html_e( 'Financial Progress', 'missionary-trips-planner' ); ?></h3>
            <p class="text-sm text-on-surface-variant mt-1"><?php printf( esc_html__( 'Funding status for %s', 'missionary-trips-planner' ), esc_html( $trip_title ) ); ?></p>
        </div>
        <div class="text-left md:text-right">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-1"><?php esc_html_e( 'Total Collected', 'missionary-trips-planner' ); ?></p>
            <span class="text-3xl font-black text-primary font-headline">$<?php echo esc_html( number_format( $group_total_paid, 0 ) ); ?></span>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="relative h-10 w-full bg-surface-container-low rounded-2xl overflow-hidden p-1 mb-8">
        <div class="h-full bg-primary-container rounded-xl flex items-center justify-end px-4 transition-all duration-500" style="width: <?php echo esc_attr( max( 8, $group_percent ) ); ?>%">
            <?php if ( $group_percent >= 15 ) : ?>
                <span class="text-white text-[10px] font-bold whitespace-nowrap"><?php echo esc_html( $group_percent ); ?>%</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Financial Breakdown -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-surface-container-low">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Target', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-primary font-headline">$<?php echo esc_html( number_format( $group_total_target, 0 ) ); ?></p>
        </div>
        <?php if ( $expected_soon > 0 ) : ?>
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-surface-container-low">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Expected Soon', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-primary font-headline">$<?php echo esc_html( number_format( $expected_soon, 0 ) ); ?></p>
        </div>
        <?php else : ?>
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-surface-container-low">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Collected', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-primary font-headline">$<?php echo esc_html( number_format( $group_total_paid, 0 ) ); ?></p>
        </div>
        <?php endif; ?>
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-tertiary-fixed/10">
            <p class="text-[10px] font-bold text-on-tertiary-fixed-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Remaining', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-tertiary font-headline">$<?php echo esc_html( number_format( $group_remaining, 0 ) ); ?></p>
        </div>
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-surface-container-low">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Members', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-primary font-headline"><?php echo esc_html( $group_member_count ); ?></p>
        </div>
    </div>

    <!-- Background Ornament -->
    <div class="absolute top-0 right-0 w-40 h-40 bg-primary-container/3 rounded-full -mr-20 -mt-20 blur-3xl"></div>
</div>
