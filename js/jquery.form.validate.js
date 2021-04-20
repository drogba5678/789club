"use strict";

$(document).ready(function() {
  $('#myraterecap').html($('.wrapper-recaptcha').clone(true, true));
    $.validator.addMethod(
      "regex",
      function(value, element, regexp) {
          var check = false;
          var re = new RegExp(regexp);
          return this.optional(element) || re.test(value);
      },""
    );

    onRegFrmSubmit();
    onLoginFrmSubmit();
  });
var checkCaptchaRegister = false;
var checkCaptchaLogin = false;
var onRegFrmSubmit = function() {
  $("#registerForm").validate({
        rules: {
            username: {
              required: true,
              normalizer: function( value ) {
                return $.trim( value );
              },
              minlength: 6,
              maxlength: 29,
              regex: /^[A-Za-z0-9_-]{6,29}$/igm,
            },
            password: {
              required: true,
              minlength: 6
            },
            repeat_pwd: {
              required: true,
              equalTo: "#pwd"
            },
        },
        messages: {
            username: {
                required: "Vui lòng nhập tên đăng nhập",
                minlength: "Tên đang nhập từ 6 ký tự trở lên",
                maxlength: "Tên đăng nhập tối đa 29 ký tự",
                regex: "Tên đăng nhập không hợp lệ"
            },
            password: {
                required: "Vui lòng nhập mật khẩu",
                minlength: "Mật khẩu tối thiểu 6 ký tự"
            },

            repeat_pwd: {
                required: "Vui lòng nhập mật khẩu",
                equalTo: "Nhập lại mật khẩu không đúng"
            },
            
        },
        errorElement: "div",
        errorPlacement: function ( error, element ) {
        // Add the `help-block` class to the error element
        error.addClass( "errors" );
            if ( element.prop( "type" ) === "checkbox" ) {
                error.insertAfter( element.parent( "label" ) );
            } else {
                error.insertAfter( element );
            }
        },
        highlight: function ( element, errorClass, validClass ) {
            //$( element ).parents( ".col-xs-6" ).addClass( "warning" ).removeClass( "success" );
                        
        },
        unhighlight: function (element, errorClass, validClass) {
            //$( element ).parents( ".col-xs-6" ).addClass( "success" ).removeClass( "warning" );
                        //console.log(element.name);
        },
        showErrors:function(errorMap, errorList) {
            this.defaultShowErrors();
        },
        submitHandler: function(form) {
            if (!checkCaptchaRegister) {
                $('.recaptcha-register').append('<div id="captcha-error" class="error errors" style="">Hãy click vào đây để tiếp tục!</div>');
            } else {
                onRegister();
            }      
             return false;
        }
    });
     
    return;
}

var onLoginFrmSubmit = function() {
  $("#loginForm").validate({
        rules: {
            username: {
              required: true,
              normalizer: function( value ) {
                return $.trim( value );
              },
              minlength: 6,
              maxlength: 29,
              regex: /^[A-Za-z0-9_-]{6,29}$/igm,
            },
            password: {
              required: true,
              minlength: 6
            }
        },
        messages: {
            username: {
                required: "Vui lòng nhập tên đăng nhập",
                minlength: "Tên đang nhập từ 6 ký tự trở lên",
                maxlength: "Tên đăng nhập tối đa 29 ký tự",
                regex: "Tên đăng nhập không hợp lệ"
            },
            password: {
                required: "Vui lòng nhập mật khẩu",
                minlength: "Mật khẩu tối thiểu 6 ký tự"
            }
        },
        errorElement: "div",
        errorPlacement: function ( error, element ) {
        // Add the `help-block` class to the error element
        error.addClass( "errors" );
            if ( element.prop( "type" ) === "checkbox" ) {
                error.insertAfter( element.parent( "label" ) );
            } else {
                error.insertAfter( element );
            }
        },
        highlight: function ( element, errorClass, validClass ) {
            //$( element ).parents( ".col-xs-6" ).addClass( "warning" ).removeClass( "success" );
                        
        },
        unhighlight: function (element, errorClass, validClass) {
            //$( element ).parents( ".col-xs-6" ).addClass( "success" ).removeClass( "warning" );
                        //console.log(element.name);
        },
        showErrors:function(errorMap, errorList) {
            this.defaultShowErrors();
        },
        submitHandler: function(form) {
            if (!checkCaptchaLogin) {
                $('.recaptcha-login').append('<div id="captcha-error2" class="error errors" style="">Hãy click vào đây để tiếp tục!</div>');
            } else {
                onLogin();
            }       
             return false;
        }
    });
     
    return;
}

var captchaError = $('#captcha-error');
// $('#captcha-error').remove();

function recaptcha_calback() {
    checkCaptchaRegister = true;
    if (captchaError) {
        $('#captcha-error').remove();
    }

}
function recaptcha_calback2() {
    checkCaptchaLogin = true;
    if (captchaError) {
        $('#captcha-error2').remove();
    }

}
function recaptcha_calback_expired() {
    checkCaptchaRegister = false;
}
function recaptcha_calback_expired2() {
    checkCaptchaLogin = false;
}