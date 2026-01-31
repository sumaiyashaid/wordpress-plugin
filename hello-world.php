<?php
// Silence is golden.
/*
Plugin Name: Hello World Admin Menu
Description: Admin panel  Hello World Show
Version: 1.0
Author: Sumaiya
*/


// For Admin menu add 
add_action('admin_menu', 'hwp_add_admin_menu');

function hwp_add_admin_menu() {
    add_menu_page(
        'Hello World Page',     // Page Title
        'Hello World',          // Menu Name
        'manage_options',       // Permission
        'hello-world-plugin',   // Slug
        'hwp_show_page'         // Function
    );
}


function hwp_show_page() {
    ?>
    <div class="wrap">
        <h1>Hello World!</h1>
        <p>My First WordPress Plugin </p>
    </div>
    <?php
}
