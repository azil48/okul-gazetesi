<?php /* Elektrik-Elektronik alanına özel sekiz oyun (o1-o8). oyun.php sayfaya ekler. */ ?>
<script>
(()=>{
/* ---------- ortak yardımcılar ---------- */
const STIL=`<style>
.el-ust{gap:6px;font-size:15px}.el-not{text-align:center;font-weight:700;color:#ffd34d;min-height:21px;font-size:14px}
.el-kirik{overflow-wrap:anywhere;hyphens:auto}
/* sigorta kutusu */
.el-pano{background:linear-gradient(#d9dee4,#aab3bd);border-radius:14px;padding:8px;border:3px solid #7d8794;color:#111}
.el-bara{display:flex;justify-content:center;gap:10px;padding:2px 0 8px}
.el-bara i{width:16px;height:16px;border-radius:50%;background:#5b6472;border:2px solid #333}
.el-bara i.yan{background:#4ade80;box-shadow:0 0 10px #22c55e}
.el-ray{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
.el-pano button.el-sig{min-width:0;min-height:118px;padding:4px 3px;display:flex;flex-direction:column;align-items:center;gap:4px;background:linear-gradient(#fff,#e4e8ec);color:#16202c;border:2px solid #8a94a0;border-radius:8px}
.el-kol{display:block;flex:none;width:30px;height:20px;border-radius:4px;background:#39424e;position:relative}
.el-kol:after{content:"";position:absolute;left:4px;right:4px;bottom:2px;height:8px;border-radius:3px;background:#e5484d;transition:.2s}
.el-sig.ac .el-kol:after{bottom:10px;background:#f5b800}.el-sig.tam .el-kol:after{bottom:10px;background:#22c55e}
.el-yazi{flex:1;display:flex;align-items:center;justify-content:center;width:100%;font-size:11px;line-height:1.2;font-weight:600;overflow-wrap:anywhere;hyphens:auto}
.el-yazi.ad{font-size:13px;font-weight:800;color:#1d4ed8}
.el-pano button.el-sig.tam{background:#d9fbe4;border-color:#16a34a;opacity:1}
.el-pano button.el-sig.hata{background:#ffe0dd;border-color:#dc2626}
/* test lambası */
.el-kart{position:relative;touch-action:pan-y;user-select:none;background:#f4efd8;color:#1b2433;border-radius:14px;border:3px solid #c9a227;padding:14px 12px;min-height:170px;text-align:center;cursor:grab;display:flex;flex-direction:column;gap:8px;justify-content:center}
.el-kart b{font-size:20px;color:#7a3e00;overflow-wrap:anywhere;line-height:1.2}.el-kart p{font-size:15px}
.el-kart.d{background:#d9fbe4;border-color:#16a34a}.el-kart.y{background:#ffe0dd;border-color:#dc2626}
.el-sig2{height:8px;border-radius:5px;background:#ffffff22;overflow:hidden}.el-sig2 i{display:block;height:100%;background:linear-gradient(90deg,#fff3a0,#ff9a4d)}
.el-yan{overflow:hidden}
/* kablo bağlama */
.el-tahta{position:relative;background:#1b2b45;border:2px solid #46618c;border-radius:14px;padding:10px 6px;display:flex;flex-direction:column;gap:56px}
.el-tahta svg{position:absolute;left:0;top:0;width:100%;height:100%;pointer-events:none;z-index:1}
.el-kelime{display:flex;justify-content:center;flex-wrap:wrap;gap:8px 12px}.el-grup{display:flex;flex-wrap:wrap;justify-content:center;gap:2px;max-width:100%}
.el-tahta button.el-yuva{width:var(--w);height:40px;padding:0;border-radius:5px;background:#e8e2c8;color:#111;border:0;border-top:7px solid #2f9e63;font-size:17px;position:relative;z-index:2}
.el-fisler{display:flex;flex-wrap:wrap;justify-content:center;gap:6px}
.el-tahta button.el-fis{width:40px;height:44px;padding:0;border-radius:50% 50% 10px 10px;border:0;border-top:8px solid var(--k);background:#fff;color:#111;font-size:19px;position:relative;z-index:2}
.el-tahta button.el-fis:disabled{opacity:.25}
.el-tahta.tamam svg path{stroke-dasharray:10 6;animation:el-akim .4s linear infinite}@keyframes el-akim{to{stroke-dashoffset:-16}}
/* devre haritası */
.el-liste{list-style:none;padding:0;display:flex;flex-direction:column;gap:5px;font-size:13px;line-height:1.35}
.el-liste li{background:#ffffff14;border-radius:9px;padding:7px 9px;overflow-wrap:anywhere}.el-liste li.ok{background:#1f9d5566}
/* yılan */
.el-harfler{text-align:center;font:800 18px ui-monospace,monospace;letter-spacing:2px;color:#ffd34d;overflow-wrap:anywhere;white-space:pre-wrap;min-height:24px}
.el-yon{display:grid;grid-template-columns:repeat(3,72px);gap:6px;justify-content:center}.el-yon button{height:48px;padding:0;font-size:22px;touch-action:manipulation}
/* yüksek gerilim */
.el-joker{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}.el-joker button{font-size:12px;padding:8px 2px}
.el-sik{display:grid;gap:6px}.el-sik button{min-height:46px;overflow-wrap:anywhere;padding:8px}
/* arıza avı */
.el-olcum{display:flex;flex-direction:column;gap:6px}
.el-olcum div{display:flex;gap:8px;align-items:flex-start;background:#0b1f17;border:1px solid #2f9e6366;border-radius:9px;padding:8px 10px;font-size:14px;line-height:1.35;overflow-wrap:anywhere}
.el-olcum div>i{flex:none;width:11px;height:11px;margin-top:4px;border-radius:50%;background:#4ade80;box-shadow:0 0 8px #4ade80}
.el-olcum div.kapali{opacity:.45}.el-olcum div.kapali>i{background:#64748b;box-shadow:none}
.el-olcum span{min-width:0}
</style>`;
const UST=(orta,sag="")=>`<div class="ust el-ust">${cikis()}<span id="el-o">${orta}</span><span id="el-s">${sag}</span></div>`;
const yaz=(id,t)=>{const e=$(id);if(e)e.textContent=t};
// Oyun oturumu: ekran değişince her şey durur, bitir tam bir kez çağrılır.
function oturum(bitir){const n=nesil;let bitti=false;
const o={n,canli:()=>n===nesil&&!bitti,
sonra:(f,s)=>setTimeout(()=>n===nesil&&f(),s),
dongu(f){let once=null;const adim=t=>{if(n!==nesil||bitti)return;const dt=once===null?0:Math.max(0,Math.min(.05,(t-once)/1000));once=t;f(dt,t);requestAnimationFrame(adim)};requestAnimationFrame(adim)},
tus(f){document.onkeydown=e=>{if(!o.canli()){document.onkeydown=null;return}f(e)}},
kapat(){bitti=true;document.onkeydown=null},
bit(p,soz,bekle=1600){if(bitti||n!==nesil)return;o.kapat();if(soz)yaz("el-not",soz);o.sonra(()=>bitir(Math.max(0,Math.min(50000,Math.round(p)))),bekle)}};
return o}
function baglaCik(o){dugme($("cik"),()=>{o.kapat();menu()})}
function tuval(c){const r=devicePixelRatio||1,W=c.clientWidth,H=c.clientHeight;if(c.width!==Math.round(W*r)||c.height!==Math.round(H*r)){c.width=Math.round(W*r);c.height=Math.round(H*r)}const g=c.getContext("2d");g.setTransform(r,0,0,r,0,0);g.clearRect(0,0,W,H);return[g,W,H]}
function metin(g,t,x,y,boy,renk,en,kalin=800){g.fillStyle=renk;g.font=`${kalin} ${boy}px system-ui,sans-serif`;g.textAlign="center";g.textBaseline="middle";en?g.fillText(t,x,y,en):g.fillText(t,x,y)}
// Uzun yazıyı verilen genişlikte satırlara böler.
function satirla(g,t,en){const l=[""];for(let s of String(t).split(/\s+/)){while(s.length>2&&g.measureText(s).width>en){let i=s.length-1;while(i>1&&g.measureText(s.slice(0,i)+"-").width>en)i--;if(l[l.length-1])l.push("");l[l.length-1]=s.slice(0,i)+"-";l.push("");s=s.slice(i)}
const d=l[l.length-1]?l[l.length-1]+" "+s:s;if(g.measureText(d).width<=en)l[l.length-1]=d;else l.push(s)}return l.filter(Boolean)}
function simsek(g,x1,y1,x2,y2,w){const n=[[x1,y1]];for(let i=1;i<7;i++)n.push([x1+(x2-x1)*i/7+(Math.random()-.5)*26,y1+(y2-y1)*i/7]);n.push([x2,y2]);g.save();g.shadowColor="#9be7ff";g.shadowBlur=18;cizgi(g,n,"#ffe45e",w);cizgi(g,n,"#fff",w/3);g.restore()}
// Birbirinden farklı en çok "adet" terim.
function sec(cek,adet){const l=[];for(let i=0;i<adet*6&&l.length<adet&&l.length<K.length;i++){const c=cek();if(c&&!l.some(x=>x[0]===c[0]))l.push(c)}return l}
// Harf oyunlarına uygun terimler; yoksa terim adlarındaki sözcükler kullanılır.
function sozcukler(en){const gorulmus=new Set(),l=[];const ekle=(w,c,parca)=>{const d=w.replace(/ /g,"");if(d.length<3||d.length>en||gorulmus.has(d))return;gorulmus.add(d);l.push({w,d,c,parca})};
const sira=kar(K),g=new Set(gorulen());sira.sort((a,b)=>g.has(a[0])-g.has(b[0]));
for(const c of sira){const t=c[0].trim().replace(/\s+/g," ");if(/^[\p{L} ]+$/u.test(t))ekle(buyuk(t),c,false)}
if(!l.length)for(const c of sira)for(const s of c[0].split(/[^\p{L}]+/u))ekle(buyuk(s),c,true);
return l}
const soruMetni=(s,boy)=>ipucu(s.c,boy)+(s.parca?" (terim adındaki bir sözcük)":"");
function bosOyun(o){ekran(`${UST("")}<p class="soru">Bu oyun için uygun kısalıkta terim bulunamadı.</p><button class="ana" id="el-bos">Oyunu kapat</button>`);baglaCik(o);dugme($("el-bos"),()=>{o.kapat();menu()})}

/* ---------- o1: Sigorta Kutusu (hafıza) ---------- */
function o1(bitir){const o=oturum(bitir),cek=deste();let pano=0,puan=0,seri=0,sure=180,acik=[],kalan=0,kilit=false;
function kur(){pano++;acik=[];kilit=false;const l=sec(cek,6);kalan=l.length;
const kartlar=kar(l.flatMap(c=>[{c,ad:true,y:c[0]},{c,ad:false,y:ipucu(c,64)}]));
ekran(STIL+UST(`Pano ${pano}/2 · ⭐ <b id="el-p">${puan}</b>`,`⏱ ${Math.ceil(sure)}`)+`<p class="el-not" id="el-not">Terim sigortasını anlam sigortasıyla eşleştir.</p><div class="el-pano"><div class="el-bara">${l.map(()=>"<i></i>").join("")}</div><div class="el-ray" id="el-ray"></div></div><div class="soru el-kirik" id="el-oku" style="min-height:64px;font-size:14px">Açtığın sigortanın yazısı burada büyük görünür.</div>`);baglaCik(o);
for(const k of kartlar){const b=document.createElement("button");b.className="el-sig";b.innerHTML=`<i class="el-kol"></i><span class="el-yazi">⚡</span>`;b.setAttribute("aria-label","Kapalı sigorta");$("el-ray").append(b);
const s=b.lastChild;b.onclick=()=>{if(!o.canli()||kilit||b.classList.contains("ac")||b.classList.contains("tam"))return;
b.classList.add("ac");s.className="el-yazi"+(k.ad?" ad":"");s.textContent=k.y.length>70?k.y.slice(0,68)+"…":k.y;b.setAttribute("aria-label",k.y);
yaz("el-oku",(k.ad?"Terim: ":"Anlam: ")+(k.ad?k.y:ipucu(k.c,170)));acik.push({k,b,s});if(acik.length<2)return;
const[x,z]=acik;kilit=true;
if(x.k.c===z.k.c&&x.k.ad!==z.k.ad){seri++;puan+=100+(seri-1)*25;for(const a of acik)a.b.className="el-sig tam";m.querySelectorAll(".el-bara i")[l.length-kalan].classList.add("yan");kalan--;acik=[];kilit=false;yaz("el-p",puan);yaz("el-not",seri>1?`Seri x${seri}! Lamba yandı.`:"Doğru eşleşme, lamba yandı.");
if(!kalan){puan+=100;yaz("el-p",puan);if(pano<2){yaz("el-not","Pano tamam! Sıradaki pano geliyor.");kilit=true;o.sonra(()=>o.canli()&&kur(),1500)}else o.bit(puan+Math.ceil(sure)*5,"İki pano da enerjilendi!")}}
else{seri=0;for(const a of acik)a.b.classList.add("hata");yaz("el-not","Sigorta attı! Bu ikisi eş değil.");
o.sonra(()=>{for(const a of acik){a.b.className="el-sig";a.s.className="el-yazi";a.s.textContent="⚡";a.b.setAttribute("aria-label","Kapalı sigorta")}acik=[];kilit=false},1400)}}}}
kur();
o.dongu(dt=>{sure-=dt;yaz("el-s","⏱ "+Math.max(0,Math.ceil(sure)));if(sure<=0){kilit=true;o.bit(puan,"Süre bitti!")}})}

/* ---------- o2: Test Lambası (doğru mu yanlış mı) ---------- */
function o2(bitir){const o=oturum(bitir),cek=deste(),TOPLAM=25;let puan=0,can=3,seri=0,no=0,sure=1,kalan=1,dogruMu,cv,kilit=true,sonuc=0,x0=null,dx=0;
ekran(STIL+`<div class="el-yan">`+UST("","")+`<canvas id="el-c" style="height:118px;margin:8px 0"></canvas><div class="el-sig2"><i id="el-fitil"></i></div><p class="el-not" id="el-not" style="margin:6px 0">Sağa: DOĞRU · Sola: YANLIŞ</p><div class="el-kart" id="el-k"><b id="el-t"></b><p class="el-kirik" id="el-a"></p></div><div class="iki" style="margin-top:8px"><button class="y" id="el-y">◀ ✗ Yanlış</button><button class="d" id="el-d">Doğru ✓ ▶</button></div></div>`);baglaCik(o);
const kart=$("el-k");
function sor(){if(!o.canli())return;no++;cv=cek();dogruMu=Math.random()<.5;let a=cv;
if(!dogruMu){const d=kar(K.filter(c=>c[0]!==cv[0]&&c[1]!==cv[1]))[0];if(d)a=d;else dogruMu=true}
yaz("el-t",cv[0]);yaz("el-a",ipucu(a,150));kart.className="el-kart";kart.style.transform="";sure=kalan=Math.max(5,13-no*.4);sonuc=0;kilit=false;ustYaz()}
function ustYaz(){yaz("el-o",`${no}/${TOPLAM} · ⭐ ${puan}`);yaz("el-s","💡".repeat(Math.max(0,can)))}
function cevap(v){if(kilit||!o.canli())return;kilit=true;const d=v===dogruMu;sonuc=d?1:-1;kart.className="el-kart "+(d?"d":"y");
kart.style.transform=v===null?"":`translateX(${v?26:-26}px) rotate(${v?4:-4}deg)`;
if(d){seri++;puan+=50+Math.round(50*kalan/sure)+Math.min(seri-1,5)*10;yaz("el-not",seri>2?`Lamba yandı! Seri x${seri}`:"Lamba yandı, doğru!")}
else{seri=0;can--;yaz("el-not",(v===null?"Fitil yandı! ":"Kısa devre! ")+(dogruMu?"Bu eşleşme DOĞRUYDU.":"Bu eşleşme YANLIŞTI."));if(!dogruMu)yaz("el-a",`“${cv[0]}” anlamı: ${ipucu(cv,150)}`)}
ustYaz();const bekle=d?900:2600;
if(can<=0||no>=TOPLAM)o.bit(puan+can*50,can<=0?"Lambaların hepsi söndü!":"Test tamamlandı!",bekle);else o.sonra(sor,bekle)}
kart.onpointerdown=e=>{if(kilit)return;x0=e.clientX;dx=0;try{kart.setPointerCapture(e.pointerId)}catch(_){}};
kart.onpointermove=e=>{if(x0===null||kilit)return;dx=e.clientX-x0;kart.style.transform=`translateX(${dx}px) rotate(${dx/22}deg)`;kart.className="el-kart"+(dx>50?" d":dx<-50?" y":"")};
kart.onpointerup=kart.onpointercancel=e=>{if(x0===null)return;x0=null;if(kilit)return;if(e.type==="pointerup"&&Math.abs(dx)>70)cevap(dx>0);else{kart.style.transform="";kart.className="el-kart"}dx=0};
dugme($("el-d"),()=>cevap(true));dugme($("el-y"),()=>cevap(false));
o.tus(e=>{if(e.key==="ArrowRight")cevap(true);if(e.key==="ArrowLeft")cevap(false)});
sor();
o.dongu((dt,t)=>{if(!kilit){kalan-=dt;if(kalan<=0){kalan=0;cevap(null)}}
const f=$("el-fitil");if(f)f.style.width=100*Math.max(0,kalan)/sure+"%";
const c=$("el-c");if(!c)return;const[g,W,H]=tuval(c),mx=W/2;
kutu(g,10,H-30,W-20,22,5,"#6b4a2b");for(let i=28;i<W-20;i+=34)daire(g,i,H-19,4,"#c9a227");
const renk=sonuc>0?"#4ade80":sonuc<0?"#ef4444":"#6b6890";
cizgi(g,[[mx-24,62],[mx-80,66],[mx-82,H-44]],"#e5484d",5);cizgi(g,[[mx+24,62],[mx+80,66],[mx+82,H-44]],"#222",5);
for(const[px,f2]of[[mx-82,"#e5484d"],[mx+82,"#222"]]){kutu(g,px-7,H-52,14,20,4,f2);cizgi(g,[[px,H-32],[px,H-20]],"#cfd8e3",3)}
g.save();if(sonuc){g.shadowColor=renk;g.shadowBlur=30}daire(g,mx,40,25,renk);g.restore();daire(g,mx-8,32,6,"#ffffff55");kutu(g,mx-15,62,30,16,4,"#aab3bd");cizgi(g,[[mx-14,69],[mx+14,69]],"#5b6472",2);
metin(g,sonuc>0?"✓":sonuc<0?"✗":"?",mx,41,24,"#fff");
if(sonuc<0)for(let i=0;i<4;i++){const q=t/90+i*1.7;simsek(g,mx-82,H-20,mx-82+Math.cos(q)*30,H-20-Math.abs(Math.sin(q))*30,2)}})}

/* ---------- o3: Kablo Bağlama (harf dizme) ---------- */
function o3(bitir){const o=oturum(bitir),l=sozcukler(14).slice(0,8);if(!l.length)return bosOyun(o);
const RENK=["#e5484d","#3b82f6","#22c55e","#f59e0b","#a855f7","#06b6d4","#ec4899","#8b5a2b"];
let no=0,puan=0,can=5,sure=240,s,koyulan,yuvalar,fisler,kilit,yardim;
function ciz(){const svg=$("el-w");if(!svg)return;svg.innerHTML=koyulan.map((f,i)=>{if(f===null)return"";const a=fisler[f].el,b=yuvalar[i].el,x1=a.offsetLeft+a.offsetWidth/2,y1=a.offsetTop+4,x2=b.offsetLeft+b.offsetWidth/2,y2=b.offsetTop+b.offsetHeight-2;
return`<path d="M${x1} ${y1}C${x1} ${y1-44} ${x2} ${y2+44} ${x2} ${y2}" fill="none" stroke="${kilit==="d"?"#ffd34d":kilit==="y"?"#ef4444":fisler[f].renk}" stroke-width="4" stroke-linecap="round"/>`}).join("")}
function yenile(){yuvalar.forEach((y,i)=>y.el.textContent=koyulan[i]===null?"":fisler[koyulan[i]].h);fisler.forEach((f,i)=>f.el.disabled=koyulan.includes(i));ciz()}
function kur(){if(!o.canli())return;s=l[no];isaretle(s.c[0]);kilit=false;yardim=new Set();const harf=[...s.d];koyulan=harf.map(()=>null);
let karisik=kar(harf);for(let i=0;i<8&&karisik.join("")===s.d;i++)karisik=kar(harf);
const enUzun=Math.max(...s.w.split(" ").map(w=>w.length)),boy=Math.max(19,Math.min(32,Math.floor((Math.min(innerWidth,620)-50)/enUzun)-2));
ekran(STIL+UST(`${no+1}/${l.length} · ⭐ <b id="el-p">${puan}</b>`,`⏱ ${Math.ceil(sure)}`)+`<div class="soru el-kirik">${esc(soruMetni(s,140))}</div><p class="el-not" id="el-not">Fişlere sırayla dokun, kabloları klemense bağla.</p><div class="el-tahta" id="el-t"><svg id="el-w"></svg><div class="el-kelime" style="--w:${boy}px">${s.w.split(" ").map(w=>`<div class="el-grup">${[...w].map(()=>`<button class="el-yuva"></button>`).join("")}</div>`).join("")}</div><div class="el-fisler">${karisik.map((h,i)=>`<button class="el-fis" style="--k:${RENK[i%8]}">${esc(h)}</button>`).join("")}</div></div><p class="soluk">Kablo hakkı: <span id="el-can">${"🔌".repeat(can)}</span></p><div class="iki"><button id="el-ip">💡 Harf göster</button><button id="el-pas">Pas ⏭</button></div>`);baglaCik(o);
yuvalar=[...m.querySelectorAll(".el-yuva")].map(el=>({el}));fisler=[...m.querySelectorAll(".el-fis")].map((el,i)=>({el,h:karisik[i],renk:RENK[i%8]}));
yuvalar.forEach((y,i)=>y.el.onclick=()=>{if(kilit||!o.canli()||koyulan[i]===null||yardim.has(i))return;koyulan[i]=null;yenile()});
fisler.forEach((f,i)=>f.el.onclick=()=>{if(kilit||!o.canli())return;const b=koyulan.indexOf(null);if(b<0)return;koyulan[b]=i;yenile();bak()});
dugme($("el-ip"),()=>{if(kilit||!o.canli())return;const h=[...s.d],i=h.findIndex((c,i)=>koyulan[i]===null||fisler[koyulan[i]].h!==c);if(i<0)return;
for(let j=i;j<koyulan.length;j++)if(!yardim.has(j))koyulan[j]=null;
koyulan[i]=fisler.findIndex((f,k)=>f.h===h[i]&&!koyulan.includes(k));yardim.add(i);yenile();bak()});
dugme($("el-pas"),()=>{if(kilit||!o.canli())return;kilit="p";yaz("el-not","Cevap: "+s.w);ilerle(1800)})}
function bak(){if(koyulan.includes(null))return;
if(koyulan.map(i=>fisler[i].h).join("")===s.d){kilit="d";puan+=Math.max(20,100+s.d.length*10-yardim.size*30);yaz("el-p",puan);yaz("el-not","Devre tamam: "+s.w);$("el-t").classList.add("tamam");ciz();ilerle(1700)}
else{kilit="y";can--;yaz("el-can","🔌".repeat(Math.max(0,can)));yaz("el-not",can?"Yanlış bağlantı! Tekrar dene.":"Kablo hakkın bitti. Cevap: "+s.w);ciz();
if(!can)o.bit(puan,null,2200);else o.sonra(()=>{kilit=false;koyulan=koyulan.map((f,i)=>yardim.has(i)?f:null);yenile()},1100)}}
function ilerle(t){if(no+1>=l.length)o.bit(puan+can*40+Math.ceil(sure),"Bütün bağlantılar bitti!",t);else o.sonra(()=>{if(!o.canli())return;no++;kur()},t)}
kur();
o.dongu(dt=>{sure-=dt;yaz("el-s","⏱ "+Math.max(0,Math.ceil(sure)));if(sure<=0){kilit=kilit||"p";o.bit(puan,"Süre bitti!")}})}

/* ---------- o4: Devre Haritası (kelime avı) ---------- */
const ABECE="ABCÇDEFGĞHIİJKLMNOÖPRSŞTUÜVYZ";
function haritaKur(aday,N){let en=null;
for(let deneme=0;deneme<30;deneme++){const g=Array(N*N).fill(""),l=[];
for(const s of kar(aday)){if(l.length>=5)break;
for(let k=0;k<80;k++){const[dx,dy]=[[1,0],[0,1],[1,1]][Math.random()*3|0],n=s.d.length,x=Math.random()*(N-(n-1)*dx)|0,y=Math.random()*(N-(n-1)*dy)|0;
const yer=[...s.d].map((h,i)=>(y+i*dy)*N+x+i*dx);if(yer.every((p,i)=>!g[p]||g[p]===s.d[i])&&yer.some(p=>!g[p])){yer.forEach((p,i)=>g[p]=s.d[i]);l.push({...s,yer,bulundu:false});break}}}
if(!en||l.length>en.l.length)en={g,l};if(en.l.length>=Math.min(5,aday.length))break}
en.g=en.g.map(h=>h||ABECE[Math.random()*ABECE.length|0]);return en}
function o4(bitir){const o=oturum(bitir),N=10,aday=sozcukler(N);if(!aday.length)return bosOyun(o);
const B=haritaKur(aday.slice(0,14),N),RENK=["#ffd34d","#5ee7ff","#ff7ab0","#c4a1ff","#ffa94d"];
let puan=0,sure=200,bas1=null,uc=null,surukle=false,yanlisYol=null,parlak=null;
B.l.forEach(s=>isaretle(s.c[0]));
ekran(STIL+UST(`⭐ <b id="el-p">0</b> · <b id="el-b">0</b>/${B.l.length}`,`⏱ ${sure}`)+`<p class="el-not" id="el-not">İlk harften son harfe parmağını sürükle.</p><canvas id="el-c" style="aspect-ratio:1;touch-action:none;background:#0a4a35;max-width:420px;margin:auto"></canvas><button id="el-ip">💡 Bir baş harfi göster (−30)</button><ul class="el-liste">${B.l.map((s,i)=>`<li id="el-l${i}">${esc(soruMetni(s,100))} <b>(${s.d.length} harf)</b></li>`).join("")}</ul><button id="el-son">Bitir ve puanımı al</button>`);baglaCik(o);
const c=$("el-c");
const hucre=e=>{const r=c.getBoundingClientRect(),x=Math.floor((e.clientX-r.left)/r.width*N),y=Math.floor((e.clientY-r.top)/r.height*N);return x>=0&&y>=0&&x<N&&y<N?y*N+x:null};
// Başlangıçtan hedefe en yakın düz çizgi (yatay, dikey, çapraz)
const yol=(a,b)=>{const x=a%N,y=a/N|0,dx=b%N-x,dy=(b/N|0)-y,n=Math.max(Math.abs(dx),Math.abs(dy));if(!n)return[a];const ac=Math.round(Math.atan2(dy,dx)/(Math.PI/4))*Math.PI/4,ux=Math.round(Math.cos(ac)),uy=Math.round(Math.sin(ac)),l=[];for(let i=0;i<=n;i++){const px=x+ux*i,py=y+uy*i;if(px<0||py<0||px>=N||py>=N)break;l.push(py*N+px)}return l};
function dene(l){const t=l.map(p=>B.g[p]).join(""),ters=[...t].reverse().join(""),i=B.l.findIndex(s=>!s.bulundu&&(s.d===t||s.d===ters));
if(i<0){yanlisYol={l,z:.5};yaz("el-not","Bu yolda aranan terim yok.");return}
const s=B.l[i];s.bulundu=true;s.yer=l;puan+=200;yaz("el-p",puan);const say=B.l.filter(x=>x.bulundu).length;yaz("el-b",say);const li=$("el-l"+i);li.className="ok";const b=document.createElement("div");b.textContent="✓ "+s.w;li.prepend(b);yaz("el-not","Hat çekildi: "+s.w);
if(say===B.l.length)o.bit(puan+Math.ceil(sure)*3,"Harita tamamlandı!")}
c.onpointerdown=e=>{if(!o.canli())return;const h=hucre(e);if(h===null)return;try{c.setPointerCapture(e.pointerId)}catch(_){}
if(bas1!==null&&!surukle&&h!==bas1){const l=yol(bas1,h);bas1=uc=null;dene(l);return}
bas1=uc=h;surukle=true};
c.onpointermove=e=>{if(!surukle||!o.canli())return;const h=hucre(e);if(h!==null)uc=h};
c.onpointerup=c.onpointercancel=e=>{if(!surukle)return;surukle=false;if(!o.canli())return;if(e.type==="pointercancel"){bas1=uc=null;return}
if(bas1!==uc){const l=yol(bas1,uc);bas1=uc=null;dene(l)}else yaz("el-not","Şimdi son harfe dokun.")};
dugme($("el-ip"),()=>{if(!o.canli())return;const s=B.l.find(s=>!s.bulundu&&!s.ipuc);if(!s)return;s.ipuc=true;puan=Math.max(0,puan-30);yaz("el-p",puan);parlak=s.yer[0];yaz("el-not","Yanıp sönen pedden başlayan bir terim var.");c.scrollIntoView({block:"nearest"})});
dugme($("el-son"),()=>o.bit(puan,"Harita kapatıldı.",600));
o.dongu((dt,t)=>{sure-=dt;yaz("el-s","⏱ "+Math.max(0,Math.ceil(sure)));if(sure<=0)o.bit(puan,"Süre bitti!");
const[g,W]=tuval(c),b=W/N,orta=p=>[(p%N+.5)*b,((p/N|0)+.5)*b];
for(let i=0;i<N;i++){cizgi(g,[[0,(i+.5)*b],[W,(i+.5)*b]],"#ffffff0d",1);cizgi(g,[[(i+.5)*b,0],[(i+.5)*b,W]],"#ffffff0d",1)}
B.l.forEach((s,i)=>{if(s.bulundu)cizgi(g,s.yer.map(orta),RENK[i%5],b*.72)});
if(bas1!==null){const l=yol(bas1,uc);cizgi(g,(l.length>1?l:[l[0],l[0]]).map(orta),"#ffffffaa",b*.72)}
if(yanlisYol){cizgi(g,yanlisYol.l.map(orta),"#ef4444aa",b*.72);if((yanlisYol.z-=dt)<=0)yanlisYol=null}
const dolu=new Set(B.l.filter(s=>s.bulundu).flatMap(s=>s.yer));
for(let p=0;p<N*N;p++){const[x,y]=orta(p),f=p===parlak&&!dolu.has(p)&&Math.sin(t/120)>0;
if(!dolu.has(p)){daire(g,x,y,b*.4,f?"#ff7ab0":"#c9a227");daire(g,x,y,b*.33,"#0d3b2c")}
metin(g,B.g[p],x,y+1,b*.52,dolu.has(p)?"#0b1020":"#f4ffe9")}})}

/* ---------- o5: Kablo Yılanı ---------- */
function o5(bitir){const o=oturum(bitir),l=sozcukler(14).slice(0,8);if(!l.length)return bosOyun(o);
const N=11,YON={u:[0,-1],d:[0,1],l:[-1,0],r:[1,0]};
let no=0,puan=0,can=3,sure=180,govde,yon,sirada,harf=0,yemler,bekle,saat,hata=0,boy=3;
ekran(STIL+UST("","")+`<div class="soru el-kirik" id="el-q" style="min-height:64px;font-size:14px"></div><div class="el-harfler" id="el-h"></div><canvas id="el-c" style="aspect-ratio:1;touch-action:none;background:#2a2f3a;max-width:380px;margin:auto"></canvas><p class="el-not" id="el-not">Harfleri sırayla topla. Ok ya da kaydırma ile yönlendir.</p><div class="el-yon"><span></span><button data-y="u" aria-label="Yukarı">▲</button><span></span><button data-y="l" aria-label="Sol">◀</button><button data-y="d" aria-label="Aşağı">▼</button><button data-y="r" aria-label="Sağ">▶</button></div>`);baglaCik(o);
const c=$("el-c"),s=()=>l[no];
const don=y=>{if(!o.canli())return;const[a,b]=YON[y];if(a===-yon[0]&&b===-yon[1])return;sirada=[a,b];if(bekle){bekle=false;yaz("el-not","Akım yolda!")}};
function basla(){govde=[];for(let i=0;i<boy;i++)govde.push([(3-i+N)%N,5]);yon=sirada=[1,0];bekle=true;saat=0;dagit()}
function ustYaz(){yaz("el-o",`${no+1}/${l.length} · ⭐ ${puan}`);yaz("el-s",`${"❤️".repeat(Math.max(0,can))} ⏱ ${Math.max(0,Math.ceil(sure))}`)}
function desen(){let i=0;yaz("el-h",s().w.split(" ").map(w=>[...w].map(h=>i++<harf?h:"_").join(" ")).join("   "))}
function dagit(){const bas2=govde[0],bos=[];for(let x=0;x<N;x++)for(let y=0;y<N;y++)if(!govde.some(p=>p[0]===x&&p[1]===y)&&Math.abs(x-bas2[0])+Math.abs(y-bas2[1])>2&&!(y===bas2[1]&&x>bas2[0]&&x<bas2[0]+5))bos.push([x,y]);
const d=s().d,dogru=d[harf],diger=kar([...ABECE].filter(h=>h!==dogru)).slice(0,3);
yemler=kar(bos).slice(0,4).map((p,i)=>({x:p[0],y:p[1],h:i?diger[i-1]:dogru}))}
function yeniTerim(){harf=0;isaretle(s().c[0]);yaz("el-q",soruMetni(s(),110));desen();ustYaz()}
function carp(soz){can--;hata=.6;yaz("el-not",soz);ustYaz();if(can<=0)o.bit(puan,"Sigorta attı, hakkın bitti!")}
function adim(){yon=sirada;const bas2=govde[0],x=(bas2[0]+yon[0]+N)%N,y=(bas2[1]+yon[1]+N)%N;
if(govde.slice(0,-1).some(p=>p[0]===x&&p[1]===y)){carp("Kablo kendine dolandı!");if(o.canli()){boy=Math.max(3,Math.min(8,boy-2));basla()}return}
govde.unshift([x,y]);const i=yemler.findIndex(f=>f.x===x&&f.y===y);
if(i<0){govde.pop();return}
if(yemler[i].h===s().d[harf]){harf++;puan+=20;boy=govde.length;desen();ustYaz();
if(harf>=s().d.length){puan+=100;yaz("el-not","Devre kuruldu: "+s().w);ustYaz();
if(no+1>=l.length)return o.bit(puan+can*100+Math.ceil(sure),"Bütün terimler toplandı!");
no++;govde.length=Math.min(govde.length,8);boy=govde.length;yeniTerim()}dagit()}
else{govde.pop();yemler.splice(i,1);carp("Kısa devre! Sıradaki harf o değildi.")}}
m.querySelectorAll("[data-y]").forEach(b=>b.onpointerdown=b.onclick=()=>don(b.dataset.y));
o.tus(e=>{const y={ArrowUp:"u",ArrowDown:"d",ArrowLeft:"l",ArrowRight:"r"}[e.key];if(y){e.preventDefault();don(y)}});
let p0=null;c.onpointerdown=e=>p0=[e.clientX,e.clientY];
c.onpointermove=e=>{if(!p0)return;const dx=e.clientX-p0[0],dy=e.clientY-p0[1];if(Math.max(Math.abs(dx),Math.abs(dy))<22)return;don(Math.abs(dx)>Math.abs(dy)?dx>0?"r":"l":dy>0?"d":"u");p0=[e.clientX,e.clientY]};
c.onpointerup=c.onpointercancel=()=>p0=null;
yeniTerim();basla();
o.dongu(dt=>{sure-=dt;yaz("el-s",`${"❤️".repeat(Math.max(0,can))} ⏱ ${Math.max(0,Math.ceil(sure))}`);if(sure<=0)return o.bit(puan,"Süre bitti!");
if(!bekle){saat+=dt;const hiz=Math.max(.27,.42-no*.025);if(saat>=hiz){saat=0;adim()}}
const[g,W]=tuval(c),b=W/N,orta=p=>[(p[0]+.5)*b,(p[1]+.5)*b];
for(let x=0;x<N;x++)for(let y=0;y<N;y++)daire(g,(x+.5)*b,(y+.5)*b,1.5,"#ffffff25");
for(const f of yemler){const[x,y]=orta([f.x,f.y]);g.save();g.shadowColor="#ffd34d";g.shadowBlur=10;daire(g,x,y-1,b*.45,"#ffe680");g.restore();kutu(g,x-b*.18,y+b*.33,b*.36,b*.16,2,"#aab3bd");metin(g,f.h,x,y,b*.58,"#2b1d00")}
// kablo: ekran kenarından geçen parçalar ayrı çizilir
for(let i=govde.length-1;i>0;i--){const a=govde[i],d=govde[i-1],renk=hata>0?"#ef4444":i%2?"#f97316":"#fb923c";if(Math.abs(a[0]-d[0])+Math.abs(a[1]-d[1])===1)cizgi(g,[orta(a),orta(d)],renk,b*.55);else{daire(g,...orta(a),b*.27,renk);daire(g,...orta(d),b*.27,renk)}}
const[hx,hy]=orta(govde[0]);g.save();g.translate(hx,hy);g.rotate(Math.atan2(yon[1],yon[0]));kutu(g,-b*.4,-b*.42,b*.75,b*.84,b*.2,"#e8edf3");for(const k of[-.22,.22])kutu(g,b*.3,k*b-b*.07,b*.3,b*.14,1,"#c9a227");daire(g,0,-b*.18,b*.09,"#111");daire(g,0,b*.18,b*.09,"#111");g.restore();
if(hata>0)hata-=dt;
if(bekle){kutu(g,W*.1,W*.72,W*.8,34,10,"#000c");metin(g,"Başlamak için bir yön seç ▶",W/2,W*.72+17,14,"#ffd34d",W*.76)}})}

/* ---------- o6: Yüksek Gerilim (bilgi merdiveni) ---------- */
const GERILIM=["1,5 V","9 V","12 V","24 V","48 V","110 V","220 V","380 V","6,3 kV","34,5 kV","154 kV","380 kV"];
const DEGER=[100,200,300,500,800,1200,1800,2500,3500,5000,7000,10000];
function o6(bitir){const o=oturum(bitir),cek=deste();let k=0,cv,kilit=true,sure=45,y=0,carpildi=0,joker={yari:1,usta:1,degis:1};
ekran(STIL+UST("","")+`<canvas id="el-c" style="height:170px"></canvas><p class="el-not" id="el-not">4. ve 8. basamak güvenli direktir.</p><div class="soru el-kirik" id="el-q" style="min-height:64px"></div><div class="el-sik" id="el-sk"></div><div class="el-joker"><button id="el-j1">✂️ Yarı yarıya</button><button id="el-j2">👷 Ustaya sor</button><button id="el-j3">🔄 Soru değiştir</button></div><button id="el-cek">İn ve puanımı al</button>`);baglaCik(o);
const alinan=()=>k?DEGER[k-1]:0,guvenli=()=>k>=8?DEGER[7]:k>=4?DEGER[3]:0;
function sor(){if(!o.canli())return;cv=cek();kilit=false;sure=45;yaz("el-o",`Basamak ${k+1}/12 · ${DEGER[k]} puan`);yaz("el-q",ipucu(cv,150));const sk=$("el-sk");sk.innerHTML="";
for(const x of secenek(cv)){const b=document.createElement("button");b.textContent=x[0];b.onclick=()=>cevap(x,b);sk.append(b)}}
function cevap(x,b){if(kilit||!o.canli())return;kilit=true;const d=x===cv;if(b)b.classList.add(d?"d":"y");
if(d){k++;yaz("el-not",k===4||k===8?"Güvenli direğe ulaştın!":`Gerilim yükseldi: ${GERILIM[k-1]}`);if(k>=12)o.bit(DEGER[11]+1000,"Zirve! 380 kV hattına ulaştın.",2200);else o.sonra(()=>{yaz("el-not","");sor()},1100)}
else{[...$("el-sk").children].find(e=>e.textContent===cv[0])?.classList.add("d");carpildi=2.4;const p=guvenli();k=k>=8?8:k>=4?4:0;o.bit(p,`${b?"Yanlış cevap":"Süre doldu"}! ${p?"Güvenli direğe indin: "+p+" puan.":"Hat attı."}`,2800);ciz2()}}
function kullan(ad,id,f){dugme($(id),()=>{if(kilit||!joker[ad]||!o.canli())return;joker[ad]=0;$(id).disabled=true;f()})}
kullan("yari","el-j1",()=>kar([...$("el-sk").children].filter(b=>b.textContent!==cv[0])).slice(0,2).forEach(b=>{b.disabled=true}));
kullan("usta","el-j2",()=>yaz("el-not",`Usta: “${buyuk(cv[0][0])}” ile başlıyor, ${cv[0].replace(/[^\p{L}\p{N}]/gu,"").length} harfli.`));
kullan("degis","el-j3",()=>{yaz("el-not","Yeni soru geldi.");sor()});
dugme($("el-cek"),()=>{if(kilit||!o.canli())return;kilit=true;o.bit(alinan(),`Güvenle indin: ${alinan()} puan.`,900)});
function ciz(dt,t){const c=$("el-c");if(!c)return;const[g,W,H]=tuval(c);y+=(k-y)*Math.min(1,dt*5);
const gok=g.createLinearGradient(0,0,0,H);gok.addColorStop(0,"#1a1446");gok.addColorStop(1,"#e4703a");kutu(g,0,0,W,H,0,gok);
const ADIM=34,taban=H-22,kay=Math.max(0,y*ADIM-64),dy=i=>taban-i*ADIM+kay,px=W*.36,gen=i=>48-i*2.4;
kutu(g,0,dy(0)+6,W,60,0,"#1d3b2a");
for(let i=0;i<=12;i++){const yy=dy(i);if(yy<-ADIM||yy>H+ADIM)continue;if(i<12)cizgi(g,[[px-gen(i),yy],[px-gen(i+1),yy-ADIM],[px+gen(i),yy],[px+gen(i+1),yy-ADIM],[px-gen(i),yy]],"#c9d2de",2);
cizgi(g,[[px-gen(i),yy],[px+gen(i),yy]],"#c9d2de",2);
if(i){const guv=i===4||i===8||i===12,gec=i<=k;cizgi(g,[[px+gen(i),yy],[W*.64,yy]],gec?"#ffd34d":"#ffffff40",gec?2.5:1);daire(g,px+gen(i)+4,yy,4,gec?"#fff3a0":"#5b8f7a");kutu(g,W*.64,yy-11,W*.32,22,6,gec?"#ffd34d":guv?"#2f6fb0":"#00000070");metin(g,(guv?"★ ":"")+GERILIM[i-1],W*.8,yy,13,gec?"#231800":"#fff",W*.3)}}
const by=dy(y);kahraman(g,"Elektrik",px,by,.52,carpildi>0?-1:Math.abs(k-y)>.05?1:0,t||0);
if(carpildi>0){carpildi-=dt;for(let i=0;i<3;i++)simsek(g,px+(i-1)*30,by-95,px+(Math.random()-.5)*30,by-20,2)}}
// yanlış cevaptan sonra oyun dursa da düşüş sahnesi çizilir
function ciz2(){let once=null;const f=t=>{if(o.n!==nesil||!$("el-c"))return;ciz(once===null?0:Math.min(.05,(t-once)/1000),t);once=t;if(carpildi>0)requestAnimationFrame(f)};requestAnimationFrame(f)}
sor();
o.dongu((dt,t)=>{if(!kilit){sure-=dt;if(sure<=0){sure=0;cevap(null,null)}}yaz("el-s","⏱ "+Math.ceil(Math.max(0,sure)));ciz(dt,t)})}

/* ---------- o7: Yıldırım Avı (hedef vurma) ---------- */
function o7(bitir){const o=oturum(bitir),cek=deste();let puan=0,can=3,sure=75,cv,bulut=[],kilit=true,cakma=null,isik=0,sorulan=0;
ekran(STIL+UST("","")+`<div class="soru el-kirik" id="el-q"></div><canvas id="el-c" style="height:min(56dvh,460px);min-height:340px;touch-action:manipulation"></canvas><p class="el-not" id="el-not">Doğru terimi taşıyan buluta dokun.</p>`);baglaCik(o);
const c=$("el-c");
function sor(){if(!o.canli())return;cv=cek();kilit=false;cakma=null;sorulan=0;yaz("el-q",ipucu(cv,120));
bulut=secenek(cv).map((x,i)=>({x,i,px:Math.random(),v:(Math.random()<.5?-1:1)*(.1+Math.random()*.08+Math.min(.14,isik*.012)),renk:"#dfe6f5"}))}
c.onpointerdown=e=>{if(kilit||!o.canli())return;const r=c.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;
const b=bulut.find(b=>b.kutu&&x>=b.kutu[0]&&x<=b.kutu[0]+b.kutu[2]&&y>=b.kutu[1]&&y<=b.kutu[1]+b.kutu[3]);if(!b)return;kilit=true;
const d=b.x===cv;cakma={b,z:.8,d};
if(d){isik++;b.renk="#ffe680";puan+=100+Math.max(0,60-Math.floor(sorulan*10));yaz("el-not","Tam isabet! Paratoner yıldırımı topladı.");o.sonra(sor,900)}
else{can--;b.renk="#ff8a80";bulut.find(z=>z.x===cv).renk="#86efac";yaz("el-not","Iska! Doğrusu yeşil bulut.");if(can<=0)o.bit(puan,"Şebeke çöktü!",2000);else o.sonra(sor,2000)}
if(!o.canli())ciz(0,performance.now())};
function ciz(dt,t){const[g,W,H]=tuval(c);
const gok=g.createLinearGradient(0,0,0,H);gok.addColorStop(0,"#0d0b2e");gok.addColorStop(1,"#3a2f6e");kutu(g,0,0,W,H,0,gok);
for(let i=0;i<34;i++){const x=(i*53+t/22)%W,y=(i*97+t/4)%H;cizgi(g,[[x,y],[x-3,y+9]],"#9bb8ff30",1.5)}
for(let i=0;i<10;i++){const bw=W/10,bh=26+(i*17)%30;kutu(g,i*bw+1,H-bh,bw-2,bh+4,2,"#161236");for(let j=0;j<bh/11-1;j++)for(let k=0;k<2;k++)kutu(g,i*bw+6+k*(bw-16),H-bh+6+j*11,5,5,1,(i*3+j+k)%9<isik?"#ffd34d":"#3b3566")}
const tx=W/2,ty=H-66;cizgi(g,[[tx,H-18],[tx,ty]],"#cfd8e3",3);daire(g,tx,ty,4,"#ffd34d");kutu(g,tx-18,H-22,36,22,2,"#4a466e");
const sira=(H-82)/Math.max(1,bulut.length),bg=Math.min(W*.62,230),bh=Math.min(sira-6,74);
for(const b of bulut){if(!kilit){b.px+=b.v*dt*1.6;if(b.px<0){b.px=0;b.v=Math.abs(b.v)}if(b.px>1){b.px=1;b.v=-Math.abs(b.v)}}
const x=4+b.px*(W-bg-8),y=8+b.i*sira;b.kutu=[x,y,bg,bh];
for(const[fx,fy,fr]of[[.2,.45,.34],[.42,.3,.4],[.66,.34,.36],[.82,.55,.3]])daire(g,x+bg*fx,y+bh*fy+4,bh*fr,b.renk);kutu(g,x+4,y+bh*.3,bg-8,bh*.68,bh*.3,b.renk);
let boy=15,l;do{g.font=`800 ${boy}px system-ui,sans-serif`;l=satirla(g,b.x[0],bg-22)}while(l.length*boy*1.1>bh*.72&&--boy>8);
l.forEach((s,i)=>metin(g,s,x+bg/2,y+bh*.6+(i-(l.length-1)/2)*boy*1.1,boy,"#171436"))}
if(cakma){cakma.z-=dt;const[x,y]=cakma.b.kutu;if(cakma.z>0)simsek(g,x+bg/2,y+bh,cakma.d?tx:x+bg/2+40,cakma.d?ty:H-20,cakma.d?6:3);if(cakma.d&&cakma.z>.6)kutu(g,0,0,W,H,0,"#ffffff30")}}
sor();
o.dongu((dt,t)=>{sure-=dt;sorulan+=dt;yaz("el-o",`⭐ ${puan}`);yaz("el-s",`${"❤️".repeat(Math.max(0,can))} ⏱ ${Math.max(0,Math.ceil(sure))}`);
if(sure<=0){kilit=true;return o.bit(puan?puan+can*100:0,"Fırtına dindi, süre bitti!")}
ciz(dt,t)})}

/* ---------- o8: Arıza Avı (ipucu avı) ---------- */
const OLCUM=[100,80,60,40,25];
function o8(bitir){const o=oturum(bitir),cek=deste(),TOPLAM=10;let puan=0,can=3,no=0,sure=240,cv,acik=0,kilit=true,sonuc=0,ibre=0,parca=[];
ekran(STIL+UST("","")+`<canvas id="el-c" style="height:128px"></canvas><p class="el-not" id="el-not">Az ölçümle bulursan çok puan alırsın.</p><div class="el-olcum" id="el-ol"></div><button class="ana" id="el-ac" style="font-size:16px">🔍 Yeni ölçüm yap</button><div class="el-sik" id="el-sk"></div>`);baglaCik(o);
// anlam üç parçaya bölünür; sonra harf sayısı ve ilk harf gelir
function bol(t){const w=t.split(/\s+/),n=Math.max(1,Math.ceil(w.length/3));return[0,1,2].map(i=>w.slice(i*n,i===2?w.length:(i+1)*n).join(" "))}
function liste(){const harf=cv[0].replace(/[^\p{L}\p{N}]/gu,"").length;
const ic=[parca[0],parca[1],parca[2],`Terimde ${harf} harf var.`,`İlk harfi “${buyuk(cv[0][0])}”.`];
const ad=["Anlamın başı","Anlamın ortası","Anlamın sonu","Harf sayısı","İlk harf"];
$("el-ol").innerHTML=ic.map((s,i)=>i<acik?`<div><i></i><span><b>${ad[i]}:</b> ${esc(s||"(anlam burada bitiyor)")}</span></div>`:`<div class="kapali"><i></i><span>${ad[i]}</span></div>`).join("");
$("el-ac").disabled=acik>=5}
function ustYaz(){yaz("el-o",`Arıza ${no}/${TOPLAM} · ⭐ ${puan}`);yaz("el-s",`${"❤️".repeat(Math.max(0,can))} ⏱ ${Math.max(0,Math.ceil(sure))}`)}
function sor(){if(!o.canli())return;no++;cv=cek();acik=1;kilit=false;sonuc=0;parca=bol(ipucu(cv,240));liste();ustYaz();const sk=$("el-sk");sk.innerHTML="";
for(const x of secenek(cv)){const b=document.createElement("button");b.textContent=x[0];b.onclick=()=>cevap(x,b);sk.append(b)}}
function cevap(x,b){if(kilit||!o.canli())return;kilit=true;const d=x===cv;b.classList.add(d?"d":"y");sonuc=d?1:-1;
if(d){puan+=OLCUM[acik-1];yaz("el-not",`Arıza giderildi! +${OLCUM[acik-1]} puan`)}
else{can--;yaz("el-not","Yanlış teşhis! Doğrusu yeşil.");[...$("el-sk").children].find(e=>e.textContent===cv[0])?.classList.add("d")}
acik=5;liste();ustYaz();const bekle=d?1400:2600;
if(can<=0||no>=TOPLAM){o.bit(puan+can*50,can<=0?"Devre yandı, hakkın bitti!":"Bütün arızalar tarandı!",bekle);ibre=d?OLCUM[0]:0;ciz(1,0)}else o.sonra(sor,bekle)}
dugme($("el-ac"),()=>{if(kilit||!o.canli()||acik>=5)return;acik++;liste()});
function ciz(dt,t){const c=$("el-c");if(!c)return;const[g,W,H]=tuval(c),deger=sonuc<0?0:OLCUM[Math.min(4,acik-1)];ibre+=(deger-ibre)*Math.min(1,dt*6);
kutu(g,0,0,W,H,0,"#0d4a35");for(const y of[24,104]){cizgi(g,[[0,y],[W*.14,y],[W*.18,y+10]],"#c9a227",2);cizgi(g,[[W,y],[W*.86,y],[W*.82,y-10]],"#c9a227",2)}
// ölçü aleti: ibre bu sorudan alınabilecek puanı gösterir
const x=W/2,gen=Math.min(190,W-90);kutu(g,x-gen/2,6,gen,116,14,"#f5b800");kutu(g,x-gen/2+10,14,gen-20,76,8,"#e9f5e1");
const y=84,r=52,ac=Math.PI*(1.12+.76*ibre/100);g.strokeStyle="#334155";g.lineWidth=3;g.beginPath();g.arc(x,y,r,Math.PI*1.12,Math.PI*1.88);g.stroke();
for(let i=0;i<=8;i++){const a=Math.PI*(1.12+.095*i);cizgi(g,[[x+Math.cos(a)*(r-6),y+Math.sin(a)*(r-6)],[x+Math.cos(a)*r,y+Math.sin(a)*r]],"#334155",1.5)}
cizgi(g,[[x,y],[x+Math.cos(ac)*(r+2),y+Math.sin(ac)*(r+2)]],"#dc2626",3);daire(g,x,y,6,"#111");metin(g,sonuc<0?"0 PUAN":deger+" PUAN",x,66,15,"#14532d");
daire(g,x-gen/2+24,106,8,"#e5484d");daire(g,x+gen/2-24,106,8,"#111");daire(g,x,106,9,"#39424e");cizgi(g,[[x,106],[x+5,100]],"#fff",2);
cizgi(g,[[x-gen/2+24,106],[x-gen/2-6,118],[x-gen/2-22,86]],"#e5484d",3);cizgi(g,[[x+gen/2-24,106],[x+gen/2+6,118],[x+gen/2+22,86]],"#111",3);
const led=sonuc>0?"#4ade80":sonuc<0?"#ef4444":Math.sin(t/200)>0?"#ffd34d":"#6b5a12";for(const px of[20,W-20]){g.save();g.shadowColor=led;g.shadowBlur=14;daire(g,px,64,8,led);g.restore()}
if(sonuc<0)for(let i=0;i<3;i++)simsek(g,x+(i-1)*50,0,x+(i-1)*30,40,2)}
sor();
o.dongu((dt,t)=>{sure-=dt;ustYaz();if(sure<=0){kilit=true;return o.bit(puan,"Süre bitti!")}ciz(dt,t)})}

/* ---------- kapaklar (100x100) ---------- */
const zemin=(g,u,v)=>{const q=g.createLinearGradient(0,0,0,100);q.addColorStop(0,u);q.addColorStop(1,v);kutu(g,0,0,100,100,0,q)};
const KAPAK={
o1(g){zemin(g,"#e8ecf0","#9aa5b1");kutu(g,6,44,88,10,1,"#6b7481");[20,50,80].forEach((x,i)=>{kutu(g,x-13,22,26,58,4,"#fff");kutu(g,x-13,22,26,9,2,"#39424e");kutu(g,x-7,38,14,24,3,"#2b3442");kutu(g,x-5,i===1?52:40,10,8,2,i===1?"#e5484d":"#22c55e");daire(g,x,71,4,i===1?"#c4ccd6":"#22c55e")});daire(g,20,11,5,"#22c55e");daire(g,50,11,5,"#5b6472");daire(g,80,11,5,"#22c55e");metin(g,"= ?",50,91,13,"#1f2937")},
o2(g){zemin(g,"#0fb5a8","#056b73");kutu(g,0,0,50,100,0,"#00000025");daire(g,50,36,30,"#fff4");daire(g,50,36,21,"#ffe45e");daire(g,43,29,5,"#fff");kutu(g,40,55,20,13,3,"#dee2e6");cizgi(g,[[44,68],[20,74],[18,92]],"#e5484d",4);cizgi(g,[[56,68],[80,74],[82,92]],"#111",4);metin(g,"✗",15,40,26,"#ffd0cc");metin(g,"✓",85,40,26,"#d6ffe2")},
o3(g){zemin(g,"#2563eb","#172a73");kutu(g,10,10,80,22,3,"#e8e2c8");[22,41,60,79].forEach((x,i)=>{kutu(g,x-7,8,14,6,1,"#2f9e63");daire(g,x,23,4,"#555");const hx=[60,22,79,41][i],f=["#ff5d5d","#ffd34d","#4ade80","#f472b6"][i];g.strokeStyle=f;g.lineWidth=4.5;g.beginPath();g.moveTo(x,27);g.bezierCurveTo(x,55,hx,45,hx,70);g.stroke();daire(g,hx,80,10,"#fff");kutu(g,hx-10,69,20,5,2,f);metin(g,"MATO"[i],hx,81,12,"#111")})},
o4(g){zemin(g,"#0d6b45","#063b27");for(const[a,b,c,d]of[[0,14,30,14],[70,86,100,86],[86,0,86,28],[14,72,14,100]])cizgi(g,[[a,b],[c,d]],"#c9a227",2.5);cizgi(g,[[26,26],[74,74]],"#ffd34d",17);for(let i=0;i<9;i++){const x=26+(i%3)*24,y=26+(i/3|0)*24,d=i%4===0;if(!d){daire(g,x,y,10,"#c9a227");daire(g,x,y,8,"#0d3b2c")}metin(g,["O","F","A","W","H","V","K","T","M"][i],x,y+1,12,d?"#1d1600":"#fff")}},
o5(g){zemin(g,"#ffe066","#f59f00");const n=[[10,84],[10,62],[34,62],[34,36],[60,36],[60,58],[78,58]];cizgi(g,n,"#1f2937",12);cizgi(g,n,"#f97316",6);kutu(g,72,49,18,18,5,"#fff");daire(g,82,54,2.5,"#111");daire(g,82,62,2.5,"#111");kutu(g,89,53,8,3,1,"#8a6d00");kutu(g,89,61,8,3,1,"#8a6d00");for(const[x,y,h]of[[24,18,"A"],[55,14,"M"],[84,26,"P"],[56,82,"E"]]){daire(g,x,y,11,"#fff");kutu(g,x-5,y+9,10,5,1,"#5b6472");metin(g,h,x,y+1,13,"#3a2a00")}},
o6(g){zemin(g,"#5b2a86","#ff7a45");daire(g,76,70,16,"#ffd34d");kutu(g,0,90,100,10,0,"#24421f");cizgi(g,[[22,92],[38,10],[46,10],[62,92]],"#10151d",3.5);for(const y of[24,40,56,74]){const k=(y-10)*.195;cizgi(g,[[38-k,y],[46+k,y]],"#10151d",2.5);cizgi(g,[[38-k,y],[46+k+3,y+16]],"#10151d",1.5)}cizgi(g,[[18,24],[66,24]],"#10151d",3);for(const x of[18,66]){cizgi(g,[[x,24],[x,32]],"#fff",2);daire(g,x,33,3,"#5ee7ff")}g.strokeStyle="#10151d";g.lineWidth=1.5;g.beginPath();g.moveTo(66,34);g.quadraticCurveTo(84,48,102,36);g.stroke();metin(g,"⚡",80,20,20,"#ffe45e")},
o7(g){zemin(g,"#0d0b2e","#46388a");for(const[x,y]of[[24,22],[74,18]]){daire(g,x-12,y+3,10,"#aab4d8");daire(g,x,y-4,14,"#cdd5f0");daire(g,x+13,y+3,10,"#aab4d8");kutu(g,x-20,y+2,40,11,5,"#cdd5f0")}cizgi(g,[[24,34],[40,48],[30,52],[50,70]],"#ffe45e",5);cizgi(g,[[50,70],[50,92]],"#cfd8e3",3);daire(g,50,70,4,"#fff");kutu(g,34,88,32,14,2,"#14102e");g.strokeStyle="#ff5d5d";g.lineWidth=2.5;g.beginPath();g.arc(74,62,14,0,7);g.stroke();cizgi(g,[[74,42],[74,54]],"#ff5d5d",2.5);cizgi(g,[[74,70],[74,82]],"#ff5d5d",2.5);cizgi(g,[[54,62],[66,62]],"#ff5d5d",2.5);cizgi(g,[[82,62],[94,62]],"#ff5d5d",2.5)},
o8(g){zemin(g,"#d6336c","#6b0f3a");kutu(g,8,10,84,60,5,"#14532d");for(const y of[22,40,58])cizgi(g,[[14,y],[34,y],[42,y+8],[86,y+8]],"#c9a227",2);for(const[x,y]of[[20,30],[70,22],[74,54],[24,52]])kutu(g,x,y,12,8,2,"#111");cizgi(g,[[64,58],[86,86]],"#1f2937",10);daire(g,48,42,26,"#1f2937");daire(g,48,42,21,"#d9f4ff");cizgi(g,[[30,42],[42,42]],"#c2410c",4);cizgi(g,[[55,42],[66,42]],"#c2410c",4);simsek(g,44,34,54,52,3);metin(g,"ARIZA?",40,86,14,"#fff")}};

const O=(k,ad,acik,oyna)=>[k,{ad,acik,kapak:KAPAK[k],oyna}];
EKSTRA["Elektrik"]=Object.fromEntries([
O("o1","Sigorta Kutusu","Panodaki sigortaları kaldır, her terimi anlamıyla eşleştirip lambaları yak.",o1),
O("o2","Test Lambası","Kartı doğruysa sağa, yanlışsa sola kaydır; fitil yanmadan karar ver.",o2),
O("o3","Kablo Bağlama","Harf fişlerini klemense doğru sırayla bağlayıp terimi kur.",o3),
O("o4","Devre Haritası","Anlamları oku, gizli terimleri devre kartının üstünde bul.",o4),
O("o5","Kablo Yılanı","Uzayan kabloyu yönlendir, terimin harflerini sırayla topla.",o5),
O("o6","Yüksek Gerilim","12 basamaklı direğe tırman, 1,5 volttan 380 kilovolta ulaş.",o6),
O("o7","Yıldırım Avı","Doğru terimi taşıyan buluta dokun, yıldırımı paratonere indir.",o7),
O("o8","Arıza Avı","İpuçlarını ölçüm ölçüm aç, arızalı terimi ne kadar erken bulursan o kadar çok puan al.",o8)]);
})();
</script>
