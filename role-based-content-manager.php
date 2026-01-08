<?php
/*
Plugin Name: Role-Based Content Manager
Description: Restrict WordPress post content based on user roles.
Version: 1.0
Author: Chandrika Sreerangapuram
*/

if (!defined('ABSPATH')) {
    exit;
}

/* Enqueue Styles */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'rbcm-styles',
        plugin_dir_url(__FILE__) . 'assets/styles.css'
    );
});

/* Add Meta Box */
add_action('add_meta_boxes', 'rbcm_add_meta_box');
function rbcm_add_meta_box() {
    add_meta_box(
        'rbcm_roles_meta',
        'Allowed User Roles',
        'rbcm_render_meta_box',
        'post',
        'side',
        'default'
    );
}

/* Render Meta Box */
function rbcm_render_meta_box($post) {
    $saved_roles = get_post_meta($post->ID, '_rbcm_roles', true);
    if (!is_array($saved_roles)) {
        $saved_roles = [];
    }

    $roles = wp_roles()->roles;

    foreach ($roles as $role_key => $role) {
        $checked = in_array($role_key, $saved_roles) ? 'checked' : '';
        echo '<label>';
        echo '<input type="checkbox" name="rbcm_roles[]" value="' . esc_attr($role_key) . '" ' . $checked . '> ';
        echo esc_html($role['name']);
        echo '</label><br>';
    }
}

/* Save Meta Box Data */
add_action('save_post', 'rbcm_save_roles');
function rbcm_save_roles($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['rbcm_roles'])) {
        update_post_meta(
            $post_id,
            '_rbcm_roles',
            array_map('sanitize_text_field', $_POST['rbcm_roles'])
        );
    } else {
        delete_post_meta($post_id, '_rbcm_roles');
    }
}

/* Restrict Content Based on Role */
add_filter('the_content', 'rbcm_restrict_content');
function rbcm_restrict_content($content) {
    if (!is_singular('post')) {
        return $content;
    }

    $allowed_roles = get_post_meta(get_the_ID(), '_rbcm_roles', true);

    if (empty($allowed_roles)) {
        return $content;
    }

    if (!is_user_logged_in()) {
        return '<div class="rbcm-message">Please log in to view this content.</div>';
    }

    $user_roles = wp_get_current_user()->roles;

    if (!array_intersect($allowed_roles, $user_roles)) {
        return '<div class="rbcm-message">You do not have permission to view this content.</div>';
    }

    return $content;
}
