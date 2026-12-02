<?php
/*
Plugin Name:  Gobierno de Tamaulipas | Funcionalidad Tamaulipas 2.0
Plugin URI:   http://www.tamaulipas.gob.mx
Description:  Catálogo de shortcodes Bootstrap 5 con insertor visual para el editor clásico — Gobierno de Tamaulipas
Author:       Departamento de Maquetación y Desarrollo Digital
Version:      2.3.1
Requires at least: 5.9
Requires PHP: 7.4
GitHub Plugin URI: desarrollowebtamaulipas/funcionalidad-tamaulipas-2
Primary Branch: main
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'FT2_VERSION',    '2.3.1' );
define( 'FT2_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FT2_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// ── Shortcodes ────────────────────────────────────────────────────────────────
require_once FT2_PLUGIN_DIR . 'includes/shortcodes.php';

// ── Insertor visual para el Classic Editor (TinyMCE) ─────────────────────────
class FT2_Shortcode_Inserter {

	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'mce_external_plugins',  array( $this, 'register_tinymce_plugin' ) );
		add_action( 'media_buttons',         array( $this, 'add_media_button' ) );
	}

	public function enqueue_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) return;

		wp_enqueue_media(); // Selector de la biblioteca de medios.

		// Datos para el buscador de páginas y entradas (REST API).
		wp_add_inline_script( 'jquery', 'var ft2Data = ' . wp_json_encode( array(
			'restUrl'   => rest_url( 'wp/v2/search' ),
			'restNonce' => wp_create_nonce( 'wp_rest' ),
		) ) . ';' );

		// Los iconos son Dashicons, que WordPress ya carga en el escritorio.
		wp_enqueue_style( 'ft2-inserter', FT2_PLUGIN_URL . 'admin/shortcode-inserter.css', array( 'dashicons' ), FT2_VERSION );
	}

	public function register_tinymce_plugin( $plugins ) {
		$plugins['ft2_inserter'] = add_query_arg( 'ver', FT2_VERSION, FT2_PLUGIN_URL . 'admin/shortcode-inserter.js' );
		return $plugins;
	}

	public function add_media_button() {
		echo '<button type="button" id="ft2-open-btn" class="button" onclick="if(window.ft2OpenModal){ft2OpenModal();}else{alert(\'Cambia a la pestaña Visual para usar el insertor.\');}">'
		   . '<span class="ft2-btn-icon">{ }</span> Shortcode Bootstrap'
		   . '</button>';
	}
}
new FT2_Shortcode_Inserter();
