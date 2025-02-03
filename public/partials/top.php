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
    <meta name="title" content="789Club:Tải Game Bài Đổi Thưởng 789 Club Win Điện Thoại 2024" />
    <meta name="description"
        content="789 Club - Cổng game bài đổi thưởng đa dạng thể loại game và thú vị. Tải tài xỉu 789Club IOS, Android, Apk du nhập thế giới game đổi thưởng sôi động nhất Việt Nam!">
    <meta name="keywords" content="789club, 789 club, game bài đổi thưởng" />
    <meta name="author" content="789 Club">
    <?php if ($showCanonical): ?>
        <link rel="canonical" href="https://<?php echo strip_tags($conf['cc']); ?>/" />
    <?php endif ?>
    <?php if ($fbmeta != null): ?>
        <meta name="facebook-domain-verification" content="<?php echo strip_tags($fbmeta); ?>" />
    <?php endif ?>
    <link rel="shortcut icon" href="/apple-icon.png" type="image/png">
    <link rel="icon" href="/apple-icon.png" type="image/png">
    <meta name="referrer" content="no-referrer" />
    <meta name="conf-site-verification" content="<?php echo encrypt(json_encode($conf)); ?>" />

    <meta name="affId" content="<?php echo strip_tags($affId); ?>">
    <meta name="csrf-token" content="<?php echo strip_tags($obj->csrf); ?>">
    <meta name='dmca-site-verification' content='SzJQWVFPVEZHaG5UeXpIbUk1Z1JWQT090' />
    <title>789Club: Tải Game Bài Đổi Thưởng 789 Club Win Điện Thoại 2025</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,500,700,900&display=swap"
        rel="stylesheet">
    <link href="/build/style.min.css?v=15.0.50" rel="stylesheet">
    <script src="/build/apphd.min.js?v=15.0.0"></script>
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
        })(window, document, 'script', 'dataLayer', 'GTM-<?php echo strip_tags($GTM); ?>');
    </script>
</head>
<body id="page-top">
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-<?php echo strip_tags($GTM); ?>" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <div class="social-list">
        <a target="_blank" href="https://t.me/gamebailasvegas_789club" class="icon-social icon-tele"
            aria-label="Cổng telegram 789club chính thức" title="Cổng telegram 789club chính thức"><img
                src="images/icon-tele.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="Telegram của 789Club"></a>
        <!-- <a target="_blank" href="https://www.facebook.com/gamebailasvegas.789club" class="icon-social icon-fb"
            aria-label="Theo dõi fanpage 789club" title="Theo dõi fanpage 789club"><img
                src="images/icon-fb.webp<?php //echo '?v=' . $verImg; ?>" alt="Facebook 789Club Chính Thức"></a> -->
        <a class="icon-social icon-livechat" aria-label="Chat với 789club" title="Chat với 789club"><img
                src="images/icon-chat.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="Chat với 789Club"></a>
    </div>
    <article>
        <main>
            <header>
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="logo text-center">
                                <img src="images/logo.png" alt="Logo 789Club Chính Thức">
                            </div>
                        </div>
                    </div>
                    <div class="linkchtext linkchtexttop">
                        <img class="linkchtext-icon-top" src="images/icon-protect.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                        <a class="unlink-decoration">789.club</a> - Tên miền Chính Hãng duy nhất
                    </div>
                </div>
            </header>
            
            <section id="form">
                <div class="container">
                    <div class="row">
                        <div class="bxhiframe">
                            <div class="pridiv" id="pridiviframe" style="width: 100%;">
                                <div id="playerDiv" class="iframebox"></div>
                                <video class="h5live-playerDiv" playsinline="playsinline" webkit-playsinline
                                    style="background-color: black; width: 100%; height: 100%; position: absolute; left: 50%; top: 50%; margin-right: -50%; transform: translate(-50%, -50%) scaleX(1) scaleY(1) rotate(0deg);"></video>
                                <div id="middleView-playerDiv" class="pridiv-th"></div>
                                <img draggable="false" src="images/sound-off3.png" alt="sound on" class="soundoff"
                                    id="soundoff" onclick="soundOn()" width="50" height="44">
                                <img draggable="false" src="images/sound-on3.png" alt="sound off" class="soundon"
                                    id="soundon" onclick="soundOff()" width="50" height="44">
                            </div>
                        </div>
                        <div class="bt-iframes">
                            <img src="images/bottom-iframes.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="" />
                        </div>
                    </div>
                    <div class="row playonweb-pc active btn1111">
                        <a rel="nofollow" onclick="onPlayWeb(this);" title="" class="store playweb-server">
                            <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="chơi web 789club" />
                        </a>
                    </div>
                    <div class="linkchtext linkchtext-ft showtextpc">
                        <img class="linkchtext-icon" src="images/rings-icon.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                        Cần trọng với trang giả mạo</br>
                        Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>
                    </div>
                </div>
            </section>