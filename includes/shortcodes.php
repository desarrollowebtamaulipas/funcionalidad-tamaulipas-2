<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ══════════════════════════════════════════════════════════════════════════════
//  LAYOUT — Row / Col
// ══════════════════════════════════════════════════════════════════════════════

function ft2_row_shortcode( $atts, $content = null ) {
	$atts   = shortcode_atts( [ 'xclass' => '' ], $atts, 'row' );
	$output = '<div class="row ' . esc_attr( $atts['xclass'] ) . '">'
	          . do_shortcode( shortcode_unautop( $content ) )
	          . '</div>';
	return apply_filters( 'the_content', $output );
}
add_shortcode( 'row', 'ft2_row_shortcode' );


function ft2_col_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( [
		'size'   => 'md-6',
		'offset' => false,
		'order'  => false,
		'xclass' => false,
	], $atts, 'col' );

	$classes = trim(
		( ! empty( $atts['size'] )   ? 'col-' . esc_attr( $atts['size'] )      : '' ) . ' ' .
		( ! empty( $atts['offset'] ) ? 'offset-' . esc_attr( $atts['offset'] ) : '' ) . ' ' .
		( ! empty( $atts['order'] )  ? 'order-' . esc_attr( $atts['order'] )   : '' ) . ' ' .
		esc_attr( $atts['xclass'] )
	);

	if ( has_filter( 'the_content', 'wpautop' ) ) $content = shortcode_unautop( $content );

	$output = '<div class="' . esc_attr( $classes ) . '">' . do_shortcode( $content ) . '</div>';
	return apply_filters( 'the_content', $output );
}
add_shortcode( 'col', 'ft2_col_shortcode' );


// ══════════════════════════════════════════════════════════════════════════════
//  BOTONES
// ══════════════════════════════════════════════════════════════════════════════

function ft2_button_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( [
		'type'   => 'primary',
		'link'   => '#',
		'target' => '',
		'size'   => '',
		'xclass' => '',
		'data'   => '',
	], $atts, 'button' );

	$type_class   = 'btn-' . esc_attr( $atts['type'] );
	$size_class   = ! empty( $atts['size'] ) ? ' btn-' . esc_attr( $atts['size'] ) : '';
	$data_attr    = ! empty( $atts['data'] ) ? ' data-' . esc_attr( $atts['data'] ) : '';
	$target_attr  = ! empty( $atts['target'] ) ? ' target="' . esc_attr( $atts['target'] ) . '"' : '';

	return '<a href="' . esc_url( $atts['link'] ) . '" class="btn ' . $type_class . $size_class . ' ' . esc_attr( $atts['xclass'] ) . '"' . $data_attr . $target_attr . '>'
	       . do_shortcode( $content )
	       . '</a>';
}
add_shortcode( 'button', 'ft2_button_shortcode' );


function ft2_button_group_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( [
		'vertical' => false,
		'size'     => 'md',
		'xclass'   => 'mb-4',
	], $atts, 'button-group' );

	$btn_group = ( $atts['vertical'] === 'true' || $atts['vertical'] === '1' ) ? 'btn-group-vertical' : 'btn-group';

	return '<div class="clearfix ' . esc_attr( $atts['xclass'] ) . '"><div class="' . esc_attr( $btn_group ) . ' btn-group-' . esc_attr( $atts['size'] ) . '" role="group">'
	       . do_shortcode( shortcode_unautop( $content ) )
	       . '</div></div>';
}
add_shortcode( 'button-group', 'ft2_button_group_shortcode' );


// ══════════════════════════════════════════════════════════════════════════════
//  ACORDEÓN
// ══════════════════════════════════════════════════════════════════════════════

$GLOBALS['ft2_accordion_id'] = '';

function ft2_accordion_shortcode( $atts, $content = null ) {
	global $ft2_accordion_id;
	$atts = shortcode_atts( [
		'id'     => 'accordion-' . uniqid(),
		'xclass' => '',
	], $atts, 'accordion' );

	$ft2_accordion_id = $atts['id'];
	$output = '<div class="accordion ' . esc_attr( $atts['xclass'] ) . '" id="' . esc_attr( $atts['id'] ) . '">'
	          . do_shortcode( $content )
	          . '</div>';
	$output = apply_filters( 'the_content', $output );
	$ft2_accordion_id = '';
	return $output;
}
add_shortcode( 'accordion', 'ft2_accordion_shortcode' );


