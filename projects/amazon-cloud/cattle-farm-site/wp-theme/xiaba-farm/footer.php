<?php
/**
 * 页脚 + 询价单抽屉 + 微信客服弹窗 + 移动端底部导航。
 * 对应 v8 的 gen.footer() / DRAWER / WX / mnav()。
 */
$site = xb_site();
$active = xb_active_section();
/*
 * 底栏改为三键「打电话 / 加微信 / 看牛肉」。
 *
 * 原来是五键（首页 牛肉 茶油 询价 客服）—— 375px 屏上每键仅 75px，
 * 且首页/牛肉/茶油与顶部导航重复，等于把最窄的一条常驻位置
 * 让给了已经在页头的入口。买家在手机上真正要的是立刻联系上，
 * 所以底栏只留「打电话、加微信」两个联系动作 + 一个「看牛肉」货品入口。
 * 询价单入口保留在页头与商品页，不占底栏。
 */
?>
<footer>
  <div class="wrap">
    <div class="f-top">
      <div class="f-brand">
        <div class="brand"><i></i>福州霞拔牛场</div>
        <p><?php echo esc_html( $site['address'] ); ?>。两条独立业务线：西门塔尔牛生态栏养、霞拔茶山高山油茶。各有各的标准与供应链。</p>
        <div class="f-tel"><?php echo esc_html( $site['phone_display'] ); ?><small>订购热线 · 08:00–20:00</small></div>
      </div>
      <div class="f-col"><h4>生态肉牛</h4><a href="<?php echo esc_url( home_url( '/beef/#standard' ) ); ?>">栏养标准</a><a href="<?php echo esc_url( home_url( '/beef/#product' ) ); ?>">牛肉部位</a><a href="<?php echo esc_url( home_url( '/beef/#film' ) ); ?>">牛舍影像</a></div>
      <div class="f-col"><h4>霞拔茶山</h4><a href="<?php echo esc_url( home_url( '/tea/#hill' ) ); ?>">茶山概况</a><a href="<?php echo esc_url( home_url( '/tea/#product' ) ); ?>">山茶油</a><a href="<?php echo esc_url( home_url( '/tea/#uses' ) ); ?>">茶籽的用处</a></div>
      <div class="f-col"><h4>庄园与资质</h4><a href="<?php echo esc_url( home_url( '/journal/' ) ); ?>">节气日志</a><a href="<?php echo esc_url( home_url( '/kitchen/' ) ); ?>">煎烤食谱</a><a href="<?php echo esc_url( home_url( '/learn/' ) ); ?>">庄园笔记与指南</a><a href="<?php echo esc_url( home_url( '/talk/' ) ); ?>">庄园对话</a><a href="<?php echo esc_url( home_url( '/certs/' ) ); ?>">质检档案</a><a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">到访预约</a><a href="<?php echo esc_url( home_url( '/supply/' ) ); ?>">采购供货</a><a href="<?php echo esc_url( home_url( '/b2b/' ) ); ?>">企业集采</a></div>
    </div>
    <div class="f-bot">
      <div>© <?php echo esc_html( date( 'Y' ) ); ?> 福州霞拔牛场<?php echo $site['icp'] ? ' · <span style="color:#A8A294">' . esc_html( $site['icp'] ) . '</span>' : ''; ?></div>
      <div><a href="<?php echo esc_url( home_url( '/certs/' ) ); ?>">质检档案</a> · <a href="<?php echo esc_url( home_url( '/b2b/' ) ); ?>">企业集采</a> · <a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">到访预约</a></div>
    </div>
  </div>
</footer>

<!-- 询价单抽屉 -->
<div class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="询价单">
  <div class="dr-h"><b>询价单</b><button id="drClose" aria-label="关闭">×</button></div>
  <div class="dr-b" id="drBody"><div class="dr-empty">询价单还是空的<br>在商品页面点「加入询价单」即可加入</div></div>
  <div class="dr-f"><button id="drSubmit">提交询价单</button><p>提交后清单自动填入下方表单，补充联系方式即可发送</p></div>
</div>

