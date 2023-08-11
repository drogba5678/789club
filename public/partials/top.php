<?php
require_once "../config/whitelistIp.php";
require_once "../config/csrf.php";
$conf = json_decode(file_get_contents("/home/webapp/conf-domain/conf.json"), true);
$getParram = $_GET;
$setparram = '';
$addparram = '';
$count = 0;
foreach ($getParram as $key => $value) {
  $value = trim($value);
  if (!empty($value)) {
    $count++;
    if ($count > 0 && $count <= 1) {
      $addparram = '?';
    } elseif ($count > 1) {
      $addparram = '&';
    }
    $setparram .= $addparram . $key . '=' . $value;
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta http-equiv="content-language" content="vi" />
  <meta name="google" content="notranslate" />
  <meta name="title" content="789 Club - Tải Game Bài Đổi Thưởng 789 Cho Ios, Android 2023" />
  <meta name="description" content="789 Club cung cấp sản phẩm, dịch vụ sòng bài trực tuyến. Tải 789 club trải nghiệm chơi sòng bạc đẳng cấp Las Vegas thu nhỏ ngay!">
  <meta name="keywords" content="game bai doi thuong, game danh bai, game bài đổi thường, game đánh bài" />
  <meta name="author" content="789 Club">
  <?php if ($showCanonical) : ?>
    <link rel="canonical" href="https://<?php echo $conf['cp']; ?>/" />
  <?php endif ?>
  <?php if ($fbmeta != null) : ?>
    <meta name="facebook-domain-verification" content="<?php echo $fbmeta; ?>" />
  <?php endif ?>
  <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
  <link rel="icon" href="/favicon.ico" type="image/x-icon">
  <meta name="referrer" content="no-referrer" />
  <meta name="conf-site-verification" content="<?php echo encrypt(json_encode($conf)); ?>" />
  <!-- AFF ID -->
  <meta name="affId" content="<?php echo $affId; ?>">
  <!-- CSRF Token -->
  <meta name="csrf-token" content="<?php echo $obj->csrf; ?>">

  <title>789 Club - Tải Game Bài Đổi Thưởng 789 Cho Ios, Android 2023</title>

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
  <link href="/build/style.min.css?v=3.8.11" rel="stylesheet">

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
  <h1>789 Club - Cổng Đăng Nhập, Tải Game Bài 789club Chính Thức</h1>
  <!--   <div class="welcome">
    <img class="img-responsive" src="images/welcome-lazy.png" data-src="images/welcome.png" alt="">
    <a href="tel:02877788789" class="icon-phone" title="789 - gọi điện cho chúng tôi"><img class="img-responsive" src="images/hotline-mb.png" data-src="images/hotline-mb.png" alt=""></a>
    <a href="tel:02877788789" class="icon-phone icon-phone2" title="789 - gọi điện cho chúng tôi"></a>
  </div> -->
  <div class="welcome">
    <a target="_blank" href="https://t.me/gamebailasvegas_789club" class="icon-tele" title="">
      <img class="img-responsive" src="images/tele.png" alt="">
    </a>
    <a target="_blank" href="https://www.facebook.com/789daigiaonline" class="icon-fb" title="">
      <img class="img-responsive" src="images/fb.png" alt="">
    </a>
    <a href="javascript:;" class="icon-livechat" title="789 - chat với chúng tôi"></a>

  </div>

  <div>
    <header>
      <div class="container">
        <div class="row hidepc">
          <a class="logo text-center">
            <img class="img-responsive" src="images/logo-lazy.png" data-src="images/logo.png" alt="Game bài 789 Club">
          </a>
        </div>
        <div class="row">
          <a class="slogan text-center">
            <img class="img-responsive showpc" src="images/slogan-lazy.png" data-src="images/slogan.png" alt="789 - tải game bài đổi thưởng nhiều người chơi nhất">
            <img class="img-responsive hidepc" src="images/slogan-mb-lazy.png" data-src="images/slogan-mb.png" alt="Sòng bài đẳng cấp Las Vegas 789 club">
          </a>
        </div>
      </div>
    </header>
    <section id="form">
      <div class="container">
        <div class="row">
          <div class="tab-content ">
            <ul class="nav nav-tabs">
              <li class="active" id="tabregister">
                <a id="register-tab" data-toggle="tab" href="#register" class="show active">
                  <img src="images/tab-lazy.png" data-src="images/tab-dangky.png" alt="Đăng ký 789 Club">
                  <img src="images/tab-active-lazy.png" data-src="images/tab-dangky-active.png" alt="Đăng ký 789" class="changeImg">
                  <img src="images/tab-active-lazy.png" data-src="images/tab-dangky-mb.png" alt="Đăng ký thành viên tại 789 Club" class="changeImg2">

                </a>
              </li>
              <!--               <li id="choinhanhtab">
                <a id="login-tab" data-toggle="tab" href="#login">
                  <img src="images/tab-lazy.png" data-src="images/tab-dangnhap.png" alt="đăng nhập 789 Club">
                  <img src="images/tab-active-lazy.png" data-src="images/tab-dangnhap-active.png" alt="đăng nhập vào 789 club">
                  <img class="tabsweb" src="images/tab-active-lazy.png" data-src="images/tab-choinhanhweb.png" alt="chơi 789 club nhanh trên web">
                </a>
              </li> -->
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
                      <img src="images/icon-user.png" data-src="images/icon-user.png" alt="biểu tượng user">
                    </i>
                  </div>
                  <div class="form-group">
                    <input type="password" class="form-control" id="pwd" name="password" placeholder="Mật khẩu">
                    <i class="far fa-eye"></i>
                    <i class="icon-prepend">
                      <img src="images/icon-lock.png" data-src="images/icon-lock.png" alt="biểu thượng khóa user">
                    </i>
                  </div>
                  <div class="form-group wrapper-recaptcha">
                    <div class="recaptcha-input">
                      <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Nhập Captcha">
                      <div class="recaptcha-bg" style="background-image: url('/get-captcha.html');"></div>
                    </div>
                    <i class="icon-prepend mta1">
                      <img src="images/icon-captcha.png" data-src="images/icon-captcha.png" alt="mã captcha đăng nhập 789 club">
                    </i>
                  </div>
                </div>
                <div class="form-group btn-form">
                  <button class="btnsubmit" type="submit">
                    <img src="images/btn-lazy.png" data-src="images/btn-dangky.png" alt="Đăng ký 789 Club" width="100%" />
                  </button>
                  <a id="facebook" href="javascript:;" onclick="onLoginFB();" class="facebook-reg">
                    <img src="images/btn-facebook-lazy.png" data-src="images/btn-facebook.png" alt="đăng ký 789 club qua facebook" width="100%">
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
                      <img src="images/icon-user.png" data-src="images/icon-user.png" alt="biểu tượng user 789 club">
                    </i>
                  </div>
                  <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Mật khẩu">
                    <i class="far fa-eye"></i>
                    <i class="icon-prepend">
                      <img src="images/icon-lock.png" data-src="images/icon-lock.png" alt="biểu tượng ổ khóa tại 789 club">
                    </i>
                  </div>
                </div>
                <div class="form-group btn-form">
                  <button class="btnsubmit" type="submit">
                    <img src="images/btn-lazy.png" data-src="images/btn-dangnhap.png" alt="Đăng nhập 789 club chơi game" width="100%">
                  </button>
                  <a id="facebook" href="javascript:;" onclick="onLoginFB();" class="facebook-reg">
                    <img src="images/btn-facebook-lazy.png" data-src="images/btn-facebook.png" alt="Đăng nhập 789 club qua facebook" width="100%">
                  </a>
                </div>
              </form>
            </div>
          </div>
          <div class="btn-seo">
            <button type="button" class="btn white" data-toggle="modal" data-target="#seoModal">
              Xem thêm
            </button>
          </div>
        </div>
        <div class="row playonweb-pc">
          <a href="https://<?php echo $conf['wg'] . $setparram; ?>" name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020" class="store playweb">
            <img src="images/btn-dl-lazy.png" data-src="images/btn-playweb.png" alt="Chơi 789 club nhanh trên web" width="100%" />
          </a>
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