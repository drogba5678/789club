<?php include("partials/top.php"); ?>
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
                <?php echo $textfishing9; ?>
            </div>
            <div id="ios" class="row stylebtn">
                <div class="hddlapp">
                    <div class="hddlapp_box" id="copystep" onclick="onCoppyText('<?php echo $nameapp; ?>');">
                        <div class="hddlapp_item">
                            <p class="hddlapp_ttl">B1: Sao chép</p>
                            <p class="hddlapp_lbl hddlapp_name">“<?php echo $nameapp; ?>”</p>
                            <p class="hddlapp_icon"><img
                                    src="images/icon-copy.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="" width="35">
                            </p>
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
                                    width="35">
                            </p>
                        </div>
                    </div>
                    <div class="notecp" id="copynote">Sao chép tên app thành công</div>
                </div>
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
                <?php echo $textfishing9; ?>
            </div>
            <div class="row stylebtn ipadpro">
                <div class="hddlapp">
                    <div class="hddlapp_box" id="copystep" onclick="onCoppyText('<?php echo $nameapp; ?>');">
                        <div class="hddlapp_item">
                            <p class="hddlapp_ttl">B1: Sao chép</p>
                            <p class="hddlapp_lbl hddlapp_name">“<?php echo $nameapp; ?>”</p>
                            <p class="hddlapp_icon"><img
                                    src="images/icon-copy.png<?php echo '?v=' . strip_tags($verImg); ?>" alt="" width="35">
                            </p>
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
                                    width="35">
                            </p>
                        </div>
                    </div>
                    <div class="notecp" id="copynote">Sao chép tên app thành công</div>
                </div>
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