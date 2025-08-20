<?php
require_once "../config/csrf.php";
// Use local config file for development
$configPath = __DIR__ . "/../config/conf.json";
if (file_exists($configPath)) {
    $conf = json_decode(file_get_contents($configPath), true);
} else {
            // Fallback configuration
        $conf = [
            "api" => "xeui.live",
            "wg" => "play.789.club"
        ];
}
require_once "../config/aff.php";
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no, interactive-widget=resizes-content">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="content-language" content="vi" />
    <meta name="google" content="notranslate" />
    <?php if ($_SERVER['HTTP_HOST'] === 'localhost:8000'): ?>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <?php endif; ?>
    <meta name="title" content="789Club: Tải 789 Club, Game Bài Đổi Thưởng Điện Thoại 2025" />
    <meta name="description"
        content="789 Club - Cổng game bài đổi thưởng đa dạng thể loại game và thú vị. Tải tài xỉu 789Club IOS, Android, Apk du nhập thế giới game đổi thưởng sôi động nhất Việt Nam!">
    <meta name="keywords" content="789club, 789 club, game bài đổi thưởng" />
    <meta name="author" content="789 Club">
    <?php if ($showCanonical): ?>
        <link rel="canonical" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/" />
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
    <title>789Club: Tải 789 Club, Game Bài Đổi Thưởng Điện Thoại 2025</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,300,400,500,700,900&display=swap"
        rel="stylesheet">
    <link href="/build/style.min.css<?php echo '?v=' . filemtime(__DIR__ . '/build/style.min.css'); ?>" rel="stylesheet">
    <script src="/build/apphd.min.js<?php echo '?v=' . filemtime(__DIR__ . '/build/apphd.min.js'); ?>"></script>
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
    <?php 
        $pixelId = isset($fbPixels[0]) ? trim($fbPixels[0]) : '';
        if (!empty($pixelId) && $pixelId !== 'null' && $_SERVER['HTTP_HOST'] !== 'localhost:8000'): ?>
    <!-- Facebook Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        var pixelId = '<?php echo htmlspecialchars($fbPixels[0]); ?>';
        if (pixelId && pixelId !== 'null' && pixelId !== '') {
            fbq('init', pixelId);
            fbq('track', 'PageView');
        }
    </script>
    <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=<?php echo htmlspecialchars($fbPixels[0]); ?>&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Facebook Pixel Code -->
    <?php endif; ?>
</head>

<body id="page-top">
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-<?php echo strip_tags($GTM); ?>" height="0"
            width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <div class="social-list">
        <a target="_blank" href="https://t.me/gamebailasvegas_789club" class="icon-social icon-tele"
            aria-label="Cổng telegram 789club chính thức" title="Cổng telegram 789club chính thức"><img
                src="images/icon-tele.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="Telegram của 789Club"></a>
        <a target="_blank" href="https://www.facebook.com/789club.chinhchu/" class="icon-social icon-fb"
            aria-label="Theo dõi fanpage 789club" title="Theo dõi fanpage 789club"><img
                src="images/icon-fb.webp<?php echo '?v=' . $verImg; ?>" alt="Facebook 789Club Chính Thức"></a>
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
                        <?php echo $textfishing1; ?>
                    </div>
                </div>
            </header>
            <section id="form">
                <div class="container">
                    <div class="row">
                        <div class="bxhiframe">
                            <div class="pridiv" id="pridiviframe" style="width: 100%;">
                                <div id="playerDiv" class="iframebox"></div>
                                <video class="h5live-playerDiv" autoplay playsinline="playsinline" webkit-playsinline muted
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
                            <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                                alt="chơi web 789club" />
                        </a>
                    </div>
                    <div class="linkchtext linkchtext-ft showtextpc">
                        <?php echo $textfishing3; ?>
                    </div>
                </div>
            </section>

