<?php

if (!defined('ABSPATH')) {
    exit;
}

function skyfile_ops_center_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => __('Primary Menu', 'skyfile-ops-center'),
    ]);
}
add_action('after_setup_theme', 'skyfile_ops_center_setup');

function skyfile_ops_center_assets()
{
    wp_enqueue_style(
        'skyfile-ops-center-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'skyfile-ops-center-script',
        get_template_directory_uri() . '/assets/js/ops-center.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'skyfile_ops_center_assets');

function skyfile_ops_center_register_post_types()
{
    $supports = ['title', 'editor', 'excerpt', 'revisions'];

    register_post_type('ops_notice', [
        'labels' => [
            'name' => __('Ops Notices', 'skyfile-ops-center'),
            'singular_name' => __('Ops Notice', 'skyfile-ops-center'),
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-warning',
        'supports' => $supports,
        'exclude_from_search' => false,
    ]);

    register_post_type('fleet_update', [
        'labels' => [
            'name' => __('Fleet Updates', 'skyfile-ops-center'),
            'singular_name' => __('Fleet Update', 'skyfile-ops-center'),
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-airplane',
        'supports' => $supports,
        'exclude_from_search' => false,
    ]);
}
add_action('init', 'skyfile_ops_center_register_post_types');

function skyfile_ops_center_is_memberpress_active()
{
    return class_exists('MeprRule') || defined('MEPR_VERSION');
}

function skyfile_ops_center_user_can_view_ops_center()
{
    $allowed = true;

    if (skyfile_ops_center_is_memberpress_active()) {
        $allowed = is_user_logged_in();
    }

    return (bool) apply_filters('skyfile_ops_center_user_can_view', $allowed);
}

function skyfile_ops_center_customize_register($wp_customize)
{
    $wp_customize->add_section('skyfile_ops_integrations', [
        'title' => __('Ops Integrations', 'skyfile-ops-center'),
        'priority' => 160,
    ]);

    $wp_customize->add_setting('skyfile_ops_download_shortcode', [
        'default' => '[wpfd_category]',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);

    $wp_customize->add_control('skyfile_ops_download_shortcode', [
        'label' => __('WP File Download Shortcode', 'skyfile-ops-center'),
        'description' => __('Paste a WP File Download shortcode to display ops manuals/SOP files on the dashboard.', 'skyfile-ops-center'),
        'section' => 'skyfile_ops_integrations',
        'type' => 'textarea',
    ]);
}
add_action('customize_register', 'skyfile_ops_center_customize_register');

function skyfile_ops_center_search_post_types($query)
{
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return;
    }

    $query->set('post_type', ['post', 'page', 'ops_notice', 'fleet_update']);
}
add_action('pre_get_posts', 'skyfile_ops_center_search_post_types');

function skyfile_ops_center_relevanssi_post_types($query)
{
    if (!isset($query->query_vars['post_type']) || empty($query->query_vars['post_type']) || $query->query_vars['post_type'] === 'any') {
        $query->query_vars['post_type'] = ['post', 'page', 'ops_notice', 'fleet_update'];
    }

    return $query;
}
add_filter('relevanssi_modify_wp_query', 'skyfile_ops_center_relevanssi_post_types');

function skyfile_ops_center_body_classes($classes)
{
    if (skyfile_ops_center_is_memberpress_active()) {
        $classes[] = 'has-memberpress';
    }

    if (shortcode_exists('wpfd_category')) {
        $classes[] = 'has-wp-file-download';
    }

    if (function_exists('relevanssi_do_query')) {
        $classes[] = 'has-relevanssi';
    }

    return $classes;
}
add_filter('body_class', 'skyfile_ops_center_body_classes');
