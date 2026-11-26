<?php
defined( 'WP_CLI' ) && WP_CLI || exit;
if ( ! ( isset( pf_editorial_items( new WP_Post( (object) array( 'ID' => 0, 'post_title' => 'Demo', 'post_excerpt' => '' ) ) )['Title'] ) ) ) {
    WP_CLI::error( 'Unexpected plugin behaviour.' );
}
WP_CLI::success( 'Smoke check passed.' );
