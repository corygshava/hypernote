<?php
    /*
	require_once __DIR__.'/codes_datadisplay.php';
	require_once __DIR__.'/piece_shownote.php';
    // */
?>

{{-- <!-- --}}
@include('pieces.codes_datadisplay')
@include('pieces.piece_shownote')
{{-- --> --}}

<div>
	<div class="page-header w3-hide">
		<span class="h4">Anonymous Notes</span>
		<p>these are notes posted anonymously</p>
	</div>

	<div class="page-part" id="thanotes">
		<!-- <div data-role=""></div> -->
		<div data-role="notes_overview"></div>
		<div class="collapse border-bottom themeround" data-role="filters_collapse">
			<div data-role="filters_container" class="w3-center spacy-sm"></div>
			<div data-role="sorters_container" class="w3-center spacy-sm"></div>
		</div>
		<div data-role="notes_display" class="mt-3"></div>
	</div>
</div>

<script>
	window['d_config'] = {};
	window['ui_load_instance'] = {};
	window['runOnAwake'] = () => {
		try{
			loadMyNotes();
		} catch(err){
			console.log(err);
		}
	}

	window['loadMyNotes'] = () => {
		let notesarea = document.querySelector('#thanotes [data-role="notes_display"]');

		notesarea.innerHTML = mekStandin(mekDiv(`loading your notes<div class="loader_2"></div>`,'flow center overflow gap-md'));
		window['is_local_feed'] = false;

		d_config = {
			name: 'anonymous notes',
			entity_name: "anonynotes",
			apiEndpoint: routeAtlas['get_anony_notes'],
			// apiEndpoint: "./data/my_notes",
			// statsEndpoint: "./data/stats/public_notes",

			// switches
			enableSort: true,
			enableFilters: true,
			enableStats: false,
			enableSearch: true,
			enableOverview: true,

			// uis
			ui_display: '#thanotes [data-role="notes_display"]',
			ui_overview: '#thanotes [data-role="notes_overview"]',
			ui_filterContainer: '#thanotes [data-role="filters_container"]',
			ui_sortHead: '#thanotes [data-role="sorters_container"]',
			ui_sortContainer: `#thanotes [data-role="filters_collapse"]`,

			columns: [
				{
					title: 'title',
					data: 'title',
					sortable: true,
				},
				{
					title: 'views',
					data: 'views_count',
					sortable: true,
				},
				{
					title: 'upload date',
					data: 'created_at',
					sortable: true,
				},
				{
					title: 'update',
					data: 'updated_at',
					sortable: true,
				},
			],

			// functions
			itemRenderer: (data) => {
				render_note(data,'public');
			}
		}

		let t = classes.get('DataDis');
		ui_load_instance = new t(d_config);
	}
</script>
