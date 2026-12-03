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
	[data-role="notes_display"]{
		display: flex;
		flex-direction: row;
		flex-wrap: wrap;
		gap: 16px;
	}

	/* note card styles */
		.social-card {
			background: var(--clr-panelbg);
			border: 1px solid transparent;
			border-radius: var(--roundness);
			padding: 16px;
			backdrop-filter: blur(10px);
			position: relative;
			z-index: 0;
			flex: 1 0 300px;
			/*max-width: 300px;*/
		}
		.social-card:hover {
			border: 1px solid var(--clr-border);
			background: var(--clr-panelbg2);
		}

		.social-card .card-actions {
			display: flex;
			gap: 0.5rem;
			padding: 8px;
		}

		.social-card .note-category {
			font-size: 0.75rem;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: var(--themecolor);
			font-weight: 600;
			margin-bottom: 0.5rem;
			display: inline-block;
		}

		.social-card .note-heading {
			font-size: 1.25rem;
			font-weight: 600;
			margin-bottom: 0.75rem;
			line-height: 1.4;
		}

		.social-card .note-body {
			/*color: var(--text-secondary);*/
			font-size: 0.9375rem;
			line-height: 1.6;
			margin-bottom: 1.25rem;
		}

		@media(min-width: 600px){
			/* for tabs and PCs */
			.social-card{
				max-width: 400px;
			}
		}

		.social-card .my-card-header{
			border-color: var(--clr-modeglass);
		}

		.social-card .privacy_state_btn{
			padding: 4px 8px;
			border-radius: var(--roundness-sm);
			background: var(--bg,var(--theme-glass));
			color: var(--fg, var(--themecolor));
			font-size: 0.7rem;
		}
		.privacy_state_btn.t_1 {
			/* public notes tag */
		    --bg: #7a00ff;
		    --fg: #fff;
		}
		.privacy_state_btn.t_2 {
			/* unlisted notes tag */
		    --bg: #ff009354;
		    --fg: #fff;
		}
		.privacy_state_btn.t_3 {
			/* unlisted notes tag */
		    --bg: slategrey;
		    --fg: #fff;
		}
		.privacy_state_btn.t_6 {
			/* unlisted notes tag */
		    --bg: slategrey;
		    --fg: #fff;
		}

		.social-card .my-card-footer {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding-top: 1rem;
			border-top: 1px solid var(--clr-border);
		}
		.social-card .timestamp {
			font-size: 0.75rem;
			color: var(--clr-text-muted);
			display: flex;
			align-items: center;
			gap: 0.5rem;
		}
		.social-card .interaction-stats {
			display: flex;
			gap: 1rem;
			font-size: 0.875rem;
			color: var(--clr-text-muted);
		}

		.social-card .stat-item {
			display: flex;
			align-items: center;
			gap: 0.375rem;
			cursor: pointer;
			transition: var(--transition);
		}
		.stat-item:hover { color: var(--themecolor); }
		.stat-item.liked { color: var(--seccolor); }

	/* reusables */
		.custom_drop.sm {
		    width: auto !important;
		    font-size: 0.8rem;
		    min-width: 100px !important;
		    overflow: hidden;
		    background: var(--clr-panelbg2);
		}
		.custom_drop.sm .dropdown-item{
			padding: 8px 16px;
		    font-weight: 700 !important;
		    color: var(--clr-text);
		    cursor: pointer;
		}
		.custom_drop.sm .dropdown-item:hover{
			background: var(--clr-text);
			color: var(--clr-alttext);
		}

	/* search box */
		.search-box {
			position: relative;
			width: 300px;
		}
		.search-box input {
			width: 100%;
			padding: 8px 36px 8px 20px;
			border: 2px solid var(--clr-border);
			border-radius: 25px;
			transition: all 0.3s;
			font-size: 14px;
			background: var(--clr-panelbg);
			color: var(--clr-text);
		}
		.search-box input:focus {
			outline: none;
			border-color: var(--primary);
			box-shadow: 0 0 0 3px rgba(107, 91, 149, 0.1);
		}
		.search-box input:focus + button{
			opacity: 1;
			translate: 0 -50%;
			color: var(--themecolor) !important;
		}
		.search-box button {
			position: absolute;
			right: 7px;
			top: 50%;
			translate: -70% -50%;
			/*background: var(--themecolor);*/
			background: transparent;
			border: none;
			/*color: white;*/
			width: calc(var(--syz) - 7px);
			height: calc(var(--syz) - 7px);
			border-radius: 50%;
			cursor: pointer;
			opacity: 0;
			font-size: 0.7rem;
			color: var(--clr-text) !important;
		}
</style>

<style>
	.feed-stream {
		display: flex;
		flex-direction: column;
		gap: 1.5rem;
	}

	/* User Header Section */
		.card-user-header {
			display: flex;
			justify-content: space-between;
			align-items: flex-start;
			margin-bottom: 1.25rem;
		}

		.user-info-group {
			display: flex;
			align-items: center;
			gap: 0.75rem;
		}

		.user-avatar {
			width: 48px;
			height: 48px;
			border-radius: 50%;
			object-fit: cover;
			border: 2px solid rgba(255,255,255,0.1);
		}

		.user-details h4 {
			font-size: 0.9375rem;
			font-weight: 600;
			color: var(--text-primary);
			margin-bottom: 0.125rem;
			display: flex;
			align-items: center;
			gap: 0.25rem;
		}

		.verified-badge {
			color: var(--accent-cyan);
			font-size: 0.75rem;
		}

		.user-stats {
			font-size: 0.75rem;
			color: var(--text-muted);
		}

		.user-stats span {
			color: var(--text-secondary);
			font-weight: 500;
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

	/* Note Content */

	/* Card Footer */
</style>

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

			itemRenderer: (data) => {render_note(data)},
		};

		let t = classes.get('DataDis');
		ui_load_instance = new t(d_config);
	}
</script>
