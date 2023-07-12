<?php
  require_once "../config/func.php";

  function ipCIDRCheck ($IP, Array $whitelistIp) {
    foreach($whitelistIp as $CIDR) {
      $tmp = explode("/", $CIDR);
      $mask = null;

      if (count($tmp) == 2)
        list ($net, $mask) = $tmp;

      if ($mask != null) {
        $ip_net = ip2long ($net);
        $ip_mask = ~((1 << (32 - $mask)) - 1);

        $ip_ip = ip2long ($IP);

        $ip_ip_net = $ip_ip & $ip_mask;

        if($ip_ip_net == $ip_net)
          return true;
      }

      if ($mask == null && $IP == $CIDR)
        return true;
    }

    return false;
  }

  $ipAddress = getIpAdress();

  if (in_array(geoip_country_code_by_name($ipAddress), ['PH','AE'])) {

    // $curl = curl_init();
    // curl_setopt($curl, CURLOPT_URL, "https://toki88.club/api/whitelist-ips.html");
    // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($curl, CURLOPT_TIMEOUT, 1500);;

    // $whitelistIp = json_decode(curl_exec($curl), true);
    // curl_close($curl);

    // if (!in_array($ipAddress, $whitelistIp) && ipCIDRCheck($ipAddress, $whitelistIp) == false) {
    //   header("HTTP/1.0 404 Not Found.");die;
    // }
    header("HTTP/1.0 404 Not Found.");die;
  }
?>