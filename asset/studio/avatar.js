import {clips, states, sampleClipTrack} from './motion.js?v=11';

const svgNS = 'http://www.w3.org/2000/svg';
export const neutralFace = 'moneta-neutral';
export const surfacePresets = Object.fromEntries(Object.entries({
    sphere:[240,240,240,1], cube:[220,220,200,.3], capsule:[205,270,205,1],
    cylinder:[235,250,215,.4], cone:[250,265,225,0], diamond:[235,260,215,0], trapezoid:[210,205,185,0]
}).map(([type,[width,height,depth,roundness]])=>[type,{type,width,height,depth,roundness}]));
const clamp=(value,min,max)=>Math.max(min,Math.min(max,value));
const mix=(a,b,t)=>a+(b-a)*t;
const smooth=t=>t*t*(3-2*t);
const shortAngle=(a,b)=>a+((((b-a+180)%360)+360)%360-180);
const degrees=Math.PI/180;
let nextAvatarId=0;
function svg(tag, attributes={}) {
    const element=document.createElementNS(svgNS,tag);
    for (const [key,value] of Object.entries(attributes)) element.setAttribute(key,value);
    return element;
}

export function readCharacter(character) {
    const validSurface = surface => surface && Object.hasOwn(surfacePresets,surface.type) &&
        ['width','height','depth'].every(key=>Number.isFinite(surface[key]) && surface[key]>0);
    const vector = values => Array.isArray(values) && values.length===3 && values.every(Number.isFinite);
    const valid = character?.body && validSurface(character.body.primary) &&
        Array.isArray(character.body.nodes) && character.body.nodes.length<=16 &&
        character.body.nodes.every(node=>validSurface(node.surface) && vector(node.position) && vector(node.rotation));
    return valid ? {ok:true,value:character} : {ok:false};
}

function mesh(surface) {
    const {type,width,height,depth}=surface;
    const w=width/2,h=height/2,d=depth/2;
    const round=clamp(surface.roundness ?? 0,0,1);
    const points=[];
    if (type==='diamond') return [[w,0,0],[-w,0,0],[0,h,0],[0,-h,0],[0,0,d],[0,0,-d]];
    if (['cylinder','cone','trapezoid'].includes(type)) {
        const count=type==='trapezoid'?4:32;
        const rings=type==='cone'?[[-h,.045],[h,1]]:type==='trapezoid'?[[-h,.76],[h,1]]
            :[[-h,1-round*.28],[-h+h*round*.22,1],[h-h*round*.22,1],[h,1-round*.28]];
        for (const [y,radius] of rings) {
            for (let i=0;i<count;i++) {
                const angle=i*2*Math.PI/count + (count===4?Math.PI/4:0);
                const scale=radius*(count===4?Math.SQRT2:1);
                points.push([Math.cos(angle)*w*scale,y,Math.sin(angle)*d*scale]);
            }
        }
        return points;
    }
    const isCube=type==='cube';
    const core=type==='capsule'?Math.max(0,h-Math.min(w,d)):0;
    const radius=isCube ? Math.min(w,h,d)*round : 0;
    for (let lat=0;lat<=12;lat++) {
        const angle=Math.PI*(lat/12-.5);
        const y=Math.sin(angle);
        const ring=Math.cos(angle);
        for (let index=0;index<32;index++) {
            const phi=2*Math.PI*index/32;
            const x=Math.cos(phi)*ring, z=Math.sin(phi)*ring;
            if (isCube) {
                points.push([Math.sign(x || 1)*(w-radius)+radius*x,
                    Math.sign(y || 1)*(h-radius)+radius*y,Math.sign(z || 1)*(d-radius)+radius*z]);
            } else points.push([x*w,y*(h-core)+Math.sign(y)*core,z*d]);
        }
    }
    return points;
}