<section id="main" <?php if (is_iphone() || is_android()) {
    echo 'class="d-block"';
} ?>>
    <div class="container text-center">
        <?php if (is_android()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                <?php echo $textfishing4; ?>
            </div>
            <div id="android" class="row stylebtn">
                <a id="taiggplay" href="javascript:;" onclick="onDownloadAndroid()" rel="nofollow"
                    name="789 - Game bài an toàn, đổi thưởng, thẻ cào, ăn tiền thật" class="store btn-store">
                    <img src="images/btn-chplay.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 Club android"
                        width="100%" />
                </a>
            </div>

            <div class="row stylebtn stylebtnvpn" id="playonweb">
                <a href="javascript:;" onclick="onPlayWeb(this);"
                    name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store playweb">
                    <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                        alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                        width="100%" />
                </a>
            </div>
            <div class="linkchtext linkchtext-ft showtextsp">
                <?php echo $textfishing5; ?>
            </div>
        <?php endif; ?>

        <?php if (is_iphone()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                <?php echo $textfishing4; ?>
            </div>
            <div id="ios" class="row stylebtn">
                <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" rel="nofollow"
                    name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store btn-store">
                    <img src="images/btn-ios.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 club Ios"
                        width="100%" />
                </a>
            </div>

            <div class="row stylebtn stylebtnvpn" id="playonweb">
                <a href="javascript:;" onclick="onPlayWeb(this);"
                    name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store playweb">
                    <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                        alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                        width="100%" />
                </a>
            </div>
            <div class="linkchtext linkchtext-ft showtextsp">
                <?php echo $textfishing5; ?>
            </div>
        <?php endif; ?>

        <?php if (is_ipadpro()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                <?php echo $textfishing4; ?>
            </div>
            <div id="ios" class="row stylebtn ipadpro">
                <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" rel="nofollow"
                    name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store btn-store">
                    <img src="images/btn-ios.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 club Ios"
                        width="100%" />
                </a>
            </div>

            <div class="row stylebtn stylebtnvpn" id="playonweb">
                <a href="javascript:;" onclick="onPlayWeb(this);"
                    name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store playweb">
                    <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                        alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                        width="100%" />
                </a>
            </div>
            <div class="linkchtext linkchtext-ft showtextsp">
                <?php echo $textfishing5; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
</main>
<div class="bttomses">
    <div class="icondown"><img src="images/icon-down.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""></div>
</div>
</article>
<section id="seoInfo">
    <div class="container">
        <div class="row">
            <div id="info" class="col-12 d-block">
                <div class="content_seo">
                    <div class="nano">
                        <div class="nano-content">
                            <h1>789CLUB - GAME BÀI ĐỔI THƯỞNG UY TÍN</h1>
                            <p><span style="font-weight: 400;">789club - Nơi bạn có thể thỏa sức đam mê với các trò chơi
                                    bài đổi thưởng hấp dẫn và đa dạng nhất. Với hệ thống game bài phong phú, tính năng
                                    độc đáo cùng đội ngũ CSKH chuyên nghiệp, nhiệt tình, 789club cam kết mang đến cho
                                    bạn những trải nghiệm giải trí tuyệt vời và an toàn nhất.</span></p>
                            <figure class="text-center">
                                <img src="images/seo/789-club.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="789.club">
                            </figure>
                            <h2><span style="font-weight: 400;">ĐA DẠNG GAME BÀI ĐỔI THƯỞNG</span></h2>
                            <p><span style="font-weight: 400;">789club - Kho tàng trò chơi đổi thưởng phong phú, đa
                                    dạng, từ game bài đến xí ngầu, xóc đĩa hấp dẫn, mang đến trải nghiệm giải trí tuyệt
                                    vời cho mọi game thủ.</span></p>
                            <figure class="text-center">
                                <img src="images/seo/789club-voi-da-dang-gam-doi-thuong.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                                    alt="789club với đa dạng game đổi thưởng">
                            </figure>
                            <h2><span style="font-weight: 400;">Giao diện thân thiện và dễ sử dụng</span></h2>
                            <p><span style="font-weight: 400;">789club được thiết kế với giao diện đẹp mắt, thân thiện
                                    và dễ sử dụng. Ngay từ khi truy cập vào trang web, bạn sẽ dễ dàng điều hướng và tìm
                                    thấy những trò chơi mà bạn quan tâm.</span></p>
                            <p><span style="font-weight: 400;">Giao diện sắp xếp hợp lý và các chức năng được đặt ở vị
                                    trí thuận tiện, giúp bạn tiết kiệm thời gian và tập trung vào trò chơi.</span></p>
                            <h2><span style="font-weight: 400;">Uy tín và bảo mật</span></h2>
                            <p><span style="font-weight: 400;">789club cam kết đảm bảo tính bảo mật và an toàn cho người
                                    chơi. Tất cả thông tin cá nhân và giao dịch của bạn đều được bảo vệ một cách tuyệt
                                    đối.</span></p>
                            <p><span style="font-weight: 400;">Hệ thống bảo mật tiên tiến và các biện pháp bảo toàn
                                    thông tin nghiêm ngặt được áp dụng để đảm bảo rằng thông tin của bạn không bị rò rỉ
                                    hoặc đánh cắp.</span></p>
                            <figure class="text-center">
                                <img src="images/seo/789club-luon-uy-tin-minh-bach.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                                    alt="789 club luôn uy tín minh bạch">
                            </figure>
                            <h2><span style="font-weight: 400;">Hỗ trợ khách hàng 24/7</span></h2>
                            <p><span style="font-weight: 400;">789club cung cấp dịch vụ hỗ trợ khách hàng 24/7, giúp bạn
                                    giải đáp mọi thắc mắc và giải quyết các vấn đề kỹ thuật một cách nhanh chóng.</span>
                            </p>
                            <p><span style="font-weight: 400;">Đội ngũ hỗ trợ viên chuyên nghiệp, nhiệt tình luôn sẵn
                                    sàng giải đáp mọi thắc mắc của bạn thông qua Livechat.</span></p>
                            <p><span style="font-weight: 400;">Tóm lại, 789club là một sòng bài trực tuyến uy tín và
                                    đáng tin cậy, nơi bạn có thể tận hưởng những trò chơi bài đổi thưởng phong phú và
                                    thú vị. 789club là lựa chọn lý tưởng cho những ai đam mê sự hồi hộp và thử thách của
                                    các trò chơi game bài trực tuyến!</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 d-lg-none col-lg-4 text-center">
                <div class="logoft"><span><img src="images/logo.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""></span>
                </div>
                <div class="ftbtnstylemb"><a>Hỗ Trợ Trực Tuyến 24/7</a></div>
            </div>
            <div class="col-6 col-lg-4 pb-lg-0 text-center">
                <p class="ftlbl">CHỨNG NHẬN</p>
                <div class="ftcn"><a target="_blank" href="https://www.dmca.com/r/g958dy2"
                        aria-label="Chứng nhận 789club chính thức" title="Chứng nhận 789club chính thức"><img
                            src="images/chungnhan.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""></a></div>
            </div>
            <div class="col-12 col-lg-4 d-none d-lg-block text-center">
                <div class="logoft"><span><img src="images/logo.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""></span>
                </div>
                <div class="ftbtnstyle"><a class="icon-livechat">Hỗ Trợ Trực Tuyến 24/7</a></div>
            </div>
            <div class="col-6 col-lg-4 text-center">
                <p class="ftlbl">THEO DÕI CHÚNG TÔI</p>
                <p class="ftbtn">
                    <a class="fticon fttele" target="_blank" href="https://t.me/gamebailasvegas_789club"
                        aria-label="Cổng telegram 789club chính thức" title="Cổng telegram 789club chính thức"></a>
                    <a class="fticon ftfb" target="_blank" href="https://www.facebook.com/789club.chinhchu/"
                        aria-label="Theo dõi fanpage 789club" title="Theo dõi fanpage 789club"></a>
                    <a class="fticon ftchat icon-livechat" aria-label="Chat với 789club" title="Chat với 789club"></a>
                </p>
            </div>
        </div>
        <ul class="ftnav">
            <li><a href="/gioi-thieu">Giới thiệu</a></li>
            <li><a href="/khuyen-mai">Khuyến mãi</a></li>
            <li><a href="/tin-tuc">Bài viết</a></li>
            <li><a href="/chinh-sach-bao-mat">Chính sách bảo mật</a></li>
        </ul>
    </div>
    <div class="copyright">©<?php echo strip_tags(date('Y')); ?> Bản Quyền Thuộc 789club</div>
</footer>
<div class="loading">
    <img src="images/loading.gif" alt="Đang tải game" style="width: 22px; height: 22px;">
</div>
<div class="banner-left">
    <div id="bannerads" class="carousel slide" data-ride="carousel" data-interval="5000">
        <div class="carousel-inner">
            <div class="carousel-item text-center active">
                <img class="w-100" src="images/banner-left.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="" width="242">
            </div>
        </div>
    </div>
</div>
<div class="banners">
    <div id="bannergame" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/game1.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="Tài xỉu 789club" width="242">
            </div>
            <div class="carousel-item">
                <img src="images/game2.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="Xóc đĩa 789club" width="242">
            </div>
        </div>
        <ol class="carousel-indicators">
            <li data-target="#bannergame" data-slide-to="0" class="active"></li>
            <li data-target="#bannergame" data-slide-to="1"></li>
        </ol>
    </div>
</div>
<div id="alertModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <p class="modal-title"><strong>Thông báo</strong></p>
            <div class="modal-body text-center"></div>
            <button type="button" class="close" data-dismiss="modal">X</button>
        </div>
    </div>
</div>
<script>
    var isCHPlay = true;
    var isAppStore = true;
    var isApk = false;
    var isIpa = false;
    var isAndroid = false;
    var isIos = false;
</script>
<script type="application/ld+json">
        {
  "@context": "https://schema.org",
  "@type": "Casino",
  "name": "789 Club",
  "image": "https://789.club/images/logo.png",
  "@id": "https://789.club/",
  "url": "https://789.club/",
  "telephone": "0985200141",
  "priceRange": "20,000 VND",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "106 Nguyễn Sơn, Phú Thọ Hoà, Tân Phú, Hồ Chí Minh, Việt Nam",
    "addressRegion": "SG",
    "addressLocality": "Hồ Chí Minh",
    "postalCode": "700000",
    "addressCountry": "VN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "10.781850",
    "longitude": "106.630260"
  },
  "sameAs": [
    "https://x.com/789club_gamebai",
    "https://www.youtube.com/@gamebai_789club/about",
    "https://www.linkedin.com/in/789club-gamebai/",
    "https://www.pinterest.com/789club_gamebai/",
    "https://www.tumblr.com/789club-gamebai",
    "https://789.club/"
  ],
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
      "Sunday"
    ],
    "opens": "00:00",
    "closes": "23:59"
  }
}
      </script>
