<?php
/**
 * Hàm tiện ích: ngày tiếng Việt, thẻ bài, truy vấn bài.
 *
 * @package wriai-news
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ngày kiểu báo: "Thứ Tư, 2/12/2026" (không phụ thuộc ngôn ngữ site).
 *
 * @param int|null $ts Timestamp, mặc định bây giờ.
 */
function wriai_news_vn_date( $ts = null ) {
	$ts   = $ts ? $ts : time();
	$days = array( 'Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy' );
	return $days[ (int) wp_date( 'w', $ts ) ] . ', ' . wp_date( 'j/n/Y', $ts );
}

/**
 * "15 phút trước", "3 giờ trước", quá 7 ngày thì ghi ngày.
 *
 * @param WP_Post $p Bài.
 */
function wriai_news_ago( $p ) {
	$ts   = get_post_time( 'U', true, $p );
	$diff = max( 0, time() - $ts );
	if ( $diff < 3600 ) {
		/* translators: %d: số phút. */
		return sprintf( __( '%d phút trước', 'wriai-news' ), max( 1, (int) floor( $diff / 60 ) ) );
	}
	if ( $diff < DAY_IN_SECONDS ) {
		/* translators: %d: số giờ. */
		return sprintf( __( '%d giờ trước', 'wriai-news' ), (int) floor( $diff / 3600 ) );
	}
	if ( $diff < 7 * DAY_IN_SECONDS ) {
		/* translators: %d: số ngày. */
		return sprintf( __( '%d ngày trước', 'wriai-news' ), (int) floor( $diff / DAY_IN_SECONDS ) );
	}
	return get_the_date( 'd/m/Y', $p );
}

/**
 * Thời gian đọc (phút), tính 200 từ/phút.
 *
 * @param int $post_id Bài.
 */
function wriai_news_readtime( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Bài id đã hiện ở các khối phía trên (để khối sau không lặp).
 *
 * @param int[]|null $add Thêm id.
 * @return int[]
 */
function wriai_news_used( $add = null ) {
	static $used = array();
	if ( null !== $add ) {
		$used = array_values( array_unique( array_merge( $used, array_map( 'intval', (array) $add ) ) ) );
	}
	return $used;
}

/**
 * Đọc tham số của slot trong class: wns-<khoá>--<giá trị>.
 *
 * @param string $cls     Chuỗi class của khối.
 * @param string $key     Khoá.
 * @param mixed  $default Mặc định.
 */
function wriai_news_arg( $cls, $key, $default = '' ) {
	return preg_match( '/\bwns-' . preg_quote( $key, '/' ) . '--([A-Za-z0-9+_-]+)/', (string) $cls, $m ) ? $m[1] : $default;
}

/**
 * Bài là video?
 *
 * @param WP_Post|int $p Bài.
 */
function wriai_news_is_video( $p ) {
	return 'video' === get_post_format( $p );
}

/**
 * Lớp biểu tượng play + thời lượng đặt trên ảnh bài video.
 *
 * @param int $post_id Bài.
 */
function wriai_news_play_badge( $post_id ) {
	if ( ! wriai_news_is_video( $post_id ) ) {
		return '';
	}
	$dur = (string) get_post_meta( $post_id, 'wriai_video_duration', true );
	return '<span class="wns-play" aria-hidden="true"><svg width="10" height="10" viewBox="0 0 24 24" fill="#fff"><path d="M6 4v16l14-8z"/></svg></span>' . ( '' !== $dur ? '<span class="wns-dur">' . esc_html( $dur ) . '</span>' : '' );
}

/**
 * Ảnh bài viết có liên kết, tỉ lệ cho trước.
 *
 * @param WP_Post $p     Bài.
 * @param string  $ratio r16x10 | r3x2 | r4x3 | r1x1.
 * @param string  $size  Kích thước ảnh.
 * @param string  $load  lazy | eager.
 */
function wriai_news_thumb( $p, $ratio = 'r3x2', $size = 'medium_large', $load = 'lazy' ) {
	$img = get_the_post_thumbnail( $p->ID, $size, array( 'loading' => $load, 'alt' => '' ) );
	return '<a class="wns-thumb ' . esc_attr( $ratio ) . '" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . $img . wriai_news_play_badge( $p->ID ) . '</a>';
}

/**
 * Tiêu đề bài có liên kết.
 *
 * @param WP_Post $p   Bài.
 * @param string  $tag Thẻ.
 * @param string  $cls Class kích cỡ (t-xl, t-lg, t-md, t-sm).
 */
function wriai_news_title( $p, $tag = 'h3', $cls = 't-md' ) {
	return '<' . $tag . ' class="wns-title ' . esc_attr( $cls ) . '"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></' . $tag . '>';
}

/**
 * Dòng thông tin: thời gian · chuyên mục · số bình luận.
 *
 * @param WP_Post $p        Bài.
 * @param bool    $with_cat Hiện chuyên mục.
 */
function wriai_news_meta( $p, $with_cat = true ) {
	$parts = array( esc_html( wriai_news_ago( $p ) ) );
	if ( $with_cat ) {
		$cat = wriai_news_main_cat( $p->ID );
		if ( $cat ) {
			$parts[] = '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
		}
	}
	$n = (int) get_comments_number( $p );
	if ( $n > 0 ) {
		$parts[] = '<span class="wns-cmt"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-5.4A8 8 0 1 1 21 12z"/></svg> ' . (int) $n . '</span>';
	}
	return '<div class="wns-meta">' . implode( ' · ', $parts ) . '</div>';
}

/**
 * Chuyên mục chính của bài (ưu tiên chuyên mục con, bỏ "Chưa phân loại").
 *
 * @param int $post_id Bài.
 * @return WP_Term|null
 */
function wriai_news_main_cat( $post_id ) {
	$cats = get_the_category( $post_id );
	$def  = (int) get_option( 'default_category' );
	foreach ( $cats as $c ) {
		if ( $c->term_id !== $def ) {
			return $c;
		}
	}
	return $cats ? $cats[0] : null;
}

/**
 * Sapo ngắn (tóm tắt) cắt theo số từ.
 *
 * @param WP_Post $p     Bài.
 * @param int     $words Số từ.
 */
function wriai_news_sapo( $p, $words = 28 ) {
	$text = has_excerpt( $p ) ? $p->post_excerpt : wp_strip_all_tags( strip_shortcodes( $p->post_content ) );
	return '<p class="wns-sapo">' . esc_html( wp_trim_words( $text, $words, '…' ) ) . '</p>';
}

/**
 * Lấy bài, mặc định bỏ các bài đã hiện ở khối trên.
 *
 * @param array $args Tham số get_posts.
 * @param bool  $skip Bỏ bài đã dùng.
 */
function wriai_news_posts( $args = array(), $skip = true ) {
	$args += array( 'numberposts' => 5, 'ignore_sticky_posts' => true, 'suppress_filters' => false );
	if ( $skip ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), wriai_news_used() );
	}
	if ( is_singular() && empty( $args['keep_current'] ) ) {
		$args['post__not_in'][] = get_the_ID();
	}
	unset( $args['keep_current'] );
	return get_posts( $args );
}

