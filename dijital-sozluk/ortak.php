<?php
require __DIR__.'/ayar.php';
const SURUM = '9.8'; // sitede her güncellemede artırılır
function surum() { return yetkili().'<div style="position:fixed;right:10px;bottom:8px;font:700 13px system-ui,sans-serif;letter-spacing:.06em;color:#AEBBC9;background:#081A30cc;padding:3px 8px;border-radius:6px">Sürüm '.SURUM.'</div>'; }

const BILGI = 'Bu projede yer alan terim anlamlı kelimeler, öğrencilerimiz tarafından “Dilimizin Zenginlikleri Dijital Sözlük Çalışması” faaliyeti kapsamında girilmiştir.';
function bilgi() { return '<p style="margin:0 auto 12px;padding:0 16px;color:#C9D4E2;max-width:80ch;font:400 13px/1.4 system-ui,sans-serif;text-align:center;opacity:.75">'.h(BILGI).'</p>'; }

// Köşedeki yetkili (yönetici) girişi simgesi
function yetkili() { return '<a href="yonetim.php" class="yetki" title="Yetkili girişi" aria-label="Yetkili girişi" style="display:grid;place-items:center;width:40px;height:40px;margin:8px auto 34px;color:#8FA0B5"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></a>'; }

// Alan adının ekranda görünen hali
function alanadi($x) { return ['Metal'=>'Metal Teknolojileri','Mobilya'=>'Mobilya ve İç Mekân Tasarımı'][$x] ?? $x; }
function alansecimi() {
  $s = '<select id="suz" aria-label="Alan seç"><option value="">Tüm alanlar</option>';
  foreach (array_unique(array_map('alanadi', ALANLAR)) as $a) $s .= '<option>'.h($a).'</option>';
  return $s.'</select>';
}

// En çok kelime gönderenler: sınıf sınıf, öğrenci öğrenci (aynı kelime bir kez sayılır)
function siralama($kayitlar) {
  $sade = fn($x) => preg_replace('/[^\p{L}\p{N}]/u', '', mb_strtolower(strtr($x, ['I'=>'ı','İ'=>'i']), 'UTF-8'));
  $s = [];
  foreach ($kayitlar as $r) {
    $sn = mb_strtoupper(strtr($sade($r['sinif']), ['i'=>'İ','ı'=>'I']), 'UTF-8');
    $o = $sade($r['ad']).'|'.$sade($r['soyad']);
    $ad[$sn] = $r['sinif'];
    $s[$sn][$o]['ad'] = $r['ad'].' '.$r['soyad'];
    $k = $sade($r['kelime']);
    $s[$sn][$o]['hepsi'][$k] = true;
    if ($r['onay']) $s[$sn][$o]['onayli'][$k] = true;
  }
  uksort($s, 'strnatcmp');
  foreach ($s as &$l) {
    $l = array_map(fn($x) => ['ad'=>$x['ad'], 'hepsi'=>count($x['hepsi']), 'onayli'=>count($x['onayli'] ?? [])], array_values($l));
    usort($l, fn($a,$b) => [$b['onayli'],$b['hepsi']] <=> [$a['onayli'],$a['hepsi']]);
  }
  unset($l);
  $etiketli = []; foreach ($s as $sn => $l) $etiketli[$ad[$sn]] = $l;
  return $etiketli;
}
const DOSYA = __DIR__.'/veri/kayitlar.php'; // ilk satır doğrudan açılmayı engeller

function h($x) { return htmlspecialchars((string)$x, ENT_QUOTES, 'UTF-8'); }

