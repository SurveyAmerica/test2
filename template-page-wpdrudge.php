<?php
/*
Template Name: WP-Drudge page
*/

get_header(); ?>

	<div id="content-wrap">

		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<div class="page-header">

					<p class="home-link"><?php echo wpdrudge_home_link() ?></p>

					<?php if ( $title = get_the_title() ) : ?>
						<h1 class="the-title"><?php echo $title ?></h1>
					<?php endif; ?>

					<div class="the-content">
						<?php the_content(); ?>
					</div>
				</div>

			<?php endwhile; endif; ?>

		<?php do_action( 'wpd_hook_before_content' ); ?>

		<?php $col_number = get_post_meta( get_the_ID(), 'wpd_page_columns', TRUE ); ?>

		<div id="column-1" class="link-col">
			<?php dynamic_sidebar( 'sidebar-page-' . get_the_ID() . '-col1' ) ?>
		</div>

		<?php if ( $col_number > 1 ) : ?>
			<div id="column-2" class="link-col">
				<?php dynamic_sidebar( 'sidebar-page-' . get_the_ID() . '-col2' ) ?>
			</div>
		<?php endif ?>

		<?php if ( $col_number > 2 ) : ?>
			<div id="column-3" class="link-col">
				<?php dynamic_sidebar( 'sidebar-page-' . get_the_ID() . '-col3' ) ?>
			</div>
		<?php endif ?>

		<?php if ( $col_number > 3 ) : ?>
			<div id="column-4" class="link-col">
				<?php dynamic_sidebar( 'sidebar-page-' . get_the_ID() . '-col4' ) ?>
			</div>
		<?php endif ?>

		<div class="clear"></div>

		<?php do_action( 'wpd_hook_after_content' ); ?>

	</div>

<?php get_footer(); ?>


<?php get_footer(); ?>