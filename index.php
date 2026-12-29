<?php
// Okul Gazetesi Arşivi — dışarıya kapalı, tek dosyalık haber arşivi (PHP 7.4+ ve SQLite)
const SETUP_TOKEN = '__SETUP_TOKEN__';
const SITE_NAME = 'Giresun Mesleki ve Teknik Anadolu Lisesi Okul Gazetesi Veri Tabanı Sistemi';
const MAX_FILE = 104857600; // dosya başına 100 MB
const AYLAR = ['', 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
const PERMS = [
    'news' => 'Haber ekleyebilir (metin)',
    'photo' => 'Fotoğraf ve video ekleyebilir',
    'doc' => 'Belge ekleyebilir (PDF, Word, Excel…)',
    'manage' => 'Başkalarının haberlerini düzenleyip silebilir',
];
const KIND_EXT = [
    'media' => ['jpg' => 'image', 'jpeg' => 'image', 'png' => 'image', 'gif' => 'image', 'webp' => 'image',
        'mp4' => 'video', 'webm' => 'video', 'mov' => 'video', 'm4v' => 'video'],
    'docs' => ['pdf' => 'doc', 'doc' => 'doc', 'docx' => 'doc', 'xls' => 'doc', 'xlsx' => 'doc', 'ppt' => 'doc',
        'pptx' => 'doc', 'odt' => 'doc', 'ods' => 'doc', 'odp' => 'doc', 'rtf' => 'doc', 'txt' => 'doc', 'csv' => 'doc'],
];
const MIMES = [
    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp',
    'mp4' => 'video/mp4', 'm4v' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime',
    'pdf' => 'application/pdf',
];

ini_set('display_errors', '0');
foreach (['pdo_sqlite', 'mbstring'] as $ext) {
    if (!extension_loaded($ext)) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        exit("Sunucuda gerekli PHP eklentisi eksik: $ext\ncPanel > Select PHP Version (veya MultiPHP INI Düzenleyicisi) bölümünden etkinleştirin.");
    }
}
// İlk çalışmada klasör ayarlarını kendisi oluşturur (yoksa)
if (!is_file(__DIR__ . '/.htaccess')) {
    @file_put_contents(__DIR__ . '/.htaccess', "Options -Indexes\n<IfModule mod_headers.c>\nHeader always set X-Robots-Tag \"noindex, nofollow\"\n</IfModule>\n<FilesMatch \"\\.(sqlite|log|bak)$\">\nRequire all denied\n</FilesMatch>\n");
}
if (!is_file(__DIR__ . '/.user.ini')) {
    @file_put_contents(__DIR__ . '/.user.ini', "upload_max_filesize = 100M\npost_max_size = 120M\nmax_execution_time = 300\nmax_input_time = 300\nmemory_limit = 256M\n");
}
date_default_timezone_set('Europe/Istanbul');
mb_internal_encoding('UTF-8');

/* ---------- Altyapı ---------- */
function data_dir()
{
    static $d = null;
    if ($d) return $d;
    foreach ([dirname(__DIR__) . '/gazete_data', __DIR__ . '/_veri'] as $c) {
        if ((@is_dir($c) || @mkdir($c, 0750, true)) && @is_writable($c)) { $d = $c; break; }
    }
    if (!$d) { http_response_code(500); exit('Veri klasörü oluşturulamadı.'); }
    foreach (['uploads', 'sessions'] as $s) { if (!is_dir("$d/$s")) @mkdir("$d/$s", 0750, true); }
    if (substr($d, 0, strlen(__DIR__)) === __DIR__) @file_put_contents("$d/.htaccess", "Require all denied\n");
    return $d;
}

function db()
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . data_dir() . '/gazete.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA busy_timeout=8000; PRAGMA foreign_keys=ON;');
    $pdo->exec("CREATE TABLE IF NOT EXISTS users(
        id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT NOT NULL UNIQUE COLLATE NOCASE, name TEXT NOT NULL,
        pass TEXT NOT NULL, role TEXT NOT NULL DEFAULT 'user', active INTEGER NOT NULL DEFAULT 1,
        p_news INTEGER NOT NULL DEFAULT 0, p_photo INTEGER NOT NULL DEFAULT 0, p_doc INTEGER NOT NULL DEFAULT 0,
        p_manage INTEGER NOT NULL DEFAULT 0, created_at INTEGER, last_login INTEGER);
    CREATE TABLE IF NOT EXISTS news(
        id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, body TEXT NOT NULL, news_date TEXT NOT NULL,
        author TEXT, user_id INTEGER REFERENCES users(id) ON DELETE SET NULL, created_at INTEGER, updated_at INTEGER);
    CREATE TABLE IF NOT EXISTS files(
        id INTEGER PRIMARY KEY AUTOINCREMENT, news_id INTEGER NOT NULL REFERENCES news(id) ON DELETE CASCADE,
        kind TEXT NOT NULL, orig TEXT NOT NULL, stored TEXT NOT NULL, size INTEGER, created_at INTEGER);
    CREATE TABLE IF NOT EXISTS attempts(id INTEGER PRIMARY KEY AUTOINCREMENT, ip TEXT, username TEXT, ts INTEGER);
    CREATE TABLE IF NOT EXISTS log(id INTEGER PRIMARY KEY AUTOINCREMENT, ts INTEGER, who TEXT, action TEXT);
    CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY, v TEXT);
    CREATE TABLE IF NOT EXISTS links(id INTEGER PRIMARY KEY AUTOINCREMENT, news_id INTEGER NOT NULL REFERENCES news(id) ON DELETE CASCADE, yt TEXT NOT NULL);
    CREATE TABLE IF NOT EXISTS gonderi(id INTEGER PRIMARY KEY AUTOINCREMENT, ad TEXT NOT NULL, soyad TEXT NOT NULL, sinif TEXT NOT NULL,
        tur TEXT NOT NULL, title TEXT NOT NULL, body TEXT NOT NULL, photos TEXT NOT NULL DEFAULT '', ip TEXT NOT NULL DEFAULT '', ts INTEGER NOT NULL);
    CREATE INDEX IF NOT EXISTS links_news ON links(news_id);
    CREATE INDEX IF NOT EXISTS news_date ON news(news_date);
    CREATE INDEX IF NOT EXISTS files_news ON files(news_id);");
    $have = [];
    foreach ($pdo->query('PRAGMA table_info(news)') as $c) $have[$c['name']] = 1;
    foreach (['scope' => "TEXT NOT NULL DEFAULT ''", 'etype' => "TEXT NOT NULL DEFAULT ''", 'etype_other' => "TEXT NOT NULL DEFAULT ''", 'awarded' => 'INTEGER NOT NULL DEFAULT 0', 'degree' => "TEXT NOT NULL DEFAULT ''", 'students' => "TEXT NOT NULL DEFAULT ''", 'teachers' => "TEXT NOT NULL DEFAULT ''"] as $col => $def)
        if (!isset($have[$col])) $pdo->exec("ALTER TABLE news ADD COLUMN $col $def");
    $have = [];
    foreach ($pdo->query('PRAGMA table_info(gonderi)') as $c) $have[$c['name']] = 1;
    if (!isset($have['docs'])) $pdo->exec("ALTER TABLE gonderi ADD COLUMN docs TEXT NOT NULL DEFAULT ''");
    return $pdo;
}
function q($sql, array $a = []) { $s = db()->prepare($sql); $s->execute($a); return $s; }
function row($sql, array $a = []) { $r = q($sql, $a)->fetch(); return $r ?: null; }
function rows($sql, array $a = []) { return q($sql, $a)->fetchAll(); }

const SETTING_DEFAULTS = ['max_photos' => 5, 'max_videos' => 2, 'max_video_mb' => 50, 'max_docs' => 5];
function setting($k)
{
    static $c = null;
    if ($c === null) { $c = SETTING_DEFAULTS; foreach (rows('SELECT k,v FROM settings') as $r) if (isset($c[$r['k']])) $c[$r['k']] = (int)$r['v']; }
    return $c[$k];
}
function limits() { return ['image' => setting('max_photos'), 'video' => setting('max_videos'), 'doc' => setting('max_docs'), 'video_mb' => setting('max_video_mb')]; }
function ntfy_topic($create = true)
{
    $r = row('SELECT v FROM settings WHERE k=?', ['ntfy_topic']);
    if ($r) return preg_match('/^[A-Za-z0-9_-]{8,64}$/', (string)$r['v']) ? $r['v'] : '';
    if (!$create) return '';
    $t = 'gazete-' . bin2hex(random_bytes(10));
    q('INSERT OR REPLACE INTO settings(k,v) VALUES(?,?)', ['ntfy_topic', $t]);
    return $t;
}
function ntfy_send($title, $msg, $click = '')
{
    $t = ntfy_topic();
    if ($t === '' || !function_exists('curl_init')) return;
    $h = ['Title: =?UTF-8?B?' . base64_encode($title) . '?=', 'Priority: default', 'Tags: newspaper'];
    if ($click !== '') $h[] = 'Click: ' . $click;
    $c = curl_init('https://ntfy.sh/' . $t);
    curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $msg, CURLOPT_HTTPHEADER => $h, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4, CURLOPT_CONNECTTIMEOUT => 3]);
    @curl_exec($c);
    @curl_close($c);
}
function notify($subject, array $lines, $click = '')
{
    try { ntfy_send($subject, implode("\n", array_slice($lines, 1, 2)), $click); } catch (Throwable $e) { /* bildirim başarısız olsa da işlem sürer */ }
}
function news_url($id)
{
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/')), '/');
    return 'https://' . $host . $dir . '/?p=news&id=' . (int)$id;
}
function logit($m) { $u = me(); q('INSERT INTO log(ts,who,action) VALUES(?,?,?)', [time(), $u ? $u['username'] : '-', $m]); }

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function go($u) { header('Location: ' . $u); exit; }
function flash($m = null, $t = 'ok')
{
    if ($m !== null) { $_SESSION['fl'] = [$m, $t]; return null; }
    $f = isset($_SESSION['fl']) ? $_SESSION['fl'] : null;
    unset($_SESSION['fl']);
    return $f;
}
function csrf() { if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(20)); return $_SESSION['t']; }
function csrf_field() { return '<input type="hidden" name="_t" value="' . e(csrf()) . '">'; }
function check_csrf()
{
    $t = isset($_POST['_t']) ? (string)$_POST['_t'] : '';
    if (!hash_equals(isset($_SESSION['t']) ? $_SESSION['t'] : '', $t)) {
        http_response_code(400);
        exit('Oturum doğrulanamadı. Sayfayı yenileyip tekrar deneyin.');
    }
}
function is_post() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function is_xhr() { return (isset($_SERVER['HTTP_X_REQUESTED_WITH']) ? $_SERVER['HTTP_X_REQUESTED_WITH'] : '') === 'xhr'; }
function json_out($a) { header('Content-Type: application/json; charset=utf-8'); echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }

function tr_date($d) { $t = strtotime((string)$d); return $t ? date('j', $t) . ' ' . AYLAR[(int)date('n', $t)] . ' ' . date('Y', $t) : ''; }
function tr_month($ym) { $p = explode('-', $ym); return AYLAR[(int)$p[1]] . ' ' . $p[0]; }
function fold($s) { return mb_strtolower(strtr((string)$s, ['İ' => 'i', 'I' => 'ı']), 'UTF-8'); }
function slug($s)
{
    $s = strtr((string)$s, ['ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u', 'Ç' => 'c', 'Ğ' => 'g', 'İ' => 'i', 'I' => 'i', 'Ö' => 'o', 'Ş' => 's', 'Ü' => 'u']);
    $s = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
    return substr($s !== '' ? $s : 'haber', 0, 50);
}
function human_size($b) { return $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : max(1, round($b / 1024)) . ' KB'; }
function fmt_body($s)
{
    $h = e($s);
    return preg_replace_callback('~https?://[^\s<]+~u', function ($m) {
        $u = $m[0]; $trail = '';
        while ($u !== '' && strpos('.,;:!?)', substr($u, -1)) !== false) { $trail = substr($u, -1) . $trail; $u = substr($u, 0, -1); }
        return '<a href="' . $u . '" target="_blank" rel="noopener noreferrer nofollow">' . $u . '</a>' . $trail;
    }, $h);
}

/* ---------- Oturum ve yetki ---------- */
function pass_mark($hash) { return substr(hash('sha256', $hash), 0, 32); }
function me($refresh = false)
{
    static $u = false;
    if ($refresh) $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) $u = row('SELECT * FROM users WHERE id=? AND active=1', [(int)$_SESSION['uid']]);
        // Şifre değişince diğer cihazlardaki açık oturumlar geçersiz olur
        if ($u) {
            if (empty($_SESSION['ph'])) $_SESSION['ph'] = pass_mark($u['pass']);
            elseif (!hash_equals($_SESSION['ph'], pass_mark($u['pass']))) { unset($_SESSION['uid'], $_SESSION['ph']); $u = null; }
        }
    }
    return $u;
}
function can($perm)
{
    $u = me();
    if (!$u) return false;
    return $u['role'] === 'admin' || !empty($u['p_' . $perm]);
}
function is_admin() { $u = me(); return $u && $u['role'] === 'admin'; }
function need_login() { if (!me()) go('?p=login'); }
function need_admin() { need_login(); if (!is_admin()) fail(403, 'Bu sayfaya erişim yetkiniz yok.'); }
function can_edit_news($n)
{
    $u = me();
    if (!$u) return false;
    if ($u['role'] === 'admin' || $u['p_manage']) return true;
    return $u['p_news'] && (int)$n['user_id'] === (int)$u['id'];
}

/* ---------- Küçük yardımcılar ---------- */
const LOGO_B64 = 'iVBORw0KGgoAAAANSUhEUgAAASwAAAEsCAMAAABOo35HAAABUWlDQ1BJQ0MgUHJvZmlsZQAAeJx9kL9LAmEcxj+nhWA2RA0NDTdFwxWiQS0NahBFw2EFatN5/gS1l7uLENr6B4T+gwqa25IGGxsagqgpamtqKmgpeePuDI2oZ3k/PO/Dw5cHApOGELUhoN5wrPRKUs1kc2roGQUFT4Zpi4Sur7v8/f7U+72fvZ11u37//6twoWibwCcQNYXlgKIB+p4jXN4HJqxMNgdKy+Wyzycu530+9zKb6RQo14BqVowCKC+Alh/wywNcr+2avRvc6yPFxtaG2wNMsUwVG0ENgyYqOvE/8vNePsUOgiYWVcpUcFBJILyGIiqrNDCZQ0MlRpQYMXfn3n53vf20vnfwBEsdKeVF31vrwNkChNt9b2YRxkbgqi0My/CsIBAoleD1FEazMH4D4W27FI/510eSMPwo5ds0hA6h25Ly40jK7jEEH+Cy8QUDp2ITOrol5gAAAYBQTFRF3Z+cT2dmGxsbUVKGzefdw0lJXKNud5CQin6Jxi0qr0E9olRVt4B+y4F95+HsPklqsjAwurq6f39/wUE8KytdtD1DnJ3DQD1vQT6BpNmzAAD/P0A9AP8Awj1C/wD/4MO9/f79AAAAKSgoQ5VQtra2qKinmJeXx8fHbWln0Dcy1dXUHBsbNTeD/v7+6OjoioiHeHZ0NjY1SEdHWFdWO4lMIB4eISAeMzR3RIpUpZyb/f39IB4g/f39/Pz8oqCe/Pz8gX16WJdq/f39tsO7g4F9tTY1+/z8aKh4xbu6LS1wzObWvsHCwsG+uLnJZmFePZNOr0dH2PXmRkZ1h7eW5dzblqSbZJl0VIlkt9nFwb7CnaGhl8amoZ6h2+ridamFcIR0l5iwqtW4aGmQsmdnsFZVVleH5eDeQD5AQUA+ypWUQD49ebWKh4is1dbmYV5ddnaWOXpNzaims3Z1uePJxGZmlrqltYqKxVdYyXd16+vtYV5h4N/geXmkjMOcqKnG6snGrozEKwAAAIB0Uk5T//////////////////8T//8DAv////////8B/wH/Af/+AP//////////////Bf///////////////9D/jk7/b///sv///zD/////////////////////////////////////////////////////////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';
function logo_html($size = 40)
{
    return '<img class="logo" src="?p=logo" width="' . $size . '" height="' . $size . '" alt="Giresun Mesleki ve Teknik Anadolu Lisesi">';
}
function favicon_link() { return '<link rel="icon" type="image/png" href="?p=logo">'; }
function page_logo()
{
    while (ob_get_level()) ob_end_clean();
    header_remove('Cache-Control'); header_remove('Pragma'); header_remove('Expires'); header_remove('Set-Cookie');
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=604800');
    echo base64_decode(LOGO_B64);
    exit;
}
function icon($n)
{
    $p = [
        'image' => '<rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.6"/><path d="M4 18l5-5 4 4 3-3 4 4"/>',
        'video' => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M10 9.5v5l4.5-2.5z"/>',
        'doc' => '<path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4M10 12h5M10 16h5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
        'back' => '<path d="M15 5l-7 7 7 7"/>',
        'next' => '<path d="M9 5l7 7-7 7"/>',
        'upload' => '<path d="M12 16V5M7.5 9.5L12 5l4.5 4.5M5 19h14"/>',
    ];
    return '<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[$n] . '</svg>';
}
function excerpt($s, $n = 150)
{
    $t = trim(preg_replace('/\s+/u', ' ', preg_replace('~https?://\S+~u', '', (string)$s)));
    return mb_strlen($t) > $n ? rtrim(mb_substr($t, 0, $n)) . '…' : $t;
}
function by_of($n) { return trim((string)$n['author']) !== '' ? $n['author'] : (isset($n['uname']) ? (string)$n['uname'] : ''); }
function yt_id($url)
{
    $u = trim((string)$url);
    if ($u === '') return null;
    if (!preg_match('~^https?://~i', $u)) $u = 'https://' . $u;
    $p = @parse_url($u);
    if (!$p || empty($p['host'])) return null;
    $h = strtolower(preg_replace('/^(www\.|m\.|music\.)/', '', $p['host']));
    $id = null;
    if ($h === 'youtu.be') $id = trim(isset($p['path']) ? $p['path'] : '', '/');
    elseif ($h === 'youtube.com' || $h === 'youtube-nocookie.com') {
        $path = isset($p['path']) ? $p['path'] : '';
        if (preg_match('~^/(shorts|embed|live|v)/([A-Za-z0-9_-]{11})~', $path, $m)) $id = $m[2];
        elseif ($path === '/watch') { parse_str(isset($p['query']) ? $p['query'] : '', $qq); $id = isset($qq['v']) ? (string)$qq['v'] : null; }
    }
    $id = $id !== null ? substr($id, 0, 11) : null;
    return ($id !== null && preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) ? $id : null;
}
function counts_html($fs, $yt = 0)
{
    $c = ['image' => 0, 'video' => 0, 'doc' => 0];
    foreach ($fs as $f) $c[$f['kind']]++;
    $o = '';
    foreach (['image' => 'fotoğraf', 'video' => 'video', 'doc' => 'belge'] as $k => $l)
        if ($c[$k]) $o .= '<span class="c">' . icon($k) . $c[$k] . ' ' . $l . '</span>';
    if ($yt > 0) $o .= '<span class="c">' . icon('video') . $yt . ' YouTube</span>';
    return $o;
}
function rm_file($f)
{
    $d = data_dir();
    @unlink($d . '/uploads/' . basename($f['stored']));
    foreach ((array)glob($d . '/thumbs/' . pathinfo($f['stored'], PATHINFO_FILENAME) . '_*.jpg') as $t) @unlink($t);
}
function shrink_image($path, $max = 1800)
{
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !function_exists('imagecreatefromstring') || !function_exists('imagescale')) return;
    $info = @getimagesize($path);
    if (!$info || max($info[0], $info[1]) <= $max) return;
    if ($info[0] * $info[1] > 60000000) return;
    $im = @imagecreatefromstring((string)@file_get_contents($path));
    if (!$im) return;
    if (function_exists('exif_read_data') && ($ext === 'jpg' || $ext === 'jpeg')) {
        $ex = @exif_read_data($path);
        $o = isset($ex['Orientation']) ? (int)$ex['Orientation'] : 1;
        $deg = [3 => 180, 6 => -90, 8 => 90];
        if (isset($deg[$o])) { $r = @imagerotate($im, $deg[$o], 0); if ($r) $im = $r; }
    }
    $w = imagesx($im); $h = imagesy($im);
    $sc = $w >= $h ? @imagescale($im, $max) : @imagescale($im, (int)round($w * $max / $h), $max);
    if (!$sc) return;
    $tmp = $path . '.tmp';
    if ($ext === 'png') { imagesavealpha($sc, true); $ok = @imagepng($sc, $tmp, 7); }
    elseif ($ext === 'webp' && function_exists('imagewebp')) $ok = @imagewebp($sc, $tmp, 86);
    else $ok = @imagejpeg($sc, $tmp, 86);
    if ($ok && is_file($tmp) && filesize($tmp) > 0 && filesize($tmp) < filesize($path)) @rename($tmp, $path); else @unlink($tmp);
}
function thumb_path($f, $w)
{
    $src = data_dir() . '/uploads/' . basename($f['stored']);
    $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
    if ($f['kind'] !== 'image' || $ext === 'gif' || !function_exists('imagecreatefromstring') || !function_exists('imagejpeg') || !function_exists('imagescale')) return $src;
    $dir = data_dir() . '/thumbs';
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    $dst = $dir . '/' . pathinfo($src, PATHINFO_FILENAME) . '_' . $w . '.jpg';
    if (is_file($dst)) return $dst;
    $im = @imagecreatefromstring((string)@file_get_contents($src));
    if (!$im) return $src;
    if (function_exists('exif_read_data') && ($ext === 'jpg' || $ext === 'jpeg')) {
        $ex = @exif_read_data($src);
        $o = isset($ex['Orientation']) ? (int)$ex['Orientation'] : 1;
        $deg = [3 => 180, 6 => -90, 8 => 90];
        if (isset($deg[$o])) { $r = @imagerotate($im, $deg[$o], 0); if ($r) $im = $r; }
    }
    if (imagesx($im) > $w) { $sc = @imagescale($im, $w); if ($sc) $im = $sc; }
    $bg = imagecreatetruecolor(imagesx($im), imagesy($im));
    imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
    imagecopy($bg, $im, 0, 0, 0, 0, imagesx($im), imagesy($im));
    @imagejpeg($bg, $dst, 80);
    return is_file($dst) ? $dst : $src;
}