function ft2_accordion_item_shortcode( $atts, $content = null ) {
	global $ft2_accordion_id;
	$atts = shortcode_atts( [
		'title'     => 'Título',
		'collapsed' => 'true',
	], $atts, 'accordion-item' );

	$item_id       = uniqid();
	$aria_expanded = $atts['collapsed'] === 'true' ? 'false' : 'true';
	$btn_class     = 'accordion-button' . ( $atts['collapsed'] === 'true' ? ' collapsed' : '' );
	$collapse_cls  = 'accordion-collapse collapse' . ( $atts['collapsed'] === 'true' ? '' : ' show' );

	$output  = '<div class="accordion-item">';
	$output .= '<h2 class="accordion-header" id="heading-' . $item_id . '">';
	$output .= '<button class="' . $btn_class . '" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-' . $item_id . '" aria-expanded="' . $aria_expanded . '" aria-controls="collapse-' . $item_id . '">' . esc_html( $atts['title'] ) . '</button>';
	$output .= '</h2>';
	$output .= '<div id="collapse-' . $item_id . '" class="' . $collapse_cls . '" aria-labelledby="heading-' . $item_id . '" data-bs-parent="#' . esc_attr( $ft2_accordion_id ) . '">';
	$output .= '<div class="accordion-body">' . do_shortcode( $content ) . '</div>';
	$output .= '</div></div>';

	return apply_filters( 'the_content', $output );
}
add_shortcode( 'accordion-item', 'ft2_accordion_item_shortcode' );


// ══════════════════════════════════════════════════════════════════════════════
//  TABS
// ══════════════════════════════════════════════════════════════════════════════

function ft2_tabs_shortcode( $atts, $content = null ) {
	static $tabs_instance = 0;
	$tabs_instance++;

	$atts = shortcode_atts( [ 'pill' => 'false', 'xclass' => '' ], $atts );
	$nav_class = ( filter_var( $atts['pill'], FILTER_VALIDATE_BOOLEAN ) ? 'nav-pills' : 'nav-tabs' ) . ' ' . esc_attr( $atts['xclass'] );

	$content = trim( shortcode_unautop( $content ) );
	preg_match_all( '/\[tab([^\]]*)\](.*?)\[\/tab\]/s', $content, $matches );
	if ( empty( $matches[0] ) ) return '';

	$tabs_nav = $tabs_content = '';
	$has_active = false;

	foreach ( $matches[1] as $i => $tab_atts_raw ) {
		$tab_atts  = shortcode_parse_atts( $tab_atts_raw );
		$title     = $tab_atts['title'] ?? 'Tab ' . ( $i + 1 );
		$is_active = isset( $tab_atts['active'] ) && $tab_atts['active'] === 'true';
		if ( $is_active ) $has_active = true;

		$tab_id = 'bs-tab-' . $tabs_instance . '-' . $i;
		$active = $is_active ? 'active' : '';
		$show   = $is_active ? 'show active' : '';

		$tabs_nav .= '<li class="nav-item" role="presentation">
			<button class="nav-link ' . $active . '" id="' . $tab_id . '-tab" data-bs-toggle="tab" data-bs-target="#' . $tab_id . '" type="button" role="tab">' . esc_html( $title ) . '</button>
		</li>';

		$tabs_content .= '<div class="tab-pane fade ' . $show . '" id="' . $tab_id . '" role="tabpanel">' . do_shortcode( $matches[2][$i] ) . '</div>';
	}

	if ( ! $has_active ) {
		$tabs_nav     = preg_replace( '/nav-link/', 'nav-link active', $tabs_nav, 1 );
		$tabs_content = preg_replace( '/tab-pane fade/', 'tab-pane fade show active', $tabs_content, 1 );
	}

	return '<div class="tabs">
		<ul class="nav ' . $nav_class . '" role="tablist">' . $tabs_nav . '</ul>
		<div class="tab-content pt-2 pb-5 px-3">' . $tabs_content . '</div>
	</div>';
}
add_shortcode( 'tabs', 'ft2_tabs_shortcode' );

function ft2_tab_shortcode() { return ''; }
add_shortcode( 'tab', 'ft2_tab_shortcode' );


// ══════════════════════════════════════════════════════════════════════════════
//  ALERTAS
// ══════════════════════════════════════════════════════════════════════════════

