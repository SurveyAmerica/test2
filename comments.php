<?php // Do not delete these lines
if ( ! empty( $_SERVER['SCRIPT_FILENAME'] ) && 'comments.php' == basename( $_SERVER['SCRIPT_FILENAME'] ) )
	die ( 'Please do not load this page directly. Thanks!' );

if ( ! empty( $post->post_password ) ) { // if there's a password
	if ( $_COOKIE['wp-postpass_' . COOKIEHASH] != $post->post_password ) { // and it doesn't match the cookie
		?>

		<p class="nocomments"><?php
			_e( 'This post is password protected. Enter the password to view comments.', 'wpdrudge' ) ?></p>

		<?php
		return;
	}
}

/* This variable is for alternating comment background */
$oddcomment = ' alt';
?>

<?php if ( $comments ) : ?>
	<div id="comments">
		<h3><?php comments_number( 'No responses', 'One response', '% responses' ); ?> to <em><?php the_title(); ?></em>
		</h3>

		<ol class="commentlist">
			<?php wp_list_comments( array( 'callback' => 'wpdrudge_comment' ) ) ?>
		</ol>

		<?php paginate_comments_links() ?>
	</div>
<?php endif; ?>

<?php if ( comments_open( get_the_ID() ) ) : ?>

	<?php comment_form(); ?>

<?php endif ?>
