<?php
$affId = "789";
$GTM = "5GNDBCH";
$fbPixels = [];
$showCanonical = true;
$fbmeta = null;
$domaindl = 'https://emgaimua.vip/android.html';
$webgame = $conf['wg'];
$verImg = '15.0.5';
switch ($_SERVER['HTTP_HOST']) {
	case '789club.tv':
		$affId = "d1978c03c2773fe2113750c3bf2585e6";
		break;
}

if (isset($_GET['a']))
	$affId = preg_replace('/[^A-Za-z0-9\-]/', '', $_GET['a']);

?>