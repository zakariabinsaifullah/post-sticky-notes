<?php
namespace PostStickyNotes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashboard {

	public function __construct() {
		add_action( 'admin_init', [ $this, 'init' ] );
	}

	public function init() {
		// Only check permissions if we want to restrict seeing the widget
		// But usually we just add the hook
		add_action( 'wp_dashboard_setup', [ $this, 'add_dashboard_widgets' ] );
	}

	public function add_dashboard_widgets() {
		wp_add_dashboard_widget(
			'psmn_dashboard_widget',
			__( 'My Pending Tasks (Sticky Notes)', 'post-sticky-notes' ),
			[ $this, 'render_dashboard_widget' ]
		);
	}

	public function render_dashboard_widget() {
		// Get all post types enabled in settings
		$options = get_option( 'psmn_settings' );
		$post_types = isset( $options['post_types'] ) ? $options['post_types'] : [ 'post', 'page' ];

		// We need to find posts that have tasks
		// Since tasks are stored in serialized meta, we can't efficiently query "incomplete tasks" directly in SQL well.
		// We will fetch posts that HAVE the meta key, and filter in PHP. 
		// Limit to recent 50 to avoid performance hit on large sites.
		
		$args = [
			'post_type'      => $post_types,
			'posts_per_page' => 50,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'meta_query'     => [
				[
					'key'     => '_psmn_tasks',
					'compare' => 'EXISTS',
				]
			],
			'fields'         => 'ids', // Only get IDs for performance first
		];

		// If user only sees their own posts? The prompt said "list of pending tasks", usually dashboard widgets are relevant to the user.
		// "Who can manage Notes" setting determines who can EDIT notes.
		// Let's assume we show tasks for posts the current user can edit.
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			$args['author'] = get_current_user_id();
		}

		$query = new \WP_Query( $args );
		$posts_with_tasks = [];

		if ( $query->have_posts() ) {
			foreach ( $query->posts as $post_id ) {
				$tasks = get_post_meta( $post_id, '_psmn_tasks', true );
				if ( ! is_array( $tasks ) ) {
					continue;
				}

				// Count incomplete
				$incomplete = array_filter( $tasks, function( $t ) {
					return empty( $t['completed'] );
				} );

				if ( ! empty( $incomplete ) ) {
					$posts_with_tasks[] = [
						'id'    => $post_id,
						'title' => get_the_title( $post_id ),
						'count' => count( $incomplete ),
						'first' => array_values( $incomplete )[0]['text'] // Show the first task as preview
					];
				}
			}
		}

		// Display
		if ( empty( $posts_with_tasks ) ) {
			echo '<p>' . esc_html__( '🎉 No pending tasks found. Great job!', 'post-sticky-notes' ) . '</p>';
			return;
		}

		echo '<div class="psmn-dashboard-list">';
		echo '<table class="widefat">';
		echo '<thead><tr><th>' . esc_html__( 'Post', 'post-sticky-notes' ) . '</th><th>' . esc_html__( 'Pending', 'post-sticky-notes' ) . '</th><th>' . esc_html__( 'Next Task', 'post-sticky-notes' ) . '</th><th></th></tr></thead>';
		echo '<tbody>';
		
		foreach ( $posts_with_tasks as $item ) {
			$edit_link = get_edit_post_link( $item['id'] );
			echo '<tr>';
			echo '<td><a href="' . esc_url( $edit_link ) . '"><strong>' . esc_html( $item['title'] ) . '</strong></a></td>';
			echo '<td><span class="psmn-badge">' . intval( $item['count'] ) . '</span></td>';
			echo '<td><span class="description">' . esc_html( mb_strimwidth( $item['first'], 0, 30, '...' ) ) . '</span></td>';
			echo '<td><a href="' . esc_url( $edit_link ) . '" class="button button-small">' . esc_html__( 'View', 'post-sticky-notes' ) . '</a></td>';
			echo '</tr>';
		}

		echo '</tbody></table>';
		echo '</div>';
		
		// Simple inline styles for the widget
		echo '<style>
			.psmn-dashboard-list .widefat td { vertical-align: middle; }
			.psmn-badge { background: #d63638; color: white; padding: 2px 6px; border-radius: 10px; font-size: 11px; font-weight: bold; }
		</style>';
	}
}
