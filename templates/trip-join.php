<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Trip join flow template — group selection/creation.
 * Variables available from MTP_Groups::render_trip_join():
 *   $trip_id, $trip, $groups, $thumbnail_url, $trip_title, $trip_excerpt,
 *   $trip_cost, $trip_location, $trip_date
 */
?>
<div class="mtp-join-wrap bg-surface font-body text-on-surface antialiased px-4 sm:px-0">
    <div class="max-w-lg mx-auto">
        <div class="bg-surface-container-lowest rounded-2xl sm:rounded-3xl shadow-sm overflow-hidden">
            <?php if ( $thumbnail_url ) : ?>
                <div class="w-full h-44 sm:h-56 overflow-hidden">
                    <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $trip_title ); ?>" class="w-full h-full object-cover" />
                </div>
            <?php endif; ?>
            <div class="p-5 sm:p-8">
            <!-- Trip Info Header -->
            <div class="text-center mb-6 sm:mb-8">
                <h2 class="text-xl sm:text-2xl font-extrabold font-headline tracking-tight text-primary"><?php echo esc_html( $trip_title ); ?></h2>
                <?php if ( $trip_excerpt ) : ?>
                    <p class="text-on-surface-variant text-sm mt-2 mb-4"><?php echo esc_html( $trip_excerpt ); ?></p>
                <?php endif; ?>
                <div class="flex items-center justify-center gap-4 mt-3 flex-wrap">
                    <?php if ( $trip_location ) : ?>
                        <span class="flex items-center gap-1 text-xs text-on-surface-variant">
                            <span class="material-symbols-outlined text-sm">location_on</span>
                            <?php echo esc_html( $trip_location ); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ( $trip_date ) : ?>
                        <span class="flex items-center gap-1 text-xs text-on-surface-variant">
                            <span class="material-symbols-outlined text-sm">calendar_today</span>
                            <?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $trip_date ) ) ); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ( $trip_cost ) : ?>
                        <span class="flex items-center gap-1 text-xs text-on-surface-variant">
                            <span class="material-symbols-outlined text-sm">payments</span>
                            $<?php echo esc_html( number_format( (float) $trip_cost, 2 ) ); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div id="mtp-join-messages" class="hidden mb-4 p-4 rounded-xl text-sm font-medium"></div>

            <form id="mtp-join-trip-form" class="space-y-6">
                <input type="hidden" name="action" value="mtp_join_trip" />
                <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mtp_nonce' ) ); ?>" />
                <input type="hidden" name="trip_id" value="<?php echo esc_attr( $trip_id ); ?>" />

                <!-- Group Options -->
                <div>
                    <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-4"><?php esc_html_e( 'Group Selection', 'missionary-trips-planner' ); ?></p>

                    <div class="space-y-3">
                        <!-- Join existing group -->
                        <?php if ( ! empty( $groups ) ) : ?>
                        <label class="flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors mtp-group-option">
                            <input type="radio" name="group_action" value="join" class="mt-1 text-primary-container focus:ring-primary-container" />
                            <div class="flex-1">
                                <p class="text-sm font-bold"><?php esc_html_e( 'Join an existing group', 'missionary-trips-planner' ); ?></p>
                                <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'Select a group that is already part of this trip.', 'missionary-trips-planner' ); ?></p>
                                <select name="group_id" id="mtp-group-select" class="mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden">
                                    <option value=""><?php esc_html_e( 'Select group...', 'missionary-trips-planner' ); ?></option>
                                    <?php foreach ( $groups as $g ) : ?>
                                        <option value="<?php echo esc_attr( $g->id ); ?>">
                                            <?php echo esc_html( $g->group_name ); ?> (<?php printf( esc_html__( '%d members', 'missionary-trips-planner' ), $g->member_count ); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </label>
                        <?php endif; ?>

                        <!-- Create new group -->
                        <label class="flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors mtp-group-option">
                            <input type="radio" name="group_action" value="create" class="mt-1 text-primary-container focus:ring-primary-container" />
                            <div class="flex-1">
                                <p class="text-sm font-bold"><?php esc_html_e( 'Create a new group', 'missionary-trips-planner' ); ?></p>
                                <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'Start a new group and become its leader.', 'missionary-trips-planner' ); ?></p>
                                <input type="text" name="group_name" id="mtp-group-name" placeholder="<?php esc_attr_e( 'Group name...', 'missionary-trips-planner' ); ?>"
                                       class="mt-3 w-full px-4 py-2.5 rounded-xl bg-surface-container-lowest border-none text-sm focus:ring-2 focus:ring-primary-container/30 hidden" />
                            </div>
                        </label>

                        <!-- No group -->
                        <label class="flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors mtp-group-option">
                            <input type="radio" name="group_action" value="none" class="mt-1 text-primary-container focus:ring-primary-container" checked />
                            <div>
                                <p class="text-sm font-bold"><?php esc_html_e( 'Join without a group', 'missionary-trips-planner' ); ?></p>
                                <p class="text-xs text-on-surface-variant mt-1"><?php esc_html_e( 'You can join a group later from your dashboard.', 'missionary-trips-planner' ); ?></p>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" id="mtp-join-btn"
                        class="w-full py-3.5 rounded-xl bg-primary-container text-white font-bold text-sm shadow-xl shadow-primary-container/20 transition-all hover:scale-[1.02] active:scale-95">
                    <?php esc_html_e( 'Join This Trip', 'missionary-trips-planner' ); ?>
                </button>
            </form>
            </div><!-- /.p-8 -->
        </div>
    </div>
</div>
