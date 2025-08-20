"use strict";
var countClick = 1;
$(document).ready(function() {

    //Clear browser scroll history
    if (history.scrollRestoration) {
        history.scrollRestoration = "manual";
    }

    $(document).on("click", ".capcha_icon", function(event) {
        lazyLoading();
        event.preventDefault();
        $(this).toggleClass("active");
        $(".recaptcha-bg").css(
            "background-image",
            "url(/get-captcha.html?v=" + countClick + ")"
        );
        countClick++;
    });
    $(document).on("click", ".icondown", function(event) {
        event.preventDefault();
        var position = $("#seoInfo").offset().top - 50;
        $(this).addClass("active");
        $("body,html").animate({ scrollTop: position }, 400, "swing");
    });
    $(window).scroll(function() {
        if ($(window).scrollTop() > 50) {
            $(".icondown").addClass("active");
        } else {
            $(".icondown").removeClass("active");
        }
    });

    $('a[href^="#"]').click(function() {
        var speed = 400;
        var href = $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top - 50;
        $('body,html').animate({ scrollTop: position }, speed, 'swing');
        return false;
    });

    try {
        var parser = new UAParser();
        parser.setUA(userAgent);
        var result = parser.getResult();
        $("input[name='os']").val(result.os.name + " " + result.os.version);
    } catch (error) {
        console.warn('UAParser not available:', error);
        $("input[name='os']").val("Unknown OS");
    }
    $("input[name='affId']").val(affId);
    $("input[name='utmSource']").val(urlParams.get("utm_source"));
    $("input[name='utmCampaign']").val(urlParams.get("utm_campaign"));
    $("input[name='utmContent']").val(urlParams.get("utm_content"));
    $("input[name='utmMedium']").val(urlParams.get("utm_medium"));
    $("input[name='utmTerm']").val(urlParams.get("utm_term"));

    $(".nav-tabs a").on("click", function(e) {
        $(".nav-tabs").removeClass("tabs-active");
        setTimeout(function() {
            $(".nav-tabs > li").removeClass("active");
            $(".nav-tabs > li:has(> a.active)").addClass("active");
        }, 100);
    });

    $(".form-group .fa-eye").on("click", function() {
        if ($(this).hasClass("fa-eye-slash")) {
            $(this).removeClass("fa-eye-slash");
            $(this).parent().find("input").attr("type", "password");
        } else {
            $(this).addClass("fa-eye-slash");
            $(this).parent().find("input").attr("type", "text");
        }
    });

    setTimeout(clearBGAutoFill, 50);

    $("input")
        .on("change focus", function(e) {
            setTimeout(clearBGAutoFill, 50);
        })
        .change();

    if (
        navigator.userAgent.toLowerCase().indexOf("chrome") >= 0 ||
        navigator.userAgent.toLowerCase().indexOf("safari") >= 0
    ) {
        $("input, select")
            .on("change focus", function(e) {
                setTimeout(function() {
                    $.each(document.querySelectorAll("*:-webkit-autofill"), function() {
                        var clone = $(this).clone(true, true);
                        $(this).after(clone).remove();
                        updateActions();
                    });
                }, 50);
            })
            .change();
    }
    updateActions();

    if (isIPadPro) {
        $(".ipadpro, #main").show();
    }

    if (/windows phone/i.test(userAgent)) {
        $(".playonweb-pc").removeClass("active");
        $("#playonweb").show();
        $(".tab-content #register").addClass("in active show");
        return;
    }

    if (/android/i.test(userAgent)) {
        $(".playonweb-pc").removeClass("active");
        $("#main, #android, #playonweb").show();
        $(".showtextpc").addClass("hide");
        $(".showtextsp").addClass("show");
        $(".tab-content #register").addClass("in active show");
        if (isApk) {
            $("#huongdan").show();
        }
        if (isAndroid) {
            $("body").addClass("stylemain");
        }
        return;
    }

    if ((/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) || isIPadPro) {
        $(".playonweb-pc").removeClass("active");
        $(".showtextpc").addClass("hide");
        $(".showtextsp").addClass("show");
        $("#main, #ios, #playonweb").show();
        $(".tab-content #register").addClass("in active show");

        if (isIpa) {
            $("#huongdan").show();
        }
        if (isIos) {
            $("body").addClass("stylemain");
        }
        return;
    }

    $(".tab-content #register").addClass("in active show");
});

var onCoppyText = function(text) {
    var copyText = document.getElementById("copystep");
    var noteCopyText = document.getElementById("copynote");
    navigator.clipboard.writeText(text);
    noteCopyText.classList.add("copydone");
    setTimeout(function () {
        noteCopyText.classList.remove("copydone");
    }, 800);
};

var updateActions = function() {};
var clearBGAutoFill = function() {
    if ($("input:-webkit-autofill").length > 0) {
        autofill = true;
    }

    $("input:-webkit-autofill").each(function() {
        var text = $(this).val();
        var name = $(this).attr("name");
        $(this).after(this.outerHTML).remove();
        $("input[name=" + name + "]").val(text);
    });

    if (!autofill) {
        setTimeout(clearBGAutoFill, 50);
    }
};

var lazyLoading = function() {
    var $imageElements = $("body").find("[data-src]");
    $imageElements.each(function(index, element) {
        var url = $(element).attr("data-src") + "?v=" + v;
        var img = new Image();
        $(img).bind("load error", function() {
            $(element).attr("src", url);
        });

        img.src = url;
    });
};

var onPlayWeb = function(obj) {
    if (typeof fbq !== "undefined") fbq("trackCustom", "ClickPlayWeb");

    if (session != null) {
        window.open(
            "https://" +
            conf.wg +
            "?token=" +
            session +
            "&" +
            query_string +
            "&refresh_token=" +
            refresh_token
        );
    } else {
        window.open("https://" + conf.wg + "?" + query_string);
    }

    return;
};

var showInfo = function(obj) {
    $(obj).hide();
    $("#info").removeClass("d-none");
};

var setEncrypt = function(username, password, type, cryptSecrectKey) {
    var data = {
        username: username,
        password: password,
        type: type,
    };

    return CryptoJS.AES.encrypt(JSON.stringify(data), cryptSecrectKey);
};

var onDownloadAndroid = function() {
    if (typeof fbq !== "undefined") fbq("track", "ClickDownloadAndroid");

    window.location.href =
        "https://" + conf.dl2 + "/android.html?t=" + Date.parse(new Date());

    if (isApk) {
        setTimeout(function() {
            jQuery("html, body").animate({ scrollTop: jQuery("#huongdan").offset().top },
                500
            );
        }, 1000);
    }
};

var onDownloadIOS = function() {
    if (typeof fbq !== "undefined") fbq("track", "ClickDownloadIos");

    window.location.href =
        "https://" + conf.dl + "/caidat.php?t=" + Date.parse(new Date());

    if (isIpa) {
        setTimeout(function() {
            jQuery("html, body").animate({ scrollTop: jQuery("#huongdan").offset().top },
                500
            );
        }, 1000);
    }
};