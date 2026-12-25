<?php
// Duyuru TV ekranı: kaydırma yok, onaylı kelimeler tek tek döner. İnternetsiz tek dosya yalnız yönetim panelinden indirilir.
require_once __DIR__.'/ortak.php';
$l = karistir(array_values(array_filter(oku(), fn($r) => $r['onay'])));
$v = array_map(fn($r) => ['k'=>$r['kelime'],'a'=>$r['anlam'],'kim'=>$r['ad'].' '.mb_substr($r['soyad'],0,1).'.','s'=>$r['sinif'],'al'=>alanadi($r['alan'])], $l);
$indir = defined('TV_INDIR'); // yonetim.php, oturum doğrulandıktan sonra tanımlar
if ($indir) header('Content-Disposition: attachment; filename="sozluk-tv.html"');
header('Content-Type: text/html; charset=utf-8');
?><!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?= $indir ? '' : '<meta http-equiv="refresh" content="900">' ?><title>Dijital Mesleki Sözlük · TV</title>
<style>
<?php foreach (['alegreya'=>['A',[[800,'normal'],[400,'italic']]],'source-sans-3'=>['S',[[400,'normal']]]] as $ad=>[$f,$c]) foreach ($c as [$w,$st]) foreach (['latin'=>'U+0000-00FF,U+0131,U+2000-206F','latin-ext'=>'U+0100-0130,U+0132-02FF,U+1E00-1EFF'] as $s=>$u) {
  $d = __DIR__."/font/$ad-$s-$w-$st.woff2";
  if (is_file($d)) echo "@font-face{font-family:$f;font-weight:$w;font-style:$st;src:url(data:font/woff2;base64,".base64_encode(file_get_contents($d)).") format('woff2');unicode-range:$u}\n";
} ?>
*{box-sizing:border-box;margin:0}#suz{font:inherit;font-size:min(1.6vw,2.9vh);color:#F7F3E8;background:#102B4C;border:1px solid #ffffff44;border-radius:99px;padding:1vh 1.4vw;align-self:center}html,body{width:100%;height:100%;overflow:hidden}
body{--r:#F2B134;background:#081A30;color:#F7F3E8;font-family:S,system-ui,sans-serif;display:flex;flex-direction:column;gap:2.2vh;padding:2.5vh 3vw}
header{display:flex;justify-content:space-between;align-items:center;gap:2vw}
h1{font:800 min(3.4vw,6vh)/1.1 A,serif;color:#F2B134}header p{font-size:min(1.4vw,2.5vh);opacity:.75;text-align:right}
#sahne{flex:1;min-height:0;position:relative;overflow:hidden;border-radius:3vh;padding:3vh 3vw;background:radial-gradient(circle at 85% 20%,color-mix(in srgb,var(--r) 30%,transparent),transparent 60%),#102B4C;border:1px solid #ffffff1f;box-shadow:0 2vh 5vh #0007;display:flex;flex-direction:column;justify-content:center;transition:background .6s}
#m{transition:opacity .6s,transform .6s}#m.git{opacity:0;transform:translateY(3vh)}
#sh{position:absolute;right:2vw;bottom:-12vh;font:800 60vh/1 A,serif;color:var(--r);opacity:.12}
#sk{font:800 min(7vw,12vh)/1.05 A,serif;color:var(--r);overflow-wrap:anywhere;position:relative}
#sa{font:italic 400 min(2.9vw,5.2vh)/1.3 A,serif;max-width:74vw;margin:1.5vh 0 2.5vh;overflow-wrap:anywhere;position:relative}
.kim{display:flex;align-items:center;gap:1vw;position:relative}.kim b{display:grid;place-items:center;width:6.5vh;height:6.5vh;flex:none;border-radius:50%;background:var(--r);color:#081A30;font:800 3.2vh A,serif}
#sn{font-size:min(2vw,3.4vh)}.kim small{display:block;opacity:.7;font-size:min(1.3vw,2.3vh)}
#kartlar{height:25vh;display:grid;grid-template-columns:repeat(4,1fr);gap:1.4vw}
.kart{--r:#F2B134;background:#F7F3E8;color:#14233A;border-top:1.1vh solid var(--r);border-radius:2.2vh;padding:1.8vh 1.2vw;overflow:hidden;box-shadow:0 1.5vh 3vh #0006;animation:gel .7s both}
.kart h2{font:800 min(2.2vw,3.9vh)/1.1 A,serif;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.kart p{font:italic 400 min(1.35vw,2.4vh)/1.35 A,serif;margin:1vh 0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.kart small{font-size:min(1.1vw,1.9vh);opacity:.65}@keyframes gel{from{opacity:0;transform:translateY(3vh)}}
footer{display:flex;align-items:center;gap:2vw;font-size:2.2vh;opacity:.8}#cizgi{flex:1;height:.7vh;border-radius:9px;background:#ffffff1f;overflow:hidden}#cizgi i{display:block;height:100%;background:var(--r);transform-origin:left;animation:dol 10s linear}
@keyframes dol{from{transform:scaleX(0)}}
</style></head><body>
<header><h1><?= $indir ? 'Dijital Mesleki Sözlük' : '<a href="vitrin.php" style="color:inherit;text-decoration:none">Dijital Mesleki Sözlük</a>' ?></h1><?= alansecimi() ?><p><?= h(OKUL) ?><br>Dilimizin Zenginlikleri</p></header>
<?= bilgi() ?>
<main id="sahne"><div id="sh"></div><div id="m"><div id="sk"></div><p id="sa"></p><div class="kim"><b id="sb"></b><div><span id="sn"></span><small id="ss"></small></div></div></div></main>
<div id="kartlar"></div>
<footer><span id="say"></span><div id="cizgi"><i></i></div><span><?= $indir ? 'Güncelleme: '.date('d.m.Y') : 'Sürüm '.SURUM ?></span></footer>
<script>
const V=<?= json_encode($v, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) ?>,R=['#F2B134','#2EC4B6','#FF6B57','#9B8CFF','#6BCB77','#4EA8FF'];
const $=id=>document.getElementById(id);let i=0,F=V,zaman;
// Okuma süresi anlamın uzunluğuna göre: en az 8, en çok 30 saniye
const sure=r=>Math.min(30000,Math.max(8000,3000+(r?r.a.length:0)*90));
// Her açılışta slayt kaldığı yerin bir sonrasından başlar
function bas(){if(!F.length)return 0;let s=null;try{s=localStorage.getItem('son')}catch(e){}return s===null?Math.floor(Math.random()*F.length):(+s+1||0)%F.length}
function sakla(){try{if(F.length)localStorage.setItem('son',i%F.length)}catch(e){}}
function goster(){const r=F[i]||{k:'Sözlük',a:$('suz').value?'Bu alanda henüz kelime yok.':'İlk kelime bekleniyor.',kim:'',s:'',al:''},H=x=>x.charAt(0).toLocaleUpperCase('tr');
document.body.style.setProperty('--r',R[i%R.length]);$('sk').textContent=r.k;$('sa').textContent=r.a;$('sh').textContent=H(r.k);$('sb').textContent=H(r.kim);$('sb').hidden=!r.kim;
$('sn').textContent=r.kim;$('ss').textContent=r.s&&r.s+' · '+r.al;$('say').textContent=F.length?(i+1)+' / '+F.length:'';
// sığmayan uzun anlamda yazı küçülür
const a=$('sa'),o=$('sahne');a.style.fontSize='';for(let n=0;n<20&&o.scrollHeight>o.clientHeight&&$('m').offsetHeight>o.clientHeight*.94;n++)a.style.fontSize=parseFloat(getComputedStyle(a).fontSize)*.94+'px';
// altta sıradaki dört kelime
$('kartlar').replaceChildren(...F.map((_,n)=>n).slice(0,Math.min(4,F.length-1)).map(n=>{const j=(i+n+1)%F.length,x=F[j],k=document.createElement('article');k.className='kart';k.style.setProperty('--r',R[j%R.length]);
for(const [t,m] of [['h2',x.k],['p',x.a],['small',x.kim+' · '+x.s]]){const e=document.createElement(t);e.textContent=m;k.append(e)}return k}));
const c=$('cizgi').firstChild;c.style.animation='none';c.offsetWidth;c.style.animation='';c.style.animationDuration=sure(F[i])+'ms'}
function sonraki(){$('m').classList.add('git');zaman=setTimeout(()=>{i=(i+1)%F.length;goster();$('m').classList.remove('git');kur()},600)}
function kur(){sakla();clearTimeout(zaman);if(F.length>1)zaman=setTimeout(sonraki,sure(F[i])-600)}
function suz(){const a=$('suz').value;F=a?V.filter(r=>r.al===a):V;i=bas();$('m').classList.remove('git');goster();kur();try{localStorage.setItem('alan',a)}catch(e){}}
// seçilen alan hatırlanır; liste boş kalırsa Tümü
try{$('suz').value=localStorage.getItem('alan')||''}catch(e){}if($('suz').selectedIndex<0)$('suz').value='';
$('suz').onchange=()=>{suz();$('suz').blur()};suz();
// Tıklayınca veya bir tuşa basınca tam ekran
const tam=e=>e.target.closest('#suz,a')||document.fullscreenElement||document.documentElement.requestFullscreen();addEventListener('click',tam);addEventListener('keydown',tam);
</script></body></html>
