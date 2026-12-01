/* FT2 — DataTable: tablas con buscador y paginación ([datatable]) */
jQuery(function ($) {
	'use strict';

	if (typeof $.fn.DataTable === 'undefined') {
		console.error('FT2: DataTables no cargo. Verifica la conexion a internet o el CDN.');
		return;
	}

	// Textos en español (antes se descargaban de otro servidor en cada visita).
	var config = {
		pageLength: 10,
		pagingType: 'simple_numbers',
		language: {
			emptyTable: 'No hay datos en la tabla',
			info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
			infoEmpty: 'Mostrando 0 a 0 de 0 registros',
			infoFiltered: '(filtrado de _MAX_ registros)',
			lengthMenu: 'Mostrar _MENU_ registros',
			loadingRecords: 'Cargando...',
			search: 'Buscar:',
			zeroRecords: 'No se encontraron resultados',
			paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
			aria: { orderable: 'Ordenar por esta columna', orderableReverse: 'Invertir el orden de esta columna' }
		}
	};

	function activar(tabla) {
		try {
			$($(tabla).DataTable(config).table().container()).addClass('mb-5');
		} catch (e) { console.error('FT2 DataTable error:', e); }
	}

	// CSV con comillas, comas y saltos de línea dentro de las celdas.
	function parseCSV(text) {
		var rows = [], row = [], cell = '', inQuotes = false;
		for (var i = 0; i < text.length; i++) {
			var ch = text[i], next = text[i + 1];
			if (ch === '"' && inQuotes && next === '"') {
				cell += '"'; i++;
			} else if (ch === '"') {
				inQuotes = !inQuotes;
			} else if (ch === ',' && !inQuotes) {
				row.push(cell); cell = '';
			} else if ((ch === '\n' || ch === '\r') && !inQuotes) {
				if (ch === '\r' && next === '\n') i++;
				if (cell !== '' || row.length > 0) { row.push(cell); rows.push(row); }
				row = []; cell = '';
			} else {
				cell += ch;
			}
		}
		if (cell !== '' || row.length > 0) { row.push(cell); rows.push(row); }
		return rows;
	}

	// Una fila de celdas; el contenido del CSV se pone como texto, nunca como HTML.
	function fila(celdas, etiqueta) {
		var tr = document.createElement('tr');
		celdas.forEach(function (texto) {
			var td = document.createElement(etiqueta);
			td.textContent = texto;
			tr.appendChild(td);
		});
		return tr;
	}

	$('table[data-csv]').each(function () {
		var tabla = this;
		fetch($(tabla).data('csv'))
			.then(function (r) { return r.text(); })
			.then(function (csv) {
				var rows = parseCSV(csv.replace(/^﻿/, ''));
				if (!rows.length) return;
				var thead = document.createElement('thead'), tbody = document.createElement('tbody');
				thead.appendChild(fila(rows[0], 'th'));
				rows.slice(1).forEach(function (r) { tbody.appendChild(fila(r, 'td')); });
				$(tabla).empty().append(thead, tbody);
				activar(tabla);
			})
			.catch(function (e) { console.error('FT2 DataTable fetch error:', e); });
	});

	$('table[id^="datatable-"]').not('[data-csv]').each(function () { activar(this); });
});
