<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Payment status badge partial.
 * Variables expected from parent:
 *   $badge_class, $badge_label
 */
?>
<span class="px-2.5 py-1 rounded-md <?php echo esc_attr( $badge_class ); ?> text-[10px] font-black uppercase"><?php echo esc_html( $badge_label ); ?></span>
