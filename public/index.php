<?php include("partials/top.php"); ?>
<section id="main" <?php if (is_iphone() || is_android()) {echo 'class="d-block"';} ?>>
    <div class="container text-center">
        <?php if (is_android()): ?>
            <div class="linkchtext linkchtextform showtextsp">
            Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game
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
                <img class="linkchtext-icon" src="images/icon-rings.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                Cẩn trọng với trang giả mạo </br>
                Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>
            </div>
        <?php endif; ?>
        
        <?php if (is_iphone()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game
            </div>
            <div id="ios" class="row stylebtn">
                <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" rel="nofollow"
                    name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store btn-store">
                    <img src="images/btn-ios.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 club Ios" width="100%" />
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
                <img class="linkchtext-icon" src="images/icon-rings.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                Cẩn trọng với trang giả mạo </br>
                Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>
        </div>
        <?php endif; ?>
        <?php if (is_ipadpro()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game
            </div>
            <div class="row stylebtn ipadpro">
                <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" rel="nofollow"
                    name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store btn-store">
                    <img src="images/btn-ios.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 club Ios" width="100%" />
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
                <img class="linkchtext-icon" src="images/icon-rings.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                Cẩn trọng với trang giả mạo </br>
                Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>
            </div>
        <?php endif; ?>
        
    </div>
</section>
</main>
<div class="bttomses">
    <div class="icondown"><img src="images/icon-down.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""></div>
</div>
</article>
<?php include("partials/content.php"); ?>
<script>
    var isCHPlay = true;
    var isAppStore = true;
    var isApk = false;
    var isIpa = false;
    var isAndroid = false;
    var isIos = false;
</script>
<?php include("partials/js.php"); ?>
</body>

</html>