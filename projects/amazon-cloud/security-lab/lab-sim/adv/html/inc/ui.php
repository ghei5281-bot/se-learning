<?php
function base() { return isset($GLOBALS['XB_BASE']) ? $GLOBALS['XB_BASE'] : ''; }

function ui_head($title, $on = '') {
    $b = base();
    $u = $_SESSION['cname'] ?? '';
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . h($title) . ' · 霞拔会员系统</title>'
       . '<link rel="stylesheet" href="' . $b . 'assets/adv.css"></head><body>';

    if (session_status() !== PHP_SESSION_ACTIVE || empty($_SESSION['uid'])) {
        echo '<div style="max-width:380px;margin:9vh auto;padding:0 20px">';
        return;
    }

    $menus = [
        'dash'   => ['概览', $b . 'index.php'],
        'orders' => ['订单', '#'],
        'import' => ['报表', '#'],
        'api'    => ['工具', '#'],
        'reset'  => ['账号', '#'],
    ];
    echo '<div class="shell"><aside class="side">'
       . '<div class="logo"><i></i>霞拔会员系统</div>'
       . '<div class="ver">教学演示环境</div><nav>';
    foreach ($menus as $k => $m) {
        echo '<a class="' . ($on === $k ? 'on' : '') . '" href="' . $m[1] . '">' . $m[0] . '</a>';
    }
    echo '</nav></aside><div class="main">'
       . '<div class="top"><b>' . h($title) . '</b>'
       . '<span>' . h($u) . ' · <a href="' . $b . 'index.php?out=1">退出</a></span></div>'
       . '<div class="body">';
}

function ui_foot() {
    if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['uid'])) {
        echo '</div></div></div>';
    } else {
        echo '</div>';
    }
    echo '</body></html>';
}