function ft2_alert_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( [
		'type'        => 'primary',
		'dismissible' => 'false',
		'xclass'      => '',
	], $atts, 'alert' );

	$dismissible_class = '';
	$dismiss_button    = '';
	if ( $atts['dismissible'] === 'true' || $atts['dismissible'] === '1' ) {
		$dismissible_class = ' alert-dismissible fade show';
		$dismiss_button    = '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
	}

	return '<div class="alert alert-' . esc_attr( $atts['type'] ) . $dismissible_class . ' ' . esc_attr( $atts['xclass'] ) . '" role="alert">'
	       . do_shortcode( $content )
	       . $dismiss_button
	       . '</div>';
}
add_shortcode( 'alert', 'ft2_alert_shortcode' );


// ══════════════════════════════════════════════════════════════════════════════
//  TABLA
// ══════════════════════════════════════════════════════════════════════════════

function ft2_table_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( [
		'responsive' => false,
		'xclass'     => '',
		'striped'    => false,
		'bordered'   => false,
		'hover'      => false,
		'small'      => false,
	], $atts, 'table' );

	$table_class = 'table';
	if ( $atts['striped'] )  $table_class .= ' table-striped';
	if ( $atts['bordered'] ) $table_class .= ' table-bordered';
	if ( $atts['hover'] )    $table_class .= ' table-hover';
	if ( $atts['small'] )    $table_class .= ' table-sm';
	if ( ! empty( $atts['xclass'] ) ) $table_class .= ' ' . esc_attr( $atts['xclass'] );

	$html = preg_replace( '/<table(.*?)>/i', '<table$1 class="' . $table_class . '">', do_shortcode( $content ) );

	if ( $atts['responsive'] ) $html = '<div class="table-responsive">' . $html . '</div>';

	return apply_filters( 'the_content', $html );
}
add_shortcode( 'table', 'ft2_table_shortcode' );


// ══════════════════════════════════════════════════════════════════════════════
//  DATATABLE
// ══════════════════════════════════════════════════════════════════════════════

function ft2_datatable_shortcode( $atts, $content = null ) {
	static $counter = 0;
	$counter++;

	$atts = shortcode_atts( [
		'csv'   => '',
		'id'    => 'datatable-' . $counter,
		'class' => 'table table-striped mb-5',
	], $atts, 'datatable' );

	if ( ! empty( $atts['csv'] ) ) {
		return '<table id="' . esc_attr( $atts['id'] ) . '" class="' . esc_attr( $atts['class'] ) . '" data-csv="' . esc_url( $atts['csv'] ) . '"></table>';
	}

	$content = do_shortcode( $content );
	return preg_replace( '/<table(.*?)>/i', '<table$1 id="' . esc_attr( $atts['id'] ) . '" class="' . esc_attr( $atts['class'] ) . '">', $content );
}
add_shortcode( 'datatable', 'ft2_datatable_shortcode' );


function ft2_datatable_enqueue_scripts() {
	if ( ! is_singular() ) return;
	global $post;
	if ( ! has_shortcode( $post->post_content, 'datatable' ) ) return;

	// Core DataTables (base) — debe cargarse antes que la integración BS5
	wp_enqueue_style(  'datatables-core', 'https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.min.css', [], null );
	wp_enqueue_script( 'datatables-core', 'https://cdn.datatables.net/2.3.5/js/dataTables.min.js', [ 'jquery' ], null, true );

	// Integración Bootstrap 5 — depende del core
	wp_enqueue_script( 'datatables-bs5', 'https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.min.js', [ 'datatables-core' ], null, true );

	// Script de inicialización (archivo externo, sin heredoc para evitar problemas de encoding)
	wp_enqueue_script( 'ft2-datatable-init', FT2_PLUGIN_URL . 'admin/datatable-init.js', [ 'datatables-bs5' ], FT2_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ft2_datatable_enqueue_scripts' );


// ══════════════════════════════════════════════════════════════════════════════
//  VISOR PDF
// ══════════════════════════════════════════════════════════════════════════════

function ft2_pdf_shortcode( $atts ) {
	$atts = shortcode_atts( [
		'url'    => '',
		'width'  => '100%',
		'height' => '800px',
	], $atts, 'pdf' );

	if ( empty( $atts['url'] ) ) return '<p>Por favor, proporciona una URL válida del archivo PDF.</p>';

	return '<iframe class="mt-4 mb-4" src="https://docs.google.com/viewer?url=' . esc_url( $atts['url'] ) . '&embedded=true" width="' . esc_attr( $atts['width'] ) . '" height="' . esc_attr( $atts['height'] ) . '" style="border:none;"></iframe>';
}
add_shortcode( 'pdf', 'ft2_pdf_shortcode' );
