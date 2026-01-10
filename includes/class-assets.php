<?php
namespace PostStickyNotes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Assets {

	public function __construct() {
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_global_admin_assets' ] );
	}

	public function enqueue_editor_assets() {
		$screen = get_current_screen();
		if ( ! $screen || ! $this->is_allowed_post_type( $screen->post_type ) ) {
			return;
		}

		if ( ! $this->is_allowed_role() ) {
			return;
		}

		$asset_file = include( PSMN_PATH . 'build/index.asset.php' );

		wp_enqueue_script(
			'psmn-editor-script',
			PSMN_URL . 'build/index.js',
			$asset_file['dependencies'],
			$asset_file['version'],
			true
		);

		wp_enqueue_style(
			'psmn-editor-style',
			PSMN_URL . 'build/index.css',
			[],
			$asset_file['version']
		);
	}

	public function enqueue_global_admin_assets( $hook ) {
		// Only enqueue on edit.php (list view)
		if ( 'edit.php' !== $hook ) {
			return;
		}
		
		$screen = get_current_screen();
		if ( ! $screen || ! $this->is_allowed_post_type( $screen->post_type ) ) {
			return;
		}

		wp_enqueue_style( 'psmn-global-css', PSMN_URL . 'assets/css/admin-global.css', [], PSMN_VERSION );
		wp_enqueue_script( 'psmn-global-js', PSMN_URL . 'assets/js/admin-global.js', [ 'jquery' ], PSMN_VERSION, true );
		
		wp_localize_script( 'psmn-global-js', 'psmnGlobal', [
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( PSMN_NONCE ),
		] );
	}

	private function is_allowed_post_type( $post_type ) {
		$options = get_option( 'psmn_settings' );
		$allowed_types = isset( $options['post_types'] ) ? $options['post_types'] : [ 'post', 'page' ];
		return in_array( $post_type, $allowed_types );
	}

	private function is_allowed_role() {
		$user = wp_get_current_user();
		$options = get_option( 'psmn_settings' );
		$allowed_roles = isset( $options['user_roles'] ) ? $options['user_roles'] : [ 'administrator' ];
		
		foreach ( $allowed_roles as $role ) {
			if ( in_array( $role, (array) $user->roles ) ) {
				return true;
			}
		}
		return false;
	}
}
