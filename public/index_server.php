<?php include("partials/top.php"); ?>
<section id="main" <?php if (is_iphone() || is_android()) {echo 'class="d-block"';} ?>>
    <div class="container text-center">
        <div class="linkchtext linkchtextform showtextsp">
            Quý khách xem xét kỹ tên miền trước khi tải game <br />
            để tránh bị giả mạo
        </div>
        <?php if (is_android()): ?>
        <div id="android" class="row stylebtn">
            <a id="taiggplay" href="javascript:;" onclick="onDownloadAndroid()" rel="nofollow"
                name="789 - Game bài an toàn, đổi thưởng, thẻ cào, ăn tiền thật" class="store btn-store">
                <img src="images/btn-android.png<?php echo '?v=' . $verimg; ?>" alt="tải 789 Club android"
                    width="100%" />
            </a>
        </div>
        <div class="row stylebtn stylebtnvpn" id="android">
            <a href="javascript:;" onclick="onPlayWeb(this);"
                name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store playweb">
                <img src="images/btn-playweb.webp<?php echo '?v=' . $verimg; ?>"
                    alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                    width="100%" />
            </a>
        </div>
        <?php endif; ?>
        <?php if (is_iphone()): ?>
        <div class="row stylebtn stylebtnvpn" id="ios">
            <a href="javascript:;" onclick="onPlayWeb(this);"
                name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store btn-store">
                <img src="images/btn-playweb.webp<?php echo '?v=' . $verimg; ?>"
                    alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                    width="100%" />
            </a>
        </div>
        <div id="ios" class="row stylebtn">
            <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" rel="nofollow"
                name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store playweb">
                <img src="images/btn-ios.png<?php echo '?v=' . $verimg; ?>" alt="tải 789 club Ios" width="100%" />
            </a>
        </div>
        <?php endif; ?>
        <?php if (is_ipadpro()): ?>
        <div class="row stylebtn stylebtnvpn ipadpro">
            <a href="javascript:;" onclick="onPlayWeb(this);"
                name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store btn-store">
                <img src="images/btn-playweb.webp<?php echo '?v=' . $verimg; ?>"
                    alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                    width="100%" />
            </a>
        </div>
        <div class="row stylebtn ipadpro">
            <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" rel="nofollow"
                name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store playweb">
                <img src="images/btn-ios.png<?php echo '?v=' . $verimg; ?>" alt="tải 789 club Ios" width="100%" />
            </a>
        </div>
        <?php endif; ?>
        <div class="linkchtext linkchtext-ft showtextsp">
            Truy cập ngay <a href="https://789.club">789.club</a>
            để kiểm tra tên miền <a class="text-after text-after-mb"
                href="https://<?php echo $conf['cc'] . $_SERVER['REQUEST_URI']; ?>"><?php echo $conf['cc']; ?></a>
        </div>
    </div>
</section>
</main>
<div class="bttomses">
    <div class="icondown"><img src="images/icon-down-lazy.png" data-src="images/icon-down.png" alt=""></div>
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