function rotator(angles) {
    const [a,b,c]=angles.map(value=>value*degrees);
    const sx=Math.sin(a), cx=Math.cos(a), sy=Math.sin(b), cy=Math.cos(b), sz=Math.sin(c), cz=Math.cos(c);
    return ([x,y,z])=>{
        const up=y*cx-z*sx, depth=y*sx+z*cx;
        const side=x*cy+depth*sy;
        return [side*cz-up*sz,side*sz+up*cz,depth*cy-x*sy];
    };
}
function hull(points) {
    const sorted=points.sort((a,b)=>a[0]-b[0]||a[1]-b[1]);
    const edges=[];
    const cross=(a,b,c)=>(b[0]-a[0])*(c[1]-a[1])-(b[1]-a[1])*(c[0]-a[0]);
    for (const edge of [sorted,[...sorted].reverse()]) {
        const line=[];
        for (const point of edge) {
            while(line.length>1 && cross(line.at(-2),line.at(-1),point)<=0) line.pop();
            line.push(point);
        }
        edges.push(...line.slice(0,-1));
    }
    return edges;
}
function silhouette(points, project) {
    return hull(points.map(project)).map(([x,y],i)=>(i?'L':'M')+x.toFixed(2)+' '+y.toFixed(2)).join(' ')+'Z';
}
function sphereOutline(center,radius,project) {
    const [x,y]=project(center);
    const [right]=project([center[0]+radius,center[1],center[2]]);
    const [,bottom]=project([center[0],center[1]+radius,center[2]]);
    const rx=right-x,ry=bottom-y;
    return `M${x-rx} ${y}a${rx} ${ry} 0 1 0 ${2*rx} 0a${rx} ${ry} 0 1 0 ${-2*rx} 0Z`;
}

const fallbackEyes={left:[{d:'M31 29 Q31 12 50 12 Q69 12 69 29 L69 74 Q69 89 50 89 Q31 89 31 74Z'}]};
function eyeGroup() {
    const group=svg('g');
    return {group, signature:null};
}
function updateEye(eye, marks) {
    if (eye.signature===marks) return;
    eye.signature=marks;
    eye.group.replaceChildren(...marks.map(mark=>svg('path',{d:mark.d})));
}

