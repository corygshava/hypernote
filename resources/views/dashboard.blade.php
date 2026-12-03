<x-layouts.mainlayout>
	<!-- helpers -->
	<div class="w3-bottom spacy-md flowline gap-sm left" style="z-index: 3;width: auto;">
		<button class="circle_btn" data-myclass="circle_btn" data-runme="toggle_ui_mode" id="mode_indicator"><i class="fa fa-magic"></i></button>
	</div>

	<!-- vetted elements -->
        <x-uikit.topnav_profile/>

		<?php
			// require_once __DIR__.'/pieces/piece_smallhero.php';
		?>

        <x-uikit.smallhero/>

		<div>
			<div class="ui_cage">
				<div id="dynamic_ui"></div>
			</div>
			<div id="dynamic_js"></div>
			<div id="loader_ui" class="flowline centroid pageloader_waiter">
				<div class="flowline centroid">
					loading, please wait
					<div class="loader_2"></div>
				</div>
			</div>
		</div>

	<?php
		// require_once __DIR__.'/pieces/_commons.php';
		// require_once __DIR__.'/pieces/_dashcodes.php';
	?>

	<script>
		callOnLoad.push({act: setup_uimode});
		callOnLoad.push({act: init_stuff});
	</script>
</x-layouts.mainlayout>
