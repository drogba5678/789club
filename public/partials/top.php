<?php
require_once "../config/csrf.php";
$conf = json_decode(file_get_contents("/home/webapp/conf-domain/conf.json"), true);
require_once "../config/aff.php";
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="content-language" content="vi" />
    <meta name="google" content="notranslate" />
    <meta name="title" content="789 Club - Tải App Game Bài Đổi Thưởng 789Club Chính Thức" />
    <meta name="description"
        content="789 Club cung cấp sản phẩm, dịch vụ sòng bài trực tuyến. Tải 789 club trải nghiệm chơi sòng bạc đẳng cấp Las Vegas thu nhỏ ngay!">
    <meta name="keywords" content="789club, 789 club, game bài đổi thưởng" />
    <meta name="author" content="789 Club">
    <?php if ($showCanonical): ?>
        <link rel="canonical" href="https://<?php echo $conf['cc']; ?>/" />
    <?php endif ?>
    <?php if ($fbmeta != null): ?>
        <meta name="facebook-domain-verification" content="<?php echo $fbmeta; ?>" />
    <?php endif ?>
    <link rel="shortcut icon" href="/apple-icon.png" type="image/png">
    <link rel="icon" href="/apple-icon.png" type="image/png">
    <meta name="referrer" content="no-referrer" />
    <meta name="conf-site-verification" content="<?php echo encrypt(json_encode($conf)); ?>" />

    <meta name="affId" content="<?php echo $affId; ?>">
    <meta name="csrf-token" content="<?php echo $obj->csrf; ?>">
    <title>789 Club - Tải App Game Bài Đổi Thưởng 789Club Chính Thức</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,500,700,900" rel="stylesheet"
        type="text/css">
    <link href="/build/style.min.css?v=13.0.12" rel="stylesheet">
    <script src="/build/apphd.min.js?v=13.0.1"></script>
    <script>
        (function (w, d, s, l, i) {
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
</head>

<body id="page-top">
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-<?php echo $GTM; ?>" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <div class="social-list">
        <a target="_blank" href="https://t.me/gamebailasvegas_789club" class="icon-social icon-tele"
            aria-label="Cổng telegram 789club chính thức" title="Cổng telegram 789club chính thức"><img
                src="images/icon-social-lazy.webp" data-src="images/icon-tele.webp" alt=""></a>
        <a target="_blank" href="https://www.facebook.com/gamebailasvegas.789club" class="icon-social icon-fb"
            aria-label="Theo dõi fanpage 789club" title="Theo dõi fanpage 789club"><img
                src="images/icon-social-lazy.webp" data-src="images/icon-fb.webp" alt=""></a>
        <a href="javascript:;" class="icon-social icon-livechat" aria-label="Chat với 789club"
            title="Chat với 789club"><img src="images/icon-social-lazy.webp" data-src="images/icon-chat.webp"
                alt=""></a>
    </div>
    <article>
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
                    <!-- <div class="row">
                        <div class="col-12">
                            <div class="slogan"><img src="images/slogan-lazy.png" data-src="images/slogan.png" alt="">
                            </div>
                        </div>
                    </div> -->
                    <div class="linkchtext linkchtexttop"> <a rel="nofollow noopener sponsored"
                            href="https://<?php echo $conf['cc'] . $_SERVER['REQUEST_URI']; ?>"
                            class="text-after">789club.top</a> là tên miền chuyển hướng từ <a
                            href="https://789.club">789.club</a>
                    </div>
                </div>
            </header>
            <section id="form">
                <div class="container">
                    <div class="row">
                        <div class="tab-content">
                            <div id="register" class="tab-pane show active fade">
                                <form class="regFrm" role="form" id="registerForm" method="POST" action="">
                                    <input type="hidden" name="affId" value="">
                                    <input type="hidden" name="os" value="">
                                    <input type="hidden" name="utm_source" value="">
                                    <input type="hidden" name="utm_medium" value="">
                                    <input type="hidden" name="utm_campaign" value="">
                                    <input type="hidden" name="utm_content" value="">
                                    <input type="hidden" name="utm_term" value="">
                                    <div class="form-group">
                                        <div class="instyle"><input type="text" class="form-control" id="usrname"
                                                name="username" placeholder="TÊN ĐĂNG NHẬP" autocomplete="off"
                                                minlength="6" maxlength="29"></div>
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="form-group">
                                        <div class="instyle"><input type="password" class="form-control" id="pwd"
                                                name="password" placeholder="MẬT KHẨU" autocomplete="off" minlength="6"
                                                maxlength="15"></div>
                                        <i class="fas fa-lock-alt"></i>
                                        <i class="far fa-eye icon-prepend"></i>
                                    </div>
                                    <div class="form-group">
                                        <div class="instyle capcha_field">
                                            <input type="text" class="form-control" id="captcha" name="captcha"
                                                maxlength="6" placeholder="CAPTCHA" autocomplete="off">
                                            <div class="capcha_box">
                                                <div class="recaptcha-bg"
                                                    style="background-image: url('/get-captcha.html');"></div>
                                                <div class="capcha_icon"><i class="icon-recapcha"><img
                                                            src="images/icon-recapcha-lazy.png"
                                                            data-src="images/icon-recapcha.png" alt="" /></i></div>
                                            </div>
                                        </div>
                                        <i class="icon-capcha"><img src="images/icon-capcha-lazy.png"
                                                data-src="images/icon-capcha.png" alt="" /></i>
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
                        <a rel="nofollow" onclick="onPlayWeb(this);" title="" class="store playweb-server">
                            <img src="images/btn-dl.png" data-src="images/btn-playweb.webp" alt="" />
                        </a>
                    </div>
                    <div class="linkchtext linkchtext-ft showtextpc">Quý khách lưu ý sử dụng tên miền an toàn <a
                            class="text-after"
                            href="https://<?php echo $conf['cc'] . $_SERVER['REQUEST_URI']; ?>"><?php echo $conf['cc']; ?></a>
                        <br />
                        Truy cập <a href="https://789.club">789.club</a>
                        để kiểm tra tên miền chính hãng.
                    </div>
                </div>
            </section>