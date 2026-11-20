<?php
/**
 * Test block-editor integration.
 *
 * @package External_Permalinks_Redux
 */

/**
 * Class TestClassExternalPermalinksReduxBlockEditor.
 *
 * @coversDefaultClass External_Permalinks_Redux_Block_Editor
 */
class TestClassExternalPermalinksReduxBlockEditor extends WP_UnitTestCase {
	/**
	 * Test meta registration.
	 *
	 * @covers ::register_meta()
	 */
	public function test_register_meta() {
		global $wp_meta_keys;

		$wp_meta_keys = null;

		$this->assertFalse(
			registered_meta_key_exists(
				'post',
				external_permalinks_redux::get_instance()->meta_key_target
			),
			'Failed to assert that "target" meta key is not registered.'
		);

		$this->assertFalse(
			registered_meta_key_exists(
				'post',
				external_permalinks_redux::get_instance()->meta_key_type
			),
			'Failed to assert that "type" meta key is not registered.'
		);

		External_Permalinks_Redux_Block_Editor::get_instance()->register_meta();

		$this->assertTrue(
			registered_meta_key_exists(
				'post',
				external_permalinks_redux::get_instance()->meta_key_target
			),
			'Failed to assert that "target" meta key is registered.'
		);

		$this->assertTrue(
			registered_meta_key_exists(
				'post',
				external_permalinks_redux::get_instance()->meta_key_type
			),
			'Failed to assert that "type" meta key is registered.'
		);
	}

	/**
	 * Test overridding private meta editing.
	 *
	 * @covers ::allow_meta_updates()
	 */
	public function test_allow_meta_updates() {
		$this->assertTrue(
			External_Permalinks_Redux_Block_Editor::get_instance()->allow_meta_updates(
				true,
				'_a_random_key',
				'term'
			),
			'Failed to assert that a term\'s key is not modified..'
		);

		$this->assertTrue(
			External_Permalinks_Redux_Block_Editor::get_instance()->allow_meta_updates(
				true,
				'_a_random_key',
				'post'
			),
			'Failed to assert that unrelated key\'s protection is not modified.'
		);

		$this->assertFalse(
			External_Permalinks_Redux_Block_Editor::get_instance()->allow_meta_updates(
				true,
				external_permalinks_redux::get_instance()->meta_key_target,
				'post'
			),
			'Failed to assert that "target" key is not protected.'
		);

		$this->assertFalse(
			External_Permalinks_Redux_Block_Editor::get_instance()->allow_meta_updates(
				true,
				external_permalinks_redux::get_instance()->meta_key_type,
				'post'
			),
			'Failed to assert that "type" key is not protected.'
		);
	}

	/**
	 * Reset state changed by enqueueing tests.
	 */
	public function tear_down() {
		wp_dequeue_script( 'external-permalinks-redux' );
		wp_deregister_script( 'external-permalinks-redux' );
		unset( $GLOBALS['current_screen'] );

		parent::tear_down();
	}

	/**
	 * Prepare plugin as if an admin request were underway.
	 *
	 * @param string $screen Screen ID.
	 */
	protected function prepare_admin( $screen ) {
		remove_all_actions( 'admin_init' );
		do_action( 'admin_init' );
		external_permalinks_redux::get_instance()->action_admin_init();
		set_current_screen( $screen );
	}

	/**
	 * Test script enqueueing.
	 *
	 * @covers ::enqueue()
	 */
	public function test_enqueue() {
		$asset_handle = 'external-permalinks-redux';

		$this->assertFalse(
			wp_script_is( $asset_handle, 'enqueued' ),
			'Failed to assert that script is not enqueued.'
		);

		$this->prepare_admin( 'post' );
		External_Permalinks_Redux_Block_Editor::get_instance()->enqueue();

		$this->assertTrue(
			wp_script_is( $asset_handle, 'enqueued' ),
			'Failed to assert that script is enqueued.'
		);

		$this->assertStringContainsString(
			'externalPermalinksReduxConfig',
			wp_scripts()->get_data( $asset_handle, 'data' ),
			'Failed to assert that configuration data is added.'
		);

		// Asset data must survive the file being loaded more than once.
		wp_dequeue_script( $asset_handle );
		wp_deregister_script( $asset_handle );
		External_Permalinks_Redux_Block_Editor::get_instance()->enqueue();

		$this->assertNotEmpty(
			wp_scripts()->registered[ $asset_handle ]->deps,
			'Failed to assert that dependencies are set on repeated enqueue.'
		);
	}

