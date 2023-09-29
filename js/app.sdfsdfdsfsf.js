"use strict";
var affId = $('meta[name="affId"]').attr('content');
var userAgent = navigator.userAgent || navigator.vendor || window.opera;
var isIPadPro = /Macintosh/.test(userAgent) && 'ontouchend' in document;
var session = null;
var isMobile = true;
var autofill = false;

function receiveMessage(event) {
  if (typeof event.data.token != 'undefined') {
    onLoginFbSucceed(event.data.token);
  }
}
window.addEventListener("message", receiveMessage, false);

$(document).ready(function () {
  lazyLoading();
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $(document).on('click', '.adv', function (event) {
    if (/android/i.test(userAgent) && isCHPlay) {
      onDownloadAndroid();
    }

    if ((/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream && isAppStore) || (isIPadPro && isAppStore)) {
      onDownloadIOS();
    }

    return;
  });

  var parser = new UAParser();
  parser.setUA(userAgent);
  var result = parser.getResult();

  $("input[name='os']").val(result.os.name + ' ' + result.os.version);
  $("input[name='affId']").val(affId);
  $("input[name='utm_source']").val(urlParams.get('utm_source'));
  $("input[name='utm_medium']").val(urlParams.get('utm_medium'));
  $("input[name='utm_campaign']").val(urlParams.get('utm_campaign'));
  $("input[name='utm_content']").val(urlParams.get('utm_content'));
  $("input[name='utm_term']").val(urlParams.get('utm_term'));

  $('.nav-tabs a').on('click', function (e) {
    $('.nav-tabs').removeClass('tabs-active');
    setTimeout(function () {
      $(".nav-tabs > li").removeClass('active');
      $(".nav-tabs > li:has(> a.active)").addClass('active');
    }, 100);
  });

  $(".form-group > .fa-eye").on('click', function () {
    if ($(this).hasClass('fa-eye-slash')) {
      $(this).removeClass('fa-eye-slash');
      $(this).parent().children('input').attr('type', 'password');
    } else {
      $(this).addClass('fa-eye-slash');
      $(this).parent().children('input').attr('type', 'text');
    }
  });

  setTimeout(clearBGAutoFill, 50);

  $('input').on('change focus', function (e) {
    setTimeout(clearBGAutoFill, 50);
  }).change();


  if (navigator.userAgent.toLowerCase().indexOf("chrome") >= 0 || navigator.userAgent.toLowerCase().indexOf("safari") >= 0) {
    $('input, select').on('change focus', function (e) {
      setTimeout(function () {
        $.each(
          document.querySelectorAll('*:-webkit-autofill'),
          function () {
            var clone = $(this).clone(true, true);
            $(this).after(clone).remove();
            updateActions();
          })
      }, 50)
    }).change();
  }
  updateActions();

  if (/windows phone/i.test(userAgent)) {
    $('.sticky-qrcode, #main, #face1111, .playonweb-pc').hide();
    $('.tab-content #register').addClass('in active show');
    isMobile = true;
    $('#form').addClass('choinhanh');
    return;
  }


  if (/android/i.test(userAgent)) {
    $('.sticky-qrcode, #face1111, #btn1111, .playonweb-pc').hide();
    $('.tab-content #register').addClass('in active show');
    $('#main, #android, #playonweb, .dacotaikhoan,a.icon-phone, .android1111, .playweb1111').show();
    isMobile = true;

    if (isApk)
      $('.hoac').show();

    if (isCHPlay) {
      $('.nav-tabs').addClass('onlyregister');
      $('.tab-content').addClass('tabcontent_style');
      $('#facebook, .hoac').hide();
    }

    if (isApk) {
      $('#huongdan').show();
      $('body').addClass('fullscreen');
    }

    $('#android, #playonweb, .dacotaikhoan').show();

    $('.btn1111 a').on('click', function (e) {
      e.preventDefault();
      onBtn1111DownloadAndroid();
    });
    
    return;
  }

  if ((/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) || isIPadPro) {
    $('.sticky-qrcode, #face1111, #btn1111, .playonweb-pc').hide();
    $('.tab-content #register').addClass('in active show');
    $('#main, #ios, #playonweb, .dacotaikhoan,a.icon-phone, .ios1111, .playweb1111').show();
    isMobile = true;

    if (isIpa)
      $('.hoac').show();

    if (isAppStore) {
      $('.nav-tabs').addClass('onlyregister');
      $('.tab-content').addClass('tabcontent_style');
      $('#facebook, .hoac').hide();

      $('.changeImg').attr('src',);
    }

    if (isIpa) {
      $('#huongdan').show();
      $('body').addClass('fullscreen');
    }

    $('#ios, #playonweb, .dacotaikhoan').show();

    $('.btn1111 a').on('click', function (e) {
      e.preventDefault();
      onBtn1111DownloadIos();
    });

    return;
  }
  $('.tab-content #register').addClass('in active show');
});
var updateActions = function () { };
var clearBGAutoFill = function () {
  if ($('input:-webkit-autofill').length > 0) {
    autofill = true;
  }

  $('input:-webkit-autofill').each(function () {
    var text = $(this).val();
    var name = $(this).attr('name');
    $(this).after(this.outerHTML).remove();
    $('input[name=' + name + ']').val(text);
  });

  if (!autofill) {
    setTimeout(clearBGAutoFill, 50);
  }
}
var lazyLoading = function () {
  var $imageElements = $('body').find("[data-src]");

  $imageElements.each(function (index, element) {
    // Attempt to load the images
    var url = $(element).attr('data-src') + '?v=' + v;
    var img = new Image();
    $(img).bind('load error', function () {
      $(element).attr('src', url);
      // Add to number of images loaded and see if they are all done yet
    });

    img.src = url;
  });

}

