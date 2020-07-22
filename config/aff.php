<?php
	$affId = "789";
	$GTM = "5GNDBCH";
	$fbPixels = [];

	switch ($_SERVER['HTTP_HOST']) {
	    case 'tai789.net':
	    case 'tai789.top':
	    case 'tai789.vip':
	      $GTM = 'WL34Q6T';
	      $affId = "KUN";
	    break;

	    case 'tai789.online':
	    case 'tai789.life':
	    	$affId = "789_FB_MU";
	      $fbPixels[] = 617349588990343;
	      $fbPixels[] = 2595646404036634;
	      $fbPixels[] = 698916927519505;
	    break;

	    case 'tai789.site':
	    case 'tai789.store':
	    	$affId = "789_GG_CB";
	    break;

	    case 'play789.fun':
	    case 'play789.site':
	    	$affId = "789_FB_CB";
	    	$fbPixels[] = 219474025810952;
	      	$fbPixels[] = 599777170726272;
	      	$fbPixels[] = 609133626374886;
	      	$fbPixels[] = 541660273170991;
	      	$fbPixels[] = 244666790286815;
	    break;
    }
	
	if (isset($_GET['a']))
	    $affId = $_GET['a'];

?>