<?php include("partials/top.php"); ?>
<section id="main" <?php if (is_iphone() || is_android()) {echo 'class="d-block"';} ?>>
    <div class="container text-center">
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
        <div id="ios" class="row stylebtn stylebtnvpn">
            <a id="taiios" href="https://install.appcenter.ms/users/studiogame/apps/789club/distribution_groups/789club"
                rel="nofollow" name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store playweb">
                <img src="images/btn-ios.png<?php echo '?v=' . $verimg; ?>" alt="tải 789 club Ios" width="100%" />
            </a>
            <small>Vui lòng xem hướng dẫn cài đặt bên dưới</small>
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
        <div class="row stylebtn stylebtnvpn ipadpro">
            <a id="taiios" href="https://install.appcenter.ms/users/studiogame/apps/789club/distribution_groups/789club"
                rel="nofollow" name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store playweb">
                <img src="images/btn-ios.png<?php echo '?v=' . $verimg; ?>" alt="tải 789 club Ios" width="100%" />
            </a>
            <small>Vui lòng xem hướng dẫn cài đặt bên dưới</small>
        </div>
        <?php endif; ?>
        <?php if (is_android()): ?>
        <div id="android" class="row stylebtn">
            <div class="linkchtext linkchtextform showtextsp">
                Quý khách xem xét kỹ tên miền trước khi tải game <br />
                để tránh bị giả mạo
            </div>
            <a id="taiggplay" target="_blank" href="javascript:;" onclick="onDownloadAndroid()" rel="nofollow"
                name="789 - Game bài an toàn, đổi thưởng, thẻ cào, ăn tiền thật" class="store btn-store">
                <img src="images/btn-chplay.png<?php echo '?v=' . $verimg; ?>" alt="tải 789 Club android"
                    width="100%" />
            </a>
        </div>
        <?php endif; ?>
        <div class="linkchtext linkchtext-ft linkchtext-ftn showtextsp">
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
            <ul class="huongdan_content">
                <li>Bấm vào link, sau đó bấm nút “Install”</li>
                <li><img src="images/ipa-img1.jpg" alt=""></li>
            </ul>
            <p class="huongdan_step">Bước 2</p>
            <ul class="huongdan_content">
                <li>Vào Cài đặt chung của điện thoại</li>
                <li><img src="images/ipa-img2.jpg" alt=""></li>
            </ul>
            <p class="huongdan_step">Bước 3</p>
            <ul class="huongdan_content">
                <li>Chọn Quản lý VPN & Thiết bị (hoặc VPN & Device Management)</li>
                <li>Sau đó bấm vào Guangzhou Rural Commercial Bank</li>
                <li><img src="images/ipa-img3.jpg" alt=""></li>
            </ul>
            <p class="huongdan_step">Bước 4</p>
            <ul class="huongdan_content">
                <li>Bấm chọn Tin cậy</li>
                <li><img src="images/ipa-img4.jpg" alt=""></li>
            </ul>
            <p class="huongdan_step">Bước 5</p>
            <ul class="huongdan_content">
                <li>Về giao diện chính của điện thoại và mở ứng dụng vừa cài đặt</li>
                <li><img src="images/ipa-img5.jpg" alt=""></li>
            </ul>
        </div>
    </div>
</section>
<?php include("partials/content.php"); ?>
<script>
    var isCHPlay = true;
    var isAppStore = false;
    var isApk = false;
    var isIpa = true;
    var isAndroid = true;
    var isIos = false;
</script>
<?php include("partials/js.php"); ?>
</body>

</html>