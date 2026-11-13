import {test} from 'node:test';
import assert from 'node:assert/strict';
import {createState,tick,restart,STEP,visibleToGuard} from '../../resources/kids-assets/david-escape/core.js';
function walk(s,x,z,{jump=false,limit=360,crouch=false}={}){
 for(let i=0;i<limit;i++){
  const dx=x-s.p.x,dz=z-s.p.z,d=Math.hypot(dx,dz);
  if(d<.23&&s.p.ground)return;
  if(s.p.hang){tick(s,{x:0,z:0,jump:false});tick(s,{jump:true});continue;}
  tick(s,{x:d>.2?dx/d:0,z:d>.2?dz/d:0,jump,crouch});
  if(s.failure)throw Error(`Failed ${s.failure} on route to ${x},${z} at ${JSON.stringify(s.p)}`);
 }
 throw Error(`Did not reach ${x},${z}: ${JSON.stringify(s.p)}`);
}
function rest(s){for(let i=0;i<8;i++)tick(s,{});}
test('authored rooftop jumps and high ledge are reachable with normal controls',()=>{
 const s=createState();
 walk(s,0,-3.8);rest(s);walk(s,0,-10,{jump:true});rest(s);
 walk(s,1,-11.5);rest(s);walk(s,1,-18,{jump:true});rest(s);
 walk(s,2,-20.3);rest(s);walk(s,2,-26,{jump:true});rest(s);
 walk(s,1.2,-28);rest(s);walk(s,0,-34,{jump:true});
 assert.equal(s.checkpoint,1);assert.equal(s.failure,null);assert.ok(s.p.ground);
});
test('rewind restores position and patrol clock, undoes a safe fall, and has a bounded buffer',()=>{
 const s=createState();for(let i=0;i<400;i++)tick(s,{});assert.equal(s.history.length,300);
 for(let i=0;i<100&&!s.failure;i++)tick(s,{x:1});assert.equal(s.failure,null);
 for(let i=0;i<100;i++)tick(s,{rewind:true});assert.equal(s.failure,null);assert.ok(s.p.x<3);assert.ok(s.p.y>=5);
});
test('guards respect sight direction, low cover and crouching',()=>{
 const guard={x:-4,y:1.5,z:-50,dx:1,dz:0};
 assert.equal(visibleToGuard({x:-2,y:1.5,z:-50,crouch:false},guard),true);
 assert.equal(visibleToGuard({x:2,y:1.5,z:-50,crouch:true},guard),false);
 assert.equal(visibleToGuard({x:-6,y:1.5,z:-50,crouch:false},guard),false);
 const front={x:0,y:1.5,z:-53,dx:0,dz:1};
 assert.equal(visibleToGuard({x:0,y:1.5,z:-48.5,crouch:true},front),false);
 assert.equal(visibleToGuard({x:0,y:1.5,z:-48.5,crouch:false},front),true);
});
test('checkpoint reset is safe; courtyard route can be crossed using crouch and cover',()=>{
 const s=createState(1);walk(s,0,-47,{crouch:true,limit:650});walk(s,-7.5,-48,{crouch:true});walk(s,-7.5,-72,{crouch:true,limit:1000});s.read.push("Psalm 3:3");walk(s,0,-78,{crouch:true,limit:600});
 assert.equal(s.checkpoint,2);restart(s);assert.equal(s.p.z,-78);assert.equal(s.alarm,0);
 walk(s,4,-108,{limit:700});assert.ok(!s.completed);tick(s,{interact:true});assert.ok(!s.completed);s.read.push("Psalm 16:11");tick(s,{interact:true});assert.equal(s.completed,true);
});
test('idle and jump release do not create an endless climb or autojump',()=>{
 const s=createState();tick(s,{jump:true});const up=s.p.vy;tick(s,{jump:false});assert.ok(s.p.vy<up);
 for(let i=0;i<100;i++)tick(s,{});assert.equal(s.p.y,5);assert.equal(s.p.ground,true);
});

test('roof drop rolls on the lane, stands and climbs back without a restart',()=>{
 const s=createState();let rolled=false;for(let i=0;i<190;i++){tick(s,{x:s.p.x<4?1:0});rolled ||= s.events.includes('roll');}
 assert.ok(rolled);assert.equal(s.failure,null);assert.ok(s.p.ground);assert.equal(s.p.roll,0);assert.equal(s.p.y,-2.8);
 for(let i=0;i<40;i++)tick(s,{x:-1});tick(s,{jump:true});for(let i=0;i<200;i++)tick(s,{jump:true});assert.ok(s.p.ground);assert.equal(s.p.y,5);
});
test('psalms can be read on each roof but not from the lane underneath',async()=>{
 const {psalms,nearbyPsalm}=await import('../../resources/kids-assets/david-escape/world.js');for(const v of psalms){assert.equal(nearbyPsalm({...v,ground:true},{market:4,terraces:4})?.ref,v.ref);assert.ok(!nearbyPsalm({...v,y:-2.8,ground:true}));}
});

