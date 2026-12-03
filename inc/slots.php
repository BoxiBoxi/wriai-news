<?php
/**
 * Slot: khối Nhóm có class wns-slot--<tên> được thay bằng HTML lúc hiển thị.
 *
 * @package wriai-news
 */

defined( 'ABSPATH' ) || exit;

/**
 * Thay slot.
 *
 * @param string $content Nội dung khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_news_render_slot( $content, $block ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || ! preg_match( '/\bwns-slot--([a-z_-]+)/', $block['attrs']['className'], $m ) ) {
		return $content;
	}
	$fn = 'wriai_news_slot_' . str_replace( '-', '_', $m[1] );
	return function_exists( $fn ) ? (string) call_user_func( $fn, $block['attrs']['className'] ) : '';
}
add_filter( 'render_block', 'wriai_news_render_slot', 10, 2 );

/* ---------------------------------------------------------------------------
 * Trang chủ
 * ------------------------------------------------------------------------ */

/**
 * Slot: ngày tháng tiếng Việt ở đầu trang.
 */
function wriai_news_slot_date() {
	return '<span class="wns-date">' . esc_html( wriai_news_vn_date() ) . '</span>';
}

/**
 * Bài tiêu điểm: ưu tiên bài ghim (sticky), thiếu thì lấy bài mới nhất.
 *
 * @param int $n Số bài.
 */
function wriai_news_featured( $n ) {
	static $cache = null;
	if ( null === $cache ) {
		$sticky = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
		$cache  = $sticky ? get_posts( array( 'post__in' => $sticky, 'numberposts' => 12, 'ignore_sticky_posts' => true, 'orderby' => 'date', 'order' => 'DESC' ) ) : array();
	}
	$out = array_slice( $cache, 0, $n );
	if ( count( $out ) < $n ) {
		$out = array_merge( $out, wriai_news_posts( array( 'numberposts' => $n - count( $out ), 'post__not_in' => wp_list_pluck( $out, 'ID' ) ), false ) );
	}
	return $out;
}

/**
 * Slot: cụm tin chính. Mặc định: 1 tin lớn ngang + 3 tin phụ; wns-layout--stack: tin lớn dọc + tin phụ dạng danh sách.
 *
 * @param string $cls Class.
 */
function wriai_news_slot_lead( $cls = '' ) {
	$stack = 'stack' === wriai_news_arg( $cls, 'layout' );
	$all   = wriai_news_featured( $stack ? 5 : 4 );
	if ( ! $all ) {
		return '';
	}
	$lead = array_shift( $all );
	wriai_news_used( wp_list_pluck( array_merge( array( $lead ), $all ), 'ID' ) );
	$cat   = wriai_news_main_cat( $lead->ID );
	$rel   = $cat ? wriai_news_posts( array( 'numberposts' => 2, 'cat' => $cat->term_id ) ) : array();
	wriai_news_used( wp_list_pluck( $rel, 'ID' ) );
	$related = '';
	foreach ( $rel as $r ) {
		$related .= '<li><a href="' . esc_url( get_permalink( $r ) ) . '">' . esc_html( get_the_title( $r ) ) . '</a></li>';
	}
	$top = '<article class="wns-top">' . wriai_news_thumb( $lead, 'r16x10', 'large', 'eager' ) . '<div>'
		. wriai_news_title( $lead, 'h2', 't-top' ) . wriai_news_sapo( $lead, 36 ) . wriai_news_meta( $lead )
		. ( $related ? '<ul class="wns-related">' . $related . '</ul>' : '' ) . '</div></article>';
	$subs = '';
	foreach ( $all as $p ) {
		$subs .= $stack
			? '<article class="wns-sub">' . wriai_news_thumb( $p, 'r3x2', 'medium' ) . '<div>' . wriai_news_title( $p, 'h3', 't-md' ) . wriai_news_meta( $p ) . '</div></article>'
			: '<article class="wns-sub">' . wriai_news_title( $p, 'h3', 't-md' ) . wriai_news_thumb( $p, 'r3x2', 'medium' ) . '</article>';
	}
	return '<div class="wns-lead' . ( $stack ? ' is-stack' : '' ) . '">' . $top . '<div class="wns-subs-row">' . $subs . '</div></div>';
}

