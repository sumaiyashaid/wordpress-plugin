<?php
/*
Plugin Name: Hello World Admin Menu
Description: Woo AJAX Test
Version: 1.0
Author: Sumaiya
*/


// Menu
add_action('admin_menu', 'hwp_add_menu');

function hwp_add_menu() {

    add_menu_page(
        'Hello Page',
        'Hello World',
        'manage_options',
        'hello-world',
        'hwp_show_page'
    );
}


// Load Assets
add_action('admin_enqueue_scripts', 'hwp_load_assets');

function hwp_load_assets($hook) {

    if ($hook !== 'toplevel_page_hello-world') {
        return;
    }

    wp_enqueue_style(
        'hwp-style',
        plugin_dir_url(__FILE__) . 'css/style.css'
    );

    wp_enqueue_script(
        'hwp-script',
        plugin_dir_url(__FILE__) . 'js/script.js',
        array('jquery'),
        null,
        true
    );

    wp_localize_script('hwp-script', 'hwp_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}


// Page
function hwp_show_page() {
?>
<div class="wrap">

    <h1>Woo Products (AJAX)</h1>

    <button id="load-products">Load Products</button>

    <div id="product-result"></div>

</div>
<?php
}


// Ajax
add_action('wp_ajax_load_products', 'hwp_load_products');

function hwp_load_products() {

    if ( ! class_exists('WooCommerce') ) {
        echo 'WooCommerce not installed';
        wp_die();
    }

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 5
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {

        while ($query->have_posts()) {

            $query->the_post();

            global $product;

            echo '<div class="product-item">';
            echo '<b>' . get_the_title() . '</b><br>';
            echo 'Price: ' . $product->get_price();
            echo '</div>';

        }

    } else {

        echo 'No products found';

    }

    wp_die();
}
