<?php include ("../config/aff.php"); include ("partials/top.php"); ?>
<!-- DOWNLOAD -->
<section id="main">
  <div class="container text-center">
    <div class="dacotaikhoan"><img src="images/dacotaikhoan-lazy.png" data-src="images/dacotaikhoan.png" border="0"></div>
    <div id="android" class="row">
      <a id="taiggplay" href="javascript:;" onclick="onDownloadAndroid()" name="789 - Game bài an toàn, đổi thưởng, thẻ cào, ăn tiền thật" class="store btn-store">
        <img src="images/btn-dl-lazy.png" data-src="images/btn-android.png" alt="Đã có phiên bản game bài đổi thẻ trực tuyến trên android và ios"  width="100%" />
      </a>
      <small>Bản cài đặt đã đổi tên nhằm vượt qua sự kiểm duyệt.</small>
    </div>
    <div id="ios" class="row">
      <a id="taiios" href="javascript:;" onclick="onDownloadIOS();" name="789 - Tham gia cổng game bài đổi thưởng, ăn tiền thật, thẻ cào online uy tín 2020" class="store btn-store">
        <img src="images/btn-dl-lazy.png" data-src="images/btn-ios.png" alt="tải về game chơi bài ăn tiền thật cho ios"  width="100%" />
      </a>
      <small>Bản cài đặt đã đổi tên nhằm vượt qua sự kiểm duyệt.</small>
    </div>
  </div>
</section>
<?php include ("partials/content.php"); ?>
  <!-- Bootstrap core JavaScript -->
  <script>
    var isCHPlay = true;
    var isAppStore = true;
    var isApk = false;
    var isIpa = false;
  </script>
<?php include ("partials/js.php"); ?>
  </body>
</html>
