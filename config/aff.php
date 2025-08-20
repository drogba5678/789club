<?php
$affId = "789";
$GTM = "5GNDBCH";
$fbPixels = []; // Facebook Pixel ID - empty array instead of null
$showCanonical = true;
$fbmeta = null;
$domaindl = '';
$webgame = $conf['wg'];
$verImg = '16.0.6';
$textfishing1 = '<img class="linkchtext-icon-top" src="images/icon-protect.png?v=' . $verImg . '" />
				<a class="unlink-decoration">789.club</a> - Tên miền Chính Hãng duy nhất';

$textfishing2 = '<img class="linkchtext-icon-top" src="images/icon-protect.png?v=' . $verImg . '" />
				<a class="unlink-decoration">789.club</a> - Tên miền Chính Hãng duy nhất';

$textfishing3 = '<img class="linkchtext-icon" src="images/icon-rings.png?v=' . $verImg . '" />
				Cẩn trọng với trang giả mạo</br>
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
$nameapp = 'CandyyRun';
$linktrangdem = '';
switch ($_SERVER['HTTP_HOST']) {
	
}

if (isset($_GET['a']))
	$affId = strip_tags(preg_replace('/[^A-Za-z0-9\_-]/', '', $_GET['a']));
?>