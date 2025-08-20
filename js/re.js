var affId = $('meta[name="affId"]').attr('content');
var userAgent = navigator.userAgent || navigator.vendor || window.opera;
var urlParams = new URLSearchParams(window.location.search);
var openCHplay = false, ipv4Res = false, ipv6Res = false;
var query_string = "affId=" + affId;

var checkResp = function() {
  if (ipv6Res && ipv4Res && !openCHplay) {
    openCHplay = true;

    if (/android/i.test(userAgent) && isCHPlay) {
      $('body').hide();
      window.location.href = "https://"+ conf.dl +"/android.html?t=" + Date.parse(new Date);
    }

    if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream && isAppStore) {
      window.location.href = "https://"+ conf.dl +"/caidat.php?t=" + Date.parse(new Date);
    }
  }

  setTimeout(function() {
    checkResp();
  }, 10);
}

// var logIps = function() {
//   // Skip external API calls on localhost
//   if (window.location.hostname === 'localhost') {
//     ipv4Res = true;
//     ipv6Res = true;
//     return;
//   }

//   // log ip
//   $.ajax({
//     type: "GET",
//     url: "https://ipa4."+ conf.logip +"/ca/res?command=storeClientIP&" + query_string,
//     dataType: 'json',
//     success: function(result){
//       ipv4Res = true;
//     },
//     error: function(){
//       ipv4Res = true;
//     }
//   });

//   // log ipv6
//   $.ajax({
//     type: "GET",
//     url: "https://ipa6."+ conf.logip +"/ca/res?command=storeClientIP&" + query_string,
//     dataType: 'json',
//     success: function(result){
//       ipv6Res = true;
//     },
//     error: function(){
//       ipv6Res = true;
//     }
//   });
// };

var logIps = function() {
  // Skip external API calls on localhost
  if (window.location.hostname === 'localhost') {
    ipv4Res = true;
    ipv6Res = true;
    return;
  }

  // Use a more reliable IP logging service
  $.ajax({
    type: "GET",
    url: "https://api.ipify.org?format=json",
    dataType: 'json',
    success: function(result){
      // Log the IP to your own server if needed
      console.log('Client IP logged:', result.ip);
      ipv4Res = true;
    },
    error: function(){
      // Fallback service
      $.ajax({
        type: "GET",
        url: "https://ipapi.co/json/",
        dataType: 'json',
        success: function(result){
          console.log('Client IP logged (fallback):', result.ip);
          ipv4Res = true;
        },
        error: function(){
          console.log('IP logging failed, continuing anyway');
          ipv4Res = true;
        }
      });
    }
  });

  // Set IPv6 to true since we're not using it
  ipv6Res = true;
};

var parseUTM = function() {
  if (urlParams.get('utm_source') != null)
    query_string += "&utm_source=" + urlParams.get('utm_source');

  if (urlParams.get('utm_medium') != null)
    query_string += "&utm_medium=" + urlParams.get('utm_medium');

  if (urlParams.get('utm_campaign') != null)
    query_string += "&utm_campaign=" + urlParams.get('utm_campaign');

  if (urlParams.get('utm_content') != null)
    query_string += "&utm_content=" + urlParams.get('utm_content');

  if (urlParams.get('utm_term') != null)
    query_string += "&utm_term=" + urlParams.get('utm_term');

  return query_string;
}

$(document).ready(function() {
    parseUTM();
    logIps();

    if (window.location.search.indexOf('re=') >= 0) {
      checkResp();
    }
});