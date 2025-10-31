<?php get_header(); ?>

<div id="content-wrap" class="cf">

	<?php
	// Sidebar to show based on settings
	$sidebar_id = wpd_get_key( 'wpd_display_rightcol' ) === 'yes' ?
		'sidebar-' . wpd_get_key( 'wpd_display_columns' ) :
		'sidebar-archive';

	$num_columns = $cols_with_posts = intval( wpd_get_key( 'wpd_display_catpage' ) );

	$has_sidebar = FALSE;
	if ( is_active_sidebar( $sidebar_id ) ) {
		$has_sidebar = TRUE;
		if ( $cols_with_posts > 1 ) {
			$cols_with_posts --;
		}
	}

	$display_cols = array();
	$post_count = 0;
	if ( have_posts() ) {
		while ( have_posts() ) {

			// Loop setup
			the_post();
			$post_count ++;

			// Don't show links that are currently shown as featured
			if (
				isset( $_SESSION['current_featured_posts'] ) &&
				in_array( get_the_ID(), $_SESSION['current_featured_posts'] )
			) {
				continue;
			}

			// Single column just needs a simple loop
			if ( $cols_with_posts === 1 ) {
				$display_cols[1][] = get_the_ID();
				continue;
			}

			if ( $post_count <= $cols_with_posts ) {
				$display_cols[ $post_count ][] = get_the_ID();
			} else {
				$modulus = $post_count % $cols_with_posts;
				$col_index = empty( $modulus ) ? $cols_with_posts : $modulus;
				$display_cols[ $col_index ][] = get_the_ID();
			}
		}
	}
	?>

	<div class="page-header">
		<p class="home-link"><?php echo wpdrudge_home_link() ?></p>
		<h1 class="the-title"><?php echo wpdrudge_archive_page_title() ?></h1>

		<div class="the-content">
			<?php
			if ( is_category() ) {
				echo category_description();
			} elseif ( is_tag() ) {
				echo tag_description();
			} elseif ( is_author() ) {
				$author = get_user_by( 'slug', get_query_var( 'author_name' ) );
				$author_bio = get_the_author_meta( 'description', $author->ID );

				if ( ! empty( $author_bio ) ) {
					echo wpautop( $author_bio );
				}
			}
			?>
		</div>
	</div>

	<?php if ( $num_columns === 1 && ! $has_sidebar ) : ?>
		<div class="single-wide" id="single-wide">
	<?php elseif ($num_columns === 1 && $has_sidebar ) : ?>
		<div class="single-col" id="single-col">
	<?php else : ?>
		<div class="single-full">
	<?php endif ?>

		<?php
		if ( empty( $display_cols ) ) :

			echo '<h3><em>' . wpd_get_key( 'wpd_link_text_no_posts' ) . '</em></h3>';

		else :

			foreach ( $display_cols as $col_number => $col ) :

				printf(
					'<div id="column-%s" class="link-col"><div class="widget-box"><ul class="posts-list%s">',
					$col_number,
					wpd_get_key( 'wpd_display_postedlink_border' ) == 'yes' ? ' border' : ''
				);

				foreach ( $col as $pid ) {
					wpdrudge_display_posted_link( $pid );
				}

				echo '</ul></div></div>';

			endforeach;

		endif;
		?>
	</div>

	<?php if ( $has_sidebar ) : ?>
	<div id="sidebar-col" class="<?php echo $num_columns === 1 ? 'single-sidebar' : 'link-col' ?>">
		<?php dynamic_sidebar( $sidebar_id ) ?>
	</div>
	<?php endif; ?>

	<?php wpdrudge_display_post_navigation(); ?>

</div>

<?php get_footer(); ?>