/**
 * Slot: ô "Góc nhìn" (bài mới nhất của chuyên mục goc-nhin).
 *
 * @param string $cls Class.
 */
function wriai_news_slot_opinion( $cls = '' ) {
	$slug = wriai_news_arg( $cls, 'cat', 'goc-nhin' );
	$p    = wriai_news_cat_posts( $slug, 1, false );
	$term = get_category_by_slug( $slug );
	if ( ! $p || ! $term ) {
		return '';
	}
	$p   = $p[0];
	$uid = (int) $p->post_author;
	return '<div class="wns-opinion"><a class="wns-opinion-label" href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>'
		. wriai_news_title( $p, 'h3', 't-md' ) . wriai_news_sapo( $p, 22 )
		. '<div class="wns-opinion-author"><span>' . esc_html( get_the_author_meta( 'display_name', $uid ) ) . '</span>' . get_avatar( $uid, 52, '', '' ) . '</div></div>';
}

/**
 * Slot: ô quảng cáo 300x250. Tạo pattern đồng bộ có slug "quang-cao-300x250" để thay ô giữ chỗ bằng banner thật.
 */
function wriai_news_slot_ad() {
	$block = get_posts( array( 'post_type' => 'wp_block', 'name' => (string) apply_filters( 'wriai_news_ad_slug', 'quang-cao-300x250' ), 'post_status' => 'publish', 'numberposts' => 1 ) );
	if ( $block ) {
		return '<div class="wns-ad is-filled">' . do_blocks( $block[0]->post_content ) . '</div>';
	}
	return '<div class="wns-ad"><span>' . esc_html__( 'QUẢNG CÁO 300×250', 'wriai-news' ) . '</span></div>';
}

/**
 * Slot: danh sách tin mới dạng ngang (ảnh trái, tiêu đề + sapo + thông tin phải).
 *
 * @param string $cls Class.
 */
function wriai_news_slot_latest( $cls = '' ) {
	$n     = (int) wriai_news_arg( $cls, 'n', 5 );
	$posts = wriai_news_posts( array( 'numberposts' => $n ) );
	if ( ! $posts ) {
		return '';
	}
	wriai_news_used( wp_list_pluck( $posts, 'ID' ) );
	$html = '';
	foreach ( $posts as $p ) {
		$html .= '<article class="wns-row">' . wriai_news_thumb( $p, 'r3x2' ) . '<div>' . wriai_news_title( $p, 'h3', 't-lg' ) . wriai_news_sapo( $p, 30 ) . wriai_news_meta( $p ) . '</div></article>';
	}
	$more = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : '';
	return '<div class="wns-list">' . $html . '</div>' . ( $more ? '<p class="wns-more"><a href="' . esc_url( $more ) . '">' . esc_html__( 'Xem thêm tin mới', 'wriai-news' ) . ' ›</a></p>' : '' );
}

/**
 * Bài xem nhiều: ưu tiên meta wriai_views (plugin đếm lượt xem có thể ghi vào), thiếu thì xếp theo bình luận rồi ngày.
 *
 * @param int $n Số bài.
 */
function wriai_news_most_read_posts( $n = 5 ) {
	$key   = (string) apply_filters( 'wriai_news_views_meta_key', 'wriai_views' );
	$posts = get_posts(
		array(
			'numberposts'         => $n,
			'meta_key'            => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'             => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ),
			'ignore_sticky_posts' => true,
			'post__not_in'        => is_singular() ? array( get_the_ID() ) : array(),
		)
	);
	if ( count( $posts ) < $n ) {
		$posts = array_merge(
			$posts,
			get_posts(
				array(
					'numberposts'         => $n - count( $posts ),
					'orderby'             => array( 'comment_count' => 'DESC', 'date' => 'DESC' ),
					'ignore_sticky_posts' => true,
					'post__not_in'        => array_merge( wp_list_pluck( $posts, 'ID' ), is_singular() ? array( get_the_ID() ) : array() ),
				)
			)
		);
	}
	return $posts;
}