test('a spotted David stays playable and can lose the guards behind cover',()=>{
 const s=createState(1);s.time=0;Object.assign(s.p,{x:3,z:-54,y:1.5});s.alarm=.999;tick(s,{});assert.equal(s.search,true);assert.equal(s.failure,null);assert.ok(s.events.includes('spotted'));
 Object.assign(s.p,{x:0,z:-48,y:1.5});for(let i=0;i<170;i++)tick(s,{crouch:true});assert.equal(s.search,false);assert.equal(s.alarm,0);assert.equal(s.checkpoint,1);assert.equal(s.failure,null);
});

test('joint impulses settle and respect limits at phone and desktop frame rates',async()=>{
 const {stepJoint}=await import('../../resources/kids-assets/david-escape/world.js');
 for(const fps of [20,30,60,120]){const j={a:0,v:15};for(let k=0;k<3*fps;k++){stepJoint(j,.25,1/fps,0,1);assert.ok(j.a>=0&&j.a<=1);}assert.ok(Math.abs(j.a-.25)<.001);}
});

test('scripture improves actual speed, does not stack twice, and survives checkpoint restart',async()=>{
 const {awardPsalm,psalms,nightAmount}=await import('../../resources/kids-assets/david-escape/world.js');const a=createState(),b=createState();for(const v of psalms){assert.ok(awardPsalm(b,v.ref));assert.equal(awardPsalm(b,v.ref),false);}restart(b);assert.equal(b.read.length,7);for(let i=0;i<14;i++){tick(a,{z:-1});tick(b,{z:-1});}assert.ok(b.p.vz<a.p.vz);assert.equal(nightAmount(0,0),0);assert.ok(nightAmount(0,2)>0.7);assert.equal(nightAmount(200,0),1);
});

test('chasing dogs cannot catch moving David; a sustained stop can trigger a rewindable catch',()=>{
 let s=createState();Object.assign(s.p,{x:0,y:5,z:-9});for(let i=0;i<150;i++){tick(s,{x:Math.cos(i*.045),z:Math.sin(i*.045)});assert.notEqual(s.failure,'dog');}
 s=createState();Object.assign(s.p,{x:0,y:5,z:-10,vx:0,vy:0,vz:0,ground:true});Object.assign(s.dogs[0],{x:0,y:5,z:-10,still:0});for(let i=0;i<119;i++)tick(s,{});assert.equal(s.failure,null);for(let i=0;i<5;i++)tick(s,{});assert.equal(s.failure,'dog');tick(s,{rewind:true});assert.equal(s.failure,null);
});
test('only a nearby dog joins in the light, never after it expires; friends remain after restart',()=>{
 const s=createState();Object.assign(s.p,{z:-10});s.glow=7;tick(s,{});assert.ok(s.dogs[0].friend);assert.ok(!s.dogs[1].friend);s.dogs[1].z=-35;for(let i=0;i<425;i++)tick(s,{});assert.equal(s.glow,0);Object.assign(s.dogs[1],{x:2,y:6.8,z:-26});Object.assign(s.p,{x:2,y:6.8,z:-26});tick(s,{});assert.ok(!s.dogs[1].friend);s.glow=7;tick(s,{});assert.ok(s.dogs[1].friend);restart(s);assert.ok(s.dogs.every(d=>d.friend));
});
test('command draws a guard away for seven seconds; patrol and companion then resume',async()=>{
 const {patrols,canSend,commandDog}=await import('../../resources/kids-assets/david-escape/world.js');const s=createState(1);Object.assign(s.p,{x:4,y:1.5,z:-53});assert.ok(!canSend(s));s.dogs[0].friend=true;s.dogs[1].friend=true;assert.ok(canSend(s));assert.ok(commandDog(s,0,"guard"));tick(s,{});const dog=s.dogs[0],id=dog.guard;assert.ok(id>=0);assert.ok(patrols(s)[id].distracted);for(let i=0;i<120;i++)tick(s,{});assert.ok(patrols(s)[id].x < -6);assert.equal(s.alarm,0);for(let i=0;i<310;i++)tick(s,{});assert.equal(dog.guard,-1);assert.ok(!patrols(s)[id].distracted);assert.ok(dog.friend);
});

