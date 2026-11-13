// One authored mission, independent of rendering and input devices.
export const VERSION = 1;
export const START = {x:0,y:5,z:3};
export const platforms = [
 {id:'window',x:0,z:0,w:6,d:10,top:5,bottom:-3,kind:'roof'},
 {id:'roof1',x:0,z:-10,w:5,d:5,top:5,bottom:-3,kind:'roof'},
 {id:'high-ledge',x:2,z:-18,w:5,d:6,top:6.8,bottom:-3,kind:'roof'},
 {id:'roof3',x:2,z:-26,w:5,d:6,top:6.8,bottom:-3,kind:'roof'},
 {id:'terrace',x:0,z:-34,w:9,d:6,top:5,bottom:-3,kind:'roof'},
 {id:'stair1',x:0,z:-39,w:7,d:4,top:4,bottom:-3,kind:'stone'},
 {id:'stair2',x:0,z:-43,w:7,d:4,top:3,bottom:-3,kind:'stone'},
 {id:'courtyard',x:0,z:-60,w:18,d:30,top:1.5,bottom:-3,kind:'stone'},
 {id:'field',x:0,z:-110,w:60,d:70,top:1.5,bottom:-3,kind:'grass'},
];
// Two traversable loops flank the main escape. Roofs, alleys and bridge decks
// share their authored geometry with physics, camera obstruction and rendering.
export const districtRoofs=[];
for(const side of [-1,1])for(let row=0;row<4;row++)for(let col=0;col<2;col++){
 const x=side*(14+col*15),z=5-row*14,top=4.8+((row+col+(side>0?1:0))%3)*.55;
 const b={id:'district-'+side+'-'+row+'-'+col,x,z,w:10,d:11,top,bottom:-3,kind:'house'};
 districtRoofs.push(b);platforms.push(b);
}
function deck(id,x,z,w,d,top){platforms.push({id,x,z,w,d,top,bottom:top-.24,kind:'bridge'});}
for(const b of districtRoofs){
 const outer=Math.abs(b.x)>20,side=Math.sign(b.x);
 if(!outer)deck('cross-'+b.id,b.x+side*7.5,b.z,5.8,2.1,b.top);
 if(b.z>-37)deck('lane-'+b.id,b.x,b.z-7,2.1,3.8,b.top);
}
for(const side of [-1,1]){
 deck('window-link'+side,side*6,1,6.5,1.9,5);
 deck('terrace-link'+side,side*7,-35,5.5,2,5);
}
export const cityLimits={left:-51,right:51,near:39,far:-169};
export function areaName(p){if(p.z<-75)return 'Olive fields';if(p.z<-40)return 'Courtyard district';return p.x<-8?'West market':p.x>8?'East terraces':'Lantern rooftops';}
// Start on the outer market roof or terrace. Each landing lights the next marker.
export const hunts=[
 {key:'market',name:'Lantern Leap',hint:'West Market: find the amber lamps above the striped awnings.',ref:'Psalm 119:105',color:0xe1a43e,
 pads:[[-31,5,6.15,2.6,2.8],[-35,5,6.65,2.4,2.2],[-38.6,3.6,7.1,2.4,2.4],[-42,5,7.6,3,3]]},
 {key:'terraces',name:'Sky Steps',hint:'East Terraces: follow the blue pennants above the northern terrace.',ref:'Psalm 121:2',color:0x48a5b2,
 pads:[[29,-23,6.5,3,2.6],[32,-25.2,7.15,2.5,2.4],[34.8,-22.8,7.8,2.6,2.4],[38,-25,8.45,3,3]]}
];
for(const h of hunts)h.pads.forEach(([x,z,top,w,d],i)=>platforms.push({id:h.key+i,x,z,top,w,d,bottom:top-.22,kind:'hunt',tint:h.color}));
export function huntLanding(s){
 for(const h of hunts){const n=s.hunts[h.key];if(n>=h.pads.length)continue;
 const [x,z,y,w,d]=h.pads[n];if(s.p.ground&&Math.abs(s.p.y-y)<.04&&Math.abs(s.p.x-x)<w/2+.14&&Math.abs(s.p.z-z)<d/2+.14){s.hunts[h.key]++;s.events.push('hunt-step');}}}
