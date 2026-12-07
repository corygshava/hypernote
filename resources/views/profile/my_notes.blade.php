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
	<div class="page-header">
		<span class="h4">your notes</span>
		<p>here are your notes</p>
	</div>

	<div class="page-part" id="notes_container">
		<div data-role="notes_stats" class="w3-center stats-holder w3-display-container">
			<div class="stat-card-modern" style="opacity: 0;">
				<div class="stat-icon-modern primary">
					<i class="fas fa-chart-line"></i>
				</div>
				<div class="stat-info-modern">
					<h3>0</h3>
					<p>All Notes</p>
				</div>
			</div>

			<div class="w3-display-middle">
				<div>loading stats</div>
				<div class="loader_2"></div>
			</div>
		</div>

		<div class="collapser spacy-tn themeround border-bottom onshow_border">
			<div class="spacy-sm m_pointer topper">
				<span class="text-decoration-none flowline spread centerline" href="#sampleInfo" data-toggle="collapse" data-target='[data-role="sort_options"]'>
					<span class="text-uppercase font-weight-bold">Filter options</span>
					<div class="flowline gap-sm">
						<div class="flow centroid">
							<i class="fa fa-chevron-down myicon"></i>
						</div>
					</div>
				</span>
			</div>
			<div class="collapse" data-role="sort_options">
				<div data-role="filters_container" class="w3-center"></div>
				<div data-role="sorter_container" class="w3-center">
					<div class="loader_2"></div>
				</div>
				<!-- <div data-role="stats_ui"></div> -->
			</div>
		</div>

		<div class="w3-display-container py-2">
			<div data-role="notes_overview"></div>
			<div data-role="notes_display" style="margin-bottom: 64px;"></div>
			<div data-role="loader_ui"></div>
		</div>
	</div>
</div>

<script>
	window['killOnLeave'] = [
		'ui_load_instance',
		'loadMyNotes',
	];

	window['ui_load_instance'] = undefined;
	window['last_fetched_notes'] = [];
	window['runOnAwake'] = () => {
		loadMyNotes();
	}

	window['loadMyNotes'] = () => {
		// notes_container.querySelector('[data-role="notes_display"]').innerHTML = mekStandin(mekDiv(`loading your notes<div class="loader_2"></div>`,'flow center overflow gap-md'));

		window['is_local_feed'] = true;

		d_config = {
			name: 'user notes',
			entity_name: 'user notes',
			apiEndpoint: './data/my_notes',
			statsEndpoint: './data/stats/my_notes',

			// uis
			ui_display: '#notes_container [data-role="notes_display"]',
			ui_overview: '#notes_container [data-role="notes_overview"]',
			ui_sortHead: '#notes_container [data-role="sorter_container"]',
			ui_filterContainer: '#notes_container [data-role="filters_container"]',
			ui_stats: '#notes_container [data-role="notes_stats"]',
			ui_searchinput: 'input[data-role="searchinput"]',

			enableSort: true,
			enableFilters: true,
			enableStats: true,
			enableSearch: true,
			// enableOverview: true,

			columns: [
				{
					title: 'title',
					data: 'title',
					sortable: true,
				},
				{
					title: 'body',
					data: 'body',
				},
				{
					title: 'Created At',
					data: 'created_at',
					sortable: true,
				},
				{
					title: 'Updated At',
					data: 'updated_at',
					sortable: true,
				},
			],

			filters: [
				{
					name: 'privacy_state',
					label: 'privacy status',
					options: [...privacy_state_atlas].map((p,id) => {return {value: id,label: p};})
				}
			],

			itemRenderer: (data) => {render_note(data,'mine');},
		};

		let t = classes.get('DataDis');
		ui_load_instance = new t(d_config);
	}
</script>
