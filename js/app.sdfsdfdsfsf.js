"use strict";
var affId = $('meta[name="affId"]').attr('content');
var userAgent = navigator.userAgent || navigator.vendor || window.opera;
var isIPadPro = /Macintosh/.test(userAgent) && 'ontouchend' in document;
var session = null;
var isMobile = true;
var autofill = false;

$(document).ready(function() {
    lazyLoading();
    fixCatfishBanner();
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

    $('.nav-tabs a').on('click', function(e) {
        $('.nav-tabs').removeClass('tabs-active');
        setTimeout(function() {
            $(".nav-tabs > li").removeClass('active');
            $(".nav-tabs > li:has(> a.active)").addClass('active');
        }, 100);
    });

    $(".form-group > .fa-eye").on('click', function() {
        if ($(this).hasClass('fa-eye-slash')) {
            $(this).removeClass('fa-eye-slash');
            $(this).parent().children('input').attr('type', 'password');
        } else {
            $(this).addClass('fa-eye-slash');
            $(this).parent().children('input').attr('type', 'text');
        }
    });

    setTimeout(clearBGAutoFill, 50);

    $('input').on('change focus', function(e) {
        setTimeout(clearBGAutoFill, 50);
    }).change();


    if (navigator.userAgent.toLowerCase().indexOf("chrome") >= 0 || navigator.userAgent.toLowerCase().indexOf("safari") >= 0) {
        $('input, select').on('change focus', function(e) {
            setTimeout(function() {
                $.each(
                    document.querySelectorAll('*:-webkit-autofill'),
                    function() {
                        var clone = $(this).clone(true, true);
                        $(this).after(clone).remove();
                        updateActions();
                    })
            }, 50)
        }).change();
    }
    updateActions();

    if (/windows phone/i.test(userAgent)) {
        $('.playonweb-pc').removeClass('active');
        $('#playonweb').show();
        $('.tab-content #register').addClass('in active show');
        return;
    }

    if (/android/i.test(userAgent)) {
        $('.playonweb-pc').removeClass('active');
        $('#main, #android, #playonweb').show();
        $('.tab-content #register').addClass('in active show');
        $('body').addClass('android_active');
        if (isApk) {
            $('#huongdan').show();
        }

        $('.btn1111 a').on('click', function(e) {
            e.preventDefault();
            onBtn1111DownloadAndroid();
        });

        return;
    }

    if ((/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) || isIPadPro) {
        $('.playonweb-pc').removeClass('active');
        $('#main, #ios, #playonweb').show();
        $('.tab-content #register').addClass('in active show');

        if (isIpa) {
            $('#huongdan').show();
        }

        $('.btn1111 a').on('click', function(e) {
            e.preventDefault();
            onBtn1111DownloadIos();
        });

        return;
    }
    $('.tab-content #register').addClass('in active show');
    
    if ($(window).width() > 1000) {
        if ($(window).scrollTop() > $('#list_slider').offset().top + 100) {
            $('#banners, .social-list').addClass('active');
        } else {
            $('#banners, .social-list').removeClass('active');
        }
    }
});

$(window).scroll(function(event) {
    var offsettopFT = $('footer').offset().top;
    var screenH = $(window).height();
    var articleH = $('article').outerHeight();
    var Offlinebtm = $('#linebtm').offset().top;
    if (($(window).scrollTop() + 200 + $('#banners').outerHeight()) > Offlinebtm) {
        $('#banners, .social-list').addClass('active');
    } else {
        $('#banners, .social-list').removeClass('active');
    }
});

function fixCatfishBanner() {
    setTimeout(function() {
        var catfishMb = $('.catfishmb').outerHeight() - 30;
        var screenfullH = $(window).height();
        if ($('.catfishmb').css('display') == 'block') {
            $('main').css('min-height', (screenfullH - catfishMb)+'px');
            $('#seoInfo').css('padding-top', '0px');
        } else {
            $('main,#seoInfo').removeAttr('style');
        }
    }, 100);
}

var updateActions = function() {};
var clearBGAutoFill = function() {
    if ($('input:-webkit-autofill').length > 0) {
        autofill = true;
    }

    $('input:-webkit-autofill').each(function() {
        var text = $(this).val();
        var name = $(this).attr('name');
        $(this).after(this.outerHTML).remove();
        $('input[name=' + name + ']').val(text);
    });

    if (!autofill) {
        setTimeout(clearBGAutoFill, 50);
    }
}
var lazyLoading = function() {
    var $imageElements = $('body').find("[data-src]");

    $imageElements.each(function(index, element) {
        // Attempt to load the images
        var url = $(element).attr('data-src') + '?v=' + v;
        var img = new Image();
        $(img).bind('load error', function() {
            $(element).attr('src', url);
            // Add to number of images loaded and see if they are all done yet
        });

        img.src = url;
    });

}

var onPlayWeb = function(obj) {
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

var onRegister = function() {
    $.ajax({
        url: '/register.html',
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: $('.regFrm').serialize(),
        beforeSend: function(request) {
            $('.loading').show();
        },
        dataType: 'json',
        success: function(data, status) {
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
        error: function(data, status, e) {

            $('.loading').hide();
            $('#alertModal .modal-body').html("Lỗi xảy ra trong quá trình xử lý hệ thống. Xin vui lòng thử lại!");
            $('#alertModal').modal();
        }
    });
}

var showInfo = function(obj) {
    $(obj).hide();
    $('#info').removeClass('d-none');
}

var setEncrypt = function(username, password, type, cryptSecrectKey) {
    var data = {
        "username": username,
        "password": password,
        "type": type
    };

    return CryptoJS.AES.encrypt(JSON.stringify(data), cryptSecrectKey);
}

var onDownloadAndroid = function() {
    if (typeof fbq !== "undefined")
        fbq('track', 'ClickDownloadAndroid');

    window.location.href = "https://" + conf.dl + "/android.html?t=" + Date.parse(new Date);

    if (isApk)
        setTimeout(function() {
            jQuery("html, body").animate({ scrollTop: jQuery("#huongdan").offset().top }, 500);
        }, 1000);
}

var onDownloadIOS = function() {
    if (typeof fbq !== "undefined")
        fbq('track', 'ClickDownloadIos');

    window.location.href = "https://" + conf.dl + "/caidat.php?t=" + Date.parse(new Date);

    if (isIpa)
        setTimeout(function() {
            jQuery("html, body").animate({ scrollTop: jQuery("#huongdan").offset().top }, 500);
        }, 1000);
}

var onBtn1111DownloadAndroid = function() {
    window.location.href = "https://play.google.com/store/apps/details?id=com.cloudflare.onedotonedotonedotone";
}

var onBtn1111DownloadIos = function() {
    window.location.href = "https://apps.apple.com/us/app/1-1-1-1-faster-internet/id1423538627";
}