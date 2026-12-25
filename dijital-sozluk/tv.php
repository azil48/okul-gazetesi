<?php
// Duyuru TV ekranı: kaydırma yok, onaylı kelimeler tek tek döner. ?indir=1 internetsiz çalışan tek dosya verir.
require __DIR__.'/ortak.php';
$l = array_values(array_filter(oku(), fn($r) => $r['onay']));
$v = array_map(fn($r) => ['k'=>$r['kelime'],'a'=>$r['anlam'],'kim'=>$r['ad'].' '.mb_substr($r['soyad'],0,1).'.','s'=>$r['sinif'],'al'=>$r['alan']], $l);
$indir = isset($_GET['indir']);
if ($indir) header('Content-Disposition: attachment; filename="sozluk-tv.html"');
header('Content-Type: text/html; charset=utf-8');
?><!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?= $indir ? '' : '<meta http-equiv="refresh" content="900">' ?><title>Dijital Mesleki Sözlük · TV</title>
<style>
<?php foreach (['alegreya'=>['A',[[800,'normal'],[400,'italic']]],'source-sans-3'=>['S',[[400,'normal']]]] as $ad=>[$f,$c]) foreach ($c as [$w,$st]) foreach (['latin'=>'U+0000-00FF,U+0131,U+2000-206F','latin-ext'=>'U+0100-0130,U+0132-02FF,U+1E00-1EFF'] as $s=>$u) {
  $d = __DIR__."/font/$ad-$s-$w-$st.woff2";
  if (is_file($d)) echo "@font-face{font-family:$f;font-weight:$w;font-style:$st;src:url(data:font/woff2;base64,".base64_encode(file_get_contents($d)).") format('woff2');unicode-range:$u}\n";
} ?>
*{box-sizing:border-box;margin:0}html,body{width:100%;height:100%;overflow:hidden}
body{--r:#F2B134;background:radial-gradient(circle at 85% 25%,color-mix(in srgb,var(--r) 28%,transparent),transparent 55%),#081A30;color:#F7F3E8;font-family:S,system-ui,sans-serif;display:flex;flex-direction:column;padding:3vh 4vw;transition:background .6s}
header{display:flex;justify-content:space-between;align-items:baseline;gap:2vw;border-bottom:1px solid #ffffff2a;padding-bottom:2vh}
h1{font:800 min(3.4vw,6vh)/1.1 A,serif;color:#F2B134}header p{font-size:min(1.6vw,2.9vh);opacity:.75;text-align:right}
main{flex:1;min-height:0;display:flex;flex-direction:column;justify-content:center;position:relative;transition:opacity .6s,transform .6s}main.git{opacity:0;transform:translateY(3vh)}
#sh{position:absolute;right:0;top:50%;transform:translateY(-50%);font:800 70vh/1 A,serif;color:var(--r);opacity:.12}
#sk{font:800 min(9vw,17vh)/1.05 A,serif;color:var(--r);overflow-wrap:anywhere;position:relative}
#sa{font:italic 400 min(3.6vw,6.4vh)/1.3 A,serif;max-width:78vw;margin:3vh 0 5vh;overflow-wrap:anywhere;position:relative}
.kim{display:flex;align-items:center;gap:1.2vw;position:relative}.kim b{display:grid;place-items:center;width:8vh;height:8vh;border-radius:50%;background:var(--r);color:#081A30;font:800 4vh A,serif}
#sn{font-size:min(2.4vw,4.2vh)}.kim small{display:block;opacity:.7;font-size:min(1.6vw,2.9vh)}
footer{display:flex;align-items:center;gap:2vw;font-size:2.4vh;opacity:.8}#cizgi{flex:1;height:.8vh;border-radius:9px;background:#ffffff1f;overflow:hidden}#cizgi i{display:block;height:100%;background:var(--r);transform-origin:left;animation:dol 10s linear}
@keyframes dol{from{transform:scaleX(0)}}
</style></head><body>
<header><h1>Dijital Mesleki Sözlük</h1><p><?= h(OKUL) ?><br>Dilimizin Zenginlikleri</p></header>
<main id="m"><div id="sh"></div><div id="sk"></div><p id="sa"></p><div class="kim"><b id="sb"></b><div><span id="sn"></span><small id="ss"></small></div></div></main>
<footer><span id="say"></span><div id="cizgi"><i></i></div><span><?= $indir ? 'Güncelleme: '.date('d.m.Y') : 'Sürüm '.SURUM ?></span></footer>
<script>
const V=<?= json_encode($v, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) ?>,R=['#F2B134','#2EC4B6','#FF6B57','#9B8CFF','#6BCB77','#4EA8FF'];
const $=id=>document.getElementById(id);let i=0;
function goster(){const r=V[i]||{k:'Sözlük',a:'İlk kelime bekleniyor.',kim:'',s:'',al:''},H=x=>x.charAt(0).toLocaleUpperCase('tr');
document.body.style.setProperty('--r',R[i%R.length]);$('sk').textContent=r.k;$('sa').textContent=r.a;$('sh').textContent=H(r.k);$('sb').textContent=H(r.kim);$('sb').hidden=!r.kim;
$('sn').textContent=r.kim;$('ss').textContent=r.s&&r.s+' · '+r.al;$('say').textContent=V.length?(i+1)+' / '+V.length:'';
const c=$('cizgi').firstChild;c.style.animation='none';c.offsetWidth;c.style.animation=''}
goster();if(V.length>1)setInterval(()=>{$('m').classList.add('git');setTimeout(()=>{i=(i+1)%V.length;goster();$('m').classList.remove('git')},600)},10000);
// Tıklayınca veya bir tuşa basınca tam ekran
const tam=()=>document.fullscreenElement||document.documentElement.requestFullscreen();addEventListener('click',tam);addEventListener('keydown',tam);
</script></body></html>
