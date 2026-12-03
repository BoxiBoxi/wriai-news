<?php
/**
 * Title: Chân trang
 * Slug: wriai-news/footer
 * Categories: wriai-news
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * Các cột lấy chuyên mục theo nhóm bên dưới (chuyên mục lạ được thêm vào cột đầu), cột cuối là trang thông tin.
 *
 * @package wriai-news
 */

$wns_groups = array(
	'Tin tức'  => array( 'thoi-su', 'giao-duc', 'suc-khoe', 'goc-nhin' ),
	'Kinh tế'  => array( 'kinh-doanh', 'cong-nghe' ),
	'Đời sống' => array( 'doi-song', 'du-lich' ),
	'Giải trí' => array( 'the-thao' ),
);
$wns_known = call_user_func_array( 'array_merge', array_values( $wns_groups ) );
$wns_cols  = array();
foreach ( $wns_groups as $wns_head => $wns_slugs ) {
	$wns_cols[ $wns_head ] = array();
	foreach ( $wns_slugs as $wns_slug ) {
		$wns_t = get_category_by_slug( $wns_slug );
		if ( $wns_t ) {
			$wns_cols[ $wns_head ][] = array( $wns_t->name, get_category_link( $wns_t ) );
		}
	}
}
foreach ( get_categories( array( 'hide_empty' => true, 'hierarchical' => false, 'exclude' => array( (int) get_option( 'default_category' ) ) ) ) as $wns_t ) {
	if ( ! in_array( $wns_t->slug, $wns_known, true ) && $wns_t->count > 0 && ! get_term_children( $wns_t->term_id, 'category' ) ) {
		$wns_cols['Tin tức'][] = array( $wns_t->name, get_category_link( $wns_t ) );
	}
}
$wns_video = get_post_format_link( 'video' );
if ( $wns_video ) {
	$wns_cols['Giải trí'][] = array( 'Video', $wns_video );
}
$wns_pages = array();
foreach ( array( 'gioi-thieu', 'lien-he', 'quang-cao', 'dieu-khoan', 'chinh-sach-bao-mat' ) as $wns_slug ) {
	$wns_p = get_page_by_path( $wns_slug );
	if ( $wns_p && 'publish' === $wns_p->post_status ) {
		$wns_pages[] = array( get_the_title( $wns_p ), get_permalink( $wns_p ) );
	}
}
$wns_cols['Liên hệ'] = $wns_pages;
$wns_credit          = wriai_news_credit();
?>
<!-- wp:group {"tagName":"footer","align":"full","className":"wns-footer","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull wns-footer"><!-- wp:columns {"align":"wide","className":"wns-footer-cols"} -->
<div class="wp-block-columns alignwide wns-footer-cols"><?php foreach ( $wns_cols as $wns_head => $wns_links ) : ?><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html( $wns_head ); ?></h4>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( $wns_links as $wns_l ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wns_l[1] ); ?>"><?php echo esc_html( $wns_l[0] ); ?></a></li>
<!-- /wp:list-item -->

<?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<?php endforeach; ?></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"wns-footer-bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group alignwide wns-footer-bottom"><!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"8px"}}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:paragraph {"className":"wns-footer-note"} -->
<p class="wns-footer-note">Trang thông tin tổng hợp. Toàn bộ nội dung trên site này là bài mẫu minh hoạ cho giao diện, không phải tin tức thật.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"4px"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"wns-footer-note"} -->
<p class="wns-footer-note">Đường dây nóng: 1900 xxxx · Email: toasoan@example.com</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wns-footer-note"} -->
<p class="wns-footer-note">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?>. Mọi quyền được bảo lưu.<?php if ( $wns_credit ) : ?> <span class="wns-credit"><?php echo wp_kses( $wns_credit, array( 'a' => array( 'href' => array(), 'rel' => array() ) ) ); ?></span><?php endif; ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
