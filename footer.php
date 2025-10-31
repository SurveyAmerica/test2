<?php
if ( ! wpd_get_key( 'mobile_page_tpl', 'wpd_mobile_info' ) ) {
	wpd_get_ad( 'footer' );
} else {
	wpd_get_ad( 'footer-mobile' );
}
?>

</div> <!-- end #main-content -->

<div id="footer" class="site-footer">
	<?php echo stripslashes( wpd_get_key( 'wpd_display_footext' ) ); ?>

	<?php
	wp_nav_menu( array(
		'theme_location' => 'footer',
		'menu_class'     => 'navigation footer-navigation',
		'container'      => FALSE,
		'fallback_cb'    => FALSE,
		'depth' => -1
	) );
	?>

	<?php if ( wpd_get_key( 'wpd_display_wpdlink' ) != 'yes' ) : ?>
		<p class="attribution">
			<a href="http://wpdrudge.com?page=user" target="_blank"><?php
				_e( 'Powered by the WP-Drudge WordPress theme', 'wpdrudge' ) ?></a></p>
	<?php endif; ?>

</div>

</div>

<?php wp_footer() ?>

</body>
</html>