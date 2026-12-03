/* Chia sẻ bài viết: chép link, Zalo (bảng chia sẻ của điện thoại hoặc chép link rồi mở Zalo Web). */
document.addEventListener('click', function (e) {
	var b = e.target.closest('[data-wns-share]');
	if (!b) { return; }
	var box = b.closest('.wns-share');
	var url = box.getAttribute('data-url');
	var title = box.getAttribute('data-title');
	var kind = b.getAttribute('data-wns-share');
	var msg = box.querySelector('.wns-share-msg');
	function say(t) {
		if (msg) { msg.textContent = t; setTimeout(function () { msg.textContent = ''; }, 4000); }
	}
	function copy() {
		return navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject();
	}
	if (kind === 'copy') {
		e.preventDefault();
		copy().then(function () { say(box.getAttribute('data-copied')); });
	} else if (kind === 'zalo') {
		e.preventDefault();
		if (navigator.share) {
			navigator.share({ title: title, url: url }).catch(function () {});
		} else {
			copy().then(function () { say(box.getAttribute('data-zalo')); }).finally(function () { window.open('https://chat.zalo.me/', '_blank', 'noopener'); });
		}
	}
});
