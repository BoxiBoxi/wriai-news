<?php
/**
 * Block động "Khối dữ liệu theme" (wriai-news/slot): thay cho group slot cũ, có xem trước thật trong Site Editor.
 *
 * @package wriai-news
 */

defined( 'ABSPATH' ) || exit;

/**
 * Danh sách slot: tên => [nhãn, mô tả].
 */
function wriai_news_slots() {
	return array(
		'date'      => array( 'Ngày tháng', 'Ngày tháng tiếng Việt, tự cập nhật hằng ngày.' ),
		'lead'      => array( 'Tin chính', 'Cụm tin chính: 1 tin lớn kèm tin phụ (bài ghim hoặc bài mới nhất).' ),
		'opinion'   => array( 'Góc nhìn', 'Ô ý kiến: bài mới nhất của chuyên mục Góc nhìn.' ),
		'ad'        => array( 'Quảng cáo 300x250', 'Ô quảng cáo, thay bằng pattern đồng bộ quang-cao-300x250.' ),
		'latest'    => array( 'Tin mới (ngang)', 'Danh sách tin mới, ảnh bên trái.' ),
		'mostread'  => array( 'Xem nhiều', 'Danh sách đánh số các bài được xem nhiều.' ),
		'cats'      => array( 'Khối chuyên mục', 'Các khối chuyên mục có tiêu đề và tin con (tham số wns-cats--a+b+c).' ),
		'photogrid' => array( 'Lưới ảnh chuyên mục', 'Lưới 4 ảnh của một chuyên mục (wns-cat--du-lich).' ),
		'video'     => array( 'Video', 'Khối nền tối lấy các bài có định dạng Video.' ),
		'cards'     => array( 'Lưới thẻ tin', 'Lưới thẻ ảnh (wns-cat--slug, wns-n--4, wns-cols--4).' ),
		'maghero'   => array( 'Tiêu điểm tạp chí', 'Ảnh tiêu điểm lớn phủ chữ cùng 2 ảnh phụ.' ),
		'timeline'  => array( 'Mới cập nhật', 'Dòng thời gian tin mới.' ),
		'crumbs'    => array( 'Đường dẫn (bài viết)', 'Trang chủ › Chuyên mục của bài đang xem.' ),
		'dateline'  => array( 'Ngày giờ bài viết', 'Ngày giờ đăng và thời gian đọc của bài đang xem.' ),
		'figcap'    => array( 'Chú thích ảnh (bài viết)', 'Chú thích ảnh đại diện lấy từ thư viện media.' ),
		'share'     => array( 'Chia sẻ (bài viết)', 'Nút chia sẻ Zalo, Facebook, X, chép link.' ),
		'author'    => array( 'Hộp tác giả (bài viết)', 'Ảnh, tên và giới thiệu tác giả.' ),
		'related'   => array( 'Tin liên quan (bài viết)', 'Lưới 4 bài cùng chuyên mục ở cuối bài.' ),
		'side-cat'  => array( 'Cùng chuyên mục (bài viết)', 'Danh sách ảnh nhỏ các bài cùng chuyên mục.' ),
	);
}

/**
 * Đăng ký block và đẩy danh sách slot cho editor.js.
 */
function wriai_news_register_slot_block() {
	register_block_type( get_theme_file_path( 'blocks/slot' ), array( 'render_callback' => 'wriai_news_render_slot_block' ) );
	$list = array();
	foreach ( wriai_news_slots() as $name => $info ) {
		$list[] = array( 'name' => $name, 'label' => $info[0], 'desc' => $info[1] );
	}
	wp_add_inline_script( 'wriai-news-slot-editor-script', 'window.wnsSlots = ' . wp_json_encode( $list, JSON_UNESCAPED_UNICODE ) . ';', 'before' );
}
add_action( 'init', 'wriai_news_register_slot_block' );

/**
 * Trong editor (REST) mà đang sửa template: dựng ngữ cảnh một bài làm mẫu để slot của bài viết có dữ liệu xem trước.
 *
 * @return callable|null Hàm khôi phục.
 */
function wriai_news_preview_context() {
	if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_singular() ) {
		return null;
	}
	$id   = isset( $_GET['wns_post'] ) ? absint( $_GET['wns_post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$p    = $id ? get_post( $id ) : null;
	$p    = $p && 'post' === $p->post_type ? $p : null;
	if ( ! $p ) {
		$latest = get_posts( array( 'numberposts' => 1, 'ignore_sticky_posts' => true ) );
		$p      = $latest ? $latest[0] : null;
	}
	if ( ! $p ) {
		return null;
	}
	global $wp_query, $post;
	$old_query = $wp_query;
	$old_post  = $post;
	$wp_query  = new WP_Query( array( 'p' => $p->ID, 'post_type' => 'post', 'ignore_sticky_posts' => true ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	$wp_query->the_post();
	return static function () use ( $old_query, $old_post ) {
		global $wp_query, $post;
		$wp_query = $old_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$post     = $old_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( $old_post ) {
			setup_postdata( $old_post );
		}
	};
}

/**
 * Hiển thị block slot.
 *
 * @param array $attrs Thuộc tính.
 */
function wriai_news_render_slot_block( $attrs ) {
	$name = isset( $attrs['name'] ) ? preg_replace( '/[^a-z_-]/', '', (string) $attrs['name'] ) : 'lead';
	$fn   = 'wriai_news_slot_' . str_replace( '-', '_', $name );
	if ( ! function_exists( $fn ) ) {
		return '';
	}
	$cls     = 'wns-slot--' . $name . ' ' . ( isset( $attrs['className'] ) ? $attrs['className'] : '' );
	$restore = wriai_news_preview_context();
	$html    = (string) call_user_func( $fn, $cls );
	if ( $restore ) {
		$restore();
	}
	if ( '' === trim( $html ) && defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		$slots = wriai_news_slots();
		$info  = isset( $slots[ $name ] ) ? $slots[ $name ] : array( $name, '' );
		return '<div class="wns-slot-empty"><strong>' . esc_html( $info[0] ) . '</strong><span>' . esc_html( $info[1] ) . ' ' . esc_html__( 'Chưa có dữ liệu để xem trước, ngoài trang khối sẽ tự hiện khi có bài.', 'wriai-news' ) . '</span></div>';
	}
	return $html;
}
