<?php
/**
 * Class AdminCallbacks
 *
 * @package External_Permalinks_Redux
 */

/**
 * Test admin callbacks
 */
class AdminCallbacks extends WP_UnitTestCase {
	/**
	 * Redirect destination.
	 */
	const DESTINATION = 'https://w.org/';

	/**
	 * Redirect type.
	 */
	const TYPE = 302;

	/**
	 * Test post ID.
	 *
	 * @var int
	 */
	protected $post_id;

	/**
	 * Plugin instance.
	 *
	 * @var external_permalinks_redux
	 */
	protected $plugin;

	/**
	 * Metabox nonce.
	 *
	 * @var string
	 */
	protected $nonce;

	/**
	 * Create some objects with redirects.
	 */
	public function set_up() {
		parent::set_up();

		$this->plugin = external_permalinks_redux::get_instance();

		$this->post_id = $this->factory->post->create(
			array(
				'post_type' => 'post',
			)
		);

		$this->nonce = wp_create_nonce( 'external-permalinks-redux' );
	}

	/**
	 * Test metabox rendering.
	 */
	public function test_meta_box() {
		ob_start();
		$this->plugin->meta_box( get_post( $this->post_id ) );
		$meta_box_contents = ob_get_clean();

		$this->assertStringContainsString( 'value="' . $this->nonce . '"', $meta_box_contents );

		foreach ( array_keys( $this->plugin->status_codes ) as $code ) {
			$this->assertStringContainsString( 'value="' . $code . '"', $meta_box_contents );
		}
	}

	/**
	 * Test metabox save.
	 */
	public function test_save_callback() {
		add_filter( 'use_block_editor_for_post', '__return_false' );

		$_POST[ $this->plugin->meta_key_target . '_nonce' ] = $this->nonce;
		$_POST[ $this->plugin->meta_key_target . '_url' ] = self::DESTINATION;
		$_POST[ $this->plugin->meta_key_target . '_type' ] = self::TYPE;

		$this->plugin->action_save_post( $this->post_id );

		$this->assertStringContainsString( self::DESTINATION, get_post_meta( $this->post_id, $this->plugin->meta_key_target, true ) );
		$this->assertStringContainsString( (string) self::TYPE, get_post_meta( $this->post_id, $this->plugin->meta_key_type, true ) );
	}

	/**
	 * Test metabox save when metabox is displayed within the block editor.
	 */
	public function test_save_callback_in_block_editor() {
		add_filter( 'use_block_editor_for_post', '__return_true' );

		$_POST[ $this->plugin->meta_key_target . '_nonce' ] = $this->nonce;
		$_POST[ $this->plugin->meta_key_target . '_url' ]   = self::DESTINATION;
		$_POST[ $this->plugin->meta_key_target . '_type' ]  = self::TYPE;

		$this->plugin->action_save_post( $this->post_id );

		$this->assertSame( self::DESTINATION, get_post_meta( $this->post_id, $this->plugin->meta_key_target, true ) );
	}

	/**
	 * Test that nothing is saved without the metabox's nonce.
	 */
	public function test_save_callback_without_nonce() {
		unset( $_POST[ $this->plugin->meta_key_target . '_nonce' ] );
		$_POST[ $this->plugin->meta_key_target . '_url' ] = self::DESTINATION;

		$this->plugin->action_save_post( $this->post_id );

		$this->assertSame( '', get_post_meta( $this->post_id, $this->plugin->meta_key_target, true ) );
	}

	/**
	 * Test that metabox is always registered, but hidden in the block editor
	 * only when the sidebar panel replaces it.
	 */
	public function test_meta_box_registration() {
		global $wp_meta_boxes;

		remove_post_type_support( 'page', 'custom-fields' );

		$wp_meta_boxes = array();
		$this->plugin->action_admin_init();

		add_post_type_support( 'page', 'custom-fields' );

		$this->assertTrue( $this->plugin->uses_block_editor_panel( 'post' ) );

		$post_meta_box = $wp_meta_boxes['post']['normal']['default']['external-permalinks-redux'];
		$page_meta_box = $wp_meta_boxes['page']['normal']['default']['external-permalinks-redux'];

		$this->assertTrue( $post_meta_box['args']['__back_compat_meta_box'] );
		$this->assertTrue( empty( $page_meta_box['args']['__back_compat_meta_box'] ) );
	}
}
