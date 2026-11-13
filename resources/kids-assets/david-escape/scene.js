import * as T from '/kids-assets/vendor/three-0.180.0/three.module.min.js';
import {platforms,obstacles,guardPositions,JONATHAN,street,psalms,hunts,nightAmount,cityLimits,ladders,patrols,stepJoint} from './world.js?v=district-hunts';
const color={sand:0xb9a17d,trim:0xd9c394,stone:0x8b9282,grass:0x566e57,wall:0x9d8a6e,crate:0x65513b,rock:0x737d70};
export function createScene(canvas){
 const renderer=new T.WebGLRenderer({canvas,antialias:true,powerPreference:'high-performance'});
 renderer.setPixelRatio(Math.min(devicePixelRatio,matchMedia('(pointer:coarse)').matches?1.25:1.6));renderer.shadowMap.enabled=true;renderer.shadowMap.type=T.PCFSoftShadowMap;renderer.outputColorSpace=T.SRGBColorSpace;renderer.toneMapping=T.ACESFilmicToneMapping;renderer.toneMappingExposure=1.15;
 const scene=new T.Scene();scene.fog=new T.FogExp2(0x8e9994,.012);
 const stoneCanvas=document.createElement('canvas');stoneCanvas.width=stoneCanvas.height=256;const stoneContext=stoneCanvas.getContext('2d');stoneContext.fillStyle='#bcae94';stoneContext.fillRect(0,0,256,256);for(let row=0;row<8;row++)for(let col=-1;col<5;col++){const x=col*64+(row%2)*32,y=row*32;const shade=165+Math.floor(rng(row*13+col+20)*30);stoneContext.fillStyle=`rgb(${shade+22},${shade+12},${shade})`;stoneContext.fillRect(x+1,y+1,62,30);stoneContext.fillStyle='#ffffff09';stoneContext.fillRect(x+2,y+2,60,1);}const masonry=new T.CanvasTexture(stoneCanvas);masonry.colorSpace=T.SRGBColorSpace;masonry.wrapS=masonry.wrapT=T.RepeatWrapping;masonry.anisotropy=4;
 const glowCanvas=document.createElement('canvas');glowCanvas.width=glowCanvas.height=64;const gc=glowCanvas.getContext('2d'),gl=gc.createRadialGradient(32,32,0,32,32,32);gl.addColorStop(0,'#fff1bdcc');gl.addColorStop(.2,'#ffd58755');gl.addColorStop(1,'#ffd58700');gc.fillStyle=gl;gc.fillRect(0,0,64,64);const glowTexture=new T.CanvasTexture(glowCanvas);
 const camera=new T.PerspectiveCamera(57,1,.1,180);
 const hemi=new T.HemisphereLight(0xc0e2f3,0x655e48,2.5);scene.add(hemi);
 const duskFog=new T.Color(0x8e9994),nightFog=new T.Color(0x384560),sunset=new T.Color(0xffd3a0),moonlight=new T.Color(0xbad1ff);
 const skyMat=new T.ShaderMaterial({side:T.BackSide,depthWrite:false,uniforms:{night:{value:0}},
 vertexShader:'varying vec3 dir; void main(){dir=position;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}',
 fragmentShader:`varying vec3 dir;uniform float night;
 void main(){vec3 d=normalize(dir);float h=smoothstep(-.12,.72,d.y);
 vec3 c=mix(mix(vec3(.91,.51,.27),vec3(.12,.25,.38),h),mix(vec3(.21,.26,.38),vec3(.025,.042,.12),h),night);
 vec2 uv=vec2(atan(d.z,d.x),asin(clamp(d.y,-1.,1.)))*100.;vec2 id=floor(uv);
 float star=fract(sin(dot(id,vec2(127.1,311.7)))*43758.54);
 c+=vec3(.84,.89,1.)*night*step(.966,star)*(1.-smoothstep(.02,.19,length(fract(uv)-.5)))*smoothstep(.03,.2,d.y);
 float m=length(d-normalize(vec3(.38,.49,-.78)));c+=night*vec3(.85,.91,1.)*((1.-smoothstep(.038,.044,m))+.12*exp(-14.*m));gl_FragColor=vec4(c,1.);}`});
 const skyDome=new T.Mesh(new T.SphereGeometry(140,32,16),skyMat);skyDome.renderOrder=-5;skyDome.frustumCulled=false;scene.add(skyDome);
 const sun=new T.DirectionalLight(0xffd3a0,3.4);sun.position.set(-14,28,12);sun.castShadow=true;sun.shadow.mapSize.set(1024,1024);Object.assign(sun.shadow.camera,{left:-24,right:24,top:24,bottom:-24,near:1,far:75});sun.shadow.bias=-.001;sun.shadow.normalBias=.03;scene.add(sun,sun.target);
 const mats=new Map(),solidMeshes=[];
 function mat(c,extra={}){const key=c+'|'+(extra.map?.uuid||'')+'|'+(extra.emissive||'')+'|'+(extra.emissiveIntensity||'');if(!mats.has(key))mats.set(key,new T.MeshStandardMaterial({color:c,roughness:.91,...extra}));return mats.get(key);}
 const cube=new T.BoxGeometry(1,1,1),sphere=new T.SphereGeometry(1,10,7),cylinder=new T.CylinderGeometry(1,1,1,10);
 function box(x,y,z,w,h,d,c,parent=scene,solid=false){const m=new T.Mesh(cube,mat(c));m.position.set(x,y,z);m.scale.set(w,h,d);m.receiveShadow=true;m.castShadow=solid;parent.add(m);if(solid)solidMeshes.push(m);return m;}
 function orb(x,y,z,sx,sy,sz,c,parent=scene){const m=new T.Mesh(sphere,mat(c));m.position.set(x,y,z);m.scale.set(sx,sy,sz);parent.add(m);return m;}
 function pole(x,y,z,r,h,c,parent=scene){const m=new T.Mesh(cylinder,mat(c));m.position.set(x,y,z);m.scale.set(r,h,r);parent.add(m);return m;}
 function rng(n){return Math.abs(Math.sin(n*173.17+21.5)*43758.5453)%1;}
 for(const p of [street,...platforms,...obstacles]){
  const h=p.top-p.bottom,c=p.tint??(p.kind==='bridge'?0x967250:color[p.kind]||color.sand);
  const structure=box(p.x,p.bottom+h/2,p.z,p.w,h,p.d,c,scene,true);if(['roof','house','wall','stone'].includes(p.kind))structure.material=mat(c,{map:masonry});
  if(p.kind==='house'){box(p.x,p.top+.04,p.z,p.w+.12,.08,p.d+.12,0xd3b894);
   const front=p.z+p.d/2+.04;box(p.x,street.top+1.25,front,1.25,2.5,.08,0x634e40);
   for(const k of [-1,1]){box(p.x+k*3,p.top-1.8,front,.86,1.24,.08,0x584c3e);box(p.x+k*3,p.top-2.44,front,.98,.12,.18,0xc9a676);}
   const awning=box(p.x,street.top+2.8,front+.65,3.4,.10,1.45,p.x<0?0x9c6652:0x5d8880);awning.rotation.x=.09;}
  if(p.kind==='roof'){
   box(p.x,p.top+.025,p.z,p.w+.18,.05,p.d+.18,color.trim);
   // Blockwork gives roof edges depth and scale without a flat illustrated facade.
   for(let row=0;row<1;row++)for(let col=0;col<Math.floor(p.w/1.1);col++)box(p.x-p.w/2+.6+col*1.1,p.top-1-row*1.25,p.z+p.d/2+.02,.98,1.05,.06,row%2?0xa18d71:0xac9879);
   for(let col=0;col<Math.floor(p.d/1.3);col++)box(p.x+p.w/2+.025,p.top-.5,p.z-p.d/2+.7+col*1.3,.06,.6,1.12,0xb5a181);
  }
  if(p.kind==='crate'){
   for(const dx of [-p.w*.4,p.w*.4])box(p.x+dx,p.bottom+h/2,p.z+p.d/2+.04,.12,h,.09,0xb89863);
   box(p.x,p.top+.035,p.z,p.w+.08,.07,p.d+.08,0x947750);
  }
 }
 for(const l of ladders){const height=l.top-l.base;for(const side of [-1,1])box(l.x+(l.axis?.33*side:0),l.base+height/2+.24,l.z+(l.axis?0:side*.33),.12,height+.48,.12,0x805533);
  for(let h=.25;h<=height+.1;h+=.43)box(l.x+.01,l.base+h,l.z,l.axis?.71:.12,.09,l.axis?.12:.71,0xd3a56c);}
 // Michal's doorway and a visible rope mark the starting point.
 box(-2.1,6.75,4.65,1.8,3.5,.5,0xaf9879);box(2.1,6.75,4.65,1.8,3.5,.5,0xaf9879);box(0,8.4,4.65,2.4,.45,.5,0xd5ba8c);
 pole(1.1,6.8,4.1,.035,3.7,0xd9c18d);box(0,5.03,3.5,2.2,.05,1.5,0x935b48);
 // Courtyard gate. Its opening is part of the navigable route.
 box(0,5.4,-74,4,.5,1.3,0xc4ae85);box(0,5.9,-74,3.6,.5,1.5,0xb09b77);
 // Roof pottery, courtyard banners, and distant houses give the route a lived-in setting.
 for(const p of platforms.filter(p=>p.kind==='roof')){const x=p.x-p.w/2+.6,z=p.z-1;const pot=pole(x,p.top+.36,z,.3,.65,0x8e6047);pot.scale.x=.37;orb(x,p.top+.52,z,.28,.2,.28,0x9e7052);}
 for(let i=0;i<10;i++){const z=-46-i*3;box(-8.97,3.9,z,.12,2.8,.24,0xd1b68c);box(8.97,3.9,z,.12,2.8,.24,0xd1b68c);}
 for(const x of [-8.8,8.8])for(const z of [-51,-64]){const banner=box(x,4.2,z,.07,1.7,.8,0x3d6572);banner.rotation.x=.08;pole(x,5.15,z,.04,1.1,0xbeb18e).rotation.x=Math.PI/2;}
 box(0,-7,-48,180,.5,240,0x8e836b);
 for(let i=0;i<44;i++){const side=i%2?1:-1,x=side*(61+rng(i)*17),z=14-i*2.3,h=3+rng(i+50)*6,w=3+rng(i+20)*4,d=4+rng(i+9)*3;const house=box(x,h/2-3,z,w,h,d,[0x9f9985,0xa7987f,0xafa185][i%3]);house.material=mat(0xb7ab91,{map:masonry});box(x,h-2.94,z,w+.2,.15,d+.2,0xc4b796);for(const dx of [-w*.28,w*.28]){box(x+dx,h-4.1,z+d/2+.025,.55,.95,.04,0x4e5b59);box(x+dx,h-3.55,z+d/2+.07,.72,.12,.14,0xc1b295);}for(const xx of [-w/2,w/2])box(x+xx,h-2.65,z,.16,.6,d,0xb8ab8f);if(i%3===0)orb(x,h-2.85,z,w*.35,w*.25,w*.35,0xb2a588);}
 // Low perimeter masonry signals the world edge; the whole district has a solid floor.
 for(const x of [cityLimits.left-.6,cityLimits.right+.6])box(x,-1.9,-65,.7,1.8,210,0xa99578);
 for(const z of [cityLimits.far-.6,cityLimits.near+.6])box(0,-1.9,z,104,1.8,.7,0xa99578);
 // A few suspended cloth shades and timber beams break up the stone silhouettes.
 for(const [x,z] of [[-11,-12],[12,-28],[-12,-43]]){const shade=box(x,3,z,5,.04,3,0x8c674f);shade.rotation.z=.09;pole(x-2,1,z-1,.06,4,0x655842);pole(x+2,1.3,z+1,.06,4.6,0x655842);}
 const lanterns=[];
 function lantern(x,y,z){pole(x,y+.45,z,.045,.9,0x433b32);const lamp=box(x,y+.85,z,.25,.36,.25,0xffd69b);lamp.material=mat(0xffcc77,{emissive:0xffa648,emissiveIntensity:1.6});const glow=new T.Sprite(new T.SpriteMaterial({map:glowTexture,transparent:true,depthWrite:false}));glow.position.set(x,y+.85,z);glow.scale.set(1.7,1.7,1);scene.add(glow);lanterns.push(lamp);orb(x,y+.06,z,.5,.015,.5,0xccad72);}
 [[-2.2,5,1],[-1.8,5,-9],[.2,6.8,-17],[.2,6.8,-26],[3.2,5,-34],[-7.8,1.5,-48],[7.7,1.5,-61],[-2.7,1.5,-74]].forEach(v=>lantern(...v));
 // Field path: irregular stepping stones, olive trees and grass clusters.
 for(let i=0;i<23;i++){const z=-77-i*1.45,x=Math.sin(i*.22)*2;const m=box(x,1.53,z,1.4+rng(i),.08,1.1,0x94947b);m.rotation.y=rng(i)*.6;}
 function olive(x,z,scale=1){const g=new T.Group();g.position.set(x,1.5,z);g.scale.setScalar(scale);scene.add(g);const trunk=pole(0,1.4,0,.16,2.8,0x66604b,g);trunk.rotation.z=.11;for(let j=0;j<6;j++){const a=j*Math.PI/3;orb(Math.cos(a)*.7,2.7+rng(j)*.7,Math.sin(a)*.65,1.05,.75,.95,j%2?0x6f8260:0x889477,g);}return g;}
 [[-8,-82,1.2],[8,-89,1.3],[-7,-102,1.1],[6.8,-111,1.4],[9,-79,.7],[-10,-112,1.5]].forEach(p=>olive(...p));
 // Rolling hills frame the meeting rather than ending at an empty horizon.
 for(let i=0;i<14;i++){const x=(i-7)*9,z=-145-rng(i+90)*22;orb(x,-1,z,15+rng(i)*6,6+rng(i+1)*8,13, i%2?0x7c8d6d:0x8b9977);}
 for(let i=0;i<16;i++){const side=i%2?1:-1;olive(side*(13+rng(i+45)*12),-81-rng(i+19)*60,.65+rng(i+51)*.7);}
 // The arrow is a visual reminder of Jonathan's warning, not a combat collectible.
 const shaft=pole(-1.4,1.72,-91,.017,.85,0xcbb287);shaft.rotation.z=.65;const feathers=box(-1.66,2.03,-91,.12,.12,.025,0xdfd9b9);feathers.rotation.z=.65;
 const grassGeo=new T.ConeGeometry(.1,.55,3),grass=new T.InstancedMesh(grassGeo,mat(0x8b9868),220),dummy=new T.Object3D();
 for(let i=0;i<220;i++){let x=(rng(i+600)-.5)*22,z=-77-rng(i+900)*38;if(Math.abs(x)<2.2)x+=x>0?3:-3;dummy.position.set(x,1.76,z);dummy.rotation.y=rng(i)*6;dummy.scale.setScalar(.6+rng(i+10));dummy.updateMatrix();grass.setMatrixAt(i,dummy.matrix);}scene.add(grass);
 function person({tunic=0xc5b18a,cape=0x385e73,hair=0x342b25,guard=false,skin=0xae805e}={}){
  const root=new T.Group(),body=new T.Group();root.add(body);scene.add(root);
  const hips=new T.Group();hips.position.y=.68;body.add(hips);
  const tunicMesh=new T.Mesh(new T.CylinderGeometry(.24,.31,.65,8),mat(tunic));tunicMesh.position.y=.93;tunicMesh.castShadow=true;body.add(tunicMesh);
  pole(0,.78,0,.27,.09,0x614b34,body);box(0,.79,.267,.075,.09,.04,0xcbb178,body);
  orb(0,1.46,0,.225,.26,.205,skin,body);pole(0,1.22,0,.1,.15,skin,body);
  for(let i=0;i<13;i++){const a=i*2.4;orb(Math.cos(a)*.17,1.61+(i%3)*.035,Math.sin(a)*.15,.09,.095,.09,hair,body);}
  // Small facial details; the camera mostly sees David's silhouette and cape.
  for(const x of [-.075,.075])orb(x,1.48,.191,.018,.018,.013,0x302d29,body);
  orb(0,1.42,.204,.035,.04,.03,skin,body);
  const cloth=box(0,.97,-.24,.45,.7,.07,cape,body);cloth.rotation.x=-.12;
  const limbs=[];
  for(const side of [-1,1]){
   const arm=new T.Group();arm.position.set(side*.29,1.17,0);body.add(arm);pole(0,-.16,0,.075,.32,tunic,arm);const elbow=new T.Group();elbow.position.y=-.31;arm.add(elbow);pole(0,-.09,.015,.055,.23,skin,elbow);orb(0,-.23,.025,.065,.07,.065,skin,elbow);
   const leg=new T.Group();leg.position.set(side*.12,.63,0);body.add(leg);pole(0,-.2,0,.083,.38,0x887557,leg);const knee=new T.Group();knee.position.y=-.36;leg.add(knee);pole(0,-.1,.01,.08,.22,0x594c3c,knee);box(0,-.22,.055,.17,.12,.29,0x473d32,knee);limbs.push({arm,leg,knee,elbow,side,joints:{}});
  }
  if(guard){for(const m of body.children){if(m.position.y>=1.6&&m.scale.x===.09)m.visible=false;}cloth.visible=false;orb(0,1.66,0,.255,.178,.235,0x586168,body);pole(0,1.605,0,.257,.065,0x786e59,body);for(const side of [-1,1])box(side*.214,1.49,-.015,.061,.19,.115,0x596268,body);pole(0,.79,0,.311,.085,0x605044,body);pole(.42,.95,0,.025,1.9,0x705b43,root);const spear=new T.Mesh(new T.ConeGeometry(.075,.22,4),mat(0x9ca7a1));spear.position.set(.42,1.98,0);root.add(spear);}
  return {root,body,limbs,cloth,rig:{}};
 }
 const markers=hunts.flatMap(h=>h.pads.map(([x,z,y,w,d],i)=>{const a=x+w*.32,b=z+d*.32;pole(a,y+.39,b,.043,.78,0x5e4936);
 const m=h.key==='market'?orb(a,y+.78,b,.14,.19,.14,h.color):box(a-.16,y+.69,b,.34,.23,.04,h.color);m.material=mat(h.color,{emissive:h.color,emissiveIntensity:.5}).clone();return {key:h.key,i,m};}));
 const scrolls=psalms.map(v=>{const g=new T.Group();scene.add(g);g.position.set(v.x,v.y+.65,v.z);box(0,0,0,.52,.38,.045,0xffdc92,g);for(const y of [-.19,.19])pole(0,y,0,.065,.58,0xdcac66,g).rotation.z=Math.PI/2;for(const y of [-.08,0,.08])box(0,y,.026,.32,.014,.008,0x916f40,g);return g;});
 const david=person({tunic:0xd69a48,cape:0x237674,hair:0x26201d,skin:0x825031}),jonathan=person({tunic:0x8fa3a1,cape:0xb49150});jonathan.root.position.set(JONATHAN.x,JONATHAN.y,JONATHAN.z);jonathan.root.rotation.y=.1;
 // The hero has his own silhouette: short coils, a woven mantle and a sling bag.
 for(let k=0;k<30;k++){const a=k*2.39996,r=.205*Math.sqrt((k+.4)/30);orb(Math.cos(a)*r,1.72-.075*r/.205,Math.sin(a)*r,.058,.066,.058,k%3?0x30231e:0x443026,david.body);}
 for(const side of [-1,1]){orb(side*.209,1.46,0,.045,.068,.033,0x825031,david.body);box(side*.077,1.525,.19,.084,.022,.022,0x382823,david.body);}
 // A fitted shoulder wrap leaves the belt and bag visible from behind.
 david.cloth.visible=false;
 const wrap=orb(-.10,1.16,0,.245,.107,.25,0x237674,david.body);wrap.rotation.z=-.18;
 orb(-.19,1.12,-.035,.16,.075,.185,0x305f59,david.body);
 for(const z of [-.295,.272])box(-.03,1.01,z,.066,.64,.027,0x794d32,david.body).rotation.z=.53;
 orb(.245,.76,-.13,.134,.135,.095,0x90613d,david.body);box(.246,.788,-.212,.174,.092,.031,0xb48253,david.body);orb(.24,.774,-.235,.02,.021,.01,0xead09a,david.body);
 pole(0,1.24,0,.188,.075,0x26736c,david.body);
 const michal=person({tunic:0xa45c68,cape:0xf1cc91});michal.root.position.set(-.68,6.36,4.46);michal.root.rotation.y=2.85;
 orb(0,1.65,-.04,.25,.14,.23,0xc98b76,michal.body);box(0,1.37,-.19,.39,.55,.09,0xc98b76,michal.body);
 box(0,6.32,4.65,2.5,.15,.64,0xcab28b);// A recessed, timber-framed window, open on the courtyard side.
 box(-1.12,7.34,5.04,.17,2.03,.40,0x825d3c);box(1.12,7.34,5.04,.17,2.03,.40,0x825d3c);
 box(0,8.31,5.05,2.45,.14,.44,0x815e3f);box(0,6.30,5.43,2.5,.19,1.65,0xb8966a);
 box(0,7.36,6.19,2.55,2.08,.26,0x8b6e50);for(const x of [-1.2,1.2])box(x,7.35,5.60,.17,2.05,1.23,0x997955);
 box(-.80,7.97,6.0,.16,.22,.13,0xf4bd74);michal.cloth.visible=false;

 const hounds=[0x936643,0x6c5748].map(coat=>{const root=new T.Group();scene.add(root);
 orb(0,.48,0,.21,.26,.46,coat,root);orb(0,.78,.37,.19,.21,.22,coat,root);orb(0,.72,.54,.13,.105,.19,coat,root);orb(0,.74,.7,.07,.055,.04,0x352d27,root);
 for(const j of [-1,1]){orb(j*.15,.89,.32,.075,.15,.08,coat,root);orb(j*.13,.82,.51,.028,.033,.03,0x211c19,root);}
 const tail=orb(0,.58,-.48,.065,.08,.26,coat,root),legs=[];
 for(const j of [-1,1])for(const k of [-1,1]){const pivot=new T.Group();pivot.position.set(j*.125,.44,k*.25);root.add(pivot);orb(0,-.17,0,.065,.19,.075,coat,pivot);orb(0,-.355,.04,.07,.06,.1,coat,pivot);legs.push(pivot);}
 const collar=pole(0,.65,.31,.17,.075,0x55b9ca,root);return {root,tail,legs,collar};});
 const blessing=new T.Sprite(new T.SpriteMaterial({map:glowTexture,color:0x90ceff,transparent:true,depthWrite:false,blending:T.AdditiveBlending}));scene.add(blessing);
 const gateBars=new T.Group();scene.add(gateBars);gateBars.position.set(0,1.5,-75);for(let i=-2;i<=2;i++)box(i*.75,1.3,0,.12,2.6,.12,0x9a7860,gateBars);box(0,1.05,0,3.5,.15,.18,0xc2a17d,gateBars);
 const guards=[person({tunic:0x596067,cape:0x7c6354,guard:true}),person({tunic:0x596067,cape:0x7c6354,guard:true})];
 const coneGeo=new T.CircleGeometry(7.4,24,-.98,1.96);coneGeo.rotateX(-Math.PI/2);
 const cones=guards.map(()=>{const m=new T.Mesh(coneGeo,new T.MeshBasicMaterial({color:0xeac681,transparent:true,opacity:.12,depthWrite:false,side:T.DoubleSide}));scene.add(m);return m;});
 const shadow=new T.Mesh(new T.CircleGeometry(.38,20),new T.MeshBasicMaterial({color:0x132c31,transparent:true,opacity:.32,depthWrite:false}));shadow.rotation.x=-Math.PI/2;scene.add(shadow);
 // Soft dust particles are pooled so jumps do not allocate render objects.
 const dust=Array.from({length:18},()=>{const m=new T.Mesh(sphere,new T.MeshBasicMaterial({color:0xe2c492,transparent:true,opacity:0,depthWrite:false}));m.scale.setScalar(.06);scene.add(m);return {mesh:m,life:0,vx:0,vz:0};});let dustIndex=0;
 function puff(p){for(let i=0;i<6;i++){const q=dust[dustIndex++%dust.length],a=i*Math.PI/3;q.mesh.position.set(p.x,p.y+.07,p.z);q.life=.5;q.vx=Math.cos(a)*.9;q.vz=Math.sin(a)*.9;}}
 let yaw=0,cameraReady=false,anim=0;const target=new T.Vector3(),desired=new T.Vector3(),ray=new T.Raycaster();
 function animatePerson(person,speed,t,crouch=false,hang=false,air=false){
  const wave=Math.sin(t*10)*Math.min(speed/5.6,1);person.body.position.y=crouch?-.24:Math.abs(wave)*.025;person.body.rotation.x=crouch?.35:0;
  person.limbs.forEach(({arm,leg,side})=>{arm.rotation.x=hang?-2.7:air?-1.0:-wave*side*.8;arm.rotation.z=hang?side*.25:side*.08;leg.rotation.x=crouch?-.7:hang?.2:air?.4:wave*side*.85;});
  person.cloth.rotation.x=-.12-Math.min(speed/5.6,1)*.3+Math.sin(t*4)*.035;
 }
 // Keep feet and game collisions authoritative while the articulated body follows with inertia.
 function drive(bank,id,goal,dt,lo,hi,rate){
  const j=bank[id]??={a:Math.min(hi,Math.max(lo,goal)),v:0};
  return stepJoint(j,goal,dt,lo,hi,rate);
 }
 function physicalPose(actor,dt,vertical=0,ground=true,tuck=0){
  const r=actor.rig,root=actor.root,pos=root.position,yaw=root.rotation.y;
  const turn=r.yaw===undefined?0:Math.atan2(Math.sin(yaw-r.yaw),Math.cos(yaw-r.yaw));
  const dx=pos.x-(r.x??pos.x),dz=pos.z-(r.z??pos.z),forward=(dx*Math.sin(yaw)+dz*Math.cos(yaw))/Math.max(.008,dt);
  const push=Math.max(-1,Math.min(1,(forward-(r.forward??forward))*.4));
  const impact=ground&&!r.ground?Math.min(1,Math.max(0,-(r.vertical||0)/13)):0;
  const lean=drive(r,'lean',.18*push+.1*Math.min(1,Math.abs(forward)/5),dt,-.28,.28,11);
  actor.body.rotation.x+=lean;actor.body.rotation.z=drive(r,'sway',Math.max(-.23,Math.min(.23,-turn*1.6)),dt,-.27,.27,10);
  for(const l of actor.limbs){const b=l.joints;
   if(impact&&b.knee){b.knee.v+=impact*12;b.elbow.v-=impact*6;}
   l.arm.rotation.x=drive(b,'arm',l.arm.rotation.x-push*.28,dt,-2.9,1.25,16);
   l.arm.rotation.z=drive(b,'side',l.arm.rotation.z+actor.body.rotation.z*.6,dt,-2.95,2.95,15);
   l.leg.rotation.x=drive(b,'hip',l.leg.rotation.x,dt,-1.5,1.4,19);
   l.elbow.rotation.x=drive(b,'elbow',-.16-Math.abs(l.arm.rotation.x)*.28-tuck*.65,dt,-1.6,.03,13);
   l.knee.rotation.x=drive(b,'knee',.05+Math.max(0,-l.leg.rotation.x)*.65+(ground?0:.24)+tuck*.75,dt,0,1.55,16);
  }
  Object.assign(r,{x:pos.x,z:pos.z,yaw,forward,vertical,ground});
 }
 function resize(){const w=canvas.clientWidth,h=canvas.clientHeight;renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();}resize();
 function render(s,dt,pace=1){
  anim+=dt*pace;const p=s.p;david.root.position.set(p.x,p.y,p.z);let delta=p.face-david.root.rotation.y;delta=Math.atan2(Math.sin(delta),Math.cos(delta));david.root.rotation.y+=delta*Math.min(1,dt*14);
  animatePerson(david,Math.hypot(p.vx,p.vz),anim,p.crouch,!!p.hang||!!p.climb,!p.ground&&!p.hang&&!p.climb);
  if(p.climb?.ladder){for(const l of david.limbs){const stroke=Math.sin((p.y-p.climb.base)*Math.PI/.43+l.side*1.57);l.arm.rotation.x=-2.43+.53*stroke;l.arm.rotation.z=l.side*.13;l.leg.rotation.x=-.52+.48*stroke;}}
  if(p.roll>0){const u=1-p.roll/.65,a=u*Math.PI*2;david.body.rotation.x=a;david.body.position.y=.85*(1-Math.cos(a));david.body.position.z=-.85*Math.sin(a);for(const l of david.limbs){l.leg.rotation.x=-.9*Math.sin(Math.PI*u);l.arm.rotation.x=-1.3*Math.sin(Math.PI*u);}}else david.body.position.z=0;
  markers.forEach(({key,i,m})=>m.material.emissiveIntensity=i===s.hunts[key]?1+.6*Math.sin(anim*4):i<s.hunts[key]?.6:.07);scrolls.forEach((g,i)=>{g.visible=!psalms[i].hunt||s.hunts[psalms[i].hunt]>=4;g.position.y=psalms[i].y+.65+Math.sin(anim*2+i)*.07;g.rotation.y=anim*.65+i;});
  gateBars.visible=s.checkpoint<=1&&!s.read.includes('Psalm 3:3');
  const u=s.windowIntro??1;
  if(u<1){const q=Math.min(1,Math.max(0,(u-.24)/.61)),climb=Math.min(1,q/.38),lower=Math.max(0,(q-.38)/.62);
   david.root.position.set(.45+.55*climb,6.43+.3*Math.sin(climb*Math.PI)-1.43*lower,4.65-.55*climb-1.1*lower);
   david.root.rotation.y=u<.24?-1.65:Math.PI;
   animatePerson(david,0,anim,false,q>.30&&q<.92,q>0&&q<1);
   if(u>.85){david.root.rotation.y=-.85;david.limbs[1].arm.rotation.z=2.45+.15*Math.sin(anim*6);}
  }
  animatePerson(michal,0,anim);michal.limbs[0].arm.rotation.z=-2.55+.26*Math.sin(anim*6);michal.limbs[0].arm.rotation.x=-.32;
  animatePerson(jonathan,0,anim);jonathan.root.rotation.y=Math.atan2(p.x-JONATHAN.x,p.z-JONATHAN.z);
  patrols(s).forEach((g,i)=>{guards[i].root.position.set(g.x,g.y,g.z);guards[i].root.rotation.y=Math.atan2(g.dx,0);animatePerson(guards[i],2,anim+i);cones[i].position.set(g.x,1.52,g.z);cones[i].rotation.z=g.dx>0?0:Math.PI;cones[i].material.opacity=s.checkpoint===1&&!g.distracted?.3:0;});
  blessing.visible=s.glow>0;blessing.position.set(p.x,p.y+.95,p.z);blessing.scale.set(2.8,3.1,1);blessing.material.opacity=Math.min(1,s.glow*1.8)*(.74+.15*Math.sin(anim*4));
  s.dogs.forEach((d,i)=>{const h=hounds[i];h.root.position.set(d.x,d.y,d.z);h.root.rotation.y=d.face;h.collar.visible=d.friend;h.tail.rotation.y=Math.sin(anim*(d.friend?9:4)+i)*.48;h.legs.forEach((l,k)=>l.rotation.x=Math.sin(anim*10+i+(k===0||k===3?0:Math.PI))*Math.min(.7,d.pace*.14));});
  physicalPose(david,dt,p.vy,p.ground,p.roll>0?Math.sin(Math.PI*p.roll/.65):p.crouch?.55:0);
  physicalPose(michal,dt);physicalPose(jonathan,dt);for(const guard of guards)physicalPose(guard,dt);
  if(s.events.includes('land')||s.events.includes('jump'))puff(p);
  for(const q of dust){q.life=Math.max(0,q.life-dt);q.mesh.material.opacity=q.life*.55;q.mesh.position.x+=q.vx*dt;q.mesh.position.z+=q.vz*dt;q.mesh.position.y+=dt*.3;}
  let floor=street.top;for(const b of platforms){if(Math.abs(p.x-b.x)<=b.w/2&&Math.abs(p.z-b.z)<=b.d/2&&b.top<=p.y+.1)floor=b.top;}
  shadow.position.set(p.x,floor+.025,p.z);shadow.visible=p.y-floor<4;shadow.scale.setScalar(1+Math.max(0,p.y-floor)*.12);
  target.set(p.x,p.y+1.3,p.z);desired.set(p.x+Math.sin(yaw)*7.8,p.y+4.8,p.z+Math.cos(yaw)*7.8);
  if(u<1){target.set(.05,7.42-.65*u,4.12);desired.set(1.05+u*.65,7.8-.28*u,-.55-u*1.1);}
  // Check the near plane as well as the centre line. Never interpolate through masonry.
  function room(v){const dir=v.clone().sub(target),len=dir.length();if(len<.01)return len;dir.normalize();const side=new T.Vector3(-dir.z,0,dir.x).normalize();let free=len;
   for(const offset of [0,-.19,.19]){ray.set(target.clone().addScaledVector(side,offset),dir);const hit=ray.intersectObjects(solidMeshes,false).find(h=>h.distance<len);if(hit)free=Math.min(free,Math.max(.02,hit.distance-.23));}return free;}
  // When David faces a wall, frame him along its face instead of staring into the bricks.
  if(u>=1){const facing=new T.Vector3(Math.sin(p.face),0,Math.cos(p.face));ray.set(target,facing);
   const front=ray.intersectObjects(solidMeshes,false).find(h=>h.distance<.85);
   if(front){const side=new T.Vector3(-facing.z,0,facing.x),best=desired.clone();let score=-Infinity;for(const sign of [-1,1]){const v=target.clone().addScaledVector(facing,-2.2).addScaledVector(side,sign*4.6);v.y+=2.3;const rating=room(v)-.07*v.distanceTo(camera.position);if(rating>score){best.copy(v);score=rating;}}desired.copy(best);}
  }
  let free=room(desired);
  if(u>=1&&free<3.5){let score=free;for(const angle of [1.15,-1.15,2.2,-2.2,Math.PI]){const v=new T.Vector3(p.x+Math.sin(yaw+angle)*6,p.y+4.1,p.z+Math.cos(yaw+angle)*6),r=room(v),value=r-.22*Math.abs(angle);if(value>score+.12){score=value;desired.copy(v);free=r;}}}
  desired.sub(target).setLength(free).add(target);
  if(!cameraReady||camera.position.distanceTo(desired)>18||room(camera.position)+.06<camera.position.distanceTo(target)){camera.position.copy(desired);cameraReady=true;}else camera.position.lerp(desired,1-Math.exp(-dt*8));
  const clearance=room(camera.position);if(clearance<camera.position.distanceTo(target))camera.position.sub(target).setLength(clearance).add(target);
  camera.lookAt(target);sun.position.set(p.x-14,p.y+28,p.z+12);sun.target.position.set(p.x,p.y,p.z-8);

  const n=nightAmount(s.time,s.checkpoint);skyDome.position.copy(camera.position);skyMat.uniforms.night.value=n;scene.fog.color.copy(duskFog).lerp(nightFog,n);hemi.intensity=2.5-.85*n;sun.color.copy(sunset).lerp(moonlight,n);sun.intensity=3.4-1.65*n;lanterns.forEach((lamp,i)=>lamp.material.emissiveIntensity=1.4+n*1.4+Math.sin(anim*4+i)*.15);
  renderer.render(scene,camera);
 }
 return {render,resize,rotate:d=>{yaw+=d;},recenter:()=>{yaw=0;cameraReady=false;},yaw:()=>yaw,dispose:()=>renderer.dispose()};
}