<!-- 商品详情弹窗 -->
<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="商品详情">
  <div class="mask" data-close></div>
  <div class="panel">
    <button class="pn-close" data-close aria-label="关闭">×</button>
    <div class="pn-img">
      <div class="pv-wrap">
        <div class="pv-stage" id="pvStage"><img id="pImg" src="" alt=""></div>
        <div class="pv-thumbs" id="pvThumbs">
          <button class="on" data-view="1">整体</button>
          <button data-view="2">质地</button>
          <button data-view="3">细节</button>
        </div>
      </div>
    </div>
    <div class="pn-body">
      <span class="eyebrow" id="pTag"></span>
      <h2 id="pTitle"></h2>
      <div class="p-tags" id="pTags"></div>
      <div id="pDesc"></div>
      <div class="p-sec" id="pSpecWrap"><div class="p-sec-t">规格</div><div class="p-spec-sel" id="pSpecSel"></div><div class="p-spec-note" id="pSpecNote"></div></div>
      <div class="p-sec"><div class="p-sec-t">风味与质地</div><div class="meter" id="pMeter"></div><p class="meter-note" id="pMeterNote"></p></div>
      <div class="p-sec"><div class="p-sec-t">更多信息</div><div class="p-acc2" id="pAcc"></div></div>
      <div class="p-cross" id="pCross"></div>
      <a class="pd-link" id="pDetail" href="<?php echo esc_url( home_url( '/' ) ); ?>">查看完整规格与说明 →</a>
      <div class="pn-cta">
        <button class="pri" id="pAdd">加入询价单</button>
        <a class="sec2" href="tel:<?php echo esc_attr( $site['phone_tel'] ); ?>">电话咨询</a>
      </div>
      <div class="pd-bar"><button data-close>返回</button><button class="pri" id="pAdd2">加入询价单</button></div>
    </div>
  </div>
</div>

<!-- 视频弹窗 -->
<div class="vmodal" id="vmodal" role="dialog" aria-modal="true" aria-label="视频播放">
  <button class="vclose" id="vclose" aria-label="关闭">×</button>
  <video id="vplayer" controls playsinline preload="none" webkit-playsinline></video>
</div>

<!-- 证书灯箱 -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="证照详情">
  <div class="lb-inner">
    <button class="lb-close" id="lbClose" aria-label="关闭">×</button>
    <div class="lh" id="lbH"></div>
    <div class="ls" id="lbS"></div>
    <dl class="lb-meta" id="lbMeta"></dl>
    <div class="lc" id="lbC"></div>
    <img class="lb-img" id="lbImg" alt="证照扫描件">
    <div class="lb-slot"><b>证照核验</b>扫描件含批次与编号信息，可向商务索取原件核验</div>
    <div class="lb-seal">霞拔牛场<br>质检专用</div>
  </div>
</div>

<!-- 微信客服 -->
<div class="wx-modal" id="wxModal" role="dialog" aria-modal="true" aria-label="微信客服">
  <div class="mask" data-wxclose></div>
  <div class="wx-card">
    <button class="wx-close" data-wxclose aria-label="关闭">×</button>
    <h3>微信联系</h3>
    <p>复制微信号，在微信中搜索添加</p>
    <div class="wx-id" id="wxId"><?php echo esc_html( $site['wx'] ); ?></div>
    <button class="wx-cp" id="wxCopy">复制微信号</button>
  </div>
</div>

<!-- 移动端底部导航 -->
<nav class="mnav" aria-label="移动端快捷联系">
  <div class="mnav-in">
    <a class="mn mn-call" href="tel:<?php echo esc_attr( $site['phone_tel'] ); ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5L16 12l4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4 6.2 2 2 0 0 1 6 4Z"/></svg>
      <span>打电话</span>
    </a>
    <button class="mn mn-wx" type="button" data-wxopen>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5c0 3.6-3.6 6.5-8 6.5-1 0-2-.1-2.9-.4L6 19.5l1-3.1A6.3 6.3 0 0 1 5 11.5C5 7.9 8.6 5 13 5s8 2.9 8 6.5Z"/></svg>
      <span>加微信</span>
    </button>
    <a class="mn" href="<?php echo esc_url( home_url( '/beef/#product' ) ); ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 8c0-2 1.5-4 3.5-4S12 6 12 6s1.5-2 3.5-2S19 6 19 8c0 5-3 11-7 11S5 13 5 8Z"/></svg>
      <span>看牛肉</span>
    </a>
  </div>
</nav>

<div class="toast" id="toast"></div>
<?php wp_footer(); ?>
</body>
</html>
