<?php include("partials/top.php"); ?>
<section id="main" <?php if (is_iphone() || is_android()) {echo 'class="d-block"';} ?>>
    <div class="container text-center">
        <?php if (is_android()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game
            </div>
            <div id="android" class="row stylebtn stylebtn-apk">
                <a id="taiggplay" href="javascript:;" onclick="onDownloadAndroid()" rel="nofollow"
                    name="789 - Game bài an toàn, đổi thưởng, thẻ cào, ăn tiền thật" class="store btn-store">
                    <img src="images/btn-android.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 Club android"
                        width="100%" />
                </a>
            </div>
            <div class="noteapk">
                <p>Game trên CH Play đang nâng cấp, vui lòng tải file .apk</p>
                <img src="images/icon-info.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="" width="22"> <a href="#huongdan">Huớng dẫn tải apk</a>
            </div>

            <div class="row stylebtn stylebtnweb-apk" id="playonweb">
            <a href="javascript:;" onclick="onPlayWeb(this);"
                name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store playweb">
                <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                    alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                    width="100%" />
            </a>
        </div>

        <div class="linkchtext linkchtext-ft showtextsp">
            <img class="linkchtext-icon" src="images/rings-icon.png<?php echo '?v=' . strip_tags($verImg); ?>" />
            Cẩn trọng với trang giả mạo </br>
            Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>
        </div>
        <?php endif; ?>

        <?php if (is_iphone()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game
            </div>
            <div id="ios" class="row stylebtn stylebtn-apk">
                <a id="taiios" target="_blank"
                    href="https://install.appcenter.ms/users/studiogame/apps/789club/distribution_groups/789club"
                    rel="nofollow" name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store btn-store">
                    <img src="images/btn-ios.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 club Ios" width="100%" />
                </a>
            </div>
            <div class="noteapk">
                <p>Game trên App Store đang nâng cấp, vui lòng tải file .ipa</p>
                <img src="images/icon-info.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="" width="22"> <a href="#huongdan">Huớng dẫn tải ipa</a>
            </div>
            
            <div class="row stylebtn stylebtnweb-apk" id="playonweb">
                <a href="javascript:;" onclick="onPlayWeb(this);"
                    name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store playweb">
                    <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                        alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                        width="100%" />
                </a>
            </div>

            <div class="linkchtext linkchtext-ft linkchtext-ft showtextsp">
                <img class="linkchtext-icon" src="images/rings-icon.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                Cẩn trọng với trang giả mạo </br>
                Chỉ truy cập tên miền Chính Hãng <a class="unlink-decoration">789.club</a>
            </div>
        <?php endif; ?>
        <?php if (is_ipadpro()): ?>
            <div class="linkchtext linkchtextform showtextsp">
                Truy cập đúng tên miền <a class="unlink-decoration">789.club</a> để tải game
            </div>
            <div id="ios" class="row stylebtn stylebtn-apk">
                <a id="taiios" target="_blank"
                    href="https://install.appcenter.ms/users/studiogame/apps/789club/distribution_groups/789club"
                    rel="nofollow" name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store btn-store">
                    <img src="images/btn-ios.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="tải 789 club Ios" width="100%" />
                </a>
            </div>
            <div class="noteapk">
                <p>Game trên App Store đang nâng cấp, vui lòng tải file .ipa</p>
                <img src="images/icon-info.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="" width="22"> <a href="#huongdan">Huớng dẫn tải ipa</a>
            </div>

            <div class="row stylebtn stylebtnweb-apk" id="playonweb">
                <a href="javascript:;" onclick="onPlayWeb(this);"
                    name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store playweb">
                    <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                        alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                        width="100%" />
                </a>
            </div>

            <div class="linkchtext linkchtext-ft linkchtext-ft showtextsp">
                <img class="linkchtext-icon" src="images/rings-icon.png<?php echo '?v=' . strip_tags($verImg); ?>" />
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
<section id="huongdan">
    <div class="container">
        <div class="row">
            <h3>Hướng dẫn tải file cài đặt</h3>
            <p class="huongdan_step">Bước 1</p>
            <ul id="ios" class="huongdan_content">
                <li>Bấm chọn tải bản cài đặt</li>
                <li>Đồng ý cài đặt</li>
            </ul>
            <ul id="android" class="huongdan_content">
                <li>Bấm chọn tải bản cài đặt</li>
                <li>Mở file vừa tải về, thông thường sẽ có dạng *.apk</li>
            </ul>
            <p class="huongdan_step">Bước 2</p>
            <ul id="ios" class="huongdan_content">
                <li>Vào phần cài đặt (Setting)</li>
                <li>Cài đặt chung (General)</li>
                <li>Quản lý thiết bị (Device management)</li>
                <li>Chọn tiến hành tin (Trust) nhà cung cấp</li>
            </ul>
            <ul id="android" class="huongdan_content">
                <li>Bật cho phép cài đặt ứng dụng từ nguồn khác CHPLAY</li>
                <li>Bấm chọn OK</li>
                <li>Bấm chọn cài đặt</li>
            </ul>
            <p class="huongdan_step">Bước 3</p>
            <ul class="huongdan_content">
                <li>Trở về màn hình chính</li>
                <li>Chọn biểu tượng 789CLUB để trải nghiệm</li>
            </ul>
        </div>
    </div>
</section>
<?php include("partials/content.php"); ?>
<script>
    var isCHPlay = false;
    var isAppStore = false;
    var isApk = true;
    var isIpa = true;
</script>
<?php include("partials/js.php"); ?>
</body>

</html>