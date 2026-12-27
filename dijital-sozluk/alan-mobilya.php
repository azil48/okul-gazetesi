<?php /* Mobilya ve İç Mekân Tasarımı alanına özel 8 bireysel oyun (EKSTRA["Mobilya"] o1–o8). oyun.php sayfaya ekler. */ ?>
<script>
(()=>{
// ---------- ortak yardımcılar ----------
const st=document.createElement("style");
st.textContent=`
.mb{display:flex;flex-direction:column;gap:9px;min-width:0}.mb *{min-width:0}
.mb button{touch-action:manipulation;overflow-wrap:anywhere}.mb .ust>span{text-align:center}
.mb .soru{min-height:0;background:#f6e7d2;color:#2a1608;border-left:8px solid #c98d55;overflow-wrap:anywhere}
.mb canvas{background:none}
.mb-sifonyer{display:grid;grid-template-columns:1fr 1fr;gap:6px;background:#5c381c;border:4px solid #8a5a30;border-top-width:12px;border-radius:12px;padding:6px}
.mb .mb-cek{position:relative;min-height:70px;padding:5px;border-radius:7px;border:2px solid #7a4a24;background:repeating-linear-gradient(#0000 0 11px,#6b422230 11px 13px),#c98d55;color:#2a1608;font-size:12px;font-weight:500;line-height:1.25}
.mb .mb-cek:before{content:"";display:block;width:34px;height:10px;margin:0 auto;border-radius:99px;background:linear-gradient(#ffe9a8,#b9892a);box-shadow:0 3px 4px #0006}
.mb .mb-cek.acik{background:#fff6e6;animation:mbcek .25s}.mb .mb-cek.acik:before{display:none}
.mb .mb-cek.acik.terim{background:#ffd98a;font-size:14px;font-weight:800}
.mb .mb-cek.tamam{background:#bfe8b0;border-color:#2f8a3c;opacity:.85}.mb .mb-cek.hata{background:#ffc2b8;border-color:#b3362b}
@keyframes mbcek{from{transform:scale(.9) translateY(-6px)}}
.mb-sahne{position:relative;min-height:270px;overflow:hidden;border-radius:14px;background:repeating-linear-gradient(90deg,#8a5a30 0 60px,#7a4d28 60px 63px)}
.mb-tahta{position:absolute;inset:12px;display:flex;flex-direction:column;gap:10px;padding:14px;border-radius:10px;border:3px solid #6b4222;background:repeating-linear-gradient(#0000 0 14px,#6b422226 14px 16px),#e6bd85;color:#2a1608;text-align:center;box-shadow:0 8px 18px #0008;touch-action:none;cursor:grab;user-select:none;-webkit-user-select:none;overflow:hidden}
.mb-tahta b{margin-top:auto;font-size:22px;line-height:1.15;overflow-wrap:anywhere}.mb-tahta span{margin-bottom:auto;background:#fff8ec;border-radius:8px;padding:10px;font-size:15px;line-height:1.4;overflow-wrap:anywhere}
.mb-damga{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%) rotate(-12deg);border:5px solid;border-radius:12px;padding:4px 16px;font-size:34px;white-space:nowrap;font-weight:900;background:#fff8ecf2;pointer-events:none;z-index:3}
.mb-yuva{display:flex;flex-wrap:wrap;justify-content:center;gap:6px 14px}.mb-soz{display:grid;gap:3px;max-width:100%}
.mb .mb-yuva button{height:38px;padding:0;border-radius:6px;background:#00000066;border:2px dashed #e9b77d;font-size:17px}
.mb .mb-yuva button.dolu{background:#f0cd9a;color:#2a1608;border:2px solid #8a5a30}
.mb-bloklar{display:flex;flex-wrap:wrap;justify-content:center;gap:7px;min-height:44px}
.mb .mb-bloklar button{width:42px;height:44px;padding:0;font-size:20px;color:#2a1608;background:linear-gradient(135deg,#f3d3a0,#c98d55);border:0;border-bottom:5px solid #7a4a24;border-radius:8px}
.mb .mb-bloklar button:disabled{visibility:hidden}
.mb-salla{animation:mbsalla .35s 2}@keyframes mbsalla{25%{transform:translateX(-7px)}75%{transform:translateX(7px)}}
.mb-liste{display:flex;flex-direction:column;gap:5px}.mb-liste p{text-align:left;background:#ffffff17;border-radius:8px;padding:7px 9px;font-size:13px;overflow-wrap:anywhere}.mb-liste p.bulundu{background:#1f9d5566}
.mb-yon{display:grid;grid-template-columns:repeat(3,minmax(0,76px));justify-content:center;gap:6px}.mb .mb-yon button{height:46px;padding:0;font-size:20px;background:#8a5a30;border-color:#e9b77d}
.mb-harfler{display:flex;flex-wrap:wrap;justify-content:center;gap:3px}.mb-harfler i{font-style:normal;font-weight:900;width:20px;text-align:center;border-bottom:3px solid #e9b77d;min-height:24px}.mb-harfler i.bos{border:0;width:10px}
.mb-sik{display:grid;grid-template-columns:1fr 1fr;gap:8px}.mb .mb-sik button{min-height:52px;background:#8a5a30;border-color:#e9b77d}
.mb .mb-sik button.d{background:#1f9d55}.mb .mb-sik button.y{background:#b3362b}
.mb-joker{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}.mb .mb-joker button{font-size:13px;padding:8px 3px}
.mb-ipuclari{display:flex;flex-direction:column;gap:5px}.mb-ipuclari p{text-align:left;border-radius:8px;padding:7px 10px;font-size:14px;overflow-wrap:anywhere;border:2px dashed #e9b77d88;color:#e9b77d}
.mb-ipuclari p.acik{border:2px solid #8a5a30;background:#f6e7d2;color:#2a1608;animation:mbcek .25s}`;
document.head.append(st);

const A="Mobilya";
// Sözlükte uygun kısa terim bulunmazsa kullanılan yedek terimler
const YEDEK=[["Rende","Ahşap yüzeyi düzeltip inceltmeye yarayan kesici el aletidir."],["Kavela","Ahşap parçaları birleştirmekte kullanılan silindir biçimli küçük çubuktur."],["Tutkal","Parçaları yapıştırmaya yarayan maddedir."],["Zımpara","Yüzeyi pürüzsüzleştirmek için kullanılan aşındırıcıdır."],["Menteşe","Kapakların açılıp kapanmasını sağlayan bağlantı elemanıdır."],["Kaplama","Levha yüzeyine yapıştırılan ince ağaç tabakasıdır."],["Gönye","Açı ölçmeye ve işaretlemeye yarayan alettir."],["Masif","Tek parça doğal ağaçtan elde edilen malzemedir."]];
const harfli=(t,a,b)=>/^\p{L}+( \p{L}+)*$/u.test(t)&&t.replace(/ /g,"").length>=a&&t.length<=b;
// Harf oyunları için: önce görülmemiş terimler; yetmezse yedeklerle tamamlanır.
function kisalar(adet,a,b){const g=new Set(gorulen()),var_=new Set(),s=[];
for(const c of kar(K.filter(c=>harfli(c[0],a,b))).sort((x,y)=>g.has(x[0])-g.has(y[0])).concat(kar(YEDEK.filter(c=>harfli(c[0],a,b))))){const k=buyuk(c[0]).replace(/ /g,"");if(s.length<adet&&!var_.has(k)){var_.add(k);s.push(c)}}return s}
function farkli(cek,adet){const s=[];for(let i=0;i<80&&s.length<adet;i++){const c=cek();if(!s.includes(c))s.push(c)}return s}
// Oyun iskeleti: nesil denetimi, güvenli zamanlayıcı, tek seferlik bitiş
function kur(html,bitir){const n=nesil,o={puan:0,bitti:false};ekran(`<div class="mb"><div class="ust">${cikis()}<span id="mbp"></span><span id="mbc"></span></div>${html}</div>`);
o.canli=()=>n==nesil&&!o.bitti;
dugme($("cik"),()=>{document.onkeydown=null;menu()});
o.sonra=(ms,f)=>setTimeout(()=>o.canli()&&f(),ms);
o.dongu=f=>{let onceki;const d=t=>{if(!o.canli())return;const dt=Math.max(0,Math.min(.1,(t-(onceki??t))/1000));onceki=t;f(dt,t);if(o.canli())requestAnimationFrame(d)};requestAnimationFrame(d)};
o.bit=()=>{if(!o.canli())return;o.bitti=true;document.onkeydown=null;bitir(Math.max(0,Math.min(50000,Math.round(o.puan))))};
// kilitleyip kısa süre sonra bitirir (son hamle görünsün)
o.kapanis=(ms=1400)=>{if(o.son)return;o.son=true;document.onkeydown=null;setTimeout(()=>o.bit(),ms)};
o.yaz=(sag)=>{$("mbp").textContent="⭐ "+Math.round(o.puan);$("mbc").textContent=sag};
return o}
function tuval(c){const r=devicePixelRatio||1,W=c.clientWidth,H=c.clientHeight;if(c.width!==Math.round(W*r)||c.height!==Math.round(H*r)){c.width=Math.round(W*r);c.height=Math.round(H*r)}const g=c.getContext("2d");g.setTransform(r,0,0,r,0,0);g.clearRect(0,0,W,H);return[g,W,H]}
function yazi(g,t,x,y,boy,f,en){g.fillStyle=f;g.font=`800 ${boy}px system-ui,sans-serif`;g.textAlign="center";g.textBaseline="middle";en?g.fillText(t,x,y,en):g.fillText(t,x,y)}
// Tuvalde metni satırlara böler (çok uzun sözcük harften kırılır)
function sar(g,t,en){const s=[""];for(const p of t.split(" ")){const d=s.at(-1)?s.at(-1)+" "+p:p;if(g.measureText(d).width<=en){s[s.length-1]=d;continue}
let k="";if(s.at(-1))s.push("");for(const h of p){if(k&&g.measureText(k+h).width>en){s[s.length-1]=k;s.push("");k=""}k+=h}s[s.length-1]=k}return s}
function zemin(g,u,v){const q=g.createLinearGradient(0,0,0,100);q.addColorStop(0,u);q.addColorStop(1,v);g.fillStyle=q;g.fillRect(0,0,100,100)}
function cokgen(g,n,f){g.fillStyle=f;g.beginPath();n.forEach((p,i)=>i?g.lineTo(p[0],p[1]):g.moveTo(p[0],p[1]));g.closePath();g.fill()}

// ---------- o1: Çekmece Avı (hafıza) ----------
const o1={ad:"Çekmece Avı",acik:"Şifonyerin çekmecelerini aç, her terimi kendi anlamıyla eşleştir.",
kapak(g){zemin(g,"#1d4e89","#0b2545");kutu(g,0,86,100,14,0,"#08192f");kutu(g,16,14,68,74,4,"#8a5a30");kutu(g,12,10,76,8,3,"#e9b77d");
for(let i=0;i<3;i++){if(i==1)continue;kutu(g,21,23+i*21,58,18,2,"#c98d55");daire(g,50,32+i*21,3.5,"#ffd66b")}
kutu(g,26,36,48,16,1,"#3a220f");kutu(g,36,30,28,16,2,"#fff6e6");yazi(g,"?",50,38,13,"#1d4e89");kutu(g,14,48,72,17,2,"#dba870");daire(g,50,56,4,"#ffd66b");kutu(g,18,88,6,8,1,"#8a5a30");kutu(g,76,88,6,8,1,"#8a5a30")},
oyna(bitir){const o=kur(`<p class="soluk">İki çekmece aç: biri terim, biri anlamı.</p><div class="mb-sifonyer" id="mbs"></div>`,bitir),cek=deste(),TUR=[4,5,6];let tur=0,sure=180,ilk=null,kilit=false,kalan=0,seri=0;
function dagit(){const s=farkli(cek,TUR[tur]);kalan=s.length;ilk=null;kilit=false;$("mbs").innerHTML="";
kar(s.flatMap(c=>[{c,t:true},{c,t:false}])).forEach((k,i)=>{const b=document.createElement("button");b.className="mb-cek";b.setAttribute("aria-label","Çekmece "+(i+1));
const kapat=()=>{b.className="mb-cek";b.textContent=""};
b.onclick=()=>{if(!o.canli()||o.son||kilit||b.classList.contains("acik"))return;b.className="mb-cek acik"+(k.t?" terim":"");b.textContent=k.t?k.c[0]:ipucu(k.c,64);
if(!ilk){ilk={k,b,kapat};return}const e=ilk;ilk=null;
if(e.k.c===k.c&&e.k.t!==k.t){seri++;o.puan+=100+Math.min(seri-1,4)*25;e.b.classList.add("tamam");b.classList.add("tamam");
if(!--kalan){o.puan+=200+tur*100;if(++tur<TUR.length){kilit=true;o.sonra(1100,dagit)}else{o.puan+=Math.round(sure)*5;o.kapanis()}}}
else{seri=0;kilit=true;e.b.classList.add("hata");b.classList.add("hata");o.sonra(1400,()=>{kapat();e.kapat();kilit=false})}};$("mbs").append(b)})}
dagit();o.dongu(dt=>{if(!o.son){sure-=dt;if(sure<=0)return o.bit()}o.yaz(`Dolap ${Math.min(tur+1,3)}/3 · ⏱ ${Math.ceil(Math.max(0,sure))}`)})}};

// ---------- o2: Sağlam mı Çürük mü (doğru / yanlış kaydırma) ----------
const o2={ad:"Sağlam mı Çürük mü",acik:"Terim ile anlamı uyuşuyorsa tahtayı sağa (sağlam), uyuşmuyorsa sola (çürük) kaydır.",
kapak(g){kutu(g,0,0,50,100,0,"#a8322a");kutu(g,50,0,50,100,0,"#23804a");g.save();g.translate(50,48);g.rotate(-.12);kutu(g,-36,-20,72,40,5,"#e6bd85");for(const y of[-11,0,11])cizgi(g,[[-30,y],[-8,y+3],[12,y-3],[30,y]],"#8a5a3088",2);
g.strokeStyle="#6b4222";g.lineWidth=2;for(const r of[3,6]){g.beginPath();g.ellipse(12,2,r*1.5,r,0,0,7);g.stroke()}g.restore();
cizgi(g,[[14,76],[32,94]],"#fff",7);cizgi(g,[[32,76],[14,94]],"#fff",7);cizgi(g,[[66,85],[74,93],[88,75]],"#fff",7);cizgi(g,[[24,14],[10,14],[16,8]],"#ffd66b",4);cizgi(g,[[76,14],[90,14],[84,8]],"#ffd66b",4)},
oyna(bitir){const o=kur(`<canvas id="mbk" style="height:42px"></canvas><div class="mb-sahne" id="mbs"></div><div class="iki"><button class="y" id="mbsol">← ÇÜRÜK<br><small>Yanlış</small></button><button class="d" id="mbsag">SAĞLAM →<br><small>Doğru</small></button></div><p class="soluk" id="mbd" style="min-height:40px;overflow-wrap:anywhere"></p>`,bitir),cek=deste(),TOPLAM=20;
let no=0,can=3,seri=0,cv,gercek,sure,kalan,kilit=true,kart;
function yeni(){no++;cv=cek();gercek=Math.random()<.5;let m2=cv[1];if(!gercek){const d=kar(K.filter(x=>x!==cv&&x[1]!==cv[1]))[0];if(d)m2=d[1];else gercek=true}
sure=kalan=Math.max(5,13-no*.45);kilit=false;$("mbs").innerHTML=`<div class="mb-tahta"><b>${esc(cv[0])}</b><span>${esc(ipucu([cv[0],m2,cv[2]],130))}</span></div>`;kart=$("mbs").firstChild;
let bx=null,dx=0;kart.onpointerdown=e=>{if(kilit)return;bx=e.clientX;dx=0;kart.setPointerCapture(e.pointerId)};
kart.onpointermove=e=>{if(bx===null||kilit)return;dx=e.clientX-bx;kart.style.transform=`translateX(${dx}px) rotate(${dx/22}deg)`};
kart.onpointerup=kart.onpointercancel=e=>{if(bx===null||kilit)return;bx=null;if(e.type=="pointerup"&&Math.abs(dx)>70)sec(dx>0);else kart.style.transform=""}}
function sec(evet){if(kilit||!o.canli())return;kilit=true;const dogru=evet!==null&&evet===gercek;
if(evet!==null){kart.style.transition="transform .4s";kart.style.transform=`translateX(${evet?60:-60}%) rotate(${evet?12:-12}deg)`}
const d=document.createElement("div");d.className="mb-damga";d.textContent=dogru?"✔ DOĞRU":evet===null?"⌛ SÜRE":"✘ HATA";d.style.color=dogru?"#14703a":"#a8241a";$("mbs").append(d);
if(dogru){seri++;o.puan+=50+Math.round(kalan*10)+Math.min(seri,10)*5;$("mbd").textContent=seri>2?`🔥 ${seri} sağlam tahta üst üste!`:""}
else{seri=0;can--;$("mbd").textContent=`${cv[0]}: ${ipucu(cv,110)}`}
if(can<=0||no>=TOPLAM){if(can>0)o.puan+=can*100;o.kapanis(2000)}else o.sonra(dogru?600:2300,()=>{$("mbd").textContent="";yeni()})}
dugme($("mbsol"),()=>sec(false));dugme($("mbsag"),()=>sec(true));
document.onkeydown=e=>{if(!o.canli())return;if(e.key=="ArrowLeft")sec(false);if(e.key=="ArrowRight")sec(true)};
yeni();o.dongu((dt,t)=>{if(!kilit){kalan-=dt;if(kalan<=0){kalan=0;sec(null)}}
const[g,W]=tuval($("mbk")),p=Math.max(0,kalan/sure),x=8+(W-40)*p;
// ağaç kurdu süre çıtasını kemirir
kutu(g,4,14,W-8,18,5,"#ffffff1c");if(p>0)kutu(g,4,14,x-4,18,5,p>.35?"#c98d55":"#d9663c");cizgi(g,[[10,23],[Math.max(10,x-8),23]],"#6b422288",2);
for(let i=3;i>=0;i--)daire(g,x+6+i*7,23+Math.sin(t/90+i)*3,6,i?"#9ccc4f":"#b9e26a");daire(g,x+4,21,1.6,"#111");cizgi(g,[[x+4,17],[x+1,9]],"#b9e26a",2);
o.yaz(`${"❤️".repeat(Math.max(0,can))} · ${no}/${TOPLAM}`)})}};

// ---------- o3: Parça Montajı (harf dizme) ----------
// Sandalye 8 parçada kurulur: [x,y,en,boy] (ayakların ortasına göre)
const SANDALYE=[[-40,-44,9,44],[31,-44,9,44],[-27,-40,7,36],[20,-40,7,36],[-44,-54,88,12],[-40,-112,9,58],[31,-112,9,58],[-44,-118,88,22]];
const o3={ad:"Parça Montajı",acik:"Ahşap harf bloklarını sırayla yuvalara tak; her terim sandalyeye bir parça ekler.",
kapak(g){zemin(g,"#ffe9a8","#f5b942");for(const[x,y,w,h]of[[22,52,7,36],[71,52,7,36],[20,44,60,9],[24,10,7,26],[69,10,7,26],[22,8,56,11]])kutu(g,x,y,w,h,2,"#8a5a30");
for(const x of[27,73])cizgi(g,[[x,39],[x,43]],"#a8322a",2.5);for(const[h,x,y,a]of[["A",36,66,-.2],["Ğ",52,72,.15],["Ç",48,30,.1]]){g.save();g.translate(x+3,y);g.rotate(a);kutu(g,-9,-9,18,18,3,"#fff6e6");g.strokeStyle="#8a5a30";g.lineWidth=1.5;g.strokeRect(-9,-9,18,18);yazi(g,h,0,1,13,"#5c381c");g.restore()}},
oyna(bitir){const o=kur(`<canvas id="mbk" style="height:150px"></canvas><div class="soru" id="mbq"></div><div class="mb-yuva" id="mby"></div><div class="mb-bloklar" id="mbb"></div><div class="iki"><button id="mbi">🔩 Bir harf tak (−30)</button><button id="mbg">Parçayı geç</button></div><p class="soluk" id="mbd" style="min-height:20px"></p>`,bitir);
const list=kisalar(8,3,14),takili=[];let no=-1,sure=200,cv,harf,yuva,blok,kilit,parcaT=1;
function yeni(){if(++no>=list.length){o.puan+=Math.round(sure)*3;return o.kapanis()}cv=list[no];isaretle(cv[0]);harf=[...buyuk(cv[0]).replace(/ /g,"")];kilit=false;$("mbd").textContent="";$("mbq").textContent=ipucu(cv,150);
let k=kar(harf.map((h,i)=>i));for(let i=0;i<9&&k.map(i=>harf[i]).join("")==harf.join("");i++)k=kar(k);
yuva=[];blok=k.map(i=>({h:harf[i],b:null,kul:false}));$("mby").innerHTML="";$("mbb").innerHTML="";let s=0;
buyuk(cv[0]).split(" ").forEach(p=>{const d=document.createElement("div"),u=[...p].length;d.className="mb-soz";d.style.gridTemplateColumns=`repeat(${u},minmax(0,1fr))`;d.style.width=Math.min(u*33,292)+"px";
for(let i=0;i<u;i++){const b=document.createElement("button"),j=s++;yuva[j]={b,i:null,sabit:false};b.onclick=()=>{const y=yuva[j];if(kilit||y.sabit||y.i===null)return;blok[y.i].kul=false;y.i=null;ciz()};d.append(b)}$("mby").append(d)});
blok.forEach((x,i)=>{const b=document.createElement("button");b.textContent=x.h;x.b=b;b.onclick=()=>koy(i);$("mbb").append(b)});ciz()}
function ciz(){yuva.forEach(y=>{y.b.textContent=y.i===null?"":blok[y.i].h;y.b.classList.toggle("dolu",y.i!==null)});blok.forEach(x=>x.b.disabled=x.kul)}
function koy(i){if(kilit||o.son||blok[i].kul)return;const y=yuva.find(y=>y.i===null);if(!y)return;y.i=i;blok[i].kul=true;ciz();denetle()}
function denetle(){if(yuva.some(y=>y.i===null))return;kilit=true;
if(yuva.map(y=>blok[y.i].h).join("")==harf.join("")){o.puan+=100+harf.length*10;takili.push(takili.length);parcaT=0;$("mbd").textContent="✔ "+cv[0]+" · parça takıldı!";o.sonra(900,yeni)}
else{$("mbd").textContent="Parça oturmadı, yeniden dene.";$("mby").classList.add("mb-salla");o.puan=Math.max(0,o.puan-10);o.sonra(800,()=>{$("mby").classList.remove("mb-salla");yuva.forEach(y=>{if(!y.sabit&&y.i!==null){blok[y.i].kul=false;y.i=null}});kilit=false;ciz()})}}
dugme($("mbi"),()=>{if(kilit||o.son)return;const j=yuva.findIndex((y,j)=>!y.sabit&&(y.i===null||blok[y.i].h!==harf[j]));if(j<0)return;const y=yuva[j];
if(y.i!==null){blok[y.i].kul=false;y.i=null}let i=blok.findIndex(x=>!x.kul&&x.h===harf[j]);
if(i<0){const z=yuva.find((z,k)=>!z.sabit&&z.i!==null&&blok[z.i].h===harf[j]&&harf[k]!==harf[j]);if(!z)return;i=z.i;z.i=null}
y.i=i;y.sabit=true;blok[i].kul=true;o.puan=Math.max(0,o.puan-30);ciz();denetle()});
dugme($("mbg"),()=>{if(kilit||o.son)return;kilit=true;$("mbd").textContent="Doğrusu: "+cv[0];o.sonra(1400,yeni)});
document.onkeydown=e=>{if(!o.canli()||kilit||e.key.length!=1)return;const h=buyuk(e.key),i=blok.findIndex(x=>!x.kul&&x.h===h);if(i>=0)koy(i)};
yeni();o.dongu((dt,t)=>{if(!o.son){sure-=dt;if(sure<=0)return o.bit()}parcaT=Math.min(1,parcaT+dt*3);
const[g,W,H]=tuval($("mbk"));kutu(g,0,0,W,H,14,"#f6e7d2");kutu(g,0,H-20,W,20,0,"#9c6b3f");const mx=W*.62,my=H-18;
SANDALYE.forEach((p,i)=>{if(i>=takili.length){g.setLineDash([4,3]);g.strokeStyle="#8a5a3077";g.lineWidth=1.5;g.strokeRect(mx+p[0],my+p[1],p[2],p[3]);g.setLineDash([])}
else{const d=i==takili.length-1?(1-parcaT)*-40:0;kutu(g,mx+p[0],my+p[1]+d,p[2],p[3],3,i==4||i==7?"#c98d55":"#8a5a30")}});
kahraman(g,A,W*.18,H-10,.85,parcaT<1?1:0,t);
o.yaz(`Parça ${takili.length}/${list.length} · ⏱ ${Math.ceil(Math.max(0,sure))}`)})}};

// ---------- o4: Ağaç Damarı (kelime avı) ----------
const o4={ad:"Ağaç Damarı",acik:"Kütüğün damarları arasına gizlenmiş terimleri anlamından bul; ilk ve son harfine dokun ya da parmağını sürükle.",
kapak(g){zemin(g,"#2f6b4f","#123524");daire(g,46,47,39,"#5c381c");daire(g,46,47,34,"#eac38f");g.strokeStyle="#b57a45";g.lineWidth=2;for(const r of[27,20,13,6]){g.beginPath();g.ellipse(46+(27-r)/6,47,r,r*.94,0,0,7);g.stroke()}
cizgi(g,[[26,30],[62,66]],"#ff6a3d99",13);[["A",26,30],["Ğ",38,42],["A",50,54],["Ç",62,66]].forEach(([h,x,y])=>yazi(g,h,x,y,12,"#3a1f0a"));
g.strokeStyle="#fff";g.lineWidth=5;g.beginPath();g.arc(70,66,15,0,7);g.stroke();cizgi(g,[[81,77],[92,90]],"#fff",7)},
oyna(bitir){const o=kur(`<canvas id="mbk" style="aspect-ratio:1;max-width:440px;margin:auto;touch-action:none"></canvas><div class="iki"><button id="mbi">🪵 İlk harfi göster (−30)</button><button id="mbg">Avı bitir</button></div><div class="mb-liste" id="mbl"></div>`,bitir);
const N=10,D=[[1,0],[0,1],[1,1],[1,-1]],grid=Array(N*N).fill(""),sozler=[];
for(const c of kisalar(14,3,12)){if(sozler.length>=6)break;const w=[...buyuk(c[0]).replace(/ /g,"")];if(w.length>N)continue;
for(let d=0;d<150;d++){const[dx,dy]=D[Math.random()*D.length|0],x=Math.random()*N|0,y=Math.random()*N|0,ex=x+dx*(w.length-1),ey=y+dy*(w.length-1);if(ex>=N||ey<0||ey>=N)continue;
const h=w.map((h,i)=>(y+dy*i)*N+x+dx*i);if(h.some((k,i)=>grid[k]&&grid[k]!==w[i]))continue;h.forEach((k,i)=>grid[k]=w[i]);sozler.push({c,w:w.join(""),h,b:false});isaretle(c[0]);break}}
const abc="ABCÇDEFGĞHIİKLMNOÖPRSŞTUÜVYZ";grid.forEach((h,i)=>{if(!h)grid[i]=abc[Math.random()*abc.length|0]});
let sure=210,bas_=null,uc=null,surukle=false,goster=-1,gosterT=0;
function liste(){$("mbl").innerHTML="";sozler.forEach(s=>{const p=document.createElement("p");p.className=s.b?"bulundu":"";p.textContent=(s.b?"✔ "+s.c[0]+": ":`(${s.w.length} harf) `)+ipucu(s.c,100);$("mbl").append(p)})}
const c=$("mbk"),xy=k=>[(k%N+.5),((k/N|0)+.5)];
const hucre=e=>{const r=c.getBoundingClientRect(),x=Math.floor((e.clientX-r.left)/r.width*N),y=Math.floor((e.clientY-r.top)/r.height*N);return x<0||y<0||x>=N||y>=N?null:y*N+x};
function yol(a,b){const dx=b%N-a%N,dy=(b/N|0)-(a/N|0),L=Math.max(Math.abs(dx),Math.abs(dy));if(dx&&dy&&Math.abs(dx)!=Math.abs(dy))return null;return[...Array(L+1).keys()].map(i=>a+(L?i*(Math.sign(dy)*N+Math.sign(dx)):0))}
function dene(a,b){const h=yol(a,b);if(!h)return;const t=h.map(k=>grid[k]).join(""),ters=[...t].reverse().join(""),s=sozler.find(s=>!s.b&&(s.w===t||s.w===ters));if(!s)return;
s.b=true;s.h=h;o.puan+=100+s.w.length*10;liste();if(sozler.every(s=>s.b)){o.puan+=200+Math.round(sure)*4;o.kapanis()}}
c.onpointerdown=e=>{const k=hucre(e);if(k===null||o.son)return;if(bas_!==null&&!surukle&&k!==bas_){dene(bas_,k);bas_=uc=null;return}bas_=uc=k;surukle=true;c.setPointerCapture(e.pointerId)};
c.onpointermove=e=>{if(!surukle)return;const k=hucre(e);if(k!==null&&yol(bas_,k))uc=k};
c.onpointerup=e=>{if(!surukle)return;surukle=false;if(o.son)return;const k=hucre(e);if(k===null){bas_=uc=null;return}if(k!==bas_){dene(bas_,k);bas_=uc=null}};
c.onpointercancel=()=>{surukle=false;bas_=uc=null};
dugme($("mbi"),()=>{const s=sozler.findIndex((s,i)=>!s.b&&i>goster);const j=s>=0?s:sozler.findIndex(s=>!s.b);if(j<0||o.son)return;goster=j;gosterT=2.5;o.puan=Math.max(0,o.puan-30)});
dugme($("mbg"),()=>o.bit());
liste();o.dongu((dt,t)=>{if(!o.son){sure-=dt;if(sure<=0)return o.bit()}gosterT-=dt;
const[g,W]=tuval(c),b=W/N;kutu(g,0,0,W,W,16,"#e8c08a");g.save();g.beginPath();g.roundRect(0,0,W,W,16);g.clip();g.strokeStyle="#b57a4555";g.lineWidth=2;for(let r=10;r<W*1.3;r+=17){g.beginPath();g.ellipse(W*.34,W*.62,r*1.12,r*.9,.4,0,7);g.stroke()}g.restore();
const serit=(h,f)=>{const a=xy(h[0]),z=xy(h.at(-1));cizgi(g,[[a[0]*b,a[1]*b],[z[0]*b+.01,z[1]*b]],f,b*.78)};
sozler.forEach(s=>s.b&&serit(s.h,"#d9542c88"));if(bas_!==null&&uc!==null){const h=yol(bas_,uc);if(h)serit(h,"#1d4e8966")}
if(gosterT>0&&!sozler[goster].b){const[x,y]=xy(sozler[goster].h[0]);daire(g,x*b,y*b,b*(.45+Math.sin(t/120)*.06),"#2f8a3caa")}
grid.forEach((h,k)=>{const[x,y]=xy(k);yazi(g,h,x*b,y*b+1,b*.58,"#2a1405")});
o.yaz(`${sozler.filter(s=>s.b).length}/${sozler.length} · ⏱ ${Math.ceil(Math.max(0,sure))}`)})}};

// ---------- o5: Testere İzi (yılan) ----------
function testere(g,x,y,r,a){g.fillStyle="#dfe5ec";g.beginPath();for(let i=0;i<20;i++){const q=a+i*Math.PI/10,d=i%2?r*.72:r;g.lineTo(x+Math.cos(q)*d,y+Math.sin(q)*d)}g.closePath();g.fill();daire(g,x,y,r*.45,"#c0392b");daire(g,x,y,r*.14,"#222")}
const o5={ad:"Testere İzi",acik:"Testereyi yönlendir, terimin harflerini sırayla kes; her harfte iz uzar.",
kapak(g){zemin(g,"#f3dfbb","#d9b57e");for(const y of[18,40,64,86])cizgi(g,[[0,y],[30,y+4],[60,y-3],[100,y]],"#b57a4555",2);cizgi(g,[[8,86],[8,62],[38,62],[38,34],[64,34]],"#4a2a12",11);cizgi(g,[[8,86],[8,62],[38,62],[38,34],[64,34]],"#f3dfbb",2);
testere(g,70,34,20,.2);for(const[h,x,y]of[["C",78,72],["V",56,86]]){kutu(g,x-9,y-9,18,18,4,"#c0392b");yazi(g,h,x,y+1,13,"#fff")}for(const[x,y]of[[90,16],[84,8],[94,30],[88,52]])daire(g,x,y,2,"#8a5a30")},
oyna(bitir){const o=kur(`<div class="soru" id="mbq" style="font-size:14px"></div><div class="mb-harfler" id="mbh"></div><canvas id="mbk" style="aspect-ratio:1;width:min(100%,46dvh);min-width:240px;margin:auto;touch-action:none"></canvas><div class="mb-yon"><span></span><button data-y="0" aria-label="Yukarı">▲</button><span></span><button data-y="3" aria-label="Sol">◀</button><button data-y="2" aria-label="Aşağı">▼</button><button data-y="1" aria-label="Sağ">▶</button></div><p class="soluk" id="mbd">Yön seç ya da tahtada parmağını kaydır.</p>`,bitir);
const N=11,D=[[0,-1],[1,0],[0,1],[-1,0]],list=kisalar(40,3,12),abc="ABCÇDEFGĞHIİKLMNOÖPRSŞTUÜVYZ";
let no=0,cv,w,sira,yem=[],govde=[[3,5,""],[2,5,""],[1,5,""]],yon=1,kuyruk=[],boy=3,can=3,sure=180,birik=0,bekle=5;
const dolu=(x,y)=>govde.some(p=>p[0]==x&&p[1]==y)||yem.some(p=>p.x==x&&p.y==y);
function bosYer(){const[hx,hy]=govde[0],l=[];for(let x=0;x<N;x++)for(let y=0;y<N;y++)if(!dolu(x,y)&&Math.abs(x-hx)+Math.abs(y-hy)>2)l.push([x,y]);return l.length?l[Math.random()*l.length|0]:null}
function yemle(){yem=[];const h=w[sira];[h,...kar([...abc].filter(x=>x!==h)).slice(0,3)].forEach(h=>{const p=bosYer();if(p)yem.push({x:p[0],y:p[1],h})})}
function harfler(){let i=0;$("mbh").innerHTML=[...buyuk(cv[0])].map(h=>h==" "?`<i class="bos"></i>`:`<i>${i++<sira?esc(h):""}</i>`).join("")}
function yeniSoz(){cv=list[no++%list.length];isaretle(cv[0]);w=[...buyuk(cv[0]).replace(/ /g,"")];sira=0;$("mbq").textContent=ipucu(cv,110);harfler();yemle()}
function don(y){if(!o.canli()||o.son)return;const son=kuyruk.length?kuyruk.at(-1):yon;if((y+2)%4===son)return;bekle=0;if(y!==son&&kuyruk.length<2)kuyruk.push(y)}
function ceza(soz){can--;$("mbd").textContent=soz;if(can<=0)o.kapanis()}
function adim(){if(kuyruk.length)yon=kuyruk.shift();const x=(govde[0][0]+D[yon][0]+N)%N,y=(govde[0][1]+D[yon][1]+N)%N;
if(govde.slice(0,-1).some(p=>p[0]==x&&p[1]==y)){govde=govde.slice(0,3);boy=3;return ceza("Kendi izini kestin!")}
const i=yem.findIndex(p=>p.x==x&&p.y==y),h=i>=0?yem[i].h:null,dogru=h===w[sira];
govde.unshift([x,y,""]);if(dogru)boy=Math.min(24,boy+1);while(govde.length>boy)govde.pop();if(dogru&&govde[1])govde[1][2]=h;
if(h===null)return;
if(dogru){o.puan+=20;sira++;harfler();$("mbd").textContent="";if(sira>=w.length){o.puan+=100+w.length*10;$("mbd").textContent="✔ "+cv[0]+" tamamlandı!";yeniSoz()}else yemle()}
else{yem.splice(i,1);ceza(`Yanlış harf (${h})! Sıradaki harfi düşün.`)}}
m.querySelectorAll("[data-y]").forEach(b=>b.onpointerdown=()=>don(+b.dataset.y));
const c=$("mbk");let p0=null;c.onpointerdown=e=>{p0=[e.clientX,e.clientY];c.setPointerCapture(e.pointerId)};
c.onpointermove=e=>{if(!p0)return;const dx=e.clientX-p0[0],dy=e.clientY-p0[1];if(Math.max(Math.abs(dx),Math.abs(dy))<22)return;don(Math.abs(dx)>Math.abs(dy)?(dx>0?1:3):(dy>0?2:0));p0=[e.clientX,e.clientY]};
c.onpointerup=c.onpointercancel=()=>p0=null;
document.onkeydown=e=>{if(!o.canli())return;const y={ArrowUp:0,ArrowRight:1,ArrowDown:2,ArrowLeft:3}[e.key];if(y!==undefined){e.preventDefault();don(y)}};
yeniSoz();o.dongu((dt,t)=>{if(!o.son){if(bekle>0)bekle-=dt;else{sure-=dt;birik+=dt;const hiz=Math.max(.24,.4-no*.015);if(birik>=hiz){birik=0;adim();if(!o.canli())return}if(sure<=0)return o.bit()}}
const[g,W]=tuval(c),b=W/N;kutu(g,0,0,W,W,14,"#e8cfa2");for(let i=1;i<N;i++){cizgi(g,[[i*b,2],[i*b,W-2]],"#b57a4533",1);cizgi(g,[[2,i*b],[W-2,i*b]],"#b57a4533",1)}
for(let i=govde.length-1;i>0;i--){const[x,y,h]=govde[i];kutu(g,x*b+1.5,y*b+1.5,b-3,b-3,5,i%2?"#8a5a30":"#a06a38");h?yazi(g,h,x*b+b/2,y*b+b/2+1,b*.55,"#fff3d6"):cizgi(g,[[x*b+6,y*b+b/2],[x*b+b-6,y*b+b/2]],"#5c381c",2)}
for(const p of yem){kutu(g,p.x*b+2,p.y*b+2,b-4,b-4,6,"#1d4e89");yazi(g,p.h,p.x*b+b/2,p.y*b+b/2+1,b*.6,"#fff")}
testere(g,govde[0][0]*b+b/2,govde[0][1]*b+b/2,b*.62,t/90);
if(bekle>0&&!o.son){kutu(g,W/2-85,W*.7,170,34,10,"#000b");yazi(g,"Yön seç, kesime başla",W/2,W*.7+17,14,"#fff")}
o.yaz(`${"❤️".repeat(Math.max(0,can))} · ⏱ ${Math.ceil(Math.max(0,sure))}`)})}};

// ---------- o6: Baş Marangoz (12 basamaklı bilgi merdiveni) ----------
const BASAMAK=[100,200,300,500,800,1200,1800,2500,3500,5000,7000,10000],GUVENLI=[2,4,8],UNVAN=i=>i>=12?"Baş Marangoz":i>=8?"Usta":i>=4?"Kalfa":"Çırak";
const o6={ad:"Baş Marangoz",acik:"Çıraklıktan baş marangozluğa 12 basamak tırman; üç jokerin var, yanlışta güvenli basamağa düşersin.",
kapak(g){zemin(g,"#5b2a86","#1f0d33");for(const[x,y]of[[14,16],[86,30],[78,10],[20,44]])daire(g,x,y,1.8,"#fff");cizgi(g,[[24,96],[46,26]],"#dba870",6);cizgi(g,[[54,96],[70,26]],"#dba870",6);for(let i=0;i<6;i++){const p=i/6+.08;cizgi(g,[[24+22*p,96-70*p],[54+16*p,96-70*p]],"#e9b77d",4)}
cokgen(g,[[42,22],[44,6],[52,14],[58,2],[64,14],[72,6],[74,22]],"#ffd34d");for(const x of[50,58,66])daire(g,x,18,2,"#c0392b")},
oyna(bitir){const o=kur(`<canvas id="mbk" style="height:22dvh;min-height:140px"></canvas><div class="soru" id="mbq"></div><div class="mb-sik" id="mbs"></div><p class="soluk" id="mbd" style="min-height:20px;overflow-wrap:anywhere"></p><div class="mb-joker"><button id="j1">🪚 İki yanlışı kes</button><button id="j2">🧓 Usta sözü</button><button id="j3">🪵 Yeni tahta</button></div><button id="mbg">Merdivenden in, puanımı al</button>`,bitir),cek=deste();
let i=0,cv,kilit,sure,gor=0,ruh=0;const taban=()=>Math.max(0,...GUVENLI.filter(x=>x<=i));
function sor(){cv=cek();kilit=false;sure=40;ruh=0;$("mbd").textContent=`${i+1}. basamak · ${BASAMAK[i]} puan`;$("mbq").textContent=ipucu(cv,160);$("mbs").innerHTML="";
secenek(cv).forEach(x=>{const b=document.createElement("button");b.textContent=x[0];b.onclick=()=>cevap(x,b);b.cv=x;$("mbs").append(b)})}
function dus(){const t=taban();i=t;o.puan=t?BASAMAK[t-1]:0;ruh=-1;$("mbd").textContent=`Doğrusu: ${cv[0]}. ${t?t+". basamakta kaldın.":"Basamaktan düştün."}`;o.kapanis(2200)}
function cevap(x,b){if(kilit||o.son)return;kilit=true;const d=x===cv;b.classList.add(d?"d":"y");[...$("mbs").children].find(e=>e.cv===cv)?.classList.add("d");
if(!d)return dus();o.puan=BASAMAK[i];i++;ruh=1;$("mbd").textContent=i>=12?"🏆 Baş marangoz oldun!":GUVENLI.includes(i)?"✔ Güvenli basamağa çıktın!":"✔ Doğru, tırmanıyorsun.";
if(i>=12)o.kapanis(2000);else o.sonra(1100,sor)}
dugme($("j1"),()=>{if(kilit)return;$("j1").disabled=true;kar([...$("mbs").children].filter(e=>e.cv!==cv)).slice(0,2).forEach(e=>{e.disabled=true;e.style.visibility="hidden"})});
dugme($("j2"),()=>{if(kilit)return;$("j2").disabled=true;$("mbd").textContent=`Usta: “${[...cv[0]][0]}” harfiyle başlar; ${cv[0].split(/\s+/).length} sözcük, ${[...cv[0].replace(/\s/g,"")].length} harf.`});
dugme($("j3"),()=>{if(kilit)return;$("j3").disabled=true;sor()});
dugme($("mbg"),()=>{if(kilit||o.son)return;kilit=true;o.kapanis(100)});
sor();o.dongu((dt,t)=>{if(!kilit){sure-=dt;if(sure<=0){sure=0;kilit=true;dus()}}
gor+=(i-gor)*Math.min(1,dt*5);const[g,W,H]=tuval($("mbk"));kutu(g,0,0,W,H,14,"#3b2413");kutu(g,0,H-12,W,12,0,"#9c6b3f");
const P=p=>[W*.2+p*W*.3,H-12-p*(H-62)],en=44;
// gardırop merdivenin tepesinde
kutu(g,W*.5+en-6,50,W*.5-en-4,H-62,5,"#8a5a30");cizgi(g,[[W*.75+en/2-5,56],[W*.75+en/2-5,H-18]],"#5c381c",2);
cizgi(g,[P(0),P(1)],"#dba870",5);cizgi(g,[[P(0)[0]+en,P(0)[1]],[P(1)[0]+en,P(1)[1]]],"#dba870",5);
for(let k=1;k<=12;k++){const[x,y]=P(k/12);cizgi(g,[[x,y],[x+en,y]],GUVENLI.includes(k)?"#5ee08a":k<=i?"#ffd34d":"#e9b77d",GUVENLI.includes(k)?5:3);if(k%2==0)yazi(g,k,x-12,y,10,"#f6e7d2")}
const[x,y]=P(gor/12);kahraman(g,A,x+en/2,y,.45,ruh,t);
yazi(g,UNVAN(i),W*.17,20,15,"#ffd34d",W*.3);yazi(g,"⏱ "+Math.ceil(sure),W*.17,42,14,sure<8?"#ff8a7a":"#f6e7d2");
o.yaz(`Basamak ${i}/12`)})}};

// ---------- o7: Çivi Çakma (hareketli hedef) ----------
const o7={ad:"Çivi Çakma",acik:"Anlamı oku, kayan tahtalardan doğru terimin çivisine çekici indir.",
kapak(g){zemin(g,"#12939a","#06454c");kutu(g,0,72,100,28,0,"#c98d55");for(const y of[80,90])cizgi(g,[[0,y],[34,y+3],[68,y-2],[100,y]],"#8a5a30",2);
cizgi(g,[[34,48],[34,72]],"#dfe5ec",6);kutu(g,26,44,16,6,2,"#dfe5ec");cizgi(g,[[78,62],[76,72]],"#dfe5ec",4);kutu(g,73,59,11,4,1,"#dfe5ec");
g.save();g.translate(52,30);g.rotate(-.6);kutu(g,-4,-2,9,50,4,"#e0a12f");kutu(g,-20,-14,36,18,4,"#2b2f37");cokgen(g,[[16,-14],[28,-20],[24,-8],[16,-4]],"#2b2f37");g.restore();
for(const a of[-2.6,-2,-1.3])cizgi(g,[[34+Math.cos(a)*10,42+Math.sin(a)*10],[34+Math.cos(a)*19,42+Math.sin(a)*19]],"#ffd34d",3)},
oyna(bitir){const o=kur(`<div class="soru" id="mbq"></div><canvas id="mbk" style="height:52dvh;min-height:330px;touch-action:manipulation"></canvas><p class="soluk" id="mbd" style="min-height:20px;overflow-wrap:anywhere"></p>`,bitir),cek=deste(),TOPLAM=12;
let no=0,can=3,cv,hedef=[],sure,kalan,kilit,cekic=null,seri=0;const c=$("mbk");
function yeni(){no++;cv=cek();kilit=false;sure=kalan=Math.max(9,18-no*.7);$("mbq").textContent=ipucu(cv,140);$("mbd").textContent="";
hedef=secenek(cv).map((x,i)=>({x,p:Math.random(),v:(i%2?1:-1)*(.17+Math.random()*.1+no*.012),cak:0,egri:false}))}
function sonraki(ms){if(can<=0||no>=TOPLAM){if(can>0)o.puan+=can*150;o.kapanis(ms)}else o.sonra(ms,yeni)}
c.onpointerdown=e=>{if(kilit||o.son)return;const r=c.getBoundingClientRect(),px=e.clientX-r.left,py=e.clientY-r.top,h=hedef.find(h=>h.kutu&&px>=h.kutu[0]&&px<=h.kutu[0]+h.kutu[2]&&py>=h.kutu[1]&&py<=h.kutu[1]+h.kutu[3]);if(!h||h.egri)return;
cekic={h,t:.35};
if(h.x===cv){kilit=true;seri++;h.cak=.001;o.puan+=100+Math.round(kalan*12)+Math.min(seri,6)*10;$("mbd").textContent="✔ Tam isabet!";sonraki(1000)}
else{seri=0;can--;h.egri=true;$("mbd").textContent="Çivi eğildi, o değil!";if(can<=0){kilit=true;$("mbd").textContent="Doğrusu: "+cv[0];sonraki(1800)}}};
yeni();o.dongu((dt)=>{if(!kilit){kalan-=dt;if(kalan<=0){kalan=0;kilit=true;can--;seri=0;$("mbd").textContent="Süre doldu. Doğrusu: "+cv[0];sonraki(1800)}}
const[g,W,H]=tuval(c);kutu(g,0,0,W,H,16,"#0d565d");for(let x=14;x<W;x+=26)for(let y=20;y<H;y+=26)daire(g,x,y,2.2,"#06353a");
kutu(g,8,5,W-16,7,3,"#ffffff25");kutu(g,8,5,(W-16)*Math.max(0,kalan/sure),7,3,kalan<3?"#ff6a5a":"#ffd34d");
const sb=(H-14)/4,en=Math.min(210,W*.6);
hedef.forEach((h,i)=>{if(!kilit){h.p+=h.v*dt*1.6;if(h.p>1){h.p=1;h.v=-Math.abs(h.v)}if(h.p<0){h.p=0;h.v=Math.abs(h.v)}}
const x=6+(W-12-en)*h.p,y=14+i*sb,th=sb-24;if(h.cak)h.cak=Math.min(1,h.cak+dt*5);
// çivi
const cx=x+en/2,boyu=17*(1-(h.cak||0)*.85),uc=y+22;
if(h.egri)cizgi(g,[[cx,uc],[cx,uc-8],[cx+12,uc-13]],"#dfe5ec",5);else{cizgi(g,[[cx,uc],[cx,uc-boyu]],"#dfe5ec",5);kutu(g,cx-9,uc-boyu-3,18,5,2,"#f4f7fa")}
kutu(g,x,y+21,en,th,8,h.cak?"#7fd08a":h.egri?"#8d6b52":kilit&&h.x===cv?"#ffe08a":"#e6bd85");cizgi(g,[[x+6,y+27],[x+en*.5,y+29],[x+en-6,y+26]],"#8a5a3066",1.5);
let boy=15,s;do{g.font=`800 ${boy}px system-ui,sans-serif`;s=sar(g,h.x[0],en-12)}while(s.length*boy*1.15>th-8&&--boy>8);
s.forEach((q,j)=>yazi(g,q,cx,y+21+th/2+(j-(s.length-1)/2)*boy*1.15+2,boy,"#2a1405",en-8));h.kutu=[x,y,en,th+21]});
if(cekic){cekic.t-=dt;const k=cekic.h.kutu,a=Math.max(0,cekic.t-.18)*7;g.save();g.translate(k[0]+k[2]/2+34,k[1]+12);g.rotate(a);cizgi(g,[[0,0],[-28,-4]],"#e0a12f",7);kutu(g,-40,-18,14,28,4,"#2b2f37");g.restore();if(cekic.t<=0)cekic=null}
o.yaz(`${"❤️".repeat(Math.max(0,can))} · ${no}/${TOPLAM}`)})}};

// ---------- o8: Rende Altındaki Sır (adım adım ipucu, bireysel) ----------
const ODUL=[200,140,90,50];
// Anlam iki parçaya bölünür: önce sondaki bölüm, sonra tamamı açılır.
function ipuclari(c){const tam=ipucu(c,230),w=tam.split(" "),harf=[...c[0].replace(/[^\p{L}\p{N}]/gu,"")].length,soz=c[0].trim().split(/\s+/).length;
return[["Anlamdan bir parça","…"+w.slice(Math.floor(w.length*.55)).join(" ")],["Harf sayısı",`${soz} sözcük, ${harf} harf`],["Anlamın tamamı",tam],["İlk harf",buyuk([...c[0]][0])]]}
const o8={ad:"Rende Altındaki Sır",acik:"Tahtayı rendeledikçe ipuçları açılır; terimi ne kadar az ipucuyla bulursan o kadar çok puan alırsın.",
kapak(g){zemin(g,"#ff7aa8","#a82464");kutu(g,4,66,92,20,3,"#e6bd85");for(const y of[72,79])cizgi(g,[[8,y],[36,y+2],[66,y-2],[92,y]],"#8a5a30",1.5);
cokgen(g,[[34,66],[34,50],[46,46],[84,46],[88,66]],"#6b4222");cizgi(g,[[46,46],[42,32],[50,32]],"#3a220f",7);daire(g,76,42,7,"#3a220f");cizgi(g,[[52,62],[46,72]],"#dfe5ec",4);
g.strokeStyle="#ffe2b0";g.lineWidth=4;for(const[x,y,r]of[[24,46,11],[15,62,7]]){g.beginPath();g.arc(x,y,r,.6,5.6);g.stroke();g.beginPath();g.arc(x+2,y,r*.45,.6,5.6);g.stroke()}yazi(g,"?",64,19,30,"#fff")},
oyna(bitir){const o=kur(`<canvas id="mbk" style="height:96px"></canvas><div class="mb-ipuclari" id="mbl"></div><button class="ana" id="mbi"></button><div class="mb-sik" id="mbs"></div><p class="soluk" id="mbd" style="min-height:20px;overflow-wrap:anywhere"></p>`,bitir),cek=deste(),TOPLAM=10;
let no=0,can=3,cv,l,acik,sure,kilit,seri=0,rende=1,ruh=0;
function ciz(hepsi){$("mbl").innerHTML="";l.forEach(([b,t],i)=>{const p=document.createElement("p"),a=hepsi||i<acik;p.className=a?"acik":"";const k=document.createElement("b");k.textContent=`${i+1}. ${b}: `;p.append(k,a?t:"talaşın altında");$("mbl").append(p)});
$("mbi").disabled=kilit||acik>=l.length;$("mbi").textContent=acik<l.length?`🪚 Rendele: yeni ipucu (ödül ${ODUL[acik]})`:"Bütün ipuçları açık"}
function yeni(){no++;cv=cek();l=ipuclari(cv);acik=1;sure=45;kilit=false;ruh=0;$("mbd").textContent="";$("mbs").innerHTML="";
secenek(cv).forEach(x=>{const b=document.createElement("button");b.textContent=x[0];b.cv=x;b.onclick=()=>sec(x,b);$("mbs").append(b)});ciz()}
function sec(x,b){if(kilit||o.son)return;kilit=true;const d=x===cv;b?.classList.add(d?"d":"y");[...$("mbs").children].find(e=>e.cv===cv)?.classList.add("d");ciz(true);
if(d){seri++;ruh=1;const p=ODUL[acik-1]+Math.round(sure)+Math.min(seri,5)*10;o.puan+=p;$("mbd").textContent=`✔ Sır çözüldü, +${p} puan`}
else{seri=0;can--;ruh=-1;$("mbd").textContent=(b?"Olmadı. ":"Süre doldu. ")+"Doğrusu: "+cv[0]}
if(can<=0||no>=TOPLAM){if(can>0)o.puan+=can*100;o.kapanis(2000)}else o.sonra(d?1200:2400,yeni)}
dugme($("mbi"),()=>{if(kilit||o.son||acik>=l.length)return;acik++;rende=0;ciz()});
yeni();o.dongu((dt,t)=>{if(!kilit){sure-=dt;if(sure<=0){sure=0;sec(null)}}rende=Math.min(1,rende+dt*1.8);
const[g,W,H]=tuval($("mbk"));kutu(g,0,0,W,H,14,"#3b2413");kutu(g,8,H-30,W-16,20,4,"#e6bd85");cizgi(g,[[14,H-20],[W*.4,H-18],[W*.7,H-22],[W-14,H-20]],"#8a5a3088",1.5);
const x=20+(W-90)*(rende<1?rende:0),y=H-30;cokgen(g,[[x,y],[x,y-18],[x+12,y-22],[x+48,y-22],[x+52,y]],"#8a5a30");cizgi(g,[[x+10,y-22],[x+8,y-36],[x+16,y-36]],"#c98d55",7);daire(g,x+42,y-27,7,"#c98d55");
if(rende<1){g.strokeStyle="#ffe2b0";g.lineWidth=3;for(let i=0;i<4;i++){g.beginPath();g.arc(x-6-i*13,y-12-Math.sin(rende*9+i)*14,7-i,0,5.2);g.stroke()}}
kahraman(g,A,W-30,H-6,.6,ruh,t);yazi(g,"⏱ "+Math.ceil(sure),W/2,18,15,sure<10?"#ff8a7a":"#f6e7d2");
o.yaz(`${"❤️".repeat(Math.max(0,can))} · ${no}/${TOPLAM}`)})}};

EKSTRA[A]={o1,o2,o3,o4,o5,o6,o7,o8};
})();
</script>
