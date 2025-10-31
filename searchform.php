<form role="search" method="get" class="search-form" action="<?php echo home_url(); ?>">
	<label>
		<span class="screen-reader-text">Search for:</span>
		<input type="text" class="search-field" placeholder="Search..." value="<?php
			echo get_search_query(); ?>" name="s" title="Search for:">
	</label>
	<input type="submit" class="search-submit" value="<?php _e( 'Search', 'wpdrudge' ); ?>">
</form>