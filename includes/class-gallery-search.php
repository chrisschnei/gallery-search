<?php
/**
 * Gallery Search Class
 *
 * @package Gallery_Search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Gallery_Search {
	private static $instance = null;

	public static function get_instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
	}

	/**
	 * Render the search form shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render_search_form( $atts ) {
		ob_start();
		$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
		?>
		<form class="gallery-search-form foogallery-search-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="gallery-search-wrapper foogallery-search-wrapper">
				<input 
					type="text" 
					name="s" 
					class="gallery-search-input foogallery-search-input" 
					placeholder="<?php esc_attr_e( 'Search galleries...', 'gallery-search' ); ?>"
					value="<?php echo esc_attr( $search_query ); ?>"
				/>
				<button type="submit" class="gallery-search-button foogallery-search-button">
					<?php esc_html_e( 'Search', 'gallery-search' ); ?>
				</button>
			</div>
		</form>
		<?php
		return ob_get_clean();
	}

	/**
	 * Get search results for FooGallery galleries.
	 *
	 * @param string $search_term The search term.
	 * @return array Array of gallery IDs with matching images.
	 */
	public function get_gallery_search_results( $search_term ) {
		global $wpdb;

		if ( empty( $search_term ) ) {
			return array();
		}

		$search_term = sanitize_text_field( $search_term );
		$search_like = '%' . $wpdb->esc_like( $search_term ) . '%';

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT DISTINCT p.ID, p.post_title, p.post_name
				FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
				WHERE p.post_type = 'foogallery'
				AND p.post_status = 'publish'
				AND (
					p.post_title LIKE %s
					OR p.post_content LIKE %s
					OR pm.meta_value LIKE %s
				)
				ORDER BY p.post_title ASC",
				$search_like,
				$search_like,
				$search_like
			)
		);

		return is_array( $results ) ? $results : array();
	}

	public function get_foogallery_search_results( $search_term ) {
		return $this->get_gallery_search_results( $search_term );
	}

	/**
	 * Get images matching search term in a specific gallery.
	 *
	 * @param int    $gallery_id The gallery post ID.
	 * @param string $search_term The search term.
	 * @return array Array of matching image data.
	 */
	public function get_matching_images( $gallery_id, $search_term ) {
		global $wpdb;

		if ( empty( $gallery_id ) || empty( $search_term ) ) {
			return array();
		}

		$search_term = sanitize_text_field( $search_term );
		$search_like = '%' . $wpdb->esc_like( $search_term ) . '%';

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT pm.meta_key, pm.meta_value
				FROM {$wpdb->postmeta} pm
				WHERE pm.post_id = %d
				AND (
					pm.meta_key LIKE %s
					OR pm.meta_key LIKE %s
					OR pm.meta_key LIKE %s
					OR pm.meta_key LIKE %s
				)
				AND pm.meta_value LIKE %s",
				$gallery_id,
				'foogallery_attachment_%_caption',
				'foogallery_attachment_%_title',
				'foogallery_attachment_%_description',
				'foogallery_attachment_%_alt',
				$search_like
			)
		);

		return is_array( $results ) ? $results : array();
	}

	/**
	 * Extract image index from metadata key.
	 *
	 * @param string $meta_key The meta key.
	 * @return int|false Image index or false if not found.
	 */
	public function extract_image_index( $meta_key ) {
		if ( preg_match( '/foogallery_attachment_(\d+)_/', $meta_key, $matches ) ) {
			return (int) $matches[1];
		}
		return false;
	}

	/**
	 * Get gallery attachment IDs in order.
	 *
	 * @param int $gallery_id The gallery post ID.
	 * @return array Array of attachment IDs.
	 */
	public function get_gallery_attachments( $gallery_id ) {
		global $wpdb;

		$attachments = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT meta_value FROM {$wpdb->postmeta}
				WHERE post_id = %d
				AND meta_key = '_foogallery_attachments'
				LIMIT 1",
				$gallery_id
			)
		);

		if ( empty( $attachments ) ) {
			return array();
		}

		$meta_value = $attachments[0]->meta_value;
		$attachment_data = maybe_unserialize( $meta_value );

		return is_array( $attachment_data ) ? array_keys( $attachment_data ) : array();
	}
}

class_alias( 'Gallery_Search', 'FooGallery_Search' );

