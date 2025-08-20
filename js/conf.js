"use strict";

var iv = CryptoJS.enc.Utf8.parse("1234567890123412");//16 bits
var key = CryptoJS.enc.Utf8.parse('URnHkG8qnGetwct9');//16 bits
var conf = $('meta[name="conf-site-verification"]').attr('content');

// Ensure conf is a global variable with error handling
try {
    // The PHP encrypt function uses openssl_encrypt with OPENSSL_RAW_DATA and base64_encode
    // So we need to decode base64 first, then decrypt with the correct parameters
    var decrypted = CryptoJS.AES.decrypt(conf, key, {
        iv: iv, 
        mode: CryptoJS.mode.CBC,
        padding: CryptoJS.pad.Pkcs7
    }).toString(CryptoJS.enc.Utf8);
    
    // Clean up any null bytes or extra characters
    decrypted = decrypted.replace(/\0+$/, '');
    decrypted = decrypted.trim();
    
    window.conf = JSON.parse(decrypted);
} catch (error) {
    // Fallback configuration
    window.conf = {
        "api": "xeui.live",
        "wg": "play.789.club",
        "logip": "xeui.live",
        "dl": "789.club",
        "dl2": "789.club"
    };
}