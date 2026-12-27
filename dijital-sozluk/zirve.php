<?php
require __DIR__.'/ortak.php';
$tum = oku();
// Sıralamalar yayınlanan (onaylı) kelimelerden, sayaçlar gönderilen tüm kelimelerden
$sayac = array_fill_keys(siniflar(), []);
foreach ($tum as $r) if (isset($sayac[$r['sinif']])) $sayac[$r['sinif']][sade($r['kelime'])] = true;
$sayac = array_map('count', $sayac);
$bos = ['En çok kelime ekleyen 5 kişi'=>'Henüz 3’ten fazla kelimesi yayınlanan yok.', 'En çok kelime ekleyen 5 sınıf'=>'Henüz yayınlanan kelime yok.'];
ust('Zirve');
?><style>
main{max-width:900px}.iki{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:12px;margin-bottom:12px}.iki .kutu{margin:0}
h3{margin:0 0 6px;color:#0B6E75;font-size:17px}ol{list-style:none;margin:0;padding:0;counter-reset:s}li{counter-increment:s;display:flex;align-items:center;gap:10px;padding:6px 0;border-top:1px solid #0001}
li::before{content:counter(s);display:grid;place-items:center;width:28px;height:28px;flex:none;border-radius:50%;background:#0001;font-weight:700}li:nth-child(-n+3)::before{background:none;font-size:23px}
li:nth-child(1)::before{content:"🏆"}li:nth-child(2)::before{content:"🥈"}li:nth-child(3)::before{content:"⭐"}
li span{flex:1;min-width:0;overflow-wrap:anywhere}li small{margin-left:8px}li b{color:#0B6E75;font-size:19px}
.sayac{display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:8px;margin-top:10px}.sayac div{background:#0E2A47;color:#F7F3E8;border-radius:10px;padding:8px 4px;text-align:center;font-size:13px}
.sayac b,.toplam b{display:block;color:#E8A93B;font-size:28px;font-variant-numeric:tabular-nums}.toplam{text-align:center;color:#F7F3E8;margin-bottom:12px}.toplam b{font-size:44px}
.sayac button{width:auto;margin:0;background:#0E2A47;color:#F7F3E8;border:2px solid #0E2A47;border-radius:10px;padding:8px 4px;font:13px system-ui,sans-serif;cursor:pointer}.sayac button[aria-expanded=true]{border-color:#E8A93B}
.liste{scroll-margin-top:12px}.liste summary{cursor:pointer;font-weight:700;margin-top:6px;border-bottom:2px solid #E8A93B;padding:8px 0}.liste p{margin:5px 0;overflow-wrap:anywhere}li[role=button]{cursor:pointer}
</style>
<h2 class="bolum" style="text-align:center">🏆 Zirve</h2>
<div class="toplam"><b data-n="<?= array_sum($sayac) ?>"><?= array_sum($sayac) ?></b>gönderilen kelime</div>
<div class="iki"><?php foreach (enler(array_filter($tum, fn($r) => $r['onay'])) as $baslik => $liste) {
  echo '<div class="kutu"><h3>'.h($baslik).'</h3>';
  if (!$liste) echo '<small>'.h($bos[$baslik]).'</small>';
  else { echo '<ol>'; foreach ($liste as $x) echo '<li'.($x['o']!==''?' data-o="'.$x['o'].'"':'').'><span>'.h($x['ad']).($x['alt']!==''?'<small>'.h($x['alt']).'</small>':'').'</span><b>'.$x['n'].'</b></li>'; echo '</ol>'; }
  echo '</div>';
} ?></div>
<h3 class="bolum" style="text-align:center;color:#E8A93B;margin:6px 0 10px">Alan Zirvesi · en çok kelime ekleyenler</h3>
<div class="iki"><?php // Her alanın kendi ilk üçü (sınıfın alanına göre)
foreach (['Elektrik-Elektronik','Bilişim Teknolojileri','Metal Teknolojileri','Mobilya ve İç Mekân Tasarımı'] as $alan) {
  $liste = array_values(enler(array_filter($tum, fn($r) => $r['onay'] && sinifalani($r['sinif']) === $alan), 3, 1))[0];
  echo '<div class="kutu"><h3>'.h($alan).'</h3>';
  if (!$liste) echo '<small>Bu alandan henüz yayınlanan kelime yok.</small>';
  else { echo '<ol>'; foreach ($liste as $x) echo '<li data-o="'.$x['o'].'"><span>'.h($x['ad']).'<small>'.h($x['alt']).'</small></span><b>'.$x['n'].'</b></li>'; echo '</ol>'; }
  echo '</div>';
} ?></div>
<div class="kutu"><h3>Tüm sınıfların gönderdiği kelime sayısı</h3><div class="sayac"><?php foreach ($sayac as $sn => $n) echo $n ? '<button type="button" data-s="'.h($sn).'" aria-expanded="false"><b data-n="'.$n.'">'.$n.'</b>'.h($sn).'</button>' : '<div><b data-n="0">0</b>'.h($sn).'</div>'; ?></div><small>Kelimeleri görmek için sınıfa, sonra öğrenci adına dokunun.</small></div>
<?php // Sınıfın yayınlanan kelimeleri: kim neyi eklemiş
foreach (array_filter($sayac) as $sn => $n) {
  $kisi = [];
  foreach ($tum as $r) if ($r['sinif'] === $sn && $r['onay']) $kisi[ogrenci($r)][] = $r;
  echo '<div class="kutu liste" data-s="'.h($sn).'" hidden><h3>'.h($sn).' sınıfının kelimeleri</h3>';
  if (!$kisi) echo '<small>Bu sınıfın kelimeleri henüz onay bekliyor.</small>';
  foreach ($kisi as $o => $k) {
    echo '<details id="o'.md5($o).'"><summary>'.h($k[0]['ad'].' '.mb_substr($k[0]['soyad'],0,1).'.').' <small>'.count($k).' kelime</small></summary>';
    foreach ($k as $r) echo '<p><strong>'.h($r['kelime']).':</strong> '.h($r['anlam']).'</p>';
    echo '</details>';
  }
  echo '</div>';
} ?>
<script>
// Sınıfa dokununca kelime listesi açılır, ikinci dokunuşta kapanır
const P=[...document.querySelectorAll('.liste')],D=[...document.querySelectorAll('.sayac button')];
function ac(s){const p=P.find(x=>x.dataset.s===s),acik=!p.hidden;P.forEach(x=>x.hidden=true);p.hidden=acik;D.forEach(b=>b.setAttribute('aria-expanded',!acik&&b.dataset.s===s));if(!acik)p.scrollIntoView({behavior:'smooth'})}
D.forEach(b=>b.onclick=()=>ac(b.dataset.s));
// "En çok kelime ekleyen sınıf" satırları da tıklanabilir
document.querySelectorAll('li span').forEach(e=>{const s=e.firstChild.textContent;if(!P.some(x=>x.dataset.s===s))return;const l=e.parentNode;l.setAttribute('role','button');l.tabIndex=0;l.onclick=()=>ac(s);l.onkeydown=k=>{if(k.key==='Enter')ac(s)}});
// Sıralamadaki öğrenci adına dokununca yalnız onun kelimeleri açılır
document.querySelectorAll('li[data-o]').forEach(l=>{const d=document.getElementById('o'+l.dataset.o);if(!d)return;l.setAttribute('role','button');l.tabIndex=0;
const git=()=>{const p=d.closest('.liste');if(p.hidden)ac(p.dataset.s);document.querySelectorAll('.liste details').forEach(x=>x.open=x===d);setTimeout(()=>d.scrollIntoView({behavior:'smooth'}),60)};
l.onclick=git;l.onkeydown=k=>{if(k.key==='Enter')git()}});
// Sayaçlar sıfırdan sayarak gelir
if (!matchMedia('(prefers-reduced-motion:reduce)').matches) { const L=[...document.querySelectorAll('[data-n]')]; let t0;
  const adim=t=>{t0??=t;const o=Math.min((t-t0)/1200,1);L.forEach(e=>e.textContent=Math.round(e.dataset.n*o));if(o<1)requestAnimationFrame(adim)};
  L.forEach(e=>e.textContent=0);requestAnimationFrame(adim);}
</script>
<?php alt();
