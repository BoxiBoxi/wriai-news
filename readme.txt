=== Wriai News ===
Contributors: wriai
Requires at least: 6.6
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme cho báo tin tức tổng hợp: menu chuyên mục dày có mega menu, dải thị trường, cụm tin chính, Xem nhiều, khối chuyên mục, khối Video, trang bài viết kiểu báo.

== Mô tả ==

Giao diện lấy cảm hứng từ các báo điện tử Việt Nam: chữ tiêu đề Merriweather, chữ giao diện Inter (font tự host, có đủ dấu tiếng Việt), màu đỏ thương hiệu dùng điểm xuyết.

Gồm:
* Đầu trang: logo, thời tiết (chữ tĩnh, tự sửa), ngày tháng tiếng Việt tự động, menu chuyên mục (chuyên mục cha có con thành mega menu kèm 3 bài mới nhất), dải "Thị trường".
* Trang chủ 3 kiểu, trang bài viết 3 kiểu, trang chuyên mục, tìm kiếm, 404, trang thường.
* Chân trang nhiều cột.

Dùng tốt nhất cùng plugin Wriai Toolkit (schema, liên hệ nổi), nhưng không bắt buộc.

== Đổi kiểu trang chủ ==

Mặc định ("Báo điện tử", bám mẫu thiết kế): Cài đặt → Đọc → "Trang chủ" là một trang tĩnh. Muốn kiểu khác: mở trang đó trong trình soạn thảo, ở cột phải chọn Template:
* "Trang chủ: Tạp chí ảnh": ảnh tiêu điểm lớn phủ chữ, lưới thẻ ảnh, không có cột phải.
* "Trang chủ: Bảng tin 3 cột": cột trái "Mới cập nhật" theo thời gian, cột giữa tin chính, cột phải Góc nhìn, Xem nhiều, giá vàng.
Bỏ chọn template (để "Mặc định") thì quay về kiểu Báo điện tử.

== Đổi kiểu bài viết ==

Mở bài viết, ở cột phải chọn Template:
* Mặc định: có cột phải (quảng cáo, Xem nhiều, cùng chuyên mục, bảng giá).
* "Bài viết: Ảnh lớn toàn chiều rộng": tiêu đề và sapo căn giữa, ảnh rộng đầu bài, nội dung một cột.
* "Bài viết: Đọc tập trung": cột hẹp, chữ có chân, ít thành phần phụ.
Mọi kiểu đều có: đường dẫn chuyên mục, sapo đậm (lấy từ phần Tóm tắt của bài), ảnh có chú thích (chú thích của ảnh đại diện lấy trong Thư viện media), trích dẫn nổi bật, khung "Đọc thêm" tự chèn sau đoạn thứ 3 của bài dài, chia sẻ, thẻ, hộp tác giả, tin liên quan, bình luận.

== Khối động (slot) ==

Các khối tự lấy bài là khối Nhóm có class dạng wns-slot--<tên>. Kéo khối đi chỗ khác hoặc đổi tham số bằng "Nâng cao → CSS class":
* Các khối dưới đây là block "Khối dữ liệu theme" (wriai-news/slot): trong Site Editor hiện xem trước thật, chọn loại khối ở cột phải. Tham số nhập ở Nâng cao → CSS class.
* wns-slot--lead (thêm wns-layout--stack để tin lớn xếp dọc): cụm tin chính, lấy bài được ghim (sticky), thiếu thì lấy bài mới nhất.
* wns-slot--latest wns-n--5: tin mới dạng ngang.
* wns-slot--cats wns-cats--thoi-su+kinh-doanh+doi-song: khối chuyên mục. Thêm wns-layout--row (ảnh trái), wns-more--N (số tin con).
* wns-slot--photogrid wns-cat--du-lich wns-n--4: lưới ảnh một chuyên mục.
* wns-slot--cards wns-cat--<slug> wns-n--4 wns-cols--4 (wns-sapo--1, wns-style--opinion): lưới thẻ.
* wns-slot--opinion: ô "Góc nhìn" (chuyên mục goc-nhin, đổi bằng wns-cat--<slug>).
* wns-slot--mostread: "Xem nhiều". Xếp theo meta bài wriai_views (plugin đếm lượt xem ghi vào, đổi tên meta bằng filter wriai_news_views_meta_key), chưa có thì xếp theo số bình luận rồi ngày.
* wns-slot--video: khối Video nền tối, lấy các bài có định dạng bài viết (Post format) là Video. Thời lượng trên ảnh lấy từ meta wriai_video_duration (ví dụ 08:42). Ẩn khi chưa có bài video.
* wns-slot--ad: ô quảng cáo 300x250. Tạo pattern đồng bộ (Giao diện → Trình chỉnh sửa → Patterns) có slug "quang-cao-300x250" để thay ô giữ chỗ bằng banner thật.

