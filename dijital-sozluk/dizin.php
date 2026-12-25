<?php
require __DIR__.'/ortak.php';
$alanlar = array_map(fn($a) => ['Metal'=>'Metal Teknolojileri','Mobilya'=>'Mobilya ve İç Mekân Tasarımı'][$a] ?? $a, ALANLAR);
$l = array_values(array_filter(oku(), fn($r) => $r['onay']));
$alan = is_string($_GET['alan'] ?? null) ? $_GET['alan'] : '';
if ($alan !== '') $l = array_values(array_filter($l, fn($r) => $r['alan'] === $alan));
usort($l, fn($a,$b) => strcmp(anahtar($a['kelime']), anahtar($b['kelime'])));
$grup = []; foreach ($l as $r) $grup[ilk($r['kelime'])][] = $r;
ust('Dizin');
echo '<div class="kutu"><form><select name="alan" onchange="this.form.submit()"><option value="">Bütün alanlar</option>';
foreach ($alanlar as $a) echo '<option'.($alan===$a?' selected':'').'>'.h($a).'</option>';
echo '</select><noscript><button>Göster</button></noscript></form><input id="ara" placeholder="Kelime ara"><div class="harf">';
$n = 0; foreach ($grup as $harf => $x) echo '<a href="#h'.($n++).'">'.h($harf).'</a>';
echo '</div><small>'.count($l).' kelime</small></div>';
$n = 0;
foreach ($grup as $harf => $kayitlar) {
  echo '<section><h3 class="bolum" id="h'.($n++).'">'.h($harf).'</h3>';
  foreach ($kayitlar as $r) echo '<article class="kutu"><h2>'.h($r['kelime']).'</h2><div>'.h($r['anlam']).'</div><small>'.h($r['alan']).' · '.h($r['ad'].' '.mb_substr($r['soyad'],0,1).'. · '.$r['sinif']).'</small></article>';
  echo '</section>';
}
if (!$l) echo '<div class="kutu">Henüz onaylanmış kelime yok.</div>';
echo '<script>const k=s=>s.toLocaleLowerCase("tr");document.getElementById("ara").oninput=e=>{const q=k(e.target.value);document.querySelectorAll("section").forEach(s=>{let n=0;s.querySelectorAll("article").forEach(a=>{const g=k(a.querySelector("h2").textContent).includes(q);a.hidden=!g;n+=g});s.hidden=!n})}</script>';
alt();
