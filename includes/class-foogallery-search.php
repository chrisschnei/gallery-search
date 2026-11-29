<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class FooGallery_Search {
    private static $instance = null;

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // No need to do anything here
    }

    public function render_search_form($atts) {
        ob_start();
        ?>
        <form class="foogallery-search-form" method="get">
            <input type="text" name="foogallery_search" placeholder="Search galleries..." />
            <button type="submit">Search</button>
        </form>
        <?php
        return ob_get_clean();
    }

    public function add_search_to_template_data($data) {
        $data['search_query'] = isset($_GET['foogallery_search']) ? sanitize_text_field($_GET['foogallery_search']) : '';
        return $data;
    }
}

