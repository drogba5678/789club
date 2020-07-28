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
if (!$_POST['username'] || str_replace(' ', '',$_POST['username']) == '' || !$_POST['password']) {
	$res->code = 400;
	$res->message = "Bad Request."; 

	echo json_encode($res); exit(1);
}


$conf = include_once("../config/config.php");

$params = [
	"command" => $conf['commandLogin'],
	"platformId" => 4,
	"deviceId" => "",
	"brand" => $conf['brand'],
	"ip" => getIpAdress()
];

$params = array_merge($params, $_POST);
$params['hash'] = md5($params['username'] . $params['password'] . $params['platformId'] . $conf['SecretKey']);

$res = callAPI($conf['apiUrl'], 'POST', [], $params);
$res->key = $conf['cryptSecrectKey'];

echo json_encode($res); exit(1);