/**
 * Slot: Xem nhiều (danh sách đánh số).
 *
 * @param string $cls Class.
 */
function wriai_news_slot_mostread( $cls = '' ) {
	$posts = wriai_news_most_read_posts( (int) wriai_news_arg( $cls, 'n', 5 ) );
	if ( ! $posts ) {
		return '';
	}
	$li = '';
	foreach ( $posts as $i => $p ) {
		$li .= '<li><span class="n">' . ( $i + 1 ) . '</span><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return '<div class="wns-side-box"><div class="wns-side-head"><h3>' . esc_html__( 'Xem nhiều', 'wriai-news' ) . '</h3></div><ol class="wns-most-read">' . $li . '</ol></div>';
}

/**
 * Slot: các khối chuyên mục. Tham số: wns-cats--a+b+c, wns-layout--col|row, wns-more--N.
 *
 * @param string $cls Class.
 */
function wriai_news_slot_cats( $cls = '' ) {
	$slugs  = explode( '+', wriai_news_arg( $cls, 'cats', 'thoi-su+kinh-doanh+doi-song' ) );
	$layout = wriai_news_arg( $cls, 'layout', 'col' );
	$more_n = (int) wriai_news_arg( $cls, 'more', 'row' === $layout ? 1 : 2 );
	$html   = '';
	foreach ( $slugs as $slug ) {
		$term  = get_category_by_slug( $slug );
		$posts = $term ? wriai_news_cat_posts( $slug, 1 + $more_n ) : array();
		if ( ! $posts ) {
			continue;
		}
		wriai_news_used( wp_list_pluck( $posts, 'ID' ) );
		$lead = array_shift( $posts );
		$li   = '';
		foreach ( $posts as $p ) {
			$li .= '<li>' . wriai_news_title( $p, 'h4', 't-sm' ) . '</li>';
		}
		$body = 'row' === $layout
			? '<div class="wns-lead-row">' . wriai_news_thumb( $lead, 'r3x2' ) . '<div>' . wriai_news_title( $lead, 'h3', 't-md' ) . wriai_news_sapo( $lead, 22 ) . '</div></div>'
			: '<div class="wns-lead-col">' . wriai_news_thumb( $lead, 'r3x2' ) . wriai_news_title( $lead, 'h3', 't-md' ) . wriai_news_sapo( $lead, 26 ) . '</div>';
		$html .= '<section class="wns-cat">' . wriai_news_cat_head( $term ) . $body . ( $li ? '<ul class="wns-more-list">' . $li . '</ul>' : '' ) . '</section>';
	}
	if ( '' === $html ) {
		return '';
	}
	$cols = (int) wriai_news_arg( $cls, 'cols', 'row' === $layout ? 2 : 3 );
	return '<div class="wns-cat-wrap alignwide cols-' . $cols . '">' . $html . '</div>';
}

/**
 * Slot: lưới ảnh một chuyên mục (Du lịch). Tham số: wns-cat--slug, wns-n--4.
 *
 * @param string $cls Class.
 */
function wriai_news_slot_photogrid( $cls = '' ) {
	$slug  = wriai_news_arg( $cls, 'cat', 'du-lich' );
	$term  = get_category_by_slug( $slug );
	$posts = $term ? wriai_news_cat_posts( $slug, (int) wriai_news_arg( $cls, 'n', 4 ) ) : array();
	if ( ! $posts ) {
		return '';
	}
	wriai_news_used( wp_list_pluck( $posts, 'ID' ) );
	$html = '';
	foreach ( $posts as $p ) {
		$html .= '<article>' . wriai_news_thumb( $p, 'r4x3' ) . wriai_news_title( $p, 'h3', 't-sm' ) . '</article>';
	}
	return '<section class="wns-cat wns-photo alignwide">' . wriai_news_cat_head( $term, 3 ) . '<div class="wns-photo-grid">' . $html . '</div></section>';
}

/**
 * Slot: khối Video nền tối (bài có định dạng video). Tự rộng hết màn hình, ẩn khi chưa có bài video.
 */
function wriai_news_slot_video() {
	$posts = wriai_news_posts( array( 'numberposts' => 5, 'tax_query' => array( array( 'taxonomy' => 'post_format', 'field' => 'slug', 'terms' => array( 'post-format-video' ) ) ) ), false ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( ! $posts ) {
		return '';
	}
	wriai_news_used( wp_list_pluck( $posts, 'ID' ) );
	$big  = array_shift( $posts );
	$html = '<article class="wns-v-big">' . wriai_news_thumb( $big, 'r16x10', 'large' ) . wriai_news_title( $big, 'h3', 't-lg' ) . '<div class="wns-meta">' . esc_html( wriai_news_ago( $big ) ) . '</div></article>';
	foreach ( $posts as $p ) {
		$html .= '<article>' . wriai_news_thumb( $p, 'r16x10' ) . wriai_news_title( $p, 'h3', 't-sm' ) . '</article>';
	}
	$link = get_post_format_link( 'video' );
	return '<section class="wns-video alignfull"><div class="wns-video-in"><div class="wns-cat-head"><h2>' . ( $link ? '<a href="' . esc_url( $link ) . '">' : '' ) . esc_html__( 'Video', 'wriai-news' ) . ( $link ? '</a>' : '' ) . '</h2>' . ( $link ? '<div class="wns-subs"><a href="' . esc_url( $link ) . '">' . esc_html__( 'Xem tất cả', 'wriai-news' ) . ' ›</a></div>' : '' ) . '</div><div class="wns-video-grid">' . $html . '</div></div></section>';
}

/**
 * Slot: lưới thẻ chung. Tham số: wns-cat--slug (bỏ trống = tin mới), wns-n--4, wns-cols--4, wns-sapo--1, wns-style--opinion.
 *
 * @param string $cls Class.
 */
function wriai_news_slot_cards( $cls = '' ) {
	$slug    = wriai_news_arg( $cls, 'cat', '' );
	$n       = (int) wriai_news_arg( $cls, 'n', 4 );
	$term    = $slug ? get_category_by_slug( $slug ) : null;
	$posts   = $slug ? ( $term ? wriai_news_cat_posts( $slug, $n ) : array() ) : wriai_news_posts( array( 'numberposts' => $n ) );
	$opinion = 'opinion' === wriai_news_arg( $cls, 'style' );
	if ( ! $posts ) {
		return '';
	}
	wriai_news_used( wp_list_pluck( $posts, 'ID' ) );
	$html = '';
	foreach ( $posts as $p ) {
		$uid   = (int) $p->post_author;
		$pc    = wriai_news_main_cat( $p->ID );
		$html .= '<article class="wns-card' . ( $opinion ? ' is-opinion' : '' ) . '">' . ( $opinion ? '' : wriai_news_thumb( $p, 'r3x2' ) )
			. ( ! $slug && ! $opinion && $pc ? '<a class="wns-kicker" href="' . esc_url( get_category_link( $pc ) ) . '">' . esc_html( $pc->name ) . '</a>' : '' )
			. wriai_news_title( $p, 'h3', $opinion ? 't-lg' : 't-md' )
			. ( '0' !== wriai_news_arg( $cls, 'sapo', '0' ) || $opinion ? wriai_news_sapo( $p, $opinion ? 26 : 22 ) : '' )
			. ( $opinion ? '<div class="wns-opinion-author">' . get_avatar( $uid, 40, '', '' ) . '<span>' . esc_html( get_the_author_meta( 'display_name', $uid ) ) . '</span></div>' : '<div class="wns-meta">' . esc_html( wriai_news_ago( $p ) ) . '</div>' )
			. '</article>';
	}
	$label = $term ? $term->name : __( 'Mới nhất', 'wriai-news' );
	$head  = $term ? wriai_news_cat_head( $term, 3 ) : '<div class="wns-cat-head"><h2>' . esc_html( $label ) . '</h2></div>';
	return '<section class="wns-cat wns-cards alignwide">' . $head . '<div class="wns-card-grid cols-' . (int) wriai_news_arg( $cls, 'cols', $opinion ? 3 : 4 ) . '">' . $html . '</div></section>';
}

/**
 * Slot: tiêu điểm kiểu tạp chí: 1 ảnh lớn phủ chữ + 2 ảnh phụ.
 */
function wriai_news_slot_maghero() {
	$all = wriai_news_featured( 3 );
	if ( ! $all ) {
		return '';
	}
	wriai_news_used( wp_list_pluck( $all, 'ID' ) );
	$html = '';
	foreach ( $all as $i => $p ) {
		$cat   = wriai_news_main_cat( $p->ID );
		$img   = get_the_post_thumbnail_url( $p, 0 === $i ? 'full' : 'large' );
		$html .= '<article class="wns-tile' . ( 0 === $i ? ' is-big' : '' ) . '">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="" loading="' . ( 0 === $i ? 'eager' : 'lazy' ) . '">' : '' )
			. '<div class="wns-tile-text">' . ( $cat ? '<a class="wns-chip" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>' : '' )
			. '<h2 class="wns-title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h2>'
			. ( 0 === $i ? wriai_news_sapo( $p, 28 ) : '' ) . '<div class="wns-meta">' . esc_html( wriai_news_ago( $p ) ) . '</div></div>' . wriai_news_play_badge( $p->ID ) . '</article>';
	}
	return '<div class="wns-maghero alignwide">' . $html . '</div>';
}

/**
 * Slot: dòng thời gian tin mới (cột trái kiểu Bảng tin).
 *
 * @param string $cls Class.
 */
function wriai_news_slot_timeline( $cls = '' ) {
	$posts = wriai_news_posts( array( 'numberposts' => (int) wriai_news_arg( $cls, 'n', 10 ) ), false );
	if ( ! $posts ) {
		return '';
	}
	$li = '';
	foreach ( $posts as $p ) {
		$cat = wriai_news_main_cat( $p->ID );
		$li .= '<li><span class="t">' . esc_html( wriai_news_ago( $p ) ) . '</span><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' . ( $cat ? '<small>' . esc_html( $cat->name ) . '</small>' : '' ) . '</li>';
	}
	return '<div class="wns-side-box wns-timeline"><div class="wns-side-head"><h3>' . esc_html__( 'Mới cập nhật', 'wriai-news' ) . '</h3></div><ul>' . $li . '</ul></div>';
}

/* ---------------------------------------------------------------------------
 * Trang bài viết
 * ------------------------------------------------------------------------ */

/**
 * Slot: đường dẫn "Trang chủ › Xã hội › Thời sự".
 */
function wriai_news_slot_crumbs() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$cat   = wriai_news_main_cat( get_the_ID() );
	$items = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Trang chủ', 'wriai-news' ) . '</a>' );
	if ( $cat ) {
		foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $aid ) {
			$a       = get_term( $aid, 'category' );
			$items[] = '<a href="' . esc_url( get_category_link( $a ) ) . '">' . esc_html( $a->name ) . '</a>';
		}
		$items[] = '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	return '<nav class="wns-crumbs" aria-label="' . esc_attr__( 'Đường dẫn', 'wriai-news' ) . '">' . implode( '<span>›</span>', $items ) . '</nav>';
}

