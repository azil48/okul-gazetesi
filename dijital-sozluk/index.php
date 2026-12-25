<?php
require __DIR__.'/ortak.php';
$alanlar = array_map(fn($a) => ['Metal'=>'Metal Teknolojileri','Mobilya'=>'Mobilya ve İç Mekân Tasarımı'][$a] ?? $a, ALANLAR);
$mesaj = ''; $p = $_POST;
$al = function ($k, $n) use ($p) { return mb_substr(trim(is_string($p[$k] ?? null) ? $p[$k] : ''), 0, $n); };
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $al('site', 10) === '') { // "site" alanı robot tuzağı
  $ad = $al('ad',40); $soyad = $al('soyad',40); $sinif = $al('sinif',15); $alan = $al('alan',60);
  $yeni = [];
  for ($i = 1; $i <= 3; $i++) {
    $k = $al("k$i",50); $a = $al("a$i",300);
    if ($k !== '' && $a !== '') $yeni[] = ['id'=>bin2hex(random_bytes(6)),'tarih'=>date('d.m.Y H:i'),'ad'=>$ad,'soyad'=>$soyad,'sinif'=>$sinif,'alan'=>$alan,'kelime'=>$k,'anlam'=>$a,'onay'=>false];
  }
  if ($ad===''||$soyad===''||$sinif===''||!in_array($alan, $alanlar, true)||count($yeni)!==3) $mesaj = 'Lütfen bütün alanları doldurun.';
  else {
    $g = gonderenler(oku()); $ayni = [];
    foreach ($yeni as $y) { $d = $g[sade($y['kelime'])] ?? []; unset($d[ogrenci($y)]); if ($d) $ayni[] = $y['kelime']; }
    degistir(fn($v) => array_merge($v, $yeni));
    header('Location: index.php?tamam=1'.($ayni ? '&ayni='.rawurlencode(mb_substr(implode(', ', $ayni),0,160)) : '')); exit;
  }
}
ust('Kelime ekle');
if (is_string($_GET['ayni'] ?? null)) echo '<div class="kutu" style="background:#FFE3A3">⚠ Şu kelimeyi başka bir öğrenci de göndermiş: <b>'.h(mb_substr($_GET['ayni'],0,160)).'</b>. İstersen farklı bir kelime de gönderebilirsin.</div>';
if (isset($_GET['tamam'])) echo '<div class="kutu"><b>Teşekkürler!</b> Kelimelerin öğretmen onayından sonra dizinde görünecek.</div>';
if ($mesaj) echo '<div class="kutu"><b>'.h($mesaj).'</b></div>';
$eski = fn($k) => h($al($k, 300));
echo '<form method="post"><div class="kutu">
<input name="ad" placeholder="Adın" required maxlength="40" value="'.$eski('ad').'">
<input name="soyad" placeholder="Soyadın" required maxlength="40" value="'.$eski('soyad').'">
<input name="sinif" placeholder="Sınıfın (örnek: 10-A)" required maxlength="15" value="'.$eski('sinif').'">
<select name="alan" required><option value="">Alanını seç</option>';
foreach ($alanlar as $a) echo '<option'.($al('alan',60)===$a?' selected':'').'>'.h($a).'</option>';
echo '</select><input name="site" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px"></div>';
for ($i=1;$i<=3;$i++) echo '<div class="kutu"><input name="k'.$i.'" placeholder="'.$i.'. kelime (alanınla ilgili)" required maxlength="50" value="'.$eski("k$i").'"><textarea name="a'.$i.'" placeholder="Anlamı" required maxlength="300">'.$eski("a$i").'</textarea></div>';
echo '<div class="kutu"><small>Anlamı bir sözlükten kontrol et. Sitede adın, soyadının ilk harfi ve sınıfın görünür.</small><button>Gönder</button></div></form>';
alt();
