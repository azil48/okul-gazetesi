<?php
require __DIR__.'/ortak.php';
session_start(['cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','use_strict_mode'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Strict']);
// ayar.php'deki düz yazı parolayı geri çevrilemez özete dönüştürür. Yeni parola için ayar.php'ye düz yazı yazmak yeterlidir.
function parola_ozetle() {
  $yol = __DIR__.'/ayar.php'; $eski = @file_get_contents($yol);
  if (!is_string($eski)) return false;
  $ozet = password_hash(PAROLA, PASSWORD_DEFAULT); $n = 0;
  $kod = '';
  $jeton = token_get_all($eski); $bekle = false;
  foreach ($jeton as $j) { // yalnız PAROLA adından sonraki ilk metin değişir
    $m = is_array($j) ? $j[1] : $j;
    if (is_array($j) && $j[0] === T_STRING && $m === 'PAROLA') $bekle = true;
    elseif (is_array($j) && $j[0] === T_CONSTANT_ENCAPSED_STRING) {
      if (trim($m, '\'"') === 'PAROLA') $bekle = true;
      elseif ($bekle) { $m = "'".$ozet."'"; $n++; $bekle = false; }
    }
    $kod .= $m;
  }
  if ($n !== 1) return false;
  try { token_get_all($kod, TOKEN_PARSE); } catch (ParseError $e) { return false; }
  $gecici = __DIR__.'/ayar-'.bin2hex(random_bytes(6)).'.php';
  if (@file_put_contents($gecici, $kod) !== strlen($kod)) { @unlink($gecici); return false; }
  @chmod($gecici, 0600);
  if (!@rename($gecici, $yol)) { @unlink($gecici); return false; }
  if (function_exists('opcache_invalidate')) @opcache_invalidate($yol, true);
  return true;
}
// Deneme sınırı: 15 dakikada bir bağlantıdan 5, toplam 100 yanlış giriş. Deneme, parola bakılmadan önce sayılır.
const DENEME = __DIR__.'/veri/deneme.php';
function deneme($basarili = false) {
  $f = @fopen(DENEME, 'c+');
  if (!$f || !flock($f, LOCK_EX)) return false;
  $t = stream_get_contents($f); $su = time();
  $v = json_decode((string)substr($t, (int)strpos($t, "\n") + 1), true) ?: [];
  $v = array_values(array_filter($v, fn($x) => $x[1] > $su - 900));
  $ip = substr(hash('sha256', $_SERVER['REMOTE_ADDR'] ?? ''), 0, 16);
  $izin = true;
  if ($basarili) $v = array_values(array_filter($v, fn($x) => $x[0] !== $ip));
  elseif (count($v) >= 100 || count(array_filter($v, fn($x) => $x[0] === $ip)) >= 5) $izin = false;
  else $v[] = [$ip, $su];
  rewind($f); ftruncate($f, 0); fwrite($f, "<?php exit; ?>\n".json_encode($v)); fflush($f); flock($f, LOCK_UN); fclose($f);
  return $izin;
}
$ozetli = password_get_info(PAROLA)['algoName'] !== 'unknown';
$hazir = $ozetli || (PAROLA !== 'DEGISTIRIN' && strlen(PAROLA) >= 8);
if ($hazir && !$ozetli) parola_ozetle();
// Beni hatırla: çerezde yalnız son kullanma tarihi ve imzası durur; parola değişince bütün hatırlamalar geçersiz olur.
const HATIRLA = 'sozluk_hatirla';
function imza($son) { return hash_hmac('sha256', 'hatirla|'.$son, PAROLA); }
function hatirla_cerezi($deger, $son) {
  setcookie(HATIRLA, $deger, ['expires'=>$son, 'path'=>rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\').'/', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'httponly'=>true, 'samesite'=>'Strict']);
}
function hatirla() { $son = time() + 365*86400; hatirla_cerezi($son.'.'.imza($son), $son); }
if (password_get_info(PAROLA)['algoName'] !== 'unknown' && is_string($c = $_COOKIE[HATIRLA] ?? null) && preg_match('/^(\d+)\.([0-9a-f]{64})$/', $c, $m) && $m[1] > time() && hash_equals(imza($m[1]), $m[2])) {
  if (empty($_SESSION['giris'])) $_SESSION['giris'] = bin2hex(random_bytes(16));
  if ($m[1] < time() + 364*86400) hatirla(); // kullanıldıkça süre yenilenir
}
$hata = '';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && isset($_POST['parola'])) {
  $g = is_string($_POST['parola']) ? $_POST['parola'] : '';
  if (!$hazir) {}
  elseif (!deneme()) { http_response_code(429); $hata = 'Çok fazla yanlış deneme yapıldı. 15 dakika sonra yeniden deneyin.'; }
  elseif ($ozetli ? password_verify($g, PAROLA) : hash_equals(PAROLA, $g)) { deneme(true); session_regenerate_id(true); $_SESSION['giris']=bin2hex(random_bytes(16)); if (!empty($_POST['hatirla']) && $ozetli) hatirla(); header('Location: yonetim.php'); exit; }
  else { sleep(1); $hata = 'Parola yanlış.'; }
}
$t = $_SESSION['giris'] ?? '';
if ($t && $post && hash_equals($t, (string)($_POST['t'] ?? '')) && isset($_POST['cikis'])) {
  $_SESSION = []; session_destroy(); hatirla_cerezi('', 1); header('Location: yonetim.php'); exit;
}
if ($t && $post && hash_equals($t, (string)($_POST['t'] ?? '')) && isset($_POST['skor'])) {
  $id = (string)$_POST['skor']; $is = $_POST['is'] ?? '';
  degistir(function ($v) use ($id, $is) {
    foreach ($v as $i => $r) if ($r['id'] === $id) { if ($is === 'sil') unset($v[$i]); else $v[$i]['onay'] = true; }
    if ($is === 'onay') { // aynı öğrencinin aynı oyundaki eski, düşük onaylı sonucu kaldırılır
      $en = []; foreach ($v as $i => $r) if ($r['onay']) { $k = ogrenci($r).'|'.$r['oyun'].'|'.$r['alan'].'|'.($r['mod'] ?? ''); if (!isset($en[$k])) $en[$k] = $i; else { $j = $en[$k]; if ($r['puan'] > $v[$j]['puan']) { unset($v[$j]); $en[$k] = $i; } else unset($v[$i]); } }
    }
    return $v;
  }, SKOR);
  header('Location: yonetim.php'); exit;
}
if ($t && $post && hash_equals($t, (string)($_POST['t'] ?? '')) && isset($_POST['sec'])) { // işaretlenenleri toplu onayla
  $sec = array_flip(array_filter((array)$_POST['sec'], 'is_string'));
  degistir(function ($v) use ($sec) { foreach ($v as $i => $r) if (isset($sec[$r['id']])) $v[$i]['onay'] = true; return $v; });
  header('Location: yonetim.php'); exit;
}
if ($t && $post && hash_equals($t, (string)($_POST['t'] ?? ''))) {
  $id = (string)($_POST['id'] ?? ''); $is = $_POST['is'] ?? '';
  degistir(function ($v) use ($id, $is) {
    foreach ($v as $i => $r) if ($r['id'] === $id) {
      if ($is === 'sil') unset($v[$i]);
      else { $v[$i]['onay'] = $is !== 'gizle';
        $k = mb_substr(trim((string)($_POST['kelime'] ?? '')),0,50); $a = mb_substr(trim((string)($_POST['anlam'] ?? '')),0,300);
        $s = (string)($_POST['sinif'] ?? ''); if (preg_match('/^(9|10|11|12)-(AMP-[A-E]|ATP-A)$/', $s)) { $v[$i]['sinif'] = $s; $v[$i]['alan'] = sinifalani($s); }
        if ($k !== '') $v[$i]['kelime'] = $k; if ($a !== '') $v[$i]['anlam'] = $a; }
    }
    return $v;
  });
  header('Location: yonetim.php'); exit;
}
if ($t && isset($_GET['tv'])) { define('TV_INDIR', true); require __DIR__.'/tv.php'; exit; }
if ($t && isset($_GET['indir'])) {
  header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="sozluk.csv"');
  $o = fopen('php://output','w'); fwrite($o, "\xEF\xBB\xBF");
  fputcsv($o, ['Tarih','Ad','Soyad','Sınıf','Alan','Kelime','Anlamı','Onay'], ';', '"', '');
  foreach (oku() as $r) fputcsv($o, array_map(fn($x) => preg_match('/^[=+\-@\t\r]/', $x) ? "'".$x : $x,
    [$r['tarih'],$r['ad'],$r['soyad'],$r['sinif'],$r['alan'],$r['kelime'],$r['anlam'],$r['onay']?'EVET':'HAYIR']), ';', '"', '');
  exit;
}
ust('Öğretmen Onayı');
if (!$t) {
  echo '<div class="kutu">'.($hata ? '<b>'.h($hata).'</b>' : '').($hazir ? '<form method="post"><input type="password" name="parola" placeholder="Parola" required><label style="display:block;margin:8px 0"><input type="checkbox" name="hatirla" value="1" checked style="width:auto"> Beni hatırla</label><button>Giriş</button></form>' : 'Önce ayar.php dosyasında parolayı değiştirin.').'</div>';
} else {
  $l = oku(); usort($l, fn($a,$b) => $a['onay'] <=> $b['onay']);
  echo '<div class="kutu"><a href="?indir=1">Tüm kayıtları Excel için indir</a><br><a href="?tv=1">TV dosyasını indir</a><br><small>'.($ozetli ? '🔒 Parola korumalı saklanıyor.' : '⚠ Parola ayar.php içinde hâlâ düz yazı. Sayfayı yenileyin; yazı değişmezse dosyanın yazma iznini kontrol edin.').'</small><form method="post"><input type="hidden" name="t" value="'.h($t).'"><button name="cikis" value="1" style="background:#24476E">Çıkış yap</button></form></div>';
  $skor = oku(SKOR);
  if ($skor) {
    usort($skor, fn($a,$b) => [$a['onay'],$a['oyun'],-$a['puan']] <=> [$b['onay'],$b['oyun'],-$b['puan']]);
    $bek = count(array_filter($skor, fn($r) => !$r['onay']));
    echo '<details class="kutu"'.($bek ? ' open' : '').'><summary style="font-weight:700">Oyun sonuçları · '.$bek.' bekliyor, '.(count($skor)-$bek).' yayında</summary>';
    foreach ($skor as $r) echo '<form method="post" style="border-top:1px solid #9AA5B4;padding:8px 0"><small>'.($r['onay']?'✅':'⏳').' <b>'.h($r['ad'].' '.$r['soyad']).'</b> · '.h($r['sinif']).' · '.h(OYUNLAR[$r['oyun']] ?? $r['oyun']).' ('.h(['Bilişim'=>'Bilişim Teknolojileri','Elektrik'=>'Elektrik-Elektronik','Metal'=>'Metal Teknolojileri','Mobilya'=>'Mobilya ve İç Mekân Tasarımı'][$r['alan']] ?? $r['alan']).(empty($r['mod']) ? '' : ', kapsamlı').') · <b>'.(int)$r['puan'].' puan</b></small><input type="hidden" name="t" value="'.h($t).'"><input type="hidden" name="skor" value="'.h($r['id']).'">'.($r['onay']?'':'<button name="is" value="onay">Onayla ve sıralamaya al</button>').'<button name="is" value="sil" style="background:#A23B1E">Sil</button></form>';
    echo '</details>';
  }
  $sira = siralama($l);
  if ($sira) {
    echo '<div class="kutu"><h2>En çok kelime gönderenler</h2><small>Sınıf sınıf; aynı kelime bir kez sayılır. Önce onaylı sayısına göre sıralanır.</small>';
    foreach ($sira as $sn => $ogr) {
      echo '<details><summary style="padding:9px 0;font-weight:700">'.h($sn).' · '.count($ogr).' öğrenci</summary><ol>';
      foreach ($ogr as $o) echo '<li>'.h($o['ad']).': <b>'.$o['onayli'].'</b> onaylı / '.$o['hepsi'].' gönderilen</li>';
      echo '</ol></details>';
    }
    echo '</div>';
  }
  if ($l) echo '<div class="kutu"><b>Kelime düzenleme</b><br><small>Kelimeyi, anlamını ya da sınıfını değiştirip altındaki kaydet düğmesine basın.</small><input type="search" id="ara" placeholder="Kelime veya öğrenci ara" autocomplete="off"></div>
<script>addEventListener("DOMContentLoaded",()=>{const k=t=>t.toLocaleLowerCase("tr");
document.getElementById("ara").oninput=e=>{const a=k(e.target.value.trim());document.querySelectorAll("tr.kayit").forEach(r=>{r.hidden=!!a&&!k(r.cells[1].querySelector("b").textContent+" "+r.querySelector(".kim").textContent).includes(a)});if(a)document.querySelectorAll(".sinifkutu").forEach(d=>d.open=!!d.querySelector("tr.kayit:not([hidden])"))}})</script>';
  $g = gonderenler($l);
  $sinifi = fn($r) => mb_strtoupper(strtr(sade($r['sinif']), ['i'=>'İ','ı'=>'I']), 'UTF-8');
  $grup = []; foreach ($l as $r) $grup[$sinifi($r)][] = $r;
  uksort($grup, 'strnatcmp');
  $tumBekleyen = count(array_filter($l, fn($r) => !$r['onay']));
  if ($l) echo '<style>.onayt{width:100%;border-collapse:collapse;table-layout:fixed;font-size:14px}.onayt th{text-align:left;font-size:12px;color:#55657a;padding:4px 6px}.onayt td{border-top:1px solid #d5cfc0;padding:8px 6px;vertical-align:top;overflow-wrap:anywhere}.onayt .tik{width:38px;text-align:center;font-size:18px}.onayt .tik input{width:22px;height:22px;margin:0}.onayt .tik b{color:#1f8a4c}.onayt tr.bek{background:#fff3cf}.onayt summary{cursor:pointer;color:#0B6E75;font-size:13px;margin-top:4px}</style>
<form method="post" id="toplu" class="kutu"><b>'.count($l).' kelime · '.(count($l)-$tumBekleyen).' onaylı ✔ · '.$tumBekleyen.' bekliyor</b><input type="hidden" name="t" value="'.h($t).'">'.($tumBekleyen ? '<label style="display:block;margin:8px 0"><input type="checkbox" id="hepsi" style="width:auto"> Bekleyenlerin hepsini seç</label><button>Seçilenleri onayla ve yayınla</button>' : '').'</form>';
  foreach ($grup as $sn => $kayitlar) {
    $bekleyen = count(array_filter($kayitlar, fn($r) => !$r['onay']));
    usort($kayitlar, fn($a,$b) => $a['onay'] <=> $b['onay']);
    echo '<details class="kutu sinifkutu"'.($bekleyen ? ' open' : '').'><summary style="font-size:19px;font-weight:700;cursor:pointer">'.h($kayitlar[0]['sinif']).' · '.$bekleyen.' bekliyor, '.(count($kayitlar)-$bekleyen).' onaylı</summary><table class="onayt"><tr><th class="tik">✔</th><th>Kelime ve anlamı</th></tr>';
    foreach ($kayitlar as $r) {
      $diger = $g[sade($r['kelime'])]; unset($diger[ogrenci($r)]);
      echo '<tr class="kayit'.($r['onay']?'':' bek').'"><td class="tik">'.($r['onay'] ? '<b title="Onaylı">✔</b>' : '<input type="checkbox" form="toplu" name="sec[]" value="'.h($r['id']).'" aria-label="Seç">').'</td><td><b>'.h($r['kelime']).'</b><br>'.h($r['anlam']).'<br><small class="kim">'.h($r['ad'].' '.$r['soyad']).'</small>';
      if ($diger) echo '<div style="background:#FFE3A3;border-radius:8px;padding:6px;margin:4px 0">⚠ Aynı kelimeyi gönderen: '.h(implode(', ', $diger)).'</div>';
      echo '<details><summary>Düzenle</summary><form method="post"><small><b>'.h($r['ad'].' '.$r['soyad']).'</b> · '.h($r['alan']).' · '.($r['onay']?'✅ Yayında':'⏳ Bekliyor').'</small>';
      echo '<select name="sinif"><option value="">Sınıf: '.h($r['sinif']).' (değiştirme)</option>';
      foreach ([9,10,11,12] as $d) foreach (['AMP-A','AMP-B','AMP-C','AMP-D','AMP-E','ATP-A'] as $sb) echo '<option'.($r['sinif']==="$d-$sb"?' selected':'').">$d-$sb</option>";
      echo '</select><input name="kelime" value="'.h($r['kelime']).'"><textarea name="anlam">'.h($r['anlam']).'</textarea><input type="hidden" name="id" value="'.h($r['id']).'"><input type="hidden" name="t" value="'.h($t).'">
<button name="is" value="onay">'.($r['onay']?'Düzeltmeyi kaydet':'Onayla ve yayınla').'</button>'.($r['onay']?'<button name="is" value="gizle" style="background:#24476E">Yayından kaldır</button>':'').'<button name="is" value="sil" style="background:#A23B1E" onclick="return confirm(\'Silinsin mi?\')">Sil</button></form></details></td></tr>';
    }
    echo '</table></details>';
  }
  if ($l) echo '<script>var h=document.getElementById("hepsi");if(h)h.onchange=()=>document.querySelectorAll(\'input[name="sec[]"]\').forEach(c=>c.checked=h.checked)</script>';
  if (!$l) echo '<div class="kutu">Henüz kayıt yok.</div>';
}
alt();
