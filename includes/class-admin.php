<?php
namespace PostStickyNotes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Admin {

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_styles' ] );
	}

	public function add_settings_page() {
		add_options_page(
			__( 'Post Sticky Notes Settings', 'post-sticky-notes' ),
			__( 'Post Sticky Notes', 'post-sticky-notes' ),
			'manage_options',
			'post-sticky-notes',
			[ $this, 'render_settings_page' ]
		);
	}

	public function register_settings() {
		register_setting( 'psmn_settings_group', 'psmn_settings', [
			'sanitize_callback' => [ $this, 'sanitize_settings' ]
		] );

		add_settings_section(
			'psmn_general_section',
			'',
			null,
			'post-sticky-notes'
		);

		add_settings_field(
			'psmn_post_types',
			__( 'Enable Notes On', 'post-sticky-notes' ),
			[ $this, 'render_post_types_field' ],
			'post-sticky-notes',
			'psmn_general_section'
		);

		add_settings_field(
			'psmn_user_roles',
			__( 'Who can manage Notes', 'post-sticky-notes' ),
			[ $this, 'render_user_roles_field' ],
			'post-sticky-notes',
			'psmn_general_section'
		);
	}

	public function sanitize_settings( $input ) {
		$sanitized = [];
		if ( isset( $input['post_types'] ) && is_array( $input['post_types'] ) ) {
			$sanitized['post_types'] = array_map( 'sanitize_text_field', $input['post_types'] );
		} else {
			$sanitized['post_types'] = [ 'post', 'page' ];
		}

		if ( isset( $input['user_roles'] ) && is_array( $input['user_roles'] ) ) {
			$sanitized['user_roles'] = array_map( 'sanitize_text_field', $input['user_roles'] );
		} else {
			$sanitized['user_roles'] = [ 'administrator' ];
		}
		return $sanitized;
	}

	public function render_post_types_field() {
		$options = get_option( 'psmn_settings' );
		$selected_types = isset( $options['post_types'] ) ? $options['post_types'] : [ 'post', 'page' ];
		
		$args = [ 'public' => true ];
		$post_types = get_post_types( $args, 'objects' );
		
		echo '<div class="psmn-toggles-wrapper">';
		foreach ( $post_types as $post_type ) {
			if ( 'attachment' === $post_type->name ) {
				continue;
			}
			echo '<label class="psmn-toggle-item">';
			echo '<input type="checkbox" name="psmn_settings[post_types][]" value="' . esc_attr( $post_type->name ) . '" ' . checked( in_array( $post_type->name, $selected_types ), true, false ) . '>';
			echo '<span class="psmn-toggle-slider"></span>';
			echo '<span class="psmn-toggle-label">' . esc_html( $post_type->label ) . '</span>';
			echo '</label>';
		}
		echo '</div>';
	}

	public function render_user_roles_field() {
		$options = get_option( 'psmn_settings' );
		$selected_roles = isset( $options['user_roles'] ) ? $options['user_roles'] : [ 'administrator' ];
		
		global $wp_roles;
		$roles = $wp_roles->get_names();
		
		echo '<div class="psmn-toggles-wrapper">';
		foreach ( $roles as $role_key => $role_name ) {
			echo '<label class="psmn-toggle-item">';
			echo '<input type="checkbox" name="psmn_settings[user_roles][]" value="' . esc_attr( $role_key ) . '" ' . checked( in_array( $role_key, $selected_roles ), true, false ) . '>';
			echo '<span class="psmn-toggle-slider"></span>';
			echo '<span class="psmn-toggle-label">' . esc_html( $role_name ) . '</span>';
			echo '</label>';
		}
		echo '</div>';
	}

	public function render_settings_page() {
		?>
		<div class="wrap psmn-settings-wrap">
			<h1><?php echo esc_html__( 'Post Sticky Notes Settings', 'post-sticky-notes' ); ?></h1>
			<form action="options.php" method="post" class="psmn-form">
				<?php
				settings_fields( 'psmn_settings_group' );
				do_settings_sections( 'post-sticky-notes' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function enqueue_styles( $hook ) {
		if ( 'settings_page_post-sticky-notes' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'psmn-admin-css', PSMN_URL . 'assets/css/admin.css', [], PSMN_VERSION );
	}
}