	/**
	 * Test that script is limited to editors that can display the panel.
	 *
	 * @covers ::enqueue()
	 * @covers ::_is_supported_screen()
	 * @dataProvider data_unsupported_screens
	 *
	 * @param string $screen Screen ID.
	 */
	public function test_enqueue_unsupported_screen( $screen ) {
		$this->prepare_admin( $screen );
		External_Permalinks_Redux_Block_Editor::get_instance()->enqueue();

		$this->assertFalse(
			wp_script_is( 'external-permalinks-redux', 'enqueued' ),
			'Failed to assert that script is not enqueued.'
		);
	}

	/**
	 * Data provider for screens where script should not load.
	 *
	 * @return array
	 */
	public function data_unsupported_screens() {
		return array(
			'Widgets editor'        => array( 'widgets' ),
			'Customizer'            => array( 'customize' ),
			'Unsupported post type' => array( 'attachment' ),
		);
	}

	/**
	 * Test that script is not enqueued for a post type whose meta is not
	 * available to the block editor.
	 *
	 * @covers ::enqueue()
	 * @covers ::_get_panel_post_types()
	 */
	public function test_enqueue_without_custom_fields_support() {
		remove_post_type_support( 'page', 'custom-fields' );

		$this->prepare_admin( 'page' );
		$uses_panel = external_permalinks_redux::get_instance()->uses_block_editor_panel( 'page' );
		External_Permalinks_Redux_Block_Editor::get_instance()->enqueue();

		add_post_type_support( 'page', 'custom-fields' );

		$this->assertFalse(
			$uses_panel,
			'Failed to assert that panel is not used.'
		);

		$this->assertFalse(
			wp_script_is( 'external-permalinks-redux', 'enqueued' ),
			'Failed to assert that script is not enqueued.'
		);
	}

	/**
	 * Test that built script only depends on scripts available in every
	 * version of WordPress that displays the panel.
	 *
	 * WordPress silently skips a script with an unregistered dependency, so a
	 * dependency introduced by a tooling update (such as `react-jsx-runtime`,
	 * added in 6.6, or `wp-primitives`, added in 5.4) removes the panel from
	 * older versions.
	 *
	 * @coversNothing
	 */
	public function test_script_dependencies() {
		// phpcs:ignore Modernize.FunctionCalls.Dirname.FileConstant
		$asset_data = require dirname( dirname( __FILE__ ) ) . '/assets/build/index.asset.php';

		// Handles registered since WordPress 5.3.
		$allowed = array(
			'wp-components',
			'wp-compose',
			'wp-data',
			'wp-element',
			'wp-hooks',
			'wp-i18n',
			'wp-plugins',
		);

		$this->assertSame(
			array(),
			array_values( array_diff( $asset_data['dependencies'], $allowed ) ),
			'Failed to assert that script has no dependencies unavailable in WordPress 5.3.'
		);
	}

	/**
	 * Test conversion of status codes to format expected by Gutenberg's
	 * `SelectControl` component.
	 *
	 * @covers ::_get_status_codes()
	 */
	public function test__get_status_codes() {
		$class      = External_Permalinks_Redux_Block_Editor::get_instance();
		$reflection = new ReflectionClass( $class );

		$method = $reflection->getMethod( '_get_status_codes' );

		// Unnecessary since PHP 8.1 and deprecated in PHP 8.5.
		if ( PHP_VERSION_ID < 80100 ) {
			$method->setAccessible( true );
		}

		$this->prepare_admin( 'post' );

		$this->assertEquals(
			array(
				array(
					'label' => '-- Select --',
					'value' => 0,
				),
				array(
					'label' => 'Temporary (302)',
					'value' => 302,
				),
				array(
					'label' => 'Permanent (301)',
					'value' => 301,
				),
			),
			$method->invoke( $class ),
			'Failed to assert that status codes are transformed as expected.'
		);
	}
}
