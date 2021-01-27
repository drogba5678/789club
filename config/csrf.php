<?php

require_once "func.php";
$ip = getIpAdress();
$t = strtotime('now');

$redis = connectRedis();

$csrf = crypt("CSRF::" . $ip, '789');

// check cache
$obj = json_decode($redis->get($csrf));

if ($obj == null) {
	$obj = new \stdClass;
	$obj->submitted = 0;
	$obj->logged = false;
}

$obj->t = $t;
$obj->ip = $ip;
$obj->csrf = $csrf;

$redis->set($obj->csrf, json_encode($obj));
// $redis->expire($obj->csrf, 1800);

?>