var onPlayWeb = function (obj) {
  if (typeof fbq !== "undefined")
    fbq('track', 'ClickPlayWeb');

  // if (session == null) {
  //   $(obj).parent().hide();
  //   $('#main').addClass('mt-2rem');
  //   $('.nav-tabs').addClass('tabs-active');
  //   $('#form').addClass('choinhanh').show();
  //   $('.adv, .dacotaikhoan, .hoac, #playonweb').hide();
  //   $('.nav-tabs #register-tab').removeClass('show active');
  //   $('.nav-tabs #login-tab').addClass('show active');
  //   $('.tab-content #register').removeClass('in active show');
  //   $('.tab-content #login').addClass('in active show');
  //   $(".nav-tabs > li").removeClass('active');
  //   $(".nav-tabs > li:has(> a.active)").addClass('active');
  //   $('#username').focus();

  //   return;
  // }

  window.location.href = "https://" + conf.wg + "?token=" + session + '&' + query_string;
  return;
}

var onLogin = function () {
  $.ajax({
    url: '/login.html',
    type: 'POST',
    data: $('.loginFrm').serialize(),
    beforeSend: function (request) {
      $('.loading').show();
    },
    dataType: 'json',
    success: function (data, status) {
      $('.loading').hide();

      if (data.status == 200 && data.code == 0) {
        if (typeof dataLayer !== "undefined") {
          dataLayer.push({ "event": "formSubmitted", "formName": "Form_Login" });
          dataLayer.push({ "event": "formLogin", "formName": "Form_Login" });
        }

        if (typeof _mgq !== "undefined")
          _mgq.push(["MgSensorInvoke", "DangNhap"]);

        if (typeof fbq !== "undefined")
          fbq('track', 'CompleteLogin');

        window.location.href = "https://" + conf.wg + "?token=" + setEncrypt($(".loginFrm [name='username']").val(), $(".loginFrm [name='password']").val(), 'login', data.key) + '&' + query_string;
      }

      if (data.code != 0) {
        $('#alertModal .modal-body').html(data.message);
        $('#alertModal').modal();
      }
    },
    error: function (data, status, e) {
      $('.loading').hide();
      $('#alertModal .modal-body').html("Lỗi xảy ra trong quá trình xử lý hệ thống. Xin vui lòng thử lại!");
      $('#alertModal').modal();
    }
  });
}

