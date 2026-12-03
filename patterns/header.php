<?php
/**
 * Title: Đầu trang
 * Slug: wriai-news/header
 * Categories: wriai-news
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Gồm: dòng đầu (logo, thời tiết tĩnh + ngày tháng tiếng Việt, liên kết nhanh, tìm kiếm), menu chuyên mục
 * (tự dựng từ chuyên mục, mục cha có con thành mega menu) và dải "Thị trường".
 * Sửa chữ thời tiết: chọn đoạn "TP. Hồ Chí Minh · 31°C" ngay trong Site Editor. Sửa số thị trường: pattern "Dải thị trường".
 *
 * @package wriai-news
 */

$wns_items = wriai_news_nav_items();
$wns_posts = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
<!-- wp:group {"tagName":"header","align":"full","className":"wns-header","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull wns-header"><!-- wp:group {"align":"full","className":"wns-masthead","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wns-masthead"><!-- wp:group {"align":"wide","className":"wns-masthead-in","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide wns-masthead-in"><!-- wp:group {"className":"wns-brand","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group wns-brand"><!-- wp:site-logo {"width":38,"shouldSyncIcon":true} /-->

<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"3px"}}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline {"className":"wns-tagline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wns-weather","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group wns-weather"><!-- wp:paragraph {"className":"wns-weather-text"} -->
<p class="wns-weather-text">TP. Hồ Chí Minh · 31°C · Nhiều mây</p>
<!-- /wp:paragraph -->

<!-- wp:wriai-news/slot {"name":"date"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wns-hdr-right","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"18px"}}} -->
<div class="wp-block-group wns-hdr-right"><!-- wp:paragraph {"className":"wns-hdr-links"} -->
<p class="wns-hdr-links"><a href="<?php echo esc_url( $wns_posts ); ?>">Mới nhất</a></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Tìm kiếm","showLabel":false,"placeholder":"Tìm tin tức…","buttonText":"Tìm","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"className":"wns-search"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"wns-navbar","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wns-navbar"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:navigation {"overlayMenu":"mobile","className":"wns-nav","layout":{"type":"flex","justifyContent":"left"},"style":{"spacing":{"blockGap":"0"}}} -->
<?php echo $wns_items; // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, giá trị đã qua wp_json_encode. ?>
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"wriai-news/market-bar"} /--></header>
<!-- /wp:group -->
