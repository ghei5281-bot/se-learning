<?php
/** 页面外壳：页头 / 页脚 / 内部页通用样式
 *  子目录页面（admin/）先设置 $XB_BASE = '../'，保证相对路径正确。
 */
function base() { return isset($GLOBALS['XB_BASE']) ? $GLOBALS['XB_BASE'] : ''; }

function page_head($title) {
    $b = base();
    $t = $title ? h($title) . ' · ' . h(XB_NAME) : h(XB_NAME);
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . $t . '</title>'
       . '<link rel="icon" type="image/svg+xml" href="' . $b . 'assets/favicon.svg">'
       . '<link rel="stylesheet" href="' . $b . 'assets/site.css">'
       . '<link rel="stylesheet" href="' . $b . 'assets/lab.css">'
       . '<link rel="stylesheet" href="' . $b . 'assets/showcase-lab.css">'
       . '</head><body>';
    echo '<header id="hdr"><div class="navwrap"><div class="wrap nav">'
       . '<a href="' . $b . 'index.html" class="brand">'
       . '<svg class="mk" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="19" fill="#2D5A27"/>'
       . '<path d="M11 26c0-5 4-9 9-9s9 4 9 9" stroke="#8FBF7A" stroke-width="2" stroke-linecap="round"/>'
       . '<circle cx="15.5" cy="14" r="2.4" fill="#8FBF7A"/><circle cx="24.5" cy="14" r="2.4" fill="#8FBF7A"/></svg>'
       . '<span>' . h(XB_NAME) . '</span></a>'
       . '<nav class="nav-links">'
       . '<a href="' . $b . 'index.html">首页</a>'
       . '<a href="' . $b . 'products.php?cat=beef">牛肉</a>'
       . '<a href="' . $b . 'products.php?cat=tea">茶油</a>'
       . '<a href="' . $b . 'checkout.php">下单</a>'
       . '<a href="' . $b . 'message.php">留言板</a>'
       . '<a href="' . $b . 'login.php">会员中心</a>'
       . '</nav>'
       . '<div class="nav-right"><a href="tel:YOUR_PHONE" class="nav-tel">137 0000 0000</a></div>'
       . '</div></div></header>';
    echo '<main class="lab-main"><div class="wrap">';
}

function page_foot() {
    $b = base();
    echo '</div></main>';
    echo '<footer><div class="wrap"><div class="f-top">'
       . '<div class="f-brand"><div class="brand"><i></i>' . h(XB_NAME) . '</div>'
       . '<p>福建省福州市永泰县霞拔乡。西门塔尔牛生态栏养、霞拔茶山高山油茶。</p>'
       . '<div class="f-tel">137 0000 0000<small>订购热线 · 08:00–20:00</small></div></div>'
       . '<div class="f-col"><h4>生态肉牛</h4><a href="' . $b . 'products.php?cat=beef">牛肉部位</a></div>'
       . '<div class="f-col"><h4>霞拔茶山</h4><a href="' . $b . 'products.php?cat=tea">山茶油</a></div>'
       . '<div class="f-col"><h4>庄园</h4><a href="' . $b . 'message.php">留言板</a>'
       . '<a href="' . $b . 'download.php">资料下载</a><a href="' . $b . 'order.php">订单查询</a>'
       . '<a href="' . $b . 'monitor.php">农场监控</a><a href="' . $b . 'cards.php">事故卡</a></div>'
       . '</div><div class="f-bot"><div>© 2026 ' . h(XB_NAME) . '</div>'
       . '<div><a href="' . $b . 'download.php">质检档案</a></div></div></div></footer>';
    echo '</body></html>';
}

/** 顶部提示条 */
function xb_notice() {
    $b = base();
    $n = xb_solved();
    echo '<div class="lab-bar"><span>教学练习 · 已通过 <b>' . $n . '/12</b></span>'
       . '<span><a href="' . $b . 'score.php">验收记录</a> · <a href="' . $b . 'egg.php">工作日志</a></span>'
       . '</div>';
}
