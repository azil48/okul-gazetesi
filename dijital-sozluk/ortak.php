<?php
require __DIR__.'/ayar.php';
const SURUM = '5.0'; // sitede her güncellemede artırılır
function surum() { return '<div style="position:fixed;right:10px;bottom:8px;font:700 13px system-ui,sans-serif;letter-spacing:.06em;color:#AEBBC9;background:#081A30cc;padding:3px 8px;border-radius:6px">Sürüm '.SURUM.'</div>'; }

const BILGI = 'Bu projede yer alan terim anlamlı kelimeler, öğrencilerimiz tarafından “Dilimizin Zenginlikleri Dijital Sözlük Çalışması” faaliyeti kapsamında girilmiştir.';
function bilgi() { return '<p style="margin:8px auto 0;max-width:80ch;font:400 13px/1.4 system-ui,sans-serif;text-align:center;opacity:.75">'.h(BILGI).'</p>'; }

// Köşedeki yetkili (yönetici) girişi simgesi
function yetkili() { return '<a href="yonetim.php" title="Yetkili girişi" aria-label="Yetkili girişi" style="position:absolute;top:12px;right:12px;width:40px;height:40px;display:grid;place-items:center;border:1px solid #ffffff44;border-radius:50%;color:#E8A93B;z-index:5"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></a>'; }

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
const OYUNLAR = ['kule'=>'Atölyeni İnşa Et', 'devre'=>'Devreyi Tamamla', 'yagmur'=>'Kelime Yağmuru', 'resim'=>'Gizli Resim', 'bulmaca'=>'Bulmaca', 'kosu'=>'Sözlük Koşusu'];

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

function ust($baslik) {
  echo '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($baslik).' · Dijital Mesleki Sözlük Dizini</title><style>
body{margin:0;font-family:system-ui,sans-serif;background:#0E2A47;color:#14233A}header{text-align:center;color:#F7F3E8;padding:18px 58px}h1{margin:0;color:#E8A93B;font-size:25px}
main{max-width:720px;margin:auto;padding:0 12px 40px}.kutu{background:#F7F3E8;border-radius:14px;padding:16px;margin-bottom:12px}
input,textarea,select,button{width:100%;box-sizing:border-box;font:inherit;font-size:16px;padding:11px;margin:5px 0;border:1px solid #9AA5B4;border-radius:8px;background:#fff}
button{background:#0B6E75;color:#fff;border:0;font-weight:600}nav{text-align:center;margin-top:10px}nav a{color:#fff;margin:0 8px;display:inline-block;white-space:nowrap}
h2{margin:0 0 4px;color:#0B6E75;font-size:21px}small{color:#4A5A70}.harf a{display:inline-block;padding:6px 10px;font-weight:700;color:#0B6E75}.bolum{color:#E8A93B;margin:18px 4px 8px}
</style></head><body>'.yetkili().'<header><h1><a href="vitrin.php" style="color:inherit;text-decoration:none">Dijital Mesleki Sözlük Dizini</a></h1><div>'.h(OKUL).' · Dilimizin Zenginlikleri</div><nav><a href="index.php">Kelime ekle</a><a href="dizin.php">Dizin</a><a href="vitrin.php">Vitrin</a><a href="zirve.php">Zirve</a><a href="oyun.php">Oyna-Öğren</a></nav>'.bilgi().'</header><main>';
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
