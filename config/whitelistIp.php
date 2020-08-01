<?php
  require_once "../config/func.php";
  $ipAddress = getIpAdress();

  if (in_array(geoip_country_code_by_name($ipAddress), ['KH', 'LA'])) {

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, "https://toki88.club/api/whitelist-ips.html");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 1500);;

    $whitelistIp = json_decode(curl_exec($curl));
    curl_close($curl);

    if (!in_array($ipAddress, $whitelistIp)) {
      header("HTTP/1.0 404 Not Found.");die;
    }
  }
?>