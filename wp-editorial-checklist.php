<?php
/**
 * Plugin Name: Editorial Checklist
 * Description: Show editors a publication checklist beside the post editor.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

function pf_editorial_items( $post ) {
    return array(
        'Title' => '' !== trim( $post->post_title ),
        'Excerpt' => '' !== trim( $post->post_excerpt ),
        'Featured image' => has_post_thumbnail( $post ),
    );
}
add_action( 'add_meta_boxes_post', function () {
    add_meta_box( 'pf-editorial-check', 'Publication checklist', function ( $post ) {
        echo '<ul>';
        foreach ( pf_editorial_items( $post ) as $label => $done ) {
            echo '<li>' . esc_html( $label . ( $done ? ' — ready' : ' — missing' ) ) . '</li>';
        }
        echo '</ul>';
    }, 'post', 'side' );
} );