export const obstacles = [
 {id:'cover1',x:0,z:-50,w:3.2,d:1.5,top:2.85,bottom:1.5,kind:'crate'},
 {id:'cover2',x:-5,z:-57,w:2,d:2,top:3.05,bottom:1.5,kind:'crate'},
 {id:'cover3',x:2,z:-62,w:3,d:2,top:3.9,bottom:1.5,kind:'stone'},
 {id:'cover4',x:-3,z:-69,w:3,d:1.5,top:2.85,bottom:1.5,kind:'crate'},
 {id:'west-wall',x:-9.4,z:-60,w:.8,d:30,top:6,bottom:1.5,kind:'wall'},
 {id:'east-wall',x:9.4,z:-60,w:.8,d:30,top:6,bottom:1.5,kind:'wall'},
 {id:'gate-left',x:-4.2,z:-74,w:4.4,d:1.3,top:5.5,bottom:1.5,kind:'wall'},
 {id:'gate-right',x:4.2,z:-74,w:4.4,d:1.3,top:5.5,bottom:1.5,kind:'wall'},
 {id:'field-stone',x:-3,z:-94,w:2.5,d:2.5,top:3.05,bottom:1.5,kind:'rock'},
];
export const checkpoints = [
 {id:0,x:0,y:5,z:3,title:'Michal’s window',goal:'Cross the rooftops. Follow the lanterns.',ref:'1 Samuel 19:11–12',story:'Michal warned David and helped him escape through a window.'},
 {id:1,x:0,y:5,z:-34,title:'Beyond the rooftops',goal:'Find the Shield scroll on the west crate. Then slip through the gate.',ref:'1 Samuel 19:12',story:'David escaped Saul’s men. Use cover to pass this imagined courtyard.'},
 {id:2,x:0,y:1.5,z:-78,title:'Later, in the field',goal:'Leap onto the field stone for the Path scroll. Bring its message to Jonathan.',ref:'1 Samuel 20:35–42',story:'Later, Jonathan’s arrow signal warned David that it was not safe to return. Their friendship held firm.'},
];
export const JONATHAN = {x:4,y:1.5,z:-109};
export function guardPositions(time) {
 return [0,1].map((i)=>{
  const phase=(time*.19+i*2.4)%(Math.PI*2);
  return {x:Math.sin(phase)*5.7,z:-54-i*11,y:1.5,dx:Math.cos(phase)>=0?1:-1,dz:0};
 });
}
export const bounds = b => ({minX:b.x-b.w/2,maxX:b.x+b.w/2,minZ:b.z-b.d/2,maxZ:b.z+b.d/2});

export const street={id:'roof-lane',x:0,z:-65,w:104,d:210,top:-2.8,bottom:-3.25,kind:'sand'};
export const psalms=[
 {x:-42,y:7.6,z:5,hunt:'market',ref:'Psalm 119:105',verse:'Thy word is a lamp unto my feet, and a light unto my path.'},
 {x:38,y:8.45,z:-25,hunt:'terraces',ref:'Psalm 121:2',verse:'My help cometh from the LORD, which made heaven and earth.'},
 {x:-5,y:3.05,z:-57,ref:'Psalm 3:3',verse:'But thou, O LORD, art a shield for me; my glory, and the lifter up of mine head.'},
 {x:-3,y:3.05,z:-94,ref:'Psalm 16:11',verse:'Thou wilt shew me the path of life: in thy presence is fulness of joy; at thy right hand there are pleasures for evermore.'},
 {x:1.4,y:5,z:-2,ref:'Psalm 23:1',verse:'The LORD is my shepherd; I shall not want.'},
 {x:3.2,y:6.8,z:-17,ref:'Psalm 56:3',verse:'What time I am afraid, I will trust in thee.'},
 {x:2.8,y:6.8,z:-26.8,ref:'Psalm 4:8',verse:'I will both lay me down in peace, and sleep: for thou, LORD, only makest me dwell in safety.'}
];
export function nearbyPsalm(p,progress={}){return p.ground?psalms.find(v=>(!v.hunt||progress[v.hunt]>=4)&&Math.abs(v.y-p.y)<.2&&Math.hypot(p.x-v.x,p.z-v.z)<1.4):null;}

// Bounded active-ragdoll joint: animation supplies a rest angle, the spring carries momentum.
export function stepJoint(j,target,dt,min,max,rate=13){
 target=Math.max(min,Math.min(max,target));let time=Math.max(0,Math.min(.05,dt));
 while(time>1e-8){const h=Math.min(time,1/120);j.v+=((target-j.a)*rate*rate-1.55*rate*j.v)*h;j.a+=j.v*h;
 if(j.a<min||j.a>max){j.a=Math.max(min,Math.min(max,j.a));j.v*= -.1;}time-=h;}return j.a;
}

export function nightAmount(time,chapter){const u=Math.max(0,Math.min(1,Math.max(chapter*.36,time/125)));return u*u*(3-2*u);}
export function awardPsalm(s,ref){if(!psalms.some(p=>p.ref===ref)||s.read.includes(ref))return false;s.read.push(ref);return true;}

