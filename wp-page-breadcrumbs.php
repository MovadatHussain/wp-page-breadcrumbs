<?php
/**
 * Plugin Name: Page Breadcrumbs
 * Description: Display a linked trail for hierarchical WordPress pages.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

add_shortcode( 'page_trail', function () {
    if ( ! is_page() ) { return ''; }
    $page = get_queried_object();
    $items = array();
    foreach ( array_reverse( get_post_ancestors( $page ) ) as $id ) {
        $ancestor = get_post( $id );
        if ( ! $ancestor || 'publish' !== $ancestor->post_status || '' !== $ancestor->post_password ) { continue; }
        $items[] = '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
    }
    $items[] = '<li aria-current="page">' . esc_html( get_the_title( $page ) ) . '</li>';
    return '<nav aria-label="Breadcrumb"><ol>' . implode( '', $items ) . '</ol></nav>';
} );
