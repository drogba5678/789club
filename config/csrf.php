<?php

require_once "func.php";
$ip = getIpAdress();
$t = strtotime('now');

$redis = connectRedis();

$csrf = md5("CSRF::" . $ip . '::789');

// check cache
$cachedData = $redis->get($csrf);
$obj = $cachedData ? json_decode($cachedData) : null;

if ($obj == null) {
	$obj = new \stdClass;
	$obj->submitted = 0;
	$obj->logged = false;
	$obj->t = $t;
}

$obj->ip = $ip;
$obj->csrf = $csrf;

$redis->set($obj->csrf, json_encode($obj));

if (!isset($obj->t) || $t - $obj->t > 1800)
	$redis->expire($obj->csrf, 1800);
else
	$redis->expire($obj->csrf, 1800 -  ($t - $obj->t));

?>