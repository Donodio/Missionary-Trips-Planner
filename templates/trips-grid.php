<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Trips Grid Template - Browse Trips
 * Compact card layout: thumbnail, title, excerpt, location+date+price, CTA button
 */

// Get all published trips
$trips = get_posts( array(
    'post_type'   => 'mtp_trip',
    'numberposts' => -1,
    'post_status' => 'publish',
    'orderby'     => 'meta_value',
    'meta_key'    => '_mtp_trip_date',
    'order'       => 'ASC',
) );
?>
<div class="mtp-trips-grid-wrap font-body text-on-surface antialiased">

    <?php if ( ! empty( $trips ) ) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ( $trips as $trip ) :
                $trip_id    = $trip->ID;
                $thumbnail  = get_the_post_thumbnail_url( $trip_id, 'medium_large' );
                $location   = get_post_meta( $trip_id, '_mtp_trip_location', true );
                $start_date = get_post_meta( $trip_id, '_mtp_trip_date', true );
                $cost       = get_post_meta( $trip_id, '_mtp_trip_cost', true );
                $raw_excerpt = $trip->post_excerpt ? $trip->post_excerpt : wp_strip_all_tags( $trip->post_content );
                $excerpt     = mb_strlen( $raw_excerpt ) > 100 ? mb_substr( $raw_excerpt, 0, 100 ) . '...' : $raw_excerpt;

                // Format date
                $date_display = $start_date ? date_i18n( 'M j, Y', strtotime( $start_date ) ) : '';
            ?>

            <article class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">

                <!-- Thumbnail -->
                <div class="relative h-56 overflow-hidden">
                    <?php if ( $thumbnail ) : ?>
                        <img src="<?php echo esc_url( $thumbnail ); ?>"
                             alt="<?php echo esc_attr( $trip->post_title ); ?>"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    <?php else : ?>
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-5xl text-gray-300">flight_takeoff</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Content -->
                <div class="px-6 pt-5 pb-6">

                    <!-- Title -->
                    <h3 class="text-2xl font-bold text-gray-900 mb-2 leading-snug group-hover:text-blue-900 transition-colors">
                        <?php echo esc_html( $trip->post_title ); ?>
                    </h3>

                    <!-- Excerpt -->
                    <?php if ( $excerpt ) : ?>
                        <p class="text-base text-gray-500 mb-4 leading-relaxed">
                            <?php echo esc_html( $excerpt ); ?>
                        </p>
                    <?php endif; ?>

                    <!-- Location · Date · Price — single line -->
                    <div class="flex items-center flex-wrap gap-x-2 gap-y-1 text-sm text-gray-500 font-medium mb-5">
                        <?php if ( $location ) : ?>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size:18px;">location_on</span>
                                <?php echo esc_html( $location ); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ( $location && $date_display ) : ?>
                            <span>&middot;</span>
                        <?php endif; ?>
                        <?php if ( $date_display ) : ?>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size:18px;">calendar_today</span>
                                <?php echo esc_html( $date_display ); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ( $cost && ( $location || $date_display ) ) : ?>
                            <span>&middot;</span>
                        <?php endif; ?>
                        <?php if ( $cost ) : ?>
                            <span class="font-bold text-gray-700">$<?php echo esc_html( number_format( (float) $cost, 0 ) ); ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- CTA Button -->
                    <a href="<?php echo esc_url( get_permalink( $trip_id ) ); ?>"
                       class="block w-full text-center py-4 rounded-lg bg-gray-900 text-white text-lg font-bold hover:bg-gray-800 transition-colors no-underline">
                        <?php esc_html_e( 'Join This Trip', 'missionary-trips-planner' ); ?>
                    </a>
                </div>
            </article>

            <?php endforeach; ?>
        </div>
    <?php else : ?>

        <!-- Empty State -->
        <div class="text-center py-12">
            <span class="material-symbols-outlined text-4xl text-gray-300 mb-3">flight_takeoff</span>
            <h3 class="text-lg font-bold text-gray-700 mb-1"><?php esc_html_e( 'No Trips Available', 'missionary-trips-planner' ); ?></h3>
            <p class="text-sm text-gray-400"><?php esc_html_e( 'Check back soon for upcoming mission opportunities.', 'missionary-trips-planner' ); ?></p>
        </div>

    <?php endif; ?>

</div>
