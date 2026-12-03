<?php
define( 'ABSPATH', __DIR__ );
function plugin_dir_path( $file ) { return dirname( $file ) . '/'; }
function plugin_dir_url( $file ) { return 'https://example.test/plugin/'; }
function plugin_basename( $file ) { return 'foogallery-search/' . basename( $file ); }
function add_action( $hook, $callback, $priority = 10 ) { $GLOBALS['actions'][ $hook ][ $priority ] = $callback; }
function add_filter( ...$args ) {}
function load_plugin_textdomain( $domain, $deprecated, $path ) { $GLOBALS['domain'] = array( $domain, $path ); }
function wp_enqueue_script( ...$args ) {}
function wp_enqueue_style( ...$args ) {}
function wp_localize_script( $handle, $name, $strings ) { $GLOBALS['script_strings'] = array( $handle, $name, $strings ); }
function __( $text, $domain ) { return $GLOBALS['translations'][ $text ] ?? $text; }
function esc_attr_e( $text, $domain ) { echo htmlspecialchars( __( $text, $domain ), ENT_QUOTES, 'UTF-8' ); }
function esc_html_e( $text, $domain ) { echo htmlspecialchars( __( $text, $domain ), ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $url ) { return $url; }
function home_url( $path ) { return 'https://example.test' . $path; }

require dirname( __DIR__ ) . '/foogallery-search.php';
require dirname( __DIR__ ) . '/includes/class-foogallery-search.php';

function expect( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, $message . "\n" );
		exit( 1 );
	}
}

expect( isset( $GLOBALS['actions']['init'][0] ), 'Text domain must load on init.' );
call_user_func( $GLOBALS['actions']['init'][0] );
expect( $GLOBALS['domain'] === array( 'foogallery-search', 'foogallery-search/languages' ), 'Incorrect text domain path.' );

$GLOBALS['translations'] = array();
$form = FooGallery_Search::get_instance()->render_search_form( array() );
expect( strpos( $form, 'Search galleries...' ) !== false && preg_match( '/<button\b[^>]*>\s*Search\s*<\/button>/', $form ), 'English form strings missing.' );

$GLOBALS['translations'] = array(
	'Search galleries...' => 'Galerien durchsuchen...',
	'Search' => 'Suchen',
	'Image not found at index: %s' => 'Bild mit diesem Index nicht gefunden: %s',
	'FooGallery Search requires the FooGallery plugin to be installed and activated.' => 'FooGallery wird benötigt.',
);
$form = FooGallery_Search::get_instance()->render_search_form( array() );
expect( strpos( $form, 'Galerien durchsuchen...' ) !== false && preg_match( '/<button\b[^>]*>\s*Suchen\s*<\/button>/', $form ), 'German form strings missing.' );
$plugin = FooGallery_Search_Plugin::get_instance();
$plugin->enqueue_scripts();
expect( $GLOBALS['script_strings'][0] === 'foogallery-search' && $GLOBALS['script_strings'][1] === 'FooGallerySearchL10n', 'Localized script data missing.' );
expect( $GLOBALS['script_strings'][2]['imageNotFound'] === 'Bild mit diesem Index nicht gefunden: %s', 'Script translation missing.' );
ob_start();
$plugin->missing_foogallery_notice();
$notice = ob_get_clean();
expect( strpos( $notice, 'FooGallery wird benötigt.' ) !== false, 'German admin notice missing.' );
echo "Localization wiring tests passed\n";
