<?php
/**
 * Plugin Name: Post Sticky Notes
 * Description: specific sidebar panel for Tasks and Notes on posts and pages with admin management.
 * Version:     1.0.0
 * Author:      gkits
 * License:     GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: post-sticky-notes
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define Constants
define( 'PSMN_VERSION', '1.0.0' );
define( 'PSMN_PATH', plugin_dir_path( __FILE__ ) );
define( 'PSMN_URL', plugin_dir_url( __FILE__ ) );
define( 'PSMN_NONCE', 'psmn_security_nonce' );

// Autoloader
spl_autoload_register( function ( $class ) {
	$prefix = 'PostStickyNotes\\';
	$base_dir = PSMN_PATH . 'includes/';

	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	$file = $base_dir . 'class-' . str_replace( '_', '-', strtolower( str_replace( '\\', '-', $relative_class ) ) ) . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
} );

/**
 * Main Plugin Class
 */
class PSMN_Core {

	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->init_hooks();
	}

	private function init_hooks() {
		add_action( 'plugins_loaded', [ $this, 'on_plugins_loaded' ] );
	}

	public function on_plugins_loaded() {
		// Initialize Components
		new \PostStickyNotes\Admin();
		new \PostStickyNotes\Assets();
		new \PostStickyNotes\Api();
		new \PostStickyNotes\Columns();
		new \PostStickyNotes\Dashboard();
	}
}

// Initialize
PSMN_Core::get_instance();
