<?php
namespace PostStickyNotes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Columns {

	public function __construct() {
		add_action( 'admin_init', [ $this, 'init_columns' ] );
		add_action( 'wp_ajax_psmn_get_notes_preview', [ $this, 'ajax_get_notes_preview' ] );
	}

	public function init_columns() {
		$options = get_option( 'psmn_settings' );
		$post_types = isset( $options['post_types'] ) ? $options['post_types'] : [ 'post', 'page' ];

		foreach ( $post_types as $post_type ) {
			add_filter( "manage_{$post_type}_posts_columns", [ $this, 'add_notes_column' ] );
			add_action( "manage_{$post_type}_posts_custom_column", [ $this, 'render_notes_column' ], 10, 2 );
		}
	}

	public function add_notes_column( $columns ) {
		$columns['psmn_notes'] = __( 'Notes', 'post-sticky-notes' );
		return $columns;
	}

	public function render_notes_column( $column, $post_id ) {
		if ( 'psmn_notes' !== $column ) {
			return;
		}

		$tasks = get_post_meta( $post_id, '_psmn_tasks', true );
		$notes = get_post_meta( $post_id, '_psmn_notes', true );

		$has_content = ( ! empty( $tasks ) || ! empty( $notes ) );

		if ( $has_content ) {
			echo '<button type="button" class="button psmn-see-notes-btn" data-post-id="' . esc_attr( $post_id ) . '">' . esc_html__( 'See Notes', 'post-sticky-notes' ) . '</button>';
		} else {
			$edit_link = get_edit_post_link( $post_id );
			echo '<a href="' . esc_url( $edit_link ) . '" class="button button-secondary">' . esc_html__( 'Add Notes', 'post-sticky-notes' ) . '</a>';
		}
	}

	public function ajax_get_notes_preview() {
		check_ajax_referer( PSMN_NONCE, 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( [ 'message' => 'Permission denied' ] );
		}

		if ( ! isset( $_POST['post_id'] ) ) {
			wp_send_json_error( [ 'message' => 'Missing post ID' ] );
		}

		$post_id = intval( $_POST['post_id'] );
		$tasks   = get_post_meta( $post_id, '_psmn_tasks', true );
		$notes   = get_post_meta( $post_id, '_psmn_notes', true );

		ob_start();
		$this->render_preview_modal_content( $tasks, $notes );
		$html = ob_get_clean();

		wp_send_json_success( [ 'html' => $html ] );
	}

	private function render_preview_modal_content( $tasks, $notes ) {
		?>
		<div class="psmn-preview-content">
			<div class="psmn-preview-section">
				<h3><?php esc_html_e( 'Tasks', 'post-sticky-notes' ); ?></h3>
				<?php if ( ! empty( $tasks ) && is_array( $tasks ) ) : ?>
					<ul class="psmn-preview-tasks">
						<?php foreach ( $tasks as $task ) : ?>
							<li class="<?php echo ! empty( $task['completed'] ) ? 'completed' : ''; ?>">
								<span class="dashicons dashicons-<?php echo ! empty( $task['completed'] ) ? 'yes' : 'minus'; ?>"></span>
								<?php echo esc_html( $task['text'] ); ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="empty-state"><?php esc_html_e( 'No tasks found.', 'post-sticky-notes' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="psmn-preview-section">
				<h3><?php esc_html_e( 'Notes', 'post-sticky-notes' ); ?></h3>
				<?php if ( ! empty( $notes ) && is_array( $notes ) ) : ?>
					<div class="psmn-preview-notes">
						<?php foreach ( $notes as $note ) : ?>
							<div class="psmn-note-item">
								<h4><?php echo esc_html( $note['title'] ); ?></h4>
								<div class="note-desc"><?php echo wp_kses_post( wpautop( $note['description'] ) ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="empty-state"><?php esc_html_e( 'No notes found.', 'post-sticky-notes' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
