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
ust($t ? 'Yönetim Paneli' : 'Öğretmen Onayı');
if (!$t) {
  echo '<div class="kutu">'.($hata ? '<b>'.h($hata).'</b>' : '').($hazir ? '<form method="post"><input type="password" name="parola" placeholder="Parola" required><label style="display:block;margin:8px 0"><input type="checkbox" name="hatirla" value="1" checked style="width:auto"> Beni hatırla</label><button>Giriş</button></form>' : 'Önce ayar.php dosyasında parolayı değiştirin.').'</div>';
} else {
  $l = oku(); $skor = oku(SKOR); $g = gonderenler($l);
  $bek = array_values(array_filter($l, fn($r) => !$r['onay'])); $yay = count($l) - count($bek);
  $skorBek = count(array_filter($skor, fn($r) => !$r['onay']));
  $tg = '<input type="hidden" name="t" value="'.h($t).'">';
  // Bir kaydın satırı: solda onay işareti, sağda kelime; düzeltme "Düzenle" altında açılır.
  $satir = function ($r, $sinifYaz = false) use ($g, $tg) {
    $diger = $g[sade($r['kelime'])]; unset($diger[ogrenci($r)]);
    $o = '<li class="kayit" data-ara="'.h($r['kelime'].' '.$r['ad'].' '.$r['soyad']).'">'.($r['onay'] ? '<span class="tik" title="Onaylı">✔</span>' : '<input class="tik" type="checkbox" form="toplu" name="sec[]" value="'.h($r['id']).'" aria-label="'.h($r['kelime']).' seç">')
      .'<div><b>'.h($r['kelime']).'</b><p>'.h($r['anlam']).'</p><small>'.h($r['ad'].' '.$r['soyad']).($sinifYaz ? ' · '.h($r['sinif']) : '').'</small>';
    if ($diger) $o .= '<div class="uyari">⚠ Aynı kelimeyi gönderen: '.h(implode(', ', $diger)).'</div>';
    $o .= '<details class="duzen" data-k="d'.h($r['id']).'"><summary>Düzenle</summary><form method="post"><small>'.h($r['alan']).' · '.($r['onay']?'✅ Yayında':'⏳ Bekliyor').'</small><select name="sinif" aria-label="Sınıf"><option value="">Sınıf: '.h($r['sinif']).' (değiştirme)</option>';
    foreach (siniflar() as $x) $o .= '<option'.($r['sinif']===$x?' selected':'').'>'.h($x).'</option>';
    return $o.'</select><input name="kelime" aria-label="Kelime" value="'.h($r['kelime']).'"><textarea name="anlam" rows="3" aria-label="Anlamı">'.h($r['anlam']).'</textarea><input type="hidden" name="id" value="'.h($r['id']).'">'.$tg
      .'<div class="islem"><button name="is" value="onay">'.($r['onay']?'Kaydet':'Onayla').'</button>'.($r['onay']?'<button name="is" value="gizle" class="ikincil">Yayından kaldır</button>':'').'<button name="is" value="sil" class="tehlike" onclick="return confirm(\'Bu kelime silinsin mi?\')">Sil</button></div></form></details></div></li>';
  };
  echo <<<'CSS'
<style>
.panel button{width:auto;margin:0;padding:10px 14px;font-size:15px}
.ozet{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px}.ozet div{background:#F7F3E8;border-radius:12px;padding:10px 4px;text-align:center;font-size:12px}.ozet b{display:block;font-size:26px;line-height:1.1}
.sekmeler{position:sticky;top:0;z-index:5;background:#0E2A47;padding:6px 0;margin-bottom:8px}
.ana2{display:grid;grid-template-columns:1fr 1fr;gap:6px}.alt2{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:4px;margin-top:6px}.alt2[hidden]{display:none}
.panel .ana2 button{font-size:18px;padding:13px 4px;background:#ffffff14;color:#fff}.panel .ana2 button[aria-selected=true]{background:#E8A93B;color:#0E2A47}
.panel .alt2 button{font-size:13px;padding:8px 2px;background:none;color:#fff;border-bottom:3px solid transparent;border-radius:0}.panel .alt2 button[aria-selected=true]{border-bottom-color:#E8A93B;color:#F3C468}
.rozet{display:inline-block;font-style:normal;font-size:12px;background:#A23B1E;color:#fff;border-radius:99px;padding:1px 8px;margin-left:6px;vertical-align:middle}
.duzen summary.oyuncu{display:flex;justify-content:space-between;gap:8px;color:inherit;font-size:15px;padding:2px 0}
.liste{list-style:none;margin:0;padding:0}.liste .kayit{display:flex;gap:10px;border-top:1px solid #d5cfc0;padding:10px 0}.kayit>div{flex:1;min-width:0;overflow-wrap:anywhere}.kayit p{margin:2px 0;font-size:14px;line-height:1.4}.kayit small{color:#55657a}
.kayit .tik{flex:none;width:24px;height:24px;margin:0;text-align:center}.kayit span.tik{color:#1f8a4c;font-size:19px}
.uyari{background:#FFE3A3;border-radius:8px;padding:6px;margin:4px 0;font-size:13px}
.duzen summary{cursor:pointer;color:#0B6E75;font-size:13px;padding:6px 0}
.islem{display:flex;gap:6px;flex-wrap:wrap}.panel .ikincil{background:#24476E}.panel .tehlike{background:#A23B1E;margin-left:auto}
.sinifkutu>summary{cursor:pointer;font-weight:700;display:flex;justify-content:space-between}.sinifkutu>summary span{font-weight:400;color:#55657a;font-size:14px}
.panel .toplubar{position:sticky;bottom:0;background:#F7F3E8;padding:8px 0;display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap}.toplubar label{display:flex;gap:8px;align-items:center}.toplubar input{width:22px;height:22px;margin:0}
.panel button:disabled{opacity:.4}
</style>
CSS;
  $rozet = fn($n) => $n ? '<i class="rozet">'.$n.'</i>' : '';
  $ozet = fn($x) => '<div class="ozet">'.implode('', array_map(fn($k, $v) => '<div><b>'.$v.'</b>'.$k.'</div>', array_keys($x), $x)).'</div>';
  echo '<div class="panel"><div class="sekmeler"><div class="ana2" role="tablist"><button data-a="sozluk">📘 Sözlük'.$rozet(count($bek)).'</button><button data-a="oyun">🎮 Oyunlar'.$rozet($skorBek).'</button></div>
<div class="alt2" data-g="sozluk" role="tablist"><button data-s="bekleyen">Onay bekleyen</button><button data-s="kelime">Kelimeler</button><button data-s="ogrenci">Öğrenciler</button></div>
<div class="alt2" data-g="oyun" role="tablist"><button data-s="oyunbek">Onay bekleyen</button><button data-s="puan">Puanlar</button></div></div>';

  echo '<section data-b="bekleyen">'.$ozet(['onay bekleyen kelime'=>count($bek), 'yayındaki kelime'=>$yay]).'<div class="kutu">';
  if (!$bek) echo '<p style="text-align:center;margin:8px 0">✔ Onay bekleyen kelime yok.</p>';
  else {
    usort($bek, fn($a,$b) => strnatcmp($a['sinif'], $b['sinif']));
    echo '<ul class="liste">'; foreach ($bek as $r) echo $satir($r, true); echo '</ul>';
    echo '<form method="post" id="toplu" class="toplubar">'.$tg.'<label><input type="checkbox" id="hepsi"> Hepsini seç</label><button id="onayla">Seçilenleri yayınla</button></form>';
  }
  echo '</div></section>';

  $grup = []; foreach ($l as $r) if ($r['onay']) $grup[mb_strtoupper(strtr(sade($r['sinif']), ['i'=>'İ','ı'=>'I']), 'UTF-8')][] = $r;
  uksort($grup, 'strnatcmp');
  echo '<section data-b="kelime"><div class="kutu"><input type="search" id="ara" placeholder="Kelime veya öğrenci ara" autocomplete="off" style="margin:0"></div>';
  foreach ($grup as $sn => $kayitlar) {
    echo '<details class="kutu sinifkutu" data-k="s'.h($sn).'"><summary>'.h($kayitlar[0]['sinif']).'<span>'.count($kayitlar).' kelime</span></summary><ul class="liste">';
    foreach ($kayitlar as $r) echo $satir($r);
    echo '</ul></details>';
  }
  echo '<div class="kutu" id="yok" hidden>Aramaya uyan kayıt yok.</div>'.($grup ? '' : '<div class="kutu">Henüz yayında kelime yok.</div>').'</section>';

  $alanAd = ['Bilişim'=>'Bilişim Teknolojileri','Elektrik'=>'Elektrik-Elektronik','Metal'=>'Metal Teknolojileri','Mobilya'=>'Mobilya ve İç Mekân Tasarımı'];
  $oyunAd = fn($r) => h(OYUNLAR[$r['oyun']] ?? $r['oyun']).(empty($r['mod']) ? '' : ' · kapsamlı');
  $dugme = fn($r) => '<form method="post" class="islem" style="margin-top:6px">'.$tg.'<input type="hidden" name="skor" value="'.h($r['id']).'">'.($r['onay']?'':'<button name="is" value="onay">Sıralamaya al</button>').'<button name="is" value="sil" class="tehlike" onclick="return confirm(\'Bu sonuç silinsin mi?\')">Sil</button></form>';
  $skorOnayli = array_values(array_filter($skor, fn($r) => $r['onay']));
  $bekSkor = array_values(array_filter($skor, fn($r) => !$r['onay']));
  usort($bekSkor, fn($a,$b) => [$a['alan'],$a['oyun'],-$a['puan']] <=> [$b['alan'],$b['oyun'],-$b['puan']]);
  $oyuncu = []; // alan → öğrenci → onaylı sonuçları
  foreach ($skorOnayli as $r) $oyuncu[$r['alan']][ogrenci($r)][] = $r;

  echo '<section data-b="oyunbek">'.$ozet(['onay bekleyen sonuç'=>count($bekSkor), 'sıralamadaki sonuç'=>count($skorOnayli)]).'<div class="kutu">';
  if (!$bekSkor) echo '<p style="text-align:center;margin:8px 0">✔ Onay bekleyen oyun sonucu yok.</p>';
  else {
    echo '<ul class="liste">';
    foreach ($bekSkor as $r) echo '<li class="kayit"><span class="tik">⏳</span><div><b>'.h($r['ad'].' '.$r['soyad']).'</b> · '.(int)$r['puan'].' puan<br><small>'.h($r['sinif']).' · '.$oyunAd($r).' · '.h($alanAd[$r['alan']] ?? $r['alan']).'</small>'.$dugme($r).'</div></li>';
    echo '</ul>';
  }
  echo '</div></section>';

  echo '<section data-b="puan">'.$ozet(['puan alan öğrenci'=>array_sum(array_map('count', $oyuncu)), 'onaylı sonuç'=>count($skorOnayli)]);
  if (!$oyuncu) echo '<div class="kutu">Henüz onaylanmış puan yok.</div>';
  else echo '<div class="kutu"><small>Alan alan toplam puan. Öğrenciye dokununca oyun oyun görünür.</small></div>';
  foreach ($alanAd as $al => $tam) {
    if (empty($oyuncu[$al])) continue;
    $liste = $oyuncu[$al];
    uasort($liste, fn($a,$b) => array_sum(array_column($b,'puan')) <=> array_sum(array_column($a,'puan')));
    echo '<details class="kutu sinifkutu" data-k="p'.h($al).'"><summary>'.h($tam).'<span>'.count($liste).' öğrenci</span></summary><ul class="liste">';
    $sn = 0;
    foreach ($liste as $k => $sonuc) {
      $r0 = $sonuc[0]; $sn++;
      echo '<li class="kayit"><span class="tik">'.$sn.'</span><div><details class="duzen" data-k="p'.h($al.$k).'"><summary class="oyuncu"><span><b>'.h($r0['ad'].' '.$r0['soyad']).'</b> <small>'.h($r0['sinif']).'</small></span><b>'.array_sum(array_column($sonuc,'puan')).' puan</b></summary>';
      foreach ($sonuc as $r) echo '<div style="padding:6px 0;border-top:1px dashed #d5cfc0">'.$oyunAd($r).': <b>'.(int)$r['puan'].'</b>'.$dugme($r).'</div>';
      echo '</details></div></li>';
    }
    echo '</ul></details>';
  }
  echo '</section>';

  echo '<section data-b="ogrenci"><div class="kutu"><small>En çok kelime gönderenler. Aynı kelime bir kez sayılır.</small></div>';
  foreach (siralama($l) as $sn => $ogr) {
    echo '<details class="kutu sinifkutu" data-k="o'.h($sn).'"><summary>'.h($sn).'<span>'.count($ogr).' öğrenci</span></summary><ol>';
    foreach ($ogr as $o) echo '<li>'.h($o['ad']).': <b>'.$o['onayli'].'</b> onaylı / '.$o['hepsi'].' gönderilen</li>';
    echo '</ol></details>';
  }
  echo '</section>';

  echo '<div class="kutu"><div class="islem"><a href="?indir=1">Excel için indir</a> · <a href="?tv=1">TV dosyasını indir</a></div><small>'.($ozetli ? '🔒 Parola korumalı saklanıyor.' : '⚠ Parola ayar.php içinde hâlâ düz yazı. Sayfayı yenileyin; yazı değişmezse dosyanın yazma iznini kontrol edin.').'</small><form method="post" style="margin-top:8px">'.$tg.'<button name="cikis" value="1" class="ikincil">Çıkış yap</button></form></div></div>';
  echo <<<'JS'
<script>
(()=>{
const oku=k=>{try{return sessionStorage.getItem(k)}catch(e){return null}},yaz=(k,v)=>{try{sessionStorage.setItem(k,v)}catch(e){}};
const sekme=[...document.querySelectorAll('[data-s]')],ana=[...document.querySelectorAll('[data-a]')];
const grup=s=>document.querySelector(`[data-s="${s}"]`).parentNode.dataset.g;
const sec=s=>{const g=grup(s);sekme.forEach(b=>b.setAttribute('aria-selected',b.dataset.s===s));ana.forEach(b=>b.setAttribute('aria-selected',b.dataset.a===g));document.querySelectorAll('[data-g]').forEach(x=>x.hidden=x.dataset.g!==g);document.querySelectorAll('[data-b]').forEach(x=>x.hidden=x.dataset.b!==s);yaz('y-sekme',s);yaz('y-'+g,s)};
// Ana bölüme dokununca o bölümde en son bakılan sayfa açılır.
ana.forEach(b=>b.onclick=()=>{const g=b.dataset.a;sec(oku('y-'+g)||(g==='oyun'?(document.querySelector('[data-b=oyunbek] .kayit')?'oyunbek':'puan'):(document.querySelector('#toplu')?'bekleyen':'kelime')));scrollTo(0,0)});
sekme.forEach(b=>b.onclick=()=>{sec(b.dataset.s);scrollTo(0,0)});
// Kaydettikten sonra aynı sayfada, aynı açık sınıfta ve aynı yerde kalınır.
const ilk=oku('y-sekme');sec(ilk&&document.querySelector(`[data-s="${ilk}"]`)?ilk:(document.querySelector('#toplu')?'bekleyen':'kelime'));
const acik=(oku('y-acik')||'').split('|');document.querySelectorAll('details[data-k]').forEach(d=>d.open=acik.includes(d.dataset.k));
const y=oku('y-yer');if(y!==null){yaz('y-yer','');if(y)requestAnimationFrame(()=>scrollTo(0,+y))}
addEventListener('submit',e=>{if(e.defaultPrevented)return;yaz('y-yer',scrollY);yaz('y-acik',[...document.querySelectorAll('details[data-k][open]')].map(d=>d.dataset.k).join('|'))});
const h=document.getElementById('hepsi'),onay=document.getElementById('onayla'),kutu=[...document.querySelectorAll('input[name="sec[]"]')];
const say=()=>{if(!onay)return;const n=kutu.filter(c=>c.checked).length;onay.disabled=!n;onay.textContent=n?n+' kelimeyi yayınla':'Seçilenleri yayınla';h.checked=n===kutu.length};
if(h)h.onchange=()=>{kutu.forEach(c=>c.checked=h.checked);say()};kutu.forEach(c=>c.onchange=say);say();
const k=t=>t.toLocaleLowerCase('tr');let once=null;
document.getElementById('ara').oninput=e=>{const a=k(e.target.value.trim()),D=[...document.querySelectorAll('[data-b=kelime] details.sinifkutu')];
if(a&&!once)once=D.map(d=>d.open);let top=0;
D.forEach((d,i)=>{let n=0;d.querySelectorAll('.kayit').forEach(r=>{r.hidden=!!a&&!k(r.dataset.ara).includes(a);if(!r.hidden)n++});d.hidden=!!a&&!n;if(a)d.open=!!n;else if(once)d.open=once[i];top+=n});
if(!a)once=null;document.getElementById('yok').hidden=!a||!!top};
})();
</script>
JS;
}
alt();
