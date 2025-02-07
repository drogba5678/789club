<?php
$affId = "789";
$GTM = "5GNDBCH";
$fbPixels = [];
$showCanonical = true;
$fbmeta = null;
$domaindl = 'https://emgaimua.vip/android.html';
$webgame = $conf['wg'];
$verImg = '15.0.6';
$textfishing1 = `<img class="linkchtext-icon-top" src="images/icon-protect.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                 <a class="unlink-decoration">789.club</a> - Tên miền Chính Hãng duy nhất`;

$textfishing2 = '<span class="text_uppercase">SUN.WIN</span> là thương hiệu nổi tiếng nhất<br/>nên thường xuyên bị giả mạo.';
$textfishing3 = 'Quý khách lưu ý: chỉ tải app và chơi game trực tiếp tại <span class="text_uppercase">SUN.WIN</span><br/>Mọi đường link khác đều là giả mạo giả mạo <img class="max-36" src="images/icon-x.png" alt="giả mạo sunwin">';
$textfishing4 = 'Truy cập duy nhất link <span>Sun.Win</span> <img class="max-13" src="images/icon-check.png?v='.$verImg.'" alt=""> để tải game.';
$textfishing5 = 'Quý khách lưu ý: chỉ tải app và chơi game trực tiếp tại <span class="text_uppercase">SUN.WIN</span><br />Mọi đường link khác đều là giả mạo <img class="max-36" src="images/icon-x.png?v='.$verImg.'" alt="giả mạo sunwin">';
$textfishing6 = 'Bản cài đặt đang được nâng cấp và sẽ sớm khả dụng.';
$textfishing7 = 'Game trên App Store đang nâng cấp, vui lòng tải file .ipa<br/><img src="images/icon-info.png" alt="" width="22"> <a href="#huongdan">Huớng dẫn tải ipa</a>';
$textfishing8 = 'Game trên CH Play đang nâng cấp, vui lòng tải file .apk<br/><img src="images/icon-info.png" alt="" width="22"> <a href="#huongdan">Huớng dẫn tải apk</a>';

switch ($_SERVER['HTTP_HOST']) {
	case '789club.tv':
		$affId = "d1978c03c2773fe2113750c3bf2585e6";
		break;
}

if (isset($_GET['a']))
	$affId = preg_replace('/[^A-Za-z0-9\-]/', '', $_GET['a']);

?>