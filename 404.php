<?php get_header(); ?>

<div id="content-wrap" class="cf">

	<div id="single-wide">

		<h1 class="the-title">
			<?php echo apply_filters( 'wpd_404_text', wpd_get_key( 'wpd_link_text_404_title' ) ); ?>
		</h1>

		<p class="home-link"><?php echo wpdrudge_home_link() ?></p>

	</div>

</div>

<?php get_footer(); ?>

