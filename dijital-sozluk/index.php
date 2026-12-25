<?php
require __DIR__.'/ortak.php';
// Yazarken sorulan "bu kelime var mı?" sorusu: yalnız evet/hayır döner
if (is_string($_GET['kontrol'] ?? null)) { echo isset(gonderenler(oku())[sade($_GET['kontrol'])]) ? '1' : '0'; exit; }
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
    $tekrar = [];
    degistir(function ($v) use ($yeni, &$tekrar) { // kilit altında bakılır; aynı anda gönderilse de iki kez girmez
      $var = gonderenler($v);
      foreach ($yeni as $y) { $k = sade($y['kelime']); if (isset($var[$k])) $tekrar[] = $y['kelime']; $var[$k] = true; }
      return $tekrar ? $v : array_merge($v, $yeni);
    });
    if ($tekrar) $mesaj = '⚠ Bu kelime daha önce eklendi: '.implode(', ', $tekrar).'. Lütfen yeni kelime seçin. (Henüz hiçbir kelimen kaydedilmedi.)';
    else { header('Location: index.php?tamam=1'); exit; }
  }
}
ust('Kelime ekle');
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
echo <<<'JS'
<script>
const sade = x => x.toLocaleLowerCase('tr').replace(/[^\p{L}\p{N}]/gu, '');
const kutular = [...document.querySelectorAll('input[name^=k]')];
kutular.forEach(k => {
  const u = document.createElement('div');
  u.style.cssText = 'background:#FFE3A3;border-radius:8px;padding:8px;font-weight:700';
  u.hidden = true; k.after(u); let sayac;
  const bak = () => {
    clearTimeout(sayac); k.setCustomValidity(''); u.hidden = true;
    const w = k.value.trim(); if (!sade(w)) return;
    sayac = setTimeout(async () => {
      let var_ = kutular.some(o => o !== k && sade(o.value) === sade(w));
      if (!var_) try { var_ = (await (await fetch('index.php?kontrol=' + encodeURIComponent(w), {cache:'no-store'})).text()).trim() === '1'; } catch (e) {}
      if (k.value.trim() !== w || !var_) return;
      u.textContent = '❗ Bu kelime daha önce eklendi. Lütfen yeni kelime seçin.'; u.hidden = false;
      k.setCustomValidity('Bu kelime daha önce eklendi. Lütfen yeni kelime seçin.');
    }, 400);
  };
  k.addEventListener('input', bak); bak();
});
</script>
JS;
alt();
