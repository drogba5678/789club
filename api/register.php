<?php

session_start();
require_once "../config/func.php";

$res = new \stdClass();

// check if is empty $_POST
if (!isMethod('POST') || !isAjax()) {
	$res->code = 400;
	$res->message = "Invalid method."; 

	echo json_encode($res); exit(1);
}
// check csrf
$redis = connectRedis();
$ip = getIpAdress();
$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

if ($csrf == null) {
	$res->code = "403";
	$res->message = "Truy cập bị từ chối.";

	echo json_encode($res);
	die;
}

// verify csrf token
$obj = json_decode($redis->get($csrf));

if ($obj->ip != $ip || $obj->csrf != $csrf) {
	$res->code = "403";
	$res->message = "Truy cập bị từ chối.";

	echo json_encode($res);
	die;
}

if ($obj->submitted > 3) {
	$res->code = "403";
	$res->message = "Bạn đã đăng ký nhiều tài khoản. Đợi 30 phút sau mới có thể tiếp tục.";

	echo json_encode($res);
	die;
}
// validate
if (!$_POST['username'] || str_replace(' ', '',$_POST['username']) == '' || !$_POST['password'] || !$_POST['repeat_pwd'] || $_POST['password'] != $_POST['repeat_pwd']) {
	$res->code = 400;
	$res->message = "Bad Request."; 

	echo json_encode($res); exit(1);
}

// validate captcha
if (!$_POST['captcha'] || $_POST['captcha'] == '' || strtolower($_POST['captcha']) !== strtolower($_SESSION['captcha'])) {
 $res->code = 400;
 $res->message = "Captcha Invalid."; 

 echo json_encode($res); exit(1);
}


$conf = include_once("../config/config.php");

$params = [
	"displayName" => "",
	"command" => $conf['commandReg'],
	"platformId" => 4,
	"deviceId" => "",
	"brand" => $conf['brand'],
	"ip" => getIpAdress(),
	"alsoLogin" => false,
	"bundle" => "bundle"
];

$params = array_merge($params, $_POST);
$params['hash'] = md5($params['username'] . $params['password'] . $params['platformId'] . $params['os'] . $conf['SecretKey']);

$res = callAPI($conf['apiUrl'], 'POST', [], $params);
$res->key = $conf['cryptSecrectKey'];

if ($res->status == 200 && $res->code == 0) {
	$obj->submitted++;
	$redis->set($csrf, json_encode($obj));
	$redis->expire($csrf, 1800);
	// remove captcha
	session_destroy();
}

echo json_encode($res); exit(1);