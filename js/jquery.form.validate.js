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
        minlength: 6,
        maxlength: 32,
        regex: /^[A-Za-z0-9-`~!@#$%^&*()\-_+={}\[\]|\\;:,<.>/?]{6,32}$/igm,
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
        minlength: "Mật khẩu tối thiểu 6 ký tự",
        maxlength: "Mật khẩu tối đa 32 ký tự",
        regex: "Mật khẩu không hợp lệ"
      },
      captcha: {
        required: "Vui lòng nhập captcha",
        minlength: "Captcha từ 6 ký tự trở lên",
      },

    },
    errorElement: "div",
    errorPlacement: function (error, element, input) {
      error.insertAfter(element.parent());
    },
    highlight: function (element, errorClass, validClass) {},
    unhighlight: function (element, errorClass, validClass) {},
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
