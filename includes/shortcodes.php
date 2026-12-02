<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Shortcodes de Bootstrap 5. El tema carga Bootstrap; aquí solo se arma el HTML.
 *
 * WordPress ya pasa toda la entrada por sus filtros (párrafos, imágenes, etc.) antes y
 * después de los shortcodes, así que cada shortcode solo procesa los shortcodes que
 * lleva adentro (ft2_contenido). No se vuelve a aplicar 'the_content'.
 */

// ══════════════════════════════════════════════════════════════════════════════
//  AYUDANTES
// ══════════════════════════════════════════════════════════════════════════════

/**
 * Contenido de un shortcode, listo para meterlo en su etiqueta.
 *
 * Cuando [shortcode] y [/shortcode] van en su propio renglón, WordPress quita el <p> de afuera pero deja
 * un </p> suelto al principio del contenido y un <p> al final ("</p><table>…</table><p>"). En el HTML eso
 * crea párrafos vacíos, así que se quitan. Pasa lo mismo entre shortcodes anidados (entre un
 * [accordion-item] y el siguiente): se quitan los <p>, </p> y <br /> pegados a etiquetas de bloque, igual que
 * hace wpautop() de WordPress. Luego se procesan los shortcodes de adentro.
 */
function ft2_contenido( $content ) {
	$content = shortcode_unautop( trim( (string) $content ) );
	$content = preg_replace( '#^(?:\s*(?:</p>|<br\s*/?>))+#i', '', $content );
	$content = preg_replace( '#(?:(?:<p>|<br\s*/?>)\s*)+$#i', '', $content );
	$html    = do_shortcode( trim( $content ) );

	$bloque = '</?(?:table|thead|tfoot|caption|colgroup|col|tbody|tr|td|th|div|dl|dd|dt|ul|ol|li|pre|form|blockquote|address|style|p|h[1-6]|hr|fieldset|legend|section|article|aside|header|footer|nav|figure|figcaption|details|menu|summary)\b[^>]*>';
	$html   = preg_replace( '#(?:<p>|<br\s*/?>)\s*(' . $bloque . ')#i', '$1', $html );
	return preg_replace( '#(' . $bloque . ')\s*(?:</p>|<br\s*/?>)#i', '$1', $html );
}

/** Junta clases CSS sin vacíos ni repetidas. Devuelve el texto sin escapar. */
function ft2_clases( ...$grupos ) {
	$clases = array();
	foreach ( $grupos as $grupo ) {
		foreach ( preg_split( '/\s+/', trim( (string) $grupo ) ) as $clase ) {
			if ( '' !== $clase && 'false' !== $clase ) $clases[ $clase ] = true;
		}
	}
	return implode( ' ', array_keys( $clases ) );
}

/** Atributo de sí/no: true, "true", "1" o "yes". */
function ft2_si( $valor ) {
	return true === $valor || in_array( strtolower( (string) $valor ), array( 'true', '1', 'yes' ), true );
}

/** Identificador único en la página (siempre el mismo orden, a diferencia de uniqid()). */
function ft2_id( $prefijo ) {
	static $n = array();
	$n[ $prefijo ] = isset( $n[ $prefijo ] ) ? $n[ $prefijo ] + 1 : 1;
	return $prefijo . '-' . $n[ $prefijo ];
}

/**
 * Acordeón en curso, para los [accordion-item].
 * ft2_acordeon( 'id' ) entra, ft2_acordeon( null ) sale, ft2_acordeon() devuelve su id ('' si no hay).
 * ft2_acordeon( true ) marca que ya tiene un elemento abierto y devuelve si ya lo tenía.
 * Cada [accordion] lleva su propia marca aunque dos repitan el mismo id.
 */
function ft2_acordeon( $id = false ) {
	static $pila = array();
	$tope = count( $pila ) - 1;
	if ( is_string( $id ) ) {
		$pila[] = array( 'id' => $id, 'abierto' => false );
	} elseif ( null === $id ) {
		array_pop( $pila );
	} elseif ( true === $id ) {
		if ( $tope < 0 ) return false;
		$ya = $pila[ $tope ]['abierto'];
		$pila[ $tope ]['abierto'] = true;
		return $ya;
	}
	return $pila ? $pila[ count( $pila ) - 1 ]['id'] : '';
}

/**
 * Agrega clases (y, si se pide, un id) a las etiquetas <table> del HTML.
 * Si la tabla ya tiene class, se juntan en lugar de poner un segundo class (que el navegador ignora).
 */