/**
 * Slot: dòng ngày giờ + thời gian đọc ("Thứ Tư, 2/12/2026, 09:30 · 4 phút đọc").
 */
function wriai_news_slot_dateline() {
	if ( ! is_singular() ) {
		return '';
	}
	$ts = get_post_time( 'U', true );
	/* translators: %d: số phút đọc. */
	$read = sprintf( __( '%d phút đọc', 'wriai-news' ), wriai_news_readtime( get_the_ID() ) );
	return '<p class="wns-dateline">' . esc_html( wriai_news_vn_date( $ts ) . ', ' . wp_date( 'H:i', $ts ) ) . ' <span>·</span> ' . esc_html( $read ) . '</p>';
}

/**
 * Slot: chú thích ảnh đại diện.
 */
function wriai_news_slot_figcap() {
	if ( ! is_singular() ) {
		return '';
	}
	$cap = wp_get_attachment_caption( (int) get_post_thumbnail_id() );
	return $cap ? '<p class="wns-figcap">' . esc_html( $cap ) . '</p>' : '';
}

/**
 * Slot: chia sẻ.
 */
function wriai_news_slot_share() {
	if ( ! is_singular() ) {
		return '';
	}
	$url   = get_permalink();
	$title = wp_strip_all_tags( get_the_title() );
	$u     = rawurlencode( $url );
	ob_start();
	?>
	<div class="wns-share" data-url="<?php echo esc_url( $url ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-copied="<?php esc_attr_e( 'Đã chép link bài viết', 'wriai-news' ); ?>" data-zalo="<?php esc_attr_e( 'Đã chép link, dán vào Zalo để gửi', 'wriai-news' ); ?>">
		<span class="wns-share-label"><?php esc_html_e( 'Chia sẻ', 'wriai-news' ); ?></span>
		<a class="wns-share-btn is-zalo" href="https://chat.zalo.me/" data-wns-share="zalo" target="_blank" rel="noopener">Zalo</a>
		<a class="wns-share-btn is-facebook" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $u ); ?>" target="_blank" rel="noopener">Facebook</a>
		<a class="wns-share-btn is-x" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $u . '&text=' . rawurlencode( $title ) ); ?>" target="_blank" rel="noopener">X</a>
		<button type="button" class="wns-share-btn is-copy" data-wns-share="copy"><?php esc_html_e( 'Chép link', 'wriai-news' ); ?></button>
		<span class="wns-share-msg" role="status" aria-live="polite"></span>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Slot: hộp tác giả.
 */
