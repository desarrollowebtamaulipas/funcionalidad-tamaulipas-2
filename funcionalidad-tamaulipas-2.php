<?php
/*
Plugin Name:  Gobierno de Tamaulipas | Funcionalidad Tamaulipas 2.0
Plugin URI:   http://www.tamaulipas.gob.mx
Description:  Catálogo de shortcodes Bootstrap 5 con insertor visual para el editor clásico — Gobierno de Tamaulipas
Author:       Departamento de Diseño de Interfaces Gráficas
Version:      2.2.8
GitHub Plugin URI: desarrollowebtamaulipas/funcionalidad-tamaulipas-2
Primary Branch: main
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'FT2_VERSION',    '2.2.8' );
define( 'FT2_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FT2_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// ── Shortcodes ────────────────────────────────────────────────────────────────
require_once FT2_PLUGIN_DIR . 'includes/shortcodes.php';

// ── Insertor visual para el Classic Editor (TinyMCE) ─────────────────────────
class FT2_Shortcode_Inserter {

	public function __construct() {
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_filter( 'mce_external_plugins',  [ $this, 'register_tinymce_plugin' ] );
		add_action( 'media_buttons',         [ $this, 'add_media_button' ] );
	}

	public function enqueue_assets( $hook ) {
		if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ] ) ) return;

		wp_enqueue_media(); // Habilita wp.media para el selector de archivos

		// Datos globales para el insertor (REST API para búsqueda interna)
		wp_add_inline_script( 'jquery', 'var ft2Data = ' . wp_json_encode( [
			'restUrl'   => rest_url( 'wp/v2/search' ),
			'restNonce' => wp_create_nonce( 'wp_rest' ),
		] ) . ';' );

		wp_enqueue_style(
			'font-awesome-6',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			[],
			'6.5.2'
		);

		wp_enqueue_style(
			'ft2-inserter',
			FT2_PLUGIN_URL . 'admin/shortcode-inserter.css',
			[ 'font-awesome-6' ],
			FT2_VERSION
		);
	}

	public function register_tinymce_plugin( $plugins ) {
		$plugins['ft2_inserter'] = FT2_PLUGIN_URL . 'admin/shortcode-inserter.js';
		return $plugins;
	}

	public function add_media_button() {
		echo '<button type="button" id="ft2-open-btn" class="button" onclick="ft2OpenModal()">'
		   . '<span class="ft2-btn-icon">{ }</span> Shortcode Bootstrap'
		   . '</button>';
	}
}
new FT2_Shortcode_Inserter();
