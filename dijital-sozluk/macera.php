<?php /* Karakterli maceralar: her alanın kendi kahramanı. oyun.php sayfaya ekler. */ ?>
<script>
const KAHRAMAN={"Bilişim":["Siber Kale","Bit","Robot Bit ile sunucunu virüslerden koru. Her doğru terim lazeri ateşler."],
"Elektrik":["Kısa Devre","Volti","Volti ile kıvılcım yetişmeden akımı lambaya ulaştır. Doğru terim sana parça çevirme hakkı verir."],
"Metal":["Demirci Ustası","Demir Usta","Metal soğumadan döv! Her doğru terim tam isabet bir çekiç vuruşu."],
"Mobilya":["Usta Atölyesi","Ada Usta","Müşteri beklerken mobilyayı yetiştir. Her doğru terim bir parça ekler."]};
for(const a in KAHRAMAN){TEMA[a].oyun.macera=KAHRAMAN[a][0];TEMA[a].acik.macera=KAHRAMAN[a][2]}

function kutu(g,x,y,w,h,r,f){g.fillStyle=f;g.beginPath();g.roundRect(x,y,w,h,r);g.fill()}
function daire(g,x,y,r,f){g.fillStyle=f;g.beginPath();g.arc(x,y,r,0,7);g.fill()}
function cizgi(g,n,f,w){g.strokeStyle=f;g.lineWidth=w;g.lineCap=g.lineJoin="round";g.beginPath();n.forEach((p,i)=>i?g.lineTo(p[0],p[1]):g.moveTo(p[0],p[1]));g.stroke()}
// Kahraman: (x,y) ayaklarının ortası, ruh: 1 sevinçli, -1 üzgün, 0 normal
function kahraman(g,a,x,y,s,ruh,t){const zip=ruh>0?Math.abs(Math.sin(t/110))*9:Math.sin(t/400)*1.5;
g.save();g.translate(x,y);g.scale(s,s);g.fillStyle="#0005";g.beginPath();g.ellipse(0,0,24,5,0,0,7);g.fill();g.translate(ruh<0?Math.sin(t/40)*2:0,-zip);
const kol=ruh>0?-62:-24,govde={"Bilişim":"#2bb37a","Elektrik":"#2f6fb0","Metal":"#59616e","Mobilya":"#3f7d5a"}[a];
cizgi(g,[[-9,-22],[-10,-3]],"#1f2a44",9);cizgi(g,[[9,-22],[10,-3]],"#1f2a44",9);
cizgi(g,[[-15,-44],[-27,(kol-34)/2],[-26,kol]],govde,8);cizgi(g,[[15,-44],[27,(kol-34)/2],[26,kol]],govde,8);
daire(g,-26,kol,5,"#f0bd94");daire(g,26,kol,5,"#f0bd94");kutu(g,-18,-52,36,34,11,govde);
let goz="#1b1b22";
if(a=="Bilişim"){kutu(g,-23,-96,46,40,13,"#cfe0ee");kutu(g,-18,-90,36,27,8,"#06251f");cizgi(g,[[0,-96],[0,-106]],"#cfe0ee",3);daire(g,0,-108,4,ruh<0?"#ef4444":"#4dffa8");goz=ruh<0?"#ff7a70":"#4dffa8";kutu(g,-10,-44,20,14,4,"#06251f");kutu(g,-6,-39,12,3,1,"#4dffa8")}
else{daire(g,0,-72,21,"#f0bd94")}
if(a=="Elektrik"){g.fillStyle="#ffd34d";g.beginPath();g.arc(0,-79,23,Math.PI,0);g.fill();kutu(g,-28,-81,56,6,3,"#ffd34d");kutu(g,-4,-101,8,14,3,"#f5b800");g.fillStyle="#ffd34d";g.beginPath();[[3,-48],[-7,-35],[0,-35],[-3,-23],[8,-39],[1,-39]].forEach((p,i)=>i?g.lineTo(...p):g.moveTo(...p));g.fill()}
if(a=="Metal"){kutu(g,-14,-44,28,28,5,"#8a5a32");g.fillStyle="#2b2f37";g.beginPath();g.arc(0,-80,22,Math.PI,0);g.fill();kutu(g,-17,-96,34,11,4,"#8aa0b4");kutu(g,-13,-94,26,6,2,"#16304a");cizgi(g,[[-11,-62],[-3,-65],[3,-65],[11,-62]],"#4a2f1d",5)}
if(a=="Mobilya"){g.fillStyle="#6b4222";g.beginPath();g.arc(0,-74,23,Math.PI*.95,Math.PI*.05);g.fill();daire(g,-21,-66,8,"#6b4222");daire(g,21,-66,8,"#6b4222");kutu(g,-20,-99,40,11,5,"#e9723d");cizgi(g,[[18,-88],[29,-73]],"#ffd34d",4);kutu(g,-18,-32,36,8,2,"#8a5a32");kutu(g,-12,-30,6,11,2,"#cfd8e3")}
const gy=a=="Bilişim"?-80:-72;
for(const i of[-8,8]){if(ruh>0)cizgi(g,[[i-4,gy],[i,gy-4],[i+4,gy]],goz,3);else daire(g,i,gy,3,goz)}
const ay=a=="Bilişim"?-69:-58;cizgi(g,ruh>0?[[-7,ay-2],[0,ay+4],[7,ay-2]]:ruh<0?[[-6,ay+3],[0,ay-1],[6,ay+3]]:[[-5,ay],[5,ay]],goz,2.5);
g.restore()}

