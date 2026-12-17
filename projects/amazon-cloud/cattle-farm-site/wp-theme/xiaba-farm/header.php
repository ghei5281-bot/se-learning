<?php
/**
 * 页头：便民条 + 主导航 + 询价单按钮。
 * 视觉结构对应 v8 的 gen.header()，导航链接改用 WP 固定链接。
 */
$site = xb_site();
$active = xb_active_section();
/**
 * 主导航。分类按「买家要做什么」，不按内容组织方式。
 *   我要买 → 牛肉 / 茶油    我要采购 → 批发合作
 *   我要验货 → 品质与证照    我要了解 → 庄园手册    我要来 → 到访与联系
 *
 * 两条规矩（改导航前先读）：
 * 1) 下拉只放真实独立页面，不放页内锚点——锚点属于落地页自己的目录，
 *    放进全站导航会造成「点了没换页」的假层级。
 * 2) 近义入口合并为一个顶级项（采购供货＋企业集采 → 批发合作）。
 * 本数组必须与 bovine-site/_build/gen.py 的 NAV 保持一致。
 */
$nav = array(
	'home'    => array( '首页', home_url( '/' ) ),
	'beef'    => array( '牛肉', home_url( '/beef/' ) ),
	'tea'     => array( '茶油', home_url( '/tea/' ) ),
	'supply'  => array( '批发合作', home_url( '/supply/' ), array(
		array( '规格 · 报价 · 交期', home_url( '/supply/' ) ),
		array( '企业集采与定制', home_url( '/b2b/' ) ),
	) ),
	'certs'   => array( '品质与证照', home_url( '/certs/' ) ),
	'journal' => array( '庄园手册', home_url( '/learn/' ), array(
		array( '煎烤食谱', home_url( '/kitchen/' ) ),
		array( '买肉买油常识', home_url( '/learn/' ) ),
		array( '节气日志', home_url( '/journal/' ) ),
		array( '庄园对话', home_url( '/talk/' ) ),
	) ),
	'visit'   => array( '到访与联系', home_url( '/visit/' ) ),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
/* 开场遮罩：仅首次访问（localStorage），1.1s 自动淡出，任意操作可跳过。
   与静态站 _build/gen.py 的 INTRO 常量保持一致，改一处需同步另一处。
   护栏见 docs/06-需求确认清单.md §12.1。 */
?>
<script>
(function(){
  var KEY='xbIntroSeen';
  try{
    if(localStorage.getItem(KEY)) return;
    if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    localStorage.setItem(KEY,'1');
  }catch(e){ return; }   /* 隐私模式取不到存储就不播，宁可少播不可挡路 */

  var d=document.createElement('div');
  d.id='xbIntro';
  d.setAttribute('aria-hidden','true');
  d.innerHTML='<svg class="xi-mk" viewBox="0 0 40 40" fill="none">'
    +'<circle cx="20" cy="20" r="19" fill="#2D5A27"/>'
    +'<path d="M11 26c0-5 4-9 9-9s9 4 9 9" stroke="#8FBF7A" stroke-width="2" stroke-linecap="round"/>'
    +'<circle cx="15.5" cy="14" r="2.4" fill="#8FBF7A"/>'
    +'<circle cx="24.5" cy="14" r="2.4" fill="#8FBF7A"/></svg>'
    +'<div class="xi-tx"><b>福州霞拔牛场</b><span>西门塔尔栏养肉牛 · 高山茶籽</span></div>'
    +'<div class="xi-ln"></div>';

  function kill(){
    if(!d||!d.parentNode) return;
    d.parentNode.removeChild(d);
    document.removeEventListener('pointerdown',kill);
    document.removeEventListener('keydown',kill);
    window.removeEventListener('wheel',kill);
    window.removeEventListener('touchstart',kill);
  }

  function mount(){
    if(!document.body) return setTimeout(mount,10);
    document.body.appendChild(d);
    /* 跳过：任何主动操作都比看动画优先 */
    document.addEventListener('pointerdown',kill);
    document.addEventListener('keydown',kill);
    window.addEventListener('wheel',kill);
    window.addEventListener('touchstart',kill);
    setTimeout(kill,1200);          /* 护栏②：硬上限 1.2s */
  }
  mount();
  setTimeout(kill,3000);            /* 护栏④：兜底，任何异常都不留遮罩 */
})();
</script>
<div id="prog"></div>
<header id="hdr">
  <div class="topbar">
    <div class="wrap topbar-in">
      <span><i class="tb-dot"></i><span id="tb-date"><?php echo esc_html( date_i18n( 'Y年n月j日 l', current_time( 'timestamp' ) ) ); ?></span></span>
      <?php $xbw = xb_get_weather(); if ( $xbw && ! empty( $xbw['desc'] ) ) : ?>
      <span><i class="tb-dot"></i><span id="tb-weather">福州 <?php echo esc_html( $xbw['desc'] . ' ' . $xbw['temp'] . '°C' ); ?></span></span>
      <?php else : ?>
      <span><i class="tb-dot"></i><span id="tb-weather">福建 · 福州</span></span>
      <?php endif; ?>
      <span><i class="tb-dot"></i><span id="tb-loc">生态肉牛 · 高山茶籽</span></span>
    </div>
  </div>
  <div class="navwrap">
    <div class="wrap nav">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
        <svg class="mk" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="19" fill="#2D5A27"/><path d="M11 26c0-5 4-9 9-9s9 4 9 9" stroke="#8FBF7A" stroke-width="2" stroke-linecap="round"/><circle cx="15.5" cy="14" r="2.4" fill="#8FBF7A"/><circle cx="24.5" cy="14" r="2.4" fill="#8FBF7A"/></svg>
        <span>福州霞拔牛场</span>
      </a>
      <nav class="nav-links" id="navlinks">
<?php foreach ( $nav as $key => $item ) :
	$label = $item[0];
	$href  = $item[1];
	$subs  = isset( $item[2] ) ? $item[2] : array();
	$on    = ( $key === $active );
	$style = $on ? ' style="color:var(--green);font-weight:500"' : '';
	if ( $subs ) : ?>
        <div class="dd">
          <button type="button" aria-expanded="false"<?php echo $style; ?>><?php echo esc_html( $label ); ?>
            <svg class="caret" viewBox="0 0 10 6" width="9" height="6" fill="none" style="transition:transform .25s"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3"/></svg>
          </button>
          <div class="dd-menu"><div class="mh">栏目导航</div><?php foreach ( $subs as $s ) echo '<a href="' . esc_url( $s[1] ) . '">' . esc_html( $s[0] ) . '</a>'; ?></div>
        </div>
<?php else : ?>
        <a href="<?php echo esc_url( $href ); ?>"<?php echo $style; ?>><?php echo esc_html( $label ); ?></a>
<?php endif; endforeach; ?>
      </nav>
      <div class="nav-right">
        <a href="tel:<?php echo esc_attr( $site['phone_tel'] ); ?>" class="nav-tel">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
          <?php echo esc_html( $site['phone_display'] ); ?>
        </a>
        <button class="cart-btn" id="cartBtn" aria-label="询价单">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M6 6h15l-1.5 9h-12L6 6Z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.6"/><circle cx="18" cy="20" r="1.6"/></svg>
          <span class="cart-n" id="cartN" style="display:none">0</span>
        </button>
        <button class="burger" id="burger" aria-label="菜单"><i></i><i></i><i></i></button>
      </div>
    </div>
  </div>
</header>