function ft2_marcar_tablas( $html, $clases, $id = '', $limite = -1 ) {
	return preg_replace_callback( '/<table\b([^>]*)>/i', function ( $m ) use ( $clases, $id ) {
		$attrs = $m[1];
		if ( preg_match( '/\sclass\s*=\s*(["\'])(.*?)\1/is', $attrs, $c ) ) {
			$attrs = str_replace( $c[0], ' class="' . esc_attr( ft2_clases( $c[2], $clases ) ) . '"', $attrs );
		} else {
			$attrs .= ' class="' . esc_attr( $clases ) . '"';
		}
		if ( '' !== $id ) {
			$attrs = preg_replace( '/\sid\s*=\s*(["\']).*?\1/is', '', $attrs ) . ' id="' . esc_attr( $id ) . '"';
		}
		return '<table' . $attrs . '>';
	}, $html, $limite );
}

// ══════════════════════════════════════════════════════════════════════════════
//  LAYOUT — Row / Col
// ══════════════════════════════════════════════════════════════════════════════

function ft2_row_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array( 'xclass' => '' ), $atts, 'row' );
	return '<div class="' . esc_attr( ft2_clases( 'row', $atts['xclass'] ) ) . '">' . ft2_contenido( $content ) . '</div>';
}
add_shortcode( 'row', 'ft2_row_shortcode' );

function ft2_col_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'size'   => 'md-6',
		'offset' => '',
		'order'  => '',
		'xclass' => '',
	), $atts, 'col' );

	$clases = ft2_clases(
		'' !== $atts['size'] ? 'col-' . $atts['size'] : '',
		'' !== $atts['offset'] ? 'offset-' . $atts['offset'] : '',
		'' !== $atts['order'] ? 'order-' . $atts['order'] : '',
		$atts['xclass']
	);
	return '<div class="' . esc_attr( $clases ) . '">' . ft2_contenido( $content ) . '</div>';
}
add_shortcode( 'col', 'ft2_col_shortcode' );

// ══════════════════════════════════════════════════════════════════════════════
//  BOTONES
// ══════════════════════════════════════════════════════════════════════════════

function ft2_button_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'type'   => 'primary',
		'link'   => '#',
		'target' => '',
		'size'   => '',
		'xclass' => '',
		'data'   => '',
	), $atts, 'button' );

	$clases = ft2_clases( 'btn', 'btn-' . ( '' !== $atts['type'] ? $atts['type'] : 'primary' ), '' !== $atts['size'] ? 'btn-' . $atts['size'] : '', $atts['xclass'] );
	$extra  = ( '' !== $atts['data'] ? ' data-' . esc_attr( $atts['data'] ) : '' )
	        . ( '' !== $atts['target'] ? ' target="' . esc_attr( $atts['target'] ) . '"' : '' );

	return '<a href="' . esc_url( $atts['link'] ) . '" class="' . esc_attr( $clases ) . '"' . $extra . '>' . ft2_contenido( $content ) . '</a>';
}
add_shortcode( 'button', 'ft2_button_shortcode' );

function ft2_button_group_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'vertical' => false,
		'size'     => 'md',
		'xclass'   => 'mb-4',
	), $atts, 'button-group' );

	$grupo = ft2_clases( ft2_si( $atts['vertical'] ) ? 'btn-group-vertical' : 'btn-group', 'btn-group-' . $atts['size'] );
	return '<div class="' . esc_attr( ft2_clases( 'clearfix', $atts['xclass'] ) ) . '"><div class="' . esc_attr( $grupo ) . '" role="group">'
	     . ft2_contenido( $content ) . '</div></div>';
}
add_shortcode( 'button-group', 'ft2_button_group_shortcode' );

// ══════════════════════════════════════════════════════════════════════════════
//  ACORDEÓN
// ══════════════════════════════════════════════════════════════════════════════

function ft2_accordion_shortcode( $atts, $content = null ) {
	// Un [accordion] sin contenido (por ejemplo, uno de más que quedó al copiar y pegar)
	// solo dejaría un hueco con margen que corta el borde de los elementos. No se pinta.
	if ( '' === trim( (string) $content ) ) return '';

	$atts = shortcode_atts( array( 'id' => '', 'xclass' => '' ), $atts, 'accordion' );
	$id   = '' !== $atts['id'] ? $atts['id'] : ft2_id( 'accordion' );

	ft2_acordeon( $id );
	$html = '<div class="' . esc_attr( ft2_clases( 'accordion', $atts['xclass'] ) ) . '" id="' . esc_attr( $id ) . '">' . ft2_contenido( $content ) . '</div>';
	ft2_acordeon( null );
	return $html;
}
add_shortcode( 'accordion', 'ft2_accordion_shortcode' );

