<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MTP_Deactivator {

    public static function deactivate() {
        flush_rewrite_rules();
    }
}