export function makeDogs(){return [{x:0,y:5,z:-10},{x:2,y:6.8,z:-26}].map((q,i)=>({...q,id:i,friend:false,order:"stay",face:0,still:0,guard:-1,lure:0,pace:0}));}
export function patrols(s){return guardPositions(s.time).map((g,i)=>{
 const dog=s.dogs.find(d=>d.guard===i&&d.lure>0);if(!dog)return g;
 const u=Math.min(1,(7-dog.lure)/2,dog.lure/1.5),side=dog.side;
 return {...g,x:g.x+(side*7-g.x)*u,dx:side,distracted:true};
});}
export function canSend(s){return s.checkpoint===1&&s.dogs.some(d=>d.friend&&d.lure<=0)&&patrols(s).some(g=>!g.distracted&&Math.hypot(g.x-s.p.x,g.z-s.p.z)<14);}
function dogFloor(x,z){const on=platforms.find(b=>Math.abs(x-b.x)<=b.w/2&&Math.abs(z-b.z)<=b.d/2);if(on)return on.top;
 // Bound across the short gaps between rooftops.
 if(x>=-.5&&x<=2.5)for(let i=1;i<5;i++){const a=platforms[i-1],b=platforms[i],start=a.z-a.d/2,end=b.z+b.d/2;if(z<start&&z>end){const t=(z-start)/(end-start);return a.top+(b.top-a.top)*t+.65*Math.sin(Math.PI*t);}}
 return street.top;}
export function commandDog(s,id,order){
 const d=s.dogs.find(v=>v.id===id&&v.friend);if(!d)return false;
 if(order==='stay'||order==='follow'){d.order=order;d.guard=-1;d.lure=0;d.pace=0;return true;}
 if(order!=='guard'||s.checkpoint!==1)return false;
 const targets=patrols(s).map((g,i)=>({g,i,dist:Math.hypot(g.x-s.p.x,g.z-s.p.z)})).filter(t=>!t.g.distracted&&t.dist<14).sort((a,b)=>a.dist-b.dist);
 if(!targets.length)return false;d.guard=targets[0].i;d.lure=7;d.side=s.p.x>=0?-1:1;s.events.push('dog-sent');return true;
}
export function updateDogs(s,a,dt){
 const p=s.p;s.glow=Math.max(0,s.glow-dt);
 for(const dog of s.dogs){const dist=Math.hypot(p.x-dog.x,p.z-dog.z);let x=dog.x,z=dog.z,speed=0;
 if(dog.lure>0){dog.lure=Math.max(0,dog.lure-dt);x=dog.side*7;z=-54-dog.guard*11;speed=6;if(!dog.lure)dog.guard=-1;}
 else if(dog.friend&&dog.order==='follow'){x=p.x-(dog.id?1:-1)*.8;z=p.z+1.35;speed=6;}
 else if(!dog.friend&&dist<17&&p.z<-.1){x=p.x;z=p.z;speed=3.7;}
 const dx=x-dog.x,dz=z-dog.z,m=Math.hypot(dx,dz),stride=Math.min(speed*dt,m);dog.pace=stride/dt;
 if(stride>.0001){dog.face=Math.atan2(dx,dz);dog.x+=dx/m*stride;dog.z+=dz/m*stride;}
 dog.y+=(dogFloor(dog.x,dog.z)-dog.y)*Math.min(1,dt*12);
 if(dog.friend)continue;const close=Math.abs(dog.y-p.y)<1.35&&dist<1.4;
 if(s.glow>0&&dist<3&&Math.abs(dog.y-p.y)<2){dog.friend=true;dog.still=0;s.events.push('dog-friend');continue;}
 dog.still=close&&s.glow===0&&p.ground&&!p.roll&&!p.climb&&!p.hang&&Math.hypot(p.vx,p.vz)<.1&&Math.hypot(a.x||0,a.z||0)<.1?dog.still+dt:0;
 if(dog.still>=2){s.failure='dog';s.stumbles++;s.events.push('dog-caught');return;}
 }}

// Rails, interaction and climb targets use the same authored locations.
export const ladders=[...platforms.filter(p=>p.kind==='roof'||p.kind==='house'),platforms.find(p=>p.id==='field'),platforms.find(p=>p.id==='courtyard'),obstacles.find(p=>p.id==='field-stone')].map(b=>({x:b.x+b.w/2+.17,z:b.id==='courtyard'?-46:b.z,base:b.kind==='rock'?1.5:street.top,top:b.top,tx:b.x+b.w/2-.5}));
export function nearLadder(p){return ladders.find(l=>Math.abs(p.y-l.base)<.25&&Math.abs(p.z-l.z)<.7&&Math.abs(p.x-l.x)<.85);}

const courtLadder=ladders.find(l=>l.z===-46);Object.assign(courtLadder,{axis:'z',x:6,z:-44.82,tx:6,tz:-45.55});
