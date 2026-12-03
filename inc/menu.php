<?php
/**
 * Menu chuyên mục (dựng tự động từ chuyên mục) và mega menu.
 *
 * @package wriai-news
 */

defined( 'ABSPATH' ) || exit;

/**
 * Markup một khối menu (navigation-link / navigation-submenu).
 *
 * @param string $block Tên khối.
 * @param array  $attrs Thuộc tính.
 * @param string $inner Khối con.
 */
function wriai_news_nav_block( $block, $attrs, $inner = '' ) {
	$json = wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	return '' === $inner ? "<!-- wp:$block $json /-->\n" : "<!-- wp:$block $json -->\n$inner<!-- /wp:$block -->\n";
}

/**
 * Thuộc tính liên kết tới chuyên mục.
 *
 * @param WP_Term $term Chuyên mục.
 */
function wriai_news_nav_cat( $term ) {
	return array( 'label' => $term->name, 'url' => get_category_link( $term ), 'kind' => 'taxonomy', 'type' => 'category', 'id' => $term->term_id );
}

/**
 * Menu chính: Trang chủ (có menu con các kiểu trang chủ nếu có), chuyên mục gốc (cha có con thành mega menu), Video.
 */
function wriai_news_nav_items() {
	$all   = get_categories( array( 'hide_empty' => false, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	$kids  = array();
	$roots = array();
	foreach ( $all as $t ) {
		if ( $t->parent ) {
			$kids[ $t->parent ][] = $t;
		} else {
			$roots[] = $t;
		}
	}
	$total = static function ( $t ) use ( &$total, $kids ) {
		$n = (int) $t->count;
		foreach ( isset( $kids[ $t->term_id ] ) ? $kids[ $t->term_id ] : array() as $k ) {
			$n += $total( $k );
		}
		return $n;
	};
	$roots = array_values( array_filter( $roots, static function ( $t ) use ( $total ) {
		return $total( $t ) > 0;
	} ) );
	usort( $roots, static function ( $a, $b ) use ( $total, $kids ) {
		$ka = isset( $kids[ $a->term_id ] ) ? 1 : 0;
		$kb = isset( $kids[ $b->term_id ] ) ? 1 : 0;
		return $kb <=> $ka ?: $total( $b ) <=> $total( $a );
	} );

	// "Trang chủ": nếu có trang dùng template trang chủ khác thì thành menu con.
	$home_pages = get_posts(
		array(
			'post_type'   => 'page',
			'numberposts' => 4,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
			'meta_query'  => array( array( 'key' => '_wp_page_template', 'value' => array( 'home-magazine', 'home-bulletin' ), 'compare' => 'IN' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			'exclude'     => array( (int) get_option( 'page_on_front' ) ),
		)
	);
	usort( $home_pages, static function ( $a, $b ) {
		return strcmp( get_page_template_slug( $a ), get_page_template_slug( $b ) );
	} );
	$home = array( 'label' => __( 'Trang chủ', 'wriai-news' ), 'url' => home_url( '/' ), 'kind' => 'custom' );
	if ( $home_pages ) {
		$sub = wriai_news_nav_block( 'navigation-link', array( 'label' => __( 'Kiểu Báo điện tử', 'wriai-news' ), 'url' => home_url( '/' ), 'kind' => 'custom' ) );
		foreach ( $home_pages as $p ) {
			$sub .= wriai_news_nav_block( 'navigation-link', array( 'label' => preg_replace( '/^Trang chủ:\s*/u', 'Kiểu ', get_the_title( $p ) ), 'url' => get_permalink( $p ), 'kind' => 'post-type', 'type' => 'page', 'id' => $p->ID ) );
		}
		$items = wriai_news_nav_block( 'navigation-submenu', $home + array( 'className' => 'wns-home' ), $sub );
	} else {
		$items = wriai_news_nav_block( 'navigation-link', $home + array( 'className' => 'wns-home' ) );
	}

	foreach ( array_slice( $roots, 0, 9 ) as $r ) {
		$children = array_filter( isset( $kids[ $r->term_id ] ) ? $kids[ $r->term_id ] : array(), static function ( $k ) use ( $total ) {
			return $total( $k ) > 0;
		} );
		if ( ! $children ) {
			$items .= wriai_news_nav_block( 'navigation-link', wriai_news_nav_cat( $r ) );
			continue;
		}
		$sub = '';
		foreach ( $children as $k ) {
			$sub .= wriai_news_nav_block( 'navigation-link', wriai_news_nav_cat( $k ) );
		}
		$items .= wriai_news_nav_block( 'navigation-submenu', wriai_news_nav_cat( $r ) + array( 'className' => 'wns-mega' ), $sub );
	}

	$video = get_post_format_link( 'video' );
	if ( $video && get_posts( array( 'numberposts' => 1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'post_format', 'field' => 'slug', 'terms' => array( 'post-format-video' ) ) ) ) ) ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		$items .= wriai_news_nav_block( 'navigation-link', array( 'label' => __( 'Video', 'wriai-news' ), 'url' => $video, 'kind' => 'custom' ) );
	}
	return $items;
}

/**
 * Mega menu: mục menu con có class wns-mega hiện thành bảng rộng. Nếu mục trỏ tới chuyên mục, thêm cột "Mới nhất" gồm 3 bài.
 * Thêm class "wns-mega" (Nâng cao → CSS class) cho mục menu có menu con bất kỳ để dùng trong menu tự sửa.
 *
 * @param string $content HTML khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_news_mega_menu( $content, $block ) {
	$attrs = $block['attrs'];
	if ( empty( $attrs['className'] ) || ! preg_match( '/\bwns-mega\b/', $attrs['className'] ) ) {
		return $content;
	}
	if ( ! isset( $attrs['kind'], $attrs['type'], $attrs['id'] ) || 'taxonomy' !== $attrs['kind'] || 'category' !== $attrs['type'] ) {
		return $content;
	}
	$cat   = (int) $attrs['id'];
	$term  = get_term( $cat, 'category' );
	$posts = get_posts( array( 'numberposts' => 3, 'cat' => $cat, 'ignore_sticky_posts' => true ) );
	if ( ! $posts || ! $term || is_wp_error( $term ) ) {
		return $content;
	}
	$cards = '';
	foreach ( $posts as $p ) {
		$cards .= '<a class="wns-mega-card" href="' . esc_url( get_permalink( $p ) ) . '"><span class="wns-mega-img">'
			. get_the_post_thumbnail( $p->ID, 'medium', array( 'loading' => 'eager', 'fetchpriority' => 'low', 'decoding' => 'async', 'alt' => '' ) ) /* Không lazy: ảnh ẩn trong menu để lazy sẽ giữ request, ảnh cùng URL ngoài trang không tải được. */
			. '</span><span class="wns-mega-title">' . esc_html( get_the_title( $p ) ) . '</span></a>';
	}
	/* translators: %s: tên chuyên mục. */
	$feature = '<li class="wns-mega-feature" role="none"><p class="wns-mega-head">' . esc_html( sprintf( __( 'Mới nhất trong %s', 'wriai-news' ), $term->name ) ) . '</p><div class="wns-mega-cards">' . $cards . '</div>'
		. '<a class="wns-mega-all" href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html__( 'Xem tất cả', 'wriai-news' ) . ' ›</a></li>';
	$pos = strrpos( $content, '</ul>' );
	return false === $pos ? $content : substr_replace( $content, $feature . '</ul>', $pos, 5 );
}
add_filter( 'render_block_core/navigation-submenu', 'wriai_news_mega_menu', 10, 2 );
