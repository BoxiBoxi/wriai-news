<?php
/**
 * Wriai News – functions.
 *
 * Khối động dùng "slot": một khối Nhóm có class wns-slot--<tên> được thay bằng HTML lúc hiển thị.
 * Tham số của slot đặt thêm vào class, ví dụ: wns-slot--cats wns-cats--thoi-su+kinh-doanh wns-more--2.
 *
 * @package wriai-news
 */

defined( 'ABSPATH' ) || exit;

define( 'WRIAI_NEWS_VERSION', '0.1.1' );

/**
 * Hỗ trợ theme.
 */
function wriai_news_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-formats', array( 'video' ) );
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'wriai-news', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'wriai_news_setup' );

/**
 * CSS + JS nhỏ. Font nằm trong theme, WordPress tự in @font-face.
 */
function wriai_news_enqueue() {
	wp_enqueue_style( 'wriai-news', get_theme_file_uri( 'assets/css/theme.css' ), array(), WRIAI_NEWS_VERSION . '.' . filemtime( get_theme_file_path( 'assets/css/theme.css' ) ) ); // Đổi URL mỗi lần sửa CSS để CDN không giữ bản cũ.
	if ( is_singular( 'post' ) ) {
		wp_enqueue_script( 'wriai-news', get_theme_file_uri( 'assets/js/theme.js' ), array(), WRIAI_NEWS_VERSION . '.' . filemtime( get_theme_file_path( 'assets/js/theme.js' ) ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'wriai_news_enqueue' );

/**
 * Nhóm pattern.
 */
function wriai_news_pattern_categories() {
	register_block_pattern_category( 'wriai-news', array( 'label' => __( 'Wriai News: trang', 'wriai-news' ) ) );
	register_block_pattern_category( 'wriai-news-content', array( 'label' => __( 'Wriai News: trong bài viết', 'wriai-news' ) ) );
}
add_action( 'init', 'wriai_news_pattern_categories' );

require_once get_theme_file_path( 'inc/helpers.php' );
require_once get_theme_file_path( 'inc/slots.php' );
require_once get_theme_file_path( 'inc/block.php' );
require_once get_theme_file_path( 'inc/menu.php' );
require_once get_theme_file_path( 'inc/comments.php' );

/**
 * Trang chủ tĩnh có chọn template riêng thì dùng template đó thay cho front-page.html.
 *
 * @param string[] $templates Danh sách template.
 */
function wriai_news_front_page_hierarchy( $templates ) {
	if ( 'page' === get_option( 'show_on_front' ) && get_page_template_slug( (int) get_option( 'page_on_front' ) ) ) {
		return array();
	}
	return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'wriai_news_front_page_hierarchy' );

/**
 * Dòng ghi công ở chân trang. Bỏ bằng: add_filter( 'wriai_news_credit', '__return_empty_string' ).
 */
function wriai_news_credit() {
	$html = sprintf(
		/* translators: 1: theme link, 2: Wriai link. */
		__( 'Giao diện %1$s · bởi %2$s', 'wriai-news' ),
		'<a href="https://wriai.com/vi/wordpress-themes/wriai-news">Wriai News</a>',
		'<a href="https://wriai.com/vi">Wriai</a>'
	);
	return (string) apply_filters( 'wriai_news_credit', $html );
}

/**
 * Tiêu đề trang tìm kiếm bằng tiếng Việt kể cả khi site để ngôn ngữ tiếng Anh.
 *
 * @param string $content HTML khối.
 */
function wriai_news_search_title( $content ) {
	if ( is_search() ) {
		/* translators: %s: từ khoá. */
		$text = sprintf( __( 'Kết quả tìm kiếm: “%s”', 'wriai-news' ), get_search_query() );
	} elseif ( is_tax( 'post_format', 'post-format-video' ) ) {
		$text = __( 'Video', 'wriai-news' );
	} else {
		return $content;
	}
	return (string) preg_replace( '#(<h[1-6][^>]*>).*?(</h[1-6]>)#s', '${1}' . esc_html( $text ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/query-title', 'wriai_news_search_title' );
