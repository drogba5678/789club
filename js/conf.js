"use strict";

var iv = CryptoJS.enc.Utf8.parse("1234567890123412");//16 bits
var key = CryptoJS.enc.Utf8.parse('URnHkG8qnGetwct9');//16 bits
var conf = $('meta[name="conf-site-verification"]').attr('content');

conf = JSON.parse(CryptoJS.AES.decrypt(conf,key,{iv:iv,padding:CryptoJS.pad.ZeroPadding}).toString(CryptoJS.enc.Utf8));