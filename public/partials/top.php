<?php
require_once "../config/csrf.php";
$conf = json_decode(file_get_contents("/home/webapp/conf-domain/conf.json"), true);

?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta http-equiv="content-language" content="vi" />
  <meta name="google" content="notranslate" />
  <meta name="title" content="" />
  <meta name="description" content="">
  <meta name="keywords" content="" />
  <meta name="author" content="">
  <link rel="canonical" href="" />
  <meta name="referrer" content="no-referrer" />
  <meta name="conf-site-verification" content="<?php echo encrypt(json_encode($conf)); ?>" />

  <?php if ($fbTag != null) { ?>
    <meta name="facebook-domain-verification" content="<?php echo $fbTag; ?>" />
  <?php } ?>
  <!-- AFF ID -->
  <meta name="affId" content="<?php echo $affId; ?>">
  <!-- CSRF Token -->
  <meta name="csrf-token" content="<?php echo $obj->csrf; ?>">

  <title></title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom fonts for this template -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom fonts for this template -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,700,900" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template -->
  <link href="/build/style.min.css?v=6.1.15" rel="stylesheet">

  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-<?php echo $GTM; ?>');
  </script>
  <!-- End Google Tag Manager -->

</head>


<body id="page-top">
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-<?php echo $GTM; ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <h1></h1>
  <div class="welcome">
    <img class="img-responsive" src="images/welcome-lazy.png" data-src="images/welcome.png" alt="">
    <a href="tel:02877788789" class="icon-phone" title="">
      <img class="img-responsive" src="images/hotline-mb.png" data-src="images/hotline-mb.png" alt="">

    </a>

  </div>
  <a href="javascript:;" class="icon-livechat" title=""></a>
  <div>
    <header>
      <div class="container">
        <div class="row hidepc">
          <a class="logo text-center">
            <img class="img-responsive" src="images/logo-lazy.png" data-src="images/logo.png" alt="">
          </a>
        </div>
        <div class="row">
          <a class="slogan text-center">
            <img class="img-responsive showpc" src="images/slogan-lazy.png" data-src="images/slogan.png" alt="">
            <img class="img-responsive hidepc" src="images/slogan-mb-lazy.png" data-src="images/slogan-mb.png" alt="">
          </a>
        </div>
      </div>
    </header>
    <section id="form">
      <div class="container">
        <div class="row">

          <div class="tab-content">
            <ul class="nav nav-tabs">
              <li class="active" id="tabregister">
                <a id="register-tab" data-toggle="tab" href="#register" class="show active">
                  <img src="images/tab-lazy.png" data-src="images/tab-dangky.png" alt="">
                  <img src="images/tab-active-lazy.png" data-src="images/tab-dangky-active.png" alt="" class="changeImg">
                  <img src="images/tab-active-lazy.png" data-src="images/tab-dangky-mb.png" alt="" class="changeImg2">

                </a>
              </li>
              <li id="choinhanhtab">
                <a id="login-tab" data-toggle="tab" href="#login">
                  <img src="images/tab-lazy.png" data-src="images/tab-dangnhap.png" alt="">
                  <img src="images/tab-active-lazy.png" data-src="images/tab-dangnhap-active.png" alt="">
                  <img class="tabsweb" src="images/tab-active-lazy.png" data-src="images/tab-choinhanhweb.png" alt="">
                </a>
              </li>
            </ul>
            <div id="register" class="tab-pane fade">
              <form class="regFrm" name="registerForm" action="" id="registerForm" method="POST" role="form">
                <input type="hidden" name="affId" value="">
                <input type="hidden" name="os" value="">
                <input type="hidden" name="utm_source" value="">
                <input type="hidden" name="utm_medium" value="">
                <input type="hidden" name="utm_campaign" value="">
                <input type="hidden" name="utm_content" value="">
                <input type="hidden" name="utm_term" value="">
                <div class="form-box">
                  <div class="form-group">
                    <input type="text" class="form-control" id="usrname" name="username" placeholder="Tên đăng nhập" autocomplete="off">
                    <i class="icon-prepend">
                      <img src="images/icon-user.png" data-src="images/icon-user.png" alt="">
                    </i>
                  </div>
                  <div class="form-group">
                    <input type="password" class="form-control" id="pwd" name="password" placeholder="Mật khẩu">
                    <i class="far fa-eye"></i>
                    <i class="icon-prepend">
                      <img src="images/icon-lock.png" data-src="images/icon-lock.png" alt="">
                    </i>
                  </div>
                  <div class="form-group wrapper-recaptcha">
                    <div class="recaptcha-input">
                      <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Nhập Captcha">
                      <div class="recaptcha-bg" style="background-image: url('/get-captcha.html');"></div>
                    </div>
                    <i class="icon-prepend mta1">
                      <img src="images/icon-captcha.png" data-src="images/icon-captcha.png" alt="">
                    </i>
                  </div>
                </div>
                <div class="form-group btn-form">
                  <button class="btnsubmit" type="submit">
                    <img src="images/btn-lazy.png" data-src="images/btn-dangky.png" alt="" width="100%" />
                  </button>
                  <a id="facebook" href="javascript:;" onclick="onLoginFB();" class="facebook-reg">
                    <img src="images/btn-facebook-lazy.png" data-src="images/btn-facebook.png" alt="" width="100%">
                  </a>
                </div>
              </form>
            </div>
            <div id="login" class="tab-pane fade">
              <form class="loginFrm" name="loginForm" action="" id="loginForm" method="POST" role="form">
                <input type="hidden" name="affId" value="">
                <input type="hidden" name="os" value="">
                <input type="hidden" name="utm_source" value="">
                <input type="hidden" name="utm_medium" value="">
                <input type="hidden" name="utm_campaign" value="">
                <input type="hidden" name="utm_content" value="">
                <input type="hidden" name="utm_term" value="">
                <div class="form-box">
                  <div class="form-group">
                    <input type="text" id="username" class="form-control" name="username" placeholder="Tên đăng nhập" autocomplete="off">
                    <!-- <i class="fas fa-user icon-prepend"></i> -->
                    <i class="icon-prepend">
                      <img src="images/icon-user.png" data-src="images/icon-user.png" alt="">
                    </i>
                  </div>
                  <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Mật khẩu">
                    <i class="far fa-eye"></i>
                    <i class="icon-prepend">
                      <img src="images/icon-lock.png" data-src="images/icon-lock.png" alt="">
                    </i>
                  </div>
                </div>
                <div class="form-group btn-form">
                  <button class="btnsubmit" type="submit">
                    <img src="images/btn-lazy.png" data-src="images/btn-dangnhap.png" alt="" width="100%">
                  </button>
                  <a id="facebook" href="javascript:;" onclick="onLoginFB();" class="facebook-reg">
                    <img src="images/btn-facebook-lazy.png" data-src="images/btn-facebook.png" alt="" width="100%">
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <section class="thankform">
    <div class="container text-center">
      <div class="thankinfo">
        <div class="title-tks">
          BẠN ĐÃ ĐĂNG KÝ THÀNH CÔNG:
        </div>
        <p class="thankinfo_user"></p>
        <p class="thankinfo_pass"></p>
      </div>
    </div>
  </section>