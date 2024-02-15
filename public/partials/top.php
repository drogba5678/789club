<?php
require_once "../config/whitelistIp.php";
require_once "../config/csrf.php";
$conf = json_decode(file_get_contents("/home/webapp/conf-domain/conf.json"), true);
require_once "../config/aff.php";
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
  <meta name="keywords" content="789club, 789 club, game bài đổi thưởng" />
  <meta name="author" content="789 Club">
  <?php if ($showCanonical) : ?>
    <link rel="canonical" href="https://<?php echo $conf['cc']; ?>/" />
  <?php endif ?>
  <?php if ($fbmeta != null) : ?>
    <meta name="facebook-domain-verification" content="<?php echo $fbmeta; ?>" />
  <?php endif ?>
  <link rel="shortcut icon" href="/apple-icon.png" type="image/png">
  <link rel="icon" href="/apple-icon.png" type="image/png">
  <meta name="referrer" content="no-referrer" />
  <meta name="conf-site-verification" content="<?php echo encrypt(json_encode($conf)); ?>" />
  <!-- AFF ID -->
  <meta name="affId" content="<?php echo $affId; ?>">
  <!-- CSRF Token -->
  <meta name="csrf-token" content="<?php echo $obj->csrf; ?>">

  <title>789 Club - Tải Game Bài Đổi Thưởng 789 Cho Ios, Android 2023</title>

  <!-- Custom fonts for this template -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,700,900" rel="stylesheet" type="text/css">
  <!-- Custom styles for this template -->
  <link href="/build/style.min.css?v=4.4.1" rel="stylesheet">
  <script src="/build/apphd.min.js?v=1.0"></script>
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
  <article>
        <div class="social-list">
            <div class="bannergames">
                <div id="bannergame" class="carousel slide carousel-fade" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img class="w-100" src="images/banner-add-lazy.png" data-src="images/banner-tx.png" alt="">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100" src="images/banner-add-lazy.png" data-src="images/banner-ld.png" alt="">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100" src="images/banner-add-lazy.png" data-src="images/banner-bc.png" alt="">
                        </div>
                    </div>
                    <ol class="carousel-indicators">
                        <li data-target="#bannergame" data-slide-to="0" class="active"></li>
                        <li data-target="#bannergame" data-slide-to="1"></li>
                        <li data-target="#bannergame" data-slide-to="2"></li>
                    </ol>
                </div>
            </div>
            <a target="_blank" href="https://t.me/gamebailasvegas_789club" class="icon-phone icon-phone1" aria-label="Cổng telegram 789club chính thức" title="Cổng telegram 789club chính thức"><img src="images/btn-contact-lazy.png" data-src="images/btn-tele.png" alt=""></a>
            <a target="_blank" href="https://www.facebook.com/789daigiaonline" class="icon-phone icon-phone2" aria-label="Theo dõi fanpage 789club" title="Theo dõi fanpage 789club"><img src="images/btn-contact-lazy.png" data-src="images/btn-fb.png" alt=""></a>
            <a href="javascript:;" class="icon-livechat" aria-label="Chat với 789club" title="Chat với 789club"><img src="images/btn-contact-lazy.png" data-src="images/btn-chat.png" alt=""></a>
        </div>
        <main>
            <header>
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="logo text-center">
                                <img data-src="images/logo.png" src="images/logo-lazy.png" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="slogan"><img src="images/slogan-lazy.png" data-src="images/slogan.png" alt=""></div>
                        </div>
                    </div>
                </div>
            </header>
            <section id="form">
                <div class="container">
                    <div class="row">
                        <div class="tab-content">
                            <ul class="nav nav-tabs">
                                <li class="active"><a id="register-tab" data-toggle="tab" href="#register" class="active show"><img src="images/tab-lazy.png" data-src="images/tab-dangky.png" alt=""></a></li>
                            </ul>
                            <div id="register" class="tab-pane show active fade">
                                <form class="regFrm" role="form" id="registerForm" method="POST" action="">
                                    <input type="hidden" name="affId" value="<?php echo $affId; ?>">
                                    <input type="hidden" name="os" value="">
                                    <input type="hidden" name="utmSource" value="">
                                    <input type="hidden" name="utmCampaign" value="">
                                    <input type="hidden" name="utmContent" value="">
                                    <input type="hidden" name="utmMedium" value="">
                                    <input type="hidden" name="utmTerm" value="">
                                    <div class="form-group">
                                        <div class="instyle"><input type="text" class="form-control" id="usrname" name="username" placeholder="Tên đăng nhập" autocomplete="off"></div>
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="form-group">
                                        <div class="instyle"><input type="password" class="form-control" id="pwd" name="password" placeholder="Mật khẩu" autocomplete="off"></div>
                                        <i class="fas fa-lock-alt"></i>
                                        <i class="far fa-eye icon-prepend"></i>
                                    </div>
                                    <div class="form-group mb-0">
                                        <div class="instyle capcha_field">
                                            <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Nhập Captcha" autocomplete="off">
                                            <div class="capcha_box">
                                                <div class="recaptcha-bg" style="background-image: url('/get-captcha.html');"></div>
                                            </div>
                                        </div>
                                        <i class="fal fa-barcode-read"></i>
                                    </div>
                                    <div class="form-group btn_form mb-0">
                                        <button type="submit" class="btnsubmit m-auto">
                                            <img src="images/btn-lazy.png" data-src="images/btn-dangky.png" alt="" />
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row playonweb-pc active btn1111">
                        <a rel="nofollow" href="https://<?php echo $webgame.$_SERVER['REQUEST_URI']; ?>" target="_blank" title="" class="store playweb-server mb-1">
                            <img src="images/btn-dl.png" data-src="images/btn-play-web.png" alt="" />
                        </a>
                    </div>
                    <div class="row playonweb-pc active">
                        <a rel="nofollow" rel="nofollow" href="https://1.1.1.1/" target="_blank" class="m-auto playweb text-center">
                            <img src="images/btn-dl.png" data-src="images/btn-facevpn.png" alt="" />
                        </a>
                        <small>Cài đặt để vượt chặn và truy cập <a href="https://789.club/" target="_blank" title="789.club">789.club</a> chính hãng</small>
                    </div>
                </div>
            </section>
            <section class="thankform">
                <div class="thanktop">
                    <div class="thanktop_ttl">CHÚC MỪNG!</div>
                    <div class="thanktop_lbl">Bạn đã đăng ký thành công</div>
                </div>
                <div class="thankinfo">
                    <p class="thankinfo_user">Tên đăng nhập: <span id="show_user">abcxyz</span></p>
                    <p class="thankinfo_pass">Mật khẩu: <span id="show_pass">***G</span></p>
                </div>
            </section>
