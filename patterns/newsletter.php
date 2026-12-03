<?php
/**
 * Title: Nhận bản tin sáng
 * Slug: wriai-news/newsletter
 * Categories: wriai-news
 *
 * Form đăng ký nhận bản tin, lưu vào Wriai → Người đăng ký (plugin Wriai Toolkit, xuất được CSV).
 * Muốn đổi tên form trong danh sách: sửa giá trị ô ẩn "source".
 *
 * @package wriai-news
 */

?>
<!-- wp:group {"className":"wns-newsletter","layout":{"type":"default"}} -->
<div class="wp-block-group wns-newsletter"><!-- wp:html -->
<p class="wns-nl-kicker">Bản tin sáng</p>
<p class="wns-nl-title">Nhận tin nổi bật mỗi sáng</p>
<p class="wns-nl-text">Năm tin đáng đọc nhất trong ngày, gửi vào hộp thư lúc 6 giờ. Không quảng cáo, huỷ lúc nào cũng được.</p>
<form class="wns-nl-form" data-wriai-subscribe method="post">
	<input type="hidden" name="wriai_subscribe" value="1">
	<input type="hidden" name="source" value="Nhận bản tin sáng">
	<input name="contact" type="email" required placeholder="Email của bạn" aria-label="Email của bạn" autocomplete="email">
	<input name="website" class="wriai-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
	<button type="submit">Đăng ký</button>
	<p data-wriai-subscribe-msg role="status"></p>
</form>
<!-- /wp:html --></div>
<!-- /wp:group -->
