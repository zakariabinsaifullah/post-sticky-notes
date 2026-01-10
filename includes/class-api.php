<?php
namespace PostStickyNotes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Api {

	public function __construct() {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
		add_action( 'init', [ $this, 'register_meta' ] );
	}

	public function register_meta() {
		$post_types = get_post_types( [ 'public' => true ] );
		foreach ( $post_types as $post_type ) {
			register_post_meta( $post_type, '_psmn_tasks', [
				'show_in_rest'  => [
					'schema' => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'id'        => [ 'type' => 'string' ],
								'text'      => [ 'type' => 'string' ],
								'completed' => [ 'type' => 'boolean' ],
							],
						],
					],
				],
				'single'        => true,
				'type'          => 'array',
				'auth_callback' => function() { return current_user_can( 'edit_posts' ); }
			] );

			register_post_meta( $post_type, '_psmn_notes', [
				'show_in_rest'  => [
					'schema' => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'id'          => [ 'type' => 'string' ],
								'title'       => [ 'type' => 'string' ],
								'description' => [ 'type' => 'string' ],
							],
						],
					],
				],
				'single'        => true,
				'type'          => 'array',
				'auth_callback' => function() { return current_user_can( 'edit_posts' ); }
			] );
		}
	}

	public function register_routes() {
		register_rest_route( 'psmn/v1', '/notes/(?P<id>\d+)', [
			'methods'             => 'GET',
			'callback'            => [ $this, 'get_notes' ],
			'permission_callback' => [ $this, 'check_permission' ],
		] );

		register_rest_route( 'psmn/v1', '/notes/(?P<id>\d+)', [
			'methods'             => 'POST',
			'callback'            => [ $this, 'update_notes' ],
			'permission_callback' => [ $this, 'check_permission' ],
		] );
	}

	public function check_permission( $request ) {
		$post_id = $request['id'];
		return current_user_can( 'edit_post', $post_id );
	}

	public function get_notes( $request ) {
		$post_id = $request['id'];
		$tasks   = get_post_meta( $post_id, '_psmn_tasks', true );
		$notes   = get_post_meta( $post_id, '_psmn_notes', true );

		return rest_ensure_response( [
			'tasks' => $tasks ? $tasks : [],
			'notes' => $notes ? $notes : [],
		] );
	}

	public function update_notes( $request ) {
		$post_id = $request['id'];
		$params  = $request->get_json_params();

		if ( isset( $params['tasks'] ) ) {
			update_post_meta( $post_id, '_psmn_tasks', $params['tasks'] );
		}

		if ( isset( $params['notes'] ) ) {
			update_post_meta( $post_id, '_psmn_notes', $params['notes'] );
		}

		return rest_ensure_response( [ 'success' => true ] );
	}
}
