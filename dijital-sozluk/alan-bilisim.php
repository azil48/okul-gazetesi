<?php /* Bilişim Teknolojileri alanına özel 8 oyun (o1-o8). oyun.php sayfaya ekler. */ ?>
<script>
(()=>{
const buyuk=s=>String(s).replace(/javascript/gi,"JAVASCRIPT").toLocaleUpperCase("tr"); // İngilizce adda noktalı İ çıkmasın
const YESIL="#4dffa8",MAVI="#5ec8ff",KIRMIZI="#ff5d6c",SARI="#ffd34d",MONO="ui-monospace,Menlo,Consolas,monospace";

const st=document.createElement("style");
st.textContent=`
.bt-mono{font-family:${MONO}}
.bt-w{overflow-wrap:anywhere;min-width:0}
.bt-kasa{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
.bt-kasa button{min-height:96px;padding:4px;font-size:11px;line-height:1.25;overflow-wrap:anywhere;border-radius:8px;border:2px solid #6d7c8f;background:radial-gradient(circle at 50% 50%,#8a99ad 0 6px,#2b3645 7px 14px,#56657a 15px 17px,#263241 18px);color:#fff;transition:transform .15s}
.bt-kasa button.ac{background:#062b1f;border-color:${YESIL};font-family:${MONO};font-size:12px;transform:scale(1.02)}
.bt-kasa button.ac.an{background:#0b2440;border-color:${MAVI};font-family:system-ui;font-weight:400;font-size:11px}
.bt-kasa button.d{background:#3b3108;border-color:${SARI};color:#ffe9a3;opacity:.9}
.bt-kasa button.y{background:#5a1620;border-color:${KIRMIZI}}
.bt-alan{position:relative;overflow:hidden;padding:4px 0}
.bt-posta{background:#f4f7fb;color:#122033;border-radius:14px;overflow:hidden;touch-action:pan-y;cursor:grab;user-select:none;-webkit-user-select:none;position:relative;box-shadow:0 8px 24px #0008}
.bt-posta header{background:#22486f;color:#fff;padding:7px 12px;font-size:12px}
.bt-posta h3{padding:10px 12px 4px;font-size:21px;line-height:1.2;overflow-wrap:anywhere}
.bt-posta p{text-align:left;padding:4px 12px 14px;min-height:96px;font-size:15px}
.bt-posta i{position:absolute;top:42px;right:8px;border:3px solid;border-radius:8px;padding:2px 8px;font-style:normal;font-weight:900;opacity:0;background:#fff}
.bt-sure{height:8px;background:#ffffff22;border-radius:9px;overflow:hidden}.bt-sure u{display:block;height:100%;background:${YESIL}}
.bt-ide{background:#0d1022;border:2px solid #6b5cff;border-radius:12px;padding:10px;font-family:${MONO};font-size:13px}
.bt-yuva{display:flex;flex-wrap:wrap;gap:4px 16px;justify-content:center;margin:8px 0}
.bt-yuva>div{display:flex;gap:3px;justify-content:center;max-width:100%}
.bt-yuva button{width:34px;flex:0 1 34px;min-width:0;height:42px;padding:0;font-family:${MONO};font-size:19px;background:#1b2046;border:0;border-bottom:3px solid #6b5cff;border-radius:4px}
.bt-harf{display:flex;flex-wrap:wrap;gap:6px;justify-content:center;min-height:90px;align-content:flex-start}
.bt-harf button{width:40px;height:44px;padding:0;font-family:${MONO};font-size:19px;border-radius:7px;background:#e9ecff;color:#171a3a;border:0;box-shadow:0 4px 0 #6b5cff}
.bt-harf button:disabled{opacity:.15;box-shadow:none}
.bt-tablo{display:grid;gap:2px;touch-action:none;user-select:none;-webkit-user-select:none;background:#2a170b;padding:5px;border-radius:12px;border:2px solid #b5773b}
.bt-tablo div{aspect-ratio:1;display:grid;place-items:center;background:#6a4527;border-radius:5px;font:800 15px ${MONO};box-shadow:inset 0 -3px #0004;min-width:0}
.bt-tablo div.sec{background:${SARI};color:#201200}
.bt-tablo div.bul{background:linear-gradient(135deg,#8ff7ff,#1d9bd1);color:#03222f}
.bt-tablo div.ip{outline:3px solid #fff;outline-offset:-3px}
.bt-ipuc{list-style:none;font-size:13px;line-height:1.35;display:flex;flex-direction:column;gap:5px}
.bt-ipuc li{background:#ffffff12;border-radius:8px;padding:6px 8px;overflow-wrap:anywhere}
.bt-ipuc li.ok{background:#1f9d5555;border:1px solid #7dffb0}
.bt-yon{display:grid;grid-template-columns:repeat(3,72px);gap:5px;justify-content:center;touch-action:manipulation}
.bt-yon button{padding:8px;min-height:44px;font-size:20px}
.bt-sik{display:flex;flex-direction:column;gap:7px}
.bt-sik button{text-align:left;font-family:${MONO};font-size:14px;overflow-wrap:anywhere;padding:11px}
.bt-uc{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
.bt-uc button{font-size:12px;padding:8px 2px;line-height:1.3}
.bt-kayit{background:#03140f;border:2px solid #2f7d63;border-radius:12px;padding:10px;font:14px/1.45 ${MONO};min-height:150px;overflow-wrap:anywhere}
.bt-kayit div{margin-bottom:6px}.bt-kayit b{color:${YESIL}}
`;
document.head.append(st);

// ---- ortak yardımcılar ----
const sonra=(n,ms,f)=>setTimeout(()=>{if(n==nesil)f()},ms);
function dongu(n,f){let once=null;const adim=t=>{if(n!=nesil)return;const dt=Math.min(.05,(t-(once??t))/1000);once=t;if(f(dt,t)!==false)requestAnimationFrame(adim)};requestAnimationFrame(adim)}
function tuval(c){const r=devicePixelRatio||1,W=c.clientWidth,H=c.clientHeight;if(c.width!==Math.round(W*r)||c.height!==Math.round(H*r)){c.width=Math.round(W*r);c.height=Math.round(H*r)}const g=c.getContext("2d");g.setTransform(r,0,0,r,0,0);return[g,W,H]}
const bitirici=bitir=>{let b=false;return p=>{if(b)return;b=true;document.onkeydown=null;bitir(Math.max(0,Math.min(50000,Math.round(p))))}};
const cikisBagla=()=>dugme($("cik"),()=>{document.onkeydown=null;menu()});
const ust=(...x)=>`<div class="ust">${cikis()}${x.map(i=>`<span id="${i}"></span>`).join("")}</div>`;
const yaz=(id,t)=>{const e=$(id);if(e&&e.textContent!==t)e.textContent=t};
// Metni verilen genişliğe böler (uzun sözcükler de kırılır)
function satirla(g,s,w){const l=[""];for(const k of String(s).split(" ")){let d=l[l.length-1];const aday=d?d+" "+k:k;if(g.measureText(aday).width<=w){l[l.length-1]=aday;continue}if(d)l.push("");for(const h of k){if(g.measureText(l[l.length-1]+h).width>w&&l[l.length-1])l.push("");l[l.length-1]+=h}}return l}
// Harf oyunları için yalnız harf/boşluktan oluşan kısa terimler; yetmezse yedek terimlerle tamamlanır
const YEDEK=[["Veri","İşlenmemiş ham bilgi parçasıdır."],["Sunucu","Ağdaki diğer bilgisayarlara hizmet veren bilgisayardır."],["Dosya","Bilgilerin diskte bir adla saklandığı birimdir."],["Bellek","Bilgilerin tutulduğu depolama donanımıdır."],["Modem","İnternet hattındaki sinyali bilgisayarın anlayacağı biçime çevirir."],["Yazıcı","Belgeleri kâğıda basan çıkış birimidir."],["Tarayıcı","Web sayfalarını görüntüleyen programdır."],["Klavye","Yazı ve komut girmeyi sağlayan tuşlu giriş birimidir."]];
function kisalar(max,adet){const uygun=c=>/^\p{L}+( \p{L}+)*$/u.test(c[0].trim())&&(l=>l>=3&&l<=max)(c[0].replace(/ /g,"").length);
let l=kar(K.filter(uygun));if(l.length<adet)l=l.concat(kar(YEDEK.filter(y=>uygun(y)&&!l.some(c=>buyuk(c[0])===buyuk(y[0])))).slice(0,adet-l.length));
const g=new Set(gorulen());return l.filter(c=>!g.has(c[0])).concat(l.filter(c=>g.has(c[0])))}
function farkli(cek,adet){const s=[];for(let i=0;s.length<Math.min(adet,K.length)&&i<500;i++){const c=cek();if(!s.includes(c))s.push(c)}return s}
function zemin(g,r1,r2){const gr=g.createLinearGradient(0,0,0,100);gr.addColorStop(0,r1);gr.addColorStop(1,r2);g.fillStyle=gr;g.fillRect(0,0,100,100)}
function metin(g,s,x,y,boy,renk,yazi=MONO){g.fillStyle=renk;g.font=`800 ${boy}px ${yazi}`;g.textAlign="center";g.textBaseline="middle";g.fillText(s,x,y);g.textAlign="left";g.textBaseline="alphabetic"}
function virusCiz(g,x,y,r,renk,t,kizgin){for(let i=0;i<10;i++){const a=i*Math.PI/5+t/700,u=r*(1.4+Math.sin(t/200+i)*.08);cizgi(g,[[x,y],[x+Math.cos(a)*u,y+Math.sin(a)*u]],renk,r*.16);daire(g,x+Math.cos(a)*u,y+Math.sin(a)*u,r*.14,renk)}daire(g,x,y,r,renk);daire(g,x-r*.36,y-r*.12,r*.25,"#fff");daire(g,x+r*.36,y-r*.12,r*.25,"#fff");daire(g,x-r*.32,y-r*.08,r*.11,"#200");daire(g,x+r*.32,y-r*.08,r*.11,"#200");
cizgi(g,[[x-r*.65,y-r*.55],[x-r*.15,y-r*.35]],"#300",r*.12);cizgi(g,[[x+r*.65,y-r*.55],[x+r*.15,y-r*.35]],"#300",r*.12);cizgi(g,kizgin?[[x-r*.4,y+r*.5],[x-r*.15,y+r*.32],[x+r*.15,y+r*.5],[x+r*.4,y+r*.32]]:[[x-r*.35,y+r*.45],[x,y+r*.28],[x+r*.35,y+r*.45]],"#300",r*.11)}

// ---- o1: Veri Kasası (hafıza) ----
const o1={ad:"Veri Kasası",acik:"Kasa çekmecelerini aç, her terimi anlamıyla eşleştirip 2 kasanın kilidini kır (3 dakika).",
kapak(g){zemin(g,"#4a3410","#171004");kutu(g,8,8,84,84,8,"#7d8795");kutu(g,13,13,74,74,5,"#b9c2ce");daire(g,48,50,31,"#59636f");daire(g,48,50,26,"#d5dce5");
for(let i=0;i<6;i++){const a=i*Math.PI/3+.3;cizgi(g,[[48,50],[48+Math.cos(a)*22,50+Math.sin(a)*22]],"#e3a21a",4.5);daire(g,48+Math.cos(a)*22,50+Math.sin(a)*22,4,"#ffd34d")}daire(g,48,50,8,"#8a5b00");daire(g,48,50,3,"#ffd34d");
for(const y of[24,66])kutu(g,80,y,13,11,2,"#404a56");metin(g,"0110",30,19,7,"#2b3440")},
oyna(bitir){const n=nesil,cek=deste(),bit=bitirici(bitir),son=Date.now()+180000;let kasa=0,puan=0,seri=0,acik=[],kalan=0,aci=0,hedef=0,adet=6,kilit=true,bitti=false;
ekran(ust("p","k","z")+`<canvas id="c" style="height:84px"></canvas><div class="bt-kasa" id="g"></div><div class="soru bt-w" id="q" style="min-height:62px;font-size:14px">Bir çekmece aç.</div>`);cikisBagla();
function kur(){const s=farkli(cek,6);adet=kalan=s.length;acik=[];$("g").innerHTML="";
kar(s.flatMap(c=>[{c,an:0},{c,an:1}])).forEach(k=>{const b=document.createElement("button");b.setAttribute("aria-label","Kapalı çekmece");b.onclick=()=>sec(b,k);$("g").append(b)});kilit=false}
function kapat(b){b.className="";b.textContent="";b.style.fontSize=""}
function sec(b,k){if(kilit||bitti||b.classList.contains("ac")||b.classList.contains("d"))return;
b.className="ac"+(k.an?" an":"");b.textContent=k.an?ipucu(k.c,55):k.c[0];b.style.fontSize=!k.an&&k.c[0].length>30?"9px":"";$("q").textContent=k.an?ipucu(k.c,200):k.c[0];
acik.push([b,k]);if(acik.length<2)return;kilit=true;const[[b1,k1],[b2,k2]]=acik;acik=[];
if(k1.c===k2.c&&k1.an!==k2.an){seri++;puan+=100+Math.min(5,seri-1)*20;kalan--;hedef+=1.3;[b1,b2].forEach(x=>x.classList.add("d"));$("q").textContent="🔓 "+k1.c[0]+" — sürgü açıldı!";kilit=false;
if(!kalan){kilit=true;puan+=200;if(++kasa<2)sonra(n,1500,kur);else bitisYap("Bütün kasalar açıldı!")}}
else{seri=0;puan=Math.max(0,puan-5);sonra(n,450,()=>{b1.classList.add("y");b2.classList.add("y")});sonra(n,1500,()=>{kapat(b1);kapat(b2);kilit=false})}}
function bitisYap(m_){if(bitti)return;bitti=true;kilit=true;if(kasa>=2)puan+=Math.max(0,Math.ceil((son-Date.now())/1000))*4;$("q").textContent=m_;sonra(n,1800,()=>bit(puan))}
dongu(n,(dt,t)=>{const s=Math.max(0,Math.ceil((son-Date.now())/1000));yaz("p","⭐ "+puan);yaz("k",`Kasa ${Math.min(2,kasa+1)}/2`);if(!bitti)yaz("z","⏱ "+s);
aci+=(hedef-aci)*Math.min(1,dt*6);const[g,W,H]=tuval($("c"));g.fillStyle="#262f3d";g.fillRect(0,0,W,H);for(let x=8;x<W;x+=22){daire(g,x,7,2,"#6d7c8f");daire(g,x,H-7,2,"#6d7c8f")}
const cx=W/2,cy=H/2,ac=adet-kalan;for(let i=0;i<adet;i++){const sol=i<adet/2,y=cy-22+(i%3)*22,u=i<ac?12:44;kutu(g,sol?cx-30-u:cx+30,y-5,u,10,3,i<ac?YESIL:"#c7a23a");daire(g,sol?cx-92:cx+92,y,4,i<ac?YESIL:KIRMIZI)}
daire(g,cx,cy,34,"#8d9bad");daire(g,cx,cy,28,"#c9d2de");for(let i=0;i<6;i++){const a=aci+i*Math.PI/3;cizgi(g,[[cx,cy],[cx+Math.cos(a)*24,cy+Math.sin(a)*24]],"#6a7789",4);daire(g,cx+Math.cos(a)*24,cy+Math.sin(a)*24,4,"#e3a21a")}daire(g,cx,cy,8,kalan?"#4a5666":YESIL);
if(!s&&!bitti)bitisYap("Süre doldu, kasa kilitlendi.")});
kur()}};

// ---- o2: Spam Filtresi (doğru / yanlış) ----
const o2={ad:"Spam Filtresi",acik:"Terim ile anlamı tutan e-postayı sağa (Gelen Kutusu), tutmayanı sola (Spam) kaydır; süre gittikçe kısalır.",
kapak(g){g.fillStyle="#c62f45";g.fillRect(0,0,50,100);g.fillStyle="#178a52";g.fillRect(50,0,50,100);
metin(g,"✗",15,18,22,"#fff","system-ui");metin(g,"✓",85,18,22,"#fff","system-ui");
g.save();g.translate(50,52);g.rotate(-.13);kutu(g,-32,-21,64,44,4,"#fff");cizgi(g,[[-30,-19],[0,5],[30,-19]],"#22486f",3);cizgi(g,[[-30,21],[-9,0]],"#9db0c6",2);cizgi(g,[[30,21],[9,0]],"#9db0c6",2);daire(g,28,-19,8,"#ffb020");metin(g,"!",28,-18,11,"#3a2500");g.restore();
cizgi(g,[[22,85],[8,85],[13,80]],"#fff",3);cizgi(g,[[8,85],[13,90]],"#fff",3);cizgi(g,[[78,85],[92,85],[87,80]],"#fff",3);cizgi(g,[[92,85],[87,90]],"#fff",3)},
oyna(bitir){const n=nesil,cek=deste(),bit=bitirici(bitir),TUR=20;let no=0,puan=0,can=3,seri=0,sure=12,kalan=0,dogru,cv,acik=false,bitti=false,ucan=[];
ekran(ust("p","k","c")+`<div class="bt-sure"><u id="z"></u></div><div class="bt-alan" id="a"></div><div class="iki"><button id="sol" style="background:#8c2233">⬅ 🗑 Spam<br><small>Yanlış</small></button><button id="sag" style="background:#146c43">📥 Gelen ➡<br><small>Doğru</small></button></div><p id="h" class="soluk bt-w" style="min-height:42px">Anlam bu terime ait mi?</p><canvas id="c3" style="height:70px"></canvas>`);cikisBagla();
let kart;
function sor(){if(bitti)return;if(no>=TUR||can<=0)return son();no++;cv=cek();dogru=Math.random()<.5;const dig=kar(K.filter(x=>x!==cv&&x[1]!==cv[1]))[0];if(!dig)dogru=true;
$("a").innerHTML=`<div class="bt-posta"><header>Kimden: sozluk@okul · İleti ${no}/${TUR}</header><i style="color:#146c43">DOĞRU</i><i style="color:#c62f45">SPAM</i><h3>${esc(cv[0])}</h3><p class="bt-w">${esc(ipucu(dogru?cv:dig,170))}</p></div>`;
kart=$("a").firstChild;sure=Math.max(4.5,12-(no-1)*.45);kalan=sure;acik=true;
let bx=null,dx=0;const[dm,sm]=kart.querySelectorAll("i");
const ciz=()=>{kart.style.transform=`translateX(${dx}px) rotate(${dx/22}deg)`;dm.style.opacity=Math.max(0,Math.min(1,dx/70));sm.style.opacity=Math.max(0,Math.min(1,-dx/70))};
kart.onpointerdown=e=>{if(n!=nesil||!acik)return;bx=e.clientX;kart.setPointerCapture(e.pointerId)};
kart.onpointermove=e=>{if(n!=nesil||bx===null||!acik)return;dx=e.clientX-bx;ciz()};
kart.onpointerup=kart.onpointercancel=()=>{if(n!=nesil||bx===null)return;bx=null;if(acik&&Math.abs(dx)>70)cevap(dx>0);else{dx=0;ciz()}}}
function cevap(e){if(!acik||bitti)return;acik=false;const ok=e===dogru;
if(e!==null){kart.style.transition="transform .3s,opacity .3s";kart.style.transform=`translateX(${e?130:-130}%) rotate(${e?14:-14}deg)`;kart.style.opacity=0;ucan.push({sag:e,t:0})}
if(ok){seri++;puan+=30+Math.ceil(kalan*4)+Math.min(seri,5)*5;$("h").textContent="✔ Doğru ayıkladın!"}
else{seri=0;can--;$("h").textContent=(e===null?"⌛ Süre doldu. ":"✘ Yanlış. ")+(dogru?`“${cv[0]}” anlamı doğruydu.`:`“${cv[0]}”: ${ipucu(cv,90)}`)}
sonra(n,ok?700:2300,sor)}
function son(){bitti=true;acik=false;$("a").innerHTML=`<p class="soru" style="text-align:center">${can>0?"Posta kutun tertemiz! 🛡":"Sisteme spam sızdı!"}</p>`;sonra(n,1600,()=>bit(puan))}
dugme($("sol"),()=>cevap(false));dugme($("sag"),()=>cevap(true));
document.onkeydown=e=>{if(n!=nesil)return;if(e.key=="ArrowLeft")cevap(false);if(e.key=="ArrowRight")cevap(true)};
dongu(n,(dt,t)=>{if(acik){kalan-=dt;if(kalan<=0){kalan=0;cevap(null)}}const z=$("z");z.style.width=100*kalan/sure+"%";z.style.background=kalan<sure*.3?KIRMIZI:YESIL;
yaz("p","⭐ "+puan);yaz("k",seri>1?"🔥 "+seri:"");yaz("c","🛡".repeat(Math.max(0,can)));
const[g,W,H]=tuval($("c3"));g.clearRect(0,0,W,H);
kutu(g,12,22,54,40,6,"#7a2030");kutu(g,8,16,62,9,3,KIRMIZI);metin(g,"SPAM",39,44,12,"#fff");kutu(g,W-70,30,58,32,6,"#14603c");cizgi(g,[[W-70,34],[W-52,34],[W-48,44],[W-34,44],[W-30,34],[W-12,34]],YESIL,3);metin(g,"GELEN",W-41,54,11,"#fff");
cizgi(g,[[82,56],[W-82,56]],"#ffffff33",4);for(let x=86+(t/30)%22;x<W-86;x+=22)daire(g,x,56,2,MAVI);
ucan=ucan.filter(u=>(u.t+=dt*2)<1);for(const u of ucan){const hx=u.sag?W-41:39,x=W/2+(hx-W/2)*u.t,y=45-Math.sin(u.t*Math.PI)*34;kutu(g,x-12,y-8,24,17,2,"#fff");cizgi(g,[[x-11,y-7],[x,y+2],[x+11,y-7]],"#22486f",2)}});
sor()}};

// ---- o3: Kod Derleme (harf dizme) ----
const o3={ad:"Kod Derleme",acik:"Karışık karakter bloklarını doğru sıraya diz, terimi derle: 8 modül, 2 dakika, 3 hata hakkı.",
kapak(g){zemin(g,"#2c2475","#0c0a26");kutu(g,7,10,86,56,6,"#141233");kutu(g,7,10,86,11,6,"#453aa8");for(const[i,r]of[KIRMIZI,SARI,YESIL].entries())daire(g,14+i*7,15.5,2.3,r);
[[13,28,16,"#ff7ab8"],[32,28,34,"#8ab4ff"],[19,36,22,YESIL],[45,36,28,SARI],[19,44,40,"#8ab4ff"],[13,52,10,"#ff7ab8"],[27,52,24,YESIL]].forEach(([x,y,w,r])=>kutu(g,x,y,w,4,2,r));metin(g,"{ }",77,54,14,"#b7adff");
[["O",22,80,-.2],["K",43,75,.15],["D",64,82,-.08]].forEach(([h,x,y,a])=>{g.save();g.translate(x,y);g.rotate(a);kutu(g,-9,-7,18,19,4,"#8d7dff");kutu(g,-9,-10,18,18,4,"#f0efff");metin(g,h,0,0,12,"#1d1750");g.restore()});metin(g,"▶",86,78,15,YESIL,"system-ui")},
oyna(bitir){const n=nesil,bit=bitirici(bitir),l=kisalar(14,8),TOP=Math.min(8,l.length),son=Date.now()+120000;let no=0,puan=0,can=3,yapilan=0,cv,taslar,uzun,yuva,kilit=true,bitti=false,ruh=0,ipSay=0;
ekran(ust("p","c","z")+`<canvas id="c3" style="height:92px"></canvas><div class="soru bt-w" id="q"></div><div class="bt-ide"><span style="color:#ff7ab8">string</span> terim = "<div class="bt-yuva" id="y"></div>";<div id="h" class="bt-w" style="color:#9a94d6;min-height:36px"></div></div><div class="bt-harf" id="t"></div><div class="iki"><button id="ip">💡 Harf aç (-30)</button><button id="pas">⏭ Atla</button></div>`);cikisBagla();
function sor(){if(bitti)return;if(no>=TOP)return son_("Proje tamamlandı! 🚀");cv=l[no++];isaretle(cv[0]);ipSay=0;ruh=0;kilit=false;
const s=[...buyuk(cv[0].trim())],harfler=s.filter(c=>c!==" ");uzun=harfler.length;let karisik;for(let i=0;i<9;i++){karisik=kar(harfler.map(h=>({h,kul:false})));if(karisik.map(x=>x.h).join("")!==harfler.join(""))break}
yuva=s.map(c=>c===" "?{bos:true}:{d:c,tas:null,sabit:false});taslar=karisik;
$("q").textContent=ipucu(cv);$("h").textContent="// karakterlere dokun";$("t").innerHTML="";
taslar.forEach(x=>{const b=document.createElement("button");b.textContent=x.h;x.b=b;b.onclick=()=>koy(x);$("t").append(b)});ciz_()}
function ciz_(){$("y").innerHTML="";let grup=null;const yeniGrup=()=>{grup=document.createElement("div");$("y").append(grup)};yeniGrup();yuva.forEach(y=>{if(y.bos){yeniGrup();return}const b=document.createElement("button");b.textContent=y.tas?y.tas.h:"";if(y.sabit)b.className="d";b.onclick=()=>{if(kilit||y.sabit||!y.tas)return;birak(y);ciz_()};grup.append(b)})}
function birak(y){if(!y.tas)return;y.tas.kul=false;y.tas.b.disabled=false;y.tas=null}
function koy(x){if(kilit||x.kul)return;const y=yuva.find(y=>!y.bos&&!y.tas);if(!y)return;y.tas=x;x.kul=true;x.b.disabled=true;ciz_();kontrol()}
function kontrol(){if(yuva.some(y=>!y.bos&&!y.tas))return;kilit=true;
if(yuva.every(y=>y.bos||y.tas.h===y.d)){yapilan++;ruh=1;puan+=Math.max(30,100+uzun*10-ipSay*30);m.querySelectorAll("#y button").forEach(e=>e.classList.add("d"));$("h").textContent=`✔ Derleme başarılı: ${cv[0]}`;sonra(n,1300,sor)}
else{can--;ruh=-1;m.querySelectorAll("#y button").forEach(e=>e.classList.add("y"));$("h").textContent="✘ Söz dizimi hatası! Tekrar dene.";
sonra(n,1100,()=>{if(can<=0){$("h").textContent=`✘ Derleme durdu. Doğrusu: ${cv[0]}`;return son_("Hata hakkın bitti.")}yuva.forEach(y=>{if(!y.sabit&&!y.bos)birak(y)});ruh=0;kilit=false;ciz_()})}}
function son_(t){if(bitti)return;bitti=true;kilit=true;if(yapilan===TOP&&TOP)puan+=Math.max(0,Math.ceil((son-Date.now())/1000))*3;$("q").textContent=t;sonra(n,1800,()=>bit(puan))}
dugme($("ip"),()=>{if(kilit)return;const y=yuva.find(y=>!y.bos&&(!y.tas||y.tas.h!==y.d));if(!y)return;birak(y);
let x=taslar.find(x=>!x.kul&&x.h===y.d);if(!x){const o=yuva.find(o=>!o.bos&&!o.sabit&&o!==y&&o.tas&&o.tas.h===y.d&&o.d!==y.d);if(!o)return;x=o.tas;o.tas=null}
y.tas=x;y.sabit=true;x.kul=true;x.b.disabled=true;ipSay++;ciz_();kontrol()});
dugme($("pas"),()=>{if(kilit)return;kilit=true;$("h").textContent=`// atlandı: ${cv[0]}`;sonra(n,1300,sor)});
dongu(n,(dt,t)=>{const s=Math.max(0,Math.ceil((son-Date.now())/1000));yaz("p","⭐ "+puan);yaz("c","❤️".repeat(Math.max(0,can)));if(!bitti)yaz("z","⏱ "+s);
const[g,W,H]=tuval($("c3"));g.fillStyle="#141233";g.fillRect(0,0,W,H);const sol=78,bw=(W-sol-12)/4;
for(let i=0;i<8;i++){const x=sol+(i%4)*bw,y=10+(i/4|0)*34,ok=i<yapilan;kutu(g,x+2,y,bw-4,28,5,ok?"#1f9d55":i>=TOP?"#1c1a3a":"#2b2763");metin(g,ok?"✓":"M"+(i+1),x+bw/2,y+15,12,ok?"#fff":"#8d86d6");if(i===yapilan&&!bitti){g.strokeStyle=SARI;g.lineWidth=2;g.strokeRect(x+2,y,bw-4,28)}}
cizgi(g,[[sol,H-7],[W-12,H-7]],"#ffffff22",4);if(yapilan)cizgi(g,[[sol,H-7],[sol+(W-12-sol)*yapilan/8,H-7]],YESIL,4);
kahraman(g,"Bilişim",40,H-5,.68,ruh,t);
if(!s&&!bitti){kilit=true;son_("Süre doldu!")}});
sor()}};

// ---- o4: Veri Madeni (kelime avı) ----
const o4={ad:"Veri Madeni",acik:"Anlamları oku, harf kayalarının içine gömülü terimleri kazı: ilk harften son harfe sürükle ya da iki uca dokun.",
kapak(g){zemin(g,"#e08a2e","#4a2108");for(let i=0;i<4;i++)for(let j=0;j<4;j++){kutu(g,8+i*16,30+j*16,15,15,3,j===i?"#8ff0ff":"#7a4a24");metin(g,"KAZVBERXTMİOSLUQ"[j*4+i],15.5+i*16,38+j*16,9,j===i?"#06303c":"#ffd9a8")}
cizgi(g,[[66,42],[89,19]],"#5b3310",5);cizgi(g,[[75,12],[88,16],[96,30]],"#e6edf5",6);
for(const[x,y,r]of[[20,17,9],[41,13,6]]){g.fillStyle="#8ff0ff";g.beginPath();g.moveTo(x-r,y);g.lineTo(x-r/2,y-r*.7);g.lineTo(x+r/2,y-r*.7);g.lineTo(x+r,y);g.lineTo(x,y+r);g.fill();cizgi(g,[[x-r,y],[x+r,y]],"#1d9bd1",1.5)}},
oyna(bitir){const n=nesil,bit=bitirici(bitir),aday=kisalar(10,6),son=Date.now()+180000;
const soz=aday.map(c=>({c,w:[...buyuk(c[0]).replace(/ /g,"")]}));const N=Math.max(9,...soz.slice(0,6).map(s=>s.w.length)),G=Array(N*N).fill(""),yer=[];
for(const s of soz){if(yer.length>=6)break;if(s.w.length>N)continue;
for(let dene_=0;dene_<300;dene_++){const[dx,dy]=[[1,0],[0,1],[1,1]][Math.random()*(dene_>150?3:2.4)|0],x=Math.random()*(N-dx*(s.w.length-1))|0,y=Math.random()*(N-dy*(s.w.length-1))|0,h=s.w.map((_,i)=>(y+dy*i)*N+x+dx*i);
if(h.every((k,i)=>!G[k]||G[k]===s.w[i])&&h.some(k=>!G[k])){h.forEach((k,i)=>G[k]=s.w[i]);yer.push({...s,h,ok:false});isaretle(s.c[0]);break}}}
const abc="ABCDEFGHIİKLMNOPRSTUVYZÇĞÖŞÜ";G.forEach((h,i)=>{if(!h)G[i]=abc[Math.random()*abc.length|0]});
let puan=0,bulunan=0,bas=null,ilk=null,surukle=false,bitti=false,kazi=[];
ekran(ust("p","k","z")+`<canvas id="c3" style="height:52px"></canvas><div class="bt-tablo" id="g" style="grid-template-columns:repeat(${N},minmax(0,1fr))">${G.map((h,i)=>`<div data-i="${i}">${h}</div>`).join("")}</div><button id="ip">🔦 Fener tut (-25)</button><ol class="bt-ipuc">${yer.map((s,i)=>`<li id="l${i}">⛏ ${esc(ipucu(s.c,110))} <b>(${s.w.length} harf)</b></li>`).join("")}</ol>`);cikisBagla();
const tab=$("g"),H=[...tab.children];
function hat_(a,b){const x=a%N,y=a/N|0,dx=b%N-x,dy=(b/N|0)-y,u=Math.max(Math.abs(dx),Math.abs(dy));if(dx&&dy&&Math.abs(dx)!==Math.abs(dy))return[a];return[...Array(u+1)].map((_,i)=>(y+Math.sign(dy)*i)*N+x+Math.sign(dx)*i)}
const boya=l=>H.forEach((e,i)=>e.classList.toggle("sec",l.includes(i)));
function dene(a,b){const h=hat_(a,b),s=h.map(i=>G[i]).join(""),ters=[...s].reverse().join("");const v=yer.find(v=>!v.ok&&(v.w.join("")===s||v.w.join("")===ters));
boya([]);if(!v||bitti)return;v.ok=true;bulunan++;puan+=80+v.w.length*10;h.forEach(i=>{H[i].classList.add("bul");H[i].classList.remove("ip")});const li=$("l"+yer.indexOf(v));li.className="ok";li.textContent="💎 "+v.c[0]+" — "+ipucu(v.c,110);kazi.push({t:0});
if(bulunan===yer.length){puan+=Math.max(0,Math.ceil((son-Date.now())/1000))*3;kapat()}}
function kapat(){if(bitti)return;bitti=true;yer.filter(v=>!v.ok).forEach(v=>v.h.forEach(i=>H[i].classList.add("ip")));sonra(n,2000,()=>bit(puan))}
const altinda=e=>{const k=document.elementFromPoint(e.clientX,e.clientY);return k&&k.parentNode===tab?+k.dataset.i:null};
tab.onpointerdown=e=>{if(n!=nesil||bitti)return;const i=altinda(e);if(i===null)return;e.preventDefault();tab.setPointerCapture(e.pointerId);bas=i;surukle=false;boya([i])};
tab.onpointermove=e=>{if(n!=nesil||bas===null)return;const i=altinda(e);if(i===null)return;if(i!==bas)surukle=true;boya(hat_(bas,i))};
tab.onpointerup=e=>{if(n!=nesil||bas===null)return;const i=altinda(e)??bas;
if(surukle&&i!==bas){ilk=null;dene(bas,i)}else if(ilk===null||ilk===bas){ilk=ilk===bas?null:bas;boya(ilk===null?[]:[ilk])}else{dene(ilk,bas);ilk=null}bas=null};
tab.onpointercancel=()=>{if(n!=nesil)return;bas=null;boya([])};
dugme($("ip"),()=>{if(bitti)return;const v=kar(yer.filter(v=>!v.ok&&!H[v.h[0]].classList.contains("ip")))[0];if(!v)return;puan=Math.max(0,puan-25);H[v.h[0]].classList.add("ip");H[v.h[0]].scrollIntoView({block:"nearest"})});
dongu(n,(dt,t)=>{const s=Math.max(0,Math.ceil((son-Date.now())/1000));yaz("p","⭐ "+puan);yaz("k","💎 "+bulunan+"/"+yer.length);if(!bitti)yaz("z","⏱ "+s);
const[g,W,Y]=tuval($("c3"));g.fillStyle="#3a1f0c";g.fillRect(0,0,W,Y);for(let i=0;i<30;i++)daire(g,(i*47)%W,(i*29)%Y,1.5,"#ffffff22");
cizgi(g,[[0,Y-8],[W,Y-8]],"#8a6a4a",3);for(let x=6;x<W;x+=18)cizgi(g,[[x,Y-10],[x-4,Y-3]],"#6b4a2c",3);
const ax=20+(W-90)*(yer.length?bulunan/yer.length:0)+Math.sin(t/600)*3;g.fillStyle="#fff6a022";g.beginPath();g.moveTo(ax+53,Y-25);g.lineTo(ax+120,Y-46);g.lineTo(ax+120,Y-6);g.fill();
kutu(g,ax,Y-32,52,19,4,"#8b97a6");kutu(g,ax+4,Y-37,44,7,3,"#5a6675");for(let i=0;i<bulunan;i++)daire(g,ax+9+i*7,Y-35-(i%2)*3,4,"#8ff0ff");daire(g,ax+12,Y-11,5,"#222");daire(g,ax+40,Y-11,5,"#222");daire(g,ax+53,Y-25,4,"#fff6a0");
kazi=kazi.filter(k=>(k.t+=dt)<1.2);for(const k of kazi)for(let i=0;i<8;i++){const a=i*.78;daire(g,ax+26+Math.cos(a)*k.t*50,Y-30+Math.sin(a)*k.t*30,3*(1-k.t/1.2),"#8ff0ff")}
if(!s&&!bitti)kapat()})}};

// ---- o5: Veri Yılanı ----
const o5={ad:"Veri Yılanı",acik:"Ağ kablosu yılanını yönlendir, anlamı verilen terimin harf paketlerini sırayla topla; yanlış harf virüstür!",
kapak(g){zemin(g,"#0fbf8f","#056a55");for(let i=10;i<100;i+=18){cizgi(g,[[i,0],[i,100]],"#ffffff30",1);cizgi(g,[[0,i],[100,i]],"#ffffff30",1)}
const y=[[14,82],[32,82],[50,82],[50,64],[50,46],[32,46],[32,28],[50,28],[66,28]];cizgi(g,y,"#10233f",13);cizgi(g,y,"#3aa0ff",8);
kutu(g,62,19,20,18,4,"#dfe8f2");kutu(g,79,22,8,12,2,"#e0b23a");daire(g,70,25,2.5,"#10233f");daire(g,70,32,2.5,"#10233f");
for(const[h,x,yy]of[["A",84,62],["Ğ",18,16],["V",74,84]]){kutu(g,x-8,yy-8,16,16,3,"#ffd34d");metin(g,h,x,yy+1,11,"#2a1a00")}},
oyna(bitir){const n=nesil,bit=bitirici(bitir),l=kisalar(10,8),son=Date.now()+180000,S=11,T=11;let no=0,puan=0,can=3,govde,yon,sira,kelime,sira_i=0,harfler=[],bekle=1.5,sayac=0,bitti=false,mesaj="",mesajSure=0,cv,boy=3;
ekran(ust("p","c","z")+`<div class="soru bt-w" id="q" style="min-height:56px;font-size:14px"></div><p id="h" class="bt-mono bt-w" style="font-size:20px;letter-spacing:2px;min-height:28px"></p><canvas id="c3" style="height:min(46dvh,100vw - 28px);touch-action:none"></canvas><div class="bt-yon"><span></span><button id="yu" aria-label="Yukarı">▲</button><span></span><button id="so" aria-label="Sol">◀</button><button id="as" aria-label="Aşağı">▼</button><button id="sa" aria-label="Sağ">▶</button></div><p class="soluk">Ok düğmeleri ya da alanda kaydırma</p>`);cikisBagla();
function dogur(){govde=[];for(let i=0;i<boy;i++)govde.push([(3-i+S)%S,5]);yon=[1,0];sira=[]}
const dolu=(x,y)=>govde.some(p=>p[0]===x&&p[1]===y)||harfler.some(h=>h.x===x&&h.y===y);
function bosYer(){const l_=[],[hx,hy]=govde[0];for(let x=0;x<S;x++)for(let y=0;y<T;y++)if(!dolu(x,y)&&Math.abs(x-hx)+Math.abs(y-hy)>2&&!(yon[0]&&y===hy)&&!(yon[1]&&x===hx))l_.push([x,y]);return l_.length?l_[Math.random()*l_.length|0]:null}
function dagit(){harfler=[];const d=kelime[sira_i],abc=[..."AEİKLMNORSTUBDÇŞY"].filter(h=>h!==d);[d,...kar(abc).slice(0,3)].forEach(h=>{const y=bosYer();if(y)harfler.push({h,x:y[0],y:y[1]})})}
function sor(){cv=l[no++%l.length];isaretle(cv[0]);kelime=[...buyuk(cv[0]).replace(/ /g,"")];sira_i=0;$("q").textContent=ipucu(cv,120);dagit();goster()}
function goster(){$("h").textContent=kelime.map((h,i)=>i<sira_i?h:"_").join("")}
function kapat(t){if(bitti)return;bitti=true;document.onkeydown=null;mesaj=t;sonra(n,2000,()=>bit(puan))}
function hata(t){can--;mesaj=t;mesajSure=1.6;if(can<=0)return kapat("Bağlantı koptu! Terim: "+cv[0]);boy=Math.min(govde.length,7);dogur();bekle=1.6;dagit()}
function cevir(x,y){if(bitti)return;const onceki=sira.length?sira[sira.length-1]:yon;if((x===-onceki[0]&&y===-onceki[1])||(x===onceki[0]&&y===onceki[1]))return;if(sira.length<2)sira.push([x,y])}
function adim(){if(sira.length)yon=sira.shift();const x=(govde[0][0]+yon[0]+S)%S,y=(govde[0][1]+yon[1]+T)%T;
if(govde.slice(0,-1).some(p=>p[0]===x&&p[1]===y))return hata("Kablo düğümlendi!");
const i=harfler.findIndex(h=>h.x===x&&h.y===y);
if(i>=0&&harfler[i].h!==kelime[sira_i])return hata(`Virüs paketi “${harfler[i].h}”!`);
govde.unshift([x,y]);if(i<0){govde.pop();return}
sira_i++;puan+=15;goster();
if(sira_i>=kelime.length){puan+=100;mesaj="✔ "+cv[0];mesajSure=1.4;sor()}else dagit()}
[["yu",0,-1],["as",0,1],["so",-1,0],["sa",1,0]].forEach(([id,x,y])=>$(id).onpointerdown=e=>{e.preventDefault();if(n==nesil)cevir(x,y)});
const c=$("c3");let bx=null,by;c.onpointerdown=e=>{bx=e.clientX;by=e.clientY;c.setPointerCapture(e.pointerId)};
c.onpointermove=e=>{if(n!=nesil||bx===null)return;const dx=e.clientX-bx,dy=e.clientY-by;if(Math.max(Math.abs(dx),Math.abs(dy))<24)return;Math.abs(dx)>Math.abs(dy)?cevir(Math.sign(dx),0):cevir(0,Math.sign(dy));bx=e.clientX;by=e.clientY};
c.onpointerup=c.onpointercancel=()=>bx=null;
document.onkeydown=e=>{if(n!=nesil)return;const v={ArrowUp:[0,-1],ArrowDown:[0,1],ArrowLeft:[-1,0],ArrowRight:[1,0]}[e.key];if(v){e.preventDefault();cevir(...v)}};
dogur();sor();
dongu(n,(dt,t)=>{const s=Math.max(0,Math.ceil((son-Date.now())/1000));yaz("p","⭐ "+puan);yaz("c","❤️".repeat(Math.max(0,can)));
if(!bitti){yaz("z","⏱ "+s);if(bekle>0)bekle-=dt;else{sayac+=dt;const hiz=Math.max(.24,.42-no*.015);if(sayac>=hiz){sayac=0;adim()}}if(!s)kapat("Süre doldu!")}
const[g,W,H]=tuval(c),b=Math.min(W/S,H/T),ox=(W-b*S)/2,oy=(H-b*T)/2,P=([x,y])=>[ox+x*b+b/2,oy+y*b+b/2];
g.clearRect(0,0,W,H);kutu(g,ox,oy,b*S,b*T,6,"#04221c");for(let x=0;x<S;x++)for(let y=0;y<T;y++)daire(g,...P([x,y]),1.2,"#4dffa844");
for(const h of harfler){const[x,y]=P([h.x,h.y]),r=b*.44+Math.sin(t/200+h.x)*.6;kutu(g,x-r,y-r,r*2,r*2,4,"#ffd34d");metin(g,h.h,x,y+1,b*.62,"#2a1a00")}
for(let i=govde.length-1;i>0;i--){const a=govde[i],z=govde[i-1];if(Math.abs(a[0]-z[0])+Math.abs(a[1]-z[1])===1)cizgi(g,[P(a),P(z)],"#1f6fbf",b*.6);const[x,y]=P(a);daire(g,x,y,b*.3,i%2?"#3aa0ff":"#5cc2ff")}
const[hx,hy]=P(govde[0]);g.save();g.translate(hx,hy);g.rotate(Math.atan2(yon[1],yon[0]));kutu(g,-b*.45,-b*.42,b*.8,b*.84,4,"#eaf2fb");kutu(g,b*.3,-b*.25,b*.22,b*.5,2,"#e0b23a");daire(g,b*.05,-b*.18,b*.1,"#10233f");daire(g,b*.05,b*.18,b*.1,"#10233f");g.restore();
if(!bitti&&(mesajSure-=dt)<=0)mesaj="";if(mesaj||bekle>0){g.font="700 14px system-ui";const s_=satirla(g,mesaj||"Hazır ol…",b*S-20);kutu(g,ox+4,oy+4,b*S-8,s_.length*18+10,6,"#000c");s_.forEach((x,i)=>metin(g,x,W/2,oy+18+i*18,14,"#fff","system-ui"))}})}};

// ---- o6: Yönetici Yetkisi (12 basamak) ----
const o6={ad:"Yönetici Yetkisi",acik:"12 güvenlik katmanını geçip misafir hesabından yöneticiliğe yüksel; 3 jokerin var, 4. ve 8. basamak güvencelidir.",
kapak(g){zemin(g,"#7b2fbf","#1f0a38");for(let i=0;i<6;i++){kutu(g,6+i*15,82-i*9,13,14+i*9,2,i==5?"#ffd34d":"#b58cf0");kutu(g,8+i*15,85-i*9,9,2,1,"#ffffff88")}
g.fillStyle="#ffd34d";g.beginPath();[[62,34],[59,12],[68,22],[76,7],[84,22],[93,12],[90,34]].forEach(p=>g.lineTo(...p));g.fill();kutu(g,62,35,28,5,2,"#e0a400");for(const x of[68,76,84])daire(g,x,29,2.5,"#e0387a");
daire(g,23,27,11,"#fff");daire(g,23,27,4.5,"#4b1b7c");cizgi(g,[[31,33],[47,47]],"#fff",5);cizgi(g,[[41,42],[36,47]],"#fff",5);cizgi(g,[[47,47],[42,52]],"#fff",5)},
oyna(bitir){const n=nesil,cek=deste(),bit=bitirici(bitir),PUAN=[100,200,300,500,1000,2000,3000,5000,7500,10000,15000,25000],UNVAN=["Misafir","Ziyaretçi","Stajyer","Kullanıcı","Güçlü Kullanıcı","Destek Uzmanı","Teknisyen","Web Sorumlusu","Veri Tabanı Sorumlusu","Ağ Uzmanı","Güvenlik Uzmanı","Sistem Sorumlusu","YÖNETİCİ"];
let seviye=0,cv,kilit=true,bitti=false,kalan=45,ruh=0;const joker={yari:true,forum:true,yeni:true};
ekran(ust("p","k","z")+`<canvas id="c3" style="height:142px"></canvas><div class="soru bt-w" id="q"></div><div class="bt-sik" id="sk"></div><div class="bt-uc"><button id="j1">🛡 Tarama<br>½ yarı yarıya</button><button id="j2">💬 Forum<br>oylaması</button><button id="j3">🔄 Yeniden<br>başlat (soru)</button></div><p id="h" class="soluk bt-w" style="min-height:40px"></p>`);cikisBagla();
const guvence=()=>seviye>=8?PUAN[7]:seviye>=4?PUAN[3]:0;
function sor(){const onceki=cv;cv=cek();for(let i=0;i<5&&cv===onceki;i++)cv=cek();kilit=false;kalan=45;ruh=0;$("h").textContent=`${seviye+1}. katman · değeri ${PUAN[seviye]} puan`;$("q").textContent=ipucu(cv,220);$("sk").innerHTML="";
secenek(cv).forEach((x,i)=>{const b=document.createElement("button");b.textContent="ABCD"[i]+") "+x[0];b.c=x;b.onclick=()=>cevap(b);$("sk").append(b)})}
function cevap(b){if(kilit||bitti)return;kilit=true;if(b)b.classList.add("sec");$("h").textContent="Yetki denetleniyor…";
sonra(n,900,()=>{const d=b&&b.c===cv;[...$("sk").children].forEach(e=>{e.classList.remove("sec");if(e.c===cv)e.classList.add("d")});
if(d){seviye++;ruh=1;$("h").textContent=`✔ Erişim onaylandı: ${UNVAN[seviye]}`;if(seviye>=12)return son_(PUAN[11],"👑 Tebrikler, artık yöneticisin!");sonra(n,1500,sor)}
else{if(b)b.classList.add("y");ruh=-1;son_(guvence(),(b?"⛔ Erişim reddedildi.":"⌛ Oturum zaman aşımına uğradı.")+` Güvenceli puan: ${guvence()}`)}})}
function son_(p,t){bitti=true;kilit=true;$("h").textContent=t;sonra(n,2600,()=>bit(p))}
const kullan=(ad,id,f)=>dugme($(id),()=>{if(kilit||!joker[ad])return;joker[ad]=false;$(id).disabled=true;f()});
kullan("yari","j1",()=>kar([...$("sk").children].filter(e=>e.c!==cv)).slice(0,2).forEach(e=>{e.disabled=true;e.style.textDecoration="line-through"}));
kullan("forum","j2",()=>{const l=[...$("sk").children].filter(e=>!e.disabled),d=Math.round(Math.max(35,78-seviye*3.5)+Math.random()*10);let kal=100-d;const y=l.filter(e=>e.c!==cv);
const oy=y.map((e,i)=>{const p=i===y.length-1?kal:Math.round(Math.random()*kal);kal-=p;return p});l.forEach(e=>{e.textContent+=`  — %${e.c===cv?d:oy[y.indexOf(e)]}`})});
kullan("yeni","j3",sor);
dongu(n,(dt,t)=>{if(!kilit&&!bitti){kalan-=dt;if(kalan<=0){kalan=0;cevap(null)}}
yaz("p","⭐ "+(seviye?PUAN[seviye-1]:0));yaz("k",`Katman ${Math.min(12,seviye+1)}/12`);yaz("z","⏱ "+Math.ceil(kalan));
const[g,W,H]=tuval($("c3"));g.fillStyle="#1d0b33";g.fillRect(0,0,W,H);const bw=(W-52)/12,x0=40;
for(let i=0;i<12;i++){const h=12+i*4.5,x=x0+i*bw,y=H-8-h,ok=i<seviye;kutu(g,x+1,y,bw-2,h,3,ok?"#8b5cf6":i===seviye?"#4b2a78":"#2e1850");if(i===3||i===7||i===11)kutu(g,x+1,y,bw-2,4,2,SARI);for(let k=8;k<h-4;k+=8)daire(g,x+bw/2,y+k,1.5,ok?((Math.floor(t/300)+i+k)%3?YESIL:"#fff"):"#ffffff22")}
kutu(g,6,6,W-12,20,6,"#00000088");metin(g,"Yetki: "+UNVAN[seviye],W/2,17,13,seviye>=12?SARI:YESIL);
const k=Math.min(11,seviye-1);kahraman(g,"Bilişim",seviye?x0+k*bw+bw/2:20,seviye?H-8-(12+k*4.5):H-8,.42,ruh,t)});
sor()}};

// ---- o7: Virüs Avı (hedef vurma) ----
const o7={ad:"Virüs Avı",acik:"Anlamı oku, hareket eden virüslerden doğru terimi taşıyanı antivirüs ışınıyla vur: 75 saniye, 3 kalkan.",
kapak(g){zemin(g,"#8d0f3d","#24020f");for(let i=0;i<12;i++)metin(g,"10"[i%2],8+(i*29)%90,8+(i*41)%88,9,"#ff7aa255");virusCiz(g,46,48,22,"#7ee02f",500,true);
g.strokeStyle="#fff";g.lineWidth=3;g.beginPath();g.arc(58,44,27,0,7);g.stroke();for(const[a,b,c,d]of[[58,9,58,27],[58,61,58,79],[23,44,41,44],[75,44,93,44]])cizgi(g,[[a,b],[c,d]],"#fff",3);daire(g,58,44,2.5,SARI);cizgi(g,[[92,95],[68,58]],"#5ee7ff",4)},
oyna(bitir){const n=nesil,cek=deste(),bit=bitirici(bitir),son=Date.now()+75000,RENK=["#7ee02f","#ff6fcf","#ffb02e","#46d9ff"];let puan=0,can=3,seri=0,tur=0,cv,h=[],isin=null,parca=[],kilit=false,bitti=false;
ekran(ust("p","c","z")+`<div class="soru bt-w" id="q" style="font-size:14px"></div><canvas id="c3" style="height:58dvh;min-height:360px;touch-action:manipulation"></canvas><p id="h" class="soluk bt-w" style="min-height:40px">Doğru virüse dokun.</p>`);cikisBagla();
const c=$("c3");
function sor(){if(bitti)return;tur++;cv=cek();kilit=false;$("q").textContent=ipucu(cv);const s=secenek(cv),renk=kar(RENK);
h=s.map((t,i)=>({c:t,i,x:Math.random(),v:(Math.random()<.5?-1:1)*(.09+Math.random()*.07+Math.min(tur,15)*.008),renk:renk[i],olu:false}))}
function kapat(t){if(bitti)return;bitti=true;kilit=true;$("h").textContent=t;sonra(n,1800,()=>bit(puan))}
c.onpointerdown=e=>{if(n!=nesil||kilit||bitti)return;const r=c.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;
const v=h.find(v=>!v.olu&&v.kutu&&x>=v.kutu[0]&&x<=v.kutu[0]+v.kutu[2]&&y>=v.kutu[1]&&y<=v.kutu[1]+v.kutu[3]);if(!v)return;
isin={x:v.px,y:v.py,t:.25,d:v.c===cv};
if(v.c===cv){kilit=true;seri++;puan+=50+Math.min(seri,6)*10;v.olu=true;for(let i=0;i<22;i++)parca.push({x:v.px,y:v.py,vx:Math.random()*220-110,vy:Math.random()*220-110,s:.6,r:v.renk});$("h").textContent="✔ Temizlendi: "+cv[0];sonra(n,800,sor)}
else{seri=0;can--;v.olu=true;$("h").textContent=`✘ O “${v.c[0]}” idi, temiz dosyayı sildin!`;if(can<=0){h.forEach(o=>{if(o.c!==cv)o.olu=true});kapat("Sistem çöktü! Doğrusu: "+cv[0])}}};
sor();
dongu(n,(dt,t)=>{const s=Math.max(0,Math.ceil((son-Date.now())/1000));yaz("p","⭐ "+puan);yaz("c","🛡".repeat(Math.max(0,can)));if(!bitti){yaz("z","⏱ "+s);if(!s)kapat("Süre doldu! Tarama tamamlandı.")}
const[g,W,H]=tuval(c),sh=(H-40)/4;g.fillStyle="#1c0512";g.fillRect(0,0,W,H);
for(let x=14;x<W;x+=30)cizgi(g,[[x,0],[x,H]],"#ff2d6b14",1);for(let i=0;i<14;i++)metin(g,"01"[(i+Math.floor(t/500))%2],(i*67)%W,(t/30+i*71)%H,12,"#ff5d8c44");
for(const v of h){if(!bitti&&!(kilit&&v.c===cv)){v.x+=v.v*dt;if(v.x<0){v.x=0;v.v=Math.abs(v.v)}if(v.x>1){v.x=1;v.v=-Math.abs(v.v)}}
if(v.olu){v.kutu=null;continue}
const pw=Math.min(164,W*.56);g.font=`700 12px ${MONO}`;let l=satirla(g,v.c[0],pw-10),fz=12;if(l.length>2){fz=10;g.font=`700 10px ${MONO}`;l=satirla(g,v.c[0],pw-10)}l=l.slice(0,4);
const px=pw/2+4+v.x*(W-pw-8),ust_=v.i*sh+2,ek=l.length*(fz+1)+6,r=Math.max(9,Math.min(19,(sh-ek-6)/3)),py=ust_+r*1.45+Math.sin(t/240+v.i*2)*2;v.px=px;v.py=py;
virusCiz(g,px,py,r,v.renk,t+v.i*900);const ey=py+r*1.45;kutu(g,px-pw/2,ey,pw,ek,6,"#000d");g.strokeStyle=v.renk;g.lineWidth=1.5;g.strokeRect(px-pw/2+1,ey+1,pw-2,ek-2);
l.forEach((x,i)=>metin(g,x,px,ey+4+fz/2+i*(fz+1),fz,"#fff"));v.kutu=[px-pw/2,py-r*1.5,pw,ey+ek-(py-r*1.5)]}
const tx=W/2,ty=H-4;if(isin){isin.t-=dt;cizgi(g,[[tx,ty-22],[isin.x,isin.y]],isin.d?"#5ee7ff":"#ff5d6c",5);cizgi(g,[[tx,ty-22],[isin.x,isin.y]],"#fff",1.5);if(isin.t<=0)isin=null}
g.fillStyle="#2b6cb0";g.beginPath();g.arc(tx,ty+4,24,Math.PI,0);g.fill();kutu(g,tx-5,ty-30,10,20,3,"#9fd8ff");metin(g,"✚",tx,ty-7,14,"#fff","system-ui");
parca=parca.filter(p=>(p.s-=dt)>0);for(const p of parca){p.x+=p.vx*dt;p.y+=p.vy*dt;g.fillStyle=p.r;g.fillRect(p.x,p.y,5,5)}})}};

// ---- o8: İz Sürücü (ipucu avı) ----
const o8={ad:"İz Sürücü",acik:"Kayıtlardaki izleri adım adım açıp gizli terimi bul: ne kadar az ipucu, o kadar çok puan (10 dosya, 3 hak).",
kapak(g){zemin(g,"#f2fbff","#b9e0f2");for(const[x,y]of[[12,88],[24,76],[17,61],[31,50]]){daire(g,x,y,4,"#e8702a");daire(g,x+5,y-5,2,"#e8702a")}
daire(g,58,42,30,"#23415e");daire(g,58,42,24,"#fff");g.strokeStyle="#0e8f6a";g.lineWidth=2.2;for(let i=1;i<6;i++){g.beginPath();g.arc(58,47,i*3.6,Math.PI*(.85-i*.03),Math.PI*(2.15+(i%2)*.1));g.stroke()}
cizgi(g,[[78,64],[93,86]],"#23415e",10);metin(g,"?",83,16,22,"#e0293f")},
oyna(bitir){const n=nesil,cek=deste(),bit=bitirici(bitir),TUR=10,DEGER=[100,80,60,40,20];let no=0,puan=0,can=3,cv,izler,acik=1,kalan=45,kilit=true,bitti=false,ruh=0;
ekran(ust("p","k","c")+`<canvas id="c3" style="height:96px"></canvas><div class="bt-sure"><u id="s"></u></div><div class="bt-kayit" id="iz"></div><button class="ana" id="ac">🔎 Yeni iz aç</button><div class="bt-sik" id="sk"></div><p id="h" class="soluk bt-w" style="min-height:40px"></p>`);cikisBagla();
const deger=()=>DEGER[Math.min(acik-1,DEGER.length-1)];
function parcala(s){const w=s.split(" "),a=Math.min(3,w.length),l=[];for(let i=0,b=0;i<a;i++){const e=Math.round(w.length*(i+1)/a);l.push((i?"… ":"")+w.slice(b,e).join(" ")+(i<a-1?" …":""));b=e}return l}
function goster(){$("iz").innerHTML=izler.slice(0,acik).map((z,i)=>`<div><b>&gt; iz_${i+1}:</b> ${esc(z)}</div>`).join("")+`<div style="opacity:.6">Bu dosyanın değeri: ${deger()} puan</div>`;$("ac").disabled=kilit||acik>=izler.length}
function sor(){if(bitti)return;if(no>=TUR||can<=0)return son_();no++;const onceki=cv;cv=cek();for(let i=0;i<5&&cv===onceki;i++)cv=cek();
const h=[...cv[0].replace(/[^\p{L}\p{N}]/gu,"")];
izler=[...parcala(ipucu(cv,300)),`Terim ${h.length} harf/rakamdan oluşuyor.`,`İlk harfi “${buyuk(h[0]||cv[0][0])}”.`];acik=1;kalan=45;kilit=false;ruh=0;$("h").textContent="Terimi bulduysan seç; emin değilsen yeni iz aç.";$("sk").innerHTML="";
secenek(cv).forEach(x=>{const b=document.createElement("button");b.textContent=x[0];b.c=x;b.onclick=()=>cevap(b);$("sk").append(b)});goster()}
function cevap(b){if(kilit||bitti)return;kilit=true;const d=!!b&&b.c===cv;[...$("sk").children].forEach(e=>{if(e.c===cv)e.classList.add("d")});$("ac").disabled=true;
if(d){ruh=1;puan+=deger();$("h").textContent=`✔ İz bulundu! +${deger()} puan`}else{can--;ruh=-1;if(b)b.classList.add("y");$("h").textContent=(b?"✘ Yanlış iz. ":"⌛ İz kayboldu. ")+"Doğrusu: "+cv[0]}
sonra(n,d?1100:2300,sor)}
function son_(){bitti=true;kilit=true;$("ac").disabled=true;$("h").textContent=can>0?"Bütün dosyalar çözüldü!":"Hakkın bitti, iz kaybedildi.";sonra(n,1600,()=>bit(puan))}
dugme($("ac"),()=>{if(kilit||acik>=izler.length)return;acik++;goster()});
dongu(n,(dt,t)=>{if(!kilit&&!bitti){kalan-=dt;if(kalan<=0){kalan=0;cevap(null)}}
$("s").style.width=kalan/45*100+"%";yaz("p","⭐ "+puan);yaz("k",`Dosya ${Math.max(1,no)}/${TUR}`);yaz("c","❤️".repeat(Math.max(0,can)));
const[g,W,H]=tuval($("c3"));g.fillStyle="#06241c";g.fillRect(0,0,W,H);const x0=70,x1=W-34,adet=izler?izler.length:5,X=i=>x0+(x1-x0)*i/Math.max(1,adet);
for(let x=10;x<W;x+=24)cizgi(g,[[x,0],[x,H]],"#4dffa812",1);
cizgi(g,[[x0,H/2],[x1,H/2]],"#2f7d63",3);for(let i=0;i<adet;i++){const ok=i<acik,y=H/2+(i%2?14:-14);cizgi(g,[[X(i),H/2],[X(i),y]],ok?YESIL:"#2f7d63",2);daire(g,X(i),y,7,ok?YESIL:"#164a3a");metin(g,String(i+1),X(i),y+1,9,ok?"#03140f":"#7fb8a4")}
daire(g,X(adet),H/2,15,ruh>0?YESIL:KIRMIZI);metin(g,ruh>0?"✓":"?",X(adet),H/2+1,17,"#fff");
const mx=X(Math.max(0,acik-1))+Math.sin(t/300)*4,my=H/2+Math.cos(t/400)*4;g.strokeStyle="#eaf2fb";g.lineWidth=3;g.beginPath();g.arc(mx,my,18,0,7);g.stroke();cizgi(g,[[mx+13,my+13],[mx+24,my+24]],"#eaf2fb",5);
kahraman(g,"Bilişim",32,H-4,.7,ruh,t)});
sor()}};

EKSTRA["Bilişim"]={o1,o2,o3,o4,o5,o6,o7,o8};
})()
</script>
