<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * User payment overview card — Sacred Canvas Design
 * Matches Stitch "Participant Dashboard" Make Payment section
 * Variables inherited from dashboard.php context.
 */
?>
<!-- Make Payment Card (Large) -->
<div class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-2xl sm:rounded-3xl p-4 sm:p-8 md:p-10 shadow-sm relative overflow-hidden">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
        <div>
            <h3 class="text-xl font-bold font-headline text-primary"><?php esc_html_e( 'Make Payment', 'missionary-trips-planner' ); ?></h3>
            <p class="text-sm text-on-surface-variant mt-1"><?php esc_html_e( 'Keep your mission on track by securing your next installment.', 'missionary-trips-planner' ); ?></p>
        </div>
    </div>

    <!-- Encouraging Message -->
    <?php if ( $percent_paid > 0 && $percent_paid < 100 ) : ?>
        <div class="bg-tertiary-fixed/20 rounded-2xl px-5 py-3 mb-6">
            <p class="text-xs text-on-tertiary-fixed-variant">
                <?php printf(
                    esc_html__( 'You are %s to your full support goal. God is providing!', 'missionary-trips-planner' ),
                    $percent_paid >= 50 ? esc_html__( 'halfway', 'missionary-trips-planner' ) : esc_html( $percent_paid . '%' )
                ); ?>
            </p>
        </div>
    <?php elseif ( $percent_paid >= 100 ) : ?>
        <div class="bg-green-50 rounded-2xl px-5 py-3 mb-6">
            <p class="text-xs text-green-700 font-bold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">check_circle</span>
                <?php esc_html_e( 'Fully funded! Your mission is fully supported.', 'missionary-trips-planner' ); ?>
            </p>
        </div>
    <?php endif; ?>

    <!-- Progress Bar -->
    <div class="relative h-10 w-full bg-surface-container-low rounded-2xl overflow-hidden p-1 mb-8">
        <div class="h-full bg-primary-container rounded-xl flex items-center justify-end px-4 transition-all duration-500" style="width: <?php echo esc_attr( max( 8, $percent_paid ) ); ?>%">
            <?php if ( $percent_paid >= 15 ) : ?>
                <span class="text-white text-[10px] font-bold whitespace-nowrap"><?php echo esc_html( $percent_paid ); ?>%</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Financial Breakdown -->
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-surface-container-low">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Total Cost', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-primary font-headline">$<?php echo esc_html( number_format( $trip_cost, 0 ) ); ?></p>
        </div>
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-surface-container-low">
            <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Paid', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-primary font-headline">$<?php echo esc_html( number_format( $total_paid, 0 ) ); ?></p>
        </div>
        <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-tertiary-fixed/10">
            <p class="text-[10px] font-bold text-on-tertiary-fixed-variant uppercase tracking-widest mb-2"><?php esc_html_e( 'Remaining', 'missionary-trips-planner' ); ?></p>
            <p class="text-lg sm:text-2xl font-black text-tertiary font-headline">$<?php echo esc_html( number_format( $remaining, 0 ) ); ?></p>
        </div>
    </div>

    <!-- Context Note -->
    <?php if ( $total_paid > 0 ) : ?>
        <p class="text-[11px] text-on-surface-variant mt-6">
            <?php printf( esc_html__( 'Your $%s has already covered logistical prep and local clinic supplies.', 'missionary-trips-planner' ), esc_html( number_format( $total_paid, 0 ) ) ); ?>
        </p>
    <?php endif; ?>

    <!-- Background Ornament -->
    <div class="absolute top-0 right-0 w-40 h-40 bg-primary-container/3 rounded-full -mr-20 -mt-20 blur-3xl"></div>
</div>
