<?php
/**
 * Full-page template for single Mission Trip posts.
 *
 * Uses the theme's header & footer for consistent branding, but renders
 * the trip content full-width without sidebar, post navigation, or entry meta.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<style>
/* ══════════════════════════════════════════════════════
   Mission Trip Detail — Theme Override Styles
   Forces full-width, centered layout on any theme
   ══════════════════════════════════════════════════════ */

/* ── Hide ALL theme sidebar, post nav, entry meta ── */
body.single-mtp_trip #secondary,
body.single-mtp_trip .sidebar,
body.single-mtp_trip .widget-area,
body.single-mtp_trip aside,
body.single-mtp_trip .post-navigation,
body.single-mtp_trip .nav-links,
body.single-mtp_trip .navigation,
body.single-mtp_trip .entry-meta,
body.single-mtp_trip .entry-footer,
body.single-mtp_trip .post-thumbnail,
body.single-mtp_trip .entry-title,
body.single-mtp_trip .page-title,
body.single-mtp_trip .ast-single-post-order,
body.single-mtp_trip .ast-author-box,
body.single-mtp_trip .comments-area,
body.single-mtp_trip .ast-breadcrumbs-wrapper,
body.single-mtp_trip .ast-single-related-posts-container,
body.single-mtp_trip .search-form,
body.single-mtp_trip .widget_search,
body.single-mtp_trip .wp-block-search,
body.single-mtp_trip [role="search"],
body.single-mtp_trip .ast-search-menu-icon {
    display: none !important;
}

/* Remove theme background from site-content */
body.single-mtp_trip .site-content {
    background: transparent !important;
    padding-top: 0 !important;
}
body.single-mtp_trip .ast-container {
    display: block !important;
}
body.single-mtp_trip.ast-separate-container .site-content {
    background: transparent !important;
}

/* ── Force every wrapper to full-width, no floats ── */
body.single-mtp_trip .site-content,
body.single-mtp_trip .ast-container,
body.single-mtp_trip .ast-separate-container,
body.single-mtp_trip .ast-right-sidebar .ast-container,
body.single-mtp_trip .ast-left-sidebar .ast-container,
body.single-mtp_trip .ast-two-container,
body.single-mtp_trip #primary,
body.single-mtp_trip .content-area,
body.single-mtp_trip .site-main,
body.single-mtp_trip main,
body.single-mtp_trip article,
body.single-mtp_trip .entry-content,
body.single-mtp_trip .ast-article-single,
body.single-mtp_trip .ast-article-post,
body.single-mtp_trip .ast-separate-container .ast-article-single,
body.single-mtp_trip .site-content > .ast-container {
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

/* ── Astra separate container overrides ── */
body.single-mtp_trip.ast-separate-container .ast-article-single {
    padding: 0 !important;
}
body.single-mtp_trip.ast-separate-container #primary {
    padding: 0 !important;
    margin: 0 !important;
}

/* ── Trip detail content centering ── */
.mtp-trip-detail-wrap {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto !important;
}
.mtp-trip-detail-wrap > section {
    width: 100%;
}
</style>

<?php
// Prevent the inject_trip_detail_content filter from doubling the content
remove_filter( 'the_content', array( 'MTP_Post_Types', 'inject_trip_detail_content' ) );

$trip_id = get_the_ID();
include MTP_PLUGIN_DIR . 'templates/single-trip.php';
?>

<script>
/* Force all parent containers of the trip content to full-width */
(function() {
    var el = document.querySelector('.mtp-trip-detail-wrap');
    if (!el) return;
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
    /* Hide theme sidebar */
    var secondary = document.getElementById('secondary');
    if (secondary) secondary.style.setProperty('display', 'none', 'important');
})();
</script>

<?php get_footer(); ?>
