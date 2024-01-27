<?php
	$affId = "789";
	$GTM = "5GNDBCH";
	$fbPixels = [];
	$showCanonical = true;
	$fbmeta = null;
	$domaindl = 'https://camau.vip/android.html';
	$webgame = $conf['wg'];
	switch ($_SERVER['HTTP_HOST']) {
		case 'tai789.top':
		case 'tai789.vip':
		case 'tai.choi789.info':
		case 'ad.choi789.info':
		case 'ios.choi789.info':
		case 'qc.choi789.info':
		case 'web.choi789.info':
		case 'ae.choi789.info':
		case 'pro.choi789.info':
		case 'go.choi789.info':
		case 'game.choi789.info':
		case 'win.choi789.info':
		case 'ac.choi789.info':
		case 'av.choi789.info':
		case 'as.choi789.info':
		case 'ag.choi789.info':
		case 'ah.choi789.info':
		case 'web.club789.uk':
		case 'web.tai789.cc':
		case 'co.789vip.vin':
		case 'web.code789.live':
		case 'web.789mobi.us':
		case 'ads.789mobi.us':
		case 'vao.789mobi.us':
		case 'web.789mobi.biz':
		case 'lp.789mobi.biz':
		case 'ads.789mobi.biz':
		case 'vao.789mobi.biz':
		case 'web.789mobi.me':
		case 'ads.789mobi.me':
		case 'vao.789mobi.me':
		case '789mobi.org':
		case '789mobi.co':
		case 'web.789mobi.co':
		case 'ads.789mobi.org':
		case 'vao.789mobi.org':
		case 'taigame789.us':
		$GTM = 'WL34Q6T';
		$affId = "KUN";
		break;
	
		case 'lp.789mobi.us':
			$GTM = 'WL34Q6T';
			$affId = "KUN";
			$fbPixels[] = 368365618177931;
			break;
		case 'lp.789mobi.me':
			$GTM = 'WL34Q6T';
			$affId = "KUN";
			$fbPixels[] = 368365618177931;
			break;
		case '789mobi.biz':
			$GTM = 'WL34Q6T';
			$affId = "KUN";
			$fbPixels[] = 248000310627881;
			$fbmeta = 'cw8anmsnujqjcpx69vptvqdskxy1ci';
			break;
		case '789mobi.us':
			$GTM = 'WL34Q6T';
			$affId = "KUN";
			$fbPixels[] = 248000310627881;
			$fbmeta = '6akr7atec7xtg27yozj86e567w0ij0';
			break;
		case '789vn.club':
			$GTM = 'WL34Q6T';
			$affId = "KUN";
			$fbmeta = '3szgjwyluqbktiqkqhwv462zt6ra0p';
			break;
		case '789mobi.me':
		      $GTM = 'WL34Q6T';
		      $affId = "KUN";
		      $fbmeta = '50g5jcwbz9u9qnok7ot4yi306zu53y';
		      $fbPixels[] = 6988051951220190;
		      break;
		case '789mobi.pro':
		      $GTM = 'WL34Q6T';
		      $affId = "KUN";
		      $fbmeta = '3a11e6ur2yjjchppp5aaqyb3u8dd30';
		      break;

		case 'tai789.online':
		case 'tai789.life':
		case 'play789.store':
			$affId = "789_FB_MU";
			$fbPixels[] = 617349588990343;
			$fbPixels[] = 2595646404036634;
			$fbPixels[] = 698916927519505;
			$fbPixels[] = 342968576759052;
	    		break;

		case 'code789.live':
			$affId = "789_FB_MU";
			$fbPixels[] = 407024213659207;
			$fbPixels[] = 809325073247006;
			break;

		case 'tai789.site':
		case 'tai789.store':
			$affId = "789_GG_CB";
			break;

		case 'play789.fun':
		case 'play789.site':
			$affId = "789_FB_CB";
			$fbPixels[] = 572640726737554;
			$fbPixels[] = 609133626374886;
			$fbPixels[] = 541660273170991;
			$fbPixels[] = 2767509026813180;
			$fbPixels[] = 614156855969898;
			break;

		case 'qc.danh789.com':
			$GTM = "PCPWZZ7";
			break;
		case 'qc.789.moi':
			$showCanonical = false;
			break;
		case 'tai789.net':
		case 'tai789.cc':
			$affId = "789_seo_cheng2";
			$GTM = 'WL34Q6T';
			break;
    }
	
	if (isset($_GET['a']))
	    $affId = $_GET['a'];

?>
