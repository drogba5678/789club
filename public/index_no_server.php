<?php include("partials/top.php"); ?>
<section id="main" <?php if (is_iphone() || is_android()) {echo 'class="d-block"';} ?>>
    <div class="container text-center">
        <div class="linkchtext linkchtextform linkchtextform-onlyweb showtextsp">
            <?php echo $textfishing6;?>
            </div>
        <div class="row stylebtn-onlyweb" id="playonweb">
            <a href="javascript:;" onclick="onPlayWeb(this);"
                name="789 - Tham gia cổng game đánh bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020"
                class="store btn-store">
                <img src="images/btn-playweb.webp<?php echo '?v=' . strip_tags($verImg); ?>"
                    alt="Nhận nhiều phần thưởng tiền mặt giá trị khi đăng ký tài khoản game chơi bài trực tuyến"
                    width="100%" />
            </a>
        </div>
        <div class="linkchtext linkchtext-ft linkchtextft-onlyweb showtextsp">
            <?php echo $textfishing5;?>
        </div>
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
    var isAppStore = false;
    var isApk = false;
    var isIpa = false;
    var isAndroid = true;
    var isIos = true;

    <?php if (is_iphone() || is_ipadpro() || is_android()): ?>
        $(document).ready(function () {
            $('.linkchtexttop').addClass('linkchtexttop-onlyweb');
        });
    <?php endif; ?>
</script>
<?php include("partials/js.php"); ?>
</body>

</html>