<?php

require_once "../config/whitelistIp.php";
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
  <meta name="title" content="Game 789 Club - Top 1 game bài đổi thưởng Online uy tín 2020" />
  <meta name="description" content="Game 789 Club là game đánh bài đổi thưởng với nhiều thể loại như: Tài xỉu, Tiến lên, Phỏm... +50K khi tham gia game đánh bài đổi thưởng trực tuyến">
  <meta name="keywords" content="game bai doi thuong, game danh bai, game bài đổi thường, game đánh bài" />
  <meta name="author" content="789 Club">
  <?php if ($showCanonical) : ?>
    <link rel="canonical" href="https://<?php echo $conf['cp']; ?>" />
  <?php endif ?>
  <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
  <link rel="icon" href="/favicon.ico" type="image/x-icon">
  <meta name="referrer" content="no-referrer" />
  <meta name="conf-site-verification" content="<?php echo encrypt(json_encode($conf)); ?>" />
  <meta name="google-site-verification" content="n0YpHTH8LtLnmtK7TQ_xcC5ydwJo5qN3WTe0lIVfPf4" />
  <meta name="google-site-verification" content="AXcRYxfS0FIyMyMpRuthiWShuI4W0SKuMOJENdPLNYk" />

  <!-- AFF ID -->
  <meta name="affId" content="<?php echo $affId; ?>">
  <!-- CSRF Token -->
  <meta name="csrf-token" content="<?php echo $obj->csrf; ?>">

  <title>Game 789 Club - Top 1 game bài đổi thưởng Online uy tín 2020</title>

  <link rel="apple-touch-icon" sizes="57x57" href="/images/favicons/apple-icon-57x57.png">
  <link rel="apple-touch-icon" sizes="60x60" href="/images/favicons/apple-icon-60x60.png">
  <link rel="apple-touch-icon" sizes="72x72" href="/images/favicons/apple-icon-72x72.png">
  <link rel="apple-touch-icon" sizes="76x76" href="/images/favicons/apple-icon-76x76.png">
  <link rel="apple-touch-icon" sizes="114x114" href="/images/favicons/apple-icon-114x114.png">
  <link rel="apple-touch-icon" sizes="120x120" href="/images/favicons/apple-icon-120x120.png">
  <link rel="apple-touch-icon" sizes="144x144" href="/images/favicons/apple-icon-144x144.png">
  <link rel="apple-touch-icon" sizes="152x152" href="/images/favicons/apple-icon-152x152.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-icon-180x180.png">
  <link rel="icon" type="image/png" sizes="192x192" href="/images/favicons/android-icon-192x192.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/images/favicons/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="96x96" href="/images/favicons/favicon-96x96.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/images/favicons/favicon-16x16.png">
  <link rel="manifest" href="/images/favicons/manifest.json">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="msapplication-TileImage" content="/images/favicons/ms-icon-144x144.png">
  <meta name="theme-color" content="#ffffff">

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom fonts for this template -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom fonts for this template -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,700,900" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template -->
  <link href="/build/style.min.css?v=3.1.5" rel="stylesheet">
  <script src='https://www.google.com/recaptcha/api.js' async defer></script>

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
  <h1>Game 789 Club - Top 1 game bài đổi thưởng Online uy tín 2020</h1>
  <a href="tel:0376797577" class="icon-phone" title="789 - gọi điện cho chúng tôi"></a>
  <a href="javascript:;" class="icon-livechat" title="789 - chat với chúng tôi"></a>
  <header>
    <div class="container">
      <div class="row">
        <a class="logo text-center">
          <img class="img-responsive" src="images/logo-lazy.png" data-src="images/logo.png" alt="789 - tải game bài đổi thưởng nhiều người chơi nhất">
        </a>
      </div>
      <div class="row">
        <a class="slogan text-center">
          <img class="img-responsive" src="images/slogan-lazy.png" data-src="images/slogan.png" alt="789 - tải game bài đổi thưởng nhiều người chơi nhất">
        </a>
      </div>
    </div>
  </header>
  <section id="form">
    <div class="container">
      <div class="row">
        <ul class="nav nav-tabs">
          <li class="active" id="tabregister">
            <a id="register-tab" data-toggle="tab" href="#register" class="show active">
              <img src="images/tab-lazy.png" data-src="images/tab-dangky.png" alt="Cơ hội nhận tới 200k khi tham gia đánh bài ăn tiền thật trực tuyến trên 789.club">
              <img src="images/tab-active-lazy.png" data-src="images/tab-dangky-active.png" alt="Cơ hội nhận tới 200k khi tham gia đánh bài ăn tiền thật trực tuyến trên 789.club">
            </a>
          </li>
          <li id="choinhanhtab">
            <a id="login-tab" data-toggle="tab" href="#login">
              <img src="images/tab-lazy.png" data-src="images/tab-dangnhap.png" alt="game chơi bài đổi thẻ cào uy tín, không giới hạn số lượng thẻ cào đổi ra">
              <img src="images/tab-active-lazy.png" data-src="images/tab-dangnhap-active.png" alt="game chơi bài đổi thẻ cào uy tín, không giới hạn số lượng thẻ cào đổi ra">
              <img class="tabsweb" src="images/tab-active-lazy.png" data-src="images/tab-choinhanhweb.png" alt="game chơi bài đổi thẻ cào uy tín, không giới hạn số lượng thẻ cào đổi ra">
            </a>
          </li>
        </ul>
        <div class="tab-content">
          <div id="register" class="tab-pane fade">
            <form class="regFrm" name="registerForm" action="" id="registerForm" method="POST" role="form">
              <input type="hidden" name="affId" value="">
              <input type="hidden" name="os" value="">
              <input type="hidden" name="utm_source" value="">
              <input type="hidden" name="utm_medium" value="">
              <input type="hidden" name="utm_campaign" value="">
              <input type="hidden" name="utm_content" value="">
              <input type="hidden" name="utm_term" value="">
              <div class="form-group">
                <input type="text" class="form-control" id="usrname" name="username" placeholder="Tên đăng nhập" autocomplete="off">
                <i class="fas fa-user icon-prepend"></i>
              </div>
              <div class="form-group">
                <input type="password" class="form-control" id="pwd" name="password" placeholder="Mật khẩu">
                <i class="far fa-eye"></i>
                <i class="fas fa-key icon-prepend"></i>
              </div>
              <div class="form-group">
                <input type="password" class="form-control" id="repeat-pwd" name="repeat_pwd" placeholder="Nhập lại mật khẩu">
                <i class="far fa-eye"></i>
                <i class="fas fa-key icon-prepend"></i>
              </div>
              <div class="mb-4 mt-3 wrapper-recaptcha">
                <div class="g-recaptcha recaptcha-register" data-sitekey="6Ld1XbEaAAAAAJn2xCOaZ42c9E7eoKDKIhUPH98x" data-size="normal" data-callback="recaptcha_calback" data-expired-callback="recaptcha_calback_expired"></div>
              </div>
              <div class="form-group btn-form">
                <button class="btnsubmit" type="submit">
                  <img src="images/btn-lazy.png" data-src="images/btn-dangky.png" alt="cách đăng ký tài khoản game bài đổi thưởng mới nhất 2020" width="100%" />
                </button>
                <a id="facebook" href="javascript:;" onclick="onLoginFB();" class="facebook-reg">
                  <img src="images/btn-facebook-lazy.png" data-src="images/btn-facebook.png" alt="Game bài đổi thưởng qua thẻ ngân hàng, hổ trợ tất cả các ngân hàng lớn tại Việt Nam" width="100%">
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
              <div class="form-group">
                <input type="text" id="username" class="form-control" name="username" placeholder="Tên đăng nhập" autocomplete="off">
                <i class="fas fa-user icon-prepend"></i>
              </div>
              <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Mật khẩu">
                <i class="far fa-eye"></i>
                <i class="fas fa-key icon-prepend"></i>
              </div>
              <div class="mb-4 mt-3 wrapper-recaptcha">
                <div class="g-recaptcha recaptcha-login" data-sitekey="6Ld1XbEaAAAAAJn2xCOaZ42c9E7eoKDKIhUPH98x" data-size="normal" data-callback="recaptcha_calback2" data-expired-callback="recaptcha_calback_expired2"></div>
              </div>
              <div class="form-group btn-form">
                <button class="btnsubmit" type="submit">
                  <img src="images/btn-lazy.png" data-src="images/btn-dangnhap.png" alt="đăng nhập ứng dụng đánh bài trực tuyến ăn tiền thật" width="100%">
                </button>
                <a id="facebook" href="javascript:;" onclick="onLoginFB();" class="facebook-reg">
                  <img src="images/btn-facebook-lazy.png" data-src="images/btn-facebook.png" alt="789 còn là cổng game đổi thẻ cào uy tín, phí chuyển đổi thấp" width="100%">
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="thankform">
    <div class="container text-center">
      <div class="thankinfo">
        <p class="thankinfo_user"></p>
        <p class="thankinfo_pass"></p>
      </div>
    </div>
  </section>