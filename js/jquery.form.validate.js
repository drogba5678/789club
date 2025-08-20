"use strict";
var affId = $('meta[name="affId"]').attr('content');
var userAgent = navigator.userAgent || navigator.vendor || window.opera;
var isIPadPro = /Macintosh/.test(userAgent) && 'ontouchend' in document;
var session = null;
var refresh_token = null;
var isMobile = true;
var autofill = false;
$(document).ready(function() {
    $.validator.addMethod(
        "regex",
        function(value, element, regexp) {
            var check = false;
            var re = new RegExp(regexp);
            return this.optional(element) || re.test(value);
        }, ""
    );
    onRegFrmSubmit();
});
var onRegFrmSubmit = function() {
    $("#registerForm").validate({
        rules: {
            username: {
                required: true,
                minlength: 6,
                maxlength: 29,
                regex: /^[A-z0-9-]*$/g,
            },
            password: {
                required: true,
                minlength: 6,
                maxlength: 32,
                regex: /^[A-Za-z0-9-`~!@#$%^&*()\-_+={}\[\]|\\;:,<.>/?]{6,32}$/igm,
            },
            captcha: {
                required: true,
                minlength: 6
            }
        },
        messages: {
            username: {
                required: "Vui lòng nhập tên đăng nhập",
                minlength: "Tên đăng nhập ít nhất 6 ký tự",
                maxlength: "Tên đăng nhập tối đa 29 ký tự",
                regex: "Tên đăng nhập không hợp lệ"
            },
            password: {
                required: "Vui lòng nhập mật khẩu",
                minlength: "Mật khẩu tối thiểu 6 ký tự",
                maxlength: "Mật khẩu tối đa 32 ký tự",
                regex: "Mật khẩu không hợp lệ"
            },
            captcha: {
                required: "Vui lòng nhập captcha",
                minlength: "Captcha từ 6 ký tự trở lên",
            }
        },
        errorElement: "div",
        errorPlacement: function(error, element, input) {
            error.insertAfter(element.parent());
        },
        highlight: function(element, errorClass, validClass) {},
        unhighlight: function(element, errorClass, validClass) {},
        showErrors: function(errorMap, errorList) {
            this.defaultShowErrors();
        },
        submitHandler: function(form) {
            onRegister();
            return false;
        }
    });

    return;
}

var onRegister = function() {
    $.ajax({
        url: '/api/register.php',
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
                refresh_token = data.refresh_token;

                if (typeof dataLayer !== "undefined") {
                    dataLayer.push({ "event": "formSubmitted", "formName": "Form_Register" });
                    dataLayer.push({ "event": "formRegister", "formName": "Form_Register" });
                }

                if (typeof _mgq !== "undefined")
                    _mgq.push(["MgSensorInvoke", "DangKy"]);

                if (typeof fbq !== "undefined")
                    fbq('track', 'CompleteRegistration');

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