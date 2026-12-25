<?php
/**
 * Threaded comments template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$fast_news_comment_count = get_comments_number();
?>
<section id="comments" class="fn-comments fn-surface" aria-labelledby="fn-comments-heading">
	<?php if ( have_comments() ) : ?>
		<h2 id="fn-comments-heading" class="fn-comments-title">
			<?php
			printf(
				/* translators: 1: comment count number, 2: post title */
				esc_html( _n( '%1$s Comment on “%2$s”', '%1$s Comments on “%2$s”', $fast_news_comment_count, 'fast-news' ) ),
				esc_html( number_format_i18n( $fast_news_comment_count ) ),
				esc_html( fast_news_get_plain_post_title() )
			);
			?>
		</h2>

		<ol class="fn-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Older comments', 'fast-news' ),
				'next_text' => esc_html__( 'Newer comments', 'fast-news' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="fn-no-comments"><?php esc_html_e( 'Comments are closed.', 'fast-news' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit'       => 'fn-btn fn-btn-primary',
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>
</section>
