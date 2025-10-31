<!DOCTYPE HTML>
<html <?php language_attributes() ?>>
<head>
	<?php wp_head() ?>
</head>

<body <?php body_class() ?>>

<?php echo wpd_display_mobile_prompt() ?>

<?php do_action( 'wpd_hook_site_top' ); ?>

<div id="wrapper">

	<?php
	wp_nav_menu( array(
		'theme_location' => 'site-top',
		'menu_class'     => 'header-nav site-top-nav',
		'container'      => 'none',
		'fallback_cb'    => false,
		'depth' => 2
	) );
	?>

	<?php wpd_get_ad( 'site-top' ) ?>

	<?php wpd_get_top_links() ?>

	<div id="header" class="cf">

		<?php do_action( 'wpd_hook_header_top' ); ?>

		<?php
		if ( wpd_get_key( 'wpd_display_featured' ) == 'above' ) {
			wpdrudge_echo_featured();
		}
		?>

		<div class="site-branding-wrap">
			<div class="logo-or-name-wrap">
				<a id="logo-or-name" href="<?php echo site_url() ?>"><?php
					// Check for logo image URL or uploaded through WP
					$logo = get_header_image();
					if ( ! empty( $logo ) ) :
						?><img src="<?php echo $logo ?>" alt="<?php bloginfo( 'name' ) ?>"><?php
					else :
						bloginfo( 'name' );
					endif;
					?></a>
			</div>

			<?php
			// Show the tagline using the correct HTML tag (SEO purposes)
			$tagline = get_bloginfo( 'description' );
			if ( wpd_get_key( 'wpd_display_tagline' ) === 'yes' && ! empty( $tagline ) ) :

				$tagline_tag = is_home() ? 'h1' : 'p';
				echo sprintf(
					'<%s id="tagline">%s</%s>',
					$tagline_tag,
					$tagline,
					$tagline_tag
				);

			endif;
			?>
		</div>

		<?php do_action( 'wpd_hook_header_middle' ); ?>

		<?php if ( wpd_get_key( 'wpd_display_featured' ) == 'middle' ) wpdrudge_echo_featured() ?>

		<?php
		wp_nav_menu( array(
				'theme_location' => 'header',
				'menu_class'     => 'header-nav main-header-nav',
				'container'      => 'none',
				'fallback_cb'    => false,
				'depth' => 2
			) );
		?>

		<?php wpdrudge_category_display(); ?>

		<?php do_action( 'wpd_hook_header_bottom' ); ?>

	</div>

	<?php if ( wpd_get_key( 'wpd_display_featured' ) == 'below' ) wpdrudge_echo_featured() ?>

	<?php wpd_get_ad( 'content-top' ) ?>

	<div id="main-content" class="cf main-content">