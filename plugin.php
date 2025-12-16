<?php
/**
 * Plugin Name:       Word Switcher Core Blocks
 * Description:       Example block scaffolded with Create Block tool.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * Text Domain:       word-switcher
 *
 * @package           word-switcher-core-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register assets for the plugin.
 */
function word_switcher_core_blocks_register_assets() {
	$dir = plugin_dir_path( __FILE__ );
	define( 'WS_FORMAT_SCRIPT', 'word-switcher-core-blocks-register-format-type' );

	// Register the Format API script for the editor.
	$script_asset = require "$dir/build/js/register-format-type.asset.php";

	wp_register_script(
		WS_FORMAT_SCRIPT,
		plugins_url( 'build/js/register-format-type.js', __FILE__ ),
		$script_asset['dependencies'],
		$script_asset['version'],
		true
	);
}

add_action( 'init', 'word_switcher_core_blocks_register_assets' );


/**
 * Enqueue format type in the editor.
 */
function word_switcher_core_blocks_enqueue_block_editor_assets() {
	wp_enqueue_script( WS_FORMAT_SCRIPT );
}

add_action( 'enqueue_block_editor_assets', 'word_switcher_core_blocks_enqueue_block_editor_assets' );
