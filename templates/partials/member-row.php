<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Single member row for the leader's team members table.
 * Variables available from parent loop:
 *   $gp->user_id, $gp->display_name, $gp->user_email, $gp->total_paid
 *   $member_balance, $trip_cost, $active_group
 */
$member_avatar = get_avatar_url( $gp->user_id, array( 'size' => 72 ) );
$member_initials = strtoupper( mb_substr( $gp->display_name, 0, 1 ) );

// Determine payment status
$paid_float = (float) $gp->total_paid;
if ( $member_balance <= 0 && $trip_cost > 0 ) {
    $badge_class = 'bg-green-100 text-green-700';
    $badge_label = __( 'Fully Funded', 'missionary-trips-planner' );
} elseif ( $paid_float > 0 ) {
    $badge_class = 'bg-amber-100 text-amber-700';
    $badge_label = __( 'Partial', 'missionary-trips-planner' );
} else {
    $badge_class = 'bg-rose-100 text-rose-700';
    $badge_label = __( 'Awaiting Deposit', 'missionary-trips-planner' );
}
?>
<tr class="group hover:bg-surface-container-low/10 transition-colors hidden md:table-row">
    <td class="px-4 sm:px-6 lg:px-8 py-4 lg:py-5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center overflow-hidden flex-shrink-0">
                <?php if ( $member_avatar ) : ?>
                    <img class="w-full h-full object-cover" src="<?php echo esc_url( $member_avatar ); ?>" alt="<?php echo esc_attr( $gp->display_name ); ?>" />
                <?php else : ?>
                    <span class="text-xs font-bold text-primary-container"><?php echo esc_html( $member_initials ); ?></span>
                <?php endif; ?>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-on-surface truncate"><?php echo esc_html( $gp->display_name ); ?></p>
                <p class="text-[10px] text-on-surface-variant truncate"><?php echo esc_html( $gp->user_email ); ?></p>
            </div>
        </div>
    </td>
    <td class="px-4 sm:px-6 lg:px-8 py-4 lg:py-5">
        <?php include MTP_PLUGIN_DIR . 'templates/partials/payment-badge.php'; ?>
    </td>
    <td class="px-4 sm:px-6 lg:px-8 py-4 lg:py-5 text-sm font-medium text-on-surface">$<?php echo esc_html( number_format( $member_balance, 2 ) ); ?></td>
    <td class="px-4 sm:px-6 lg:px-8 py-4 lg:py-5 text-right">
        <div class="flex items-center justify-end gap-2 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
            <?php if ( $active_group && (int) $active_group->leader_user_id !== (int) $gp->user_id ) : ?>
                <button class="mtp-remove-member p-2 text-on-surface-variant hover:text-error transition-colors"
                        data-group-id="<?php echo esc_attr( $active_group->id ); ?>"
                        data-member-id="<?php echo esc_attr( $gp->user_id ); ?>"
                        title="<?php esc_attr_e( 'Remove member', 'missionary-trips-planner' ); ?>">
                    <span class="material-symbols-outlined text-xl">person_remove</span>
                </button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<!-- Mobile card view (shown < md) -->
<div class="md:hidden flex items-center gap-3 p-4 border-b border-surface-container-low">
    <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center overflow-hidden flex-shrink-0">
        <?php if ( $member_avatar ) : ?>
            <img class="w-full h-full object-cover" src="<?php echo esc_url( $member_avatar ); ?>" alt="<?php echo esc_attr( $gp->display_name ); ?>" />
        <?php else : ?>
            <span class="text-xs font-bold text-primary-container"><?php echo esc_html( $member_initials ); ?></span>
        <?php endif; ?>
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-bold text-on-surface truncate"><?php echo esc_html( $gp->display_name ); ?></p>
        <div class="flex items-center gap-2 mt-1">
            <?php include MTP_PLUGIN_DIR . 'templates/partials/payment-badge.php'; ?>
            <span class="text-xs text-on-surface-variant">$<?php echo esc_html( number_format( $member_balance, 2 ) ); ?></span>
        </div>
    </div>
    <?php if ( $active_group && (int) $active_group->leader_user_id !== (int) $gp->user_id ) : ?>
        <button class="mtp-remove-member p-2 text-on-surface-variant hover:text-error transition-colors flex-shrink-0"
                data-group-id="<?php echo esc_attr( $active_group->id ); ?>"
                data-member-id="<?php echo esc_attr( $gp->user_id ); ?>">
            <span class="material-symbols-outlined text-lg">person_remove</span>
        </button>
    <?php endif; ?>
</div>
