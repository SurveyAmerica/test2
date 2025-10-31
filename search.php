<?php
get_header();

$ul_class_insert = wpd_get_key( 'wpd_display_postedlink_border' ) == 'yes' ? ' border' : '';
?>

	<div id="content-wrap">

		<div id="single-wide">

			<p class="home-link"><?php echo wpdrudge_home_link() ?></p>
			<h1><?php echo wpdrudge_archive_page_title() ?></h1>

			<ul class="posts-list<?php echo $ul_class_insert ?>">

				<?php
				if ( have_posts() ) :
					while ( have_posts() ) :

						the_post();

						$curr_link = get_drudge_metas( FALSE, TRUE );

						// Now we output the individual link
						echo '<li class="the-content' . $curr_link['class_insert'] . ' cf">';

						echo $curr_link['link_html'];

						echo $curr_link['blurb'];

						echo '</li>';

					endwhile;
				else:
					echo '<h3>' . __( 'No results for that term', 'wpdrudge' ) . '</h3>';
				endif;
				?>
			</ul>

		</div>

		<?php wpdrudge_display_post_navigation(); ?>

	</div>

<?php get_footer(); ?>