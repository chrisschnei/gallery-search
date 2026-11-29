<?php
/*
Plugin Name: FooGallery Search
Plugin URI: https://example.com/foogallery-search
Description: Adds search functionality to FooGallery galleries on the frontend.
Version: 1.3
Author: Your Name
Author URI: https://example.com
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class FooGallery_Search_Plugin {
    private static $instance = null;

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
    }

    public function init() {
        if (class_exists('FooGallery')) {
            $this->includes();
            $this->hooks();
        } else {
            add_action('admin_notices', array($this, 'missing_foogallery_notice'));
        }
    }

    private function includes() {
        require_once plugin_dir_path(__FILE__) . 'includes/class-foogallery-search.php';
    }

    private function hooks() {
        add_action('init', array($this, 'register_search_shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_filter('foogallery_album_template_data', array($this, 'add_search_to_template_data'));
        add_filter('pre_get_posts', array($this, 'search_foogallery_galleries'));
        add_filter('the_title', array($this, 'modify_search_result_title'), 10, 2);
        add_filter('posts_search', array($this, 'search_foogallery_content'), 10, 2);
    }

    public function register_search_shortcode() {
        add_shortcode('foogallery_search', array(FooGallery_Search::get_instance(), 'render_search_form'));
    }

    public function enqueue_scripts() {
        wp_enqueue_script('foogallery-search', plugin_dir_url(__FILE__) . 'assets/js/foogallery-search.js', array('jquery'), '1.3', true);
    }

    public function add_search_to_template_data($data) {
        $data['search_query'] = isset($_GET['foogallery_search']) ? sanitize_text_field($_GET['foogallery_search']) : '';
        return $data;
    }

    public function search_foogallery_galleries($query) {
        if ($query->is_search() && !is_admin()) {
            $search_query = get_search_query();
            if (!empty($search_query)) {
                $query->set('post_type', array('foogallery', 'foogallery_album'));
                $query->set('post_status', 'publish');
            }
        }
        return $query;
    }

    public function modify_search_result_title($title, $post_id) {
        if (is_search() && in_array(get_post_type($post_id), array('foogallery', 'foogallery_album'))) {
            $post = get_post($post_id);
            $title = sprintf('<a href="%s">%s</a>', get_permalink($post_id), $title);
        }
        return $title;
    }

    public function search_foogallery_content($search, $query) {
    global $wpdb;

    if ($query->is_search() && !is_admin()) {
        $search_query = get_search_query();
        if (!empty($search_query)) {
            $search = $wpdb->prepare("
                SELECT p.ID
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
                INNER JOIN {$wpdb->postmeta} img_title ON p.ID = img_title.post_id AND img_title.meta_key LIKE 'foogallery_attachment_%_title'
                INNER JOIN {$wpdb->postmeta} img_desc ON p.ID = img_desc.post_id AND img_desc.meta_key LIKE 'foogallery_attachment_%_caption'
                INNER JOIN {$wpdb->postmeta} img_alt ON p.ID = img_alt.post_id AND img_alt.meta_key LIKE 'foogallery_attachment_%_alt'
                INNER JOIN {$wpdb->postmeta} img_link ON p.ID = img_link.post_id AND img_link.meta_key LIKE 'foogallery_attachment_%_link'
                INNER JOIN {$wpdb->postmeta} img_class ON p.ID = img_class.post_id AND img_class.meta_key LIKE 'foogallery_attachment_%_class'
                INNER JOIN {$wpdb->postmeta} img_data ON p.ID = img_data.post_id AND img_data.meta_key LIKE 'foogallery_attachment_%_data'
                WHERE p.post_type IN ('foogallery', 'foogallery_album')
                  AND p.post_status = 'publish'
                  AND (
                    p.post_title LIKE %s
                    OR p.post_content LIKE %s
                    OR pm.meta_value LIKE %s
                    OR img_title.meta_value LIKE %s
                    OR img_desc.meta_value LIKE %s
                    OR img_alt.meta_value LIKE %s
                    OR img_link.meta_value LIKE %s
                    OR img_class.meta_value LIKE %s
                    OR img_data.meta_value LIKE %s
                  )
                GROUP BY p.ID
            ", '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%', '%' . $wpdb->esc_like($search_query) . '%');
        }
    }

    return $search;
}

}
?>