<script>
  var v = '16.0.0';
</script>
<script src="/build/app.min.js<?php echo '?v=' . filemtime(__DIR__ . '/build/app.min.js'); ?>"></script>
    <script async src="/build/lc.min.js<?php echo '?v=' . filemtime(__DIR__ . '/build/lc.min.js'); ?>"></script>
    <script>
        // Ensure all video elements are muted before autoplay
        function ensureVideoMuted(video) {
            // Ensure video is muted for autoplay compliance
            video.muted = true;
            
            // Add event listener to ensure muted state before play
            video.addEventListener('play', function() {
                if (!this.muted) {
                    this.muted = true;
                }
            });
            
            // Ensure muted state on load
            video.addEventListener('loadedmetadata', function() {
                this.muted = true;
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Handle existing video elements
            var videoElements = document.querySelectorAll('video');
            videoElements.forEach(ensureVideoMuted);
            
            // Watch for dynamically created video elements
            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            if (node.tagName === 'VIDEO') {
                                ensureVideoMuted(node);
                            } else {
                                var videos = node.querySelectorAll ? node.querySelectorAll('video') : [];
                                videos.forEach(ensureVideoMuted);
                            }
                        }
                    });
                });
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
    <noscript><a href="https://www.livechatinc.com/chat-with/14834220/" rel="nofollow">Chat with us</a>,powered by <a
    href="https://www.livechatinc.com/?welcome" rel="noopener nofollow" target="_blank">LiveChat</a></noscript>
</body>

</html>