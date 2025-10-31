<?php get_header(); ?>

<div id="content-wrap" class="cf">

	<?php
	$sidebar_id = wpd_get_key( 'wpd_display_rightcol' ) === 'yes' ?
		'sidebar-' . wpd_get_key( 'wpd_display_columns' ) :
		'sidebar-post';
	?>

	<?php if (is_active_sidebar( $sidebar_id )) : ?>
	<div id="single-col">
		<?php else: ?>
		<div id="single-wide">
			<?php endif; ?>

			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					?>

					<h1 class="the-title"><?php the_title(); ?></h1>

					<div class="the-content cf">
						<?php the_content(); ?>
						<?php wp_link_pages() ?>
					</div>

					<div id="the-comments">
						<?php comments_template(); ?>
					</div>

				<?php endwhile; endif; ?>

			<p class="home-link"><?php echo wpdrudge_home_link() ?></p>

		</div>

		<?php if ( is_active_sidebar( $sidebar_id ) ) : ?>
			<div id="sidebar-col" class="link-col<?php echo( $single ? ' single' : '' ); ?>">
				<?php dynamic_sidebar( $sidebar_id ) ?>
			</div>
		<?php endif; ?>

	</div>

	<?php get_footer(); ?>

