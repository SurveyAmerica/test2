<?php get_header(); ?>
<?php
/*
Template Name: Blog listing
*/
?>
<div id="content-wrap" class="cf">

	<?php $sidebar_id = get_post_meta( get_the_ID(), 'wpd_blog_sidebar', true ); ?>

	<?php if (is_active_sidebar( $sidebar_id )) : ?>
	<div id="single-col">
		<?php else: ?>
		<div id="single-wide">
			<?php endif; ?>

			<h1 class="the-title"><?php the_title() ?></h1>

			<?php if ( get_the_content() ) : ?>
				<div class="the-content cf">
					<?php the_content() ?>
				</div>
			<?php endif ?>

			<?php
			$blog_posts_per_page = intval( get_post_meta( get_the_ID(), 'wpd_blog_posts_per_page', true ) );
			$blog_post_args      = array(
				'posts_per_page' => $blog_posts_per_page ? $blog_posts_per_page : get_option( 'posts_per_page' ),
				'paged'          => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1,
			);

			if ( $blog_cat = get_post_meta( get_the_ID(), 'wpd_blog_display_category', true ) ) {
				$blog_post_args['cat'] = intval( $blog_cat );
			}

			$blog_posts = new WP_Query( $blog_post_args );

			if ( $blog_posts->have_posts() ) :
				while ( $blog_posts->have_posts() ) :
					$blog_posts->the_post();

					$curr_link = get_drudge_metas( false, true );
					?>

					<div class="the-content post-wrap">

						<h2 class="the-title"><a href="<?php echo $curr_link['link'] ?>"><?php the_title() ?></a></h2>

						<div class="the-content cf">

							<?php
							the_post_thumbnail( 'thumbnail', array(
								'class' => 'alignleft'
							) );
							?>

							<?php
							if ( strpos( $post->post_content, '<!--more-->' ) !== false ) {
								the_content( wpd_get_key( 'wpd_link_text_more' ) );
							} else {
								echo $curr_link['blurb_text'];
								echo sprintf(
									'<p><a href="%s#more-%d" class="more-link">%s</a></p>',
									esc_url( $curr_link['link'] ),
									get_the_ID(),
									wpd_get_key( 'wpd_link_text_more' )
								);
							}
							?>

						</div>

					</div>

				<?php endwhile ?>

				<?php wpdrudge_display_post_navigation( $blog_posts ); ?>

			<?php
			endif;
			wp_reset_query();
			?>

		</div>

		<?php if ( is_active_sidebar( $sidebar_id ) ) : ?>
			<div id="sidebar-col" class="link-col">
				<?php dynamic_sidebar( $sidebar_id ) ?>
			</div>
		<?php endif; ?>

	</div>

	<?php get_footer(); ?>