/**
 * Bài của một chuyên mục (gồm cả chuyên mục con).
 *
 * @param string $slug Slug.
 * @param int    $n    Số bài.
 * @param bool   $skip Bỏ bài đã dùng.
 */
function wriai_news_cat_posts( $slug, $n = 3, $skip = true ) {
	$term = get_category_by_slug( $slug );
	if ( ! $term ) {
		return array();
	}
	$posts = wriai_news_posts( array( 'numberposts' => $n, 'cat' => $term->term_id ), $skip );
	if ( $skip && count( $posts ) < $n ) {
		// Hết bài chưa hiện thì lấy lại bài đã hiện ở khối trên, để khối chuyên mục không bị trống.
		$posts = array_merge( $posts, wriai_news_posts( array( 'numberposts' => $n - count( $posts ), 'cat' => $term->term_id, 'post__not_in' => wp_list_pluck( $posts, 'ID' ) ), false ) );
	}
	return $posts;
}

/**
 * Tiêu đề khối: tên chuyên mục (link) + vài chủ đề phụ (chuyên mục con, không có thì thẻ dùng nhiều nhất).
 *
 * @param WP_Term $term  Chuyên mục.
 * @param int     $limit Số chủ đề phụ.
 */
function wriai_news_cat_head( $term, $limit = 2 ) {
	$subs = '';
	$kids = get_categories( array( 'parent' => $term->term_id, 'hide_empty' => true, 'number' => $limit ) );
	if ( $kids ) {
		foreach ( $kids as $k ) {
			$subs .= '<a href="' . esc_url( get_category_link( $k ) ) . '">' . esc_html( $k->name ) . '</a>';
		}
	} else {
		$ids = get_posts( array( 'numberposts' => 12, 'cat' => $term->term_id, 'fields' => 'ids', 'ignore_sticky_posts' => true ) );
		if ( $ids ) {
			$tags = wp_get_object_terms( $ids, 'post_tag', array( 'orderby' => 'count', 'order' => 'DESC', 'number' => $limit ) );
			if ( ! is_wp_error( $tags ) ) {
				foreach ( $tags as $t ) {
					$subs .= '<a href="' . esc_url( get_tag_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
				}
			}
		}
	}
	return '<div class="wns-cat-head"><h2><a href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></h2>' . ( $subs ? '<div class="wns-subs">' . $subs . '</div>' : '' ) . '</div>';
}
