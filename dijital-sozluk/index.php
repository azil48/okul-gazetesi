<?php
require __DIR__.'/ortak.php';
// Yazarken sorulan "bu kelime var mı?" sorusu: yalnız evet/hayır döner
if (is_string($_GET['kontrol'] ?? null)) { $var = kullanilanlar(oku()); echo array_intersect_key(array_flip(anahtarlar($_GET['kontrol'])), $var) ? '1' : '0'; exit; }
// Terim öner: sınıfın alanından, sözlüğe henüz girmemiş terim adları (anlamları verilmez; öğrenci araştırır)
if (is_string($_GET['oner'] ?? null)) {
  header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
  $anahtar = ['Bilişim Teknolojileri'=>'Bilişim','Elektrik-Elektronik'=>'Elektrik','Metal Teknolojileri'=>'Metal','Mobilya ve İç Mekân Tasarımı'=>'Mobilya'][sinifalani($_GET['oner'])] ?? '';
  $l = []; $var = kullanilanlar(oku()); // onay bekleyenler de sayılır
  if (is_file(__DIR__.'/ek.php')) foreach ((require __DIR__.'/ek.php')[$anahtar] ?? [] as $c) if (!array_intersect_key(array_flip(anahtarlar($c[0])), $var)) $l[] = $c[0];
  shuffle($l); echo json_encode($l, JSON_UNESCAPED_UNICODE); exit;
}
$alanlar = array_map(fn($a) => ['Metal'=>'Metal Teknolojileri','Mobilya'=>'Mobilya ve İç Mekân Tasarımı'][$a] ?? $a, ALANLAR);
function onay_oturumu() { session_name('sozluk_onay'); session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','use_strict_mode'=>true]); }
// Sınıf listesi: 9-12, her düzeyde AMP A-E ve ATP-A
$siniflar = siniflar();
$mesaj = ''; $p = $_POST;
$al = function ($k, $n) use ($p) { return mb_substr(trim(is_string($p[$k] ?? null) ? $p[$k] : ''), 0, $n); };
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $al('site', 10) === '') { // "site" alanı robot tuzağı
  $ad = $al('ad',40); $soyad = $al('soyad',40); $sinif = $al('sinif',15); $alan = $al('alan',60);
  $yeni = [];
  for ($i = 1; $i <= 3; $i++) {
    $k = $al("k$i",50); $a = $al("a$i",300);
    if ($k !== '' && $a !== '') $yeni[] = ['id'=>bin2hex(random_bytes(6)),'tarih'=>date('d.m.Y H:i'),'ad'=>$ad,'soyad'=>$soyad,'sinif'=>$sinif,'alan'=>$alan,'kelime'=>$k,'anlam'=>$a,'onay'=>false];
  }
  if (in_array($sinif, $siniflar, true) && $alan !== sinifalani($sinif)) $mesaj = $sinif.' sınıfının alanı '.sinifalani($sinif).'. Sınıfını doğru seç.';
  elseif ($ad===''||$soyad===''||!in_array($sinif, $siniflar, true)||!in_array($alan, $alanlar, true)||count($yeni)!==3) $mesaj = 'Lütfen bütün alanları doldurun.';
  else {
    $tekrar = [];
    degistir(function ($v) use ($yeni, &$tekrar) { // kilit altında bakılır; aynı anda gönderilse de iki kez girmez
      $var = kullanilanlar($v);
      foreach ($yeni as $y) { $k = array_flip(anahtarlar($y['kelime'])); if (array_intersect_key($k, $var)) $tekrar[] = $y['kelime']; $var += $k; }
      return $tekrar ? $v : array_merge($v, $yeni);
    });
    if ($tekrar) $mesaj = '⚠ Bu kelime daha önce eklendi: '.implode(', ', $tekrar).'. Lütfen yeni kelime seçin. (Henüz hiçbir kelimen kaydedilmedi.)';
    else { // onay ekranı yalnız gerçekten kaydedilen kelimeler için, bir kez gösterilir
      onay_oturumu(); $_SESSION['kaydedilen'] = ['ad'=>$ad, 'kelimeler'=>array_column($yeni, 'kelime')];
      header('Location: index.php?tamam=1'); exit;
    }
  }
}
$kaydedilen = null;
if (isset($_GET['tamam'])) { header('Cache-Control: no-store'); onay_oturumu(); $kaydedilen = $_SESSION['kaydedilen'] ?? null; unset($_SESSION['kaydedilen']); session_write_close(); }
ust($kaydedilen ? 'Gönderildi' : 'Kelime ekle');
if ($kaydedilen) {
  echo '<div class="kutu" role="status" style="background:#E3F5E6;border:3px solid #2E8B45;text-align:center;padding:26px 16px"><div style="font-size:52px;line-height:1" aria-hidden="true">✅</div>
<h2 style="color:#1C6B30;font-size:25px;margin:10px 0">Başarıyla gönderildi!</h2><p style="margin:0 0 12px;font-size:17px">Teşekkürler '.h($kaydedilen['ad']).'. '.count($kaydedilen['kelimeler']).' kelimen kaydedildi:</p>
<p style="margin:0 0 14px;font-size:18px;font-weight:700">'.implode('<br>', array_map('h', $kaydedilen['kelimeler'])).'</p>
<p style="margin:0 0 18px">Öğretmen onayından sonra dizinde görünecek. Yeniden göndermene gerek yok.</p>
<a href="index.php" style="display:block;background:#0B6E75;color:#fff;font-weight:600;padding:13px;border-radius:8px;text-decoration:none">Yeni kelime ekle</a></div>';
  alt(); exit;
}
echo '<a class="kutu" href="../?p=yazar" style="display:flex;align-items:center;gap:12px;background:#F2B134;color:#0B2038;text-decoration:none"><span aria-hidden="true" style="font-size:28px">✍</span><span><b style="display:block;font-size:19px">Yazar Ol</b><small style="color:#0B2038">Okul gazetesinde kendi içeriğinle sen de yer alabilirsin</small></span><span aria-hidden="true" style="margin-left:auto;font-size:24px">→</span></a>';
if ($mesaj) echo '<div class="kutu" role="alert" style="background:#FFE3A3"><b>Gönderilmedi. '.h($mesaj).'</b></div>';
$eski = fn($k) => h($al($k, 300));
echo '<form method="post"><div class="kutu">
<input name="ad" placeholder="Adın" required maxlength="40" value="'.$eski('ad').'">
<input name="soyad" placeholder="Soyadın" required maxlength="40" value="'.$eski('soyad').'">
<select name="sinif" required><option value="">Sınıfını seç</option>';
foreach ($siniflar as $x) echo '<option data-alan="'.h(sinifalani($x)).'"'.($al('sinif',15)===$x?' selected':'').'>'.h($x).'</option>';
echo '</select>
<select name="alan" required><option value="">Alanını seç</option>';
foreach ($alanlar as $a) echo '<option'.($al('alan',60)===$a?' selected':'').'>'.h($a).'</option>';
echo '</select><input name="site" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px"></div>';
for ($i=1;$i<=3;$i++) echo '<div class="kutu"><input name="k'.$i.'" placeholder="'.$i.'. kelime (alanınla ilgili)" required maxlength="50" value="'.$eski("k$i").'"><textarea name="a'.$i.'" placeholder="Anlamı" required maxlength="300">'.$eski("a$i").'</textarea></div>';
echo '<div class="kutu"><small>Anlamı bir sözlükten kontrol et. Sitede adın, soyadının ilk harfi ve sınıfın görünür.</small><button>Gönder</button></div></form>';
echo <<<'JS'
<script>
const sade = x => x.toLocaleLowerCase('tr').replace(/[^\p{L}\p{N}]/gu, '');
const kutular = [...document.querySelectorAll('input[name^=k]')];
// Sınıf seçilince alan kendiliğinden gelir; başka alan seçilemez.
const sinif = document.querySelector('select[name=sinif]'), alan = document.querySelector('select[name=alan]');
const esle = () => {
  const a = sinif.selectedOptions[0]?.dataset.alan || '';
  [...alan.options].forEach(o => { o.disabled = o.hidden = !!a && o.value !== a; });
  if (a) alan.value = a;
};
sinif.addEventListener('change', esle); esle();
// Terim öner: önce sınıf (ve alanı) seçilmiş olmalı; her basışta başka bir terim gelir.
let oneri = [], oneriSinifi = '';
kutular.forEach(k => {
  const t = k.parentNode.querySelector('textarea'), d = document.createElement('button'), not = document.createElement('div');
  d.type = 'button'; d.textContent = '💡 Terim öner';
  d.style.cssText = 'background:#fff;color:#0B6E75;border:2px solid #0B6E75';
  not.style.cssText = 'font-size:14px;padding:2px 4px'; not.setAttribute('role', 'status'); not.hidden = true;
  k.before(d, not);
  const de = x => { not.textContent = x; not.hidden = !x; };
  d.onclick = async () => {
    if (!sinif.value) { de('Önce sınıfını seç; alanına göre terim önerilir.'); sinif.focus(); return; }
    if (k.value.trim() && k.value !== k.dataset.oneri) return de('Başka terim istiyorsan önce kelime kutusunu boşalt.');
    if (oneriSinifi !== sinif.value || !oneri.length) {
      const s = sinif.value;
      try { oneri = await (await fetch('index.php?oner=' + encodeURIComponent(s), {cache:'no-store'})).json(); oneriSinifi = s; }
      catch (e) { return de('Öneri şu an alınamadı.'); }
    }
    const yazili = kutular.map(o => sade(o.value)), w = oneri.find(x => !yazili.includes(sade(x)));
    if (!w) return de('Alanında önerilecek yeni terim kalmadı.');
    oneri = oneri.filter(x => x !== w);
    if (k.dataset.oneri && t.value.trim() && !confirm('Yazdığın anlam silinsin mi?')) return;
    t.value = ''; k.value = k.dataset.oneri = w; k.dispatchEvent(new Event('input'));
    de('Bu terimin anlamını araştır, bulduğunu aşağıya kendi cümlenle yaz.');
  };
  sinif.addEventListener('change', () => { if (k.dataset.oneri && k.value === k.dataset.oneri) { k.value = ''; delete k.dataset.oneri; de(''); k.dispatchEvent(new Event('input')); } });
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