function ft2_accordion_item_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'title'     => 'Título',
		'collapsed' => 'true',
	), $atts, 'accordion-item' );

	$id      = ft2_id( 'ft2-acc' );
	$cerrado = ft2_si( $atts['collapsed'] );
	$padre   = ft2_acordeon();

	// En un acordeón solo puede haber uno abierto: si varios traen collapsed="false",
	// se abre el primero (si no, al abrir otro se cierran y parece que fallan).
	if ( '' !== $padre && ! $cerrado ) {
		$cerrado = ft2_acordeon( true );
	}

	return '<div class="accordion-item">'
	     . '<h2 class="accordion-header" id="heading-' . $id . '">'
	     . '<button class="accordion-button' . ( $cerrado ? ' collapsed' : '' ) . '" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-' . $id . '" aria-expanded="' . ( $cerrado ? 'false' : 'true' ) . '" aria-controls="collapse-' . $id . '">' . esc_html( wptexturize( $atts['title'] ) ) . '</button>'
	     . '</h2>'
	     . '<div id="collapse-' . $id . '" class="accordion-collapse collapse' . ( $cerrado ? '' : ' show' ) . '" aria-labelledby="heading-' . $id . '"' . ( '' !== $padre ? ' data-bs-parent="#' . esc_attr( $padre ) . '"' : '' ) . '>'
	     . '<div class="accordion-body">' . ft2_contenido( $content ) . '</div>'
	     . '</div></div>';
}
add_shortcode( 'accordion-item', 'ft2_accordion_item_shortcode' );

// ══════════════════════════════════════════════════════════════════════════════
//  TABS
// ══════════════════════════════════════════════════════════════════════════════

function ft2_tabs_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array( 'pill' => 'false', 'xclass' => '' ), $atts, 'tabs' );

	// [tab] no se procesa por separado: aquí se leen su título y contenido.
	preg_match_all( '/\[tab([^\]]*)\](.*?)\[\/tab\]/s', shortcode_unautop( trim( (string) $content ) ), $tabs, PREG_SET_ORDER );
	if ( ! $tabs ) return '';

	$grupo  = ft2_id( 'bs-tab' );
	$activa = null;
	foreach ( $tabs as $i => $tab ) {
		$tabs[ $i ][1] = (array) shortcode_parse_atts( $tab[1] );
		if ( null === $activa && isset( $tabs[ $i ][1]['active'] ) && 'true' === $tabs[ $i ][1]['active'] ) {
			$activa = $i;
		}
	}
	$activa = null === $activa ? 0 : $activa; // Si ninguna está marcada, se abre la primera.

	$nav = $paneles = '';
	foreach ( $tabs as $i => $tab ) {
		$id     = $grupo . '-' . $i;
		$titulo = isset( $tab[1]['title'] ) ? $tab[1]['title'] : 'Tab ' . ( $i + 1 );
		$nav     .= '<li class="nav-item" role="presentation"><button class="nav-link' . ( $i === $activa ? ' active' : '' ) . '" id="' . $id . '-tab" data-bs-toggle="tab" data-bs-target="#' . $id . '" type="button" role="tab">' . esc_html( wptexturize( $titulo ) ) . '</button></li>';
		$paneles .= '<div class="tab-pane fade' . ( $i === $activa ? ' show active' : '' ) . '" id="' . $id . '" role="tabpanel">' . ft2_contenido( $tab[2] ) . '</div>';
	}

	return '<div class="tabs"><ul class="' . esc_attr( ft2_clases( 'nav', ft2_si( $atts['pill'] ) ? 'nav-pills' : 'nav-tabs', $atts['xclass'] ) ) . '" role="tablist">' . $nav . '</ul>'
	     . '<div class="tab-content pt-2 pb-5 px-3">' . $paneles . '</div></div>';
}
add_shortcode( 'tabs', 'ft2_tabs_shortcode' );

function ft2_tab_shortcode() { return ''; } // Solo dentro de [tabs].
add_shortcode( 'tab', 'ft2_tab_shortcode' );

// ══════════════════════════════════════════════════════════════════════════════
//  ALERTAS
// ══════════════════════════════════════════════════════════════════════════════

function ft2_alert_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'type'        => 'primary',
		'dismissible' => 'false',
		'xclass'      => '',
	), $atts, 'alert' );

	$cerrable = ft2_si( $atts['dismissible'] );
	return '<div class="' . esc_attr( ft2_clases( 'alert', 'alert-' . $atts['type'], $cerrable ? 'alert-dismissible fade show' : '', $atts['xclass'] ) ) . '" role="alert">'
	     . ft2_contenido( $content )
	     . ( $cerrable ? '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>' : '' )
	     . '</div>';
}
add_shortcode( 'alert', 'ft2_alert_shortcode' );

// ══════════════════════════════════════════════════════════════════════════════
//  TABLA
// ══════════════════════════════════════════════════════════════════════════════