const SKOR = __DIR__.'/veri/skorlar.php'; // oyun sonuçları; onaylanmadan sitede görünmez
const OYUNLAR = ['macera'=>'Kahraman Macerası', 'o1'=>'Hafıza Eşleştirme', 'o2'=>'Doğru mu Yanlış mı', 'o3'=>'Harf Dizme', 'o4'=>'Kelime Avı', 'o5'=>'Yılan', 'o6'=>'Bilgi Merdiveni', 'o7'=>'Hedef Vurma', 'o8'=>'İpucu Avı', 'kule'=>'Atölyeni İnşa Et', 'devre'=>'Devreyi Tamamla', 'yagmur'=>'Kelime Yağmuru', 'resim'=>'Gizli Resim', 'bulmaca'=>'Bulmaca', 'kosu'=>'Sözlük Koşusu'];

function oku($dosya = DOSYA) {
  if (!is_file($dosya)) return [];
  $f = fopen($dosya, 'r'); flock($f, LOCK_SH);
  $t = stream_get_contents($f); flock($f, LOCK_UN); fclose($f);
  return json_decode((string)substr($t, strpos($t, "\n") + 1), true) ?: [];
}

// Dosyayı kilitleyip $is fonksiyonuyla günceller.
function degistir(callable $is, $dosya = DOSYA) {
  $f = fopen($dosya, 'c+');
  if (!$f || !flock($f, LOCK_EX)) { http_response_code(500); exit('Kayıt dosyası açılamadı. veri klasörünün yazma iznini kontrol edin.'); }
  $t = stream_get_contents($f);
  $v = $t === '' ? [] : json_decode(substr($t, strpos($t, "\n") + 1), true);
  if (!is_array($v)) { http_response_code(500); exit('Kayıt dosyası bozuk; üzerine yazılmadı.'); }
  $v = $is($v);
  $j = json_encode(array_values($v), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
  $yaz = function ($m) use ($f) { rewind($f); return ftruncate($f, 0) && fwrite($f, $m) === strlen($m) && fflush($f); };
  $tamam = $j !== false && $yaz("<?php exit; ?>\n".$j);
  if (!$tamam && $j !== false) $yaz($t); // yazılamadıysa önceki kayıtlar geri konur
  flock($f, LOCK_UN); fclose($f);
  if (!$tamam) { http_response_code(500); exit('Kaydedilemedi. Lütfen biraz sonra yeniden deneyin.'); }
}

// Türk alfabesine göre sıralama anahtarı
function anahtar($s) {
  $s = mb_strtolower(strtr($s, ['I'=>'ı','İ'=>'i']), 'UTF-8');
  $abc = mb_str_split('abcçdefgğhıijklmnoöpqrsştuüvwxyz');
  $a = '';
  foreach (mb_str_split($s) as $c) { $i = array_search($c, $abc); $a .= $i === false ? '00' : sprintf('%02d', $i + 10); }
  return $a;
}
function ilk($s) { $c = mb_substr($s, 0, 1); return mb_strtoupper(strtr($c, ['i'=>'İ','ı'=>'I']), 'UTF-8'); }

// Bütün sayfaların ortak üst bölümü: logo, başlık, menü ve yetkili girişi.
const LOGO = 'data:image/jpeg;base64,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';
function serit() {
  $bu = basename($_SERVER['SCRIPT_NAME'] ?? '');
  $menu = '';
  foreach (['index.php'=>'Kelime ekle','dizin.php'=>'Dizin','vitrin.php'=>'Vitrin','zirve.php'=>'Zirve','oyun.php'=>'Oyna-Öğren','tabu.php'=>'Tabu'] as $s => $ad) $menu .= '<a href="'.$s.'"'.($bu === $s ? ' aria-current="page"' : '').'>'.$ad.'</a>';
  $menu .= '<a href="../?p=yazar" style="border-color:#F2B134;color:#F2B134;font-weight:700">✍ Yazar Ol</a>';
  return '<style>
.serit{position:relative;box-sizing:border-box;width:100%;padding:12px 56px 12px;margin:0;background:#0B2038;border-bottom:2px solid #E8A93B;color:#F7F3E8;text-align:center;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
.serit a{text-decoration:none}.serit .marka{display:flex;flex-direction:column;align-items:center;margin:0 -48px;color:inherit}
.serit img{width:78px;height:78px;border-radius:50%;background:#fff;padding:2px;box-sizing:border-box;flex:none;border:2px solid #E8A93B}
.serit .marka b{display:block;margin-top:8px;font:700 clamp(18px,5vw,28px)/1.2 Georgia,Cambria,serif;color:#F2B134}.serit .marka small{display:block;margin-top:4px;font-size:clamp(12px,3.3vw,14px);line-height:1.3;color:#C9D4E2}
.serit .menu{display:flex;flex-wrap:wrap;justify-content:center;gap:4px;margin:12px -52px 0;text-align:center}
.serit .menu a{display:inline-block;margin:0;padding:7px 9px;border:1px solid #ffffff2e;border-radius:99px;font-size:13px;line-height:1.3;color:#F7F3E8;white-space:nowrap}
.serit .menu a:hover{border-color:#F2B134}.serit .menu a[aria-current]{background:#F2B134;border-color:#F2B134;color:#0B2038;font-weight:700}
.serit a:focus-visible{outline:2px solid #fff;outline-offset:2px}
</style><div class="serit"><a class="marka" href="vitrin.php"><img src="'.LOGO.'" alt="Okul logosu"><span><b>Dijital Mesleki Sözlük Dizini</b><small>'.h(OKUL).'</small></span></a><nav class="menu" style="margin-top:12px" aria-label="Menü">'.$menu.'</nav></div>';
}

function ust($baslik) {
  echo '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($baslik).' · Dijital Mesleki Sözlük Dizini</title><style>
body{margin:0;font-family:system-ui,sans-serif;background:#0E2A47;color:#14233A}h1{margin:0;color:#E8A93B;font-size:25px}
main{max-width:720px;margin:auto;padding:0 12px 40px}.kutu{background:#F7F3E8;border-radius:14px;padding:16px;margin-bottom:12px}
input,textarea,select,button{width:100%;box-sizing:border-box;font:inherit;font-size:16px;padding:11px;margin:5px 0;border:1px solid #9AA5B4;border-radius:8px;background:#fff}
button{background:#0B6E75;color:#fff;border:0;font-weight:600}.serit{margin-bottom:12px!important}
h2{margin:0 0 4px;color:#0B6E75;font-size:21px}small{color:#4A5A70}.harf a{display:inline-block;padding:6px 10px;font-weight:700;color:#0B6E75}.bolum{color:#E8A93B;margin:18px 4px 8px}
</style></head><body>'.serit().bilgi().'<main>';
}
function alt() { echo '</main>'.surum().'</body></html>'; }

function sade($x) { return preg_replace('/[^\p{L}\p{N}]/u', '', mb_strtolower(strtr($x, ['I'=>'ı','İ'=>'i','Â'=>'a','â'=>'a','Î'=>'i','î'=>'i','Û'=>'u','û'=>'u']), 'UTF-8')); }
// Aynı kavramın farklı yazılışları: "CPU" = "İşlemci (CPU)", "Database" = "Veritabanı"
function anahtarlar($x) {
  $es = [sade('Database')=>sade('Veritabanı'), sade('Transformatör')=>sade('Trafo'), sade('Kondansatör')=>sade('Kapasitör'), sade('Debugging')=>sade('Hata ayıklama'),
    sade('Ransomware')=>sade('Fidye yazılımı'), sade('Firewall')=>sade('Güvenlik duvarı'), sade('Firmware')=>sade('Donanım yazılımı'), sade('Açık kaynak')=>sade('Açık kaynak kod')];
  preg_match_all('/\(([^)]*)\)/u', $x, $p);
  $l = [];
  foreach (array_merge([preg_replace('/\([^)]*\)/u', '', $x)], $p[1]) as $parca)
    foreach (explode(' / ', $parca) as $y) { $k = sade($y); if ($k !== '' && $k !== sade('donanım') && $k !== sade('yazılım')) $l[] = $es[$k] ?? $k; }
  return array_values(array_unique($l ?: [sade($x)]));
}
function kullanilanlar($kayitlar) { $s = []; foreach ($kayitlar as $r) foreach (anahtarlar($r['kelime']) as $k) $s[$k] = true; return $s; }
function ogrenci($r) { return sade($r['ad']).'|'.sade($r['soyad']).'|'.sade($r['sinif']); }
// Listeleri birbirine eşit aralıklarla dağıtır: az kelimesi olan alan ya da öğrenci de baştan sona serpilir
function yay($gruplar) {
  $s = [];
  foreach (array_values($gruplar) as $g => $l) foreach ($l as $i => $r) $s[] = [($i + 0.5) / count($l), -count($l), $g, $r];
  usort($s, fn($a,$b) => [$a[0],$a[1],$a[2]] <=> [$b[0],$b[1],$b[2]]);
  return array_column($s, 3);
}
// Vitrin ve TV sırası: önce her alanın içinde öğrenciler, sonra alanlar karıştırılır
function karistir($l) {
  $g = [];
  foreach ($l as $r) $g[alanadi($r['alan'] ?? '')][ogrenci($r)][] = $r;
  return yay(array_map('yay', $g));
}
// Her sınıfın tek alanı vardır: AMP-A Metal, B Mobilya, C ve D Elektrik-Elektronik, E Bilişim; ATP Elektrik-Elektronik.
function sinifalani($sinif) { return ['AMP-A'=>'Metal Teknolojileri','AMP-B'=>'Mobilya ve İç Mekân Tasarımı','AMP-C'=>'Elektrik-Elektronik','AMP-D'=>'Elektrik-Elektronik','AMP-E'=>'Bilişim Teknolojileri','ATP-A'=>'Elektrik-Elektronik'][explode('-', $sinif, 2)[1] ?? ''] ?? ''; }
function siniflar() { $l = []; foreach ([9,10,11,12] as $d) foreach (['AMP-A','AMP-B','AMP-C','AMP-D','AMP-E','ATP-A'] as $s) $l[] = "$d-$s"; return $l; }

// Zirve: en çok kelime ekleyen kişiler ve sınıflar (bir kişide ya da sınıfta aynı kelime bir kez sayılır)
function enler($kayitlar, $adet = 5, $enaz = 4) { // kişi sıralamasına 3'ten fazla kelimesi olanlar girer
  $kisi = []; $sinif = [];
  foreach ($kayitlar as $r) {
    $k = sade($r['kelime']); $sn = sade($r['sinif']); $o = ogrenci($r);
    $kisi[$o]['ad'] = $r['ad'].' '.mb_substr($r['soyad'], 0, 1).'.'; $kisi[$o]['alt'] = $r['sinif']; $kisi[$o]['o'] = md5($o); $kisi[$o]['k'][$k] = true;
    $sinif[$sn]['ad'] = $r['sinif']; $sinif[$sn]['alt'] = ''; $sinif[$sn]['k'][$k] = true;
  }
  $sirala = function ($l, $enaz = 1) use ($adet) {
    $l = array_map(fn($x) => ['ad'=>$x['ad'], 'alt'=>$x['alt'], 'o'=>$x['o'] ?? '', 'n'=>count($x['k'])], array_values($l));
    $l = array_filter($l, fn($x) => $x['n'] >= $enaz);
    usort($l, fn($a,$b) => [$b['n'], anahtar($a['ad'])] <=> [$a['n'], anahtar($b['ad'])]);
    return array_slice($l, 0, $adet);
  };
  return ['En çok kelime ekleyen 5 kişi'=>$sirala($kisi, $enaz), 'En çok kelime ekleyen 5 sınıf'=>$sirala($sinif)];
}
// kelime => [öğrenci => "Ad Soyad (sınıf)"]
function gonderenler($kayitlar) {
  $g = [];
  foreach ($kayitlar as $r) $g[sade($r['kelime'])][ogrenci($r)] = $r['ad'].' '.$r['soyad'].' ('.$r['sinif'].')';
  return $g;
}
