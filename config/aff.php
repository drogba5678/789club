<?php
$affId = "789";
$GTM = "5GNDBCH";
$fbPixels = [];
$showCanonical = true;
$fbmeta = null;
$domaindl = 'https://emgaimua.vip/android.html';
$webgame = $conf['wg'];
$verImg = '16.0.2';
$textfishing1 = '<img class="linkchtext-icon-top" src="images/icon-protect.png?v=' . $verImg . '" />
				<a class="unlink-decoration">789.club</a> - Tên miền Chính Hãng duy nhất';

$textfishing2 = '<img class="linkchtext-icon-top" src="images/icon-protect.png?v=' . $verImg . '" />
				<a class="unlink-decoration">789.club</a> - Tên miền Chính Hãng duy nhất';

$textfishing3 = '<img class="linkchtext-icon" src="images/icon-rings.png?v=' . $verImg . '" />
				Cần trọng với trang giả mạo</br>
				Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>';

$textfishing4 = 'Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game';

$textfishing5 = '<img class="linkchtext-icon" src="images/icon-rings.png?v=' . $verImg . '" />
                Cẩn trọng với trang giả mạo </br>
                Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>';

$textfishing6 = 'Bản cài đặt đang được nâng cấp và sẽ sớm khả dụng.';

$textfishing7 = '<p>Game trên App Store đang nâng cấp, vui lòng tải file .ipa</p>
                <img src="images/icon-info.png?v=' . $verImg . '" alt="" width="22"> <a href="#huongdan">Hướng dẫn tải ipa</a>';

$textfishing8 = '<p>Game trên CH Play đang nâng cấp, vui lòng tải file .apk</p>
                <img src="images/icon-info.png?v=' . $verImg . '" alt="" width="22"> <a href="#huongdan">Hướng dẫn tải apk</a>';
$textfishing9 = 'Tải app để có trải nghiệm tốt nhất.<br/>Tên app đã được thay đổi để tránh kiểm duyệt';
$nameapp = 'Hospital Rush Bed Runner';
$linktrangdem = 'https://conginuadau.vip';
switch ($_SERVER['HTTP_HOST']) {
	case '789club.tv':
		$affId = "d1978c03c2773fe2113750c3bf2585e6";
		break;
	case 'lp.tai789.lat':
	case '789club.sx':
		$textfishing1 = '<a class="unlink-decoration">789.club</a> đã chuyển qua tên miền <a class="text-after unlink-decoration">789club.sx</a>';
		$textfishing2 = '<a class="unlink-decoration">789.club</a> đã chuyển qua tên miền <a class="text-after unlink-decoration">789club.sx</a>';
		$textfishing3 = 'Truy cập <a class="unlink-decoration">789.club</a> để kiểm tra tên miền <a class="text-after unlink-decoration">789club.sx</a>';
		$textfishing4 = 'Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game';
		$textfishing5 = 'Truy cập <a class="unlink-decoration">789.club</a> để kiểm tra tên miền <a class="text-after unlink-decoration">789club.sx</a>';
		break;
	case 'lp.tai789.asia':
	case '789club.top':
		$textfishing1 = '<a class="text-after unlink-decoration">789club.top</a> là tên miền mới nhất của
						<a class="unlink-decoration">789.club</a>';
		$textfishing2 = '<a class="text-after unlink-decoration">789club.top</a> là tên miền mới nhất của
						<a class="unlink-decoration">789.club</a>';
		$textfishing3 = 'Để tránh bị giả mạo và chơi game an toàn</br>
						Xin lưu ý quý khách chỉ truy cập tên miền <a class="unlink-decoration">789club.top</a>';
		$textfishing4 = 'Quý khách truy cập link <a class="unlink-decoration">789club.top</a> để tải game';
		$textfishing5 = 'Để tránh bị giả mạo và chơi game an toàn</br>
						Xin lưu ý quý khách chỉ truy cập tên miền <a class="unlink-decoration">789club.top</a>';
		break;
}

if (isset($_GET['a']))
	$affId = strip_tags(preg_replace('/[^A-Za-z0-9\_-]/', '', $_GET['a']));
?>