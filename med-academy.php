<?php
/**
 * Plugin Name: Med Academy Announcements
 * Description: Shows the latest published announcement above the static homepage content.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

function med_academy_home_announcement( $content ) {
    if ( is_admin() || ! is_front_page() || ! is_page() || ! is_main_query() || ! in_the_loop() ) {
        return $content;
    }

    $posts = get_posts(
        array(
            'category_name'  => 'announcements',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        )
    );

    if ( empty( $posts ) ) {
        return $content;
    }

    $post = $posts[0];
    $url  = get_permalink( $post );
    if ( ! $url ) {
        return $content;
    }

    $title = get_the_title( $post );
    $card  = sprintf(
        '<aside class="med-academy-notice"><strong>Latest announcement</strong><a href="%s">%s</a></aside>',
        esc_url( $url ),
        esc_html( $title ?: 'Read the announcement' )
    );

    return $card . $content;
}
add_filter( 'the_content', 'med_academy_home_announcement' );

function med_academy_home_styles() {
    if ( is_front_page() && is_page() ) {
        wp_enqueue_style( 'med-academy-notice', plugins_url( 'notice.css', __FILE__ ), array(), '1.0.0' );
    }
}
add_action( 'wp_enqueue_scripts', 'med_academy_home_styles' );
