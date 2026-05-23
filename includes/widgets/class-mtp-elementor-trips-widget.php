<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Elementor Mission Trips Listing Widget.
 *
 * Displays a grid of available mission trips matching the
 * Sacred Canvas / Stitch Homepage card design:
 *   Image → Location → Title → Date + Duration → Divider → Price → Button
 */
class MTP_Elementor_Trips_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'mtp_trips_listing';
    }

    public function get_title() {
        return esc_html__( 'Mission Trips Listing', 'missionary-trips-planner' );
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_keywords() {
        return array( 'mission', 'trips', 'travel', 'listing', 'grid' );
    }

    public function get_style_depends() {
        return array( 'mtp-ew-trips' );
    }

    /* ═══════════════════════════════════════════════
     *  CONTROLS  — Content · Style · (Advanced auto)
     * ═══════════════════════════════════════════════ */
    protected function register_controls() {

        /* ── CONTENT ▸ Query ── */
        $this->start_controls_section( 'section_query', array(
            'label' => esc_html__( 'Query', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'posts_per_page', array(
            'label'   => esc_html__( 'Number of Trips', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
            'min'     => 1,
            'max'     => 50,
        ) );

        $this->add_control( 'columns', array(
            'label'   => esc_html__( 'Columns', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => array(
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
            ),
        ) );

        $this->add_control( 'orderby', array(
            'label'   => esc_html__( 'Order By', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'date',
            'options' => array(
                'date'       => esc_html__( 'Date Published', 'missionary-trips-planner' ),
                'title'      => esc_html__( 'Title', 'missionary-trips-planner' ),
                'menu_order' => esc_html__( 'Menu Order', 'missionary-trips-planner' ),
                'rand'       => esc_html__( 'Random', 'missionary-trips-planner' ),
            ),
        ) );

        $this->add_control( 'order', array(
            'label'   => esc_html__( 'Order', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => array(
                'ASC'  => esc_html__( 'Ascending', 'missionary-trips-planner' ),
                'DESC' => esc_html__( 'Descending', 'missionary-trips-planner' ),
            ),
        ) );

        $this->end_controls_section();

        /* ── CONTENT ▸ Display ── */
        $this->start_controls_section( 'section_content', array(
            'label' => esc_html__( 'Display', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'show_image', array(
            'label'     => esc_html__( 'Show Image', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'show_location', array(
            'label'     => esc_html__( 'Show Location', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'show_date', array(
            'label'     => esc_html__( 'Show Date', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'show_duration', array(
            'label'     => esc_html__( 'Show Duration', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'show_price', array(
            'label'     => esc_html__( 'Show Price', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'price_label', array(
            'label'     => esc_html__( 'Price Label', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => esc_html__( 'All-inclusive', 'missionary-trips-planner' ),
            'condition' => array( 'show_price' => 'yes' ),
        ) );

        $this->add_control( 'show_excerpt', array(
            'label'     => esc_html__( 'Show Excerpt', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
            'label_on'  => esc_html__( 'Yes', 'missionary-trips-planner' ),
            'label_off' => esc_html__( 'No', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'excerpt_length', array(
            'label'     => esc_html__( 'Excerpt Length (characters)', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::NUMBER,
            'default'   => 100,
            'min'       => 30,
            'max'       => 300,
            'condition' => array( 'show_excerpt' => 'yes' ),
        ) );

        $this->add_control( 'button_text', array(
            'label'   => esc_html__( 'Button Text', 'missionary-trips-planner' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => esc_html__( 'Join This Trip', 'missionary-trips-planner' ),
        ) );

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════
         *  STYLE TAB
         * ═══════════════════════════════════════════════ */

        /* ── STYLE ▸ Card ── */
        $this->start_controls_section( 'section_style_card', array(
            'label' => esc_html__( 'Card', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'card_bg_color', array(
            'label'     => esc_html__( 'Background Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card' => 'background-color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'card_border_radius', array(
            'label'      => esc_html__( 'Border Radius', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', '%' ),
            'default'    => array(
                'top'    => '0',
                'right'  => '0',
                'bottom' => '0',
                'left'   => '0',
                'unit'   => 'px',
            ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array(
            'name'     => 'card_border',
            'selector' => '{{WRAPPER}} .mtp-ew-card',
        ) );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), array(
            'name'     => 'card_shadow',
            'selector' => '{{WRAPPER}} .mtp-ew-card',
        ) );

        $this->add_responsive_control( 'card_padding', array(
            'label'      => esc_html__( 'Content Padding', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em' ),
            'default'    => array(
                'top'    => '20',
                'right'  => '24',
                'bottom' => '24',
                'left'   => '24',
                'unit'   => 'px',
            ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->add_responsive_control( 'card_gap', array(
            'label'      => esc_html__( 'Gap Between Cards', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
            'default'    => array( 'size' => 30, 'unit' => 'px' ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-grid' => 'gap: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        /* ── STYLE ▸ Image ── */
        $this->start_controls_section( 'section_style_image', array(
            'label' => esc_html__( 'Image', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_responsive_control( 'image_height', array(
            'label'      => esc_html__( 'Height', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 100, 'max' => 600 ) ),
            'default'    => array( 'size' => 256, 'unit' => 'px' ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-img' => 'height: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'image_border_radius', array(
            'label'      => esc_html__( 'Border Radius', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', '%' ),
            'default'    => array(
                'top'    => '0',
                'right'  => '0',
                'bottom' => '0',
                'left'   => '0',
                'unit'   => 'px',
            ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        /* ── STYLE ▸ Location ── */
        $this->start_controls_section( 'section_style_location', array(
            'label' => esc_html__( 'Location', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'location_color', array(
            'label'     => esc_html__( 'Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#735c00',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-location' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'location_typography',
            'selector' => '{{WRAPPER}} .mtp-ew-card-location',
        ) );

        $this->end_controls_section();

        /* ── STYLE ▸ Title ── */
        $this->start_controls_section( 'section_style_title', array(
            'label' => esc_html__( 'Title', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'title_color', array(
            'label'     => esc_html__( 'Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#000209',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-title' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .mtp-ew-card-title',
        ) );

        $this->add_responsive_control( 'title_spacing', array(
            'label'      => esc_html__( 'Bottom Spacing', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
            'default'    => array( 'size' => 8, 'unit' => 'px' ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        /* ── STYLE ▸ Meta (Date / Duration / Price) ── */
        $this->start_controls_section( 'section_style_meta', array(
            'label' => esc_html__( 'Date & Price', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'meta_color', array(
            'label'     => esc_html__( 'Date / Duration Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#44474e',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-meta' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'meta_typography',
            'selector' => '{{WRAPPER}} .mtp-ew-card-meta',
        ) );

        $this->add_control( 'divider_color', array(
            'label'     => esc_html__( 'Divider Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#c4c6cf',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-divider' => 'background-color: {{VALUE}};',
            ),
            'separator' => 'before',
        ) );

        $this->add_control( 'price_color', array(
            'label'     => esc_html__( 'Price Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#000209',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-price' => 'color: {{VALUE}};',
            ),
            'separator' => 'before',
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'price_typography',
            'selector' => '{{WRAPPER}} .mtp-ew-card-price',
        ) );

        $this->add_control( 'price_label_color', array(
            'label'     => esc_html__( 'Price Label Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#44474e',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-price-label' => 'color: {{VALUE}};',
            ),
        ) );

        $this->end_controls_section();

        /* ── STYLE ▸ Excerpt ── */
        $this->start_controls_section( 'section_style_excerpt', array(
            'label' => esc_html__( 'Excerpt', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'excerpt_color', array(
            'label'     => esc_html__( 'Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#44474e',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-excerpt' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'excerpt_typography',
            'selector' => '{{WRAPPER}} .mtp-ew-card-excerpt',
        ) );

        $this->add_responsive_control( 'excerpt_spacing', array(
            'label'      => esc_html__( 'Bottom Spacing', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
            'default'    => array( 'size' => 16, 'unit' => 'px' ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-excerpt' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        /* ── STYLE ▸ Button ── */
        $this->start_controls_section( 'section_style_button', array(
            'label' => esc_html__( 'Button', 'missionary-trips-planner' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'button_typography',
            'selector' => '{{WRAPPER}} .mtp-ew-card-btn',
        ) );

        $this->start_controls_tabs( 'button_style_tabs' );

        $this->start_controls_tab( 'button_normal', array(
            'label' => esc_html__( 'Normal', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'button_text_color', array(
            'label'     => esc_html__( 'Text Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#000209',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-btn' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'button_bg_color', array(
            'label'     => esc_html__( 'Background Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#e7e8e9',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card-btn' => 'background-color: {{VALUE}};',
            ),
        ) );

        $this->end_controls_tab();

        $this->start_controls_tab( 'button_hover', array(
            'label' => esc_html__( 'Hover', 'missionary-trips-planner' ),
        ) );

        $this->add_control( 'button_text_color_hover', array(
            'label'     => esc_html__( 'Text Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card:hover .mtp-ew-card-btn' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'button_bg_color_hover', array(
            'label'     => esc_html__( 'Background Color', 'missionary-trips-planner' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#000209',
            'selectors' => array(
                '{{WRAPPER}} .mtp-ew-card:hover .mtp-ew-card-btn' => 'background-color: {{VALUE}};',
            ),
        ) );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control( 'button_border_radius', array(
            'label'      => esc_html__( 'Border Radius', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', '%' ),
            'default'    => array(
                'top'    => '0',
                'right'  => '0',
                'bottom' => '0',
                'left'   => '0',
                'unit'   => 'px',
            ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
            'separator'  => 'before',
        ) );

        $this->add_responsive_control( 'button_padding', array(
            'label'      => esc_html__( 'Padding', 'missionary-trips-planner' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em' ),
            'default'    => array(
                'top'    => '14',
                'right'  => '20',
                'bottom' => '14',
                'left'   => '20',
                'unit'   => 'px',
            ),
            'selectors'  => array(
                '{{WRAPPER}} .mtp-ew-card-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();
    }

    /* ═══════════════════════════════════════════════
     *  RENDER
     * ═══════════════════════════════════════════════ */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $args = array(
            'post_type'      => 'mtp_trip',
            'post_status'    => 'publish',
            'posts_per_page' => intval( $settings['posts_per_page'] ),
            'orderby'        => $settings['orderby'],
            'order'          => $settings['order'],
        );

        $trips = new \WP_Query( $args );

        if ( ! $trips->have_posts() ) {
            echo '<p style="text-align:center;padding:40px 0;color:#44474e;">' . esc_html__( 'No mission trips available at this time.', 'missionary-trips-planner' ) . '</p>';
            return;
        }

        $columns = intval( $settings['columns'] );
        ?>
        <div class="mtp-ew-grid" style="display:grid;grid-template-columns:repeat(<?php echo esc_attr( $columns ); ?>,1fr);">
            <?php while ( $trips->have_posts() ) : $trips->the_post();
                $trip_id   = get_the_ID();
                $location  = get_post_meta( $trip_id, '_mtp_trip_location', true );
                $date_raw  = get_post_meta( $trip_id, '_mtp_trip_date', true );
                $end_raw   = get_post_meta( $trip_id, '_mtp_trip_end_date', true );
                $cost      = get_post_meta( $trip_id, '_mtp_trip_cost', true );
                $permalink = get_permalink( $trip_id );
                $thumb_url = get_the_post_thumbnail_url( $trip_id, 'large' );

                // Format date
                $date_display = '';
                if ( $date_raw ) {
                    $date_display = date_i18n( 'M d, Y', strtotime( $date_raw ) );
                }

                // Calculate duration
                $duration = '';
                if ( $date_raw && $end_raw ) {
                    $d1   = new \DateTime( $date_raw );
                    $d2   = new \DateTime( $end_raw );
                    $diff = $d1->diff( $d2 );
                    $days = max( 1, $diff->days );
                    $duration = sprintf( _n( '%d Day', '%d Days', $days, 'missionary-trips-planner' ), $days );
                }
            ?>
            <div class="mtp-ew-card">
                <?php if ( 'yes' === $settings['show_image'] && $thumb_url ) : ?>
                    <div class="mtp-ew-card-img">
                        <img src="<?php echo esc_url( $thumb_url ); ?>"
                             alt="<?php echo esc_attr( get_the_title() ); ?>" />
                    </div>
                <?php endif; ?>

                <div class="mtp-ew-card-body">
                    <h3 class="mtp-ew-card-title"><?php the_title(); ?></h3>

                    <?php if ( 'yes' === $settings['show_excerpt'] ) :
                        $raw_excerpt = get_the_excerpt() ?: wp_strip_all_tags( get_the_content() );
                        $max_chars   = intval( $settings['excerpt_length'] );
                        $short       = mb_strlen( $raw_excerpt ) > $max_chars ? mb_substr( $raw_excerpt, 0, $max_chars ) . '…' : $raw_excerpt;
                    ?>
                        <div class="mtp-ew-card-excerpt">
                            <?php echo esc_html( $short ); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Build single meta line: location · date · price
                    $meta_parts = array();
                    if ( 'yes' === $settings['show_location'] && $location ) {
                        $meta_parts[] = '<span class="mtp-ew-card-meta"><span class="material-symbols-outlined mtp-ew-meta-icon">location_on</span> ' . esc_html( $location ) . '</span>';
                    }
                    if ( 'yes' === $settings['show_date'] && $date_display ) {
                        $meta_parts[] = '<span class="mtp-ew-card-meta"><span class="material-symbols-outlined mtp-ew-meta-icon">calendar_month</span> ' . esc_html( $date_display ) . '</span>';
                    }
                    if ( 'yes' === $settings['show_price'] && $cost ) {
                        $meta_parts[] = '<span class="mtp-ew-card-meta mtp-ew-card-price"><span class="material-symbols-outlined mtp-ew-meta-icon">payments</span> $' . esc_html( number_format( (float) $cost, 0 ) ) . '</span>';
                    }
                    if ( ! empty( $meta_parts ) ) :
                    ?>
                        <div class="mtp-ew-card-meta-row" style="display:flex;align-items:center;flex-wrap:wrap;gap:4px 8px;font-size:11px;margin-bottom:12px;">
                            <?php echo implode( '<span class="mtp-ew-meta-dot" style="opacity:0.3;">·</span>', $meta_parts ); ?>
                        </div>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( $permalink ); ?>" class="mtp-ew-card-btn">
                        <?php echo esc_html( $settings['button_text'] ); ?>
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php
        wp_reset_postdata();
    }
}