// --- sahneler: S.ciz(g,W,H,t,dt), S.dogru(çarpan), S.yanlis(); o = ortak durum
const SAHNE={
"Elektrik"(o){const Y=[-1,0,1,0],X=[0,1,0,-1],SUT=4,SAT=3;let iz,kare,bas1,son1,sure,hak=3,seviye=0,isik=0,yanik=0,kutular=[];
const yon=c=>c.u.map(d=>(d+c.r)%4);
function bagli(){let x=0,y=bas1,giris=3;const gorulmus=[];for(let k=0;k<20;k++){const c=kare[y]&&kare[y][x];if(!c||gorulmus.includes(c))return false;const u=yon(c);if(!u.includes(giris))return false;gorulmus.push(c);const cik=u[0]==giris?u[1]:u[0];if(x==SUT-1&&y==son1&&cik==1)return true;x+=X[cik];y+=Y[cik];giris=(cik+2)%4}return false}
function kur(){bas1=Math.random()*SAT|0;iz=0;kare=[...Array(SAT)].map(()=>[...Array(SUT)].map(()=>({u:Math.random()<.5?[3,1]:[3,0],r:Math.random()*4|0,yol:null})));
let y=bas1,giris=3;for(let x=0;x<SUT;x++){const hedef=Math.random()*SAT|0;for(;;){const cik=y<hedef?2:y>hedef?0:1,c=kare[y][x];c.yol=[giris,cik];c.u=(giris+2)%4==cik?[3,1]:[3,0];giris=(cik+2)%4;if(cik==1)break;y+=Y[cik]}}
son1=y;if(bagli()){const c=kare[bas1][0];c.r=(c.r+1)%4}sure=Math.max(22,48-seviye*4)}
const uyar=c=>{const u=yon(c);return c.yol&&c.yol.every(d=>u.includes(d))};
function kontrol(){if(!yanik&&bagli()){yanik=1.6;o.puan+=100+Math.round((1-iz)*150);o.ruh(1,"Lamba yandı! Mahalle aydınlandı.");isik++}}
kur();
return{ipucu:()=>`Parçaya dokunup çevir · ⚡ ${hak} hak`,
dokun(px,py){if(yanik)return;const k=kutular.find(k=>px>=k.x&&px<k.x+k.b&&py>=k.y&&py<k.y+k.b);if(!k)return;if(!hak){o.ruh(0,"Çevirme hakkın bitti. Doğru terimi bil!");return}hak--;k.c.r=(k.c.r+1)%4;kontrol()},
dogru(c){hak+=2+(c>1);iz=Math.max(0,iz-.2);o.ruh(1,"Enerji geldi: parça çevirebilirsin!")},
yanlis(){iz+=.12;o.ruh(-1,"Kıvılcım hızlandı!")},
ciz(g,W,H,t,dt){if(yanik){yanik-=dt;if(yanik<=0){yanik=0;seviye++;kur()}}else{iz+=dt/sure;if(iz>=1){o.kayip("Kısa devre oldu! Yeni devre.");kur()}}
for(let i=0;i<14;i++){const bw=W/14,bh=14+(i*7)%22;kutu(g,i*bw+1,30-bh+10,bw-2,bh,2,"#1b1740");for(let j=0;j<bh/8-1;j++)daire(g,i*bw+bw/2,44-bh+j*8,2,i<isik*2?"#ffd34d":"#3b3566")}
const b=Math.min((W-96)/SUT,(H-66)/SAT),x0=58,y0=48;kutular=[];
kare.forEach((s,y)=>s.forEach((c,x)=>{const px=x0+x*b,py=y0+y*b,mx=px+b/2,my=py+b/2;kutu(g,px+2,py+2,b-4,b-4,8,"#ffffff14");const f=yanik?"#ffd34d":uyar(c)?"#5ee7ff":"#8b86b8";for(const d of yon(c))cizgi(g,[[mx,my],[mx+X[d]*b/2,my+Y[d]*b/2]],f,7);daire(g,mx,my,5,f);kutular.push({x:px,y:py,b,c})}));
const gy=y0+bas1*b+b/2,cy=y0+son1*b+b/2,sag=x0+SUT*b;cizgi(g,[[x0-14,gy],[x0,gy]],"#5ee7ff",7);
cizgi(g,[[4,H-10],[W-4,H-10]],"#ffffff30",5);cizgi(g,[[4,H-10],[4+(W-8)*Math.min(1,iz),H-10]],"#ff9a4d",5);daire(g,4+(W-8)*Math.min(1,iz),H-10,5+Math.sin(t/60)*2,"#fff3a0");
g.save();if(yanik){g.shadowColor="#ffd34d";g.shadowBlur=30}daire(g,sag+18,cy,14,yanik?"#ffd34d":"#4a466e");g.restore();kutu(g,sag+11,cy+12,14,9,2,"#aab");
kahraman(g,"Elektrik",30,H-16,Math.min(.62,H/420),o.r(),t)}}},

"Bilişim"(o){let v=[],dalga=0,sira=0,lazer=[],bekle=0;
function yeni(){dalga++;const buyukv=dalga%5==0;v.push({x:1,can:buyukv?3:1,b:buyukv,s:sira++%3})}
yeni();
return{ipucu:()=>`Dalga ${dalga} · virüsler sunucuya ulaşmasın`,dokun(){},
dogru(c){const hedef=[...v].sort((a,b)=>a.x-b.x).slice(0,c>1?2:1);hedef.forEach(h=>{lazer.push({x:h.x,s:h.s,s2:.35});if(--h.can<=0){v.splice(v.indexOf(h),1);o.puan+=h.b?100:15}else h.x=Math.min(1,h.x+.15)});o.ruh(1,c>1?"Çift atış!":"Virüs vuruldu!")},
yanlis(){v.forEach(x=>x.x-=.1);o.ruh(-1,"Virüsler atağa geçti!")},
ciz(g,W,H,t,dt){bekle+=dt;if(!v.length||bekle>Math.max(3.5,8-dalga*.25)){yeni();bekle=0}
for(let i=0;i<W;i+=26){g.fillStyle="#4dffa81a";g.fillText((Math.floor(t/400+i)%2),i,(t/18+i*7)%H)}
const serit=s=>H*(.3+s*.24),sx=x=>84+(W-104)*x;
kutu(g,8,H*.16,34,H*.7,6,"#0d3b30");for(let i=0;i<6;i++){kutu(g,13,H*.2+i*H*.1,24,5,2,"#1d6b52");daire(g,33,H*.2+i*H*.1+2.5,2,(t/200+i|0)%3?"#4dffa8":"#ffd34d")}
for(const h of[...v]){h.x-=dt*(.04+Math.min(.07,dalga*.003))*(h.b?.6:1);if(h.x<=0){v.splice(v.indexOf(h),1);o.kayip("Sunucuya virüs sızdı!");continue}
const px=sx(h.x),py=serit(h.s)+Math.sin(t/150+h.s*2)*4,r=h.b?22:13,f=h.b?"#c026d3":"#ef4444";for(let i=0;i<8;i++){const a=i*Math.PI/4+t/600;cizgi(g,[[px,py],[px+Math.cos(a)*r*1.45,py+Math.sin(a)*r*1.45]],f,3)}daire(g,px,py,r,f);daire(g,px-r*.35,py-r*.15,r*.22,"#fff");daire(g,px+r*.35,py-r*.15,r*.22,"#fff");cizgi(g,[[px-r*.4,py+r*.45],[px,py+r*.2],[px+r*.4,py+r*.45]],"#3a0512",2.5);
if(h.b)for(let i=0;i<h.can;i++)daire(g,px-10+i*10,py-r*1.8,3.5,"#fff")}
lazer=lazer.filter(l=>(l.s2-=dt)>0);for(const l of lazer){cizgi(g,[[74,H-62],[sx(l.x),serit(l.s)]],"#4dffa8",4);daire(g,sx(l.x),serit(l.s),26*(1-l.s2),"#fff6")}
kahraman(g,"Bilişim",60,H-6,Math.min(.85,H/300),o.r(),t)}}},

"Metal"(o){const AD=["Dişli","Anahtar","At Nalı","Somun","Zincir Halkası"];let is=1,adim=0,n=0,raf=[],vur=0,kiv=[];
function urun(g,i,x,y,s,f){g.save();g.translate(x,y);g.scale(s,s);
if(i==0){for(let k=0;k<8;k++){const a=k*Math.PI/4;cizgi(g,[[Math.cos(a)*12,Math.sin(a)*12],[Math.cos(a)*19,Math.sin(a)*19]],f,8)}daire(g,0,0,14,f);daire(g,0,0,5,"#171b22")}
else if(i==1){cizgi(g,[[-10,0],[18,0]],f,8);g.strokeStyle=f;g.lineWidth=7;g.beginPath();g.arc(-17,0,9,.7,5.6);g.stroke()}
else if(i==2){g.strokeStyle=f;g.lineWidth=9;g.lineCap="round";g.beginPath();g.arc(0,-2,14,2.6,.54);g.stroke()}
else if(i==3){g.fillStyle=f;g.beginPath();for(let k=0;k<6;k++){const a=k*Math.PI/3;g.lineTo(Math.cos(a)*18,Math.sin(a)*18)}g.fill();daire(g,0,0,7,"#171b22")}
else{g.strokeStyle=f;g.lineWidth=7;g.beginPath();g.ellipse(0,0,19,11,0,0,7);g.stroke()}g.restore()}
return{ipucu:()=>`${AD[n%5]} dövülüyor · ${adim}/4 vuruş`,dokun(){},
dogru(c){adim+=c>2?2:1;is=Math.min(1,is+.25);vur=.35;for(let i=0;i<18;i++)kiv.push({x:0,y:0,vx:Math.random()*240-120,vy:-Math.random()*200,s:.7});o.puan+=10;o.ruh(1,c>2?"Ustalık vuruşu! İki kat şekillendi.":"Tam isabet!");
if(adim>=4){raf.push(n%5);o.puan+=100;o.ruh(1,AD[n%5]+" hazır, rafa kaldırıldı!");n++;adim=0;is=1}},
yanlis(){is-=.18;o.ruh(-1,"Boşa vurdun, metal soğuyor!")},
ciz(g,W,H,t,dt){is-=dt/Math.max(10,20-n);if(is<=0){o.kayip("Metal soğudu, parça bozuldu!");is=1;adim=0}
kutu(g,W-92,H-96,80,84,8,"#3a2a26");kutu(g,W-80,H-70,56,44,22,"#ff6a1f");for(let i=0;i<4;i++)daire(g,W-66+i*11,H-34-Math.abs(Math.sin(t/120+i))*20,6,"#ffd34d99");
kutu(g,6,30,W-12,6,3,"#8a5a32");raf.slice(-7).forEach((u,i)=>urun(g,u,32+i*42,18,.75,"#cfd8e3"));
const ax=W*.46,ay=H-62;kutu(g,ax-52,ay,104,20,6,"#8892a2");kutu(g,ax-22,ay+20,44,28,3,"#5b6472");kutu(g,ax-36,ay+46,72,12,4,"#5b6472");
const renk=`rgb(255,${80+is*150|0},${40+is*40|0})`;g.save();g.shadowColor=renk;g.shadowBlur=26*is;if(adim<1)kutu(g,ax-26,ay-13,52,13,5,renk);else{g.globalAlpha=.45+adim*.18;urun(g,n%5,ax,ay-18,.7+adim*.15,renk)}g.restore();
vur=Math.max(0,vur-dt);const ac=vur?-.05:-1.15;g.save();g.translate(ax-58,ay-24);g.rotate(ac+Math.PI/2);cizgi(g,[[0,0],[0,-48]],"#8a5a32",7);kutu(g,-14,-62,28,17,4,"#c9d2de");g.restore();
kiv=kiv.filter(k=>(k.s-=dt)>0);for(const k of kiv){k.x+=k.vx*dt;k.y+=k.vy*dt;k.vy+=420*dt;daire(g,ax+k.x,ay-10+k.y,2.5,"#ffd34d")}
kutu(g,10,H-9,W-20,6,3,"#ffffff25");kutu(g,10,H-9,(W-20)*Math.max(0,is),6,3,renk);
kahraman(g,"Metal",ax-84,H-12,Math.min(.95,H/270),o.r(),t)}}},

"Mobilya"(o){const M=[["Sandalye",[[-20,-30,40,7],[-20,-23,6,23],[14,-23,6,23],[-20,-64,7,34]]],["Masa",[[-32,-36,64,8],[-28,-28,7,28],[21,-28,7,28],[-14,-48,10,12]]],["Kitaplık",[[-26,-68,6,68],[20,-68,6,68],[-20,-68,40,6],[-20,-36,40,6]]],["Dolap",[[-28,-68,56,68],[-24,-62,23,56],[1,-62,23,56],[-5,-38,10,5]]],["Karyola",[[-34,-22,68,10],[-34,-52,8,52],[26,-34,8,34],[-24,-32,20,10]]]];
let n=0,adim=0,sabir=1,oda=[],veda=0;
function ciz1(g,i,k,x,y,s){M[i][1].forEach((p,j)=>{const f=j<k?(j%2?"#c98d55":"#e9b77d"):"#ffffff1f";kutu(g,x+p[0]*s,y+p[1]*s,p[2]*s,p[3]*s,3*s,f)})}
return{ipucu:()=>`Sipariş: ${M[n%5][0]} · ${adim}/4 parça`,dokun(){},
dogru(c){adim+=c>2?2:1;sabir=Math.min(1,sabir+.12);veda=.3;o.puan+=10;o.ruh(1,c>2?"Seri montaj! İki parça birden.":"Parça yerine oturdu!");
if(adim>=4){oda.push(n%5);o.puan+=100+Math.round(sabir*60);o.ruh(1,M[n%5][0]+" teslim edildi, müşteri çok mutlu!");n++;adim=0;sabir=1}},
yanlis(){sabir-=.18;o.ruh(-1,"Yanlış parça, müşteri sabırsızlanıyor!")},
ciz(g,W,H,t,dt){sabir-=dt/Math.max(20,42-n*3);if(sabir<=0){o.kayip("Müşteri beklemekten sıkıldı!");sabir=1;adim=0;n++}
kutu(g,6,6,W-12,54,8,"#f3e3cc22");kutu(g,6,56,W-12,5,2,"#8a5a32");oda.slice(-8).forEach((u,i)=>ciz1(g,u,4,32+i*40,56,.6));if(!oda.length){g.fillStyle="#fff9";g.font="13px system-ui";g.textAlign="center";g.fillText("Teslim ettiklerin odayı dolduracak",W/2,36)}
kutu(g,W*.5-62,H-26,124,10,3,"#8a5a32");ciz1(g,n%5,adim,W*.5,H-26,Math.min(1.35,(H-92)/70));
const mx=W-36,my=H-52,ruh=sabir>.6?1:sabir>.3?0:-1;kutu(g,mx-17,my,34,44,12,["#7c5cd6","#d6705c","#3f8fd0"][n%3]);daire(g,mx,my-18,19,"#f0bd94");g.fillStyle="#33241c";g.beginPath();g.arc(mx,my-23,20,Math.PI,0);g.fill();daire(g,mx-7,my-19,2.5,"#111");daire(g,mx+7,my-19,2.5,"#111");cizgi(g,[[mx-6,my-9-ruh*-1],[mx,my-9+ruh*3],[mx+6,my-9-ruh*-1]],"#111",2.5);
kutu(g,mx-24,my-54,48,7,3,"#ffffff30");kutu(g,mx-24,my-54,48*Math.max(0,sabir),7,3,ruh>0?"#22c55e":ruh?"#ef4444":"#ffd34d");
kahraman(g,"Mobilya",36,H-10,Math.min(.95,H/270),o.r(),t)}}}};