test('both challenge scrolls can be reached by jumping from their approach; the shield unlocks the gate',async()=>{
 const {nearbyPsalm}=await import('../../resources/kids-assets/david-escape/world.js');
 for(const [cp,x,z,ref] of [[1,-5,-57,'Psalm 3:3'],[2,-3,-94,'Psalm 16:11']]){
 const s=createState(cp);Object.assign(s.p,{x,y:1.5,z:z+2.2});s.dogs.forEach(d=>d.friend=true);
 for(let i=0;i<90;i++)tick(s,{jump:i<40,z:i<29?-1:0});assert.equal(nearbyPsalm(s.p)?.ref,ref);
 }
 const s=createState(1);Object.assign(s.p,{x:0,y:1.5,z:-74});for(let i=0;i<90;i++)tick(s,{z:-1});assert.equal(s.checkpoint,1);assert.equal(s.p.z,-75);s.read.push('Psalm 3:3');for(let i=0;i<50;i++)tick(s,{z:-1});assert.equal(s.checkpoint,2);
});
test('all marked ladders lift David onto walkable tops, including the field stone',async()=>{
 const {ladders}=await import('../../resources/kids-assets/david-escape/world.js');for(const l of ladders){const s=createState(l.base===1.5?2:0);Object.assign(s.p,{x:l.x+.25,z:l.z,y:l.base,ground:true});tick(s,{jump:true});assert.ok(s.p.climb?.ladder);for(let i=0;i<260;i++)tick(s,{jump:true});assert.equal(s.p.y,l.top);assert.ok(s.p.ground);assert.equal(s.failure,null);}
});
test('falls in the outer districts and beyond field edges land safely with the same progress',()=>{
 for(const [cp,x,z] of [[0,-43,-12],[0,44,-38],[1,-22,-61],[2,35,-105],[2,14,-153],[2,50,-168]]){
 const s=createState(cp);s.read=['Psalm 23:1'];Object.assign(s.p,{x,z,y:8,ground:false,vy:-2});let rolled=false;
 for(let i=0;i<160;i++){tick(s,{});rolled ||= s.events.includes('roll');}
 assert.equal(s.failure,null);assert.equal(s.p.y,-2.8);assert.ok(rolled&&s.p.ground);assert.equal(s.p.roll,0);assert.equal(s.stumbles,0);assert.deepEqual(s.read,['Psalm 23:1']);
 }});
test('both districts are reachable on foot from the window and have ground return routes',async()=>{
 const {districtRoofs,ladders}=await import('../../resources/kids-assets/david-escape/world.js');assert.equal(districtRoofs.length,16);
 for(const side of [-1,1]){const s=createState();s.dogs.forEach(d=>d.friend=true);walk(s,side*2,1);walk(s,side*7,1);walk(s,side*13,1,{jump:true});assert.ok(s.p.y>4);assert.equal(s.failure,null);
 const roof=districtRoofs.find(b=>b.x===side*29&&b.z===-37);const l=ladders.find(l=>l.tx===roof.x+roof.w/2-.5&&l.z===roof.z);assert.ok(l);
 }
});
test('pushing against a corner does not let dogs catch an actively evading player',()=>{
 const s=createState();Object.assign(s.p,{x:3.40,z:0,y:-2.8,ground:true});Object.assign(s.dogs[0],{x:3.5,z:0,y:-2.8});for(let i=0;i<220;i++)tick(s,{x:-1});assert.equal(s.failure,null);
});
test('district scrolls require four landings; both jump trails work with base agility',async()=>{
 const {hunts,nearbyPsalm}=await import('../../resources/kids-assets/david-escape/world.js');
 for(const h of hunts){const s=createState();s.dogs.forEach(d=>d.friend=true);const [x,z,y]=h.pads[0];
 Object.assign(s.p,{x,z,y,ground:true});const last=h.pads.at(-1);assert.equal(nearbyPsalm({x:last[0],z:last[1],y:last[2],ground:true},s.hunts),undefined);tick(s,{});
 for(const pad of h.pads.slice(1)){const dx=pad[0]-s.p.x,dz=pad[1]-s.p.z,len=Math.hypot(dx,dz);walk(s,s.p.x+dx/len*.8,s.p.z+dz/len*.8);rest(s);walk(s,pad[0],pad[1],{jump:true});rest(s);}
 assert.equal(s.hunts[h.key],4);assert.equal(nearbyPsalm(s.p,s.hunts)?.ref,h.ref);}
});
test('ladder aligns on rails, holds position on release, and descends on down input',async()=>{
 const {ladders}=await import('../../resources/kids-assets/david-escape/world.js');const l=ladders[0],s=createState();Object.assign(s.p,{x:l.x+.5,z:l.z+.4,y:l.base,ground:true});for(let i=0;i<55;i++)tick(s,{jump:true});const y=s.p.y;assert.ok(y>l.base);assert.ok(Math.abs(s.p.z-l.z)<.001);for(let i=0;i<25;i++)tick(s,{});assert.equal(s.p.y,y);for(let i=0;i<55;i++)tick(s,{ladderAxis:-1});assert.ok(s.p.ground&&!s.p.climb);assert.equal(s.p.y,l.base);
});
test('each friendly dog independently waits, follows, and can be recalled from diversion',async()=>{
 const {commandDog}=await import('../../resources/kids-assets/david-escape/world.js');const s=createState(1);Object.assign(s.p,{x:3,y:1.5,z:-52});assert.ok(!commandDog(s,0,'follow'));s.dogs.forEach(d=>d.friend=true);const parked=s.dogs.map(d=>d.z);commandDog(s,1,'follow');for(let i=0;i<30;i++)tick(s,{});assert.equal(s.dogs[0].z,parked[0]);assert.notEqual(s.dogs[1].z,parked[1]);commandDog(s,1,'stay');const stop=s.dogs[1].z;tick(s,{});assert.equal(s.dogs[1].z,stop);assert.ok(commandDog(s,0,'guard'));assert.ok(commandDog(s,0,'follow'));assert.equal(s.dogs[0].lure,0);assert.equal(s.dogs[0].guard,-1);
});
