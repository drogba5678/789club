<script>
	var v = '4.2.3';
</script>
<script src="/build/app.min.js?v=4.1.4"></script>
<script async src="/build/lc.min.js"></script>
<?php if (count($fbPixels) > 0) { ?>
	<!-- Facebook Pixel Code -->
	<script>
		! function (f, b, e, v, n, t, s) {
			if (f.fbq) return;
			n = f.fbq = function () {
				n.callMethod ?
					n.callMethod.apply(n, arguments) : n.queue.push(arguments)
			};
			if (!f._fbq) f._fbq = n;
			n.push = n;
			n.loaded = !0;
			n.version = '2.0';
			n.queue = [];
			t = b.createElement(e);
			t.async = !0;
			t.src = v;
			s = b.getElementsByTagName(e)[0];
			s.parentNode.insertBefore(t, s)
		}(window, document, 'script',
			'https://connect.facebook.net/en_US/fbevents.js');
		<?php foreach ($fbPixels as $val) { ?>
			fbq('init', '<?php echo $val; ?>');
		<?php } ?>
		fbq('track', 'PageView');
	</script>
	<noscript>
		<?php foreach ($fbPixels as $val) { ?>
			<img height="1" width="1" style="display:none"
				src="https://www.facebook.com/tr?id=<?php echo $val; ?>&ev=PageView&noscript=1" />
		<?php } ?>
	</noscript>
	<!-- End Facebook Pixel Code -->
<?php } ?>
<noscript>
	<a href="https://www.livechatinc.com/chat-with/14834220/" rel="nofollow">Chat with us</a>,
	powered by <a href="https://www.livechatinc.com/?welcome" rel="noopener nofollow" target="_blank">LiveChat</a>
</noscript>