function ft2_table_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'responsive' => false,
		'xclass'     => '',
		'striped'    => false,
		'bordered'   => false,
		'hover'      => false,
		'small'      => false,
	), $atts, 'table' );

	$clases = ft2_clases(
		'table',
		ft2_si( $atts['striped'] ) ? 'table-striped' : '',
		ft2_si( $atts['bordered'] ) ? 'table-bordered' : '',
		ft2_si( $atts['hover'] ) ? 'table-hover' : '',
		ft2_si( $atts['small'] ) ? 'table-sm' : '',
		$atts['xclass']
	);
	$html = ft2_marcar_tablas( ft2_contenido( $content ), $clases );
	return ft2_si( $atts['responsive'] ) ? '<div class="table-responsive">' . $html . '</div>' : $html;
}
add_shortcode( 'table', 'ft2_table_shortcode' );

// ══════════════════════════════════════════════════════════════════════════════
//  DATATABLE (tabla con buscador y paginación)
// ══════════════════════════════════════════════════════════════════════════════

function ft2_datatable_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts( array(
		'csv'   => '',
		'id'    => '',
		'class' => 'table table-striped mb-5',
	), $atts, 'datatable' );

	$id = '' !== $atts['id'] ? $atts['id'] : ft2_id( 'datatable' );
	if ( '' !== $atts['csv'] ) {
		return '<table id="' . esc_attr( $id ) . '" class="' . esc_attr( $atts['class'] ) . '" data-csv="' . esc_url( $atts['csv'] ) . '"></table>';
	}
	return ft2_marcar_tablas( ft2_contenido( $content ), $atts['class'], $id, 1 );
}
add_shortcode( 'datatable', 'ft2_datatable_shortcode' );

/** Solo en las páginas que usan [datatable]. */
function ft2_datatable_enqueue_scripts() {
	$post = is_singular() ? get_post() : null;
	if ( ! $post || ! has_shortcode( $post->post_content, 'datatable' ) ) return;

	$cdn = 'https://cdn.datatables.net/2.3.5/';
	wp_enqueue_style( 'datatables-core', $cdn . 'css/dataTables.bootstrap5.min.css', array(), null );
	wp_enqueue_script( 'datatables-core', $cdn . 'js/dataTables.min.js', array( 'jquery' ), null, true );
	wp_enqueue_script( 'datatables-bs5', $cdn . 'js/dataTables.bootstrap5.min.js', array( 'datatables-core' ), null, true );
	wp_enqueue_script( 'ft2-datatable-init', FT2_PLUGIN_URL . 'admin/datatable-init.js', array( 'datatables-bs5' ), FT2_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ft2_datatable_enqueue_scripts' );

// ══════════════════════════════════════════════════════════════════════════════
//  VISOR PDF
// ══════════════════════════════════════════════════════════════════════════════

/**
 * El navegador muestra el PDF dentro de la página; ya no pasa por el visor de Google.
 * Se carga solo al llegar a él (loading="lazy"). Donde el navegador no muestra PDF dentro de la página
 * (por ejemplo Chrome en Android), queda el botón «Abrir el PDF», que siempre está.
 * Otros archivos (Word, Excel) no se pueden mostrar: solo sale el botón para descargarlos.
 * Todo va en <span> porque el shortcode a veces queda dentro de un <p>.
 */
function ft2_pdf_shortcode( $atts ) {
	$atts = shortcode_atts( array(
		'url'    => '',
		'width'  => '100%',
		'height' => '800px',
	), $atts, 'pdf' );

	$url = esc_url( $atts['url'] );
	if ( '' === $url ) return '<p>Por favor, proporciona una URL válida del archivo PDF.</p>';

	$es_pdf = 'pdf' === strtolower( pathinfo( (string) wp_parse_url( $atts['url'], PHP_URL_PATH ), PATHINFO_EXTENSION ) );
	$boton  = '<a class="btn btn-outline-primary btn-sm" href="' . $url . '" target="_blank" rel="noopener">' . ( $es_pdf ? 'Abrir el PDF' : 'Descargar el documento' ) . '</a>';
	if ( ! $es_pdf ) {
		return '<span class="ft2-pdf d-block mt-4 mb-4">' . $boton . '</span>';
	}
	return '<span class="ft2-pdf d-block mt-4 mb-4">'
	     . '<iframe src="' . $url . '" title="Documento PDF" loading="lazy" width="' . esc_attr( $atts['width'] ) . '" height="' . esc_attr( $atts['height'] ) . '" style="display:block;border:none;max-width:100%"></iframe>'
	     . '<span class="d-block mt-2">' . $boton . '</span>'
	     . '</span>';
}
add_shortcode( 'pdf', 'ft2_pdf_shortcode' );
