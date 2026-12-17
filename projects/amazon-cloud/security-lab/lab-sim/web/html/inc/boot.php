<?php
/**
 * 教学靶场 · 引导文件（公开版）
 *
 * 这里只保留架构骨架：配置读取、数据库表结构、会话与计分接口。
 * 教学环境内部逻辑（种子数据、关卡判定、编号生成等）公开版省略，
 * 完整版只在本地教学环境运行。所有配置走环境变量，不要把真实值写进代码。
 */
date_default_timezone_set('Asia/Shanghai');

define('XB_SITE', getenv('XB_SITE') ?: 'demo');
define('XB_DATA', getenv('XB_DATA_DIR') ?: (__DIR__ . '/../../data'));
define('XB_NAME', getenv('XB_SITE_NAME') ?: '示例农场');

if (!is_dir(XB_DATA)) @mkdir(XB_DATA, 0775, true);

require_once __DIR__ . '/lore.php';

/* ---------- 关卡编号（公开版占位） ---------- */
function xb_tokens() {
    // 教学环境内部逻辑，公开版省略：真实编号由部署环境注入。
    return [];
}

function xb_flag($n) {
    return 'flag{REDACTED}';
}

function xb_lore_body($l) {
    return $l['body'] ?? '';
}

/* ---------- 数据库 ---------- */
function xb_db() {
    static $db = null;
    if ($db) return $db;
    $db = new PDO('sqlite:' . XB_DATA . '/lab.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}

function xb_boot() {
    $db = xb_db();
    // 只保留表结构展示；种子数据在教学环境内部初始化，公开版不带。
    $db->exec("CREATE TABLE IF NOT EXISTS users(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT, password_hash TEXT, role TEXT, cname TEXT, phone TEXT,
        created TEXT, status TEXT DEFAULT '正常'
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS products(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        cat TEXT, name TEXT, spec TEXT, price REAL,
        img TEXT, intro TEXT, origin TEXT, stock INTEGER DEFAULT 0
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS messages(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT, contact TEXT, content TEXT, created TEXT, approved INTEGER DEFAULT 0
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS orders(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        owner TEXT, product TEXT, amount REAL, status TEXT, note TEXT, created TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS logs(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        seq INTEGER, author TEXT, title TEXT, teaser TEXT, created TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS config(
        id INTEGER PRIMARY KEY AUTOINCREMENT, k TEXT, v TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS oplog(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        who TEXT, act TEXT, detail TEXT, ip TEXT, ua TEXT, created TEXT
    )");
}

/* ---------- 会话 ---------- */
function xb_session() {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function xb_admin() {
    return (($_SESSION['role'] ?? '') === 'admin');
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* ---------- 计分 ---------- */
function xb_score_file() { return XB_DATA . '/score.json'; }

function xb_score_read() {
    $f = xb_score_file();
    if (!is_file($f)) return ['solved' => [], 'log' => []];
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j) ? $j + ['solved' => [], 'log' => []] : ['solved' => [], 'log' => []];
}

function xb_score_write($d) {
    @file_put_contents(xb_score_file(), json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

function xb_solved() {
    $d = xb_score_read();
    return count(array_unique($d['solved']));
}

function xb_extra_solved() {
    return [];
}

/* ---------- 后台辅助 ---------- */
function xb_oplog($act, $detail = '') {
    try {
        $st = xb_db()->prepare("INSERT INTO oplog(who,act,detail,ip,ua,created) VALUES(?,?,?,?,?,?)");
        $st->execute([
            $_SESSION['name'] ?? 'guest', $act, $detail,
            $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '', date('Y-m-d H:i:s'),
        ]);
    } catch (Exception $e) {}
}

function xb_setting($k, $default = '') {
    try {
        $st = xb_db()->prepare("SELECT v FROM config WHERE k=?");
        $st->execute([$k]);
        $v = $st->fetchColumn();
        return $v === false ? $default : $v;
    } catch (Exception $e) { return $default; }
}

function xb_setting_set($k, $v) {
    $db = xb_db();
    $st = $db->prepare("SELECT COUNT(*) FROM config WHERE k=?");
    $st->execute([$k]);
    if ($st->fetchColumn()) {
        $db->prepare("UPDATE config SET v=? WHERE k=?")->execute([$v, $k]);
    } else {
        $db->prepare("INSERT INTO config(k,v) VALUES(?,?)")->execute([$k, $v]);
    }
}

function xb_archive_codes() {
    // 教学环境内部逻辑，公开版省略。
    return [];
}

/* ---------- 关卡目录（只留方向，不给提示） ---------- */
function xb_levels() {
    return [
        1  => ['信息收集', '', 5,  ''],
        2  => ['弱口令', '', 10, ''],
        3  => ['登录绕过', '', 10, ''],
        4  => ['SQL 注入', '', 15, ''],
        5  => ['反射型 XSS', '', 5,  ''],
        6  => ['存储型 XSS', '', 20, ''],
        7  => ['文件上传', '', 20, ''],
        8  => ['命令注入', '', 15, ''],
        9  => ['文件读取', '', 10, ''],
        10 => ['越权访问', '', 10, ''],
        11 => ['SSRF', '', 15, ''],
        12 => ['源码泄露', '', 10, ''],
    ];
}

xb_session();
xb_boot();
