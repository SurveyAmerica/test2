<?php get_header(); ?>

<div id="content-wrap" class="cf">

	<?php do_action( 'wpd_hook_before_content' ); ?>

	<div id="column-1" class="link-col">
		<?php dynamic_sidebar( 'sidebar-1' ) ?>
	</div>

	<?php if ( intval( wpd_get_key( 'wpd_display_columns' ) ) > 1 ) : ?>
	<div id="column-2" class="link-col">
		<?php dynamic_sidebar( 'sidebar-2' ) ?>
	</div>
	<?php endif ?>

	<?php if ( intval( wpd_get_key( 'wpd_display_columns' ) ) > 2 ) : ?>
	<div id="column-3" class="link-col">
		<?php dynamic_sidebar( 'sidebar-3' ) ?>
	</div>
	<?php endif ?>

	<?php if ( intval( wpd_get_key( 'wpd_display_columns' ) ) > 3 ) : ?>
	<div id="column-4" class="link-col">
		<?php dynamic_sidebar( 'sidebar-4' ) ?>
	</div>
	<?php endif ?>

	<?php do_action( 'wpd_hook_after_content' ); ?>

</div>

<?php get_footer(); ?>
