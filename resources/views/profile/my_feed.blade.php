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

<style>
</style>


<style>
	.feed-stream {
		display: flex;
		flex-direction: column;
		gap: 1.5rem;
	}

	/* Action Buttons in Card */
		.btn-follow {
			background: rgba(180, 77, 255, 0.1);
			color: var(--accent-purple);
			border: 1px solid rgba(180, 77, 255, 0.2);
		}
		.btn-follow:hover { background: var(--accent-purple); color: white; }
		.btn-follow.following { background: transparent; color: var(--text-muted); border-color: var(--border); }

		.btn-view-profile {
			background: transparent;
			color: var(--text-muted);
			border: 1px solid var(--border);
		}
		.btn-view-profile:hover { border-color: var(--text-secondary); color: var(--text-primary); }
</style>

<div>
	<div class="page-header w3-hide">
		<span class="h4">Public Notes</span>
		<p>all public notes</p>
	</div>

	<div class="page-part" id="thanotes">
		<!-- <div data-role=""></div> -->
		<div data-role="notes_overview"></div>
		<div class="collapse border-bottom themeround" data-role="filters_collapse">
			<div data-role="filters_container" class="w3-center spacy-sm"></div
			>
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
			name: 'user notes',
			entity_name: "public notes",
			apiEndpoint: "./data/public_notes",
			// apiEndpoint: "./data/my_notes",
			// statsEndpoint: "./data/stats/public_notes",

			// switches
			enableSort: false,
			enableFilters: true,
			enableStats: false,
			enableSearch: true,
			enableOverview: true,

			// uis
			ui_display: '#thanotes [data-role="notes_display"]',
			ui_overview: '#thanotes [data-role="notes_overview"]',
			ui_filterContainer: '#thanotes [data-role="filters_container"]',
			ui_sortContainer: `#thanotes [data-role="filters_collapse"]`,

			columns: [
				{
					title: 'title',
					data: 'title',
					sortable: true,
				}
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
