<?php

require_once "../config/func.php";

$res = new \stdClass();

// check if is empty $_POST
if (!isMethod('POST') || !isAjax()) {
	$res->code = 400;
	$res->message = "Invalid method."; 

	echo json_encode($res); exit(1);
}

// validate
if (!$_POST['username'] || str_replace(' ', '',$_POST['username']) == '' || !$_POST['password'] || !$_POST['repeat_pwd'] || $_POST['password'] != $_POST['repeat_pwd']) {
	$res->code = 400;
	$res->message = "Bad Request."; 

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

echo json_encode($res); exit(1);