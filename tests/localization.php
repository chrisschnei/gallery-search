<?php
if ( 'cli' === PHP_SAPI && ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ );
}
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function plugin_dir_path( $file ) { return dirname( $file ) . '/'; }
function plugin_dir_url( $file ) { return 'https://example.test/plugin/'; }
function plugin_basename( $file ) { return 'foogallery-search/' . basename( $file ); }
function add_action( $hook, $callback, $priority = 10 ) { $GLOBALS['actions'][ $hook ][ $priority ] = $callback; }
function register_activation_hook( $file, $callback ) { $GLOBALS['activation_hook'] = $callback; }
function get_plugins() { return $GLOBALS['installed_plugins'] ?? array(); }
function wp_die( $message, $title = '', $args = array() ) { throw new RuntimeException( $message ); }
function add_filter( ...$args ) {}
function add_shortcode( $name, $callback ) { $GLOBALS['shortcodes'][ $name ] = $callback; }
function wp_cache_add_non_persistent_groups( $groups ) {}
function wp_enqueue_script( $handle, $src, ...$args ) { $GLOBALS['script'] = array( $handle, $src ); }
function wp_enqueue_style( $handle, $src, ...$args ) { $GLOBALS['style'] = array( $handle, $src ); }
function wp_localize_script( $handle, $name, $strings ) { $GLOBALS['script_strings'][ $name ] = array( $handle, $strings ); }
function test_translation( $text ) { return $GLOBALS['translations'][ $text ] ?? $text; }
function __( $text, $domain ) { return test_translation( $text ); }
function esc_html__( $text, $domain ) { return esc_html( test_translation( $text ) ); }
function esc_attr_e( $text, $domain ) { echo esc_attr( test_translation( $text ) ); }
function esc_html_e( $text, $domain ) { echo esc_html( test_translation( $text ) ); }
function esc_attr( $text ) { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $url ) { return $url; }
function home_url( $path ) { return 'https://example.test' . $path; }

require dirname( __DIR__ ) . '/picture-search.php';
require dirname( __DIR__ ) . '/includes/class-picture-search.php';

function expect( $condition, $message ) {
	if ( ! $condition ) {
		// CLI test failures must be written to stderr without a WordPress filesystem.
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		fwrite( STDERR, $message . "\n" );
		exit( 1 );
	}
}

expect( ! isset( $GLOBALS['actions']['init'][0] ), 'Text domain must not be loaded manually.' );
expect( Picture_Search::get_instance() === FooPicture_Search::get_instance(), 'Legacy search class must remain available.' );
expect( Picture_Search_Plugin::get_instance() === FooPicture_Search_Plugin::get_instance(), 'Legacy plugin class must remain available.' );
expect( Picture_Search_URL === FOOPicture_Search_URL, 'Legacy URL constant must remain available.' );
expect( Picture_Search::get_instance()->get_fooPicture_Search_results( '' ) === Picture_Search::get_instance()->get_Picture_Search_results( '' ), 'Legacy search method must remain available.' );

$activation_hook = $GLOBALS['activation_hook'];
try {
	call_user_func( $activation_hook );
	expect( false, 'Activation must fail when FooGallery is not installed.' );
} catch ( RuntimeException $exception ) {
	expect( strpos( $exception->getMessage(), 'FooGallery to be installed before it can be activated' ) !== false, 'Missing dependency error must be shown.' );
}
$GLOBALS['installed_plugins'] = array( 'foogallery/foogallery.php' => array() );
call_user_func( $activation_hook );

$GLOBALS['translations'] = array();
$form = Picture_Search::get_instance()->render_search_form( array() );
expect( strpos( $form, 'Search galleries...' ) !== false && preg_match( '/<button\b[^>]*>\s*Search\s*<\/button>/', $form ), 'English form strings missing.' );
expect( strpos( $form, 'gallery-search-form foogallery-search-form' ) !== false, 'Both form class names must remain available.' );

$GLOBALS['translations'] = array(
	'Search galleries...' => 'Galerien durchsuchen...',
	'Search' => 'Suchen',
	'Image not found at index: %s' => 'Bild mit diesem Index nicht gefunden: %s',
	'PictureSearch for FooGallery requires the FooGallery plugin to be installed and activated.' => 'FooGallery wird benötigt.',
	'PictureSearch for FooGallery requires FooGallery to be installed before it can be activated.' => 'Das FooGallery-Plugin muss installiert sein, bevor PictureSearch for FooGallery aktiviert werden kann.',
);
$form = Picture_Search::get_instance()->render_search_form( array() );
expect( strpos( $form, 'Galerien durchsuchen...' ) !== false && preg_match( '/<button\b[^>]*>\s*Suchen\s*<\/button>/', $form ), 'German form strings missing.' );
$GLOBALS['translations']['Search galleries...'] = '<"Test">';
$GLOBALS['translations']['Search'] = '<"Test">';
$form = Picture_Search::get_instance()->render_search_form( array() );
expect( substr_count( $form, '&lt;&quot;Test&quot;&gt;' ) === 2, 'Translated form strings must be escaped.' );
$plugin = Picture_Search_Plugin::get_instance();
$plugin->register_search_shortcode();
expect( $GLOBALS['shortcodes']['Picture_Search'] === $GLOBALS['shortcodes']['fooPicture_Search'], 'Both search shortcodes must work.' );
$plugin->enqueue_scripts();
expect( $GLOBALS['script'] === array( 'foogallery-search', 'https://example.test/plugin/assets/js/picture-search.js' ), 'Incorrect script path or handle.' );
expect( $GLOBALS['style'] === array( 'foogallery-search', 'https://example.test/plugin/assets/css/picture-search.css' ), 'Incorrect stylesheet path or handle.' );
expect( $GLOBALS['script_strings']['GallerySearchL10n'] === $GLOBALS['script_strings']['FooGallerySearchL10n'], 'Legacy localized script data missing.' );
expect( $GLOBALS['script_strings']['GallerySearchL10n'][1]['imageNotFound'] === 'Bild mit diesem Index nicht gefunden: %s', 'Script translation missing.' );
ob_start();
$plugin->missing_foogallery_notice();
$notice = ob_get_clean();
expect( strpos( $notice, 'FooGallery wird benötigt.' ) !== false, 'German admin notice missing.' );
echo "Localization wiring tests passed\n";
