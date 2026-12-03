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

<style></style>

<div>
	<div class="page-header">
		<span class="h4">Your feed</span>
		<p>all public notes</p>
	</div>

	<div class="page-part" id="thanotes">
		<!-- <div data-role=""></div> -->
		<div data-role="notes-holder"></div>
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
		let notesguy = document.querySelector('#thanotes');

		notesguy.querySelector('[data-role="notes-holder"]').innerHTML = mekStandin(mekDiv(`loading your notes<div class="loader_2"></div>`,'flow center overflow gap-md'));

		d_config = {
			name: 'user notes',
			entity_name: "public notes",
			apiEndpoint: "./data/public_notes",
			// apiEndpoint: "./data/my_notes",
			// statsEndpoint: "./data/stats/public_notes",

			// switches
			enableSort: false,
			enableFilters: false,
			enableStats: false,
			enableSearch: false,
			enableOverview: false,

			// uis
			ui_display: '#thanotes [data-role="notes-holder"]',

			columns: [
				{
					title: 'title',
					data: 'title',
					sortable: true,
				}
			],

			// functions
			itemRenderer: (data) => {
				render_note(data);
			}
		}

		let t = classes.get('DataDis');
		ui_load_instance = new t(d_config);
	}
</script>