== Số liệu thị trường, giá vàng, thời tiết (số liệu minh hoạ) ==

Các số trong dải "Thị trường" (đầu trang) và bảng "Giá vàng, ngoại tệ" (cột phải) là pattern tĩnh, nhập tay, và là SỐ LIỆU MINH HOẠ, không phải giá thật.
* Sửa dải thị trường: Giao diện → Trình chỉnh sửa → Patterns → "Dải thị trường" (mũi tên tăng/giảm đổi bằng cách gõ ▲ hoặc ▼).
* Sửa bảng giá: pattern "Bảng giá vàng, ngoại tệ".
* Thời tiết: đoạn chữ "TP. Hồ Chí Minh · 31°C · Nhiều mây" trong mẫu Header, sửa trực tiếp.
Muốn số liệu thật, thay các pattern này bằng khối HTML nhúng widget của nhà cung cấp dữ liệu.

== Menu ==

Menu chính tự dựng từ chuyên mục: chuyên mục cha có chuyên mục con thành mega menu. Trong Site Editor có thể thay bằng menu tự làm: thêm class "wns-mega" cho mục có menu con bất kỳ để hiện dạng bảng rộng.

== Form nhận bản tin ==

Pattern "Nhận bản tin sáng" (cột phải trang chủ kiểu 1, kiểu 3, cột phải bài viết, cuối trang chủ kiểu 2) gửi qua plugin Wriai Toolkit. Danh sách người đăng ký xem ở Wriai → Người đăng ký trong trang quản trị (có xuất CSV). Cần bật plugin Wriai Toolkit 0.3.0 trở lên. Sửa chữ, đổi tên form (ô ẩn "source") trong Site Editor.

== Pattern trong bài ==

"Hộp điểm chính" và "Trích dẫn nổi bật" (nhóm Wriai News: trong bài viết).

== Nạp nội dung mẫu ==

Chạy tools/demo-news.php trong WordPress đã tải (Playground: tools/blueprint-news.json). Nội dung mẫu là bài minh hoạ, không phải tin thật.

== Copyright ==

Wriai News WordPress Theme, (C) 2026 Wriai.
Wriai News is distributed under the terms of the GNU GPL v2 or later.

= Fonts =

Merriweather, (C) 2024 The Merriweather Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/merriweather/OFL.txt

Inter, (C) 2016 The Inter Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/inter/OFL.txt

= Images =

Logo trong assets/images do Wriai tạo, phát hành theo GPL v2 or later.
screenshot.png dùng ảnh từ Pexels, Pixabay, Unsplash (giấy phép miễn phí của từng trang).

== Changelog ==

= 0.1.1 =
* Khối dữ liệu thành block động riêng, có xem trước trong Site Editor (không còn ô trống).
* Sửa markup pattern (bảng giá, dải thị trường) cho khớp block lõi.
* Thêm form "Nhận bản tin sáng" nối với Wriai → Người đăng ký.
* Tiêu đề trang Video tiếng Việt.

= 0.1.0 =
* Bản đầu tiên.
