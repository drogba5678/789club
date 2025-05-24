<?php include("partials/top.php"); ?>
<section id="main" <?php if (is_iphone() || is_android()) {
    echo 'class="d-block"';
} ?>>
    <div class="container text-center">

        <?php if (is_android()): ?>
            <div class="row stylebtn stylebtn-noapp" id="android">
                <a href="javascript:;" onclick="onPlayWeb(this);"
                    name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                    class="store playweb">
                    <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                        alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                        width="100%" />
                </a>
            </div>
            <div class="linkchtext linkchtext-ft linkchtextft-noapp showtextsp">
                <?php echo $textfishing4; ?>
            </div>
            <div class="row navigate-text" id="android">
                <img src="images/die-android.png<?php echo '?v=' . strip_tags($verImg); ?>" width="100%" />
                <div class="linkchtext linkchtext-navigate">
                    Game trên CH Play đang nâng cấp.</br>
                    Quý khách có thể tải app trên App Store dành cho iOS.</br>
                    <img class="icon_navigate_ft_1" src="images/icon-rings.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                    Các app trên CH Play khác đều là giả mạo.
                    <img class="icon_navigate_ft_1" src="images/icon-rings.png<?php echo '?v=' . strip_tags($verImg); ?>" />
                </div>
            </div>
        <?php endif; ?>

        <?php if (is_iphone()): ?>
            <div id="ios" class="row stylebtn">
                <div class="linkchtext linkchtextform showtextsp">
                    <?php echo $textfishing9; ?>
                </div>
                <div id="ios" class="row stylebtn">
                    <div class="hddlapp">
                        <div class="hddlapp_box" id="copystep" onclick="onCoppyText('<?php echo $nameapp; ?>');">
                            <div class="hddlapp_item">
                                <p class="hddlapp_ttl">B1: Sao chép</p>
                                <p class="hddlapp_lbl hddlapp_name">“<?php echo $nameapp; ?>”</p>
                                <p class="hddlapp_icon"><img
                                        src="images/icon-copy.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""
                                        width="35"></p>
                            </div>
                        </div>
                        <div class="hddlapp_box">
                            <div class="hddlapp_item"><a href="<?php echo $linktrangdem; ?>">
                                    <p class="hddlapp_ttl">B2: Dán và Tìm kiếm</p>
                                    <p class="hddlapp_lbl">trên App Store</p>
                                    <p class="hddlapp_icon"><img
                                            src="images/icon-appstore.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""
                                            width="35"></p>
                                </a></div>
                        </div>
                        <div class="hddlapp_box">
                            <div class="hddlapp_item">
                                <p class="hddlapp_ttl">B3: Tải game</p>
                                <p class="hddlapp_lbl">và Chơi ngay</p>
                                <p class="hddlapp_icon hddlapp_avatar"><img
                                        src="images/avatar-app.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt=""
                                        width="35"></p>
                            </div>
                        </div>
                        <div class="notecp" id="copynote">Sao chép tên app thành công</div>
                    </div>
                </div>
            </div>
            <div class="row stylebtn stylebtnvpn" id="ios">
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
            <div class="row stylebtn ipadpro">
                <div class="linkchtext linkchtextform showtextsp">
                    <?php echo $textfishing9; ?>
                </div>
                <div class="row stylebtn ipadpro">
                    <div class="hddlapp">
                        <div class="hddlapp_box" id="copystep" onclick="onCoppyText('<?php echo $nameapp; ?>');">
                            <div class="hddlapp_item">
                                <p class="hddlapp_ttl">B1: Sao chép</p>
                                <p class="hddlapp_lbl hddlapp_name">“<?php echo $nameapp; ?>”</p>
                                <p class="hddlapp_icon"><img
                                        src="images/icon-copy.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""
                                        width="35"></p>
                            </div>
                        </div>
                        <div class="hddlapp_box">
                            <div class="hddlapp_item"><a href="<?php echo $linktrangdem; ?>">
                                    <p class="hddlapp_ttl">B2: Dán và Tìm kiếm</p>
                                    <p class="hddlapp_lbl">trên App Store</p>
                                    <p class="hddlapp_icon"><img
                                            src="images/icon-appstore.png<?php echo '?v=' . strip_tags($verImg); ?>" alt=""
                                            width="35"></p>
                                </a></div>
                        </div>
                        <div class="hddlapp_box">
                            <div class="hddlapp_item">
                                <p class="hddlapp_ttl">B3: Tải game</p>
                                <p class="hddlapp_lbl">và Chơi ngay</p>
                                <p class="hddlapp_icon hddlapp_avatar"><img
                                        src="images/avatar-app.webp<?php echo '?v=' . strip_tags($verImg); ?>" alt=""
                                        width="35"></p>
                            </div>
                        </div>
                        <div class="notecp" id="copynote">Sao chép tên app thành công</div>
                    </div>
                </div>
            </div>
            <div class="row stylebtn stylebtnvpn ipadpro">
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
<?php include("partials/content.php"); ?>
<script>
    var isCHPlay = false;
    var isAppStore = true;
    var isApk = false;
    var isIpa = false;
    var isAndroid = true;
    var isIos = true;

    <?php if (is_android()): ?>
        $(document).ready(function () {
            $('.linkchtexttop').addClass('linkchtexttop-noapp');
        });
    <?php endif; ?>
</script>
<?php include("partials/js.php"); ?>
</body>

</html>