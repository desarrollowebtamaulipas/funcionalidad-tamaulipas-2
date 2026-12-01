/* global tinymce */
(function () {
	'use strict';

	// ── Catálogo de shortcodes ─────────────────────────────────────────────────
	var SHORTCODES = [
		{
			category: 'Layout',
			items: [
				{
					id: 'row',
					name: 'Row',
					icon: '<span class="dashicons dashicons-columns"></span>',
					desc: 'Fila Bootstrap',
					fields: [
						{
							id: 'numcols',
							label: 'Número de columnas',
							type: 'select',
							options: [
								{ value: '2', label: '2 columnas' },
								{ value: '3', label: '3 columnas' },
								{ value: '4', label: '4 columnas' }
							],
							default: '2',
							controls: 'colsize',
							controlsMap: { '2': 'md-6', '3': 'md-4', '4': 'md-3' }
						},
						{
							id: 'colsize',
							label: 'Tamaño de columna',
							type: 'select',
							options: [
								'md-1','md-2','md-3','md-4','md-5','md-6',
								'md-7','md-8','md-9','md-10','md-11','md-12',
								'sm-6','sm-12','lg-4','lg-6','lg-8'
							],
							default: 'md-6'
						},
						{ id: 'xclass', label: 'Clases adicionales para el row', type: 'text', placeholder: 'ej. my-4 g-3', default: 'mb-5' }
					],
					wrap: true,
					build: function (v) {
						var cols    = parseInt(v.numcols) || 2;
						var size    = v.colsize || 'md-6';
						var inner   = '';
						for (var i = 0; i < cols; i++) {
							inner += '\n[col size="' + size + '"]\nContenido\n[/col]';
						}
						return '[row' + opt('xclass', v.xclass) + ']' + inner + '\n[/row]';
					}
				}
			]
		},
		{
			category: 'Botones',
			items: [
				{
					id: 'button',
					name: 'Botón',
					icon: '<span class="dashicons dashicons-button"></span>',
					desc: 'Botón Bootstrap',
					fields: [
						{ id: 'label', label: 'Texto del botón', type: 'text', placeholder: 'Haz clic aquí', required: true },
						{
							id: 'linktype', label: 'Tipo de enlace', type: 'select',
							options: [
								{ value: 'external', label: '🌐 URL externa' },
								{ value: 'internal', label: '📄 Página interna' },
								{ value: 'pdf',      label: '📋 Archivo PDF' }
							],
							default: 'external'
						},
						{ id: 'link_external', label: 'URL', type: 'url', placeholder: 'https://...', default: '#', showWhen: { field: 'linktype', value: 'external' } },
						{ id: 'link_internal', label: 'Buscar página o entrada', type: 'internal-search', showWhen: { field: 'linktype', value: 'internal' } },
						{ id: 'link_pdf', label: 'URL del PDF', type: 'url', placeholder: 'https://...', mediaButton: true, showWhen: { field: 'linktype', value: 'pdf' } },
						{
							id: 'type', label: 'Estilo', type: 'select',
							options: ['primary','secondary','success','danger','warning','info','light','dark','link',
								'outline-primary','outline-secondary','outline-success','outline-danger','outline-warning','outline-info'],
							default: 'primary'
						},
						{
							id: 'size', label: 'Tamaño', type: 'select',
							options: [{ value: '', label: 'Normal' }, 'lg', 'sm'],
							default: 'sm'
						},
						{
							id: 'target', label: 'Target', type: 'select',
							options: [{ value: '', label: 'Mismo tab' }, { value: '_blank', label: 'Nueva pestaña' }],
							default: ''
						},
						{ id: 'xclass', label: 'Clases adicionales', type: 'text', placeholder: '' }
					],
					build: function (v) {
						var url = v['link_' + v.linktype] || '#';
						return '[button' + opt('type', v.type) + ' link="' + url + '"' + opt('target', v.target) + opt('size', v.size) + opt('xclass', v.xclass) + ']' + (v.label || 'Botón') + '[/button]';
					}
				},
				// { id: 'button-group', /* oculto temporalmente */ }
			]
		},
		{
			category: 'Contenido',
			items: [
				{
					id: 'alert',
					name: 'Alerta',
					icon: '<span class="dashicons dashicons-warning"></span>',
					desc: 'Mensaje de alerta',
					fields: [
						{ id: 'mensaje', label: 'Mensaje', type: 'textarea', placeholder: 'Escribe el mensaje de la alerta...', required: true },
						{
							id: 'type', label: 'Tipo', type: 'select',
							options: ['primary','secondary','success','danger','warning','info','light','dark'],
							default: 'primary'
						},
						{
							id: 'dismissible', label: 'Cerrable', type: 'select',
							options: [{ value: 'false', label: 'No' }, { value: 'true', label: 'Sí' }],
							default: 'false'
						},
						{ id: 'xclass', label: 'Clases adicionales', type: 'text', placeholder: '' }
					],
					build: function (v) {
						return '[alert' + opt('type', v.type) + opt('dismissible', v.dismissible) + opt('xclass', v.xclass) + ']' + (v.mensaje || 'Texto de la alerta') + '[/alert]';
					}
				},
				{
					id: 'pdf',
					name: 'Visor PDF',
					icon: '<span class="dashicons dashicons-pdf"></span>',
					desc: 'Incrustar un archivo PDF',
					fields: [
						{ id: 'url',    label: 'URL del PDF', type: 'url', placeholder: 'https://...', required: true, mediaButton: true },
						{ id: 'width',  label: 'Ancho',  type: 'text', placeholder: '100%',  default: '100%' },
						{ id: 'height', label: 'Alto',   type: 'text', placeholder: '800px', default: '800px' }
					],
					build: function (v) {
						return '[pdf url="' + (v.url || '') + '"' + opt('width', v.width) + opt('height', v.height) + ']';
					}
				},
				{
					id: 'datatable',
					name: 'DataTable',
					icon: '<span class="dashicons dashicons-database"></span>',
					desc: 'Tabla interactiva con búsqueda',
					fields: [
						{ id: 'csv', label: 'Archivo CSV (opcional)', type: 'url', placeholder: 'https://... dejar vacío para usar tabla HTML', mediaButton: true, mediaTitle: 'Seleccionar CSV', mediaType: '' }
					],
					htmlContent: true,
					build: function (v) {
						if (v.csv) {
							return '[datatable csv="' + v.csv + '"]';
						}
						return '[datatable]\n<table>\n  <thead>\n    <tr><th>Columna 1</th><th>Columna 2</th></tr>\n  </thead>\n  <tbody>\n    <tr><td>Dato 1</td><td>Dato 2</td></tr>\n    <tr><td>Dato 3</td><td>Dato 4</td></tr>\n  </tbody>\n</table>\n[/datatable]';
					}
				}
			]
		},
		{
			category: 'Acordeón',
			items: [
				{
					id: 'accordion',
					name: 'Acordeón',
					icon: '<span class="dashicons dashicons-list-view"></span>',
					desc: 'Contenedor de acordeón',
					fields: [
						{
							id: 'numitems', label: 'Número de secciones', type: 'select',
							options: [
								{ value: '1', label: '1 sección' },
								{ value: '2', label: '2 secciones' },
								{ value: '3', label: '3 secciones' }
							],
							default: '2'
						},
						{ id: 'title1', label: 'Título sección 1', type: 'text', placeholder: 'Sección 1', default: 'Sección 1' },
						{ id: 'title2', label: 'Título sección 2', type: 'text', placeholder: 'Sección 2', default: 'Sección 2', showWhen: { field: 'numitems', min: 2 } },
						{ id: 'title3', label: 'Título sección 3', type: 'text', placeholder: 'Sección 3', default: 'Sección 3', showWhen: { field: 'numitems', min: 3 } },
						{ id: 'xclass', label: 'Clases adicionales', type: 'text', placeholder: '', default: 'mb-5' }
					],
					wrap: true,
					build: function (v) {
						var num    = parseInt(v.numitems) || 2;
						var titles = [ v.title1 || 'Sección 1', v.title2 || 'Sección 2', v.title3 || 'Sección 3' ];
						var inner  = '';
						for (var i = 0; i < num; i++) {
							var collapsedAttr = i === 0 ? ' collapsed="false"' : '';
							inner += '\n[accordion-item title="' + titles[i] + '"' + collapsedAttr + ']\nContenido ' + (i + 1) + '\n[/accordion-item]';
						}
						return '[accordion' + opt('xclass', v.xclass) + ']' + inner + '\n[/accordion]';
					}
				}
			]
		},
		{
			category: 'Tabs',
			items: [
				{
					id: 'tabs',
					name: 'Tabs',
					icon: '<span class="dashicons dashicons-index-card"></span>',
					desc: 'Contenedor de pestañas',
					fields: [
						{
							id: 'pill', label: 'Estilo', type: 'select',
							options: [{ value: 'false', label: 'Tabs' }, { value: 'true', label: 'Pills' }],
							default: 'false'
						},
						{
							id: 'numtabs', label: 'Número de pestañas', type: 'select',
							options: [
								{ value: '2', label: '2 pestañas' },
								{ value: '3', label: '3 pestañas' }
							],
							default: '2'
						},
						{ id: 'tabtitle1', label: 'Título pestaña 1', type: 'text', placeholder: 'Pestaña 1', default: 'Pestaña 1' },
						{ id: 'tabtitle2', label: 'Título pestaña 2', type: 'text', placeholder: 'Pestaña 2', default: 'Pestaña 2' },
						{ id: 'tabtitle3', label: 'Título pestaña 3', type: 'text', placeholder: 'Pestaña 3', default: 'Pestaña 3', showWhen: { field: 'numtabs', min: 3 } },
						{ id: 'xclass', label: 'Clases adicionales', type: 'text', placeholder: '' }
					],
					wrap: true,
					build: function (v) {
						var num    = parseInt(v.numtabs) || 2;
						var titles = [ v.tabtitle1 || 'Pestaña 1', v.tabtitle2 || 'Pestaña 2', v.tabtitle3 || 'Pestaña 3' ];
						var inner  = '';
						for (var i = 0; i < num; i++) {
							var activeAttr = i === 0 ? ' active="true"' : '';
							inner += '\n[tab title="' + titles[i] + '"' + activeAttr + ']\nContenido ' + (i + 1) + '\n[/tab]';
						}
						return '[tabs' + opt('pill', v.pill) + opt('xclass', v.xclass) + ']' + inner + '\n[/tabs]';
					}
				}
			]
		},
		{
			category: 'Tabla',
			items: [
				{
					id: 'table',
					name: 'Tabla',
					icon: '<span class="dashicons dashicons-editor-table"></span>',
					desc: 'Tabla con estilos Bootstrap',
					fields: [
						{
							id: 'responsive', label: 'Responsiva', type: 'select',
							options: [{ value: 'false', label: 'No' }, { value: 'true', label: 'Sí' }],
							default: 'true'
						},
						{ id: 'striped',  label: 'Striped (filas alternas)', type: 'checkbox', default: false },
						{ id: 'bordered', label: 'Con borde',                type: 'checkbox', default: false },
						{ id: 'hover',    label: 'Hover en filas',           type: 'checkbox', default: false },
						{ id: 'small',    label: 'Tabla compacta',           type: 'checkbox', default: false },
						{ id: 'xclass',   label: 'Clases adicionales',       type: 'text', placeholder: '', default: 'mb-5' }
					],
					htmlContent: true,
					build: function (v) {
						return '[table' +
							boolOpt('responsive', v.responsive) +
							boolOpt('striped', v.striped) +
							boolOpt('bordered', v.bordered) +
							boolOpt('hover', v.hover) +
							boolOpt('small', v.small) +
							opt('xclass', v.xclass) +
							']\n<table>\n  <thead>\n    <tr><th>Columna 1</th><th>Columna 2</th></tr>\n  </thead>\n  <tbody>\n    <tr><td>Dato 1</td><td>Dato 2</td></tr>\n    <tr><td>Dato 3</td><td>Dato 4</td></tr>\n  </tbody>\n</table>\n[/table]';
					}
				}
			]
		}
	];

	// ── Utilidades para construir shortcodes ───────────────────────────────────
	function opt(name, value) {
		if (!value || value === '' || value === 'false' || value === '0') return '';
		return ' ' + name + '="' + value + '"';
	}
	// Los títulos de la REST API traen entidades (&#8211;); se convierten a texto sin interpretar HTML.
	function textoPlano(s) {
		var t = document.createElement('textarea');
		t.innerHTML = s || '';
		return t.value;
	}
	function boolOpt(name, value) {
		return (value === true || value === 'true' || value === '1') ? ' ' + name + '="true"' : '';
	}

	// ── TinyMCE Plugin ─────────────────────────────────────────────────────────
	tinymce.PluginManager.add('ft2_inserter', function (editor) {

		// Expone openModal globalmente para que el botón externo (media_buttons) pueda llamarlo
		window.ft2OpenModal = function () { openModal(); };

		// ── Variables de estado ────────────────────────────────────────────────
		var currentShortcode = null;

		// ── Construcción del DOM del modal ─────────────────────────────────────
		function buildModal() {
			if (document.getElementById('ft2-modal-overlay')) return;

			var overlay = document.createElement('div');
			overlay.id = 'ft2-modal-overlay';

			overlay.innerHTML = [
				'<div id="ft2-modal">',
				  '<div id="ft2-modal-header">',
				    '<h2>📦 Insertar Shortcode Bootstrap</h2>',
				    '<button id="ft2-modal-close" title="Cerrar">✕</button>',
				  '</div>',
				  '<div id="ft2-modal-body">',
				    '<div id="ft2-catalog">' + buildCatalog() + '</div>',
				    '<div id="ft2-form-panel">' + buildEmptyState() + '</div>',
				  '</div>',
				  '<div id="ft2-modal-footer">',
				    '<button class="ft2-btn-cancel" id="ft2-btn-cancel">Cancelar</button>',
				    '<button class="ft2-btn-insert" id="ft2-btn-insert" disabled>Insertar</button>',
				  '</div>',
				'</div>'
			].join('');

			document.body.appendChild(overlay);

			// Eventos
			document.getElementById('ft2-modal-close').addEventListener('click', closeModal);
			document.getElementById('ft2-btn-cancel').addEventListener('click', closeModal);
			document.getElementById('ft2-btn-insert').addEventListener('click', insertShortcode);
			overlay.addEventListener('click', function (e) {
				if (e.target === overlay) closeModal();
			});
		}

		function buildCatalog() {
			var html = '';
			SHORTCODES.forEach(function (cat) {
				html += '<p class="ft2-category-title">' + cat.category + '</p>';
				cat.items.forEach(function (sc) {
					html += '<div class="ft2-shortcode-card" data-sc="' + sc.id + '">' +
					        '  <span class="ft2-card-icon">' + sc.icon + '</span>' +
					        '  <div class="ft2-card-info">' +
					        '    <div class="ft2-card-name">' + sc.name + '</div>' +
					        '    <div class="ft2-card-desc">[' + sc.id + ']</div>' +
					        '  </div>' +
					        '</div>';
				});
			});
			return html;
		}

		function buildEmptyState() {
			return '<div class="ft2-empty-state"><span>⬅</span><p>Selecciona un shortcode del catálogo</p></div>';
		}

		// ── Apertura del modal ─────────────────────────────────────────────────
		function openModal() {
			buildModal();
			currentShortcode = null;
			document.getElementById('ft2-form-panel').innerHTML = buildEmptyState();
			document.getElementById('ft2-btn-insert').disabled = true;

			// Quitar activo de todas las tarjetas
			document.querySelectorAll('.ft2-shortcode-card').forEach(function (card) {
				card.classList.remove('ft2-active');
				card.addEventListener('click', onCardClick);
			});

			document.getElementById('ft2-modal-overlay').classList.add('ft2-open');
		}

		function closeModal() {
			var overlay = document.getElementById('ft2-modal-overlay');
			if (overlay) overlay.classList.remove('ft2-open');
		}

		// ── Selección de shortcode ─────────────────────────────────────────────
		function onCardClick(e) {
			var card = e.currentTarget;
			var scId = card.getAttribute('data-sc');

			document.querySelectorAll('.ft2-shortcode-card').forEach(function (c) {
				c.classList.remove('ft2-active');
			});
			card.classList.add('ft2-active');

			currentShortcode = findShortcode(scId);
			if (!currentShortcode) return;

			renderForm(currentShortcode);
			document.getElementById('ft2-btn-insert').disabled = false;
		}

		function findShortcode(id) {
			for (var i = 0; i < SHORTCODES.length; i++) {
				for (var j = 0; j < SHORTCODES[i].items.length; j++) {
					if (SHORTCODES[i].items[j].id === id) return SHORTCODES[i].items[j];
				}
			}
			return null;
		}

		// ── Renderizado del formulario ─────────────────────────────────────────
		function renderForm(sc) {
			var html = '<h3 id="ft2-form-title">' + sc.icon + ' ' + sc.name + '</h3>';
			html += '<p id="ft2-form-subtitle">[' + sc.id + ']</p>';

			var checkboxes = sc.fields.filter(function (f) { return f.type === 'checkbox'; });
			var otherFields = sc.fields.filter(function (f) { return f.type !== 'checkbox'; });

			otherFields.forEach(function (field) {
				var showWhenAttr = '';
				if (field.showWhen) {
					showWhenAttr = ' data-show-when-field="' + field.showWhen.field + '"';
					if (field.showWhen.min   !== undefined) showWhenAttr += ' data-show-when-min="'   + field.showWhen.min   + '"';
					if (field.showWhen.value !== undefined) showWhenAttr += ' data-show-when-value="' + field.showWhen.value + '"';
				}
				html += '<div class="ft2-field"' + showWhenAttr + '>';
				html += '<label for="ft2-field-' + field.id + '">' + field.label + (field.required ? ' <span style="color:#e00">*</span>' : '') + '</label>';

				if (field.type === 'select') {
					var controlsAttr = field.controls
						? ' data-controls="' + field.controls + '" data-controls-map=\'' + JSON.stringify(field.controlsMap) + '\''
						: '';
					html += '<select id="ft2-field-' + field.id + '" data-field="' + field.id + '"' + controlsAttr + '>';
					field.options.forEach(function (opt) {
						var val = typeof opt === 'object' ? opt.value : opt;
						var lbl = typeof opt === 'object' ? opt.label : opt;
						var sel = (field.default !== undefined && val === field.default) ? ' selected' : '';
						html += '<option value="' + val + '"' + sel + '>' + lbl + '</option>';
					});
					html += '</select>';
				} else if (field.type === 'textarea') {
					html += '<textarea id="ft2-field-' + field.id + '" data-field="' + field.id + '" placeholder="' + (field.placeholder || '') + '">' + (field.default || '') + '</textarea>';
				} else if (field.type === 'internal-search') {
					html += '<div class="ft2-internal-search-wrap">';
					html += '<input type="text" class="ft2-search-input" placeholder="Escribe para buscar páginas o entradas..." autocomplete="off">';
					html += '<div class="ft2-search-results"></div>';
					html += '<input type="hidden" id="ft2-field-' + field.id + '" data-field="' + field.id + '" value="">';
					html += '</div>';
				} else if (field.mediaButton) {
					html += '<div class="ft2-url-wrap">';
					html += '<input type="' + field.type + '" id="ft2-field-' + field.id + '" data-field="' + field.id + '" placeholder="' + (field.placeholder || '') + '" value="' + (field.default || '') + '">';
					html += '<button type="button" class="button ft2-media-btn"'
					     +  ' data-target="ft2-field-' + field.id + '"'
					     +  ' data-media-title="' + (field.mediaTitle !== undefined ? field.mediaTitle : 'Seleccionar archivo') + '"'
					     +  ' data-media-type="'  + (field.mediaType  !== undefined ? field.mediaType  : 'application/pdf')   + '"'
					     +  '>📁 Biblioteca</button>';
					html += '</div>';
				} else {
					html += '<input type="' + field.type + '" id="ft2-field-' + field.id + '" data-field="' + field.id + '" placeholder="' + (field.placeholder || '') + '" value="' + (field.default || '') + '">';
				}
				html += '</div>';
			});

			if (checkboxes.length) {
				html += '<div class="ft2-field"><label>Opciones adicionales</label><div class="ft2-toggle-group">';
				checkboxes.forEach(function (field) {
					html += '<label><input type="checkbox" data-field="' + field.id + '"' + (field.default ? ' checked' : '') + '> ' + field.label + '</label>';
				});
				html += '</div></div>';
			}

			html += '<div id="ft2-preview-wrap"><label>Vista previa del shortcode</label><div id="ft2-preview-code"></div></div>';

			document.getElementById('ft2-form-panel').innerHTML = html;

			// Escuchar cambios para actualizar preview, campos enlazados y visibilidad
			document.querySelectorAll('[data-field]').forEach(function (el) {
				el.addEventListener('input', function () {
					updateFieldVisibility();
					updatePreview();
				});
				el.addEventListener('change', function () {
					// Si este campo controla otro (controlsMap), actualizar su valor automáticamente
					var controlsId  = el.getAttribute('data-controls');
					var controlsRaw = el.getAttribute('data-controls-map');
					if (controlsId && controlsRaw) {
						try {
							var map    = JSON.parse(controlsRaw);
							var mapped = map[el.value];
							if (mapped) {
								var target = document.getElementById('ft2-field-' + controlsId);
								if (target) target.value = mapped;
							}
						} catch (e) {}
					}
					updateFieldVisibility();
					updatePreview();
				});
			});

			// Botones de biblioteca de medios
			document.querySelectorAll('.ft2-media-btn').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var targetId   = btn.getAttribute('data-target');
					var mediaTitle = btn.getAttribute('data-media-title') || 'Seleccionar archivo';
					var mediaType  = btn.getAttribute('data-media-type')  || '';
					var overlay    = document.getElementById('ft2-modal-overlay');

					var frameOpts = {
						title: mediaTitle,
						button: { text: 'Usar este archivo' },
						multiple: false
					};
					if (mediaType) frameOpts.library = { type: mediaType };

					var frame = wp.media(frameOpts);

					// Ocultar nuestro modal mientras la biblioteca esté abierta
					frame.on('open', function () {
						overlay.style.display = 'none';
					});

					// Restaurar el modal al cerrar sin seleccionar
					// Limpiamos el inline style para que la clase ft2-open vuelva a controlar
					frame.on('close', function () {
						overlay.style.display = '';
					});

					// Restaurar el modal y rellenar el campo al seleccionar
					frame.on('select', function () {
						var attachment = frame.state().get('selection').first().toJSON();

						// Validar extensión cuando no hay tipo MIME definido (campo CSV)
						if (!mediaType) {
							var fileUrl = attachment.url || '';
							var ext = fileUrl.split('?')[0].split('.').pop().toLowerCase();
							if (ext !== 'csv') {
								overlay.style.display = '';
								setTimeout(function () {
									alert('Solo se permiten archivos CSV (.csv).\nEl archivo seleccionado es: .' + ext);
								}, 100);
								return;
							}
						}

						var input = document.getElementById(targetId);
						if (input) {
							input.value = attachment.url;
							input.dispatchEvent(new Event('input'));
						}
						overlay.style.display = '';
					});

					frame.open();
				});
			});

			// Búsqueda interna de páginas y entradas (WordPress REST API)
			document.querySelectorAll('.ft2-search-input').forEach(function (searchInput) {
				var wrap        = searchInput.closest('.ft2-internal-search-wrap');
				var hiddenInput = wrap.querySelector('[data-field]');
				var results     = wrap.querySelector('.ft2-search-results');
				var debounce;

				searchInput.addEventListener('input', function () {
					var query = searchInput.value.trim();
					results.innerHTML = '';
					clearTimeout(debounce);
					if (query.length < 2) return;

					results.innerHTML = '<div class="ft2-searching">Buscando...</div>';
					debounce = setTimeout(function () {
						var restUrl   = window.ft2Data ? window.ft2Data.restUrl   : '';
						var restNonce = window.ft2Data ? window.ft2Data.restNonce : '';

						fetch(restUrl + '?search=' + encodeURIComponent(query) + '&type=post&subtype=any&per_page=10', {
							headers: { 'X-WP-Nonce': restNonce }
						})
						.then(function (r) { return r.json(); })
						.then(function (data) {
							results.innerHTML = '';
							if (!data || !data.length) {
								var vacio = document.createElement('div');
								vacio.className = 'ft2-no-results';
								vacio.textContent = 'Sin resultados para "' + query + '"';
								results.appendChild(vacio);
								return;
							}
							data.forEach(function (item) {
								var div = document.createElement('div');
								div.className = 'ft2-result-item';
								// Títulos como texto, nunca como HTML.
								var titulo = document.createElement('span');
								titulo.className = 'ft2-result-title';
								titulo.textContent = textoPlano(item.title);
								var tipo = document.createElement('span');
								tipo.className = 'ft2-result-info';
								tipo.textContent = item.subtype || '';
								div.appendChild(titulo);
								div.appendChild(tipo);
								div.addEventListener('click', function () {
									hiddenInput.value = item.url;
									searchInput.value = textoPlano(item.title);
									results.innerHTML = '';
									hiddenInput.dispatchEvent(new Event('input'));
								});
								results.appendChild(div);
							});
						})
						.catch(function () {
							results.innerHTML = '<div class="ft2-no-results">Error al buscar. Intenta de nuevo.</div>';
						});
					}, 300);
				});
			});

			updateFieldVisibility();
			updatePreview();
		}

		// ── Visibilidad dinámica de campos (showWhen) ──────────────────────────
		function updateFieldVisibility() {
			document.querySelectorAll('.ft2-field[data-show-when-field]').forEach(function (el) {
				var fieldId       = el.getAttribute('data-show-when-field');
				var showWhenMin   = el.getAttribute('data-show-when-min');
				var showWhenValue = el.getAttribute('data-show-when-value');
				var controller    = document.querySelector('[data-field="' + fieldId + '"]');
				if (!controller) return;

				var visible = false;
				if (showWhenMin !== null) {
					var numVal = parseInt(controller.value);
					visible = !isNaN(numVal) && numVal >= parseInt(showWhenMin);
				} else if (showWhenValue !== null) {
					visible = controller.value === showWhenValue;
				}
				el.style.display = visible ? '' : 'none';
			});
		}

		// ── Preview en tiempo real ─────────────────────────────────────────────
		function updatePreview() {
			if (!currentShortcode) return;
			var values = collectValues();
			var code = '';
			try { code = currentShortcode.build(values); } catch(e) {}
			var preview = document.getElementById('ft2-preview-code');
			if (preview) preview.textContent = code;
		}

		function collectValues() {
			var values = {};
			document.querySelectorAll('[data-field]').forEach(function (el) {
				if (el.type === 'checkbox') {
					values[el.getAttribute('data-field')] = el.checked;
				} else {
					values[el.getAttribute('data-field')] = el.value;
				}
			});
			return values;
		}

		// ── Inserción en el editor ─────────────────────────────────────────────
		function insertShortcode() {
			if (!currentShortcode) return;
			var values = collectValues();
			var code = '';
			try { code = currentShortcode.build(values); } catch(e) {}
			if (!code) return;

			var lines = code.split('\n');
			var html;

			if (currentShortcode.htmlContent) {
				// Shortcodes con HTML interno (table, datatable):
				// - Líneas que son tags HTML (<table>, <thead>, etc.) → sin <p>
				// - Líneas que son shortcode tags ([table], [/table]) → con <p>
				// Esto evita el HTML inválido de <p><table>…</p> que TinyMCE
				// corrige agregando espacio extra entre el shortcode y la tabla.
				html = lines.map(function (line) {
					var t = line.trim();
					if (!t) return '';
					return t.charAt(0) === '<' ? t : '<p>' + t + '</p>';
				}).filter(Boolean).join('');
			} else {
				// Shortcodes con contenido shortcode (row, accordion, tabs…):
				// cada línea en su propio <p> para que el editor las trate como
				// párrafos independientes y shortcode_unautop los limpie.
				html = lines
					.map(function (line) { return '<p>' + (line === '' ? '&nbsp;' : line) + '</p>'; })
					.join('');
			}

			// Cerrar el modal primero y luego insertar usando la función nativa de WordPress,
			// que maneja internamente el foco y la posición del cursor en TinyMCE o textarea.
			closeModal();
			window.send_to_editor(html);
		}
	});

})();