var onRegister = function () {
  $.ajax({
    url: '/register.html',
    type: 'POST',
    data: $('.regFrm').serialize(),
    beforeSend: function (request) {
      $('.loading').show();
    },
    dataType: 'json',
    success: function (data, status) {
      $('.loading').hide();

      if (data.status == 200 && data.code == 0) {
        var username = $("#usrname").val();
        var password = $("#pwd").val();
        session = setEncrypt($("#usrname").val(), $("#pwd").val(), 'register', data.key);

        if (typeof dataLayer !== "undefined") {
          dataLayer.push({ "event": "formSubmitted", "formName": "Form_Register" });
          dataLayer.push({ "event": "formRegister", "formName": "Form_Register" });
        }

        if (typeof _mgq !== "undefined")
          _mgq.push(["MgSensorInvoke", "DangKy"]);

        if (typeof fbq !== "undefined")
          fbq('track', 'CompleteRegistration');

        if ((isCHPlay && /android/i.test(userAgent)) || (isAppStore && /iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) || isIPadPro) {
          var str = password.substr(0, password.length - 3);
          password = password.replace(str, str.replace(/./g, '*'));

          $('#form').hide();
          $('.thankform').show();
          $('.thankinfo_user').text('Tên đăng nhập: ' + username);
          $('.thankinfo_pass').text('Mật khẩu: ' + password);
          return;
        } else
          window.location.href = "https://" + conf.wg + "?token=" + session + '&' + query_string + '&refresh_token=' + data.refresh_token;
      }

      if (data.code != 0) {
        $('#alertModal .modal-body').html(data.message);
        $('#alertModal').modal();
      }
    },
    error: function (data, status, e) {

      $('.loading').hide();
      $('#alertModal .modal-body').html("Lỗi xảy ra trong quá trình xử lý hệ thống. Xin vui lòng thử lại!");
      $('#alertModal').modal();
    }
  });
}

var onLoginFB = function () {
  var top = ($(window).height() - 730) / 2;
  var left = ($(window).width() - 800) / 2;
  window.open("https://" + conf.fb, '_blank', "width=800,height=730,left=" + left + ",top=" + top);

}
var onLoginFbSucceed = function (token) {
  if (typeof dataLayer !== "undefined")
    dataLayer.push({ "event": "formSubmitted", "formName": 'Register_Facebook' });

  window.location.href = "https://" + conf.wg + "?token=" + token + '&' + query_string;
  return;
}

var setEncrypt = function (username, password, type, cryptSecrectKey) {
  var data = {
    "username": username,
    "password": password,
    "type": type
  };

  return CryptoJS.AES.encrypt(JSON.stringify(data), cryptSecrectKey);
}

var onDownloadAndroid = function () {
  if (typeof fbq !== "undefined")
    fbq('track', 'ClickDownloadAndroid');

  window.location.href = "https://" + conf.dl + "/android.html?t=" + Date.parse(new Date);

  if (isApk)
    setTimeout(function () {
      jQuery("html, body").animate({ scrollTop: jQuery("#huongdan").offset().top }, 500);
    }, 1000);
}

var onDownloadIOS = function () {
  if (typeof fbq !== "undefined")
    fbq('track', 'ClickDownloadIos');

  window.location.href = "https://" + conf.dl + "/caidat.php?t=" + Date.parse(new Date);

  if (isIpa)
    setTimeout(function () {
      jQuery("html, body").animate({ scrollTop: jQuery("#huongdan").offset().top }, 500);
    }, 1000);
}

var onBtn1111DownloadAndroid = function () {
  window.location.href = "https://play.google.com/store/apps/details?id=com.cloudflare.onedotonedotonedotone";
}

var onBtn1111DownloadIos = function () {
  window.location.href = "https://apps.apple.com/us/app/1-1-1-1-faster-internet/id1423538627";
}