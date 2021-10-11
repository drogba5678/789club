"use strict";

$(document).ready(function () {
  $.validator.addMethod(
    "regex",
    function (value, element, regexp) {
      var check = false;
      var re = new RegExp(regexp);
      return this.optional(element) || re.test(value);
    }, ""
  );
  onRegFrmSubmit();
  onLoginFrmSubmit();
});
var onRegFrmSubmit = function () {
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
        regex: /^[A-Za-z0-9\d=!@#\$%\^&\_?\*]*$/g,
        minlength: 6
      },
      captcha: {
        required: true,
        minlength: 6
      },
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
        regex: "Mật khẩu không hợp lệ",
        minlength: "Mật khẩu tối thiểu 6 ký tự"
      },
      captcha: {
        required: "Vui lòng nhập captcha",
        minlength: "Captcha từ 6 ký tự trở lên",
      },

    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      // Add the `help-block` class to the error element
      error.addClass("errors");
      if (element.prop("type") === "checkbox") {
        error.insertAfter(element.parent("label"));
      } else {
        error.insertAfter(element);
      }
    },
    highlight: function (element, errorClass, validClass) {
      //$( element ).parents( ".col-xs-6" ).addClass( "warning" ).removeClass( "success" );

    },
    unhighlight: function (element, errorClass, validClass) {
      //$( element ).parents( ".col-xs-6" ).addClass( "success" ).removeClass( "warning" );
      //console.log(element.name);
    },
    showErrors: function (errorMap, errorList) {
      this.defaultShowErrors();
    },
    submitHandler: function (form) {
      onRegister();
      return false;
    }
  });

  return;
}

var onLoginFrmSubmit = function () {
  $("#loginForm").validate({
    rules: {
      username: {
        required: true,
        minlength: 6,
        maxlength: 29,
        regex: /^[A-z0-9-]*$/g,
      },
      password: {
        required: true,
        regex: /^[A-Za-z0-9\d=!@#\$%\^&\_?\*]*$/g,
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
        regex: "Mật khẩu không hợp lệ",
        minlength: "Mật khẩu tối thiểu 6 ký tự"
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      // Add the `help-block` class to the error element
      error.addClass("errors");
      if (element.prop("type") === "checkbox") {
        error.insertAfter(element.parent("label"));
      } else {
        error.insertAfter(element);
      }
    },
    highlight: function (element, errorClass, validClass) {
      //$( element ).parents( ".col-xs-6" ).addClass( "warning" ).removeClass( "success" );

    },
    unhighlight: function (element, errorClass, validClass) {
      //$( element ).parents( ".col-xs-6" ).addClass( "success" ).removeClass( "warning" );
      //console.log(element.name);
    },
    showErrors: function (errorMap, errorList) {
      this.defaultShowErrors();
    },
    submitHandler: function (form) {
      onLogin();
      return false;
    }
  });

  return;
}