export function createAvatar(target,options) {
    let character=options.character;
    const host=document.createElement('span');
    host.className='moneta-avatar';
    host.style.width=host.style.height=typeof options.size==='number'?options.size+'px':options.size || '240px';
    host.setAttribute('role','img');
    host.setAttribute('aria-label',options.ariaLabel || character.name || 'Avatar');
    const picture=svg('svg',{viewBox:'-150 -150 300 300','aria-hidden':'true'});
    host.append(picture);
    target.append(host);
    const scene=svg('g');
    const clipId='moneta-head-'+(++nextAvatarId);
    const defs=svg('defs'), faceClip=svg('clipPath',{id:clipId}), clipShape=svg('path');
    faceClip.append(clipShape);
    defs.append(faceClip);
    picture.append(defs,scene);
    const faceWindow=svg('g',{'clip-path':'url(#'+clipId+')'});
    const faceGroup=svg('g');
    faceWindow.append(faceGroup);
    const left=eyeGroup(), right=eyeGroup(), nose=svg('path'), mouth=svg('path');
    faceGroup.append(left.group,right.group,nose,mouth);
    const faces=Object.fromEntries((options.library?.faces||[]).map(face=>[face.name,face]));
    let pieces;
    let state=options.state || 'idle', active=clips[options.clip] || null, time=0, stateIndex=0;
    let face=options.face || null, visibleFace=neutralFace, previousFace=neutralFace;
    let faceAge=1, elapsed=0, paused=Boolean(options.paused), visible=true, frame=0, lastTime;
    let fixedView=null, idle=null, previousIdle=null, idleAge=1, gesture=null, gestureAge=0;
    let aim=options.lookAt, manualAim=options.lookAt, gaze=aim || [0,0], follow=options.followPointer, destroyed=false;
    let currentOrder=[];
    const media=matchMedia('(prefers-reduced-motion: reduce)');
    let deliberateMotion=false;
    let transition=null, lastPose=null;
    let transitionAge=1;
    let nextBlink=2.7, blinkStart=-1;

    function build() {
        pieces=[{surface:character.body.primary, position:[0,0,0], rotation:[0,0,0],
            followsHead:true,color:character.colors.body,head:true},...character.body.nodes].map(node=>{
            const group=svg('g');
            const path=svg('path',{fill:node.color});
            group.append(path);
            if (node.head) group.append(faceWindow);
            const surface=node.surface;
            const sphereRadius=surface.type==='sphere' && surface.width===surface.height &&
                surface.width===surface.depth ? surface.width/2 : 0;
            return {node,local:sphereRadius?[]:mesh(surface).map(rotator(node.rotation)),sphereRadius,group,path};
        });
        const outline=character.style?.outline;
        for (const piece of pieces) {
            if (outline?.enabled) {
                piece.path.setAttribute('stroke',outline.color);
                piece.path.setAttribute('stroke-width',outline.width);
                piece.path.setAttribute('stroke-opacity',outline.opacity);
                piece.path.setAttribute('stroke-linejoin','round');
                piece.path.setAttribute('paint-order','stroke');
            }
        }
        scene.replaceChildren(...pieces.map(piece=>piece.group));
        currentOrder=pieces;
    }

    function idleOffset(profile) {
        if (!profile || media.matches) return [0,0,0,0];
        const phase=elapsed*2*Math.PI/profile.cycle;
        const beat=(1-Math.cos(phase*profile.beats))/2;
        return [Math.sin(phase)*profile.sway, profile.rise*beat,profile.squash*beat,profile.eyes*beat];
    }

    function draw(seek=false) {
        const selected=active || clips[states[state].clips[stateIndex]];
        const tracks=selected.tracks;
        const sample=(name,rest)=>tracks[name]?.length ? sampleClipTrack(tracks[name],time) : rest;
        const blend=smooth(clamp(idleAge/.35,0,1));
        const from=idleOffset(state==='idle'&&!active?previousIdle:null);
        const [sway,rise,stretch,bigEyes]=idleOffset(state==='idle'&&!active?idle:null).map((n,i)=>mix(from[i],n,blend));
        const pose={
            position:sample('position',[0,0]),
            squash:sample('squash',[1,1]),
            zoom:sample('scale',[1])[0],
            rotation:sample('rotation',[0,0,0])
        };
        if (transition && !fixedView && !seek && transitionAge<.32) {
            const easing=smooth(clamp(transitionAge/.32,0,1));
            pose.position=pose.position.map((value,i)=>mix(transition.position[i],value,easing));
            pose.squash=pose.squash.map((value,i)=>mix(transition.squash[i],value,easing));
            pose.rotation=pose.rotation.map((value,i)=>mix(transition.rotation[i],shortAngle(transition.rotation[i],value),easing));
            pose.zoom=mix(transition.zoom,pose.zoom,easing);
        }
        if (!fixedView) lastPose=pose;
        const [dx,dy]=fixedView?[0,0]:pose.position;
        const [sx,sy]=fixedView?[1,1]:pose.squash;
        const zoom=(fixedView?1:pose.zoom)*.86;
        const rotation=[...(fixedView || pose.rotation)];
        let lift=0;
        if (!fixedView && gesture) {
            const phase=clamp(gestureAge/(gesture==='spin'?.72:.53),0,1);
            const beat=Math.sin(Math.PI*phase);
            if (gesture==='spin') rotation[1]+=360*smooth(phase);
            if (gesture==='nod') rotation[0]+=25*Math.sin(phase*2*Math.PI)*beat;
            if (gesture==='bounce') lift=beat**1.55*.34;
            if (phase===1) gesture=null;
        }
        if (!fixedView) {
            rotation[0]-=gaze[1]*28;
            rotation[1]+=gaze[0]*35;
        }
        const rotate=rotator(rotation);
        const strength=clamp(character.face.perspective ?? .55,.1,2);
        const project=([x,y,z])=>{
            const perspective=1+clamp(z/650*strength,-.45,.45);
            return [x*perspective*zoom*sx*(1-stretch*.5)+(dx+sway)*120,
                    y*perspective*zoom*sy*(1+stretch)-(dy+rise+lift)*120];
        };
        const depthOrder=pieces.map(piece=>{
            const {node,local,path,sphereRadius}=piece;
            const center=node.followsHead?rotate(node.position):node.position;
            const transform=node.followsHead?rotate:point=>point;
            const outline=sphereRadius?sphereOutline(center,sphereRadius,project):
                silhouette(local.map(point=>transform(point).map((value,i)=>value+center[i])),project);
            path.setAttribute('d',outline);
            if (node.head) clipShape.setAttribute('d',outline);
            return [piece,center[2]];
        }).sort((a,b)=>a[1]-b[1]).map(([piece])=>piece);
        if (depthOrder.some((piece,i)=>piece!==currentOrder[i])) {
            scene.append(...depthOrder.map(piece=>piece.group));
            currentOrder=depthOrder;
        }
        scene.setAttribute('opacity',fixedView?1:clamp(sample('opacity',[1])[0],0,1));
        const keys=(tracks.expression || []).filter(key=>key.t<=time);
        const key=keys.filter(key=>key.v!=='blink').at(-1);
        const desired=face || key?.v || (active?neutralFace:states[state].face);
        if (desired!==visibleFace) {
            previousFace=visibleFace;
            visibleFace=desired;
            faceAge=0;
        }
        if (seek || media.matches || key?.cut) faceAge=.26;
        const shift=clamp(faceAge/.26,0,1);
        const faceSpec=faces[shift<.5?previousFace:visibleFace];
        const marks=faceSpec?.eyes || fallbackEyes;
        const blinkKey=keys.filter(key=>key.v==='blink').at(-1);
        const blinkTime=blinkKey ? time-blinkKey.t : Infinity;
        const blink=blinkTime<.17 ? Math.sin(blinkTime/.17*Math.PI) : 0;
        if (elapsed>=nextBlink) {
            blinkStart=elapsed;
            nextBlink=elapsed+3.3+1.15*(.5+.5*Math.sin(elapsed*1.74));
        }
        const blinkPhase=(elapsed-blinkStart)/.17;
        const automaticBlink=!fixedView && !active && !media.matches && blinkPhase>=0 && blinkPhase<=1
            ? Math.sin(Math.PI*blinkPhase)**1.5 : 0;
        const lids=Math.max(blink,automaticBlink,fixedView?0:sample('lids',[0])[0]);
        const open=clamp((1-.89*lids)*(1-.94*Math.sin(smooth(shift)*Math.PI)**1.4),.055,1);
        const normal=rotate([0,0,1]);
        faceGroup.setAttribute('visibility',normal[2]>.09?'visible':'hidden');
        const faceConfig=character.face, surface=character.body.primary;
        const {width,height,depth}=surface;
        const faceZ=depth*.47;
        const place=(x,y)=>project(rotate([x,y,faceZ]));
        const pointGap=width*.17*faceConfig.eyes.gap;
        const y=faceConfig.eyes.shiftY*height*.5;
        const eyeSize=clamp(sample('eyeSize',[1])[0]+bigEyes,.2,3);
        const eyeWidth=.68*(width/240)*faceConfig.eyes.width*eyeSize;
        const sideWeight=clamp(Math.sin(rotation[1]*degrees)*.22,-.22,.22);
        const eyeHeight=.63*(height/240)*faceConfig.eyes.height*open*eyeSize;
        const [centerX,centerY]=place(0,0);
        const [basisX,basisY]=place(1,0), [basisU,basisV]=place(0,1);
        faceGroup.setAttribute('transform','matrix('+[basisX-centerX,basisY-centerY,basisU-centerX,basisV-centerY,centerX,centerY].join(' ')+')');
        faceGroup.setAttribute('fill',character.colors.eyes);
        updateEye(left,marks.left);
        updateEye(right,marks.right || marks.left);
        left.group.setAttribute('transform',`translate(${-pointGap} ${y}) scale(${eyeWidth*(1-sideWeight)} ${eyeHeight}) translate(-50 -50)`);
        right.group.setAttribute('transform',`translate(${pointGap} ${y}) scale(${(marks.right?eyeWidth:-eyeWidth)*(1+sideWeight)} ${eyeHeight}) translate(-50 -50)`);
        const n=faceConfig.nose;
        if (n?.enabled) {
            const {x,y,width:w,height:h}=n;
            nose.setAttribute('d',n.shape==='inverted-triangle'?`M${x-w/2} ${y-h/2}H${x+w/2}L${x} ${y+h/2}Z`:
                `M${x-w/2} ${y}a${w/2} ${h/2} 0 1 0 ${w} 0a${w/2} ${h/2} 0 1 0 ${-w} 0Z`);
        } else nose.removeAttribute('d');
        const m=faceConfig.mouth;
        if (m?.enabled) {
            const {x,y,width:w,height:h}=m;
            const smile=mix(faces[previousFace]?.smile || 0,faces[visibleFace]?.smile || 0,smooth(shift));
            const curve=(smile || .35)*h;
            mouth.setAttribute('d',m.shape==='ellipse'?`M${x-w/2} ${y}a${w/2} ${h/2} 0 1 0 ${w} 0a${w/2} ${h/2} 0 1 0 ${-w} 0Z`:
                `M${x-w/2} ${y-curve/2}Q${x} ${y+curve} ${x+w/2} ${y-curve/2}Q${x} ${y+curve+h*.48} ${x-w/2} ${y-curve/2}Z`);
        } else mouth.removeAttribute('d');
        if (active) options.onClipFrame?.(time);
        options.onProgress?.(selected.name,time,selected.duration);
    }

    function blendNextPose() {
        transition=lastPose;
        transitionAge=0;
    }

    function tick(now) {
        if (destroyed) return;
        const delta=lastTime===undefined?0:Math.min(.05,(now-lastTime)/1000);
        lastTime=now;
        elapsed+=delta; idleAge+=delta; faceAge+=delta; gestureAge+=delta; transitionAge+=delta;
        const selected=active || clips[states[state].clips[stateIndex]];
        time+=delta;
        if (time>=selected.duration) {
            time%=selected.duration;
            blendNextPose();
            if (!active) {
                const definition=states[state];
                stateIndex=(stateIndex+1)%definition.clips.length;
                if (!stateIndex && definition.next) {
                    state=definition.next;
                    options.onStateChange?.(state);
                }
            }
        }
        gaze=gaze.map((value,i)=>mix(value,aim?.[i] || 0,Math.min(1,delta*9)));
        draw();
        frame=requestAnimationFrame(tick);
    }
    function stop() {
        cancelAnimationFrame(frame);
        frame=0;
        lastTime=undefined;
    }
    function refresh() {
        if (!paused && visible && !fixedView && !frame && (!media.matches || deliberateMotion)) frame=requestAnimationFrame(tick);
    }
    function pointerMove(event) {
        if (!follow || manualAim) return;
        const bounds=picture.getBoundingClientRect();
        aim=[clamp((event.clientX-bounds.x)/bounds.width-.5,-1,1),clamp(.5-(event.clientY-bounds.y)/bounds.height,-1,1)];
    }
    window.addEventListener('pointermove',pointerMove,{passive:true});
    const observer=new IntersectionObserver(entries=>{
        visible=entries.at(-1).isIntersecting;
        if (visible) refresh();
        else stop();
    });
    observer.observe(host);
    build();
    draw(true);
    refresh();
    return {
        setCharacter(next,label){character=next;host.setAttribute('aria-label',label);build();draw(paused);},
        setState(name){
            blendNextPose();
            state=Object.hasOwn(states,name)?name:'idle';
            active=null;stateIndex=0;time=0;
            draw(paused);refresh();
        },
        setIdleMotion(motion){previousIdle=idle;idle=motion;idleAge=0;},
        setFace(name){face=name;draw(paused || Boolean(fixedView));},
        setConstructionView(angles){fixedView=angles;if(angles)stop();draw(true);refresh();},
        setLookAt(point){manualAim=aim=point;if(paused){gaze=point||[0,0];draw(true);}},
        setFollowPointer(enabled){follow=enabled;if(!follow)aim=manualAim;},
        seekClip(clip,seconds){transition=null;active=clip;time=clamp(seconds,0,clip.duration);draw(true);},
        pause(){paused=true;stop();},
        resume(explicit){paused=false;deliberateMotion=Boolean(explicit);refresh();},
        poke(name){gesture=name;gestureAge=0;},
        destroy(){destroyed=true;stop();observer.disconnect();window.removeEventListener('pointermove',pointerMove);host.remove();}
    };
}