function macera(bitir){const n=nesil,cek=deste(),a=alan,geri=[];let can=3,seri=0,dogru=0,soru=0,cv,kilit,ruh=0,ruhSon=0,onceki,gecti=false,bitti=false;
const rekor=(SIRA[a+"|macera|"+mod]||[])[0];
ekran(`<div class="ust">${cikis()}<span id="p"></span><span id="s"></span><span id="z"></span></div><canvas id="c" style="height:36dvh;touch-action:manipulation"></canvas><p id="soz" style="font-size:14px;font-weight:700;color:var(--r);min-height:20px"></p><p class="soluk" id="d" style="font-size:12px"></p><div class="soru" id="q" style="min-height:64px"></div><div class="iki" id="sk"></div>`);dugme($("cik"),menu);
const o={puan:0,r:()=>Date.now()<ruhSon?ruh:0,ruh(r,soz){ruh=r;ruhSon=Date.now()+900;$("soz").textContent=KAHRAMAN[a][1]+": "+soz},kayip(soz){can--;seri=0;o.ruh(-1,soz)}};
const S=SAHNE[a](o),c=$("c");c.onpointerdown=e=>{if(!bitti)S.dokun(e.offsetX,e.offsetY)};
$("soz").textContent=KAHRAMAN[a][1]+": Hazırım, başlayalım!"+(rekor?` Geçilecek rekor: ${rekor[2]} (${rekor[0]})`:"");
function sor(){soru++;const i=geri.findIndex(x=>x.ne<=soru);cv=i>=0?geri.splice(i,1)[0].c:cek();kilit=false;$("q").textContent=(i>=0?"🔁 Tekrar geldi: ":"")+ipucu(cv,130);$("sk").innerHTML="";
secenek(cv).forEach(x=>{const b=document.createElement("button");b.textContent=x[0];b.onclick=()=>{if(kilit||bitti)return;kilit=true;const d=x===cv;b.classList.add(d?"d":"y");
if(d){seri++;dogru++;const carp=seri>=6?3:seri>=3?2:1;o.puan+=10*carp;S.dogru(carp)}else{seri=0;geri.push({c:cv,ne:soru+3});[...$("sk").children].find(e=>e.textContent===cv[0]).classList.add("d");S.yanlis()}
setTimeout(()=>n==nesil&&!bitti&&sor(),d?600:1600)};$("sk").append(b)})}
function ciz(t){if(n!=nesil)return;const dt=Math.min(.05,(t-(onceki??t))/1000);onceki=t;const r=devicePixelRatio||1,W=c.clientWidth,H=c.clientHeight;if(c.width!==Math.round(W*r)||c.height!==Math.round(H*r)){c.width=Math.round(W*r);c.height=Math.round(H*r)}const g=c.getContext("2d");g.setTransform(r,0,0,r,0,0);g.clearRect(0,0,W,H);
S.ciz(g,W,H,t,dt);if(rekor&&!gecti&&o.puan>rekor[2]){gecti=true;o.ruh(1,"Rekoru geçtin!")}
$("p").textContent="⭐ "+o.puan;$("s").textContent=(dogru>=18?"Usta":dogru>=8?"Kalfa":"Çırak")+(seri>=3?` · 🔥x${seri>=6?3:2}`:"");$("z").textContent="❤️".repeat(Math.max(0,can));$("d").textContent=S.ipucu();
if(can<=0){bitti=true;$("sk").innerHTML="";return setTimeout(()=>n==nesil&&bitir(o.puan),1200)}requestAnimationFrame(ciz)}
sor();requestAnimationFrame(ciz)}
</script>
<script>
// Menü kutularındaki küçük oyun görselleri
function kapak(cv,k,a){const g=cv.getContext("2d"),R=TEMA[a].r,W=100,H=100;g.setTransform(cv.width/W,0,0,cv.height/H,0,0);
const [u,v]={"Bilişim":["#06251f","#0f5a45"],"Elektrik":["#161132","#46358a"],"Metal":["#1a1d24","#8a4320"],"Mobilya":["#3a2416","#a9744a"]}[a],gr=g.createLinearGradient(0,0,0,H);gr.addColorStop(0,u);gr.addColorStop(1,v);g.fillStyle=gr;g.fillRect(0,0,W,H);
const zemin=(u,v)=>{const q=g.createLinearGradient(0,0,0,H);q.addColorStop(0,u);q.addColorStop(1,v);g.fillStyle=q;g.fillRect(0,0,W,H)};
const ben=(x,y,s,r=1)=>kahraman(g,a,x,y,s,r,0);
if(k=="macera"){
 if(a=="Elektrik"){cizgi(g,[[0,30],[30,30],[30,55],[55,55],[55,28],[74,28]],"#5ee7ff",6);g.save();g.shadowColor="#ffd34d";g.shadowBlur=18;daire(g,82,28,11,"#ffd34d");g.restore();daire(g,12,30,5,"#fff3a0");ben(38,96,.68)}
 else if(a=="Bilişim"){for(const[x,y,r]of[[72,24,10],[88,52,7],[66,62,6]]){for(let i=0;i<8;i++){const q=i*Math.PI/4;cizgi(g,[[x,y],[x+Math.cos(q)*r*1.5,y+Math.sin(q)*r*1.5]],"#ef4444",2)}daire(g,x,y,r,"#ef4444");daire(g,x-3,y-1,2,"#fff");daire(g,x+3,y-1,2,"#fff")}cizgi(g,[[48,58],[72,24]],R,3);ben(32,96,.72)}
 else if(a=="Metal"){kutu(g,52,68,42,9,3,"#8892a2");kutu(g,62,77,22,18,2,"#5b6472");g.save();g.shadowColor="#ff6a1f";g.shadowBlur=14;kutu(g,62,60,24,8,3,"#ffb04d");g.restore();for(const[x,y]of[[60,48],[76,40],[90,52],[52,56]])daire(g,x,y,2,"#ffd34d");ben(30,96,.75)}
 else{kutu(g,56,62,38,7,2,"#e9b77d");kutu(g,58,69,6,26,1,"#c98d55");kutu(g,86,69,6,26,1,"#c98d55");kutu(g,86,36,6,26,1,"#e9b77d");ben(32,96,.72)}}
else if(k=="kosu"){zemin("#ff8a3d","#7b2d8e");daire(g,50,36,17,"#ffe27a");g.fillStyle="#2a1538";g.beginPath();g.moveTo(42,40);g.lineTo(58,40);g.lineTo(108,100);g.lineTo(-8,100);g.fill();for(const[y,w]of[[46,2],[56,3],[70,4],[88,6]])kutu(g,50-w/2,y,w,w*2,1,"#ffe27a");for(const y of[48,60,74])cizgi(g,[[4,y],[18,y]],"#fff9",2.5);ben(70,96,.72)}
else if(k=="kule"){zemin("#7fd3ff","#d9f4ff");for(const[x,y]of[[16,20],[82,34]]){daire(g,x,y,9,"#fff");daire(g,x+9,y+2,7,"#fff");daire(g,x-9,y+2,7,"#fff")}["#e5484d","#ff9f1c","#ffd60a","#37b24d","#1c7ed6"].forEach((f,i)=>{kutu(g,22+(i%2?7:-3),82-i*16,52,14,4,f);daire(g,30+(i%2?7:-3),89-i*16,2.5,"#fff")});kutu(g,8,96,84,6,2,"#5c4330");cizgi(g,[[86,70],[86,16]],"#10151d",4);cizgi(g,[[79,25],[86,16],[93,25]],"#10151d",4)}
else if(k=="devre"){zemin("#0b6e4f","#063b2c");for(let i=1;i<6;i++)cizgi(g,[[0,i*17],[100,i*17]],"#ffffff14",1);[["#ffd60a",20,78],["#ff5d8f",50,22],["#4cc9f0",80,50]].forEach(([f,y1,y2])=>{g.strokeStyle=f;g.lineWidth=7;g.lineCap="round";g.beginPath();g.moveTo(18,y1);g.bezierCurveTo(55,y1,45,y2,82,y2);g.stroke();for(const[x,y]of[[18,y1],[82,y2]]){daire(g,x,y,9,"#e9ecef");daire(g,x,y,4,f)}})}
else if(k=="yagmur"){zemin("#101a4a","#2440a8");daire(g,26,18,13,"#aab4d4");daire(g,46,13,17,"#c3cbe6");daire(g,68,19,13,"#aab4d4");kutu(g,18,18,58,13,6,"#c3cbe6");for(const[x,y,f]of[[20,52,"#ffd60a"],[50,70,"#4dffa8"],[80,48,"#ff5d8f"]]){cizgi(g,[[x,y-18],[x,y-10]],"#fff6",3);g.fillStyle=f;g.beginPath();g.moveTo(x,y-9);g.quadraticCurveTo(x+17,y+14,x,y+15);g.quadraticCurveTo(x-17,y+14,x,y-9);g.fill()}kutu(g,28,92,44,8,4,"#fff")}
else if(k=="resim"){zemin("#ffb3c1","#ffd6a5");daire(g,72,28,13,"#ffd60a");g.fillStyle="#2b9348";g.beginPath();g.moveTo(0,100);g.lineTo(34,42);g.lineTo(66,100);g.fill();g.fillStyle="#55a630";g.beginPath();g.moveTo(34,100);g.lineTo(70,56);g.lineTo(104,100);g.fill();for(const[x,y]of[[0,0],[33.5,0],[0,33.5],[67,67],[33.5,67]]){kutu(g,x+1,y+1,31,31,3,"#5a189a");g.fillStyle="#fff";g.font="900 17px system-ui";g.textAlign="center";g.fillText("?",x+16.5,y+23)}}
else if(k=="bulmaca"){zemin("#fff6dd","#f2dfb0");const H_="TERİM",D="SÖZLÜK";const kare=(x,y,h,f)=>{kutu(g,x,y,16,16,2,"#222");kutu(g,x+1.5,y+1.5,13,13,1,f);g.fillStyle="#222";g.font="800 11px system-ui";g.textAlign="center";g.fillText(h,x+8,y+12)};[..."KELİME"].forEach((h,i)=>kare(2+i*16,34,h,i==3?"#ffd60a":"#fff"));[..."BİLGİ"].forEach((h,i)=>i!=2&&kare(50,2+i*16,h,"#fff"));g.save();g.translate(62,82);g.rotate(-.5);kutu(g,-26,-5,44,10,2,"#e8590c");g.fillStyle="#f4c99b";g.beginPath();g.moveTo(18,-5);g.lineTo(29,0);g.lineTo(18,5);g.fill();daire(g,28,0,2,"#222");g.restore()}
else{zemin("#c92a2a","#c92a2a");g.fillStyle="#1864ab";g.beginPath();g.moveTo(62,0);g.lineTo(100,0);g.lineTo(100,100);g.lineTo(38,100);g.fill();for(const x of[24,76]){kutu(g,x-18,66,36,12,4,"#dee2e6");daire(g,x,62,13,x<50?"#ff8787":"#74c0fc");kutu(g,x-13,62,26,8,2,x<50?"#ff8787":"#74c0fc")}g.fillStyle="#ffd60a";g.beginPath();[[56,6],[34,46],[48,46],[40,76],[68,34],[52,34],[64,6]].forEach((p,i)=>i?g.lineTo(...p):g.moveTo(...p));g.fill()}}
</script>
