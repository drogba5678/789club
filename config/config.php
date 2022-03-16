<?php
$conf = json_decode(file_get_contents("/home/webapp/conf-domain/conf.json"), true);
return [
  "apiUrl" => "https://api.". ($conf['api'] ?? "xeui.live") ."/id/res",
  "commandReg" => "registerLPHash",
  "commandLogin" => "loginLPHash",
  "SecretKey" => 'domaytimduocday',
  "brand" => '789.club',
  "cryptSecrectKey" => 'VQsiX22le789BE2n1ghDEGj',
  "FB_APP_ID" => "568897003695546",
  "urlWebGame" => "https://web.789.club"
];
