import {createState,tick,restart,STEP} from './core.js?v=district-hunts';
import {checkpoints,JONATHAN,VERSION,hunts,commandDog,awardPsalm,canSend,areaName,nearLadder,nearbyPsalm,street} from './world.js?v=district-hunts';
import {createScene} from './scene.js?v=district-hunts';
const $=s=>document.querySelector(s),canvas=$('#world'),menu=$('#menu'),primary=$('#menu-primary'),secondary=$('#menu-secondary');
let huntSave={},saved=0,read=[],friends=[],orders=[];try{const v=JSON.parse(localStorage.getItem('david-escape-checkpoint')||'null');if(v?.version===VERSION&&Number.isInteger(v.checkpoint)){saved=Math.max(0,Math.min(2,v.checkpoint));huntSave=v.hunts||{};read=Array.isArray(v.read)?v.read:[];friends=Array.isArray(v.friends)?v.friends:[];orders=Array.isArray(v.orders)?v.orders:[];}}catch{}
let s=createState(saved),scene,mode='intro',last=0,accumulator=0,pendingTalk=false,crouch=false,rewindBurst=0,primaryAction,secondaryAction;
for(const d of s.dogs) {d.friend=friends.includes(d.id);const o=orders.find(v=>v&&v.id===d.id);if(d.friend&&o&&[o.x,o.y,o.z].every(Number.isFinite)){Object.assign(d,{order:o.order==='follow'?'follow':'stay',x:o.x,y:o.y,z:o.z});}}
for(const h of hunts)s.hunts[h.key]=Math.max(0,Math.min(4,Number.isInteger(huntSave[h.key])?huntSave[h.key]:0));
for(const ref of read)awardPsalm(s,ref);
let pace=1;const paceInput=document.querySelector('#pace');paceInput.onchange=()=>{pace=Math.max(1,Math.min(10,Number(paceInput.value)||1));};
const keys=new Set(),touch={x:0,y:0,jump:false,rewind:false},tracker=window.LittleLightTracking;
let trackedChapter=null,storyRead=false,gamepadPrevious=[],gamepadPresent=false,lastAnnounced='';
function announce(text){if(lastAnnounced!==text){$('#context').textContent=text;lastAnnounced=text;}}
function clearInput(){keys.clear();touch.x=touch.y=0;touch.jump=touch.rewind=false;pendingTalk=false;$('#thumb').style.transform='';}
function save(){try{localStorage.setItem('david-escape-checkpoint',JSON.stringify({version:VERSION,checkpoint:s.checkpoint,hunts:s.hunts,read:s.read,orders:s.dogs.filter(v=>v.friend).map(({id,order,x,y,z})=>({id,order,x,y,z})),friends:s.dogs.filter(d=>d.friend).map(d=>d.id)}));}catch{}}
function report(status,dt=0,active=false,forceFinish=false){
 const starts=[3,-34,-78],ends=[-34,-78,-109];
 const chapter=trackedChapter??s.checkpoint;
 const progress=Math.max(0,Math.min(99,Math.floor((starts[chapter]-s.p.z)/(starts[chapter]-ends[chapter])*100)));
 tracker?.sample(dt,{status,furthest_percent:forceFinish?99:progress,scrolls:storyRead?1:0,lights:0,sheep:0,stones:0},active);
}
function startTracking(){if(trackedChapter===null){trackedChapter=s.checkpoint;tracker?.begin(s.checkpoint+1);}}
function endTracking(complete=false){if(trackedChapter!==null){report(complete?'complete':'left',0,false,complete);tracker?.end();trackedChapter=null;}}
const hear=$('#hear-verse'),hearStatus=$('#hear-status'),voice=new Audio();
const tracks={'Psalm 119:105':'market','Psalm 121:2':'terraces','Psalm 3:3':'psalm3','Psalm 16:11':'psalm16','Psalm 23:1':'psalm23','Psalm 56:3':'psalm56','Psalm 4:8':'psalm4'};
function stopVoice(){voice.pause();hear.hidden=true;hearStatus.textContent='';}
function showVoice(ref){voice.src='/kids-assets/david-escape/'+tracks[ref]+'.mp3';hear.hidden=false;hear.textContent='🔊 Hear it';hear.focus();}
hear.onclick=()=>{voice.currentTime=0;hear.textContent='↻ Hear it again';hearStatus.textContent='';voice.play().catch(()=>{if(!hear.hidden)hearStatus.textContent='Could not play the verse. Tap to try again.';});};
document.addEventListener('visibilitychange',()=>{if(document.hidden)voice.pause();});
function play(){stopVoice();if(mode==='intro'&&s.checkpoint===0)s.windowIntro=0;menu.close();mode='playing';clearInput();startTracking();canvas.focus({preventScroll:true});scene?.recenter();}
function dialog(title,copy,button,action,{eyebrow='DAVID · A WAY THROUGH',second=null,note='Your checkpoint saves on this device.',controls=false}={}){
 stopVoice();clearInput();mode='menu';$('#menu-title').textContent=title;$('#menu-copy').textContent=copy;$('#menu-eyebrow').textContent=eyebrow;$('#menu-note').textContent=note;$('#quick-controls').hidden=!controls;primary.textContent=button;primary.disabled=false;primaryAction=action;secondary.hidden=!second;if(second){secondary.textContent=second.label;secondaryAction=second.action;}
 if(!menu.open)menu.showModal();primary.focus();
}
function resetAll(){crouch=false;$('#crouch-touch').setAttribute('aria-pressed','false');endTracking();s=createState();s.windowIntro=0;storyRead=false;save();scene.recenter();play();updateHUD();}
const ordersBox=$('#dog-orders'),dogId=$('#dog-id'),buttons=[...ordersBox.querySelectorAll('button')];
function showOrderState(){const d=s.dogs[Number(dogId.value)];$('#dog-state').textContent=d.lure>0?'Leading a guard away':d.order==='follow'?'Following David':'Waiting here';buttons[2].disabled=d.lure>0||!canSend(s);}
function openOrders(){if(mode!=='playing'||!s.dogs.some(d=>d.friend))return;clearInput();mode='orders';dogId.replaceChildren(...s.dogs.filter(d=>d.friend).map(d=>new Option(d.id?'Cedar · dark coat':'Honey · golden coat',d.id)));showOrderState();ordersBox.showModal();buttons[0].focus();}
function closeOrders(){ordersBox.close();mode='playing';clearInput();canvas.focus();}
$('#dog-menu').onclick=openOrders;dogId.onchange=showOrderState;$('#dog-done').onclick=closeOrders;ordersBox.oncancel=e=>{e.preventDefault();closeOrders();};
buttons.slice(0,3).forEach(b=>b.onclick=()=>{if(commandDog(s,Number(dogId.value),b.dataset.order)){save();closeOrders();}});
function pause(){if(mode!=='playing')return;report('paused');dialog('Take a breath.', 'David is safe while the adventure is paused.', 'Keep going',play,{controls:true,second:{label:'Restart at this checkpoint',action:()=>{endTracking();restart(s);play();}}});}
function story(){if(mode==='playing')report('reading');const c=checkpoints[s.checkpoint];storyRead=true;dialog(c.title,c.story,'Back to adventure',play,{eyebrow:c.ref,note:'The story spans separate events in 1 Samuel 19–20. The rooftop route, guards’ patrols and rewind are imagined gameplay.'});}
function failure(){report('retry');const canRewind=s.history.length>20;dialog(s.failure==='dog'?'The dog caught up!':s.failure==='caught'?'They spotted David.':'A second chance.',s.failure==='dog'?'Keep moving when a dog is close. Read a psalm to earn its trust.':s.failure==='caught'?'Break their line of sight. Walls and crates can hide you.':'Hold jump a little longer. David will catch a ledge if he can reach it.',canRewind?'Rewind and try again':'Return to checkpoint',()=>{if(canRewind){menu.close();mode='playing';rewindBurst=Math.min(2.4,s.history.length*STEP-.02);clearInput();}else{endTracking();restart(s);play();}},{second:canRewind?{label:'Return to checkpoint',action:()=>{endTracking();restart(s);play();}}:null,note:'Rewind is a retry tool, not a power in the Bible story.'});}
function updateHUD(){const labels=['01 · THE ROOFTOPS','02 · THE COURTYARD','03 · THE PROMISE'];$('#section-label').textContent=labels[s.checkpoint]+' · '+areaName(s.p)+' · Agility +'+s.read.length*10+'%';$('#objective').textContent=checkpoints[s.checkpoint].goal;$('#mission-detail').textContent=s.checkpoint===0?'Explore the market or east terraces. Both roof paths return to the lantern terrace.':s.checkpoint===1?'Crouch behind low cover. Watch the gold sight cones.':'An arrow was the warning. A friend kept his promise.';const h=hunts.find(h=>areaName(s.p)===(h.key==='market'?'West market':'East terraces'));if(h)$('#mission-detail').textContent=s.read.includes(h.ref)?h.name+' complete · '+h.ref:h.hint+' Land on the four markers in order: '+s.hunts[h.key]+'/4.';}
function finish(){endTracking(true);report('complete');try{localStorage.setItem('david-escape-finished','1');}catch{};GameAudio.play('win');dialog('“Go in peace.”','Jonathan and David kept their promise of friendship, even when Saul’s anger made it dangerous. David left; Jonathan returned to the city.','Play the escape again',resetAll,{eyebrow:'JONATHAN · 1 SAMUEL 20:42',note:'Think about it: what does a faithful friend do when helping is difficult?',second:{label:'Choose another adventure',action:()=>location.assign('/kids')}});}
$('#pause').onclick=pause;$('#story').onclick=story;$('#soundToggle').onclick=()=>GameAudio.toggle();primary.onclick=()=>primaryAction?.();secondary.onclick=()=>secondaryAction?.();
menu.addEventListener('cancel',e=>{e.preventDefault();if(scene&&!s.failure&&!s.completed)play();});
const known=['KeyG','KeyW','KeyA','KeyS','KeyD','ArrowUp','ArrowDown','ArrowLeft','ArrowRight','Space','KeyC','KeyR','KeyE','KeyV','Escape','KeyP'];
window.addEventListener('keydown',e=>{if(!known.includes(e.code))return;
 if(mode==='orders')return;if(e.code==='KeyG'&&!e.repeat){openOrders();return;} if(menu.open){if(e.code==='KeyR'&&s.failure&&s.history.length>20){e.preventDefault();menu.close();mode='playing';keys.add('KeyR');}return;}
 e.preventDefault();if(e.code==='Escape'||e.code==='KeyP'){pause();return;}
 keys.add(e.code);if(!e.repeat){if(e.code==='KeyC'){crouch=!crouch;$('#crouch-touch').setAttribute('aria-pressed',String(crouch));}if(e.code==='KeyV')scene.recenter();if(e.code==='KeyE')pendingTalk=true;}
});window.addEventListener('keyup',e=>keys.delete(e.code));
window.addEventListener('blur',()=>{clearInput();pause();});document.addEventListener('visibilitychange',()=>{if(document.hidden){clearInput();pause();}});
window.addEventListener('pagehide',()=>{report('paused');tracker?.suspend();});
function hold(button,key){button.addEventListener('pointerdown',e=>{e.preventDefault();button.setPointerCapture(e.pointerId);touch[key]=true;});for(const event of ['pointerup','pointercancel','lostpointercapture'])button.addEventListener(event,()=>touch[key]=false);}
hold($('#jump-touch'),'jump');hold($('#rewind-touch'),'rewind');
$('#crouch-touch').onclick=()=>{crouch=!crouch;$('#crouch-touch').setAttribute('aria-pressed',String(crouch));};$('#talk-touch').onclick=()=>pendingTalk=true;
const stick=$('#stick');let stickPointer=null;
function moveStick(e){const b=stick.getBoundingClientRect(),x=e.clientX-b.left-b.width/2,y=e.clientY-b.top-b.height/2,m=Math.hypot(x,y),scale=Math.min(1,34/Math.max(1,m));touch.x=x*scale/34;touch.y=y*scale/34;$('#thumb').style.transform=`translate(${x*scale}px,${y*scale}px)`;}
stick.addEventListener('pointerdown',e=>{e.preventDefault();stickPointer=e.pointerId;stick.setPointerCapture(e.pointerId);moveStick(e);});stick.addEventListener('pointermove',e=>{if(e.pointerId===stickPointer)moveStick(e);});for(const event of ['pointerup','pointercancel','lostpointercapture'])stick.addEventListener(event,()=>{stickPointer=null;touch.x=touch.y=0;$('#thumb').style.transform='';});
let look=null;canvas.addEventListener('pointerdown',e=>{if(mode!=='playing')return;look={id:e.pointerId,x:e.clientX};canvas.setPointerCapture(e.pointerId);});canvas.addEventListener('pointermove',e=>{if(look?.id!==e.pointerId)return;scene.rotate((look.x-e.clientX)*.006);look.x=e.clientX;});for(const event of ['pointerup','pointercancel'])canvas.addEventListener(event,()=>look=null);
function controls(){
 let dx=Number(keys.has('KeyD')||keys.has('ArrowRight'))-Number(keys.has('KeyA')||keys.has('ArrowLeft'))+touch.x;
 let forward=Number(keys.has('KeyW')||keys.has('ArrowUp'))-Number(keys.has('KeyS')||keys.has('ArrowDown'))-touch.y;
 let jump=keys.has('Space')||touch.jump,rewind=keys.has('KeyR')||touch.rewind||rewindBurst>0,duck=crouch;
 const pad=Array.from(navigator.getGamepads?.()||[]).find(p=>p?.mapping==='standard');
 if(pad){const down=pad.buttons.map(b=>b.pressed);if(Math.abs(pad.axes[0])>.18)dx+=pad.axes[0];if(Math.abs(pad.axes[1])>.18)forward-=pad.axes[1];jump||=down[0];duck||=down[1];rewind||=down[4];if(down[2]&&!gamepadPrevious[2])pendingTalk=true;if(down[3]&&!gamepadPrevious[3])openOrders();if(down[9]&&!gamepadPrevious[9])pause();if(Math.abs(pad.axes[2])>.2)scene.rotate(-pad.axes[2]*.025);gamepadPrevious=down;gamepadPresent=true;}
 else if(gamepadPresent){gamepadPresent=false;gamepadPrevious=[];pause();}
 const yaw=scene.yaw();return {ladderAxis:forward,x:dx*Math.cos(yaw)-forward*Math.sin(yaw),z:-dx*Math.sin(yaw)-forward*Math.cos(yaw),jump,climb:pendingTalk,crouch:duck,rewind,interact:pendingTalk};
}
function step(){const input=controls();if(mode!=='playing')return;
 if(s.windowIntro!=null&&s.windowIntro<1){s.windowIntro=input.jump?1:Math.min(1,s.windowIntro+STEP/(7*pace));pendingTalk=false;return;}
 if(input.interact&&s.checkpoint===2&&Math.hypot(s.p.x-JONATHAN.x,s.p.z-JONATHAN.z)<2.6&&!s.read.includes('Psalm 16:11')){pendingTalk=false;dialog('Find the path scroll','Look for the stone on the left between the gate and the olive tree. Jump onto it and read the scroll, then return to Jonathan.','Find the scroll',play,{eyebrow:'FIELD CHALLENGE'});return;}
 const page=nearbyPsalm(s.p,s.hunts);if(input.interact&&page&&!input.rewind){pendingTalk=false;storyRead=true;s.glow=7;const first=awardPsalm(s,page.ref);if(first){save();updateHUD();}dialog(page.ref,page.verse,'Back to the escape',play,{eyebrow:'SCROLL DISCOVERY · KJV',note:(first?'New discovery! ':'Already in your collection. ')+s.read.length+'/7 psalms · Seven seconds of light. A nearby dog will join you! Agility +'+s.read.length*10+'%.'});showVoice(page.ref);return;}
 if(input.interact&&canSend(s)&&!input.rewind){pendingTalk=false;openOrders();return;}
 const before=s.checkpoint;tick(s,input);pendingTalk=false;if(rewindBurst>0)rewindBurst=Math.max(0,rewindBurst-STEP);
 document.body.classList.toggle('rewinding',s.rewinding);
 if(s.events.includes('jump')||s.events.includes('climb'))GameAudio.play('tap');
 if(s.events.includes('hunt-step')){save();updateHUD();GameAudio.play('tap');}if(s.events.includes('dog-friend')){save();GameAudio.play('tap');}if(s.events.includes('fall')||s.events.includes('caught')||s.events.includes('dog-caught')){tracker?.stumble();failure();return;}
 if(s.checkpoint!==before){endTracking(true);save();storyRead=true;updateHUD();const c=checkpoints[s.checkpoint];dialog(c.title,c.story,'Keep going',play,{eyebrow:c.ref,note:'Checkpoint saved. Your route continues beyond the lantern.'});return;}
 if(s.completed){finish();return;}
 report('playing',STEP,Math.hypot(input.x,input.z)>.1||input.jump||input.interact);
}
function drawHUD(){
 $('#dog-menu').hidden=!s.dogs.some(d=>d.friend);
 const region=areaName(s.p);if($('#section-label').dataset.region!==region){$('#section-label').dataset.region=region;updateHUD();}
 $('#rewind-time').value=s.history.length*STEP;$('#alert').value=s.alarm;$('#sight').hidden=s.alarm<.03;
 const near=s.checkpoint===2&&Math.hypot(s.p.x-JONATHAN.x,s.p.z-JONATHAN.z)<2.6;const page=nearbyPsalm(s.p,s.hunts),btn=$('#talk-touch');const send=canSend(s);btn.hidden=!near&&!page&&!send;if(btn.dataset.kind!==(page?'read':send?'send':'talk')){btn.dataset.kind=page?'read':send?'send':'talk';btn.innerHTML=page?'Read<small>PSALM</small>':send?'Dogs<small>COMMAND</small>':'Talk<small>JONATHAN</small>'; }
 if(mode!=='playing'){announce('');return;}
 if(s.rewinding)announce('Rewinding · release when you are safe');else if(s.windowIntro<1)announce('Michal helps David through the window · Jump to skip');else if(s.checkpoint===1&&s.p.z<-72&&!s.read.includes('Psalm 3:3'))announce('Gate challenge: find the Shield scroll on the west crate.');else if(s.p.climb?.ladder)announce('Hold Jump or push up to climb · release to rest · down to descend');else if(nearLadder(s.p))announce('Ladder · hold Jump to climb');else if(send)announce('Dog commands · E / X or tap Dogs');else if(s.dogs.some(d=>d.lure>0))announce('Your dog is leading a guard away. Slip past!');else if(s.glow>0)announce('Scripture light · A dog that reaches you now becomes your friend.');else if(s.dogs.some(d=>d.still>.1))announce('A dog is close! Move before it catches up.');else if(s.search)announce('Spotted! Get behind cover and stay hidden until the guards give up.');else if(s.p.roll>0)announce('Safe landing!');else if(page)announce('Psalm scroll · E / X or tap Read');else if(s.p.y<=street.top+.1)announce('Walk up to a rooftop wall and press jump to climb back up.');else if(s.p.hang)announce('Ledge caught! Press jump to climb up.');else if(near)announce('Jonathan is here. Press E or tap Talk.');
 else if(s.checkpoint===0&&s.p.z>-4)announce('Move toward the lantern. Hold jump across the first gap.');
 else if(s.checkpoint===0&&s.p.z<-11&&s.p.z>-16)announce('Jump toward the high ledge. David can catch the edge.');
 else if(s.checkpoint===1&&s.p.z>-50)announce('C / crouch hides you behind low cover.');
 else if(s.checkpoint===2){const d=Math.round(Math.hypot(s.p.x-JONATHAN.x,s.p.z-JONATHAN.z));announce(`Jonathan · ${d} steps ahead`);}else announce('');
}
function frame(ms){const dt=Math.min(.05,last?(ms-last)/1000:STEP);last=ms;
 const menuPad=mode!=='playing'?Array.from(navigator.getGamepads?.()||[]).find(p=>p?.mapping==='standard'):null;
 if(menuPad&&mode==='orders'){const down=menuPad.buttons.map(b=>b.pressed),edge=i=>down[i]&&!gamepadPrevious[i];const choices=buttons.filter(b=>!b.disabled);if(edge(12)||edge(13))choices[(choices.indexOf(document.activeElement)+(edge(12)?-1:1)+choices.length)%choices.length].focus();if(edge(14)||edge(15)){dogId.selectedIndex=(dogId.selectedIndex+1)%dogId.options.length;showOrderState();}if(edge(1))closeOrders();else if(edge(0))document.activeElement?.click();gamepadPrevious=down;}else if(menuPad){const down=menuPad.buttons.map(b=>b.pressed);$('#pad-hint').hidden=false;if(!hear.hidden&&down[2]&&!gamepadPrevious[2])hear.click();if((down[0]&&!gamepadPrevious[0])||(down[9]&&!gamepadPrevious[9]))primaryAction?.();gamepadPrevious=down;}
 if(mode==='playing'){accumulator+=dt*pace;while(accumulator>=STEP){step();accumulator-=STEP;if(mode!=='playing'){accumulator=0;break;}}}else accumulator=0;
 drawHUD();scene.render(s,dt,pace);requestAnimationFrame(frame);
}
window.addEventListener('resize',()=>scene?.resize());canvas.addEventListener('webglcontextlost',e=>{e.preventDefault();pause();dialog('The view needs a restart.','Your last checkpoint is safe. Reload to continue.','Reload adventure',()=>location.reload());});
try{
 scene=createScene(canvas);updateHUD();primary.disabled=false;primary.textContent=saved?'Continue the escape →':'Begin the escape →';primaryAction=play;
 if(saved){$('#menu-copy').textContent=`Continue from ${checkpoints[saved].title.toLowerCase()}. Your checkpoint is saved on this device.`;secondary.hidden=false;secondary.textContent='Start from Michal’s window';secondaryAction=resetAll;}
 menu.showModal();requestAnimationFrame(frame);
}catch(error){console.error('Adventure renderer unavailable',error);dialog('Try another adventure.','This device could not start the 3D scene. Little Light and the other games are still available.','Play Little Light',()=>location.assign('/kids-adventures/little-light/'),{note:'This game needs WebGL 2 graphics support.'});}