function wriai_news_slot_author() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$uid  = (int) get_post_field( 'post_author', get_the_ID() );
	$bio  = get_the_author_meta( 'description', $uid );
	$name = get_the_author_meta( 'display_name', $uid );
	return '<div class="wns-author">' . get_avatar( $uid, 64, '', $name ) . '<div><p class="wns-author-name"><a href="' . esc_url( get_author_posts_url( $uid ) ) . '">' . esc_html( $name ) . '</a></p><p class="wns-author-bio">' . esc_html( $bio ? $bio : __( 'Biên tập viên của toà soạn.', 'wriai-news' ) ) . '</p></div></div>';
}

/**
 * Bài liên quan: cùng chuyên mục trước, thiếu thì lấy bài mới nhất. 2 bài đầu cho khung giữa bài, các bài sau cho cuối bài.
 *
 * @param int $id Bài đang xem.
 */
function wriai_news_related_posts( $id ) {
	static $cache = array();
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$posts = get_posts( array( 'numberposts' => 6, 'post__not_in' => array( $id ), 'category__in' => wp_get_post_categories( $id ), 'ignore_sticky_posts' => true ) );
	if ( count( $posts ) < 6 ) {
		$posts = array_merge( $posts, get_posts( array( 'numberposts' => 6 - count( $posts ), 'post__not_in' => array_merge( array( $id ), wp_list_pluck( $posts, 'ID' ) ), 'ignore_sticky_posts' => true ) ) );
	}
	$cache[ $id ] = $posts;
	return $posts;
}

