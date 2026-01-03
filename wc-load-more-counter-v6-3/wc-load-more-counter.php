<?php
/**
 * Plugin Name: WC Load More Counter
 * Description: Logged-out users see 16 products. Logged-in users can load more with correct counter.
 * Version: 6.3
 * Author: Freel@ncer Ove
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Remove unwanted Woo elements */
add_action( 'after_setup_theme', function() {
    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
    remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
    remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
    remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
    remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
});
add_filter( 'woocommerce_show_page_title', '__return_false' );

/* Force 16 products */
add_filter( 'loop_shop_per_page', function() {
    return 16;
}, 999 );

/* Counter + Load more */
add_action( 'woocommerce_after_shop_loop', function() {
    if ( ! is_shop() && ! is_product_category() ) return;

    global $wp_query;
    $total = (int) $wp_query->found_posts;
    $shown = min( 16, $total );

    echo '<div id="wc-lm-wrap" style="text-align:center;margin:25px 0;">';
    echo '<div id="wc-counter" data-total="'.$total.'" data-shown="'.$shown.'">
            Showing <span class="shown">'.$shown.'</span> of <span class="total">'.$total.'</span> products
          </div>';

    if ( is_user_logged_in() ) {
        echo '<button id="wc-load-more-btn" style="margin-top:10px;padding:12px 30px;">LOAD MORE</button>';
    }
    echo '</div>';
}, 20 );

/* Enqueue script */
add_action( 'wp_enqueue_scripts', function() {
    if ( ! is_shop() && ! is_product_category() ) return;

    wp_enqueue_script(
        'wc-load-more',
        plugin_dir_url(__FILE__) . 'load-more.js',
        array('jquery'),
        '6.3',
        true
    );

    wp_localize_script( 'wc-load-more', 'WCLM', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'logged'  => is_user_logged_in(),
        'perPage' => 16,
    ) );
});

/* Ajax */
add_action( 'wp_ajax_wc_load_more', function() {
    if ( ! is_user_logged_in() ) wp_die();

    $page = isset($_POST['page']) ? absint($_POST['page']) : 1;

    $q = new WP_Query( array(
        'post_type'      => 'product',
        'posts_per_page' => 16,
        'paged'          => $page,
    ));

    if ( $q->have_posts() ) {
        while ( $q->have_posts() ) {
            $q->the_post();
            wc_get_template_part( 'content', 'product' );
        }
    }

    wp_reset_postdata();
    wp_die();
});
add_filter( 'woocommerce_get_image_size_thumbnail', function() {
    return [
        'width'  => 300,
        'height' => 300,
        'crop'   => 1,
    ];
});
