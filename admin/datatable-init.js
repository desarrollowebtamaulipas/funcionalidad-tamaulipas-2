/* FT2 — DataTable initialization */
jQuery(function ($) {
	'use strict';

	if (typeof $.fn.DataTable === 'undefined') {
		console.error('FT2: DataTables no cargo. Verifica la conexion a internet o el CDN.');
		return;
	}

	function parseCSV(text) {
		var rows = [], row = [], cell = '', inQuotes = false;
		for (var i = 0; i < text.length; i++) {
			var ch   = text[i];
			var next = text[i + 1];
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

	var dtConfig = {
		pageLength: 10,
		pagingType: 'simple_numbers',
		language: { url: 'https://cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json' }
	};

	/* Tablas con CSV */
	$('table[data-csv]').each(function () {
		var el = this;
		fetch($(el).data('csv'))
			.then(function (r) { return r.text(); })
			.then(function (csv) {
				var rows = parseCSV(csv);
				if (!rows.length) return;
				var thead = '<thead><tr>' +
					rows[0].map(function (c) { return '<th>' + c + '</th>'; }).join('') +
					'</tr></thead>';
				var tbody = '<tbody>' +
					rows.slice(1).map(function (r) {
						return '<tr>' + r.map(function (c) { return '<td>' + c + '</td>'; }).join('') + '</tr>';
					}).join('') +
					'</tbody>';
				$(el).html(thead + tbody);
				try {
					var dt = $(el).DataTable(dtConfig);
					$(dt.table().container()).addClass('mb-5');
				} catch (e) { console.error('FT2 DataTable (csv) error:', e); }
			})
			.catch(function (e) { console.error('FT2 DataTable fetch error:', e); });
	});

	/* Tablas con HTML manual */
	$('table[id^="datatable-"]').not('[data-csv]').each(function () {
		try {
			var dt = $(this).DataTable(dtConfig);
			$(dt.table().container()).addClass('mb-5');
		} catch (e) { console.error('FT2 DataTable error:', e); }
	});
});