/**
 * Slot: tin liên quan cuối bài (lưới 4 cột). Tham số: wns-skip--2 bỏ qua N bài đầu (đã dùng giữa bài).
 *
 * @param string $cls Class.
 */
function wriai_news_slot_related( $cls = '' ) {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$all   = wriai_news_related_posts( get_the_ID() );
	$posts = array_slice( $all, (int) wriai_news_arg( $cls, 'skip', 2 ), 4 );
	if ( count( $posts ) < 4 ) {
		$posts = array_slice( $all, 0, 4 );
	}
	if ( ! $posts ) {
		return '';
	}
	$html = '';
	foreach ( $posts as $p ) {
		$html .= '<article>' . wriai_news_thumb( $p, 'r3x2' ) . wriai_news_title( $p, 'h3', 't-sm' ) . '<div class="wns-meta">' . esc_html( wriai_news_ago( $p ) ) . '</div></article>';
	}
	return '<section class="wns-related-end alignwide"><div class="wns-cat-head"><h2>' . esc_html__( 'Tin liên quan', 'wriai-news' ) . '</h2></div><div class="wns-photo-grid">' . $html . '</div></section>';
}

/**
 * Slot: cùng chuyên mục (danh sách ảnh nhỏ, cột phải).
 */
function wriai_news_slot_side_cat() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$cat = wriai_news_main_cat( get_the_ID() );
	if ( ! $cat ) {
		return '';
	}
	$posts = get_posts( array( 'numberposts' => 4, 'cat' => $cat->term_id, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true ) );
	if ( ! $posts ) {
		return '';
	}
	$li = '';
	foreach ( $posts as $p ) {
		$li .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . get_the_post_thumbnail( $p->ID, 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ) . '<span>' . esc_html( get_the_title( $p ) ) . '</span></a></li>';
	}
	/* translators: %s: tên chuyên mục. */
	return '<div class="wns-side-box"><div class="wns-side-head"><h3>' . esc_html( sprintf( __( 'Cùng chuyên mục %s', 'wriai-news' ), $cat->name ) ) . '</h3></div><ul class="wns-mini">' . $li . '</ul></div>';
}

