<?php
// Use local config file for development
$configPath = __DIR__ . "/conf.json";
if (file_exists($configPath)) {
    $conf = json_decode(file_get_contents($configPath), true);
} else {
    // Fallback configuration
    $conf = [
        "api" => "xeui.live",
        "wg" => "play.789.club"
    ];
}
return [
  "apiUrl" => "https://api.". ($conf['api'] ?? "xeui.live") ."/id/res",
  "commandReg" => "registerLPHash",
  "commandLogin" => "loginLPHash",
  "SecretKey" => 'LEJ0bqH01KSB3RrKHvhHhPcSVBPxMQ4D',
  "brand" => '789.club',
  "cryptSecrectKey" => 'VQsiX22le789BE2n1ghDEGj',
  "FB_APP_ID" => "568897003695546",
  "urlWebGame" => "play.789.club"
];
