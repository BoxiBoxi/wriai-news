<?php
/**
 * Bình luận: chữ tiếng Việt kể cả khi site để ngôn ngữ tiếng Anh.
 *
 * @package wriai-news
 */

defined( 'ABSPATH' ) || exit;

function wriai_news_comments_title( $content ) {
	$n = (int) get_comments_number();
	if ( ! $n ) {
		return '';
	}
	/* translators: %s: số bình luận. */
	$text = sprintf( _n( '%s bình luận', '%s bình luận', $n, 'wriai-news' ), number_format_i18n( $n ) );
	return (string) preg_replace( '#(<h[1-6][^>]*>).*?(</h[1-6]>)#s', '${1}' . esc_html( $text ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/comments-title', 'wriai_news_comments_title' );

/**
 * Nút trả lời.
 *
 * @param array $args Tham số.
 */
function wriai_news_reply_args( $args ) {
	$args['reply_text'] = __( 'Trả lời', 'wriai-news' );
	return $args;
}
add_filter( 'comment_reply_link_args', 'wriai_news_reply_args' );

/**
 * Form bình luận.
 *
 * @param array $d Mặc định.
 */
function wriai_news_comment_form( $d ) {
	$req                     = ' <span class="required">*</span>';
	$d['title_reply']        = __( 'Để lại bình luận', 'wriai-news' );
	/* translators: %s: tên người được trả lời. */
	$d['title_reply_to']     = __( 'Trả lời %s', 'wriai-news' );
	$d['cancel_reply_link']  = __( 'Huỷ', 'wriai-news' );
	$d['label_submit']       = __( 'Gửi bình luận', 'wriai-news' );
	$d['comment_notes_before'] = '<p class="comment-notes">' . esc_html__( 'Email của bạn sẽ không hiển thị công khai.', 'wriai-news' ) . '</p>';
	$d['comment_field']      = '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Bình luận', 'wriai-news' ) . $req . '</label><textarea id="comment" name="comment" rows="6" maxlength="65525" required></textarea></p>';
	$d['fields']['author']   = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Tên', 'wriai-news' ) . $req . '</label><input id="author" name="author" type="text" maxlength="245" autocomplete="name" required></p>';
	$d['fields']['email']    = '<p class="comment-form-email"><label for="email">Email' . $req . '</label><input id="email" name="email" type="email" maxlength="100" autocomplete="email" required></p>';
	unset( $d['fields']['url'] );
	if ( isset( $d['fields']['cookies'] ) ) {
		$d['fields']['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"> <label for="wp-comment-cookies-consent">' . esc_html__( 'Lưu tên và email cho lần bình luận sau.', 'wriai-news' ) . '</label></p>';
	}
	return $d;
}
add_filter( 'comment_form_defaults', 'wriai_news_comment_form' );

/**
 * Form mặc định lấy trường từ comment_form_default_fields trước comment_form_defaults; giữ đồng bộ.
 *
 * @param array $fields Trường.
 */
function wriai_news_comment_fields( $fields ) {
	unset( $fields['url'] );
	return $fields;
}
add_filter( 'comment_form_default_fields', 'wriai_news_comment_fields' );