/* ---------- Sayfa iskeleti ---------- */
function css()
{
    return <<<'CSS'
:root{--bg:#F2F4F8;--surface:#fff;--ink:#0F1B33;--ink2:#46526B;--line:#E1E6EF;--navy:#14264D;--accent:#CF3720;--focus:#2B4BD6;--mark:#F2B01E;--r:14px;--rs:10px;
--ui:"Bricolage Grotesque","Segoe UI",system-ui,-apple-system,Arial,sans-serif;--read:"Source Serif 4",Georgia,"Times New Roman",serif}
*{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 var(--ui)}
img,video{max-width:100%}
a{color:inherit}
button,input,textarea,select{font:inherit;color:inherit}
:focus-visible{outline:3px solid var(--focus);outline-offset:2px}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.ic{flex:none}
.top{background:var(--surface);border-bottom:1px solid var(--line)}
.top .in{max-width:1080px;margin:0 auto;padding:10px 20px;display:flex;flex-wrap:wrap;align-items:center;gap:8px 22px}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;color:var(--navy);min-width:0}
.brand .logo{flex:none;border-radius:50%}
.bt{display:flex;flex-direction:column;line-height:1.12;min-width:0}
.bt small{font-size:12px;font-weight:600;color:var(--ink2)}
.bt b{font-size:1.1rem;font-weight:800;letter-spacing:-.015em}
.nav{display:flex;flex-wrap:wrap;gap:2px 4px}
.nav a{padding:7px 13px;border-radius:999px;text-decoration:none;font-weight:600;font-size:15px;color:var(--ink2)}
.nav a:hover{background:var(--bg);color:var(--ink)}
.nav a[aria-current]{background:var(--navy);color:#fff}
.who{display:flex;gap:10px;align-items:center;margin-left:auto}
.who form{margin:0}
.who .out{background:none;border:0;padding:6px 4px;font-weight:600;font-size:14px;color:var(--ink2);cursor:pointer;text-decoration:underline;text-underline-offset:3px}
.who .out:hover{color:var(--ink)}
.av{width:34px;height:34px;border-radius:50%;background:var(--navy);color:#fff;display:grid;place-items:center;font-weight:700;font-size:14px;text-decoration:none}
.wrap{max-width:1080px;margin:0 auto;padding:26px 20px 90px}
h1{font-size:clamp(2rem,6vw,3rem);line-height:1.05;letter-spacing:-.03em;font-weight:800;margin:0}
h2{font-size:1.25rem;line-height:1.2;letter-spacing:-.01em;margin:0 0 12px}
.sub{margin:6px 0 0;color:var(--ink2)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1.5px solid var(--line);background:var(--surface);color:var(--ink);border-radius:var(--rs);padding:10px 16px;font-weight:600;font-size:15px;cursor:pointer;text-decoration:none;line-height:1.2;min-height:44px}
.btn:hover{border-color:var(--ink2)}
.btn.primary{background:var(--accent);border-color:var(--accent);color:#fff}
.btn.primary:hover{background:#b32e19;border-color:#b32e19}
.btn.small{padding:6px 12px;min-height:36px;font-size:14px}
.btn.danger{color:var(--accent);border-color:#efc2b8}
.btn.danger:hover{border-color:var(--accent)}
.btn.danger.armed{background:var(--accent);color:#fff;border-color:var(--accent)}
.btn:disabled{opacity:.55;cursor:default}
.row{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
.phead{display:flex;flex-wrap:wrap;gap:14px;align-items:flex-end;justify-content:space-between;margin:0 0 22px}
.finder{margin:0 0 14px}
.sbox{display:flex;align-items:center;gap:8px;background:var(--surface);border:1.5px solid var(--line);border-radius:999px;padding:4px 4px 4px 16px;max-width:560px}
.sbox:focus-within{border-color:var(--focus);box-shadow:0 0 0 3px rgba(43,75,214,.18)}
.sbox input{flex:1;min-width:0;border:0;background:none;outline:none;font-size:16px;padding:8px 0}
.chips{display:flex;gap:8px;overflow-x:auto;padding:2px 0 8px;margin:0 0 20px;scrollbar-width:thin}
.chip{flex:none;padding:7px 14px;border-radius:999px;background:var(--surface);border:1.5px solid var(--line);font-weight:600;font-size:14px;text-decoration:none;color:var(--ink2)}
.chip:hover{border-color:var(--ink2);color:var(--ink)}
.chip[aria-current]{background:var(--navy);border-color:var(--navy);color:#fff}
.feed{display:grid;gap:34px 24px;grid-template-columns:repeat(auto-fill,minmax(290px,1fr))}
.mh{grid-column:1/-1;margin:10px 0 -10px;padding-top:14px;border-top:1px solid var(--line);font-weight:700;font-size:1.1rem}
.tile{display:block;text-decoration:none;color:inherit;min-width:0}
.cover{position:relative;display:block;border-radius:var(--r);overflow:hidden;background:var(--line);aspect-ratio:4/3}
.cover img{width:100%;height:100%;object-fit:cover;display:block}
.cover .n{position:absolute;right:10px;bottom:10px;display:flex;gap:5px;align-items:center;background:rgba(15,27,51,.8);color:#fff;border-radius:999px;padding:3px 10px 3px 8px;font-size:13px;font-weight:600}
.tb{padding-top:12px}
.tile h2{font-size:1.35rem;line-height:1.15;letter-spacing:-.02em;margin:0 0 6px;text-wrap:balance}
.tile:hover h2{text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:3px}
.ex{margin:0 0 10px;color:var(--ink2);font-family:var(--read);font-size:1rem;line-height:1.55;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.meta{display:flex;flex-wrap:wrap;gap:3px 14px;font-size:13.5px;color:var(--ink2)}
.meta .c{display:inline-flex;gap:5px;align-items:center}
.tile.t{background:var(--tbg);color:var(--tfg);border-radius:var(--r);padding:22px;display:flex;flex-direction:column;justify-content:space-between;gap:18px;min-height:250px}
.tile.t h2{font-size:1.6rem;margin:0}
.tile.t .ex,.tile.t .meta{color:inherit;opacity:.88}
.tile.t .ex{margin:10px 0 0}
.c0{--tbg:#14264D;--tfg:#fff}.c1{--tbg:#0E5A5A;--tfg:#fff}.c2{--tbg:#2B4BD6;--tfg:#fff}.c3{--tbg:#CF3720;--tfg:#fff}.c4{--tbg:#1F6B4A;--tfg:#fff}.c5{--tbg:#F2B01E;--tfg:#0F1B33}
.feat{grid-column:1/-1;display:grid;gap:16px}
.feat .cover{aspect-ratio:16/10}
.feat h2{font-size:clamp(1.8rem,3.6vw,2.7rem);line-height:1.06;letter-spacing:-.03em}
.feat .ex{-webkit-line-clamp:5;font-size:1.1rem}
.feat.t{min-height:300px;padding:30px}
.feat.t h2{font-size:clamp(2rem,5vw,3.6rem);line-height:1.04;letter-spacing:-.035em}
.feat.t .ex{font-size:1.2rem;max-width:44rem}
@media(min-width:820px){.feat:not(.t){grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:34px;align-items:center}.feat.t h2{max-width:22ch}}
.pager{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:34px;font-size:14px;color:var(--ink2)}
.state{margin:30px 0;padding:34px 20px;border:2px dashed var(--line);border-radius:var(--r);text-align:center;color:var(--ink2)}
.state strong{display:block;color:var(--ink);font-size:1.25rem;margin-bottom:8px}
.state .btn{margin-top:14px}
.msg{padding:12px 16px;border-radius:var(--rs);margin:0 0 20px;font-size:15px}
.msg.ok{background:#E3F3EA;color:#0F4F2B}
.msg.err{background:#FDE8E4;color:#8C1F10}
.msg ul{margin:0;padding-left:18px}
.back{display:inline-flex;gap:4px;align-items:center;text-decoration:none;font-weight:600;color:var(--ink2);margin:0 0 18px;padding:4px 0}
.back:hover{color:var(--ink)}
.dh{font-size:clamp(2.1rem,6vw,3.6rem);line-height:1.03;letter-spacing:-.035em;font-weight:800;margin:0 0 14px;max-width:20em;text-wrap:balance}
.dmeta{display:flex;flex-wrap:wrap;gap:6px 18px;align-items:center;color:var(--ink2);margin:0 0 22px}
.dmeta .acts{margin-left:auto;display:flex;gap:8px}
.dmeta form{margin:0}
.big{display:block;border-radius:var(--r);overflow:hidden;background:var(--line);margin:0 0 28px;cursor:zoom-in}
.big img{width:100%;max-height:640px;object-fit:cover;display:block}
.read{font-family:var(--read);font-size:1.18rem;line-height:1.75;max-width:38rem;white-space:pre-line;overflow-wrap:anywhere;margin:0 0 34px}
.read a{color:var(--accent)}
.sec{margin:0 0 30px}
.sec h2{font-size:1.1rem}
.gal{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}
@media(min-width:700px){.gal{grid-template-columns:repeat(auto-fill,minmax(200px,1fr))}}
.gal a{display:block;aspect-ratio:1;border-radius:12px;overflow:hidden;background:var(--line);cursor:zoom-in}
.gal img{width:100%;height:100%;object-fit:cover;display:block}
.vids{display:grid;gap:14px}
.vids video{width:100%;max-height:70vh;background:#000;border-radius:var(--r)}
.yt{position:relative;aspect-ratio:16/9;background:#000;border-radius:var(--r);overflow:hidden}.yt iframe{position:absolute;inset:0;width:100%;height:100%;border:0}.ytl{margin:-6px 0 6px;font-size:14px}
.fh{margin:-2px 0 8px;font-size:14px;color:var(--ink2)}.ytl a{color:var(--ink2)}
.docs{display:grid;gap:8px;max-width:38rem}
.doc{display:flex;gap:12px;align-items:center;padding:12px 14px;background:var(--surface);border-radius:var(--rs);text-decoration:none;border:1px solid var(--line)}
.doc:hover{border-color:var(--ink2)}
.doc b{font-weight:600;overflow-wrap:anywhere}
.doc small{margin-left:auto;color:var(--ink2);white-space:nowrap}
.panel{background:var(--surface);border-radius:var(--r);padding:24px;margin:0 0 24px;max-width:760px}
.panel.wide{max-width:none}
.field{width:100%;background:var(--surface);border:1.5px solid var(--line);border-radius:var(--rs);padding:11px 14px;font-size:16px;min-height:46px}
.field:hover{border-color:#c5cddc}
.field:focus{border-color:var(--focus);outline:none;box-shadow:0 0 0 3px rgba(43,75,214,.18)}
.field.title{font-size:1.4rem;font-weight:700;letter-spacing:-.015em}
textarea.field{min-height:240px;resize:vertical;font-family:var(--read);font-size:1.05rem;line-height:1.7}
label.lab{display:block;margin:20px 0 6px;font-weight:600;font-size:14px}
label.lab:first-child{margin-top:0}
.hint{margin:6px 0 0;font-size:14px;color:var(--ink2)}
.two{display:grid;gap:0 16px}
@media(min-width:620px){.two{grid-template-columns:1fr 1fr}}
.drop{position:relative;display:flex;gap:14px;align-items:center;padding:18px;border:2px dashed #c5cddc;border-radius:var(--r);background:var(--bg);cursor:pointer}
.drop:hover,.drop:focus-within{border-color:var(--focus);background:#EEF1FB}
.drop input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
.drop b{display:block}
.drop span{color:var(--ink2);font-size:14px}
.sels{display:grid;gap:8px;margin-top:10px}
.sel{display:flex;gap:10px;align-items:center;font-size:14px;overflow-wrap:anywhere}
.sel img{width:44px;height:44px;object-fit:cover;border-radius:8px}
.tiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px}
.mini{font-size:13px;overflow-wrap:anywhere}
.mini img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:10px;display:block;margin-bottom:6px}
.mini .ph{aspect-ratio:1;border-radius:10px;background:var(--bg);display:grid;place-items:center;margin-bottom:6px;color:var(--ink2)}
.mini label{display:flex;gap:6px;align-items:center;margin-top:4px;cursor:pointer;font-weight:600}
.prog{height:6px;background:var(--line);border-radius:3px;margin-top:16px;overflow:hidden;display:none}
.prog i{display:block;height:100%;width:0;background:var(--accent)}
label.chk{display:flex;gap:12px;align-items:flex-start;padding:10px 0;cursor:pointer}
label.chk input{margin-top:3px;width:20px;height:20px;flex:none;accent-color:var(--navy)}
.urow{display:grid;grid-template-columns:auto 1fr auto;gap:6px 14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--line)}
.urow:last-child{border-bottom:0}
.urow .av{grid-row:span 2}
.urow .nm{font-weight:700}
.urow .un{font-size:13.5px;color:var(--ink2)}
.urow .pm{grid-column:2/4}
.tag{display:inline-block;font-size:13px;background:var(--bg);border-radius:999px;padding:2px 10px;margin:2px 4px 2px 0}
.tag.off{background:#FDE8E4;color:#8C1F10}
table{width:100%;border-collapse:collapse;font-size:14.5px}
th,td{text-align:left;padding:9px 8px;border-bottom:1px solid var(--line);vertical-align:top}
th{font-weight:600;color:var(--ink2)}
.auth{min-height:100vh;display:grid}
@media(min-width:860px){.auth{grid-template-columns:1.1fr 1fr}}
.bp{background:var(--navy);color:#fff;padding:36px clamp(24px,5vw,64px);display:flex;flex-direction:column;justify-content:space-between;gap:40px}
.wm{margin:0;font-weight:800;line-height:1}
.wm .sch{display:block;font-size:clamp(1.05rem,2.6vw,1.4rem);font-weight:600;color:#C9D2E8;letter-spacing:-.01em;margin:22px 0 14px;max-width:22ch}
.wm .bg1{display:block;font-size:clamp(3rem,10vw,5.6rem);line-height:.92;letter-spacing:-.045em}
.wm .bg1 span{background:linear-gradient(transparent 60%,var(--mark) 60%,var(--mark) 90%,transparent 90%)}
.wm .db{display:block;font-size:clamp(1.3rem,3.4vw,2rem);font-weight:700;letter-spacing:-.02em;margin-top:12px;color:#fff}
.bp .logo{border-radius:50%;display:block;margin:0 0 18px}
.bp p{margin:0;max-width:28ch;font-size:1.15rem;line-height:1.45;color:#C9D2E8}
.sozluk{display:flex;align-items:center;gap:14px;max-width:400px;margin-top:28px;padding:14px 18px;border-radius:var(--r);background:var(--mark);color:var(--navy);text-decoration:none;box-shadow:0 12px 28px rgba(0,0,0,.35);transition:transform .2s}
.sozluk:hover,.sozluk:focus-visible{transform:translateY(-3px)}
.sozluk .hrf{flex:none;display:grid;place-items:center;width:50px;height:50px;border-radius:12px;background:var(--navy);color:var(--mark);font-weight:800;font-size:21px}
.sozluk b{display:block;font-size:1.15rem;line-height:1.25}.sozluk small{display:block;font-size:.9rem;font-weight:600}
.sozluk .ok{margin-left:auto;font-size:26px;font-weight:800}
.af{display:flex;align-items:center;padding:36px clamp(24px,5vw,64px)}
.af>div{width:100%;max-width:400px}
.lb{position:fixed;inset:0;z-index:50;background:rgba(8,13,26,.94);display:grid;place-items:center;padding:16px;cursor:zoom-out}
.lb img{max-width:100%;max-height:92vh;object-fit:contain}
.fab{display:none}
@media(max-width:700px){.bt small{display:none}.bt b{font-size:1rem}.top .in{gap:6px 12px;padding:10px 16px}.brand{order:1}.who{order:2;margin-left:auto}.nav{order:3;width:100%;flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin:0 -4px}.nav a{white-space:nowrap}}
@media(max-width:640px){.fab{display:inline-flex;position:fixed;right:16px;bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:20;box-shadow:0 6px 20px rgba(15,27,51,.3);border-radius:999px;padding:12px 20px}.who .add{display:none}.dmeta .acts{margin-left:0}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
@media print{.top,.acts,.finder,.chips,.pager,.fab{display:none}}
CSS;
}

function head($title, $active = '')
{
    $u = me();
    $f = flash();
    echo '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">'
        . '<meta name="theme-color" content="#14264D">' . favicon_link() . '<title>' . e($title) . ' · ' . e(SITE_NAME) . '</title>'
        . '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
        . '<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&amp;family=Source+Serif+4:opsz,wght@8..60,400;8..60,600&amp;display=swap" rel="stylesheet">'
        . '<style>' . css() . (!empty($GLOBALS['CINE']) ? cine_css() : '') . '</style></head><body' . (!empty($GLOBALS['CINE']) ? ' class="cine"' : '') . '>';
    if ($active === 'auth') { echo '<main>'; return; }
    if ($u) {
        $cur = function ($k) use ($active) { return $active === $k ? ' aria-current="page"' : ''; };
        echo '<header class="top"><div class="in"><a class="brand" href="./">' . logo_html(40) . '<span class="bt"><small>Giresun Mesleki ve Teknik Anadolu Lisesi</small><b>Okul Gazetesi Veri Tabanı Sistemi</b></span></a><nav class="nav" aria-label="Ana menü"><a href="./"' . $cur('home') . '>Haberler</a>';
        if (!is_admin()) echo '<a href="?p=yazar">Yazar Ol</a>';
        if (is_admin()) { $gn = (int)row('SELECT COUNT(*) c FROM gonderi')['c']; echo '<a href="?p=gelen"' . $cur('gelen') . '>Gelen yazılar' . ($gn ? ' (' . $gn . ')' : '') . '</a>'; }
        if (is_admin()) echo '<a href="?p=users"' . $cur('users') . '>Kullanıcılar</a><a href="?p=settings"' . $cur('settings') . '>Ayarlar</a><a href="?p=export"' . $cur('export') . '>Yedek</a><a href="?p=log"' . $cur('log') . '>Kayıtlar</a>';
        echo '</nav><div class="who">';
        if (can('news')) echo '<a class="btn primary small add" href="?p=news_form">' . icon('plus') . 'Haber ekle</a>';
        echo '<a class="av" href="?p=account" title="Hesabım: ' . e($u['name']) . '"' . $cur('account') . '>' . e(mb_strtoupper(mb_substr($u['name'], 0, 1))) . '</a>'
            . '<form method="post" action="?p=logout">' . csrf_field() . '<button class="out" type="submit">Çıkış</button></form></div></div></header>';
    }
    echo '<main class="wrap">';
    if ($f) echo '<div class="msg ' . ($f[1] === 'err' ? 'err' : 'ok') . '" role="status">' . e($f[0]) . '</div>';
}

function foot()
{
    if (me() && can('news') && basename((string)(isset($_GET['p']) ? $_GET['p'] : 'home')) === 'home')
        echo '<a class="btn primary fab" href="?p=news_form">' . icon('plus') . 'Haber ekle</a>';
    echo '</main><script>' . <<<'JS'
(function(){
document.addEventListener('click',function(e){
 var b=e.target.closest('[data-arm]');
 if(b){ if(!b.dataset.on){ e.preventDefault(); b.dataset.on='1'; b.dataset.t=b.textContent; b.textContent=b.dataset.arm; b.classList.add('armed');
   setTimeout(function(){ delete b.dataset.on; b.textContent=b.dataset.t; b.classList.remove('armed'); },4000); } return; }
 var a=e.target.closest('a[data-lb]');
 if(a){ e.preventDefault(); var o=document.createElement('div'); o.className='lb'; var i=document.createElement('img'); i.src=a.href; i.alt=''; o.appendChild(i);
   o.onclick=function(){ o.remove(); }; document.body.appendChild(o); }
});
document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ var o=document.querySelector('.lb'); if(o) o.remove(); } });
})();
JS
        . '</script></body></html>';
}

function fail($code, $msg)
{
    http_response_code($code);
    head('Hata');
    echo '<div class="state"><strong>' . e($msg) . '</strong><a class="btn" href="./">Haberlere dön</a></div>';
    foot();
    exit;
}

/* ---------- Giriş / kurulum ---------- */
function auth_page($title, $lead, $body)
{
    head($title, 'auth');
    echo '<div class="auth"><aside class="bp"><div>' . logo_html(132) . '<h2 class="wm"><span class="sch">Giresun Mesleki ve Teknik Anadolu Lisesi</span><span class="bg1">Okul <span>Gazetesi</span></span><span class="db">Veri Tabanı Sistemi</span></h2>'
        . '<a class="sozluk" href="dijital-sozluk/"><span class="hrf" aria-hidden="true">Aa</span><span><b>Dijital Mesleki Sözlük</b><small>Kelimeni ekle, sözlüğü keşfet</small></span><span class="ok" aria-hidden="true">→</span></a><a class="sozluk" href="?p=yazar"><span class="hrf" aria-hidden="true">✍</span><span><b>Yazar Ol</b><small>Okul gazetesinde kendi içeriğinle sen de yer alabilirsin</small></span><span class="ok" aria-hidden="true">→</span></a></div><p>Haberler, fotoğraflar, videolar ve belgeler tek arşivde. Yalnızca yetkili kullanıcılar girebilir.</p></aside>'
        . '<section class="af"><div><h1 style="font-size:2.2rem">' . e($title) . '</h1>' . ($lead !== '' ? '<p class="sub">' . e($lead) . '</p>' : '') . $body . '</div></section></div>';
    foot();
}

function page_login()
{
    if (me()) go('./');
    $n = (int)row('SELECT COUNT(*) c FROM users')['c'];
    $err = '';
    if ($n > 0 && is_post()) {
        check_csrf();
        $un = trim((string)(isset($_POST['username']) ? $_POST['username'] : ''));
        $pw = (string)(isset($_POST['password']) ? $_POST['password'] : '');
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
        q('DELETE FROM attempts WHERE ts<?', [time() - 900]);
        $byIp = (int)row('SELECT COUNT(*) c FROM attempts WHERE ip=?', [$ip])['c'];
        $byUn = (int)row('SELECT COUNT(*) c FROM attempts WHERE username=?', [strtolower($un)])['c'];
        if ($byIp >= 20 || $byUn >= 6) {
            $err = 'Çok fazla hatalı deneme yapıldı. 15 dakika sonra tekrar deneyin.';
        } else {
            $u = row('SELECT * FROM users WHERE username=?', [$un]);
            $ok = password_verify($pw, $u ? $u['pass'] : '$2y$10$0123456789012345678901uJ5wGd5mUoWk1u5mO9H4m4p6xq5mQ1K');
            if ($u && $ok && $u['active']) {
                session_regenerate_id(true);
                $_SESSION['uid'] = (int)$u['id'];
                unset($_SESSION['ph']);
                me(true);
                q('UPDATE users SET last_login=? WHERE id=?', [time(), $u['id']]);
                q('DELETE FROM attempts WHERE username=?', [strtolower($un)]);
                logit('Giriş yapıldı');
                go('./');
            }
            q('INSERT INTO attempts(ip,username,ts) VALUES(?,?,?)', [$ip, strtolower($un), time()]);
            $err = $u && $ok && !$u['active'] ? 'Bu hesap kapatılmış. Yöneticiyle görüşün.' : 'Kullanıcı adı veya şifre hatalı.';
        }
    }
    if ($n === 0) { auth_page('Giriş', '', '<p class="sub">Sistem henüz kurulmadı. Kurulum bağlantısı yöneticide.</p>'); return; }
    $b = ($err ? '<div class="msg err" style="margin-top:18px">' . e($err) . '</div>' : '')
        . '<form method="post" style="margin-top:24px">' . csrf_field()
        . '<label class="lab" for="u">Kullanıcı adı</label><input class="field" id="u" name="username" autocomplete="username" autocapitalize="none" autofocus required>'
        . '<label class="lab" for="p">Şifre</label><input class="field" id="p" name="password" type="password" autocomplete="current-password" required>'
        . '<p style="margin-top:22px"><button class="btn primary" style="width:100%" type="submit">Giriş yap</button></p></form>';
    auth_page('Giriş', 'Kullanıcı adınızı ve size verilen şifreyi girin.', $b);
}

function page_setup()
{
    $n = (int)row('SELECT COUNT(*) c FROM users')['c'];
    $k = (string)(isset($_GET['k']) ? $_GET['k'] : '');
    if ($n > 0 || strlen(SETUP_TOKEN) < 20 || !hash_equals(SETUP_TOKEN, $k)) fail(404, 'Kurulum kapalı veya bağlantı geçersiz.');
    $err = [];
    $v = ['name' => '', 'username' => ''];
    if (is_post()) {
        check_csrf();
        $v = ['name' => trim((string)$_POST['name']), 'username' => trim((string)$_POST['username'])];
        $p1 = (string)$_POST['p1'];
        $p2 = (string)$_POST['p2'];
        if ($v['name'] === '') $err[] = 'Ad soyad yazın.';
        if (!preg_match('/^[A-Za-z0-9._-]{3,30}$/', $v['username'])) $err[] = 'Kullanıcı adı 3-30 karakter olmalı (harf, rakam, nokta, tire, alt çizgi; Türkçe karakter yok).';
        if (strlen($p1) < 8) $err[] = 'Şifre en az 8 karakter olmalı.';
        if ($p1 !== $p2) $err[] = 'İki şifre aynı değil.';
        if (!$err) {
            q("INSERT INTO users(username,name,pass,role,active,p_news,p_photo,p_doc,p_manage,created_at) VALUES(?,?,?,'admin',1,1,1,1,1,?)",
                [$v['username'], $v['name'], password_hash($p1, PASSWORD_DEFAULT), time()]);
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)db()->lastInsertId();
            unset($_SESSION['ph']);
            me(true);
            logit('Yönetici hesabı oluşturuldu');
            flash('Kurulum tamamlandı. Şimdi kullanıcı ekleyebilirsiniz.');
            go('?p=users');
        }
    }
    $b = ($err ? '<div class="msg err" style="margin-top:18px"><ul><li>' . implode('</li><li>', array_map('e', $err)) . '</li></ul></div>' : '')
        . '<form method="post" style="margin-top:24px">' . csrf_field()
        . '<label class="lab">Ad soyad</label><input class="field" name="name" value="' . e($v['name']) . '" required>'
        . '<label class="lab">Kullanıcı adı</label><input class="field" name="username" value="' . e($v['username']) . '" autocomplete="username" autocapitalize="none" required>'
        . '<label class="lab">Şifre (en az 8 karakter)</label><input class="field" name="p1" type="password" autocomplete="new-password" required>'
        . '<label class="lab">Şifre (tekrar)</label><input class="field" name="p2" type="password" autocomplete="new-password" required>'
        . '<p style="margin-top:22px"><button class="btn primary" style="width:100%" type="submit">Yönetici hesabını oluştur</button></p></form>';
    auth_page('İlk kurulum', 'Yönetici hesabını oluşturun. Şifreyi yalnızca siz bileceksiniz.', $b);
}

function page_logout()
{
    if (is_post()) { check_csrf(); if (me()) logit('Çıkış yapıldı'); $_SESSION = []; session_destroy(); }
    go('?p=login');
}

/* ---------- Haber akışı ---------- */
/* ---------- Sinema görünümü (ana sayfa) ---------- */
function cine_css()
{
    return <<<'CSS'
body.cine{--bg:#0A0D13;--surface:#151A24;--ink:#F4F6FA;--ink2:#AAB3C5;--line:#252C3A;background:var(--bg);color:var(--ink)}
.cine .top{position:sticky;top:0;z-index:30;background:rgba(10,13,19,.88);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border-bottom:1px solid rgba(255,255,255,.07)}
.cine .top .in{max-width:none;padding:10px 4vw}
.cine .brand{color:#fff}.cine .bt small{color:#AAB3C5}
.cine .nav a:hover{background:rgba(255,255,255,.08);color:#fff}
.cine .nav a[aria-current]{background:rgba(255,255,255,.14);color:#fff}
.cine .who .out{color:#AAB3C5}.cine .who .out:hover{color:#fff}
.cine .av{background:#2A3350}
.cine .wrap{max-width:none;padding:0 0 110px}
.cine .msg{margin:16px 4vw}
.hero{position:relative;min-height:min(66vh,560px);display:flex;align-items:flex-end;background:#10141D;overflow:hidden;isolation:isolate}
.hero>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-3}
.hero.t{background:linear-gradient(135deg,var(--tbg),#0A0D13 85%)}
.hero:before{content:"";position:absolute;inset:0;z-index:-2;background:linear-gradient(90deg,rgba(10,13,19,.92) 0%,rgba(10,13,19,.55) 45%,rgba(10,13,19,.1) 100%)}
.hero:after{content:"";position:absolute;left:0;right:0;bottom:0;height:42%;z-index:-1;background:linear-gradient(transparent,var(--bg))}
.hero .hc{padding:0 4vw 9vh;max-width:min(760px,92vw)}
.hero .tag{display:inline-block;margin:0 0 12px;padding:4px 11px;border-radius:4px;background:var(--accent);color:#fff;font-weight:700;font-size:13px}
.hero h1{margin:0 0 12px;font-size:clamp(2.1rem,6vw,4.4rem);line-height:1;letter-spacing:-.035em;font-weight:800;text-wrap:balance;text-shadow:0 2px 24px rgba(0,0,0,.5)}
.hero .meta{color:#D5DBE8;margin:0 0 12px;font-size:14.5px}
.hero .ex{margin:0 0 20px;font-family:var(--read);font-size:clamp(1rem,1.7vw,1.2rem);line-height:1.5;color:#E6EAF2;max-width:60ch;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;text-shadow:0 1px 12px rgba(0,0,0,.6)}
.hero .go{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#0A0D13;border-radius:6px;padding:11px 24px;font-weight:700;font-size:17px;text-decoration:none}
.hero .go:hover{background:#D9DEE8}
.cbar{display:flex;flex-wrap:wrap;gap:10px 16px;align-items:center;justify-content:space-between;padding:6px 4vw 4px;margin-top:-4px;position:relative}
.cine .chips{margin:0;padding:6px 0 10px;flex:1 1 320px}
.cine .chip{background:transparent;border:1.5px solid #343C4F;color:#C3CBDA}
.cine .chip:hover{border-color:#8A94AA;color:#fff}
.cine .chip[aria-current]{background:#fff;border-color:#fff;color:#0A0D13}
.cine .sbox{background:var(--surface);border-color:#2C3447;max-width:300px}
.cine .sbox input{color:#fff}.cine .sbox input::placeholder{color:#8993A8}.cine .sbox svg{color:#8993A8}
.cine .btn{background:#1C2230;border-color:#2C3447;color:#fff}
.cine .btn.primary{background:var(--accent);border-color:var(--accent)}
.crow{padding:14px 0 6px}
.crow h2{margin:0 4vw 10px;font-size:clamp(1.1rem,2vw,1.45rem);font-weight:700;letter-spacing:-.015em;display:flex;align-items:baseline;gap:12px}
.crow h2 small{font-size:13.5px;font-weight:500;color:var(--ink2)}
.crow h2 a{color:inherit;text-decoration:none}.crow h2 a:hover{text-decoration:underline}
.rw{position:relative}
.rs{display:flex;gap:10px;overflow-x:auto;scroll-snap-type:x proximity;padding:30px 4vw 132px;margin-bottom:-106px;scroll-padding:0 4vw;scrollbar-width:none;overscroll-behavior-x:contain}
.rs::-webkit-scrollbar{display:none}
.cc{flex:none;width:clamp(210px,21vw,310px);scroll-snap-align:start;text-decoration:none;color:inherit;display:block;position:relative;transition:transform .22s ease,box-shadow .22s ease;transform-origin:center bottom;border-radius:8px}
.cgrid .cc{width:auto}
.ci{position:relative;display:block;aspect-ratio:16/9;border-radius:8px;overflow:hidden;background:#1A2030}
.ci img{width:100%;height:100%;object-fit:cover;display:block}
.ci.t{background:linear-gradient(140deg,var(--tbg),#0A0D13 120%);padding:14px;display:flex;align-items:flex-end;color:#fff}
.ci.t.c5,.hero.t.c5{--tbg:#8A6A12}
.ci.t b{font-size:1.1rem;line-height:1.15;letter-spacing:-.015em;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.ci .n{position:absolute;right:8px;top:8px;display:flex;gap:4px;align-items:center;background:rgba(0,0,0,.65);color:#fff;border-radius:4px;padding:2px 8px 2px 6px;font-size:12.5px;font-weight:600}
.ci .n svg{width:14px;height:14px}
.cb{display:block;padding:9px 2px 0}
.cb b{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:15.5px;line-height:1.25;font-weight:700;letter-spacing:-.01em}
.cb small{display:block;margin-top:3px;font-size:13px;color:var(--ink2)}
.cc .hv{display:none}
@media(hover:hover) and (min-width:820px){
 .cc:hover,.cc:focus-visible{transform:scale(1.08);z-index:5;box-shadow:0 16px 40px rgba(0,0,0,.65)}
 .cc:hover .ci,.cc:focus-visible .ci{border-radius:8px 8px 0 0}
 .cc .hv{display:block;max-height:0;overflow:hidden;opacity:0;transition:max-height .25s ease,opacity .2s ease;background:#1A2030;border-radius:0 0 8px 8px;padding:0 12px;font-size:13px;color:#C3CBDA;line-height:1.4}
 .cc:hover .hv,.cc:focus-visible .hv{max-height:120px;opacity:1;padding:10px 12px 12px}
 .cc:hover .cb,.cc:focus-visible .cb{display:none}
 .cc .hv b{display:block;color:#fff;font-size:14.5px;margin-bottom:4px;line-height:1.25}
 .cc .hv span{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
}
.cc.more .ci{display:grid;place-items:center;background:#171C28;border:1.5px dashed #3A4359;color:#C3CBDA;font-weight:700;font-size:1.05rem;text-align:center;padding:10px}
.ra{position:absolute;top:30px;bottom:132px;width:4vw;min-width:44px;border:0;background:linear-gradient(90deg,rgba(10,13,19,.9),transparent);color:#fff;font-size:28px;cursor:pointer;z-index:6;opacity:0;transition:opacity .2s}
.ra.r{right:0;background:linear-gradient(270deg,rgba(10,13,19,.9),transparent)}
.ra.l{left:0}
.rw:hover .ra{opacity:1}
@media(hover:none),(max-width:819px){.ra{display:none}.cc{width:min(64vw,260px)}}
.cgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:22px 12px;padding:6px 4vw 20px}
.chead{padding:16px 4vw 0}.chead h2{margin:0;font-size:1.5rem}.chead p{margin:4px 0 0;color:var(--ink2)}
.cine .state{margin:30px 4vw;background:var(--surface);border-color:var(--line);color:var(--ink2)}.cine .state strong{color:#fff}
.evf{border:1px solid var(--line);border-radius:var(--r);padding:4px 18px 16px;margin:22px 0 0;background:var(--surface)}.evf legend{font-weight:700;padding:0 8px}.evf legend small{font-weight:400;color:var(--ink2)}.chk{display:flex;gap:10px;align-items:center;margin:18px 0 6px;font-weight:600}.chk input{width:20px;height:20px}
.evi{margin:0 0 22px;padding:14px 18px;border:1px solid var(--line);border-radius:var(--r);background:var(--surface)}.evi dl{margin:0;display:flex;flex-wrap:wrap;gap:12px 32px}.evi dt{font-size:13px;color:var(--ink2)}.evi dd{margin:2px 0 0;font-weight:700}.evi .wide{flex-basis:100%}.evi.aw{border-color:var(--mark);background:#FFF8E5}.evi .dg dd{font-size:1.25rem;color:var(--navy)}
.cc .aw{position:absolute;left:8px;top:8px;background:var(--mark);color:#3b2a00;font-size:12px;font-weight:800;padding:3px 9px;border-radius:999px}
.vsw{position:relative;z-index:3;margin:30px 4vw 40px;text-align:center;font-size:14px}.vsw a{display:inline-block;padding:8px 12px}.vsw a{color:var(--ink2)}
@media(max-width:640px){.hero{min-height:62vh}.hero .hc{padding-bottom:6vh}.cine .top .in{padding:10px 16px}}
CSS;
}

function cine_card($n, $cover, $c, $yt)
{
    $href = '?p=news&amp;id=' . (int)$n['id'];
    $fs = [];
    foreach (['image', 'video', 'doc'] as $k) for ($i = 0; $i < (isset($c[$k]) ? $c[$k] : 0); $i++) $fs[] = ['kind' => $k];
    $by = by_of($n);
    $meta = e(tr_date($n['news_date'])) . ($by !== '' ? ' · ' . e($by) : '');
    $badge = isset($c['image']) && $c['image'] > 1 ? '<span class="n">' . icon('image') . (int)$c['image'] . '</span>' : '';
    if ((int)$n['awarded'] === 1) $badge .= '<span class="aw">Derece' . ($n['degree'] !== '' ? ': ' . e($n['degree']) : '') . '</span>';
    if ($cover) $inner = '<span class="ci"><img src="?f=' . (int)$cover . '&amp;w=640" alt="" loading="lazy">' . $badge . '</span>';
    else $inner = '<span class="ci t c' . ((int)$n['id'] % 6) . '"><b>' . e($n['title']) . '</b>' . $badge . '</span>';
    return '<a class="cc" href="' . $href . '">' . $inner . '<span class="cb"><b>' . e($n['title']) . '</b><small>' . $meta . '</small></span>'
        . '<span class="hv"><b>' . e($n['title']) . '</b><span>' . e(excerpt($n['body'], 140)) . '</span></span></a>';
}

function page_home()
{
    need_login();
    if (isset($_GET['g'])) {
        setcookie('gv', $_GET['g'] === 'klasik' ? 'klasik' : 'sinema', ['expires' => time() + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        go('./');
    }
    if ((isset($_COOKIE['gv']) ? $_COOKIE['gv'] : 'sinema') === 'klasik') { page_home_classic(); return; }

    $qs = trim((string)(isset($_GET['q']) ? $_GET['q'] : ''));
    $ay = (string)(isset($_GET['ay']) ? $_GET['ay'] : '');
    if ($ay !== '' && !preg_match('/^\d{4}-\d{2}$/', $ay)) $ay = '';
    $all = rows('SELECT n.*, u.name AS uname FROM news n LEFT JOIN users u ON u.id=n.user_id ORDER BY n.news_date DESC, n.id DESC');
    $months = [];
    foreach ($all as $n) $months[substr($n['news_date'], 0, 7)] = 1;
    krsort($months);
    $cover = []; $cnt = []; $ytc = [];
    foreach (rows("SELECT news_id, MIN(id) fid FROM files WHERE kind='image' GROUP BY news_id") as $r) $cover[(int)$r['news_id']] = (int)$r['fid'];
    foreach (rows('SELECT news_id, kind, COUNT(*) c FROM files GROUP BY news_id, kind') as $r) $cnt[(int)$r['news_id']][$r['kind']] = (int)$r['c'];
    foreach (rows('SELECT news_id, COUNT(*) c FROM links GROUP BY news_id') as $r) $ytc[(int)$r['news_id']] = (int)$r['c'];
    $card = function ($n) use ($cover, $cnt, $ytc) {
        $id = (int)$n['id'];
        return cine_card($n, isset($cover[$id]) ? $cover[$id] : 0, isset($cnt[$id]) ? $cnt[$id] : [], isset($ytc[$id]) ? $ytc[$id] : 0);
    };
    $fq = fold($qs);
    $filtering = $qs !== '' || $ay !== '';
    $list = $all;
    if ($filtering) $list = array_values(array_filter($all, function ($n) use ($fq, $ay) {
        if ($ay !== '' && substr($n['news_date'], 0, 7) !== $ay) return false;
        return $fq === '' || strpos(fold($n['title'] . ' ' . $n['body']), $fq) !== false;
    }));

    $GLOBALS['CINE'] = true;
    head('Haberler', 'home');

    // Büyük afiş: filtre yokken en yeni haber (kapağı olan öncelikli)
    if (!$filtering && $all) {
        $h = null;
        foreach ($all as $n) if (isset($cover[(int)$n['id']])) { $h = $n; break; }
        if (!$h) $h = $all[0];
        $hid = (int)$h['id'];
        $by = by_of($h);
        echo '<section class="hero' . (isset($cover[$hid]) ? '' : ' t c' . ($hid % 6)) . '">'
            . (isset($cover[$hid]) ? '<img src="?f=' . $cover[$hid] . '&amp;w=1200" alt="" fetchpriority="high">' : '')
            . '<div class="hc"><span class="tag">Son haber</span><h1>' . e($h['title']) . '</h1>'
            . '<p class="meta">' . e(tr_date($h['news_date'])) . ($by !== '' ? ' · ' . e($by) : '') . '</p>'
            . '<p class="ex">' . e(excerpt($h['body'], 260)) . '</p>'
            . '<a class="go" href="?p=news&amp;id=' . $hid . '">' . icon('next') . 'Haberi oku</a></div></section>';
    }

    // Ay süzgeci ve arama
    echo '<div class="cbar">';
    if (count($months) > 1 || $ay !== '') {
        echo '<nav class="chips" aria-label="Aylar"><a class="chip" href="?' . e(http_build_query(['q' => $qs])) . '"' . ($ay === '' ? ' aria-current="true"' : '') . '>Tümü</a>';
        foreach (array_keys($months) as $m) echo '<a class="chip" href="?' . e(http_build_query(['q' => $qs, 'ay' => $m])) . '"' . ($m === $ay ? ' aria-current="true"' : '') . '>' . e(tr_month($m)) . '</a>';
        echo '</nav>';
    } else echo '<span></span>';
    echo '<form class="finder" method="get" role="search" style="margin:0"><label class="sr" for="q">Haberlerde ara</label><div class="sbox">' . icon('search')
        . '<input id="q" type="search" name="q" value="' . e($qs) . '" placeholder="Haberlerde ara">' . ($ay !== '' ? '<input type="hidden" name="ay" value="' . e($ay) . '">' : '')
        . '<button class="btn small" type="submit">Ara</button></div></form></div>';

    if (!$all) {
        echo '<div class="state"><strong>Henüz haber yok</strong>' . (can('news') ? 'İlk haberi ekleyerek arşivi başlatın.<br><a class="btn primary" href="?p=news_form">' . icon('plus') . 'Haber ekle</a>' : 'Haberler eklendikçe burada görünecek.') . '</div>';
    } elseif ($filtering) {
        $title = $ay !== '' ? tr_month($ay) : '“' . $qs . '” için sonuçlar';
        echo '<div class="chead"><h2>' . e($title) . '</h2><p>' . count($list) . ' haber' . ($qs !== '' && $ay !== '' ? ' (“' . e($qs) . '” aranıyor)' : '') . '</p></div>';
        if (!$list) echo '<div class="state"><strong>Eşleşen haber yok</strong>Başka bir sözcük deneyin ya da ay seçimini kaldırın.</div>';
        else { echo '<div class="cgrid">'; foreach ($list as $n) echo $card($n); echo '</div>'; }
    } else {
        $row = function ($title, $items, $total, $ym = '') use ($card) {
            echo '<section class="crow"><h2>' . ($ym !== '' ? '<a href="?ay=' . e($ym) . '">' . e($title) . '</a>' : e($title)) . '<small>' . $total . ' haber</small></h2>'
                . '<div class="rw"><button class="ra l" type="button" aria-label="Geri" data-sc="-1">&#8249;</button><div class="rs">';
            foreach ($items as $n) echo $card($n);
            if ($ym !== '' && $total > count($items)) echo '<a class="cc more" href="?ay=' . e($ym) . '"><span class="ci">Tüm ' . $total . ' haberi gör</span></a>';
            echo '</div><button class="ra r" type="button" aria-label="İleri" data-sc="1">&#8250;</button></div></section>';
        };
        if (count($months) > 1) $row('Son eklenenler', array_slice($all, 0, 14), count($all));
        foreach (array_keys($months) as $m) {
            $in = array_values(array_filter($all, function ($n) use ($m) { return substr($n['news_date'], 0, 7) === $m; }));
            $row(tr_month($m), array_slice($in, 0, 18), count($in), $m);
        }
    }
    echo '<p class="vsw"><a href="?g=klasik">Klasik görünüme geç</a></p>';
    echo '<script>document.addEventListener("click",function(e){var b=e.target.closest("[data-sc]");if(!b)return;var s=b.parentNode.querySelector(".rs");s.scrollBy({left:b.dataset.sc*s.clientWidth*0.85,behavior:"smooth"});});</script>';
    foot();
}

function page_home_classic()
{
    need_login();
    $qs = trim((string)(isset($_GET['q']) ? $_GET['q'] : ''));
    $ay = (string)(isset($_GET['ay']) ? $_GET['ay'] : '');
    $pg = max(1, (int)(isset($_GET['s']) ? $_GET['s'] : 1));
    $per = 13;
    $all = rows('SELECT n.*, u.name AS uname FROM news n LEFT JOIN users u ON u.id=n.user_id ORDER BY n.news_date DESC, n.id DESC');
    $months = [];
    foreach ($all as $n) $months[substr($n['news_date'], 0, 7)] = 1;
    krsort($months);
    $fq = fold($qs);
    $list = array_values(array_filter($all, function ($n) use ($fq, $ay) {
        if ($ay !== '' && substr($n['news_date'], 0, 7) !== $ay) return false;
        return $fq === '' || strpos(fold($n['title'] . ' ' . $n['body']), $fq) !== false;
    }));
    $total = count($list);
    $pages = max(1, (int)ceil($total / $per));
    $pg = min($pg, $pages);
    $slice = array_slice($list, ($pg - 1) * $per, $per);
    $files = []; $ytc = [];
    if ($slice) {
        $ids = array_map(function ($n) { return (int)$n['id']; }, $slice);
        foreach (rows('SELECT * FROM files WHERE news_id IN (' . implode(',', $ids) . ') ORDER BY id') as $f) $files[$f['news_id']][] = $f;
        foreach (rows('SELECT news_id, COUNT(*) c FROM links WHERE news_id IN (' . implode(',', $ids) . ') GROUP BY news_id') as $yr) $ytc[(int)$yr['news_id']] = (int)$yr['c'];
    }
    $c = row("SELECT SUM(kind='image') i, SUM(kind='video') v, SUM(kind='doc') d FROM files");
    head('Haberler', 'home');
    echo '<div class="phead"><div><h1>Haberler</h1><p class="sub">' . count($all) . ' haber, ' . (int)$c['i'] . ' fotoğraf, ' . (int)$c['v'] . ' video, ' . (int)$c['d'] . ' belge</p></div><a class="btn small" href="?g=sinema">Sinema görünümü</a></div>';
    echo '<form class="finder" method="get" role="search"><label class="sr" for="q">Haberlerde ara</label><div class="sbox">' . icon('search')
        . '<input id="q" type="search" name="q" value="' . e($qs) . '" placeholder="Başlıkta veya metinde ara">' . ($ay !== '' ? '<input type="hidden" name="ay" value="' . e($ay) . '">' : '')
        . '<button class="btn small" type="submit">Ara</button></div></form>';
    if (count($months) > 1 || $ay !== '') {
        echo '<nav class="chips" aria-label="Aylar"><a class="chip" href="?' . e(http_build_query(['q' => $qs])) . '"' . ($ay === '' ? ' aria-current="true"' : '') . '>Tümü</a>';
        foreach (array_keys($months) as $m) echo '<a class="chip" href="?' . e(http_build_query(['q' => $qs, 'ay' => $m])) . '"' . ($m === $ay ? ' aria-current="true"' : '') . '>' . e(tr_month($m)) . '</a>';
        echo '</nav>';
    }
    if (!$slice) {
        echo '<div class="state"><strong>' . ($all ? 'Aramayla eşleşen haber yok' : 'Henüz haber yok') . '</strong>'
            . ($all ? 'Başka bir sözcük deneyin veya ay seçimini kaldırın.' : (can('news') ? 'İlk haberi ekleyerek arşivi başlatın.' : 'Haberler eklendikçe burada görünecek.'))
            . (!$all && can('news') ? '<br><a class="btn primary" href="?p=news_form">' . icon('plus') . 'Haber ekle</a>' : '') . '</div>';
        foot();
        return;
    }
    $featured = $pg === 1 && $qs === '' && $ay === '';
    $cur = '';
    echo '<div class="feed">';
    foreach ($slice as $i => $n) {
        $fs = isset($files[$n['id']]) ? $files[$n['id']] : [];
        $imgs = array_values(array_filter($fs, function ($f) { return $f['kind'] === 'image'; }));
        $key = substr($n['news_date'], 0, 7);
        $isFeat = $featured && $i === 0;
        if ($key !== $cur) { $cur = $key; if (!$isFeat) echo '<div class="mh">' . e(tr_month($key)) . '</div>'; }
        $href = '?p=news&amp;id=' . (int)$n['id'];
        $by = by_of($n);
        $meta = '<div class="meta"><span>' . e(tr_date($n['news_date'])) . '</span>' . ($by !== '' ? '<span>' . e($by) . '</span>' : '') . counts_html($fs, isset($ytc[(int)$n['id']]) ? $ytc[(int)$n['id']] : 0) . '</div>';
        if ($imgs) {
            $w = $isFeat ? 1200 : 640;
            echo '<a class="tile' . ($isFeat ? ' feat' : '') . '" href="' . $href . '"><span class="cover"><img src="?f=' . (int)$imgs[0]['id'] . '&amp;w=' . $w . '" alt="" loading="' . ($i < 2 ? 'eager' : 'lazy') . '">'
                . (count($imgs) > 1 ? '<span class="n">' . icon('image') . count($imgs) . '</span>' : '') . '</span><span class="tb"><h2>' . e($n['title']) . '</h2><p class="ex">' . e(excerpt($n['body'], $isFeat ? 320 : 160)) . '</p>' . $meta . '</span></a>';
        } else {
            echo '<a class="tile t c' . ((int)$n['id'] % 6) . ($isFeat ? ' feat' : '') . '" href="' . $href . '"><span><h2>' . e($n['title']) . '</h2><p class="ex">' . e(excerpt($n['body'], $isFeat ? 320 : 130)) . '</p></span>' . $meta . '</a>';
        }
    }
    echo '</div>';
    if ($pages > 1) {
        $base = ['q' => $qs, 'ay' => $ay];
        echo '<div class="pager"><span>' . ($pg > 1 ? '<a class="btn small" href="?' . e(http_build_query($base + ['s' => $pg - 1])) . '">' . icon('back') . 'Yeni haberler</a>' : '') . '</span>'
            . '<span>Sayfa ' . $pg . ' / ' . $pages . '</span><span>'
            . ($pg < $pages ? '<a class="btn small" href="?' . e(http_build_query($base + ['s' => $pg + 1])) . '">Eski haberler' . icon('next') . '</a>' : '') . '</span></div>';
    }
    foot();
}

const SCOPES = ['il' => 'İl', 'ilce' => 'İlçe', 'bolge' => 'Bölge', 'ulusal' => 'Ulusal', 'uluslararasi' => 'Uluslararası'];
const ETYPES = ['siir' => 'Şiir', 'kompozisyon' => 'Kompozisyon', 'robot' => 'Robot yarışması', 'sinema' => 'Sinema', 'diger' => 'Diğer (belirtiniz)'];
function etype_label($n)
{
    if ($n['etype'] === 'diger') return $n['etype_other'] !== '' ? $n['etype_other'] : 'Diğer';
    return isset(ETYPES[$n['etype']]) ? ETYPES[$n['etype']] : '';
}
function event_info_html($n)
{
    $scope = isset(SCOPES[$n['scope']]) ? SCOPES[$n['scope']] : '';
    $et = etype_label($n);
    $aw = (int)$n['awarded'] === 1;
    if ($scope === '' && $et === '' && !$aw) return '';
    $o = '<section class="evi' . ($aw ? ' aw' : '') . '" aria-label="Etkinlik bilgileri"><dl>';
    if ($et !== '') $o .= '<div><dt>Etkinlik türü</dt><dd>' . e($et) . '</dd></div>';
    if ($scope !== '') $o .= '<div><dt>Etkinlik kapsamı</dt><dd>' . e($scope) . '</dd></div>';
    if ($aw) {
        $o .= '<div class="dg"><dt>Derece</dt><dd>' . e($n['degree']) . '</dd></div>';
        if (trim($n['students']) !== '') $o .= '<div class="wide"><dt>Derece alan öğrenciler</dt><dd>' . nl2br(e($n['students'])) . '</dd></div>';
        if (trim($n['teachers']) !== '') $o .= '<div class="wide"><dt>Derece alan öğrencilerin öğretmenleri</dt><dd>' . nl2br(e($n['teachers'])) . '</dd></div>';
    }
    return $o . '</dl></section>';
}
function page_news()
{
    need_login();
    $n = row('SELECT n.*, u.name AS uname FROM news n LEFT JOIN users u ON u.id=n.user_id WHERE n.id=?', [(int)(isset($_GET['id']) ? $_GET['id'] : 0)]);
    if (!$n) fail(404, 'Haber bulunamadı.');
    $fs = rows('SELECT * FROM files WHERE news_id=? ORDER BY id', [$n['id']]);
    $imgs = array_values(array_filter($fs, function ($f) { return $f['kind'] === 'image'; }));
    $vids = array_filter($fs, function ($f) { return $f['kind'] === 'video'; });
    $docs = array_filter($fs, function ($f) { return $f['kind'] === 'doc'; });
    head($n['title'], 'home');
    echo '<a class="back" href="./">' . icon('back') . 'Haberler</a>';
    echo '<h1 class="dh">' . e($n['title']) . '</h1>';
    $by = by_of($n);
    echo '<div class="dmeta"><span>' . e(tr_date($n['news_date'])) . '</span>' . ($by !== '' ? '<span>Ekleyen: ' . e($by) . '</span>' : '');
    if (can_edit_news($n)) {
        echo '<div class="acts"><a class="btn small" href="?p=news_form&amp;id=' . (int)$n['id'] . '">Düzenle</a>'
            . '<form method="post" action="?p=news_delete&amp;id=' . (int)$n['id'] . '">' . csrf_field() . '<button class="btn small danger" type="submit" data-arm="Silmeyi onayla">Sil</button></form></div>';
    }
    echo '</div>';
    echo event_info_html($n);
    if ($imgs) echo '<a class="big" href="?f=' . (int)$imgs[0]['id'] . '" data-lb><img src="?f=' . (int)$imgs[0]['id'] . '&amp;w=1200" alt="' . e($n['title']) . '"></a>';
    echo '<div class="read">' . fmt_body($n['body']) . '</div>';
    if (count($imgs) > 1) {
        echo '<section class="sec"><h2>Fotoğraflar</h2><div class="gal">';
        foreach (array_slice($imgs, 1) as $f) echo '<a href="?f=' . (int)$f['id'] . '" data-lb><img src="?f=' . (int)$f['id'] . '&amp;w=640" alt="" loading="lazy"></a>';
        echo '</div></section>';
    }
    if ($vids) {
        echo '<section class="sec"><h2>Videolar</h2><div class="vids">';
        foreach ($vids as $f) echo '<video src="?f=' . (int)$f['id'] . '" controls preload="metadata" playsinline></video>';
        echo '</div></section>';
    }
    $yts = rows('SELECT yt FROM links WHERE news_id=? ORDER BY id', [$n['id']]);
    if ($yts) {
        echo '<section class="sec"><h2>YouTube videoları</h2><div class="vids">';
        foreach ($yts as $y) echo '<div class="yt"><iframe src="https://www.youtube-nocookie.com/embed/' . e($y['yt']) . '" title="YouTube videosu" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div><p class="ytl"><a href="https://www.youtube.com/watch?v=' . e($y['yt']) . '" target="_blank" rel="noopener noreferrer">YouTube\'da aç</a></p>';
        echo '</div></section>';
    }
    if ($docs) {
        echo '<section class="sec"><h2>Belgeler</h2><div class="docs">';
        foreach ($docs as $f) echo '<a class="doc" href="?f=' . (int)$f['id'] . '&amp;dl=1">' . icon('doc') . '<b>' . e($f['orig']) . '</b><small>' . e(human_size((int)$f['size'])) . '</small></a>';
        echo '</div></section>';
    }
    foot();
}

/* ---------- Haber ekle / düzenle / sil ---------- */
function collect_uploads()
{
    $out = []; $err = [];
    $groups = ['media' => 'photo', 'docs' => 'doc'];
    foreach ($groups as $field => $perm) {
        if (empty($_FILES[$field]['name'])) continue;
        $names = (array)$_FILES[$field]['name'];
        foreach ($names as $i => $name) {
            $er = (int)$_FILES[$field]['error'][$i];
            if ($er === UPLOAD_ERR_NO_FILE) continue;
            $name = trim(preg_replace('/[\x00-\x1f\/\\\\]+/', '', basename((string)$name)));
            if (!can($perm)) { $err[] = 'Bu dosya türünü ekleme izniniz yok: ' . $name; continue; }
            if ($er !== UPLOAD_ERR_OK) { $err[] = $name . ': yüklenemedi' . ($er === UPLOAD_ERR_INI_SIZE || $er === UPLOAD_ERR_FORM_SIZE ? ' (dosya çok büyük)' : ''); continue; }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!isset(KIND_EXT[$field][$ext])) { $err[] = $name . ': bu dosya türü desteklenmiyor'; continue; }
            $tmp = $_FILES[$field]['tmp_name'][$i];
            $size = (int)$_FILES[$field]['size'][$i];
            if ($size > MAX_FILE) { $err[] = $name . ': 100 MB sınırını aşıyor'; continue; }
            $kind = KIND_EXT[$field][$ext];
            if ($kind === 'image' && !@getimagesize($tmp)) { $err[] = $name . ': geçerli bir görsel değil'; continue; }
            $out[] = ['tmp' => $tmp, 'orig' => mb_substr($name, 0, 150), 'ext' => $ext, 'kind' => $kind, 'size' => $size];
        }
    }
    return [$out, $err];
}

function page_news_form()
{
    need_login();
    if (!can('news')) fail(403, 'Haber ekleme izniniz yok.');
    $id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
    $n = null; $files = [];
    if ($id) {
        $n = row('SELECT * FROM news WHERE id=?', [$id]);
        if (!$n) fail(404, 'Haber bulunamadı.');
        if (!can_edit_news($n)) fail(403, 'Bu haberi düzenleme yetkiniz yok.');
        $files = rows('SELECT * FROM files WHERE news_id=? ORDER BY id', [$id]);
    }
    $u = me();
    $v = ['title' => $n ? $n['title'] : '', 'date' => $n ? $n['news_date'] : date('Y-m-d'), 'body' => $n ? $n['body'] : '', 'author' => $n ? (string)$n['author'] : $u['name']];
    foreach (['scope', 'etype', 'etype_other', 'degree', 'students', 'teachers'] as $k) $v[$k] = $n ? (string)$n[$k] : '';
    $v['awarded'] = $n ? (int)$n['awarded'] : 0;
    $v['yt'] = $n ? implode("\n", array_map(function ($r) { return 'https://youtu.be/' . $r['yt']; }, rows('SELECT yt FROM links WHERE news_id=? ORDER BY id', [$n['id']]))) : '';
    $err = [];
    if (is_post()) {
        if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
            $m = 'Gönderilen dosyalar sunucu sınırını aşıyor. Daha az dosyayla deneyin.';
            if (is_xhr()) json_out(['ok' => false, 'error' => $m]);
            fail(413, $m);
        }
        check_csrf();
        $v = ['title' => trim((string)$_POST['title']), 'date' => (string)$_POST['date'], 'body' => trim((string)$_POST['body']), 'author' => trim((string)$_POST['author'])];
        $v['scope'] = (string)(isset($_POST['scope']) ? $_POST['scope'] : '');
        $v['etype'] = (string)(isset($_POST['etype']) ? $_POST['etype'] : '');
        $v['etype_other'] = trim((string)(isset($_POST['etype_other']) ? $_POST['etype_other'] : ''));
        $v['awarded'] = !empty($_POST['awarded']) ? 1 : 0;
        $v['degree'] = trim((string)(isset($_POST['degree']) ? $_POST['degree'] : ''));
        $v['students'] = trim((string)(isset($_POST['students']) ? $_POST['students'] : ''));
        $v['teachers'] = trim((string)(isset($_POST['teachers']) ? $_POST['teachers'] : ''));
        if ($v['scope'] !== '' && !isset(SCOPES[$v['scope']])) $v['scope'] = '';
        if ($v['etype'] !== '' && !isset(ETYPES[$v['etype']])) $v['etype'] = '';
        if ($v['etype'] !== 'diger') $v['etype_other'] = '';
        if ($v['etype'] === 'diger' && $v['etype_other'] === '') $err[] = 'Etkinlik türü "Diğer" ise türünü yazın.';
        if ($v['awarded']) {
            if ($v['degree'] === '') $err[] = 'Derece alındıysa dereceyi yazın (örn. 1.lik, 2.lik, 3.lük, mansiyon).';
            if ($v['scope'] === '') $err[] = 'Derece alındıysa etkinlik kapsamını seçin.';
            if ($v['etype'] === '') $err[] = 'Derece alındıysa etkinlik türünü seçin.';
            if ($v['students'] === '') $err[] = 'Derece alındıysa derece alan öğrenci(ler)in adını yazın.';
            if ($v['teachers'] === '') $err[] = 'Derece alındıysa öğrencilerin öğretmen(ler)ini yazın.';
        } else { $v['degree'] = ''; $v['students'] = ''; $v['teachers'] = ''; }
        foreach (['degree' => 80, 'etype_other' => 80, 'students' => 1000, 'teachers' => 1000] as $k => $mx) if (mb_strlen($v[$k]) > $mx) $err[] = 'Çok uzun bir bilgi girildi (en çok ' . $mx . ' karakter).';
        if ($v['title'] === '') $err[] = 'Haber başlığını yazın.';
        if (mb_strlen($v['title']) > 160) $err[] = 'Başlık en çok 160 karakter olabilir.';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v['date']) || !strtotime($v['date'])) $err[] = 'Geçerli bir tarih seçin.';
        if ($v['body'] === '') $err[] = 'Haber metnini yazın.';
        if (mb_strlen($v['body']) > 20000) $err[] = 'Haber metni en çok 20.000 karakter olabilir.';
        if (mb_strlen($v['author']) > 80) $err[] = 'Ekleyen adı en çok 80 karakter olabilir.';
        list($ups, $uerr) = collect_uploads();
        $err = array_merge($err, $uerr);
        $ytIds = [];
        foreach (preg_split('/\R/u', (string)(isset($_POST['yt']) ? $_POST['yt'] : '')) as $ln) {
            $ln = trim($ln);
            if ($ln === '') continue;
            $yid = yt_id($ln);
            if ($yid === null) { $err[] = 'Geçerli bir YouTube bağlantısı değil: ' . mb_substr($ln, 0, 60); continue; }
            if (!in_array($yid, $ytIds, true)) $ytIds[] = $yid;
        }
        if (count($ytIds) > 10) $err[] = 'Bir habere en çok 10 YouTube bağlantısı eklenebilir.';
        $v['yt'] = isset($_POST['yt']) ? (string)$_POST['yt'] : '';
        if (!is_admin() && $ups) {
            $L = limits();
            $names = ['image' => 'fotoğraf', 'video' => 'video', 'doc' => 'belge'];
            $have = ['image' => 0, 'video' => 0, 'doc' => 0]; $new = $have;
            $rmIds = array_map('intval', (array)(isset($_POST['rm']) ? $_POST['rm'] : []));
            foreach ($files as $ef) if (!in_array((int)$ef['id'], $rmIds, true) && isset($have[$ef['kind']])) $have[$ef['kind']]++;
            foreach ($ups as $up) {
                if (isset($new[$up['kind']])) $new[$up['kind']]++;
                if ($up['kind'] === 'video' && $L['video_mb'] > 0 && $up['size'] > $L['video_mb'] * 1048576) $err[] = $up['orig'] . ': video ' . $L['video_mb'] . ' MB sınırını aşıyor. Videoyu telefonda küçültüp (örn. 720p) yeniden deneyin.';
            }
            foreach ($new as $kd => $cnt) {
                if ($cnt > 0 && $L[$kd] > 0 && $have[$kd] + $cnt > $L[$kd]) $err[] = 'Bir habere en çok ' . $L[$kd] . ' ' . $names[$kd] . ' eklenebilir' . ($have[$kd] ? ' (şu an ' . $have[$kd] . ' var)' : '') . '.';
            }
        }
        if (!$err) {
            $now = time();
            if ($n) {
                q('UPDATE news SET title=?,body=?,news_date=?,author=?,scope=?,etype=?,etype_other=?,awarded=?,degree=?,students=?,teachers=?,updated_at=? WHERE id=?', [$v['title'], $v['body'], $v['date'], $v['author'], $v['scope'], $v['etype'], $v['etype_other'], $v['awarded'], $v['degree'], $v['students'], $v['teachers'], $now, $n['id']]);
                $nid = (int)$n['id'];
            } else {
                q('INSERT INTO news(title,body,news_date,author,scope,etype,etype_other,awarded,degree,students,teachers,user_id,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [$v['title'], $v['body'], $v['date'], $v['author'], $v['scope'], $v['etype'], $v['etype_other'], $v['awarded'], $v['degree'], $v['students'], $v['teachers'], $u['id'], $now, $now]);
                $nid = (int)db()->lastInsertId();
            }
            q('DELETE FROM links WHERE news_id=?', [$nid]);
            foreach ($ytIds as $yid) q('INSERT INTO links(news_id,yt) VALUES(?,?)', [$nid, $yid]);
            foreach ((array)(isset($_POST['rm']) ? $_POST['rm'] : []) as $rid) {
                $f = row('SELECT * FROM files WHERE id=? AND news_id=?', [(int)$rid, $nid]);
                if ($f) { rm_file($f); q('DELETE FROM files WHERE id=?', [$f['id']]); }
            }
            $bad = [];
            foreach ($ups as $up) {
                $stored = bin2hex(random_bytes(16)) . '.' . $up['ext'];
                if (move_uploaded_file($up['tmp'], data_dir() . '/uploads/' . $stored)) {
                    shrink_image(data_dir() . '/uploads/' . $stored);
                    $up['size'] = (int)@filesize(data_dir() . '/uploads/' . $stored);
                    q('INSERT INTO files(news_id,kind,orig,stored,size,created_at) VALUES(?,?,?,?,?,?)', [$nid, $up['kind'], $up['orig'], $stored, $up['size'], $now]);
                } else $bad[] = $up['orig'];
            }
            logit(($n ? 'Haber düzenlendi: ' : 'Haber eklendi: ') . $v['title']);
            $cnt = row("SELECT SUM(kind='image') i, SUM(kind='video') v, SUM(kind='doc') d FROM files WHERE news_id=?", [$nid]);
            notify(($n ? 'Haber düzenlendi: ' : 'Yeni haber: ') . $v['title'], [($n ? 'Haber düzenlendi: ' : 'Yeni haber eklendi: ') . $v['title'], 'Tarih: ' . $v['date'], 'Dosyalar: ' . (int)$cnt['i'] . ' fotoğraf, ' . (int)$cnt['v'] . ' video, ' . (int)$cnt['d'] . ' belge', 'Bağlantı: ' . news_url($nid)], news_url($nid));
            if ($bad) { flash('Haber kaydedildi ama şu dosyalar eklenemedi: ' . implode(', ', $bad), 'err'); $dest = '?p=news_form&id=' . $nid; }
            else { flash('✅ Haber başarıyla kaydedildi.'); $dest = '?p=news&id=' . $nid; }
            if (is_xhr()) json_out(['ok' => true, 'go' => $dest]);
            go($dest);
        }
        if (is_xhr()) json_out(['ok' => false, 'error' => implode(' ', $err)]);
    }
    head($n ? 'Haberi düzenle' : 'Yeni haber', $n ? 'home' : '');
    echo '<a class="back" href="' . ($n ? '?p=news&amp;id=' . (int)$n['id'] : './') . '">' . icon('back') . ($n ? 'Habere dön' : 'Haberler') . '</a>';
    echo '<div class="phead"><h1>' . ($n ? 'Haberi düzenle' : 'Yeni haber') . '</h1></div>';
    if ($err) echo '<div class="msg err"><ul><li>' . implode('</li><li>', array_map('e', $err)) . '</li></ul></div>';
    echo '<form class="panel" id="nf" method="post" enctype="multipart/form-data" action="?p=news_form' . ($n ? '&amp;id=' . (int)$n['id'] : '') . '">' . csrf_field();
    echo '<label class="lab" for="title">Haber başlığı</label><p class="fh">Etkinliğin adını yazınız.</p><input class="field title" id="title" name="title" maxlength="160" value="' . e($v['title']) . '" placeholder="Örn. Küçük prens etkinliği" required>';
    echo '<div class="two"><div><label class="lab" for="date">Haber tarihi</label><input class="field" id="date" name="date" type="date" value="' . e($v['date']) . '" required></div>'
        . '<div><label class="lab" for="author">Haberi ekleyen</label><input class="field" id="author" name="author" maxlength="80" value="' . e($v['author']) . '" placeholder="Ad Soyad"></div></div>';
    echo '<label class="lab" for="body">Haber metni</label><p class="fh">Etkinlik hakkında mümkün olduğunca detaylı bilgi yazınız.</p><textarea class="field" id="body" name="body" maxlength="20000" placeholder="Etkinlik ne zaman ve nerede yapıldı, kimler katıldı, neler yapıldı?" required>' . e($v['body']) . '</textarea>';
    echo '<fieldset class="evf"><legend>Etkinlik bilgileri <small>(isteğe bağlı; derece alındıysa zorunlu)</small></legend><div class="two">';
    echo '<div><label class="lab" for="etype">Etkinlik türü</label><select class="field" id="etype" name="etype"><option value="">Seçiniz</option>';
    foreach (ETYPES as $k => $lb) echo '<option value="' . e($k) . '"' . ($v['etype'] === $k ? ' selected' : '') . '>' . e($lb) . '</option>';
    echo '</select></div><div><label class="lab" for="scope">Etkinlik kapsamı</label><select class="field" id="scope" name="scope"><option value="">Seçiniz</option>';
    foreach (SCOPES as $k => $lb) echo '<option value="' . e($k) . '"' . ($v['scope'] === $k ? ' selected' : '') . '>' . e($lb) . '</option>';
    echo '</select></div></div>';
    echo '<div id="etOther"><label class="lab" for="etype_other">Etkinlik türünü belirtiniz</label><input class="field" id="etype_other" name="etype_other" maxlength="80" value="' . e($v['etype_other']) . '" placeholder="Örn. Resim yarışması"></div>';
    echo '<label class="chk"><input type="checkbox" id="awarded" name="awarded" value="1"' . ($v['awarded'] ? ' checked' : '') . '> Bu etkinlikte derece alındı</label>';
    echo '<div id="awBox"><p class="fh">Derece alındıysa aşağıdaki bilgileri ve yukarıdaki etkinlik türü ile kapsamını eksiksiz doldurunuz.</p>'
        . '<label class="lab" for="degree">Alınan derece</label><input class="field" id="degree" name="degree" maxlength="80" value="' . e($v['degree']) . '" placeholder="Örn. 1.lik, 2.lik, 3.lük, mansiyon">'
        . '<label class="lab" for="students">Derece alan öğrenci(ler)</label><p class="fh">Her satıra bir öğrenci; sınıfını da yazabilirsiniz (örn. Ayşe Yılmaz - 10/A).</p><textarea class="field" id="students" name="students" rows="3" maxlength="1000" style="min-height:0">' . e($v['students']) . '</textarea>'
        . '<label class="lab" for="teachers">Derece alan öğrencilerin öğretmen(ler)i</label><p class="fh">Her satıra bir öğretmen.</p><textarea class="field" id="teachers" name="teachers" rows="2" maxlength="1000" style="min-height:0">' . e($v['teachers']) . '</textarea></div></fieldset>';
    echo '<script>(function(){var a=document.getElementById("awarded"),b=document.getElementById("awBox"),t=document.getElementById("etype"),o=document.getElementById("etOther");function u(){b.style.display=a.checked?"":"none";o.style.display=t.value==="diger"?"":"none";}a.addEventListener("change",u);t.addEventListener("change",u);u();})();</script>';
    if ($files) {
        echo '<label class="lab">Ekli dosyalar</label><div class="tiles">';
        foreach ($files as $f) {
            echo '<div class="mini">' . ($f['kind'] === 'image' ? '<img src="?f=' . (int)$f['id'] . '&amp;w=640" alt="">' : '<div class="ph">' . icon($f['kind']) . '</div>')
                . e($f['orig']) . '<label><input type="checkbox" name="rm[]" value="' . (int)$f['id'] . '" data-kind="' . e($f['kind']) . '"> Kaldır</label></div>';
        }
        echo '</div>';
    }
    $LM = limits(); $limHint = ''; $docHint = ''; $LIMJS = 'null';
    if (!is_admin()) {
        $parts = [];
        if ($LM['image'] > 0) $parts[] = 'en çok ' . $LM['image'] . ' fotoğraf';
        if ($LM['video'] > 0) $parts[] = $LM['video'] . ' video';
        $limHint = $parts ? ' Bir habere ' . implode(', ', $parts) . ' eklenebilir.' : '';
        if ($LM['video_mb'] > 0) $limHint .= ' Video en çok ' . $LM['video_mb'] . ' MB.';
        if ($LM['doc'] > 0) $docHint = ' Bir habere en çok ' . $LM['doc'] . ' belge.';
        $have = ['image' => 0, 'video' => 0, 'doc' => 0];
        foreach ($files as $ef) if (isset($have[$ef['kind']])) $have[$ef['kind']]++;
        $LIMJS = json_encode(['lim' => ['image' => $LM['image'], 'video' => $LM['video'], 'doc' => $LM['doc']], 'mb' => $LM['video_mb'], 'have' => $have]);
    }
    if (can('photo')) {
        echo '<label class="lab" for="media">Fotoğraf ve videolar</label><label class="drop">' . icon('upload') . '<div><b>Fotoğraf / video seç</b><span>Telefonda galeri açılır, bilgisayarda dosyaları buraya bırakabilirsiniz. Fotoğraflar otomatik küçültülür. Video mp4, webm veya mov.' . $limHint . '</span></div>'
            . '<input id="media" name="media[]" type="file" multiple accept="image/*,video/*"></label><div class="sels" id="mediaSel"></div>';
    }
    echo '<label class="lab" for="yt">YouTube bağlantıları</label><textarea class="field" id="yt" name="yt" rows="2" style="min-height:0" placeholder="https://youtu.be/...">' . e($v['yt']) . '</textarea>'
        . '<p class="hint" style="margin:6px 0 0;color:var(--ink2);font-size:14px">Uzun videoları sunucuya yüklemek yerine YouTube\'a yükleyin (görünürlük: "Liste dışı" seçilebilir) ve bağlantısını buraya yapıştırın. Her satıra bir bağlantı yazın.</p>';
    if (can('doc')) {
        echo '<label class="lab" for="docs">Belgeler</label><label class="drop">' . icon('doc') . '<div><b>Belge seç</b><span>Telefonda dosyalar açılır, bilgisayarda dosyaları buraya bırakabilirsiniz. PDF, Word, Excel, PowerPoint vb.; dosya başına en çok 100 MB.' . $docHint . '</span></div>'
            . '<input id="docs" name="docs[]" type="file" multiple accept="application/pdf,.pdf,application/msword,.doc,application/vnd.openxmlformats-officedocument.wordprocessingml.document,.docx,application/vnd.ms-excel,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,.xlsx,application/vnd.ms-powerpoint,.ppt,application/vnd.openxmlformats-officedocument.presentationml.presentation,.pptx,.odt,.ods,.odp,.rtf,.txt,.csv,text/plain,text/csv"></label><div class="sels" id="docsSel"></div>';
    }
    echo '<div class="prog" id="prog"><i></i></div><p class="row" style="margin:26px 0 0"><button class="btn primary" id="save" type="submit">' . ($n ? 'Değişiklikleri kaydet' : 'Haberi kaydet') . '</button><a class="btn" href="' . ($n ? '?p=news&amp;id=' . (int)$n['id'] : './') . '">Vazgeç</a><span id="fm" class="hint" role="status"></span></p></form>';
    echo '<script>var LIMS=' . $LIMJS . ';' . <<<'JS'
(function(){
var f=document.getElementById('nf'); if(!f) return;
function sz(b){ return b>1048576?(b/1048576).toFixed(1)+' MB':Math.max(1,Math.round(b/1024))+' KB'; }
['media','docs'].forEach(function(id){
  var inp=document.getElementById(id), box=document.getElementById(id+'Sel'); if(!inp) return;
  inp.addEventListener('change',function(){
    box.innerHTML='';
    Array.prototype.forEach.call(inp.files,function(file){
      var d=document.createElement('div'); d.className='sel';
      if(/^image\//.test(file.type)){ var i=document.createElement('img'); i.src=URL.createObjectURL(file); i.alt=''; d.appendChild(i); }
      var s=document.createElement('span'); s.textContent=file.name+' ('+sz(file.size)+')'; d.appendChild(s); box.appendChild(d);
    });
  });
});
function resize(file){ return new Promise(function(res){
  if(!/^image\/(jpeg|png|webp)$/.test(file.type)){ res(file); return; }
  var img=new Image(), u=URL.createObjectURL(file);
  img.onload=function(){
    var s=Math.min(1,1800/Math.max(img.width,img.height));
    if(s>=1&&file.size<1500000){ URL.revokeObjectURL(u); res(file); return; }
    var c=document.createElement('canvas'); c.width=Math.round(img.width*s); c.height=Math.round(img.height*s);
    var x=c.getContext('2d'); x.fillStyle='#fff'; x.fillRect(0,0,c.width,c.height); x.drawImage(img,0,0,c.width,c.height);
    c.toBlob(function(b){ URL.revokeObjectURL(u); res(b||file); },'image/jpeg',0.86);
  };
  img.onerror=function(){ URL.revokeObjectURL(u); res(file); };
  img.src=u; }); }
function box(t){ var d=document.getElementById('errbox'); if(!d){ d=document.createElement('div'); d.id='errbox'; d.className='msg err'; f.parentNode.insertBefore(d,f); } d.textContent=t; d.scrollIntoView({block:'center'}); }
f.addEventListener('submit',function(ev){
  ev.preventDefault();
  var btn=document.getElementById('save'), fm=document.getElementById('fm'), pr=document.getElementById('prog');
  var big=''; ['media','docs'].forEach(function(id){ var i=document.getElementById(id); if(i) Array.prototype.forEach.call(i.files,function(x){ if(x.size>104857600&&!/^image\//.test(x.type)) big=x.name+' 100 MB sınırını aşıyor.'; }); });
  if(big){ box(big); return; }
  var bad='', mi0=document.getElementById('media');
  if(mi0) Array.prototype.forEach.call(mi0.files,function(x){ if(!bad&&!/\.(jpe?g|png|gif|webp|mp4|m4v|webm|mov)$/i.test(x.name)&&!/^(image\/(jpeg|png|gif|webp)|video\/(mp4|webm|quicktime))$/.test(x.type)) bad=x.name+': bu biçim desteklenmiyor. JPG, PNG, WebP, GIF, MP4, WebM veya MOV seçin.'; });
  if(bad){ box(bad); return; }
  if(LIMS){
    var have={image:LIMS.have.image,video:LIMS.have.video,doc:LIMS.have.doc}, nw={image:0,video:0,doc:0}, nm={image:'fotoğraf',video:'video',doc:'belge'}, msg='';
    Array.prototype.forEach.call(f.querySelectorAll('input[name="rm[]"]:checked'),function(c){ if(have[c.dataset.kind]>0) have[c.dataset.kind]--; });
    var mi=document.getElementById('media'), di=document.getElementById('docs');
    if(mi) Array.prototype.forEach.call(mi.files,function(x){ var v=/^video\//.test(x.type); nw[v?'video':'image']++; if(v&&LIMS.mb>0&&x.size>LIMS.mb*1048576&&!msg) msg=x.name+': video '+LIMS.mb+' MB sınırını aşıyor. Videoyu telefonda küçültüp (örn. 720p) yeniden deneyin.'; });
    if(di) nw.doc=di.files.length;
    ['image','video','doc'].forEach(function(k){ if(!msg&&nw[k]>0&&LIMS.lim[k]>0&&have[k]+nw[k]>LIMS.lim[k]) msg='Bir habere en çok '+LIMS.lim[k]+' '+nm[k]+' eklenebilir'+(have[k]?' (şu an '+have[k]+' var)':'')+'. Fazla dosyaları kaldırın.'; });
    if(msg){ box(msg); return; }
  }
  btn.disabled=true; fm.textContent='Hazırlanıyor…';
  var fd=new FormData(f), inp=document.getElementById('media'), chain=Promise.resolve();
  if(inp&&inp.files.length){
    fd.delete('media[]');
    var fl=Array.prototype.slice.call(inp.files);
    chain=Promise.all(fl.map(resize)).then(function(list){
      list.forEach(function(b,i){ var n=fl[i].name; if(b!==fl[i]) n=n.replace(/\.\w+$/,'')+'.jpg'; fd.append('media[]',b,n); });
    });
  }
  chain.then(function(){
    var x=new XMLHttpRequest(); x.open('POST',f.action); x.setRequestHeader('X-Requested-With','xhr');
    pr.style.display='block';
    x.upload.onprogress=function(e){ if(e.lengthComputable){ var p=Math.round(100*e.loaded/e.total); pr.firstChild.style.width=p+'%'; fm.textContent='Yükleniyor %'+p; } };
    x.onload=function(){ var r=null; try{ r=JSON.parse(x.responseText); }catch(e){}
      if(r&&r.ok){ location.href=r.go; return; }
      fm.textContent=''; pr.style.display='none'; btn.disabled=false;
      box((r&&r.error)||'Kaydedilemedi. Biraz sonra yeniden deneyin.'); };
    x.onerror=function(){ pr.style.display='none'; btn.disabled=false; fm.textContent=''; box('Bağlantı hatası. Yeniden deneyin.'); };
    x.send(fd);
  });
});
})();
JS
        . '</script>';
    foot();
}

function page_news_delete()
{
    need_login();
    if (!is_post()) go('./');
    check_csrf();
    $n = row('SELECT * FROM news WHERE id=?', [(int)$_GET['id']]);
    if (!$n || !can_edit_news($n)) fail(403, 'Bu haberi silme yetkiniz yok.');
    foreach (rows('SELECT * FROM files WHERE news_id=?', [$n['id']]) as $f) rm_file($f);
    q('DELETE FROM news WHERE id=?', [$n['id']]);
    logit('Haber silindi: ' . $n['title']);
    notify('Haber silindi: ' . $n['title'], ['Haber silindi: ' . $n['title'], 'Tarih: ' . $n['news_date']]);
    flash('Haber silindi.');
    go('./');
}

/* ---------- Dosya sunumu (yalnızca giriş yapmış kullanıcılara) ---------- */
function page_file()
{
    if (!me()) { http_response_code(403); exit('Giriş gerekli.'); }
    $f = row('SELECT * FROM files WHERE id=?', [(int)$_GET['f']]);
    $path = $f ? data_dir() . '/uploads/' . basename($f['stored']) : '';
    if (!$f || !is_file($path)) { http_response_code(404); exit('Dosya bulunamadı.'); }
    $ext = strtolower(pathinfo($f['stored'], PATHINFO_EXTENSION));
    $mime = isset(MIMES[$ext]) ? MIMES[$ext] : 'application/octet-stream';
    $w = (int)(isset($_GET['w']) ? $_GET['w'] : 0);
    if ($f['kind'] === 'image' && $w > 0) {
        $tp = thumb_path($f, $w <= 700 ? 640 : 1200);
        if ($tp !== $path) { $path = $tp; $mime = 'image/jpeg'; }
    }
    session_write_close();
    $size = filesize($path);
    $inline = in_array($f['kind'], ['image', 'video'], true) && empty($_GET['dl']);
    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; sandbox");
    header('Cache-Control: private, max-age=86400');
    header('Accept-Ranges: bytes');
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . "; filename*=UTF-8''" . rawurlencode($f['orig']));
    $start = 0; $end = $size - 1;
    if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m) && ($m[1] !== '' || $m[2] !== '')) {
        if ($m[1] === '') $start = max(0, $size - (int)$m[2]);
        else { $start = (int)$m[1]; if ($m[2] !== '') $end = min($end, (int)$m[2]); }
        if ($start > $end || $start >= $size) { http_response_code(416); header("Content-Range: bytes */$size"); exit; }
        http_response_code(206);
        header("Content-Range: bytes $start-$end/$size");
    }
    header('Content-Length: ' . ($end - $start + 1));
    while (ob_get_level()) ob_end_clean();
    $fh = fopen($path, 'rb');
    fseek($fh, $start);
    $left = $end - $start + 1;
    while ($left > 0 && !feof($fh)) {
        $chunk = fread($fh, min(131072, $left));
        if ($chunk === false) break;
        echo $chunk;
        $left -= strlen($chunk);
        flush();
    }
    fclose($fh);
    exit;
}

/* ---------- Kullanıcı yönetimi ---------- */
function perm_boxes($u = null)
{
    $o = '';
    foreach (PERMS as $k => $label) {
        $on = $u ? !empty($u['p_' . $k]) : ($k === 'news');
        $o .= '<label class="chk"><input type="checkbox" name="p_' . $k . '" value="1"' . ($on ? ' checked' : '') . '><span>' . e($label) . '</span></label>';
    }
    return $o;
}
function perms_from_post() { $a = []; foreach (PERMS as $k => $_) $a[] = isset($_POST['p_' . $k]) ? 1 : 0; return $a; }
function perm_tags($u)
{
    if ($u['role'] === 'admin') return '<span class="tag">Yönetici: tüm yetkiler</span>';
    $short = ['news' => 'Haber ekler', 'photo' => 'Foto/video ekler', 'doc' => 'Belge ekler', 'manage' => 'Başkalarının haberlerini yönetir'];
    $o = '';
    foreach ($short as $k => $label) if (!empty($u['p_' . $k])) $o .= '<span class="tag">' . e($label) . '</span>';
    return $o !== '' ? $o : '<span class="tag off">Yalnızca okur</span>';
}
function pw_script()
{
    return '<script>document.getElementById("gen").onclick=function(){var s="abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789",a=new Uint32Array(10),o="";crypto.getRandomValues(a);for(var i=0;i<10;i++)o+=s[a[i]%s.length];document.getElementById("pw").value=o;};</script>';
}
function initial($name) { return e(mb_strtoupper(mb_substr($name, 0, 1))); }

function page_users()
{
    need_admin();
    $err = [];
    $v = ['name' => '', 'username' => '', 'role' => 'user'];
    if (is_post()) {
        check_csrf();
        $v = ['name' => trim((string)$_POST['name']), 'username' => trim((string)$_POST['username']), 'role' => $_POST['role'] === 'admin' ? 'admin' : 'user'];
        $pw = (string)$_POST['password'];
        if ($v['name'] === '') $err[] = 'Ad soyad yazın.';
        if (!preg_match('/^[A-Za-z0-9._-]{3,30}$/', $v['username'])) $err[] = 'Kullanıcı adı 3-30 karakter olmalı (harf, rakam, nokta, tire, alt çizgi; Türkçe karakter yok).';
        elseif (row('SELECT id FROM users WHERE username=?', [$v['username']])) $err[] = 'Bu kullanıcı adı zaten var.';
        if (strlen($pw) < 8) $err[] = 'Şifre en az 8 karakter olmalı.';
        if (!$err) {
            $p = perms_from_post();
            q('INSERT INTO users(username,name,pass,role,active,p_news,p_photo,p_doc,p_manage,created_at) VALUES(?,?,?,?,1,?,?,?,?,?)',
                [$v['username'], $v['name'], password_hash($pw, PASSWORD_DEFAULT), $v['role'], $p[0], $p[1], $p[2], $p[3], time()]);
            logit('Kullanıcı eklendi: ' . $v['username']);
            flash('Kullanıcı eklendi: ' . $v['username'] . '. Şifreyi ona iletin.');
            go('?p=users');
        }
    }
    head('Kullanıcılar', 'users');
    echo '<div class="phead"><div><h1>Kullanıcılar</h1><p class="sub">Kimin neyi ekleyebileceğini buradan belirlersiniz.</p></div></div><div class="panel wide">';
    foreach (rows('SELECT * FROM users ORDER BY role, name') as $u) {
        echo '<div class="urow"><span class="av">' . initial($u['name']) . '</span><div><div class="nm">' . e($u['name']) . '</div><div class="un">' . e($u['username'])
            . ($u['active'] ? '' : ' <span class="tag off">hesap kapalı</span>') . ($u['last_login'] ? ', son giriş ' . e(date('d.m.Y H:i', (int)$u['last_login'])) : ', hiç giriş yapmadı') . '</div></div>'
            . '<a class="btn small" href="?p=user&amp;id=' . (int)$u['id'] . '">Düzenle</a><div class="pm">' . perm_tags($u) . '</div></div>';
    }
    echo '</div><form class="panel" method="post" autocomplete="off">' . csrf_field() . '<h2>Yeni kullanıcı ekle</h2>';
    if ($err) echo '<div class="msg err"><ul><li>' . implode('</li><li>', array_map('e', $err)) . '</li></ul></div>';
    echo '<div class="two"><div><label class="lab">Ad soyad</label><input class="field" name="name" value="' . e($v['name']) . '" required></div>'
        . '<div><label class="lab">Kullanıcı adı</label><input class="field" name="username" value="' . e($v['username']) . '" autocapitalize="none" required></div></div>'
        . '<label class="lab">Şifre (en az 8 karakter; kullanıcıya siz iletirsiniz)</label><div class="row"><input class="field" id="pw" name="password" style="flex:1 1 200px;width:auto" autocomplete="off" required>'
        . '<button class="btn" type="button" id="gen">Rastgele üret</button></div>'
        . '<label class="lab">Rol</label><select class="field" name="role"><option value="user">Kullanıcı</option><option value="admin"' . ($v['role'] === 'admin' ? ' selected' : '') . '>Yönetici (her şeyi yapar)</option></select>'
        . '<label class="lab">İzinler (kullanıcı rolü için)</label>' . perm_boxes()
        . '<p class="hint">Fotoğraf ve belge izinleri, haber ekleme iznine ek olarak çalışır. Her kullanıcı arşivi okuyabilir.</p>'
        . '<p style="margin:22px 0 0"><button class="btn primary" type="submit">Kullanıcıyı ekle</button></p></form>' . pw_script();
    foot();
}

function page_user()
{
    need_admin();
    $t = row('SELECT * FROM users WHERE id=?', [(int)$_GET['id']]);
    if (!$t) fail(404, 'Kullanıcı bulunamadı.');
    $self = (int)$t['id'] === (int)me()['id'];
    $err = [];
    if (is_post()) {
        check_csrf();
        $a = isset($_POST['a']) ? $_POST['a'] : 'save';
        $admins = (int)row("SELECT COUNT(*) c FROM users WHERE role='admin' AND active=1")['c'];
        if ($a === 'delete') {
            if ($self) $err[] = 'Kendi hesabınızı silemezsiniz.';
            elseif ($t['role'] === 'admin' && $t['active'] && $admins <= 1) $err[] = 'Son yönetici silinemez.';
            else {
                q("UPDATE news SET author=? WHERE user_id=? AND (author IS NULL OR author='')", [$t['name'], $t['id']]);
                q('DELETE FROM users WHERE id=?', [$t['id']]);
                logit('Kullanıcı silindi: ' . $t['username']);
                flash('Kullanıcı silindi. Eklediği haberler arşivde kalır.');
                go('?p=users');
            }
        } else {
            $name = trim((string)$_POST['name']);
            $role = $self ? $t['role'] : ($_POST['role'] === 'admin' ? 'admin' : 'user');
            $active = $self ? 1 : (isset($_POST['active']) ? 1 : 0);
            $np = (string)$_POST['password'];
            if ($name === '') $err[] = 'Ad soyad boş olamaz.';
            if ($np !== '' && strlen($np) < 8) $err[] = 'Yeni şifre en az 8 karakter olmalı.';
            if ($t['role'] === 'admin' && ($role !== 'admin' || !$active) && $admins <= 1) $err[] = 'Son yönetici düşürülemez veya kapatılamaz.';
            if (!$err) {
                $p = perms_from_post();
                q('UPDATE users SET name=?,role=?,active=?,p_news=?,p_photo=?,p_doc=?,p_manage=? WHERE id=?', [$name, $role, $active, $p[0], $p[1], $p[2], $p[3], $t['id']]);
                if ($np !== '') {
                    q('UPDATE users SET pass=? WHERE id=?', [password_hash($np, PASSWORD_DEFAULT), $t['id']]);
                    if ($self) { unset($_SESSION['ph']); me(true); }
                }
                logit('Kullanıcı güncellendi: ' . $t['username'] . ($np !== '' ? ' (şifre değiştirildi)' : ''));
                flash('Kullanıcı güncellendi.');
                go('?p=users');
            }
        }
    }
    head('Kullanıcıyı düzenle', 'users');
    echo '<a class="back" href="?p=users">' . icon('back') . 'Kullanıcılar</a><div class="phead"><div><h1>' . e($t['name']) . '</h1><p class="sub">Kullanıcı adı: ' . e($t['username']) . '</p></div></div>';
    if ($err) echo '<div class="msg err"><ul><li>' . implode('</li><li>', array_map('e', $err)) . '</li></ul></div>';
    echo '<form class="panel" method="post" autocomplete="off">' . csrf_field()
        . '<label class="lab">Ad soyad</label><input class="field" name="name" value="' . e($t['name']) . '" required>'
        . '<label class="lab">Rol</label><select class="field" name="role"' . ($self ? ' disabled' : '') . '><option value="user">Kullanıcı</option><option value="admin"' . ($t['role'] === 'admin' ? ' selected' : '') . '>Yönetici (her şeyi yapar)</option></select>'
        . '<label class="lab">İzinler (kullanıcı rolü için)</label>' . perm_boxes($t)
        . '<label class="chk"><input type="checkbox" name="active" value="1"' . ($t['active'] ? ' checked' : '') . ($self ? ' disabled' : '') . '><span>Hesap açık (kapatılırsa giriş yapamaz)</span></label>'
        . '<label class="lab">Yeni şifre (değiştirmek istemiyorsanız boş bırakın)</label><div class="row"><input class="field" id="pw" name="password" style="flex:1 1 200px;width:auto" autocomplete="off">'
        . '<button class="btn" type="button" id="gen">Rastgele üret</button></div>'
        . '<p class="row" style="margin:24px 0 0"><button class="btn primary" type="submit">Kaydet</button><a class="btn" href="?p=users">Vazgeç</a></p></form>';
    if (!$self) {
        echo '<form class="panel" method="post">' . csrf_field() . '<input type="hidden" name="a" value="delete"><h2>Kullanıcıyı sil</h2><p class="hint" style="margin:0 0 14px">Eklediği haberler arşivde kalır. Geçici olarak engellemek için hesabı kapatmanız yeterlidir.</p>'
            . '<button class="btn danger" type="submit" data-arm="Silmeyi onayla">Kullanıcıyı sil</button></form>';
    }
    echo pw_script();
    foot();
}

/* ---------- Hesabım ---------- */
function page_account()
{
    need_login();
    $u = me();
    $err = [];
    if (is_post()) {
        check_csrf();
        $cur = (string)$_POST['cur']; $p1 = (string)$_POST['p1']; $p2 = (string)$_POST['p2'];
        if (!password_verify($cur, $u['pass'])) $err[] = 'Mevcut şifre hatalı.';
        if (strlen($p1) < 8) $err[] = 'Yeni şifre en az 8 karakter olmalı.';
        if ($p1 !== $p2) $err[] = 'Yeni şifreler aynı değil.';
        if (!$err) {
            q('UPDATE users SET pass=? WHERE id=?', [password_hash($p1, PASSWORD_DEFAULT), $u['id']]);
            session_regenerate_id(true);
            unset($_SESSION['ph']);
            me(true);
            logit('Şifre değiştirildi');
            flash('Şifreniz değiştirildi.');
            go('?p=account');
        }
    }
    head('Hesabım', 'account');
    echo '<div class="phead"><div><h1>Hesabım</h1><p class="sub">' . e($u['name']) . ', kullanıcı adı: ' . e($u['username']) . '</p></div></div>';
    echo '<div class="panel"><h2>İzinleriniz</h2>' . perm_tags($u) . '</div>';
    if ($err) echo '<div class="msg err"><ul><li>' . implode('</li><li>', array_map('e', $err)) . '</li></ul></div>';
    echo '<form class="panel" method="post">' . csrf_field() . '<h2>Şifre değiştir</h2>'
        . '<label class="lab">Mevcut şifre</label><input class="field" type="password" name="cur" autocomplete="current-password" required>'
        . '<label class="lab">Yeni şifre (en az 8 karakter)</label><input class="field" type="password" name="p1" autocomplete="new-password" required>'
        . '<label class="lab">Yeni şifre (tekrar)</label><input class="field" type="password" name="p2" autocomplete="new-password" required>'
        . '<p style="margin:22px 0 0"><button class="btn primary" type="submit">Şifreyi değiştir</button></p></form>';
    foot();
}

/* ---------- Kayıtlar ve yedek ---------- */
function page_log()
{
    need_admin();
    head('Kayıtlar', 'log');
    echo '<div class="phead"><div><h1>İşlem kayıtları</h1><p class="sub">Son 300 işlem.</p></div></div><div class="panel wide"><table><tr><th>Zaman</th><th>Kullanıcı</th><th>İşlem</th></tr>';
    foreach (rows('SELECT * FROM log ORDER BY id DESC LIMIT 300') as $l)
        echo '<tr><td>' . e(date('d.m.Y H:i', (int)$l['ts'])) . '</td><td>' . e($l['who']) . '</td><td>' . e($l['action']) . '</td></tr>';
    echo '</table></div>';
    foot();
}

function build_backup_zip($tmp)
{
    $z = new ZipArchive();
    if ($z->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) return false;
    $used = []; $all = []; $json = [];
    foreach (rows('SELECT n.*, u.username FROM news n LEFT JOIN users u ON u.id=n.user_id ORDER BY n.news_date, n.id') as $n) {
        $base = $n['news_date'] . '-' . slug($n['title']);
        $dir = $base; $k = 2;
        while (isset($used[$dir])) $dir = $base . '-' . $k++;
        $used[$dir] = 1;
        $names = []; $fl = [];
        foreach (rows('SELECT * FROM files WHERE news_id=? ORDER BY id', [$n['id']]) as $f) {
            $nm = preg_replace('/[^\w.\- ]+/u', '_', $f['orig']);
            while (isset($names[$nm])) $nm = '_' . $nm;
            $names[$nm] = 1;
            $p = data_dir() . '/uploads/' . basename($f['stored']);
            if (is_file($p)) { $z->addFile($p, "haberler/$dir/$nm"); $fl[] = $nm; }
        }
        $ev = ($n['etype'] !== '' ? "\nEtkinlik türü: " . etype_label($n) : '') . ($n['scope'] !== '' && isset(SCOPES[$n['scope']]) ? "\nEtkinlik kapsamı: " . SCOPES[$n['scope']] : '') . ((int)$n['awarded'] ? "\nDerece: " . $n['degree'] . "\nDerece alan öğrenciler: " . str_replace("\n", ', ', $n['students']) . "\nÖğretmenler: " . str_replace("\n", ', ', $n['teachers']) : '');
        $txt = tr_date($n['news_date']) . "\n" . $n['title'] . "\nEkleyen: " . $n['author'] . $ev . "\n\n" . $n['body'] . ($fl ? "\n\nDosyalar:\n- " . implode("\n- ", $fl) : '');
        $z->addFromString("haberler/$dir/haber.txt", $txt);
        $all[] = $txt;
        $json[] = ['id' => (int)$n['id'], 'baslik' => $n['title'], 'tarih' => $n['news_date'], 'ekleyen' => $n['author'], 'kaydeden' => $n['username'], 'metin' => $n['body'], 'tur' => $n['etype'], 'tur_diger' => $n['etype_other'], 'kapsam' => $n['scope'], 'derece_alindi' => (int)$n['awarded'], 'derece' => $n['degree'], 'ogrenciler' => $n['students'], 'ogretmenler' => $n['teachers'], 'klasor' => $dir, 'dosyalar' => $fl, 'youtube' => array_map(function ($r) { return 'https://youtu.be/' . $r['yt']; }, rows('SELECT yt FROM links WHERE news_id=? ORDER BY id', [$n['id']]))];
    }
    $z->addFromString('tum-haberler.txt', implode("\n\n----------------------------------------\n\n", $all));
    $z->addFromString('haberler.json', json_encode($json, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    $z->close();
    return true;
}

function backup_dir()
{
    $d = data_dir() . '/backups';
    if (!is_dir($d)) {
        @mkdir($d, 0750, true);
        if (substr($d, 0, strlen(__DIR__)) === __DIR__) @file_put_contents("$d/.htaccess", "Require all denied\n");
    }
    return $d;
}
function data_sig()
{
    $a = row('SELECT COUNT(*) c, COALESCE(MAX(updated_at),0) m, COALESCE(SUM(id),0) s FROM news');
    $b = row('SELECT COUNT(*) c, COALESCE(MAX(id),0) m, COALESCE(SUM(id),0) s FROM files');
    $c = row('SELECT COUNT(*) c, COALESCE(SUM(id),0) s, COALESCE(MAX(id),0) m FROM links');
    return md5(json_encode([$a, $b, $c]));
}
function kv_get($k) { $r = row('SELECT v FROM settings WHERE k=?', [$k]); return $r ? (string)$r['v'] : ''; }
function kv_set($k, $v) { q('INSERT OR REPLACE INTO settings(k,v) VALUES(?,?)', [$k, (string)$v]); }
/* Günde en çok bir kez, yalnızca veri değiştiyse sunucuda yedek alır. En yeni 10 yedek saklanır. */
function auto_backup_maybe()
{
    try {
        if (!class_exists('ZipArchive')) return;
        $today = date('Y-m-d');
        if (kv_get('backup_day') === $today) return;
        $sig = data_sig();
        if (kv_get('backup_sig') === $sig) { kv_set('backup_day', $today); return; }
        $lock = @fopen(data_dir() . '/backup.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) return;
        @set_time_limit(0);
        $dst = backup_dir() . '/yedek-' . $today . '.zip';
        $tmp = $dst . '.tmp';
        if (build_backup_zip($tmp) && @rename($tmp, $dst)) {
            kv_set('backup_sig', $sig); kv_set('backup_day', $today); kv_set('backup_last', (string)time());
            logit('Otomatik yedek alındı: yedek-' . $today . '.zip');
            $all = glob(backup_dir() . '/yedek-*.zip') ?: [];
            rsort($all);
            foreach (array_slice($all, 10) as $old) @unlink($old);
        } else @unlink($tmp);
        flock($lock, LOCK_UN); fclose($lock);
    } catch (Throwable $e) { /* yedek başarısız olsa da site çalışır */ }
}
function page_backup_dl()
{
    need_admin();
    $f = basename((string)(isset($_GET['d']) ? $_GET['d'] : ''));
    $path = backup_dir() . '/' . $f;
    if (!preg_match('/^yedek-\d{4}-\d{2}-\d{2}\.zip$/', $f) || !is_file($path)) fail(404, 'Yedek bulunamadı.');
    logit('Sunucu yedeği indirildi: ' . $f);
    session_write_close();
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="okul-gazetesi-' . $f . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

function auto_backup_html()
{
    $fs = glob(backup_dir() . '/yedek-*.zip') ?: [];
    rsort($fs);
    $o = '<div class="phead"><div><h2 style="margin:0">Otomatik yedekler</h2><p class="sub">Sistem günde en çok bir kez, yalnızca yeni veri eklenmiş ya da değişmişse sunucuda yedek alır. En yeni 10 yedek saklanır.</p></div></div><div class="panel">';
    if (!$fs) $o .= '<p style="margin:0">Henüz otomatik yedek yok. Veri ekleyip sisteme ilk girişten sonra ilk yedek alınır.</p>';
    else {
        $o .= '<ul style="list-style:none;margin:0;padding:0">';
        foreach ($fs as $f) {
            $b = basename($f);
            $d = substr($b, 6, 10);
            $o .= '<li style="display:flex;gap:14px;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)"><span>' . e(tr_date($d)) . ' <small style="color:var(--ink2)">(' . e(human_size((int)filesize($f))) . ')</small></span><a class="btn small" href="?p=backup_dl&amp;d=' . e(rawurlencode($b)) . '">İndir</a></li>';
        }
        $o .= '</ul>';
    }
    return $o . '</div>';
}
function page_export()
{
    need_admin();
    if (!class_exists('ZipArchive')) fail(500, 'Bu sunucuda zip desteği yok.');
    if (!is_post()) {
        head('Yedek', 'export');
        echo '<div class="phead"><div><h1>Yedek</h1><p class="sub">Tüm arşivi bilgisayarınıza indirin.</p></div></div>'
            . '<div class="panel"><p style="margin-top:0">Tüm haberleri, fotoğrafları, videoları ve belgeleri tek bir zip dosyası olarak indirir. Dosya boyutu arşivin büyüklüğüne bağlıdır.</p>'
            . '<form method="post">' . csrf_field() . '<button class="btn primary" type="submit">Yedeği indir (zip)</button></form></div>'
            . auto_backup_html()
            . '<div class="phead"><div><h2 style="margin:0">Yedekten içe aktar</h2><p class="sub">Eski "Okul Gazetesi Haberleri" uygulamasından ya da bu sistemden aldığınız zip yedeğini yükleyin.</p></div></div>'
            . '<div class="panel"><p style="margin-top:0">Haberler fotoğraf ve videolarıyla birlikte eklenir. Arşivde aynı başlık ve tarihle bir haber varsa o haber atlanır, yani aynı zipi iki kez yüklemek haberleri çoğaltmaz.</p>'
            . '<form method="post" action="?p=import" enctype="multipart/form-data" id="impf">' . csrf_field()
            . '<input class="field" type="file" name="zip" accept=".zip,application/zip" required style="margin-bottom:14px">'
            . '<button class="btn primary" type="submit" id="impb">Yükle ve aktar</button></form></div>'
            . '<script>document.getElementById("impf").addEventListener("submit",function(){var b=document.getElementById("impb");b.disabled=true;b.textContent="Aktarılıyor, bekleyin…";});</script>';
        foot();
        return;
    }
    check_csrf();
    @set_time_limit(0);
    $tmp = tempnam(sys_get_temp_dir(), 'gz');
    if (!build_backup_zip($tmp)) fail(500, 'Zip oluşturulamadı.');
    logit('Yedek indirildi');
    $fn = 'okul-gazetesi-yedek-' . date('Y-m-d') . '.zip';
    session_write_close();
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $fn . '"');
    header('Content-Length: ' . filesize($tmp));
    readfile($tmp);
    @unlink($tmp);
    exit;
}



/* ---------- Ayarlar (yalnızca yönetici) ---------- */
function page_settings()
{
    need_admin();
    $spec = [
        'max_photos' => ['Bir habere en çok kaç fotoğraf eklenebilir', 0, 100],
        'max_videos' => ['Bir habere en çok kaç video eklenebilir', 0, 50],
        'max_video_mb' => ['Bir videonun en büyük boyutu (MB)', 0, 100],
        'max_docs' => ['Bir habere en çok kaç belge eklenebilir', 0, 100],
    ];
    $err = [];
    if (is_post()) {
        check_csrf();
        $vals = [];
        foreach ($spec as $k => $m) {
            $raw = trim((string)(isset($_POST[$k]) ? $_POST[$k] : ''));
            if ($raw === '' || !ctype_digit($raw) || (int)$raw < $m[1] || (int)$raw > $m[2]) $err[] = $m[0] . ': ' . $m[1] . ' ile ' . $m[2] . ' arasında bir sayı yazın.';
            else $vals[$k] = (int)$raw;
        }
        if (!$err) {
            foreach ($vals as $k => $v) q('INSERT OR REPLACE INTO settings(k,v) VALUES(?,?)', [$k, (string)$v]);
            if (isset($_POST['ntfy_off'])) q('INSERT OR REPLACE INTO settings(k,v) VALUES(?,?)', ['ntfy_topic', '']);
            elseif (isset($_POST['ntfy_new'])) q('INSERT OR REPLACE INTO settings(k,v) VALUES(?,?)', ['ntfy_topic', 'gazete-' . bin2hex(random_bytes(10))]);
            else ntfy_topic();
            logit('Ayarlar güncellendi: fotoğraf ' . $vals['max_photos'] . ', video ' . $vals['max_videos'] . ', video MB ' . $vals['max_video_mb'] . ', belge ' . $vals['max_docs']);
            flash('Ayarlar kaydedildi.');
            go('?p=settings');
        }
    }
    head('Ayarlar', 'settings');
    echo '<div class="phead"><div><h1>Ayarlar</h1><p class="sub">Kullanıcıların haber başına ekleyebileceği dosya sayısı. 0 yazarsanız sınır olmaz.</p></div></div>';
    if ($err) echo '<div class="msg err"><ul><li>' . implode('</li><li>', array_map('e', $err)) . '</li></ul></div>';
    echo '<form class="panel" method="post">' . csrf_field();
    foreach ($spec as $k => $m) {
        $val = is_post() && isset($_POST[$k]) ? $_POST[$k] : setting($k);
        echo '<label class="lab" for="' . $k . '">' . e($m[0]) . '</label><input class="field" style="max-width:140px" id="' . $k . '" name="' . $k . '" type="number" inputmode="numeric" min="' . $m[1] . '" max="' . $m[2] . '" value="' . e($val) . '" required>';
    }
    $nt = ntfy_topic();
    echo '<div style="margin-top:26px"><span class="lab">Telefon bildirimi (ntfy)</span>';
    if ($nt !== '') echo '<p class="hint" style="margin:6px 0;color:var(--ink2)">Telefonunuza ücretsiz <b>ntfy</b> uygulamasını kurun, “+” ile abone olun ve şu konu adını yazın (sunucu olarak ntfy.sh kalsın):</p><p style="margin:6px 0"><code style="font-size:1.05rem;user-select:all;background:var(--bg);padding:6px 10px;border-radius:8px">' . e($nt) . '</code></p><p class="hint" style="margin:6px 0;color:var(--ink2)">Bu ad bir parola gibidir, kimseyle paylaşmayın.</p><label style="display:block;margin:6px 0"><input type="checkbox" name="ntfy_new" value="1"> Konu adını yenile</label><label style="display:block;margin:6px 0"><input type="checkbox" name="ntfy_off" value="1"> Telefon bildirimini kapat</label>';
    else echo '<p class="hint" style="margin:6px 0;color:var(--ink2)">Telefon bildirimi kapalı. Kaydedince yeni bir konu adı oluşturulur.</p><label style="display:block;margin:6px 0"><input type="checkbox" name="ntfy_new" value="1"> Telefon bildirimini aç</label>';
    echo '</div>';
    echo '<p class="hint" style="margin:18px 0 0;color:var(--ink2)">Bu sınırlar yönetici dışındaki kullanıcılar için geçerlidir; yönetici sınırsız ekleyebilir. Daha önce eklenmiş haberler etkilenmez, yalnızca yeni eklenen dosyalar denetlenir.</p>';
    echo '<p style="margin:22px 0 0"><button class="btn primary" type="submit">Kaydet</button></p></form>';
    foot();
}

/* ---------- Yedekten içe aktar ---------- */
function import_slug($s)
{
    static $TR = ['ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u', 'Ç' => 'c', 'Ğ' => 'g', 'İ' => 'i', 'I' => 'i', 'Ö' => 'o', 'Ş' => 's', 'Ü' => 'u'];
    $s = strtr((string)$s, $TR);
    $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    $s = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $t !== false && $t !== '' ? $t : $s));
    $s = substr(trim($s, '-'), 0, 50);
    return $s !== '' ? $s : 'haber';
}

function page_import()
{
    need_admin();
    if (!is_post()) go('?p=export');
    check_csrf();
    if (!class_exists('ZipArchive')) fail(500, 'Bu sunucuda zip desteği yok.');
    @set_time_limit(0);
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) { flash('Zip dosyası sunucu sınırını (120 MB) aşıyor.', 'err'); go('?p=export'); }
    $f = isset($_FILES['zip']) ? $_FILES['zip'] : null;
    if (!$f || (int)$f['error'] !== UPLOAD_ERR_OK) { flash('Zip dosyası yüklenemedi. Dosyayı seçip tekrar deneyin.', 'err'); go('?p=export'); }
    $zip = new ZipArchive();
    if ($zip->open($f['tmp_name']) !== true) { flash('Bu dosya geçerli bir zip değil.', 'err'); go('?p=export'); }

    $jsonName = null;
    for ($i = 0; $i < $zip->numFiles; $i++) { $nm = $zip->getNameIndex($i); if (preg_match('~(^|/)haberler\.json$~', $nm)) { $jsonName = $nm; break; } }
    if (!$jsonName) { flash('Zip içinde haberler.json bulunamadı. Bu, Okul Gazetesi yedeği olmayabilir.', 'err'); go('?p=export'); }
    $root = substr($jsonName, 0, -strlen('haberler.json'));
    $list = json_decode((string)$zip->getFromName($jsonName), true);
    if (!is_array($list)) { flash('haberler.json okunamadı.', 'err'); go('?p=export'); }

    $byDir = [];
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $nm = $zip->getNameIndex($i);
        if (substr($nm, -1) === '/') continue;
        if (preg_match('~^' . preg_quote($root . 'haberler/', '~') . '([^/]+)/([^/]+)$~', $nm, $m)) $byDir[$m[1]][$m[2]] = $nm;
    }
    $u = me();
    $used = []; $nNews = 0; $nFiles = 0; $skip = 0; $bad = [];
    foreach ($list as $n) {
        if (!is_array($n)) continue;
        $old = isset($n['title']);   // eski uygulamanın biçimi; yeni sistemin kendi yedeği: baslik/tarih/metin
        $title = trim((string)($old ? $n['title'] : (isset($n['baslik']) ? $n['baslik'] : '')));
        $date = (string)($old ? (isset($n['date']) ? $n['date'] : '') : (isset($n['tarih']) ? $n['tarih'] : ''));
        $body = trim((string)($old ? (isset($n['body']) ? $n['body'] : '') : (isset($n['metin']) ? $n['metin'] : '')));
        $author = trim((string)($old ? (isset($n['addedBy']) ? $n['addedBy'] : '') : (isset($n['ekleyen']) ? $n['ekleyen'] : '')));
        if ($title === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $bad[] = 'Başlık/tarih eksik, atlandı'; continue; }
        if ($body === '') $body = '-';
        if (row('SELECT id FROM news WHERE title=? AND news_date=?', [$title, $date])) { $skip++; continue; }

        // zip içindeki klasör ve dosya listesi
        if ($old) {
            $base = $date . '-' . import_slug($title); $dir = $base; $k = 2;
            while (isset($used[$dir])) $dir = $base . '-' . $k++;
            $used[$dir] = 1;
            $entries = [];
            $pi = 0; $vi = 0;
            $files = isset($byDir[$dir]) ? $byDir[$dir] : [];
            foreach ((array)(isset($n['media']) ? $n['media'] : []) as $m) {
                $vid = isset($m['type']) && $m['type'] === 'video';
                $pref = $vid ? 'video-' . ($vi + 1) . '.' : 'foto-' . ($pi + 1) . '.';
                $hit = null;
                foreach ($files as $fn => $full) { if (stripos($fn, $pref) === 0) { $hit = [$fn, $full]; break; } }
                if (!$hit) { $bad[] = $title . ': dosya zipte yok (' . (isset($m['name']) ? $m['name'] : '?') . ')'; continue; }
                if ($vid) $vi++; else $pi++;
                $entries[] = [$hit[1], !empty($m['name']) ? (string)$m['name'] : $hit[0]];
            }
            $created = !empty($n['createdAt']) ? (int)floor($n['createdAt'] / 1000) : time();
        } else {
            $dir = isset($n['klasor']) ? (string)$n['klasor'] : '';
            $entries = [];
            $files = isset($byDir[$dir]) ? $byDir[$dir] : [];
            foreach ((array)(isset($n['dosyalar']) ? $n['dosyalar'] : []) as $fn) {
                if (isset($files[$fn])) $entries[] = [$files[$fn], (string)$fn];
            }
            $created = time();
        }

        db()->beginTransaction();
        $ix = function ($k, $mx) use ($n, $old) { return $old || !isset($n[$k]) ? '' : mb_substr(trim((string)$n[$k]), 0, $mx); };
        $isc = $ix('kapsam', 20); if (!isset(SCOPES[$isc])) $isc = '';
        $ity = $ix('tur', 20); if (!isset(ETYPES[$ity])) $ity = '';
        q('INSERT INTO news(title,body,news_date,author,scope,etype,etype_other,awarded,degree,students,teachers,user_id,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [mb_substr($title, 0, 160), mb_substr($body, 0, 20000), $date, mb_substr($author, 0, 80), $isc, $ity, $ity === 'diger' ? $ix('tur_diger', 80) : '', !$old && !empty($n['derece_alindi']) ? 1 : 0, $ix('derece', 80), $ix('ogrenciler', 1000), $ix('ogretmenler', 1000), $u['id'], $created, $created]);
        $nid = (int)db()->lastInsertId();
        if (!$old && !empty($n['youtube']) && is_array($n['youtube'])) {
            $seen = [];
            foreach (array_slice($n['youtube'], 0, 10) as $yu) { $yid = yt_id($yu); if ($yid !== null && !isset($seen[$yid])) { $seen[$yid] = 1; q('INSERT INTO links(news_id,yt) VALUES(?,?)', [$nid, $yid]); } }
        }
        foreach ($entries as $en) {
            list($zn, $orig) = $en;
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            if (!isset(KIND_EXT['media'][$ext]) && !isset(KIND_EXT['docs'][$ext])) { $bad[] = $title . ': ' . $orig . ' desteklenmeyen tür'; continue; }
            $kind = isset(KIND_EXT['media'][$ext]) ? KIND_EXT['media'][$ext] : KIND_EXT['docs'][$ext];
            $stored = bin2hex(random_bytes(16)) . '.' . $ext;
            $in = $zip->getStream($zn); $dst = @fopen(data_dir() . '/uploads/' . $stored, 'wb');
            if (!$in || !$dst) { $bad[] = $title . ': ' . $orig . ' yazılamadı'; continue; }
            stream_copy_to_stream($in, $dst); fclose($in); fclose($dst);
            if ($kind === 'image') shrink_image(data_dir() . '/uploads/' . $stored);
            q('INSERT INTO files(news_id,kind,orig,stored,size,created_at) VALUES(?,?,?,?,?,?)', [$nid, $kind, mb_substr(basename($orig), 0, 150), $stored, filesize(data_dir() . '/uploads/' . $stored), $created]);
            $nFiles++;
        }
        db()->commit();
        $nNews++;
    }
    $zip->close();
    logit('Yedekten içe aktarıldı: ' . $nNews . ' haber, ' . $nFiles . ' dosya');
    $msg = $nNews . ' haber ve ' . $nFiles . ' dosya aktarıldı.' . ($skip ? ' ' . $skip . ' haber zaten arşivde olduğu için atlandı.' : '') . ($bad ? ' Sorunlar: ' . implode('; ', array_slice($bad, 0, 5)) : '');
    flash($msg, $bad ? 'err' : 'ok');
    go($nNews ? './' : '?p=export');
}

/* ---------- Yazar Ol: öğrencilerden gelen yazılar ---------- */
const GONDERI_TUR = ['Haber', 'Yazı / Deneme', 'İnceleme', 'Şiir', 'Röportaj', 'Diğer'];
const GONDERI_FOTO = 7;               // yazı başına fotoğraf
const GONDERI_FOTO_MB = 10;
const GONDERI_BELGE = 3;              // yazı başına Word / PDF
const GONDERI_BELGE_MB = 10;
function gonderi_belgeleri($g) { $l = json_decode((string)$g['docs'], true); return array_values(array_filter(is_array($l) ? $l : [], function ($d) { return is_array($d) && count($d) === 2 && preg_match('/^[a-f0-9]{32}\.(pdf|doc|docx)$/', (string)$d[0]); })); }
// Yalnız gerçek PDF ve Word dosyalarını kabul eder; uzantı yetmez, dosyanın içine de bakılır.
function gonderi_belge_kaydet($tmp, $orig)
{
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $bas = (string)@file_get_contents($tmp, false, null, 0, 8);
    $ok = false;
    if ($ext === 'pdf') $ok = strncmp($bas, '%PDF-', 5) === 0;
    elseif ($ext === 'doc') $ok = $bas === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1";
    elseif ($ext === 'docx' && strncmp($bas, "PK\x03\x04", 4) === 0) {
        if (!class_exists('ZipArchive')) $ok = true;
        else { $z = new ZipArchive(); if ($z->open($tmp) === true) { $ok = $z->locateName('word/document.xml') !== false; $z->close(); } }
    }
    if (!$ok) return null;
    $ad = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!@move_uploaded_file($tmp, gonderi_klasoru() . '/' . $ad)) return null;
    $isim = trim(preg_replace('#[\x00-\x1F\x7F"\\\\/]+#u', ' ', (string)$orig));
    $isim = mb_substr((string)pathinfo($isim === '' ? 'belge' : $isim, PATHINFO_FILENAME), 0, 80);
    return [$ad, ($isim === '' ? 'belge' : $isim) . '.' . $ext];
}
function gonderi_siniflari() { $l = []; foreach ([9, 10, 11, 12] as $d) foreach (['AMP-A', 'AMP-B', 'AMP-C', 'AMP-D', 'AMP-E', 'ATP-A'] as $x) $l[] = "$d-$x"; return $l; }
function gonderi_klasoru() { $d = data_dir() . '/yazilar'; if (!is_dir($d)) @mkdir($d, 0750, true); return $d; }
function gonderi_fotolari($g) { return array_values(array_filter(explode(',', (string)$g['photos']), function ($f) { return (bool)preg_match('/^[a-f0-9]{32}\.jpg$/', $f); })); }
// Yüklenen resmi baştan çizip JPEG olarak kaydeder: konum gibi gizli bilgiler ve resim olmayan içerik ayıklanır.
function gonderi_foto_kaydet($tmp)
{
    if (!function_exists('imagecreatefromstring')) return null;
    $i = @getimagesize($tmp);
    if (!$i || !in_array($i[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $i[0] * $i[1] > 40000000) return null;
    $im = @imagecreatefromstring((string)@file_get_contents($tmp));
    if (!$im) return null;
    $o = 1;
    if ($i[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) { $x = @exif_read_data($tmp); $o = isset($x['Orientation']) ? (int)$x['Orientation'] : 1; }
    $w = imagesx($im); $h = imagesy($im); $sc = min(1, 2000 / max($w, $h));
    $nw = max(1, (int)round($w * $sc)); $nh = max(1, (int)round($h * $sc));
    $out = imagecreatetruecolor($nw, $nh);
    imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
    imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $deg = [3 => 180, 6 => -90, 8 => 90];
    if (isset($deg[$o])) { $r = @imagerotate($out, $deg[$o], 0); if ($r) $out = $r; }
    $ad = bin2hex(random_bytes(16)) . '.jpg';
    return @imagejpeg($out, gonderi_klasoru() . '/' . $ad, 86) ? $ad : null;
}
function page_yazar()
{
    $v = ['ad' => '', 'soyad' => '', 'sinif' => '', 'tur' => '', 'title' => '', 'body' => ''];
    $err = [];
    if (is_post()) {
        if (!$_POST) $err[] = 'Dosyalar çok büyük. Daha küçük dosya seçip yeniden deneyin.';
        else {
            check_csrf();
            foreach ($v as $k => $_) $v[$k] = trim(isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '');
            $v['body'] = str_replace("\r\n", "\n", $v['body']);
            if (!empty($_POST['site'])) go('?p=yazar&ok=1'); // robot tuzağı
            if ($v['ad'] === '' || $v['soyad'] === '') $err[] = 'Adınızı ve soyadınızı yazın.';
            if (mb_strlen($v['ad']) > 40 || mb_strlen($v['soyad']) > 40) $err[] = 'Ad ya da soyad çok uzun.';
            if (!in_array($v['sinif'], gonderi_siniflari(), true)) $err[] = 'Sınıfınızı seçin.';
            if (!in_array($v['tur'], GONDERI_TUR, true)) $err[] = 'Yazının türünü seçin.';
            if ($v['title'] === '' || mb_strlen($v['title']) > 150) $err[] = 'Başlık yazın (en çok 150 karakter).';
            $docs = [];
            if (isset($_FILES['belge']['name']) && is_array($_FILES['belge']['name']))
                foreach ($_FILES['belge']['name'] as $n => $name)
                    if ($_FILES['belge']['error'][$n] !== UPLOAD_ERR_NO_FILE)
                        $docs[] = [$_FILES['belge']['error'][$n], $_FILES['belge']['tmp_name'][$n], $_FILES['belge']['size'][$n], (string)$name];
            if (count($docs) > GONDERI_BELGE) $err[] = 'En çok ' . GONDERI_BELGE . ' belge ekleyebilirsiniz.';
            if (($v['body'] === '' && !$docs) || mb_strlen($v['body']) > 20000) $err[] = 'Yazınızın metnini yazın ya da Word/PDF olarak ekleyin (metin en çok 20.000 karakter).';
            if (empty($_POST['onay'])) $err[] = 'Alttaki onay kutusunu işaretleyin.';
            $ip = substr(hash('sha256', isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''), 0, 16);
            if ((int)row('SELECT COUNT(*) c FROM gonderi WHERE ip=? AND ts>?', [$ip, time() - 3600])['c'] >= 10 || (int)row('SELECT COUNT(*) c FROM gonderi')['c'] >= 300)
                $err[] = 'Şu an yeni yazı alınamıyor. Lütfen daha sonra deneyin.';
            $files = [];
            if (isset($_FILES['foto']['name']) && is_array($_FILES['foto']['name']))
                foreach ($_FILES['foto']['name'] as $n => $name)
                    if ($_FILES['foto']['error'][$n] !== UPLOAD_ERR_NO_FILE)
                        $files[] = [$_FILES['foto']['error'][$n], $_FILES['foto']['tmp_name'][$n], $_FILES['foto']['size'][$n]];
            if (count($files) > GONDERI_FOTO) $err[] = 'En çok ' . GONDERI_FOTO . ' fotoğraf ekleyebilirsiniz.';
            $saved = [];
            if (!$err) foreach ($files as $f) {
                $ad = ($f[0] === UPLOAD_ERR_OK && $f[2] <= GONDERI_FOTO_MB * 1048576 && is_uploaded_file($f[1])) ? gonderi_foto_kaydet($f[1]) : null;
                if (!$ad) { $err[] = 'Fotoğraflardan biri yüklenemedi. JPG ya da PNG olmalı, en çok ' . GONDERI_FOTO_MB . ' MB.'; break; }
                $saved[] = $ad;
            }
            $belgeler = [];
            if (!$err) foreach ($docs as $f) {
                $b = ($f[0] === UPLOAD_ERR_OK && $f[2] <= GONDERI_BELGE_MB * 1048576 && is_uploaded_file($f[1])) ? gonderi_belge_kaydet($f[1], $f[3]) : null;
                if (!$b) { $err[] = 'Belgelerden biri yüklenemedi. Word ya da PDF olmalı, en çok ' . GONDERI_BELGE_MB . ' MB.'; break; }
                $belgeler[] = $b;
            }
            if ($err) foreach (array_merge($saved, array_column($belgeler, 0)) as $f) @unlink(gonderi_klasoru() . '/' . $f);
            else {
                q('INSERT INTO gonderi(ad,soyad,sinif,tur,title,body,photos,docs,ip,ts) VALUES(?,?,?,?,?,?,?,?,?,?)', [$v['ad'], $v['soyad'], $v['sinif'], $v['tur'], $v['title'], $v['body'], implode(',', $saved), $belgeler ? json_encode($belgeler, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) : '', $ip, time()]);
                notify('Yeni öğrenci yazısı', ['', 'Onay bekleyen yeni bir yazı geldi.']);
                go('?p=yazar&ok=1');
            }
        }
    }
    head('Yazar Ol', 'auth');
    echo '<style>.yz{max-width:640px;margin:0 auto;padding:22px 16px 60px}.yz h1{margin-bottom:8px}.yz .kt{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:18px;margin-top:18px}
.yz label{display:block;font-weight:600;font-size:14px;margin:12px 0 4px}.yz input:not([type=checkbox]),.yz select,.yz textarea{width:100%;font-size:16px;padding:11px;border:1.5px solid var(--line);border-radius:var(--rs);background:#fff}
.yz textarea{font-family:var(--read);line-height:1.6;min-height:260px}.yz .iki{display:grid;grid-template-columns:1fr 1fr;gap:0 10px}.yz .ok{display:flex;gap:10px;align-items:flex-start;font-weight:400}.yz .ok input{width:22px;height:22px;flex:none;margin-top:2px}
.yz .btn{width:100%;margin-top:16px}.yz .ip{font-size:13px;color:var(--ink2);margin:4px 0 0}</style><div class="yz">';
    echo '<div style="text-align:center">' . logo_html(88) . '<h1>Yazar Ol</h1><p class="sub">Okulumuzda ikinci dönem çıkarılacak okul gazetesinde yazılarınız ve incelemelerinizle siz de yer alabilirsiniz.</p></div>';
    if (isset($_GET['ok']) && !is_post()) {
        echo '<div class="kt" role="status" style="text-align:center"><h2>✅ Yazınız ulaştı!</h2><p>Teşekkür ederiz. Öğretmeniniz inceleyecek; yeniden göndermenize gerek yok.</p><a class="btn primary" href="?p=yazar">Yeni yazı gönder</a></div>';
    } else {
        if ($err) echo '<div class="msg err" role="alert" style="margin-top:18px">Gönderilmedi: ' . e(implode(' ', $err)) . '</div>';
        $sec = function ($list, $cur) { $o = '<option value="">Seçin</option>'; foreach ($list as $x) $o .= '<option' . ($x === $cur ? ' selected' : '') . '>' . e($x) . '</option>'; return $o; };
        echo '<form class="kt" method="post" enctype="multipart/form-data" action="?p=yazar">' . csrf_field()
            . '<div class="iki"><div><label for="ad">Adınız</label><input id="ad" name="ad" required maxlength="40" value="' . e($v['ad']) . '"></div><div><label for="soyad">Soyadınız</label><input id="soyad" name="soyad" required maxlength="40" value="' . e($v['soyad']) . '"></div></div>'
            . '<div class="iki"><div><label for="sinif">Sınıfınız</label><select id="sinif" name="sinif" required>' . $sec(gonderi_siniflari(), $v['sinif']) . '</select></div><div><label for="tur">Yazı türü</label><select id="tur" name="tur" required>' . $sec(GONDERI_TUR, $v['tur']) . '</select></div></div>'
            . '<label for="title">Başlık</label><input id="title" name="title" required maxlength="150" value="' . e($v['title']) . '">'
            . '<label for="body">Metin</label><textarea id="body" name="body" maxlength="20000" placeholder="Buraya yazın ya da aşağıdan Word / PDF ekleyin">' . e($v['body']) . '</textarea>'
            . '<label for="foto">Fotoğraf (isteğe bağlı, en çok ' . GONDERI_FOTO . ')</label><input id="foto" type="file" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple><p class="ip">Her fotoğraf en çok ' . GONDERI_FOTO_MB . ' MB.</p>'
            . '<label for="belge">Word ya da PDF belgesi (isteğe bağlı, en çok ' . GONDERI_BELGE . ')</label><input id="belge" type="file" name="belge[]" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" multiple><p class="ip">Her belge en çok ' . GONDERI_BELGE_MB . ' MB.</p>'
            . '<input name="site" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">'
            . '<label class="ok"><input type="checkbox" name="onay" value="1" required><span>Yazı bana aittir. Eklediğim fotoğraflarda görünen kişilerden izin aldım. Uygun görülürse adımla okul gazetesinde yayımlanabilir.</span></label>'
            . '<button class="btn primary" type="submit" id="gonder">Gönder</button></form>';
        echo '<script>(function(){var b=document.getElementById("gonder");function chk(id,n,mb,ad){var f=document.getElementById(id);if(!f)return;f.onchange=function(){var m="";if(f.files.length>n)m="En çok "+n+" "+ad+" seçin.";for(var i=0;i<f.files.length;i++)if(f.files[i].size>mb*1048576)m="Dosya çok büyük (en çok "+mb+" MB).";f.setCustomValidity(m);if(m)f.reportValidity();};}chk("foto",' . GONDERI_FOTO . ',' . GONDERI_FOTO_MB . ',"fotoğraf");chk("belge",' . GONDERI_BELGE . ',' . GONDERI_BELGE_MB . ',"belge");b.form.addEventListener("submit",function(){setTimeout(function(){b.disabled=true;b.textContent="Gönderiliyor…";},0);});})();</script>';
    }
    echo '<p style="text-align:center;margin-top:18px"><a href="dijital-sozluk/">Dijital Mesleki Sözlük</a></p></div>';
    foot();
}
function page_gelen()
{
    need_admin();
    $l = rows('SELECT * FROM gonderi ORDER BY ts DESC');
    head('Gelen yazılar', 'gelen');
    echo '<div class="phead"><div><h1>Gelen yazılar</h1><p class="sub">Öğrencilerin “Yazar Ol” sayfasından gönderdikleri. Bunları yalnız siz görürsünüz. Sayfanın adresi: <a href="?p=yazar">Yazar Ol</a></p></div></div>';
    if (!$l) echo '<div class="state"><strong>Bekleyen yazı yok</strong></div>';
    foreach ($l as $g) {
        $id = (int)$g['id'];
        echo '<article class="sec" style="background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:18px"><h2 style="font-size:1.4rem">' . e($g['title']) . '</h2><p class="sub" style="margin:0 0 12px"><b>' . e($g['ad'] . ' ' . $g['soyad']) . '</b> · ' . e($g['sinif']) . ' · ' . e($g['tur']) . ' · ' . e(tr_date(date('Y-m-d', (int)$g['ts']))) . '</p><div class="read">' . e($g['body']) . '</div>';
        $fs = gonderi_fotolari($g);
        if ($fs) { echo '<div class="gal" style="margin-bottom:14px">'; foreach ($fs as $n => $_) echo '<a href="?p=gelen_foto&amp;id=' . $id . '&amp;n=' . $n . '" data-lb><img src="?p=gelen_foto&amp;id=' . $id . '&amp;n=' . $n . '" alt="Fotoğraf ' . ($n + 1) . '" style="width:100%;height:100%;object-fit:cover"></a>'; echo '</div>'; }
        foreach (gonderi_belgeleri($g) as $n => $d) echo '<p style="margin:0 0 10px"><a class="btn" href="?p=gelen_belge&amp;id=' . $id . '&amp;n=' . $n . '">📄 ' . e($d[1]) . ' indir</a></p>';
        echo '<form method="post" action="?p=gelen_islem" class="row">' . csrf_field() . '<input type="hidden" name="id" value="' . $id . '"><button class="btn primary" name="is" value="haber">Haber arşivine aktar</button><button class="btn danger" name="is" value="sil" data-arm="Silinsin mi? Tekrar dokunun">Sil</button></form></article>';
    }
    foot();
}
function page_gelen_foto()
{
    need_admin();
    $g = row('SELECT * FROM gonderi WHERE id=?', [(int)(isset($_GET['id']) ? $_GET['id'] : 0)]);
    $fs = $g ? gonderi_fotolari($g) : [];
    $n = (int)(isset($_GET['n']) ? $_GET['n'] : 0);
    $path = isset($fs[$n]) ? gonderi_klasoru() . '/' . $fs[$n] : '';
    if ($path === '' || !is_file($path)) { http_response_code(404); exit('Dosya bulunamadı.'); }
    header('Content-Type: image/jpeg'); header('Cache-Control: private, max-age=600'); header('Content-Length: ' . filesize($path));
    readfile($path); exit;
}
function page_gelen_belge()
{
    need_admin();
    $g = row('SELECT * FROM gonderi WHERE id=?', [(int)(isset($_GET['id']) ? $_GET['id'] : 0)]);
    $ds = $g ? gonderi_belgeleri($g) : [];
    $n = (int)(isset($_GET['n']) ? $_GET['n'] : 0);
    $path = isset($ds[$n]) ? gonderi_klasoru() . '/' . $ds[$n][0] : '';
    if ($path === '' || !is_file($path)) { http_response_code(404); exit('Dosya bulunamadı.'); }
    header('Content-Type: application/octet-stream'); header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode($ds[$n][1])); header('Content-Length: ' . filesize($path));
    readfile($path); exit;
}
function page_gelen_islem()
{
    need_admin();
    if (!is_post()) go('?p=gelen');
    check_csrf();
    $is = isset($_POST['is']) ? (string)$_POST['is'] : '';
    db()->exec('BEGIN IMMEDIATE'); // iki kez dokunulsa da aynı yazı iki kez aktarılmaz
    $g = row('SELECT * FROM gonderi WHERE id=?', [(int)(isset($_POST['id']) ? $_POST['id'] : 0)]);
    if (!$g || !in_array($is, ['haber', 'sil'], true)) { db()->exec('ROLLBACK'); go('?p=gelen'); }
    $fs = gonderi_fotolari($g);
    $ds = gonderi_belgeleri($g);
    $nid = 0;
    if ($is === 'haber') {
        $u = me(); $now = time();
        q('INSERT INTO news(title,body,news_date,author,user_id,created_at,updated_at) VALUES(?,?,?,?,?,?,?)', [$g['title'], $g['body'] !== '' ? $g['body'] : '(Metin ekli belgededir.)', date('Y-m-d'), $g['ad'] . ' ' . $g['soyad'] . ' (' . $g['sinif'] . ')', $u['id'], $now, $now]);
        $nid = (int)db()->lastInsertId();
        foreach ($fs as $n => $f) {
            $src = gonderi_klasoru() . '/' . $f; $dst = data_dir() . '/uploads/' . $f;
            if (is_file($src) && @copy($src, $dst)) q('INSERT INTO files(news_id,kind,orig,stored,size,created_at) VALUES(?,?,?,?,?,?)', [$nid, 'image', 'foto-' . ($n + 1) . '.jpg', $f, filesize($dst), $now]);
        }
        foreach ($ds as $d) {
            $src = gonderi_klasoru() . '/' . $d[0]; $dst = data_dir() . '/uploads/' . $d[0];
            if (is_file($src) && @copy($src, $dst)) q('INSERT INTO files(news_id,kind,orig,stored,size,created_at) VALUES(?,?,?,?,?,?)', [$nid, 'doc', $d[1], $d[0], filesize($dst), $now]);
        }
    }
    q('DELETE FROM gonderi WHERE id=?', [$g['id']]);
    db()->exec('COMMIT');
    foreach (array_merge($fs, array_column($ds, 0)) as $f) @unlink(gonderi_klasoru() . '/' . $f);
    logit(($is === 'haber' ? 'Öğrenci yazısı habere aktarıldı: ' : 'Öğrenci yazısı silindi: ') . $g['title']);
    if ($is === 'haber') { flash('Yazı haber arşivine aktarıldı. Buradan düzenleyebilirsiniz.'); go('?p=news&id=' . $nid); }
    flash('Yazı silindi.'); go('?p=gelen');
}

/* ---------- Başlangıç ---------- */
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; media-src 'self' blob:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; script-src 'self' 'unsafe-inline'; frame-src https://www.youtube-nocookie.com; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
ini_set('session.gc_maxlifetime', '28800');
ini_set('session.use_strict_mode', '1');
session_save_path(data_dir() . '/sessions');
session_name('gzsid');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
session_start();

if (isset($_GET['f'])) page_file();
$p = isset($_GET['p']) ? $_GET['p'] : 'home';
$routes = ['home', 'login', 'setup', 'logout', 'news', 'news_form', 'news_delete', 'users', 'user', 'account', 'log', 'export', 'import', 'settings', 'backup_dl', 'logo', 'yazar', 'gelen', 'gelen_foto', 'gelen_belge', 'gelen_islem'];
if (!in_array($p, $routes, true)) $p = 'home';
if ($p === 'home' && !me()) $p = 'login';
if (me() && !is_post() && $p !== 'backup_dl' && $p !== 'export' && $p !== 'logo') register_shutdown_function(function () { @session_write_close(); if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request(); auto_backup_maybe(); });
call_user_func('page_' . $p);
