<?php

session_start();

function generateRandomString($length = 10) {
    return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
}

$_SESSION['captcha'] = generateRandomString(6);

$image = new \Imagick();
$draw = new \ImagickDraw();
$pixel = new \ImagickPixel( '#ffd3f8' );

/* New image */
$image->newImage(150, 50, $pixel);

/* Black text */
$draw->setFillColor('#22045d');

/* Font properties */
$draw->setFont('./Inter-ExtraBold.ttf');
$draw->setFontSize( 30 );

/* Create text */
$image->annotateImage($draw, 10, 35, 0, $_SESSION['captcha']);

/* Give image a format */
$image->setImageFormat('png');

/* Output the image with headers */
header('Content-type: image/png');
echo $image;