/**
 * Khung "Đọc thêm" chèn sau đoạn văn thứ 3 của bài dài (chỉ ở khối nội dung có class wns-content).
 *
 * @param string $content Nội dung khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_news_inline_related( $content, $block ) {
	if ( ! is_singular( 'post' ) || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'wns-content' ) ) {
		return $content;
	}
	$posts = array_slice( wriai_news_related_posts( get_the_ID() ), 0, 2 );
	if ( count( $posts ) < 2 || substr_count( $content, '</p>' ) < 6 ) {
		return $content;
	}
	$li = '';
	foreach ( $posts as $p ) {
		$li .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	$box = '<aside class="wns-inline-related"><strong>' . esc_html__( 'Đọc thêm', 'wriai-news' ) . '</strong><ul>' . $li . '</ul></aside>';
	// Tìm </p> thứ 3 nằm ngoài trích dẫn, danh sách, bảng...
	$depth = 0;
	$count = 0;
	$pos   = false;
	if ( preg_match_all( '#<(/?)(blockquote|ul|ol|table|figure|details|aside)\b[^>]*>|</p>#i', $content, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m as $t ) {
			if ( isset( $t[2][0] ) && '' !== $t[2][0] ) {
				$depth += '/' === $t[1][0] ? -1 : 1;
			} elseif ( $depth <= 0 && 3 === ++$count ) {
				$pos = $t[0][1] + 4;
				break;
			}
		}
	}
	return false === $pos ? $content : substr_replace( $content, $box, $pos, 0 );
}
add_filter( 'render_block_core/post-content', 'wriai_news_inline_related', 10, 2 );

/**
 * Biểu tượng play + thời lượng trên ảnh bài video trong vòng lặp (Query Loop).
 *
 * @param string   $content  Nội dung khối.
 * @param array    $block    Dữ liệu khối.
 * @param WP_Block $instance Khối.
 */
function wriai_news_play_on_cards( $content, $block, $instance ) {
	if ( 'core/post-featured-image' !== $block['blockName'] || '' === trim( $content ) || empty( $instance->context['postId'] ) || ( is_singular() && (int) $instance->context['postId'] === get_queried_object_id() ) ) {
		return $content;
	}
	$badge = wriai_news_play_badge( (int) $instance->context['postId'] );
	return $badge ? preg_replace( '#</figure>\s*$#', $badge . '</figure>', $content, 1 ) : $content;
}
add_filter( 'render_block', 'wriai_news_play_on_cards', 10, 3 );
