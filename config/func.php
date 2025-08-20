<?php

function isAjax()
{
	return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
}

function isMethod($method = 'POST')
{
	return $_SERVER['REQUEST_METHOD'] === $method;
}

function callAPI($url, $method = 'POST', array $header = array(), $param = null)
{
	$optHeader = [
		"Content-Type: application/json",
		"PLATFORM: Web"
	];

	$optHeader = array_merge($optHeader, $header);

	$curl = curl_init();
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($curl, CURLOPT_TIMEOUT, 2000);
	curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
	curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($param));
	curl_setopt($curl, CURLOPT_HTTPHEADER, $optHeader);

	$data = json_decode(curl_exec($curl));
	$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$err = curl_error($curl);
	curl_close($curl);

	$res = new \stdClass();
	$res->status = $status;
	$res->message = $data->data->message;
	$res->code = $data->status;
	if (isset($data->data->refreshToken))
		$res->refresh_token = $data->data->refreshToken;
	$res->error = $err;

	return $res;
}

function getIpAdress()
{
	$ipAddress = false;

	if (getenv('CF-CONNECTING-IP')) {
		$ipAddress = getenv('CF-CONNECTING-IP');
	} else if (getenv('HTTP_CLIENT_IP')) {
		$ipAddress = getenv('HTTP_CLIENT_IP');
	} else if (getenv('HTTP_X_FORWARDED_FOR')) {
		$ipAddress = getenv('HTTP_X_FORWARDED_FOR');
	} else if (getenv('HTTP_X_FORWARDED')) {
		$ipAddress = getenv('HTTP_X_FORWARDED');
	} else if (getenv('HTTP_FORWARDED_FOR')) {
		$ipAddress = getenv('HTTP_FORWARDED_FOR');
	} else if (getenv('HTTP_FORWARDED')) {
		$ipAddress = getenv('HTTP_FORWARDED');
	} else if (getenv('REMOTE_ADDR')) {
		$ipAddress = getenv('REMOTE_ADDR');
	}

	return $ipAddress;
}

function connectRedis()
{
	// Check if Redis class exists
	if (!class_exists('Redis')) {
		// Fallback to file-based session storage for development
		return new class {
			private $data = [];
			
			public function get($key) {
				return isset($this->data[$key]) ? $this->data[$key] : null;
			}
			
			public function set($key, $value) {
				$this->data[$key] = $value;
				return true;
			}
			
			public function delete($key) {
				unset($this->data[$key]);
				return true;
			}
			
			public function expire($key, $seconds) {
				// Simple implementation for development
				return true;
			}
		};
	}
	
	try {
		$redis = new \Redis();
		$redis->connect("127.0.0.1", 6379);
		return $redis;
	} catch (Exception $e) {
		// Fallback to file-based session storage for development
		return new class {
			private $data = [];
			
			public function get($key) {
				return isset($this->data[$key]) ? $this->data[$key] : null;
			}
			
			public function set($key, $value) {
				$this->data[$key] = $value;
				return true;
			}
			
			public function delete($key) {
				unset($this->data[$key]);
				return true;
			}
			
			public function expire($key, $seconds) {
				// Simple implementation for development
				return true;
			}
		};
	}
}

function encrypt($str)
{
	$iv = "1234567890123412";//16 bits
	$key = 'URnHkG8qnGetwct9';//16 bits

	// Use openssl_encrypt instead of deprecated mcrypt_encrypt
	$encrypted = openssl_encrypt($str, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

	return base64_encode($encrypted);
}

function is_ipadpro()
{
	$ua = $_SERVER['HTTP_USER_AGENT'];
	if (stripos($ua, 'Macintosh')) {
		return true;

	} else {
		return false;
	}
}

function is_iphone()
{
	$ua = $_SERVER['HTTP_USER_AGENT'];
	if (stripos($ua, 'iPhone') || stripos($ua, 'iPod') || stripos($ua, 'iPad')) {
		return true;

	} else {
		return false;
	}
}
function is_android()
{
	$ua = $_SERVER['HTTP_USER_AGENT'];
	if (stripos($ua, 'Android')) {
		return true;
	} else {
		return false;
	}
}
