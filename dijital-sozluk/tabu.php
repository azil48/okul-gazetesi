<?php
// Tabu: Dilimizin Zenginlikleri. Tek cihazla oynanır; sayfa açıldıktan sonra internet gerekmez, sunucuya bir şey gönderilmez.
require __DIR__.'/ortak.php';
$veri = [];
foreach (require __DIR__.'/tabu-kartlar.php' as $kat => $metin)
  foreach (preg_split('/\R/u', trim($metin)) as $satir) { [$h, $y, $a, $z] = explode('|', $satir); $veri[$kat][] = [$h, explode(', ', $y), $a, (int)$z]; }
ust('Tabu');
?>
<style>
body{background:#081A30 radial-gradient(circle at 50% 0,#1b4470,#0E2A47 45%,#081A30) fixed;color:#F7F3E8;min-height:100dvh}
body>p{display:none}main{max-width:1100px}
body.oyunda>.serit,body.oyunda>.yetki,body.oyunda>div{display:none!important}body.oyunda main{padding-top:8px;padding-bottom:8px}
.tb{display:flex;flex-direction:column;gap:12px;font-size:clamp(16px,1.6vw,21px);line-height:1.4}
.tb h1,.tb h2{font-family:Georgia,Cambria,serif;text-align:center;color:#F2B134;margin:0;overflow-wrap:anywhere}
.tb h1{font-size:clamp(30px,6vw,60px)}.tb h2{font-size:clamp(22px,3.6vw,40px)}.tb p{margin:0;text-align:center}
.tb svg.susleme{display:block;width:100%;height:22px}
.tb button{margin:0;min-height:52px;font:700 clamp(16px,1.7vw,22px)/1.25 system-ui,sans-serif;cursor:pointer;border:2px solid #ffffff33;border-radius:14px;background:#ffffff17;color:#F7F3E8;overflow-wrap:anywhere;touch-action:manipulation}
.tb button.ana{background:#F2B134;border-color:#F2B134;color:#0B2038;min-height:62px}.tb button:disabled{opacity:.35;cursor:default}
.tb button:focus-visible,.tb summary:focus-visible{outline:3px solid #fff;outline-offset:2px}
.tb .kutu{color:#14233A;margin:0;min-width:0}.tb .kutu h3{margin:0 0 8px;color:#0B6E75;font:700 1.1em Georgia,serif}
.tb select,.tb input[type=text],.tb input[type=number]{margin:0;min-width:0}
.tb label{display:block;font-weight:600;min-width:0}
.ikili{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:10px}
.sayac{display:grid;grid-template-columns:56px 1fr 56px;gap:8px;align-items:center}.tb .sayac button{background:#0B6E75;border:0;font-size:26px}
.sayac input{text-align:center;font-weight:800;font-size:22px!important}
.isimler{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,170px),1fr));gap:6px;margin-top:8px}
.tb .sec{display:flex;gap:10px;align-items:center;padding:8px 0;font-weight:500}.tb .sec input{width:24px;height:24px;margin:0;flex:none;accent-color:#0B6E75}
.tb summary{cursor:pointer;font-weight:700;padding:8px 0}
.adetsatir{display:grid!important;grid-template-columns:minmax(0,1fr) 84px;gap:8px;align-items:center;margin:6px 0}.tb .adetsatir input{text-align:center;font-weight:800;font-size:20px;width:100%;box-sizing:border-box}
.tb .nasil p{text-align:left;margin:8px 0}.tb .nasil h4{margin:14px 0 4px;color:#0B6E75;font:700 1.05em Georgia,serif}.tb .nasil ol{margin:0;padding-left:1.4em}.tb .nasil li{margin:5px 0}
.tahta{display:inline-flex;align-items:center;gap:8px;align-self:center;background:#fff;color:#0E2A47;border-radius:99px;padding:5px 14px;font-weight:800;font-size:14px}
.takimlar{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:10px}
.takim{background:#F7F3E8;color:#14233A;border-radius:14px;border-top:10px solid var(--t);padding:12px;text-align:center;min-width:0;overflow-wrap:anywhere}
.takim b{display:block;font:700 1.15em Georgia,serif}.takim strong{display:block;font-size:clamp(34px,6vw,64px);line-height:1.1}
.takim.siradaki{outline:4px solid #F2B134}
.isim{font:700 clamp(36px,8vw,90px)/1.1 Georgia,serif;text-align:center;overflow-wrap:anywhere}
.renkli{border-radius:18px;padding:18px 12px;background:var(--t);color:#fff}
.ustu{display:grid;grid-template-columns:1fr auto 1fr;gap:8px;align-items:center;font-weight:800;min-width:0}
.ustu span{min-width:0;overflow-wrap:anywhere}.ustu span:last-child{text-align:right}
.sure{font:800 clamp(34px,7vw,72px)/1 system-ui,sans-serif;font-variant-numeric:tabular-nums;color:#F2B134;min-width:2.2ch;text-align:center}.sure.az{color:#ff8a7a}
.cubuk{height:8px;border-radius:9px;background:#ffffff22;overflow:hidden}.cubuk i{display:block;height:100%;width:100%;background:#F2B134}
.kart{position:relative;background:#F7F3E8;color:#14233A;border-radius:20px;border:3px solid #E8A93B;box-shadow:inset 0 0 0 5px #F7F3E8,inset 0 0 0 7px #0B6E75,0 14px 30px #0006;padding:14px 14px 12px;text-align:center}
.kart .duzey{white-space:nowrap}
.kart small{display:block;color:#0B6E75;font-weight:700;font-size:.75em;letter-spacing:.04em}
.kart .hedef{font:700 clamp(28px,min(8vw,8vh),84px)/1.15 Georgia,Cambria,serif;margin:6px 0 8px;padding-bottom:8px;border-bottom:3px double #E8A93B;overflow-wrap:anywhere}
.kart ul{list-style:none;margin:0;padding:0}.kart li{font-weight:700;color:#9B2C22;font-size:clamp(19px,min(5.5vw,4.4vh),44px);line-height:1.4;overflow-wrap:anywhere}
.kart details{margin-top:6px;border-top:1px solid #d8cfb8}.kart details p{font-size:clamp(15px,2.2vw,26px);color:#33425A;padding-bottom:4px}
.uc{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}.tb .uc button{min-height:clamp(64px,13vh,130px);font-size:clamp(17px,3vw,34px);padding:4px}
.tb button.d{background:#1f8a4c;border-color:#7dffb0}.tb button.y{background:#b3362b;border-color:#ff9c91}.tb button.p{background:#7a5a12;border-color:#F2B134}
.iki{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.liste{display:flex;flex-direction:column;gap:8px}
.satir{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;align-items:center;background:#F7F3E8;color:#14233A;border-radius:12px;padding:8px 8px 8px 12px;overflow-wrap:anywhere}
.satir b{font-family:Georgia,serif;font-size:1.1em}.satir span{display:block;font-size:.85em;color:#4A5A70}
.tb .satir button{width:auto;min-width:84px;min-height:44px;font-size:15px;padding:6px 8px;color:#fff;background:#66758a;border:0}.tb .satir button.d{background:#1f8a4c}.tb .satir button.y{background:#b3362b}.tb .satir button.p{background:#7a5a12}
.uyari{background:#FFE3A3;color:#3b2a00;border-radius:10px;padding:8px 12px;text-align:center;font-weight:600}
@media(max-height:760px){.oyun{gap:8px}.oyun .kart{padding:10px}.oyun .kart li{font-size:clamp(18px,min(5.5vw,3.9vh),44px);line-height:1.3}.oyun .kart .hedef{margin:2px 0 4px;padding-bottom:4px}.tb.oyun .uc button{min-height:clamp(56px,11vh,100px)}.tb.oyun .iki button{min-height:44px}.oyun .sure{font-size:clamp(30px,6vh,56px)}.oyun .kart summary{padding:4px 0}}
#baski{display:none}
@media print{
@page{size:A4 portrait;margin:8mm}
html,body{background:#fff!important;margin:0!important;padding:0!important;min-height:0;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body>*:not(#baski){display:none!important}#baski{display:block!important;font-family:system-ui,Arial,sans-serif;color:#14233A}
#baski section{display:grid;grid-template-columns:repeat(3,1fr);grid-template-rows:repeat(3,91mm);height:273mm;break-after:page;overflow:hidden}
#baski section:last-child{break-after:auto}
#baski section.kural{display:block;height:auto;overflow:visible;font-size:11pt;line-height:1.4}
#baski .kural header{font-size:11pt}#baski .kural header img{width:22mm;height:22mm}
#baski .kural h3{font:700 18pt Georgia,serif;margin:4mm 0 2mm;text-align:center}
#baski .kural h4{background:none;color:#0B6E75;font:700 12.5pt Georgia,serif;text-align:left;padding:0;margin:4mm 0 1mm}
#baski .kural ol{margin:0;padding-left:6mm}#baski .kural p{font-size:11pt;border:0;text-align:left;margin:2mm 0;color:#14233A}
#baski article{border:1px dashed #777;padding:2.5mm;text-align:center;overflow:hidden;box-sizing:border-box;display:flex;flex-direction:column;min-width:0}
#baski header{display:flex;align-items:center;gap:1.5mm;text-align:left;font-size:6.5pt;line-height:1.2;border-bottom:1.5px solid #E8A93B;padding-bottom:1.5mm}
#baski header img{width:11mm;height:11mm;border-radius:50%;flex:none}#baski header b{display:block}
#baski small{font-size:7pt;color:#0B6E75;font-weight:700;margin-top:1mm}
#baski h4{margin:1mm 0;font:700 14pt/1.15 Georgia,serif;background:#0E2A47;color:#fff;border-radius:2mm;padding:1.5mm 1mm;overflow-wrap:anywhere}
#baski ul{list-style:none;margin:0;padding:0;color:#9B2C22;font-weight:700;font-size:10.5pt;line-height:1.45}
#baski p{margin:auto 0 0;font-size:7pt;line-height:1.25;color:#33425A;border-top:1px solid #ddd;padding-top:1mm}
}
</style>
<div class="tb" id="t"><noscript><p>Bu oyun için tarayıcıda JavaScript açık olmalı.</p></noscript></div>
<script>
const KART = <?= json_encode($veri, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const RENK = ['#0B6E75','#8a2f5e','#9a5b0b','#3b4fa8'];
const TAKIM = ['Nilüfer','Lale','Erguvan','Çınar'];
const HEPSI = Object.entries(KART).flatMap(([k, l]) => l.map(c => ({ k, h: c[0], y: c[1], a: c[2], z: c[3] })));
const ZOR = { 1: 'Çok kolay', 2: 'Kolay', 3: 'Orta', 4: 'Zor', 5: 'Çok zor' };
const yildiz = z => '★'.repeat(z) + '☆'.repeat(5 - z) + ' ' + ZOR[z];
const havuzSec = (kat, zor) => HEPSI.filter(c => kat.includes(c.k) && zor.includes(c.z));
const t = document.getElementById('t');
const AMBLEM = <?= json_encode(LOGO) ?>;
const OKULADI = <?= json_encode(OKUL, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const esc = s => String(s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const karistir = l => { for (let i = l.length - 1; i > 0; i--) { const j = Math.random() * (i + 1) | 0; [l[i], l[j]] = [l[j], l[i]]; } return l; };
function sakla(k, v) { try { if (v === undefined) return JSON.parse(localStorage.getItem(k)); localStorage.setItem(k, JSON.stringify(v)); } catch (e) { return null; } }
let gorulen = new Set(Array.isArray(sakla('tabu-gorulen')) ? sakla('tabu-gorulen') : []);
const gorulenYaz = () => sakla('tabu-gorulen', [...gorulen]);

// Ayarlar (isimler saklanmaz: akıllı tahta ortak cihazdır)
const A = Object.assign({ kisi: 6, takim: 2, sure: 60, pas: 3, bitis: 'puan', puan: 20, tur: 4, ceza: 1, kat: Object.keys(KART), zor: [1,2,3,4,5], mod: 'paket', sayi: { 1: 10, 2: 10, 3: 10, 4: 5, 5: 5 } }, sakla('tabu-ayar') || {});
// sonradan eklenen kategoriler, eski ayarı kayıtlı cihazlarda da işaretli gelsin
const eskiBilinen = A.bilinen || Object.keys(KART).slice(0, 6);
A.kat = A.kat.concat(Object.keys(KART).filter(k => !eskiBilinen.includes(k)));
A.bilinen = Object.keys(KART);
A.kat = A.kat.filter(k => KART[k]); if (!A.kat.length) A.kat = Object.keys(KART);
A.zor = (Array.isArray(A.zor) ? A.zor : []).filter(z => ZOR[z]); if (!A.zor.length) A.zor = [1,2,3,4,5];
A.sayi = Object.fromEntries([1,2,3,4,5].map(z => [z, Math.max(0, Math.floor(+(A.sayi || {})[z]) || 0)]));
if (A.mod !== 'sayi') A.mod = 'paket';
// Seçimdeki kart sayısı; “kendim” modunda her düzeyden istenen kadar (havuzda olandan fazlası alınamaz)
const toplam = (kat, zor) => A.mod === 'sayi' ? [1,2,3,4,5].reduce((n, z) => n + Math.min(A.sayi[z], havuzSec(kat, [z]).length), 0) : havuzSec(kat, zor).length;
const sayiDestesi = (kat, haric) => karistir([1,2,3,4,5].flatMap(z => {
  const h = havuzSec(kat, [z]), n = Math.min(A.sayi[z], h.length);
  if (!n) return [];
  let kalan = h.filter(c => !gorulen.has(c.h) && !haric.has(c.h));
  if (kalan.length < n) { // yeni kartlar yetmiyorsa görülmüşlerden tamamlanır
    const ek = karistir(h.filter(c => gorulen.has(c.h) && !haric.has(c.h)));
    ek.forEach(c => gorulen.delete(c.h));
    kalan = karistir(kalan).concat(ek);
  } else kalan = karistir(kalan);
  return kalan.slice(0, n);
}));
let isimler = [], O = null, saat = null, ses = null, kilit = null;

const suslu = '<svg class="susleme" aria-hidden="true"><defs><pattern id="cini" width="44" height="22" patternUnits="userSpaceOnUse"><path d="M22 2l9 9-9 9-9-9z" fill="none" stroke="#E8A93B" stroke-width="1.6"/><circle cx="22" cy="11" r="3" fill="#2EC4B6"/><path d="M0 11q6-8 13 0q-7 8-13 0M44 11q-6-8-13 0q7 8 13 0" fill="#B3362B"/></pattern></defs><rect width="100%" height="22" fill="url(#cini)"/></svg>';
function ciz(html, oyunda) { document.body.classList.toggle('oyunda', oyunda); t.innerHTML = html; t.classList.toggle('oyun', !!t.querySelector('.uc')); window.scrollTo(0, 0); }
const bagla = (id, is) => { const e = document.getElementById(id); if (e) e.onclick = is; };

function kurulum(uyari) {
  durdur(); O = null;
  const sec = (ad, secenekler) => `<select id="${ad}">${secenekler.map(([v, m]) => `<option value="${v}"${String(A[ad]) === String(v) ? ' selected' : ''}>${m}</option>`).join('')}</select>`;
  ciz(`<h1>Tabu</h1><p>Dilimizin Zenginlikleri · ${HEPSI.length} kart</p>${suslu}
  <span class="tahta"><svg width="22" height="18" viewBox="0 0 24 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="12" rx="1.5"/><path d="M8 18l2-4M16 18l-2-4M7 10l3-3 3 2 4-4"/></svg>Akıllı tahtada da oynanır</span>
  ${uyari ? `<div class="uyari" role="alert">${esc(uyari)}</div>` : ''}
  <div class="ikili">
    <div class="kutu"><h3>Oyuncular</h3>
      <label for="kisi">Kişi sayısı</label><div class="sayac"><button type="button" id="az" aria-label="Kişi azalt">−</button><input type="number" id="kisi" min="4" max="60" inputmode="numeric" value="${A.kisi}"><button type="button" id="cok" aria-label="Kişi artır">+</button></div>
      <label for="takim">Takım sayısı</label>${sec('takim', [[2,'2 takım'],[3,'3 takım'],[4,'4 takım']])}
      <details${isimler.some(x => x) ? ' open' : ''}><summary>İsimleri yaz (isteğe bağlı)</summary><div class="isimler" id="isimler"></div></details>
      <small>Takımlar rastgele kurulur. İsimler bu cihazdan dışarı çıkmaz.</small></div>
    <div class="kutu"><h3>Kurallar</h3>
      <label>Tur süresi${sec('sure', [[30,'30 saniye'],[45,'45 saniye'],[60,'60 saniye'],[90,'90 saniye'],[120,'2 dakika']])}</label>
      <label>Pas hakkı (her turda)${sec('pas', [[0,'Pas yok'],[1,'1'],[3,'3'],[5,'5'],[-1,'Sınırsız']])}</label>
      <label>Oyun nasıl bitsin?${sec('bitis', [['puan','Hedef puana ulaşınca'],['tur','Belli tur sayısında']])}</label>
      <label id="lpuan">Hedef puan${sec('puan', [[10,'10'],[20,'20'],[30,'30'],[50,'50']])}</label>
      <label id="ltur">Tur sayısı (her takım)${sec('tur', [1,2,3,4,5,6,8,10].map(n => [n, n + ' tur']))}</label>
      <label>Tabu cezası${sec('ceza', [[1,'−1 puan'],[0,'Ceza yok']])}</label></div>
  </div>
  <div class="kutu"><h3>Kategoriler</h3><div class="ikili" style="gap:0 14px">${Object.entries(KART).map(([k, l], i) => `<label class="sec"><input type="checkbox" name="kat" value="${esc(k)}"${A.kat.includes(k) ? ' checked' : ''}>${esc(k)} (${l.length})</label>`).join('')}</div></div>
  <div class="kutu"><h3>Zorluk</h3>
    <label class="sec"><input type="radio" name="mod" value="paket"${A.mod === 'paket' ? ' checked' : ''}><span><b>Hazır paket:</b> düzeyleri işaretle</span></label>
    <label class="sec"><input type="radio" name="mod" value="sayi"${A.mod === 'sayi' ? ' checked' : ''}><span><b>Kendim belirleyeyim:</b> her düzeyden kaç kart</span></label>
    <div id="paket"><div class="ikili" style="gap:0 14px">${Object.entries(ZOR).map(([z, m]) => `<label class="sec"><input type="checkbox" name="zor" value="${z}"${A.zor.includes(+z) ? ' checked' : ''}><span>${'★'.repeat(z)} ${m} (<span data-zs="${z}">0</span>)</span></label>`).join('')}</div></div>
    <div id="sayilar">${Object.entries(ZOR).map(([z, m]) => `<label class="adetsatir"><span>${'★'.repeat(z)} ${m} <small>(en çok <span data-ms="${z}">0</span>)</small></span><input type="number" min="0" inputmode="numeric" data-say="${z}" value="${A.sayi[z]}"></label>`).join('')}<p><b>Destede <span id="toplam">0</span> kart</b></p></div>
    <div class="uyari" id="zoruyari" role="status" hidden></div></div>
  <button type="button" class="ana" id="basla">Takımları kur</button>
  <div class="kutu nasil"><details><summary>📖 Nasıl oynanır? (adım adım)</summary>
    <p>Amaç: Kartın üstündeki kelimeyi, altındaki <b>beş yasak kelimeyi kullanmadan</b> takımına anlatmak. En az 4 kişiyle, takım hâlinde oynanır.</p>
    <h4>📱 Tek telefonla (her oyuncu kendi sırasında telefonu eline alır)</h4>
    <ol><li>Kişi sayısını ve takım sayısını seçin. İsterseniz isimleri yazın.</li>
    <li>Tur süresini, pas hakkını, oyunun nasıl biteceğini, kategorileri ve <b>zorluğu</b> seçin: ister hazır paket (düzeyleri işaretleyin), ister her düzeyden kaç kart istediğinizi kendiniz yazın.</li>
    <li><b>Takımları kur</b> düğmesine, sonra <b>Oyuna başla</b> düğmesine basın.</li>
    <li>Ekranda adı çıkan oyuncu telefonu alır. Takım arkadaşları ekranı görmeyecek biçimde karşısına oturur.</li>
    <li>Rakip takımdan bir kişi anlatanın yanına geçer, kartı görüp yasakları denetler.</li>
    <li>Anlatan <b>Hazırım</b> düğmesine basar; süre başlar.</li>
    <li>Takım bilirse <b>Doğru</b>, yasak söz çıkarsa <b>Tabu</b>, geçmek için <b>Pas</b>.</li>
    <li>Süre bitince tur özetini birlikte kontrol edin, puanı kaydedin. Sıra öteki takıma geçer.</li></ol>
    <h4>🖥️ Akıllı tahtada (bütün sınıf)</h4>
    <ol><li>Tahtada siteyi açıp <b>Tabu</b> düğmesine basın. Kişi sayısına sınıf mevcudunu yazın, sınıfa uygun <b>zorluk</b> paketini ya da düzey başına kart sayısını seçin.</li>
    <li>Takımları kurun; takımlar tahtada görünür, herkes kendi takımının yanına geçer.</li>
    <li>Sırası gelen <b>anlatan, yüzü tahtaya dönük</b> durur.</li>
    <li>Tahmin edecek takım arkadaşları <b>sırtını tahtaya döner</b>. Bu en önemli kuraldır.</li>
    <li>Rakip takımdan bir “hakem” tahtanın yanında durur; yasak söz duyarsa <b>Tabu</b> düğmesine basar.</li>
    <li>Doğru bilinince anlatan ya da hakem <b>Doğru</b> düğmesine dokunur.</li>
    <li>Tur bitince bilinen kelimeler anlamlarıyla tahtaya gelir; öğretmen üzerinden kısaca geçebilir.</li></ol>
    <h4>Kurallar</h4>
    <ol><li>Kartın üstündeki kelime, yasak beş kelime ve bunların kökleri söylenmez.</li>
    <li>El kol hareketi, ses taklidi ve “şununla kafiyeli” demek yasaktır.</li>
    <li>Anlatan, kelimeyi bilmiyorsa <b>Anlamı</b>na dokunup öğrenebilir ya da pas geçer.</li></ol>
    <p><b>Tek başına çalışmak isteyen:</b> Tabu takım oyunudur. Yalnızken kartın “Anlamı” bölümünden kelime öğrenebilir, bireysel yarışmak için <b>Oyna-Öğren</b> oyunlarını açabilirsiniz.</p></details></div>
  <div class="kutu"><h3>🖨️ Kartları yazdır</h3>
    <label id="ladet">Kaç kart?<select id="adet"><option value="18">18 kart (2 sayfa)</option><option value="45" selected>45 kart (5 sayfa)</option><option value="90">90 kart (10 sayfa)</option><option value="0">Seçimdeki kartların tümü</option></select></label>
    <label class="sec"><input type="checkbox" id="kurallisayfa" checked>Başa “Nasıl oynanır?” sayfası ekle</label>
    <label class="sec"><input type="checkbox" id="anlamli" checked>Kartta anlam da yazsın</label>
    <button type="button" class="ana" id="yazdir">Yazdır / PDF kaydet</button>
    <small>Yukarıda seçili kategori ve zorluk düzeylerinden rastgele kart basılır. A4’e 9 kart sığar; kesik çizgilerden kesin.</small></div>
  <button type="button" id="sifirla">Görülen kartları sıfırla (${gorulen.size})</button>`, false);
  const kisi = document.getElementById('kisi');
  const sayi = () => Math.min(60, Math.max(4, parseInt(kisi.value, 10) || 4));
  const isimCiz = () => {
    if (document.querySelectorAll('[data-i]').length === sayi()) return; // kutu yenilenirse dokunulan alan odağı kaybeder
    document.getElementById('isimler').innerHTML = Array.from({ length: sayi() }, (_, i) => `<input type="text" maxlength="20" autocomplete="off" aria-label="${i + 1}. oyuncunun adı" placeholder="Oyuncu ${i + 1}" data-i="${i}" value="${esc(isimler[i] || '')}">`).join('');
    t.querySelectorAll('[data-i]').forEach(e => e.oninput = () => isimler[e.dataset.i] = e.value);
  };
  const bitis = () => { document.getElementById('lpuan').hidden = A.bitis !== 'puan'; document.getElementById('ltur').hidden = A.bitis !== 'tur'; };
  kisi.oninput = () => { A.kisi = sayi(); isimCiz(); };
  kisi.onchange = () => { kisi.value = A.kisi = sayi(); isimCiz(); };
  bagla('az', () => { kisi.value = sayi() - 1; kisi.onchange(); });
  bagla('cok', () => { kisi.value = sayi() + 1; kisi.onchange(); });
  ['takim','sure','pas','bitis','puan','tur','ceza'].forEach(k => document.getElementById(k).onchange = e => { A[k] = k === 'bitis' ? e.target.value : +e.target.value; bitis(); });
  isimCiz(); bitis();
  const secili = ad => [...t.querySelectorAll(`[name=${ad}]:checked`)].map(e => e.value);
  const zorSay = () => {
    const kat = secili('kat'), zor = secili('zor').map(Number);
    t.querySelectorAll('[data-zs]').forEach(e => e.textContent = havuzSec(kat, [+e.dataset.zs]).length);
    const sm = A.mod === 'sayi';
    document.getElementById('paket').hidden = sm; document.getElementById('sayilar').hidden = !sm;
    document.getElementById('ladet').hidden = sm;
    t.querySelectorAll('[data-ms]').forEach(e => e.textContent = havuzSec(kat, [+e.dataset.ms]).length);
    const n = toplam(kat, zor), u = document.getElementById('zoruyari');
    document.getElementById('toplam').textContent = n;
    u.hidden = n >= 20;
    u.textContent = n ? `Bu seçimde yalnız ${n} kart var; kartlar çabuk tekrar eder.` : 'Bu seçimde hiç kart yok. Başka kategori ya da zorluk işaretleyin.';
  };
  t.querySelectorAll('[name=mod]').forEach(e => e.onchange = () => { A.mod = e.value; sakla('tabu-ayar', A); zorSay(); });
  t.querySelectorAll('[data-say]').forEach(e => e.oninput = () => { A.sayi[e.dataset.say] = Math.max(0, Math.floor(+e.value) || 0); sakla('tabu-ayar', A); zorSay(); });
  t.querySelectorAll('[name=kat],[name=zor]').forEach(e => e.onchange = () => { A.kat = secili('kat'); A.zor = secili('zor').map(Number); sakla('tabu-ayar', A); zorSay(); });
  zorSay();
  bagla('yazdir', () => {
    const kat = secili('kat'), zor = secili('zor').map(Number);
    if (!kat.length) return alert('En az bir kategori seç.');
    if (A.mod === 'paket' && !zor.length) return alert('En az bir zorluk düzeyi seç.');
    const n = toplam(kat, zor);
    if (!n) return alert('Bu kategori ve zorluk seçiminde hiç kart yok.');
    if (n < 20) alert(`Bu seçimde yalnız ${n} kart var.`);
    yazdir(kat, zor, +document.getElementById('adet').value, document.getElementById('anlamli').checked);
  });
  bagla('sifirla', () => { gorulen.clear(); gorulenYaz(); document.getElementById('sifirla').textContent = 'Görülen kartları sıfırla (0)'; });
  bagla('basla', () => {
    A.kisi = sayi(); A.kat = [...t.querySelectorAll('[name=kat]:checked')].map(e => e.value);
    A.zor = secili('zor').map(Number);
    if (!A.kat.length) return kurulum('En az bir kategori seç.');
    if (A.mod === 'paket' && !A.zor.length) return kurulum('En az bir zorluk düzeyi seç.');
    if (!toplam(A.kat, A.zor)) return kurulum('Bu kategori ve zorluk seçiminde hiç kart yok.');
    if (A.kisi < A.takim * 2) return kurulum(`${A.takim} takım için en az ${A.takim * 2} kişi gerekir (her takımda bir anlatan, bir tahmin eden).`);
    sakla('tabu-ayar', A); takimKur();
  });
}

function yazdir(kat, zor, adet, anlamli) {
  let l = A.mod === 'sayi' ? sayiDestesi(kat, new Set()) : karistir(havuzSec(kat, zor));
  if (adet && A.mod === 'paket') l = l.slice(0, adet);
  let y = document.getElementById('baski');
  if (!y) { y = document.createElement('div'); y.id = 'baski'; document.body.appendChild(y); }
  let html = '';
  for (let i = 0; i < l.length; i += 9) html += `<section>${l.slice(i, i + 9).map(c => `<article><header><img src="${AMBLEM}" alt=""><span><b>${esc(OKULADI)}</b>Dilimizin Zenginlikleri · TABU</span></header><small>${esc(c.k)} · ${yildiz(c.z)}</small><h4>${esc(c.h)}</h4><ul>${c.y.map(x => `<li>${esc(x)}</li>`).join('')}</ul>${anlamli ? `<p>${esc(c.a)}</p>` : ''}</article>`).join('')}</section>`;
  const nasil = document.querySelector('.nasil details');
  if (document.getElementById('kurallisayfa').checked && nasil) {
    const govde = nasil.cloneNode(true); govde.querySelector('summary').remove();
    html = `<section class="kural"><header><img src="${AMBLEM}" alt=""><span><b>${esc(OKULADI)}</b>Dilimizin Zenginlikleri · TABU</span></header><h3>Nasıl oynanır?</h3>${govde.innerHTML}</section>` + html;
  }
  y.innerHTML = html;
  const resimler = [...y.querySelectorAll('img')];
  Promise.all(resimler.map(r => r.decode().catch(() => {}))).then(() => window.print());
}

function takimKur() {
  const kisiler = karistir(Array.from({ length: A.kisi }, (_, i) => (isimler[i] || '').trim() || 'Oyuncu ' + (i + 1)));
  O = { takimlar: Array.from({ length: A.takim }, (_, i) => ({ ad: TAKIM[i], puan: 0, uye: kisiler.filter((_, j) => j % A.takim === i) })), tur: 0, deste: [], not: '' };
  const n = toplam(A.kat, A.zor);
  ciz(`<h2>Takımlar</h2>${suslu}${n < 20 ? `<div class="uyari" role="alert">Seçimde yalnız ${n} kart var; kartlar çabuk tekrar eder.</div>` : ''}<div class="takimlar">${O.takimlar.map((k, i) => `<div class="takim" style="--t:${RENK[i]}"><b>${k.ad} Takımı</b>${k.uye.map(esc).join('<br>')}</div>`).join('')}</div>
  <button type="button" class="ana" id="tamam">Oyuna başla</button><div class="iki"><button type="button" id="yeniden">🔀 Yeniden dağıt</button><button type="button" id="geri">← Ayarlar</button></div>`, false);
  bagla('tamam', devret); bagla('yeniden', takimKur); bagla('geri', () => kurulum());
}

const sira = () => { const i = O.tur % O.takimlar.length, k = O.takimlar[i]; return { i, k, kim: k.uye[Math.floor(O.tur / O.takimlar.length) % k.uye.length] }; };
const skorlar = isaret => `<div class="takimlar">${O.takimlar.map((k, i) => `<div class="takim${i === isaret ? ' siradaki' : ''}" style="--t:${RENK[i]}"><b>${k.ad}</b><strong>${k.puan}</strong></div>`).join('')}</div>`;
const tahtaTuru = () => A.bitis === 'tur' ? `Tur ${Math.floor(O.tur / O.takimlar.length) + 1}${Math.floor(O.tur / O.takimlar.length) < A.tur ? ' / ' + A.tur : ' (uzatma)'}` : `Tur ${Math.floor(O.tur / O.takimlar.length) + 1} · hedef ${A.puan} puan`;

function devret() {
  const { i, k, kim } = sira();
  ciz(`<p>${tahtaTuru()}</p>${O.not ? `<div class="uyari">${esc(O.not)}</div>` : ''}
  <div class="renkli" style="--t:${RENK[i]}"><p>${k.ad} Takımı · anlatan</p><div class="isim">${esc(kim)}</div></div>
  <h2>Telefonu ${esc(kim)} adlı oyuncuya ver</h2>
  <p>Akıllı tahtada: ${esc(kim)} tahtanın karşısına geçsin, tahmin edecekler arkasını dönsün. Bir rakip oyuncu yasak kelimeleri denetlesin.</p>
  <button type="button" class="ana" id="hazir">Hazırım, süreyi başlat</button>${skorlar(i)}<button type="button" id="cik">Oyundan çık</button>`, true);
  bagla('hazir', turBaslat); bagla('cik', cik);
}

function cek() {
  if (!O.deste.length && A.mod === 'sayi') {
    // aynı oranda yeni deste; bu turda çıkanlar (yeterince kart varsa) yeniden gelmez
    O.deste = sayiDestesi(A.kat, new Set(O.log.map(x => x.c.h)));
    if (!O.deste.length) O.deste = sayiDestesi(A.kat, new Set());
  }
  if (!O.deste.length) {
    const havuz = havuzSec(A.kat, A.zor);
    let kalan = havuz.filter(c => !gorulen.has(c.h));
    if (!kalan.length) { // hepsi görüldü: bu turda çıkanlar dışında yeniden karıştır
      const turda = new Set(O.log.map(x => x.c.h));
      havuz.forEach(c => { if (!turda.has(c.h)) gorulen.delete(c.h); });
      kalan = havuz.filter(c => !turda.has(c.h));
      if (!kalan.length) kalan = havuz; // tek turda bütün kartlar çıktıysa
      O.not = 'Seçimdeki bütün kartlar görüldü; kartlar yeniden karıştırıldı.';
    }
    O.deste = karistir(kalan);
  }
  const c = O.deste.pop();
  if (c) { gorulen.add(c.h); gorulenYaz(); }
  return c;
}

function turBaslat() {
  O.log = []; O.not = ''; O.kalan = A.sure * 1000;
  O.kart = cek();
  try { ses = ses || new (window.AudioContext || window.webkitAudioContext)(); ses.resume(); } catch (e) {}
  try { navigator.wakeLock && navigator.wakeLock.request('screen').then(x => kilit = x).catch(() => {}); } catch (e) {}
  oyunEkrani(); yurut();
}
function bip(f, s) { try { const o = ses.createOscillator(), g = ses.createGain(); o.frequency.value = f; g.gain.value = .12; o.connect(g); g.connect(ses.destination); o.start(); o.stop(ses.currentTime + s); } catch (e) {} }
function durdur() { clearInterval(saat); saat = null; }
function yurut() {
  durdur(); O.bitisAni = Date.now() + O.kalan; let son = Math.ceil(O.kalan / 1000);
  saat = setInterval(() => {
    O.kalan = Math.max(0, O.bitisAni - Date.now());
    const sn = Math.ceil(O.kalan / 1000);
    if (sn !== son) { son = sn; if (sn > 0 && sn <= 5) bip(660, .1); }
    sureYaz();
    if (!O.kalan) { bip(220, .7); turBitir(); }
  }, 100);
}
function sureYaz() {
  const e = document.getElementById('sure'); if (!e) return;
  const sn = Math.ceil(O.kalan / 1000); e.textContent = sn; e.classList.toggle('az', sn <= 10);
  document.getElementById('cubuk').style.width = (O.kalan / (A.sure * 10)) + '%';
}
const turPuani = () => O.log.reduce((n, x) => n + (x.s === 'd' ? 1 : x.s === 'y' ? -A.ceza : 0), 0);

function oyunEkrani(anlamAcik) {
  const { k, kim } = sira(), c = O.kart, pas = O.log.filter(x => x.s === 'p').length, kalanPas = A.pas < 0 ? -1 : A.pas - pas;
  ciz(`<div class="ustu"><span>${k.ad}<br>${esc(kim)}</span><div class="sure" id="sure" role="timer"></div><span>Bu tur: ${turPuani()}<br>Toplam: ${k.puan + turPuani()}</span></div>
  <div class="cubuk"><i id="cubuk"></i></div>
  <div class="kart"><small>${esc(c.k)} · <span class="duzey">${yildiz(c.z)}</span></small><div class="hedef">${esc(c.h)}</div><ul aria-label="Yasak kelimeler">${c.y.map(y => `<li>${esc(y)}</li>`).join('')}</ul>
  <details${anlamAcik ? ' open' : ''}><summary>💡 Anlamı</summary><p>${esc(c.a)}</p></details></div>
  <div class="uc"><button type="button" class="y" data-s="y">✖<br>Tabu</button><button type="button" class="p" data-s="p"${kalanPas === 0 ? ' disabled' : ''}>↷ Pas<br>${kalanPas < 0 ? '∞' : kalanPas}</button><button type="button" class="d" data-s="d">✔<br>Doğru</button></div>
  <div class="iki"><button type="button" id="geri"${O.log.length ? '' : ' disabled'}>↩ Geri al</button><button type="button" id="dur">⏸ Duraklat</button></div>`, true);
  sureYaz();
  const acildi = Date.now(); // çift dokunma ikinci kartı da geçmesin
  t.querySelectorAll('[data-s]').forEach(b => b.onclick = () => {
    if (Date.now() - acildi < 350 && O.log.length) return;
    if (Date.now() >= O.bitisAni) return turBitir();
    O.log.push({ c: O.kart, s: b.dataset.s }); O.kart = cek(); oyunEkrani();
  });
  bagla('geri', () => {
    if (!O.log.length) return;
    gorulen.delete(O.kart.h); gorulenYaz(); O.deste.push(O.kart);
    O.kart = O.log.pop().c; oyunEkrani();
  });
  bagla('dur', duraklat);
}
function duraklat() {
  if (!saat) return;
  O.kalan = Math.max(0, O.bitisAni - Date.now()); durdur();
  ciz(`<h2>Oyun duraklatıldı</h2><p>Kalan süre: ${Math.ceil(O.kalan / 1000)} saniye. Kart gizlendi.</p><button type="button" class="ana" id="devam">▶ Devam et</button><button type="button" id="bitir">Turu şimdi bitir</button><button type="button" id="cik">Oyundan çık</button>`, true);
  bagla('devam', () => { oyunEkrani(); yurut(); }); bagla('bitir', turBitir); bagla('cik', cik);
}
document.addEventListener('visibilitychange', () => { if (document.hidden) duraklat(); });
function cik() { if (confirm('Oyun silinecek. Çıkılsın mı?')) kurulum(); }
window.addEventListener('beforeunload', e => { if (O) { e.preventDefault(); e.returnValue = ''; } });

function turBitir() {
  durdur();
  try { kilit && kilit.release(); kilit = null; } catch (e) {}
  if (O.kart) { O.log.push({ c: O.kart, s: 'x' }); O.kart = null; } // yarım kalan kart: sayılmaz, istenirse düzeltilir
  ozet();
}
const AD = { d: 'Doğru', y: 'Tabu', p: 'Pas', x: 'Sayılmadı' };
function ozet() {
  const { k, kim } = sira(), y = window.scrollY;
  ciz(`<h2>Tur bitti</h2><p>${esc(kim)} · ${k.ad} Takımı</p><div class="isim" id="turpuan">${turPuani() > 0 ? '+' : ''}${turPuani()} puan</div>
  <p>Bilinen: ${O.log.filter(x => x.s === 'd').length}. Yanlış basıldıysa sağdaki düğmeye dokunup düzelt.</p>
  <div class="liste">${O.log.map((x, i) => `<div class="satir"><div><b>${esc(x.c.h)}</b><span>${esc(x.c.a)}</span></div><button type="button" class="${x.s}" data-i="${i}">${AD[x.s]}</button></div>`).join('')}</div>
  <button type="button" class="ana" id="devam">Puanı kaydet ve devam et</button>`, true);
  window.scrollTo(0, y);
  t.querySelectorAll('[data-i]').forEach(b => b.onclick = () => { const x = O.log[b.dataset.i]; x.s = { d: 'y', y: 'p', p: 'x', x: 'd' }[x.s]; ozet(); });
  bagla('devam', () => {
    k.puan += turPuani(); O.tur++; O.log = [];
    const n = O.takimlar.length;
    if (O.tur % n === 0) { // herkes eşit sayıda oynadı
      const enCok = Math.max(...O.takimlar.map(x => x.puan));
      if (A.bitis === 'tur' ? O.tur / n >= A.tur : enCok >= A.puan) {
        if (O.takimlar.filter(x => x.puan === enCok).length === 1) return kazanan();
        O.not = 'Beraberlik! Bir uzatma turu daha oynanıyor.';
      }
    }
    devret();
  });
  window.scrollTo(0, y);
}
function kazanan() {
  const sirali = O.takimlar.map((k, i) => ({ ...k, i })).sort((a, b) => b.puan - a.puan), k = sirali[0];
  ciz(`<svg viewBox="0 0 120 100" style="width:min(60%,220px);align-self:center" aria-hidden="true"><path d="M35 12h50v22a25 25 0 0 1-50 0z" fill="#F2B134"/><path d="M35 18H18q0 24 22 26M85 18h17q0 24-22 26" fill="none" stroke="#F2B134" stroke-width="6"/><path d="M54 58h12v18H54zM38 76h44v12H38z" fill="#E8A93B"/><path d="M60 19l4 9 10 1-8 6 3 10-9-6-9 6 3-10-8-6 10-1z" fill="#F7F3E8"/></svg>
  <h1>Kazanan: ${k.ad} Takımı</h1><p>${k.uye.map(esc).join(', ')}</p>${suslu}
  <div class="takimlar">${sirali.map((x, n) => `<div class="takim" style="--t:${RENK[x.i]}"><b>${n + 1}. ${x.ad}</b><strong>${x.puan}</strong>${x.uye.map(esc).join(', ')}</div>`).join('')}</div>
  <button type="button" class="ana" id="tekrar">Aynı oyuncularla yeniden</button><button type="button" id="yeni">Yeni oyun ayarla</button>`, true);
  O = null;
  const uyeler = sirali.flatMap(x => x.uye);
  bagla('tekrar', () => { isimler = uyeler.map(x => /^Oyuncu \d+$/.test(x) ? '' : x); takimKur(); });
  bagla('yeni', () => kurulum());
}
kurulum();
</script>
<?php alt(); ?>
