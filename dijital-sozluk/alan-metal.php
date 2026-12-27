<?php /* Metal Teknolojileri alanına özel 8 oyun. oyun.php tarafından sayfaya eklenir; EKSTRA["Metal"] doldurulur. */ ?>
<script>
(()=>{
const stil=document.createElement("style");
stil.textContent=`
.mt-n{font-weight:800;color:var(--r);text-align:center;min-height:22px;overflow-wrap:anywhere}
.mt-tezgah{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:6px;background:linear-gradient(#a3262b,#6e1519);padding:8px;border-radius:14px;border:3px solid #c9d1dc}
.mt-cek{min-height:84px;min-width:0;padding:5px 7px;border-radius:6px;border:1px solid #11151b;background:linear-gradient(#eef2f6,#9aa6b5 55%,#c3ccd8);color:#1c2430;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;font-size:12px;line-height:1.25;overflow-wrap:anywhere;font-weight:600}
.mt-cek i{display:block;width:62%;height:9px;border-radius:5px;background:#3b4452;box-shadow:0 2px 0 #fff8}
.mt-cek.acik{background:#fff8e6;border:3px solid var(--r);animation:mtcek .25s}
.mt-cek.acik.terim{font-size:15px;font-weight:800}
.mt-cek.tamam{background:#c9f3d6;border:3px solid #1f9d55;opacity:.85}
.mt-salla{animation:mtsalla .35s 2}
@keyframes mtcek{from{transform:scale(.9) translateY(-5px)}}
@keyframes mtsalla{25%{transform:translateX(-7px)}75%{transform:translateX(7px)}}
.mt-bant{position:relative;overflow:hidden;border-radius:14px;padding:14px 8px 34px;background:#232a35;min-height:290px;display:flex;align-items:center}
.mt-bant:after{content:"";position:absolute;left:0;right:0;bottom:0;height:22px;background:repeating-linear-gradient(90deg,#111 0 16px,#4b5563 16px 22px);border-top:3px solid #9aa6b5;animation:mtbant .6s linear infinite}
@keyframes mtbant{to{background-position:22px 0}}
.mt-parca{position:relative;width:100%;max-width:420px;margin:auto;touch-action:none;user-select:none;cursor:grab;color:#141b25;border-radius:12px;padding:24px 16px;text-align:center;background:radial-gradient(circle at 13px 13px,#47505e 0 5px,#0000 6px),radial-gradient(circle at calc(100% - 13px) 13px,#47505e 0 5px,#0000 6px),radial-gradient(circle at 13px calc(100% - 13px),#47505e 0 5px,#0000 6px),radial-gradient(circle at calc(100% - 13px) calc(100% - 13px),#47505e 0 5px,#0000 6px),linear-gradient(135deg,#f1f4f8,#aab5c3 60%,#d9e0e9);overflow-wrap:anywhere}
.mt-parca b{display:block;font-size:22px;border-bottom:2px dashed #47505e;padding-bottom:8px;margin-bottom:8px}
.mt-parca span{display:block;line-height:1.4;font-size:15px}
.mt-parca em{position:absolute;left:50%;top:40%;transform:translate(-50%,-50%) rotate(-12deg);font:900 28px system-ui;border:5px solid;border-radius:10px;padding:2px 12px;background:#fffd;white-space:nowrap}
.mt-sure{height:10px;border-radius:6px;background:#ffffff22;overflow:hidden}.mt-sure i{display:block;height:100%;width:100%;background:var(--r)}
.mt-levha{display:flex;flex-wrap:wrap;justify-content:center;gap:10px 16px;padding:18px 6px;border-radius:12px;background:repeating-linear-gradient(115deg,#7d8a9c 0 3px,#8b98a9 3px 7px);border:4px solid #4a5464;min-height:80px;align-items:center}
.mt-soz{display:flex;flex-wrap:wrap;justify-content:center;gap:3px}
.mt-levha button{padding:0;border-radius:50%;background:#1b212b;border:2px solid #dbe2ea;box-shadow:inset 0 3px 6px #000;font-weight:900;line-height:1}
.mt-levha button.dolu{background:radial-gradient(circle at 35% 30%,#fff,#c9a27a 40%,#8b5a2b);color:#1b120a;box-shadow:0 2px 3px #0008;animation:mtvur .2s}
@keyframes mtvur{from{transform:scale(1.5)}}
.mt-percin{display:flex;flex-wrap:wrap;justify-content:center;gap:7px;min-height:52px}
.mt-percin button{width:46px;height:46px;padding:0;border-radius:50%;font-size:20px;font-weight:900;color:#10151d;border:3px solid #5a6675;background:radial-gradient(circle at 35% 30%,#fff,#b9c4d2 45%,#77839a)}
.mt-percin button:disabled{opacity:.12}
.mt-uc{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}.mt-uc button{padding:10px 4px;font-size:13px;line-height:1.2;min-width:0}
.mt-maden{display:grid;grid-template-columns:repeat(9,minmax(0,1fr));gap:2px;padding:6px;background:#2a1c12;border-radius:12px;border:4px solid #7a5130;touch-action:none;user-select:none;max-width:420px;width:100%;margin:auto}
.mt-maden div{aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:6px;background:#5b4636;font-weight:800;font-size:clamp(14px,4.6vw,19px);cursor:pointer}
.mt-maden div.sec{background:#ff9a4d;color:#111}.mt-maden div.altin{background:linear-gradient(135deg,#ffe58a,#d9a11c);color:#3b2600}.mt-maden div.fener{box-shadow:0 0 0 3px #fff27a inset;background:#8a6a2a}
.mt-ipuc{list-style:none;padding:0;display:flex;flex-direction:column;gap:4px}.mt-ipuc li{background:#ffffff14;border-radius:8px;padding:7px 9px;font-size:13px;line-height:1.35;overflow-wrap:anywhere}.mt-ipuc li.ok{background:#1f9d5566}
.mt-yon{display:grid;grid-template-columns:repeat(3,72px);gap:5px;justify-content:center}.mt-yon button{height:46px;padding:0}
.mt-sik{display:flex;flex-direction:column;gap:6px}.mt-sik button{width:100%;min-height:46px;padding:9px;overflow-wrap:anywhere}
`;
document.head.append(stil);

/* ortak yardımcılar */
function oturum(bitir){const n=nesil,o={bitti:false,
 canli:()=>n==nesil&&!o.bitti,
 sonra(ms,f){setTimeout(()=>o.canli()&&f(),ms)},
 her(ms,f){const t=()=>o.sonra(ms,()=>{f();t()});t()},
 bit(p,ms=900){if(!o.canli())return;o.bitti=true;document.onkeydown=null;setTimeout(()=>n==nesil&&bitir(Math.max(0,Math.min(50000,Math.round(p)))),ms)},
 cik(){dugme($("cik"),()=>{o.bitti=true;document.onkeydown=null;menu()})}};return o}
// K içinde aynı terim adı bir kez; önce henüz çıkmamış olanlar.
function havuz(f){const g=new Set(gorulen()),ad=new Set(),l=K.filter(c=>{if(ad.has(c[0])||(f&&!f(c)))return false;ad.add(c[0]);return true});
 return kar(l.filter(c=>!g.has(c[0]))).concat(kar(l.filter(c=>g.has(c[0]))))}
const YEDEK=[["Örs","Üzerinde metalin dövülerek şekillendirildiği ağır çelik kütledir."],["Eğe","Metal yüzeyleri talaş kaldırarak düzelten dişli el aletidir."],["Somun","Cıvataya takılan içi dişli bağlantı elemanıdır."],["Kumpas","İç, dış ve derinlik ölçülerini hassas biçimde ölçen alettir."],["Mengene","İşlenecek parçayı sıkıca tutan bağlama aletidir."],["Kaynak","Metal parçaları ısı veya basınçla eriterek birleştirme işlemidir."],["Matkap","Dönen kesici uçla delik açmaya yarayan alettir."],["Döküm","Erimiş metalin kalıba dökülerek şekillendirilmesidir."]];
const harfler=s=>Array.from(buyuk(s).replace(/\s/g,""));
// Yalnız harf ve boşluktan oluşan kısa terimler; yeterli değilse yerleşik atölye terimleriyle tamamlanır.
function kisalar(enCok,adet){const uygun=c=>{const s=c[0].trim(),u=harfler(s).length;return /^[\p{L} ]+$/u.test(s)&&u>=3&&u<=enCok};
 const l=havuz(uygun).slice(0,adet);if(l.length<Math.min(adet,4))for(const y of kar(YEDEK))if(l.length<adet&&uygun(y)&&!l.some(x=>x[0]===y[0]))l.push(y);return l}
const kalpler=c=>"❤️".repeat(Math.max(0,c))||"💔";
function tuval(c){const r=devicePixelRatio||1,W=c.clientWidth,H=c.clientHeight;if(c.width!==Math.round(W*r)||c.height!==Math.round(H*r)){c.width=Math.round(W*r);c.height=Math.round(H*r)}const g=c.getContext("2d");g.setTransform(r,0,0,r,0,0);return{g,W,H}}
function dongu(o,f){let onceki=null;const t=z=>{if(!o.canli())return;const dt=Math.max(0,Math.min(.05,(z-(onceki??z))/1000));onceki=z;f(dt,z);requestAnimationFrame(t)};requestAnimationFrame(t)}
function gecis(g,u,v){const q=g.createLinearGradient(0,0,0,100);q.addColorStop(0,u);q.addColorStop(1,v);g.fillStyle=q;g.fillRect(0,0,100,100)}
function disli(g,x,y,r,f,ic){g.fillStyle=f;g.beginPath();for(let i=0;i<32;i++){const q=i*Math.PI/16,u=i%4<2?r:r*.76;g.lineTo(x+Math.cos(q)*u,y+Math.sin(q)*u)}g.closePath();g.fill();daire(g,x,y,r*.33,ic)}
function yazi(g,s,x,y,boy,f,en){g.fillStyle=f;g.font=`900 ${boy}px system-ui`;g.textAlign="center";g.textBaseline="middle";g.fillText(s,x,y,en);g.textBaseline="alphabetic";g.textAlign="left"}

/* 1 · Hafıza: Takım Dolabı */
const o1={ad:"Takım Dolabı",acik:"Takım dolabının çekmecelerini aç, soldaki terimleri sağdaki anlamlarıyla eşleştir.",
kapak(g){gecis(g,"#1c2b4a","#0d1526");kutu(g,14,14,72,76,6,"#d7343c");kutu(g,10,10,80,9,4,"#e9eef4");
 for(const y of[25,67]){kutu(g,20,y,60,17,3,"#a8242c");kutu(g,36,y+6,28,5,2,"#e9eef4")}
 kutu(g,8,42,84,23,4,"#f4f6f9");cizgi(g,[[24,54],[68,54]],"#64748b",7);daire(g,22,54,8,"#64748b");daire(g,17,54,4,"#f4f6f9");daire(g,72,54,8,"#64748b");daire(g,72,54,4,"#f4f6f9");daire(g,22,93,5,"#111");daire(g,78,93,5,"#111")},
oyna(bitir){const o=oturum(bitir),TUR=2;let tur=0,puan=0,sure,sec,bulunan,kilit,adet;
 function kur(){const l=havuz().slice(0,5);adet=l.length;l.forEach(c=>isaretle(c[0]));sure=100;sec=[null,null];bulunan=0;kilit=false;
  ekran(`<div class="ust">${cikis()}<span>Dolap ${tur+1}/${TUR}</span><span>⭐ <span id="p">${puan}</span></span><span>⏱ <span id="s">${sure}</span></span></div><p class="soluk">Bir terim çekmecesi (sol), bir anlam çekmecesi (sağ) aç.</p><div class="mt-tezgah" id="d"></div>`);o.cik();
  const sol=kar(l.map((c,i)=>({i,y:0,s:c[0]}))),sag=kar(l.map((c,i)=>({i,y:1,s:ipucu(c,85)})));
  for(let r=0;r<adet;r++)for(const k of[sol[r],sag[r]]){const b=document.createElement("button");b.className="mt-cek";const kapa=()=>{b.className="mt-cek";b.innerHTML=`<i></i><span>${k.y?"ANLAM":"TERİM"}</span>`};kapa();
   b.onclick=()=>{if(!o.canli()||kilit||b.classList.contains("tamam")||sec[k.y]?.b===b)return;if(sec[k.y])sec[k.y].kapa();b.className="mt-cek acik"+(k.y?"":" terim");b.textContent=k.s;sec[k.y]={b,k,kapa};
    const[a,c]=sec;if(!a||!c)return;
    if(a.k.i===c.k.i){for(const x of sec)x.b.className="mt-cek tamam";sec=[null,null];puan+=300;$("p").textContent=puan;
     if(++bulunan==adet){puan+=sure*10;$("p").textContent=puan;kilit=true;++tur<TUR?o.sonra(1100,kur):o.bit(puan,1100)}}
    else{kilit=true;puan=Math.max(0,puan-30);$("p").textContent=puan;for(const x of sec)x.b.classList.add("mt-salla");o.sonra(1400,()=>{sec.forEach(x=>x.kapa());sec=[null,null];kilit=false})}};
   $("d").append(b)}}
 kur();o.her(1000,()=>{if(bulunan==adet)return;$("s").textContent=--sure;if(sure<=0)o.bit(puan,300)})}};

/* 2 · Doğru mu Yanlış mı: Kalite Kontrol */
const o2={ad:"Kalite Kontrol",acik:"Banttan gelen parçanın etiketi doğruysa sağa (Sağlam), yanlışsa sola (Hurda) kaydır.",
kapak(g){gecis(g,"#fff3c4","#f6c445");for(let x=-20;x<100;x+=20){g.fillStyle="#1b1b1b";g.beginPath();g.moveTo(x,0);g.lineTo(x+10,0);g.lineTo(x+22,12);g.lineTo(x+12,12);g.fill()}
 kutu(g,0,70,100,16,3,"#374151");for(let x=10;x<100;x+=20)daire(g,x,86,8,"#1f2937");disli(g,50,48,22,"#64748b","#fff3c4");
 daire(g,17,32,14,"#dc2626");cizgi(g,[[11,26],[23,38]],"#fff",4);cizgi(g,[[23,26],[11,38]],"#fff",4);daire(g,83,32,14,"#16a34a");cizgi(g,[[76,32],[81,38],[90,26]],"#fff",4)},
oyna(bitir){const o=oturum(bitir),cek=deste(),TOPLAM=20;let i=0,can=3,puan=0,seri=0,dogru,cv,kalan,tam,bekle=true,bx=null,dx=0;
 ekran(`<div class="ust">${cikis()}<span id="c"></span><span id="s"></span><span id="p"></span></div><div class="mt-sure"><i id="z"></i></div><div class="mt-bant"><div class="mt-parca" id="k"></div></div><div class="iki"><button class="y" id="yan">◀ ✖ Hurda (Yanlış)</button><button class="d" id="dog">Sağlam (Doğru) ✔ ▶</button></div>`);o.cik();
 const k=$("k");
 const yaz=()=>{$("c").textContent=kalpler(can);$("s").textContent=`Parça ${i}/${TOPLAM}`;$("p").textContent="⭐ "+puan};
 function sor(){i++;cv=cek();dogru=Math.random()<.5;let a=cv;if(!dogru){const d=K.filter(x=>x[0]!==cv[0]&&x[1]!==cv[1]);if(d.length)a=d[Math.random()*d.length|0];else dogru=true}
  tam=kalan=Math.max(4.5,11-i*.33);bekle=false;$("z").style.width="100%";k.style.transition="none";k.style.transform="translateX(110%)";k.innerHTML=`<b>${esc(cv[0])}</b><span>${esc(ipucu(a,140))}</span>`;k.offsetWidth;k.style.transition="transform .3s";k.style.transform="";yaz()}
 function karar(c){if(bekle||!o.canli())return;bekle=true;bx=null;const ok=c===dogru;
  if(ok){seri++;puan+=150+Math.round(kalan/tam*100)+Math.min(seri,10)*10}else{seri=0;can--}
  if(!ok)k.querySelector("span").textContent=(dogru?"Bu etiket doğruydu: ":"Doğrusu: ")+ipucu(cv,120);
  k.insertAdjacentHTML("beforeend",`<em style="color:${ok?"#15803d":"#b91c1c"};${ok?"":"top:18%"}">${ok?"✔ İSABET":c===null?"SÜRE BİTTİ":"✖ HATA"}</em>`);
  k.style.transition="transform .25s";k.style.transform="";yaz();
  o.sonra(ok?700:2400,()=>{k.style.transform=`translateX(${c?130:-130}%) rotate(${c?9:-9}deg)`;o.sonra(260,()=>can>0&&i<TOPLAM?sor():o.bit(puan,200))})}
 dugme($("dog"),()=>karar(true));dugme($("yan"),()=>karar(false));
 document.onkeydown=e=>{if(!o.canli())return;if(e.key=="ArrowRight")karar(true);if(e.key=="ArrowLeft")karar(false)};
 k.onpointerdown=e=>{if(bekle||!o.canli())return;bx=e.clientX;dx=0;k.setPointerCapture(e.pointerId);k.style.transition="none"};
 k.onpointermove=e=>{if(bx===null||bekle)return;dx=e.clientX-bx;k.style.transform=`translateX(${dx}px) rotate(${dx/22}deg)`};
 k.onpointerup=k.onpointercancel=()=>{if(bx===null||bekle)return;bx=null;if(Math.abs(dx)>70)karar(dx>0);else{k.style.transition="transform .2s";k.style.transform=""}};
 sor();o.her(100,()=>{if(bekle)return;kalan-=.1;$("z").style.width=Math.max(0,kalan/tam*100)+"%";if(kalan<=0)karar(null)})}};

/* 3 · Harf Dizme: Perçinleme */
const o3={ad:"Perçinleme",acik:"Harfli perçinleri levhadaki deliklere sırayla çakıp terimi kur.",
kapak(g){gecis(g,"#3b82c4","#123a63");kutu(g,6,40,88,34,4,"#b9c4d2");cizgi(g,[[9,45],[91,45]],"#ffffff99",2);
 ["P","İ","M"].forEach((h,i)=>{const x=24+i*26,y=i==2?28:58;if(i==2){daire(g,x,58,10,"#1f2937");cizgi(g,[[x,42],[x,48]],"#fff",2)}daire(g,x,y,11,"#8b5a2b");daire(g,x-2,y-2,8,"#e8b47c");yazi(g,h,x,y+1,13,"#2a1606")});
 cizgi(g,[[60,6],[78,22]],"#7a4a22",6);g.save();g.translate(64,10);g.rotate(-.8);kutu(g,-12,-6,24,12,3,"#1f2937");g.restore()},
oyna(bitir){const o=oturum(bitir),l=kisalar(14,8);let i=-1,can=3,puan=0,cv,hedef,dolu,sure,kilit=true,btn;
 ekran(`<div class="ust">${cikis()}<span id="c"></span><span id="s"></span><span>⏱ <span id="t"></span></span><span id="p"></span></div><div class="soru" id="q"></div><div class="mt-levha" id="lv"></div><div class="mt-n" id="b"></div><div class="mt-percin" id="h"></div><div class="mt-uc"><button id="sil">⌫ Sök</button><button id="ip">🔦 Bir harf (−50)</button><button id="gec">↷ Geç (−1 ❤️)</button></div>`);o.cik();
 const yaz=()=>{$("c").textContent=kalpler(can);$("p").textContent="⭐ "+puan;$("s").textContent=`${i+1}/${l.length}`};
 function sor(){cv=l[++i];isaretle(cv[0]);hedef=harfler(cv[0].trim());dolu=[];sure=45;kilit=false;$("t").textContent=sure;$("b").textContent="";$("q").textContent=ipucu(cv,140);
  const sozler=cv[0].trim().split(/\s+/),uzun=Math.max(...sozler.map(s=>Array.from(s).length)),boy=Math.max(16,Math.min(34,Math.floor((Math.min(innerWidth,620)-48-uzun*3)/uzun)));
  $("lv").innerHTML="";let no=0;for(const s of sozler){const d=document.createElement("div");d.className="mt-soz";for(let j=0;j<Array.from(s).length;j++){const b=document.createElement("button"),x=no++;b.style.cssText=`width:${boy}px;height:${boy}px;font-size:${Math.max(11,boy*.55)}px`;b.onclick=()=>{if(!kilit&&x<dolu.length){dolu.length=x;ciz()}};d.append(b)}$("lv").append(d)}
  const kr=kar(hedef.map((h,j)=>j));if(kr.map(j=>hedef[j]).join("")===hedef.join(""))kr.reverse();
  $("h").innerHTML="";btn=kr.map(j=>{const b=document.createElement("button");b.textContent=hedef[j];b.onclick=()=>koy(b);$("h").append(b);return b});ciz();yaz()}
 function ciz(){m.querySelectorAll("#lv button").forEach((b,j)=>{const d=dolu[j];b.textContent=d?d.textContent:"";b.className=d?"dolu":""});btn.forEach(b=>b.disabled=dolu.includes(b))}
 function koy(b){if(kilit||!o.canli()||dolu.includes(b))return;dolu.push(b);ciz();if(dolu.length<hedef.length)return;kilit=true;
  if(dolu.map(x=>x.textContent).join("")===hedef.join("")){puan+=200+sure*5;$("b").textContent="🔨 Sağlam perçinlendi!";yaz();o.sonra(1100,ileri)}
  else{can--;$("b").textContent="Perçinler tutmadı!";$("lv").classList.add("mt-salla");yaz();o.sonra(800,()=>{$("lv").classList.remove("mt-salla");if(can<=0)return goster();dolu=[];kilit=false;$("b").textContent="";ciz()})}}
 function goster(){kilit=true;$("b").textContent="Doğrusu: "+buyuk(cv[0]);o.sonra(1600,ileri)}
 function ileri(){can>0&&i<l.length-1?sor():o.bit(puan,200)}
 dugme($("sil"),()=>{if(!kilit&&dolu.length){dolu.pop();ciz()}});
 dugme($("ip"),()=>{if(kilit)return;let j=0;while(j<dolu.length&&dolu[j].textContent===hedef[j])j++;dolu.length=j;ciz();puan=Math.max(0,puan-50);yaz();const b=btn.find(x=>!dolu.includes(x)&&x.textContent===hedef[j]);b&&koy(b)});
 dugme($("gec"),()=>{if(kilit)return;can--;yaz();goster()});
 sor();o.her(1000,()=>{if(kilit)return;$("t").textContent=--sure;if(sure<=0){can--;yaz();goster()}})}};

/* 4 · Kelime Avı: Maden Ocağı */
const o4={ad:"Maden Ocağı",acik:"İpuçlarını oku, harf kayalarının arasındaki terim damarlarını kazıp çıkar.",
kapak(g){gecis(g,"#8a5a34","#2a1a0f");g.fillStyle="#0b0603";g.beginPath();g.moveTo(8,100);g.lineTo(8,40);g.quadraticCurveTo(50,-6,92,40);g.lineTo(92,100);g.fill();
 for(const x of[13,87])cizgi(g,[[x,96],[x,30]],"#8a5a32",7);cizgi(g,[[10,30],[90,30]],"#c98d55",8);daire(g,50,42,9,"#ffe27a");cizgi(g,[[50,33],[50,37]],"#aaa",3);
 for(const[x,y,r]of[[36,63,9],[50,57,11],[65,63,9]])daire(g,x,y,r,"#f2b705");daire(g,47,54,3,"#fff3b0");g.fillStyle="#7c8798";g.beginPath();g.moveTo(22,64);g.lineTo(78,64);g.lineTo(70,84);g.lineTo(30,84);g.fill();daire(g,36,87,6,"#d1d5db");daire(g,64,87,6,"#d1d5db");cizgi(g,[[6,95],[94,95]],"#9ca3af",3)},
oyna(bitir){const o=oturum(bitir),SUT=9,SAT=10,izgara=Array(SUT*SAT).fill(""),kelimeler=[];let puan=0,sure=180,ilk=null,bas0=null,surukle=false;
 for(const c of kisalar(9,30)){if(kelimeler.length>=6)break;const h=harfler(c[0].trim());if(kelimeler.some(w=>w.s===h.join("")))continue;
  for(let d=0;d<250;d++){const[ax,ay]=[[1,0],[0,1],[1,1],[1,-1]][Math.random()*4|0],x=Math.random()*SUT|0,y=Math.random()*SAT|0,yer=h.map((_,j)=>[x+ax*j,y+ay*j]);
   if(!yer.every(([p,q],j)=>p>=0&&p<SUT&&q>=0&&q<SAT&&(!izgara[q*SUT+p]||izgara[q*SUT+p]===h[j])))continue;
   const ix=yer.map(([p,q])=>q*SUT+p);ix.forEach((k,j)=>izgara[k]=h[j]);kelimeler.push({c,s:h.join(""),ix,ok:false});isaretle(c[0]);break}}
 const abc=Array.from("AAAABCÇDEEEFGĞHIİİİJKKLLMMNNOÖPRRSŞTTUÜVYZ");
 for(let k=0;k<izgara.length;k++)if(!izgara[k])izgara[k]=abc[Math.random()*abc.length|0];
 ekran(`<div class="ust">${cikis()}<span id="n"></span><span>⏱ <span id="t">${sure}</span></span><span id="p"></span></div><p class="soluk">İlk ve son harfe dokun ya da parmağını sürükle.</p><div class="mt-maden" id="g"></div><button id="fn">🏮 Fener: bir ilk harfi göster (−60)</button><ul class="mt-ipuc" id="l"></ul>`);o.cik();
 const G=$("g"),kare=izgara.map((h,k)=>{const d=document.createElement("div");d.textContent=h;d.dataset.k=k;G.append(d);return d});
 function yaz(){const b=kelimeler.filter(w=>w.ok).length;$("n").textContent=`⛏ ${b}/${kelimeler.length}`;$("p").textContent="⭐ "+puan;
  $("l").innerHTML=kelimeler.map(w=>`<li class="${w.ok?"ok":""}">${w.ok?`✔ <b>${esc(w.c[0])}</b>`:`${esc(ipucu(w.c,90))} <b>(${w.s.length} harf)</b>`}</li>`).join("")}
 const hat=(a,b)=>{const x=a%SUT,y=a/SUT|0,dx=b%SUT-x,dy=(b/SUT|0)-y,u=Math.max(Math.abs(dx),Math.abs(dy));if(dx&&dy&&Math.abs(dx)!=Math.abs(dy))return[a];return[...Array(u+1)].map((_,j)=>(y+Math.sign(dy)*j)*SUT+x+Math.sign(dx)*j)};
 const boya=l=>kare.forEach((d,k)=>d.classList.toggle("sec",l.includes(k)));
 function dene(a,b){if(!o.canli())return;const h=hat(a,b),s=h.map(k=>izgara[k]).join(""),t=[...s].reverse().join(""),w=kelimeler.find(w=>!w.ok&&(w.s===s||w.s===t));boya([]);if(!w)return;
  w.ok=true;h.forEach(k=>kare[k].classList.add("altin"));puan+=300+w.s.length*20;
  if(kelimeler.every(w=>w.ok)){puan+=sure*8;yaz();o.bit(puan,1400)}else yaz()}
 const hangi=e=>{const d=document.elementFromPoint(e.clientX,e.clientY);return d&&d.parentNode===G?+d.dataset.k:null};
 G.onpointerdown=e=>{const k=hangi(e);if(k===null||!o.canli())return;e.preventDefault();G.setPointerCapture(e.pointerId);surukle=true;bas0=k;boya(ilk===null?[k]:hat(ilk,k))};
 G.onpointermove=e=>{if(!surukle)return;const k=hangi(e);if(k!==null)boya(hat(bas0,k))};
 G.onpointerup=e=>{if(!surukle)return;surukle=false;const k=hangi(e);if(k===null){boya([]);ilk=null;return}
  if(k!==bas0){ilk=null;dene(bas0,k)}else if(ilk===null){ilk=k;boya([k])}else{const a=ilk;ilk=null;a===k?boya([]):dene(a,k)}};
 G.onpointercancel=()=>{surukle=false;ilk=null;boya([])};
 dugme($("fn"),()=>{if(!o.canli())return;const w=kar(kelimeler.filter(w=>!w.ok))[0];if(!w)return;puan=Math.max(0,puan-60);yaz();const d=kare[w.ix[0]];d.classList.add("fener");o.sonra(2500,()=>d.classList.remove("fener"))});
 yaz();o.her(1000,()=>{if(kelimeler.every(w=>w.ok))return;$("t").textContent=--sure;if(sure<=0){kelimeler.forEach(w=>!w.ok&&w.ix.forEach(k=>kare[k].classList.add("fener")));o.bit(puan,2000)}})}};

/* 5 · Yılan: Zincir Ustası */
function bakla(g,x,y,r,yatay){g.strokeStyle="#cfd8e3";g.lineWidth=r*.42;g.beginPath();g.ellipse(x,y,yatay?r:r*.55,yatay?r*.55:r,0,0,7);g.stroke()}
function somun(g,x,y,r,f){g.fillStyle=f;g.beginPath();for(let i=0;i<6;i++)g.lineTo(x+Math.cos(i*Math.PI/3)*r,y+Math.sin(i*Math.PI/3)*r);g.closePath();g.fill()}
const o5={ad:"Zincir Ustası",acik:"Zinciri yönlendir, terimin harfli somunlarını sırayla topla; her harfte bir bakla eklenir.",
kapak(g){gecis(g,"#0f9488","#042f2e");for(let i=10;i<100;i+=16){cizgi(g,[[i,0],[i,100]],"#ffffff1a",1);cizgi(g,[[0,i],[100,i]],"#ffffff1a",1)}
 [[14,84,0],[14,68,0],[14,52,1],[30,52,1],[46,52,1],[46,68,0],[60,70,1]].forEach(([x,y,h])=>bakla(g,x,y,10,h));daire(g,76,70,12,"#ff9a4d");daire(g,80,65,3,"#111");daire(g,80,75,3,"#111");
 somun(g,70,26,18,"#facc15");yazi(g,"A",70,27,18,"#3b2600")},
oyna(bitir){const o=oturum(bitir),l=kisalar(10,6),SUT=11,SAT=12;let i=-1,can=3,puan=0,cv,hedef,no,yil,yon,sira,taslar=[],sure=240,basla,bekle=0,mesaj="",mesajSure=0;
 ekran(`<div class="ust">${cikis()}<span id="c"></span><span id="s"></span><span>⏱ <span id="t">${sure}</span></span><span id="p"></span></div><div class="soru" id="q" style="min-height:62px;font-size:14px"></div><div class="mt-n" id="w" style="letter-spacing:2px;font-size:19px"></div><canvas id="c5" style="aspect-ratio:${SUT}/${SAT};touch-action:none;max-width:400px;margin:auto"></canvas><div class="mt-yon"><span></span><button id="yu" aria-label="Yukarı">▲</button><span></span><button id="yl" aria-label="Sola">◀</button><button id="yd" aria-label="Aşağı">▼</button><button id="yr" aria-label="Sağa">▶</button></div>`);o.cik();
 const c=$("c5");
 const yaz=()=>{$("c").textContent=kalpler(can);$("s").textContent=`${i+1}/${l.length}`;$("p").textContent="⭐ "+puan;$("w").textContent=hedef.map((h,j)=>j<no?h:"▢").join("")};
 const sifirla=()=>{yil=[[3,6],[2,6],[1,6]];yon=[1,0];sira=[];basla=false;bekle=3};
 function yerlestir(){const dolu=[...yil],bos=()=>{for(let d=0;d<300;d++){const p=[Math.random()*SUT|0,Math.random()*SAT|0];if(Math.abs(p[0]-yil[0][0])+Math.abs(p[1]-yil[0][1])>3&&p[1]!==yil[0][1]&&!dolu.some(q=>q[0]==p[0]&&q[1]==p[1])){dolu.push(p);return p}}return null};
  const harf=[hedef[no],...kar(Array.from("ABCÇDEFGĞHIİKLMNOÖPRSŞTUÜVYZ").filter(h=>h!==hedef[no])).slice(0,3)];
  taslar=harf.map(h=>{const p=bos();return p&&{x:p[0],y:p[1],h}}).filter(Boolean)}
 function yeni(){cv=l[++i];isaretle(cv[0]);hedef=harfler(cv[0].trim());no=0;$("q").textContent=ipucu(cv,110);sifirla();yerlestir();yaz()}
 function cevir(x,y){if(!o.canli())return;const s=sira.at(-1)||yon;basla=true;bekle=0;if(s[0]===-x&&s[1]===-y)return;if(sira.length<3&&!(s[0]===x&&s[1]===y))sira.push([x,y])}
 function kayip(soz){can--;mesaj=soz;mesajSure=1.4;yaz();if(can<=0)o.bit(puan,1000)}
 function adim(){if(sira.length)yon=sira.shift();const bas=[(yil[0][0]+yon[0]+SUT)%SUT,(yil[0][1]+yon[1]+SAT)%SAT];
  if(yil.slice(0,-1).some(p=>p[0]==bas[0]&&p[1]==bas[1])){kayip("Zincir dolandı!");if(o.canli()){sifirla();yerlestir()}return}
  yil.unshift(bas);const t=taslar.find(t=>t.x==bas[0]&&t.y==bas[1]);
  if(!t){yil.pop();return}
  if(t.h!==hedef[no]){yil.pop();kayip("Sıradaki harf bu değil!");if(o.canli())yerlestir();return}
  no++;puan+=40;yaz();
  if(no<hedef.length){yerlestir();return}
  puan+=300;mesaj="✔ "+buyuk(cv[0]);mesajSure=1.8;yaz();if(i<l.length-1)yeni();else{taslar=[];o.bit(puan+sure*5,1200)}}
 dugme($("yu"),()=>cevir(0,-1));dugme($("yd"),()=>cevir(0,1));dugme($("yl"),()=>cevir(-1,0));dugme($("yr"),()=>cevir(1,0));
 document.onkeydown=e=>{if(!o.canli())return;const d={ArrowUp:[0,-1],ArrowDown:[0,1],ArrowLeft:[-1,0],ArrowRight:[1,0]}[e.key];if(d){e.preventDefault();cevir(...d)}};
 let bx=null,by;c.onpointerdown=e=>{bx=e.clientX;by=e.clientY;c.setPointerCapture(e.pointerId)};
 c.onpointermove=e=>{if(bx===null)return;const dx=e.clientX-bx,dy=e.clientY-by;if(Math.max(Math.abs(dx),Math.abs(dy))<24)return;Math.abs(dx)>Math.abs(dy)?cevir(Math.sign(dx),0):cevir(0,Math.sign(dy));bx=e.clientX;by=e.clientY};
 c.onpointerup=c.onpointercancel=()=>bx=null;
 let birikim=0;
 function ciz(){const{g,W,H}=tuval(c),b=W/SUT;g.fillStyle="#123b3a";g.fillRect(0,0,W,H);for(let x=0;x<SUT;x++)for(let y=0;y<SAT;y++)if((x+y)%2){g.fillStyle="#ffffff0a";g.fillRect(x*b,y*b,b,b)}
  yil.forEach(([x,y],j)=>{if(!j)return;bakla(g,(x+.5)*b,(y+.5)*b,b*.48,yil[j-1][1]===y)});
  const[hx,hy]=yil[0],px=(hx+.5)*b,py=(hy+.5)*b;daire(g,px,py,b*.46,"#ff9a4d");for(const s of[-1,1])daire(g,px+yon[0]*b*.16-yon[1]*s*b*.18,py+yon[1]*b*.16+yon[0]*s*b*.18,b*.09,"#111");
  for(const t of taslar){somun(g,(t.x+.5)*b,(t.y+.5)*b,b*.52,"#facc15");yazi(g,t.h,(t.x+.5)*b,(t.y+.5)*b+1,b*.55,"#2a1a00")}
  if(mesajSure>0){g.fillStyle="#000a";g.fillRect(0,H/2-22,W,44);yazi(g,mesaj,W/2,H/2,17,"#fff",W-12)}
  else if(!basla){g.fillStyle="#000a";g.fillRect(0,H-34,W,34);yazi(g,"Bir yön seç ya da kaydır",W/2,H-17,14,"#fff",W-12)}}
 yeni();ciz();
 dongu(o,dt=>{mesajSure-=dt;if(bekle>0){bekle-=dt;if(bekle<=0)basla=true}else{birikim+=dt;const hiz=Math.max(.25,.38-i*.022);if(birikim>=hiz){birikim=0;adim()}}ciz()});
 o.her(1000,()=>{$("t").textContent=--sure;if(sure<=0)o.bit(puan,400)})}};

/* 6 · Bilgi Merdiveni: Ustalık Sınavı */
const BASAMAK=[300,600,1000,1500,2200,3000,4000,5200,6500,8000,10000,15000];
const o6={ad:"Ustalık Sınavı",acik:"12 basamaklı sınavda çıraklıktan ustalığa yüksel; üç jokerin var.",
kapak(g){gecis(g,"#7c3aed","#2e1065");for(let i=0;i<4;i++)kutu(g,6+i*22,82-i*14,22,14+i*14,2,["#94a3b8","#b6c2d1","#d5dde7","#f1f5f9"][i]);
 cizgi(g,[[68,30],[62,50]],"#ef4444",8);cizgi(g,[[82,30],[88,50]],"#ef4444",8);daire(g,75,24,17,"#facc15");daire(g,75,24,12,"#f59e0b");yazi(g,"★",75,25,17,"#fff7cc");
 cizgi(g,[[28,56],[28,68]],"#38bdf8",12);daire(g,28,44,9,"#f0bd94");g.fillStyle="#f97316";g.beginPath();g.arc(28,42,10,Math.PI,0);g.fill()},
oyna(bitir){const o=oturum(bitir),cek=deste();let k=0,cv,sec,kilit,sure,ruh=0,yer=0;const joker={yari:1,usta:1,degis:1};
 ekran(`<div class="ust">${cikis()}<span id="s"></span><span>⏱ <span id="t"></span></span><span id="p"></span></div><canvas id="c6" style="height:150px"></canvas><div class="mt-uc"><button id="j1">✂️ Yarı yarıya</button><button id="j2">👷 Ustaya sor</button><button id="j3">🔄 Soruyu değiştir</button></div><div class="soru" id="q"></div><div class="mt-n" id="b"></div><div class="mt-sik" id="sk"></div>`);o.cik();
 const c=$("c6");
 function ciz(dt,t){const{g,W,H}=tuval(c);g.fillStyle="#1d2330";g.fillRect(0,0,W,H);const bw=(W-16)/13,bh=(H-64)/12;
  for(let i=0;i<=12;i++){const x=8+i*bw,y=H-16-i*bh;kutu(g,x,y,bw-1,4+i*bh,2,i<=k&&i?"#ff9a4d":i%4==0&&i?"#e2e8f0":"#64748b");if(i&&i%4==0)yazi(g,["ÇIRAK","KALFA","USTA"][i/4-1],Math.min(x+bw/2,W-22),H-6,10,"#fff",bw*3)}
  yer+=(k-yer)*.08;kahraman(g,"Metal",8+yer*bw+bw/2,H-16-yer*bh,.46,ruh,t)}
 function sor(){cv=cek();sec=secenek(cv);kilit=false;sure=45;ruh=0;$("t").textContent=sure;$("s").textContent=`Basamak ${k+1}/12`;$("p").textContent="🎯 "+BASAMAK[k];$("q").textContent=ipucu(cv,160);$("b").textContent="";$("sk").innerHTML="";
  sec.forEach(x=>{const b=document.createElement("button");b.textContent=x[0];b.onclick=()=>cevap(x,b);$("sk").append(b)})}
 function cevap(x,b){if(kilit||!o.canli())return;kilit=true;b&&b.classList.add("sec");
  o.sonra(b?600:0,()=>{[...$("sk").children].forEach((d,j)=>sec[j]===cv&&d.classList.add("d"));
   if(x===cv){k++;ruh=1;$("b").textContent=k==4?"🥉 Çıraklık belgesi cepte!":k==8?"🥈 Kalfalık belgesi cepte!":k==12?"🏆 USTA oldun!":"✔ Bir basamak yukarı";
     k<12?o.sonra(1200,sor):o.bit(BASAMAK[11],2000)}
   else{b&&(b.className="y");ruh=-1;const p=k>=8?BASAMAK[7]:k>=4?BASAMAK[3]:k*150;$("b").textContent=`${x?"Yanlış cevap":"Süre doldu"}. Sınav bitti: ${p} puan.`;k=k>=8?8:k>=4?4:0;
    o.sonra(2400,()=>o.bit(p,0))}})}
 const kullan=(ad,id,f)=>dugme($(id),()=>{if(kilit||!joker[ad]||!o.canli())return;joker[ad]=0;$(id).disabled=true;f()});
 kullan("yari","j1",()=>kar([0,1,2,3].filter(j=>sec[j]!==cv)).slice(0,2).forEach(j=>{const b=$("sk").children[j];b&&(b.disabled=true)}));
 kullan("usta","j2",()=>{$("b").textContent=`👷 Usta: “${buyuk(cv[0].charAt(0))}” ile başlıyor, ${harfler(cv[0]).length} harfli.`});
 kullan("degis","j3",sor);
 sor();dongu(o,ciz);
 o.her(1000,()=>{if(kilit)return;$("t").textContent=--sure;if(sure<=0)cevap(null,null)})}};

/* 7 · Hedef Vurma: Lazer Kesim */
function sar(g,s,en){const l=[""];for(let p of s.split(/\s+/)){while(g.measureText(p).width>en&&p.length>1){let j=p.length-1;while(j>1&&g.measureText(p.slice(0,j)+"-").width>en)j--;l.push(p.slice(0,j)+"-");p=p.slice(j)}
 const d=(l.at(-1)+" "+p).trim();if(g.measureText(d).width<=en||!l.at(-1))l[l.length-1]=d;else l.push(p)}return l.filter(Boolean)}
const o7={ad:"Lazer Kesim",acik:"Kayan sac levhalardan, anlamı verilen terimin yazılı olanını lazerle kes.",
kapak(g){gecis(g,"#33081a","#000000");kutu(g,6,66,88,22,3,"#9aa6b5");cizgi(g,[[52,66],[52,88]],"#1a0510",3);cizgi(g,[[4,14],[96,14]],"#64748b",5);kutu(g,38,8,28,18,4,"#e11d48");kutu(g,47,26,10,8,2,"#cbd5e1");
 g.save();g.shadowColor="#ff1744";g.shadowBlur=14;cizgi(g,[[52,34],[52,66]],"#ff1744",5);cizgi(g,[[52,34],[52,66]],"#fff",1.5);g.restore();
 for(const[x,y]of[[36,56],[68,54],[26,64],[78,63],[42,44],[64,42]])cizgi(g,[[52,66],[x,y]],"#ffd34d",1.5);daire(g,52,66,5,"#fff3b0")},
oyna(bitir){const o=oturum(bitir),cek=deste();let can=3,puan=0,sure=75,cv,lev=[],kilit,isin=null,kiv=[],bx=null,yas=0,tur=0;
 ekran(`<div class="ust">${cikis()}<span id="c"></span><span>⏱ <span id="t">${sure}</span></span><span id="p"></span></div><div class="soru" id="q"></div><canvas id="c7" style="height:52dvh;min-height:300px;touch-action:none"></canvas><p class="soluk">Doğru levhaya dokun.</p>`);o.cik();
 const c=$("c7");
 const yaz=()=>{$("c").textContent=kalpler(can);$("p").textContent="⭐ "+puan};
 function sor(){cv=cek();tur++;kilit=false;isin=null;yas=0;$("q").textContent=ipucu(cv,140);const W=c.clientWidth,hiz=Math.min(90,30+tur*4);
  lev=kar(secenek(cv)).map((x,j)=>({x,j,px:(j*.29*W+Math.random()*30)%(W*.55),v:(j%2?-1:1)*hiz*(.85+Math.random()*.4),durum:0}));yaz()}
 c.onpointerdown=e=>{if(kilit||!o.canli())return;const x=e.offsetX,y=e.offsetY,h=lev.find(h=>h.r&&x>=h.r[0]-4&&x<=h.r[0]+h.r[2]+4&&y>=h.r[1]&&y<=h.r[1]+h.r[3]);
  const hx=h?Math.max(20,Math.min(c.clientWidth-20,h.r[0]+h.r[2]/2)):x,hy=h?h.r[1]+h.r[3]/2:y;bx=hx;isin={x:hx,y:hy,s:.3};for(let i=0;i<22;i++){const a=Math.random()*6.3,v=40+Math.random()*130;kiv.push({x:hx,y:hy,vx:Math.cos(a)*v,vy:Math.sin(a)*v-40,o:.6})}
  if(!h)return;kilit=true;
  if(h.x===cv){h.durum=1;h.t=0;puan+=200+Math.max(0,Math.round(100-yas*12));yaz();o.sonra(1000,sor)}
  else{h.durum=-1;can--;const dg=lev.find(l=>l.x===cv);dg.durum=2;dg.px=Math.max(0,Math.min(c.clientWidth-dg.r[2],dg.px));yaz();if(can<=0)o.bit(puan,1500);else o.sonra(1600,sor)}};
 function ciz(dt){const{g,W,H}=tuval(c),en=Math.min(180,W*.5),serit=(H-46)/4;yas+=dt;
  g.fillStyle="#0e1118";g.fillRect(0,0,W,H);for(let x=8;x<W;x+=18)cizgi(g,[[x,42],[x,H]],"#ffffff0d",2);cizgi(g,[[0,16],[W,16]],"#475569",6);
  for(const h of lev){if(!kilit){h.px+=h.v*dt;if(h.px>W-en*.2)h.px=-en*.8;if(h.px<-en*.8)h.px=W-en*.2}
   const y=46+h.j*serit+4,yuk=serit-10,x=h.px;h.r=[x,y,en,yuk];
   const f=h.durum==-1?"#ef4444":h.durum==2?"#4ade80":"#b9c4d2";
   let boy=15,l;do{g.font=`800 ${boy}px system-ui`;l=sar(g,h.x[0],en-22)}while(l.length*boy*1.15>yuk-6&&--boy>7);
   const icerik=()=>{kutu(g,x,y,en,yuk,6,f);for(const px of[x+6,x+en-6])for(const py of[y+6,y+yuk-6])daire(g,px,py,2.2,"#475569");l.forEach((s,i)=>yazi(g,s,x+en/2,y+yuk/2+(i-(l.length-1)/2)*boy*1.15,boy,"#111827",en-12))};
   if(h.durum==1){h.t+=dt;for(const s of[-1,1]){g.save();g.translate(s*h.t*46,h.t*h.t*90);g.beginPath();g.rect(s<0?x:x+en/2,y-2,en/2,yuk+4);g.clip();icerik();g.restore()}}else icerik()}
  const hx=bx??W/2;kutu(g,hx-20,6,40,24,5,"#e11d48");kutu(g,hx-6,30,12,10,2,"#cbd5e1");
  if(isin){isin.s-=dt;g.save();g.shadowColor="#ff1744";g.shadowBlur=14;cizgi(g,[[hx,40],[isin.x,isin.y]],"#ff1744",5);cizgi(g,[[hx,40],[isin.x,isin.y]],"#fff",1.5);g.restore();if(isin.s<=0)isin=null}
  kiv=kiv.filter(k=>(k.o-=dt)>0);for(const k of kiv){k.x+=k.vx*dt;k.y+=k.vy*dt;k.vy+=260*dt;cizgi(g,[[k.x,k.y],[k.x-k.vx*.03,k.y-k.vy*.03]],"#ffd34d",2)}}
 sor();dongu(o,ciz);o.her(1000,()=>{$("t").textContent=--sure;if(sure<=0){kilit=true;o.bit(puan,500)}})}};

/* 8 · İpucu Avı: Döküm Kalıbı (bireysel) */
const IPUCU_PUAN=[600,450,300,150];
// Döküm kalıbı: her açılan ipucunda kum azalır, altındaki parça görünür.
function kalipCiz(g,W,H,acik,sonuc){g.fillStyle="#241a17";g.fillRect(0,0,W,H);const x=W/2-80,y=18,gen=160,yuk=H-30;
 kutu(g,x-8,y-6,gen+16,yuk+12,8,"#5b6472");kutu(g,x,y,gen,yuk,4,"#8a6a42");
 const cy=y+yuk/2,f=sonuc>0?"#ffd9a0":sonuc<0?"#6b7280":"#ff8a2a";
 g.save();g.shadowColor=f;g.shadowBlur=sonuc<0?0:16;disli(g,W/2,cy,yuk*.4,f,"#8a6a42");g.restore();
 const kum=sonuc?0:4-acik;for(let i=0;i<kum;i++){const h=yuk/4;kutu(g,x,y+(3-i)*h,gen,h+1,0,i%2?"#c2a06a":"#b39160");for(let j=0;j<26;j++)daire(g,x+(j*47+i*13)%gen,y+(3-i)*h+(j*19+i*7)%h,1.4,"#6b4f2e")}
 if(kum){yazi(g,"KUM KALIP",W/2,y+yuk-yuk/8,12,"#3b2a14")}
 cizgi(g,[[W/2,4],[W/2,y]],"#ff8a2a",7)}
const o8={ad:"Döküm Kalıbı",acik:"İpuçlarıyla kalıbı kat kat aç; terimi ne kadar az ipucuyla bilirsen o kadar çok puan alırsın.",
kapak(g){gecis(g,"#ff9a3d","#9a2c0b");g.save();g.translate(34,26);g.rotate(.6);g.fillStyle="#1f2937";g.beginPath();g.moveTo(-20,-16);g.lineTo(22,-16);g.lineTo(14,18);g.lineTo(-13,18);g.fill();kutu(g,-22,-20,46,7,3,"#4b5563");g.restore();
 cizgi(g,[[52,30],[62,42],[62,66]],"#fff27a",7);kutu(g,26,66,70,26,3,"#5b6472");kutu(g,34,70,54,14,2,"#c2a06a");daire(g,62,70,7,"#fff27a");cizgi(g,[[40,30],[6,62]],"#4b5563",5);
 for(const[x,y]of[[50,58],[76,56],[84,44],[44,50]])daire(g,x,y,2,"#fff3b0")},
oyna(bitir){const o=oturum(bitir),cek=deste(),TUR=8;let i=0,can=3,puan=0,cv,sec,acik,sure,kilit,sonuc=0;
 ekran(`<div class="ust">${cikis()}<span id="c"></span><span id="s"></span><span>⏱ <span id="t"></span></span><span id="p"></span></div><canvas id="c8" style="height:130px"></canvas><ul class="mt-ipuc" id="l"></ul><button class="ana" id="ac"></button><div class="mt-n" id="b"></div><div class="mt-sik" id="sk"></div>`);o.cik();
 const c=$("c8");
 const ciz=()=>{const{g,W,H}=tuval(c);kalipCiz(g,W,H,acik,sonuc)};
 const yaz=()=>{$("c").textContent=kalpler(can);$("s").textContent=`${i}/${TUR}`;$("p").textContent="⭐ "+puan};
 function ipuclari(){const t=ipucu(cv,200),s=t.replace(" (ek terim)","").split(" ").filter(w=>!w.includes("•••")),h=harfler(cv[0]);
  return["Anlamın son bölümü: …"+s.slice(-Math.max(3,Math.ceil(s.length/3))).join(" "),`Terim ${cv[0].trim().split(/\s+/).length} sözcük, ${h.length} karakter.`,"Anlamın tamamı: "+t,`“${h[0]}” ile başlıyor, “${h.at(-1)}” ile bitiyor.`]}
 function goster(){$("l").innerHTML=ipuclari().slice(0,acik).map((s,j)=>`<li>${j+1}. ${esc(s)}</li>`).join("");$("ac").disabled=acik>=4;$("ac").textContent=acik<4?`⚒️ Yeni ipucu aç (ödül ${IPUCU_PUAN[acik]})`:"Bütün ipuçları açık";ciz()}
 function sor(){i++;cv=cek();sec=secenek(cv);acik=1;sure=45;kilit=false;sonuc=0;$("t").textContent=sure;$("b").textContent=`Şimdi bilirsen ${IPUCU_PUAN[0]} puan`;$("sk").innerHTML="";
  sec.forEach(x=>{const b=document.createElement("button");b.textContent=x[0];b.onclick=()=>cevap(x,b);$("sk").append(b)});yaz();goster()}
 function cevap(x,b){if(kilit||!o.canli())return;kilit=true;$("ac").disabled=true;
  [...$("sk").children].forEach((d,j)=>sec[j]===cv&&d.classList.add("d"));
  if(x===cv){sonuc=1;const p=IPUCU_PUAN[acik-1]+sure*2;puan+=p;$("b").textContent=`✔ Döküm kusursuz! +${p}`}else{sonuc=-1;can--;b&&b.classList.add("y");$("b").textContent=x?"✖ Döküm bozuk çıktı.":"⏱ Metal soğudu, süre doldu."}
  yaz();ciz();o.sonra(x===cv?1300:2200,()=>can>0&&i<TUR?sor():o.bit(puan,200))}
 dugme($("ac"),()=>{if(kilit||acik>=4||!o.canli())return;acik++;$("b").textContent=`Şimdi bilirsen ${IPUCU_PUAN[acik-1]} puan`;goster()});
 sor();o.her(1000,()=>{if(kilit)return;$("t").textContent=--sure;if(sure<=0)cevap(null,null)})}};

EKSTRA["Metal"]={o1,o2,o3,o4,o5,o6,o7,o8};
})();
</script>
