<?php

function create_project_cpt()
{

    $labels = array(
        'name' => 'Projects',
        'singular_name' => 'Project',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'projects'), // ✅ WRITE IT HERE
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    );

    register_post_type('project', $args);
}
add_action('init', 'create_project_cpt');

add_theme_support('post-thumbnails');

/* =========================
   Enqueue Styles
========================= */
function my_child_theme_enqueue_styles()
{

    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'my_child_theme_enqueue_styles');


/* =========================
   Enqueue AJAX Script
========================= */
function custom_ajax_scripts()
{

    wp_enqueue_script(
        'custom-ajax-script',
        get_stylesheet_directory_uri() . '/assets/js/custom-ajax.js',
        array('jquery'),
        '1.0',
        true
    );

    wp_localize_script(
        'custom-ajax-script',
        'ajax_object',
        array(
            'ajax_url' => admin_url('admin-ajax.php')
        )
    );
}
add_action('wp_enqueue_scripts', 'custom_ajax_scripts');


/* =========================
   Create Custom Table
========================= */
function create_custom_table()
{

    global $wpdb;

    $table_name = $wpdb->prefix . 'custom_form_data';
    $charset_collate = $wpdb->get_charset_collate();

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        message text NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    dbDelta($sql);
}
create_custom_table();


/* =========================
   AJAX Handler
========================= */
/* =========================
   AJAX Handler (Improved)
========================= */
add_action('wp_ajax_submit_custom_form', 'handle_custom_form');
add_action('wp_ajax_nopriv_submit_custom_form', 'handle_custom_form');

function handle_custom_form()
{

    global $wpdb;

    // Check if POST data exists
    if (!isset($_POST['name'], $_POST['email'], $_POST['message'])) {
        wp_send_json_error('Invalid form submission.');
    }

    $table_name = $wpdb->prefix . 'custom_form_data';

    // Sanitize fields
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error('All fields are required!');
    }

    // Insert into database
    $inserted = $wpdb->insert(
        $table_name,
        array(
            'name' => $name,
            'email' => $email,
            'message' => $message,
        ),
        array('%s', '%s', '%s')
    );

    if ($inserted) {
        wp_send_json_success('Form submitted successfully!');
    } else {
        wp_send_json_error('Database Error: ' . $wpdb->last_error);
    }
}


function my_custom_message()
{
    echo "My website is in running mode...!";
}

add_action('custom_message', 'my_custom_message');

