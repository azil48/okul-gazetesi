<?php
require __DIR__.'/ortak.php';
$l = array_reverse(array_values(array_filter(oku(), fn($r) => $r['onay'])));
$v = array_map(fn($r) => ['k'=>$r['kelime'],'a'=>$r['anlam'],'kim'=>$r['ad'].' '.mb_substr($r['soyad'],0,1).'.','s'=>$r['sinif'],'al'=>alanadi($r['alan'])], $l);
$renk = ['#F2B134','#2EC4B6','#FF6B57','#9B8CFF','#6BCB77','#4EA8FF'];
function yuz($f,$w,$st) { foreach (['latin'=>'U+0000-00FF,U+0131,U+2000-206F','latin-ext'=>'U+0100-0130,U+0132-02FF,U+1E00-1EFF'] as $s=>$u) echo "@font-face{font-family:'".($f==='alegreya'?'A':'S')."';font-weight:$w;font-style:$st;font-display:swap;src:url(font/$f-$s-$w-$st.woff2) format('woff2');unicode-range:$u}"; }
?><!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta http-equiv="refresh" content="600"><title>Dijital Mesleki Sözlük Dizini</title>
<style><?php yuz('alegreya',800,'normal'); yuz('alegreya',400,'italic'); yuz('source-sans-3',400,'normal'); ?>
*{box-sizing:border-box;margin:0}body{background:#081A30;color:#F7F3E8;font-family:S,system-ui,sans-serif;min-height:100vh;overflow-x:hidden}
header{text-align:center;padding:30px 58px 8px}h1{font-family:A,serif;font-size:clamp(32px,6vw,72px);background:linear-gradient(90deg,#F2B134,#FFE3A3,#F2B134);background-size:200% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:isik 6s linear infinite}
@keyframes isik{to{background-position:-200% 0}}header p{letter-spacing:.04em;opacity:.8}
nav{margin-top:14px}nav a,nav button{display:inline-block;margin:4px;padding:8px 18px;border:1px solid #ffffff33;border-radius:99px;color:#F7F3E8;background:none;font:inherit;text-decoration:none;cursor:pointer}
main{max-width:1280px;margin:auto;padding:16px}
#sahne[hidden]{display:none}
#sahne{--r:#F2B134;position:relative;overflow:hidden;border-radius:28px;padding:clamp(26px,5vw,60px);min-height:340px;display:flex;flex-direction:column;justify-content:center;background:radial-gradient(circle at 85% 20%,color-mix(in srgb,var(--r) 30%,transparent),transparent 60%),#102B4C;border:1px solid #ffffff1f;box-shadow:0 30px 60px #0007;transition:background .6s}
#sahne i{position:absolute;right:3%;bottom:-18%;font:800 clamp(200px,34vw,430px)/1 A,serif;color:var(--r);opacity:.13;font-style:normal}
#ic{position:relative;transition:opacity .45s,transform .45s}#ic.git{opacity:0;transform:translateY(18px)}
#sk{font:800 clamp(46px,9vw,118px)/1.05 A,serif;color:var(--r);overflow-wrap:anywhere}#sa{font:italic 400 clamp(21px,3vw,36px)/1.35 A,serif;max-width:30ch;margin:14px 0 24px;overflow-wrap:anywhere}
.kim{display:flex;align-items:center;gap:12px}.kim b{display:grid;place-items:center;width:46px;height:46px;flex:none;border-radius:50%;background:var(--r);color:#081A30;font:800 22px A,serif}.kim small{display:block;opacity:.7;font-size:14px}
#duvar{columns:4 270px;column-gap:18px;margin-top:28px}
.kart{--r:#F2B134;break-inside:avoid;margin-bottom:18px;padding:22px;border-radius:20px;background:#F7F3E8;color:#14233A;border-top:9px solid var(--r);box-shadow:0 14px 30px #0006;animation:gel .7s both;transition:transform .25s}
.kart:hover{transform:translateY(-6px) rotate(-1deg)}@keyframes gel{from{opacity:0;transform:translateY(30px)}}
.kart h2{font:800 34px/1.1 A,serif;overflow-wrap:anywhere}.kart p{font:italic 400 19px/1.4 A,serif;margin:8px 0 18px;overflow-wrap:anywhere}
.kart[hidden]{display:none}#suz{font:inherit;color:#F7F3E8;background:#102B4C;border:1px solid #ffffff33;border-radius:99px;padding:8px 14px;margin:4px;max-width:100%}
.sekme{display:none}
header{padding:14px 58px 0}h1{font-size:clamp(21px,5.6vw,56px)}header p{font-size:14px}nav{margin-top:8px}nav a,nav button{margin:3px;padding:6px 16px}#suz{padding:6px 12px;margin:3px}
.bilgi{padding:0 16px 40px;opacity:.85}
main{padding:10px 16px}#sahne{min-height:0;padding:clamp(20px,4vw,44px)}#sk{font-size:clamp(36px,7vw,92px)}#sa{font-size:clamp(19px,2.4vw,30px);margin:8px 0 14px}
.enler{margin-bottom:12px}.enler>h2{display:none}.enler section{padding:6px 14px;border-radius:16px}.enler h3{font-size:15px;margin:4px 0}.enler li{padding:3px 0;font-size:15px}
.enler li::before{width:24px;height:24px;font-size:13px}.enler li:nth-child(-n+3)::before{font-size:19px}.enler b{font-size:17px}.enler small{font-size:12px}
@media(max-width:699px){header{padding:14px 48px 0}header p{display:none}nav{display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin:10px -40px 0;padding:0 4px}nav a,#suz{margin:0}nav a{padding:6px 14px;font-size:15px}#suz{order:1;width:100%;max-width:340px}nav button{display:none}
.sekme{display:flex;gap:6px;margin-bottom:6px}.sekme button{flex:1;padding:6px;border:1px solid #ffffff33;border-radius:99px;background:none;color:#F7F3E8;font:inherit;font-size:15px}.sekme button[aria-pressed=true]{background:#F2B134;border-color:#F2B134;color:#081A30;font-weight:700}
.enler h3{display:none}.enler .liste{display:block}.enler section+section{display:none}.enler.sinif section{display:none}.enler.sinif section+section{display:block}}
#sayfa{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:6px;margin:14px 0 46px}#sayfa[hidden]{display:none}
#sayfa button{min-width:42px;height:44px;padding:0 10px;border:1px solid #ffffff33;border-radius:14px;background:#102B4C;color:#F7F3E8;font:inherit;font-size:18px;cursor:pointer}#sayfa button:hover{border-color:#F2B134}
#sayfa button[aria-current]{background:#F2B134;border-color:#F2B134;color:#081A30;font-weight:700}#sayfa button:disabled{opacity:.35;cursor:default}#duvar{scroll-margin-top:16px}
.enler{margin-bottom:24px}.enler>h2{font:800 clamp(28px,4vw,42px) A,serif;color:#F2B134;text-align:center;margin-bottom:12px}
.enler .liste{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(280px,100%),1fr));gap:16px}
.enler section{background:#102B4C;border:1px solid #ffffff1f;border-radius:20px;padding:16px 18px}.enler h3{font-size:17px;margin-bottom:6px}
.enler ol{list-style:none;padding:0;counter-reset:s}.enler li{counter-increment:s;display:flex;align-items:center;gap:10px;padding:7px 0;border-top:1px solid #ffffff14}
.enler li::before{content:counter(s);display:grid;place-items:center;width:28px;height:28px;flex:none;border-radius:50%;background:#ffffff1a;font-weight:700}.enler li:nth-child(-n+3)::before{background:none;font-size:24px}.enler li:nth-child(1)::before{content:"🏆"}.enler li:nth-child(2)::before{content:"🥈"}.enler li:nth-child(3)::before{content:"⭐"}
.enler span{flex:1;min-width:0;overflow-wrap:anywhere}.enler small{opacity:.65;margin-left:8px}.enler b{color:#F2B134;font-size:20px;white-space:nowrap}
.bos{text-align:center;padding:40px}@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style></head><body>
<?= yetkili() ?><header><h1><a href="vitrin.php" style="color:inherit;text-decoration:none">Dijital Mesleki Sözlük Dizini</a></h1><p><?= h(OKUL) ?> · Dilimizin Zenginlikleri</p><nav><?= alansecimi() ?><a href="index.php">Kelime ekle</a><a href="dizin.php">Dizin</a><a href="tv.php">TV ekranı</a><button onclick="document.documentElement.requestFullscreen()">Tam ekran</button></nav></header>
<main>
<?php if (!$v) echo '<p class="bos">Vitrin ilk kelimeyi bekliyor.</p>'; else { ?>
<section class="enler" aria-label="Zirve"><div class="sekme"><button type="button" aria-pressed="true">🏆 Kişiler</button><button type="button" aria-pressed="false">🏆 Sınıflar</button></div><div class="liste"><?php foreach (enler($l) as $baslik=>$liste) { echo '<section><h3>'.h($baslik).'</h3><ol>'; foreach ($liste as $x) echo '<li><span>'.h($x['ad']).($x['alt']!==''?'<small>'.h($x['alt']).'</small>':'').'</span><b>'.$x['n'].'</b></li>'; echo '</ol></section>'; } ?></div></section>
<p class="bos" id="yok" hidden>Bu alanda henüz kelime yok.</p>
<section id="sahne"><i id="sh"></i><div id="ic"><div id="sk"></div><p id="sa"></p><div class="kim"><b id="sb"></b><div><span id="sn"></span><small id="ss"></small></div></div></div></section>
<div id="duvar"><?php foreach ($v as $i=>$r) echo '<article class="kart" data-al="'.h(alanadi($r['al'])).'" style="--r:'.$renk[$i%6].';animation-delay:'.(min($i,16)*.07).'s"><h2>'.h($r['k']).'</h2><p>'.h($r['a']).'</p><div class="kim"><b>'.h(ilk($r['kim'])).'</b><div>'.h($r['kim']).'<small>'.h($r['s'].' · '.$r['al']).'</small></div></div></article>'; ?></div>
<nav id="sayfa" aria-label="Sayfalar" hidden></nav>
<script>
const V=<?= json_encode($v, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) ?>,R=<?= json_encode($renk) ?>,ADET=16; // bir sayfadaki en fazla kelime
const $=id=>document.getElementById(id);
document.querySelectorAll(".sekme button").forEach((b,j,L)=>b.onclick=()=>{document.querySelector(".enler").classList.toggle("sinif",j===1);L.forEach(x=>x.setAttribute("aria-pressed",x===b))});let i=0,F=V,S=Math.max(1,parseInt(location.hash.slice(2))||1);
function goster(){if(!F.length)return;const r=F[i%F.length],h=r.k.charAt(0).toLocaleUpperCase("tr");$("sahne").style.setProperty("--r",R[i%R.length]);
$("sk").textContent=r.k;$("sa").textContent=r.a;$("sh").textContent=h;$("sb").textContent=r.kim.charAt(0).toLocaleUpperCase("tr");$("sn").textContent=r.kim;$("ss").textContent=r.s+" · "+r.al}
function sayfala(){const a=$("suz").value,K=[...document.querySelectorAll(".kart")].filter(k=>!a||k.dataset.al===a),n=Math.ceil(K.length/ADET);S=Math.min(S,Math.max(n,1));
document.querySelectorAll(".kart").forEach(k=>k.hidden=true);K.slice((S-1)*ADET,S*ADET).forEach((k,j)=>{k.hidden=false;k.style.animationDelay=j*.05+"s"});
const N=$("sayfa");N.hidden=n<2;N.textContent="";const d=(y,h,e)=>{const b=document.createElement("button");b.type="button";b.textContent=y;b.setAttribute("aria-label",e);b.disabled=h<1||h>n;if(y===h)b.toggleAttribute("aria-current",h===S);b.onclick=()=>{S=h;history.replaceState(null,"","#s"+S);sayfala();$("duvar").scrollIntoView({behavior:matchMedia("(prefers-reduced-motion:reduce)").matches?"auto":"smooth"})};N.append(b)};
d("‹",S-1,"Önceki sayfa");let o=0;for(let x=1;x<=n;x++)if(x===1||x===n||Math.abs(x-S)<2||n<8){if(x-o>1)N.append("…");d(x,x,x+". sayfa");o=x}d("›",S+1,"Sonraki sayfa")}
// Büyük kutu en uzun kelimeye göre sabitlenir; kelime değişince altındaki kartlar kaymaz
function sabitle(){if(!F.length||$("sahne").hidden)return;const e=i;$("sahne").style.minHeight="";let m=0;for(i=0;i<F.length;i++){goster();m=Math.max(m,$("sahne").offsetHeight)}i=e;goster();$("sahne").style.minHeight=m+"px"}
function suz(){const a=$("suz").value;F=a?V.filter(r=>r.al===a):V;i=0;goster();$("sahne").hidden=$("duvar").hidden=!F.length;$("yok").hidden=!!F.length;
sayfala();sabitle()}
$("suz").onchange=()=>{S=1;history.replaceState(null,"",location.pathname);suz()};suz();document.fonts.ready.then(sabitle);let G=innerWidth;addEventListener("resize",()=>{if(innerWidth!==G){G=innerWidth;sabitle()}});setInterval(()=>{if(F.length<2)return;$("ic").classList.add("git");setTimeout(()=>{i++;goster();$("ic").classList.remove("git")},500)},7000);
</script>
<?php } ?>
</main><footer class="bilgi"><?= bilgi() ?></footer><?= surum() ?></body></html>
