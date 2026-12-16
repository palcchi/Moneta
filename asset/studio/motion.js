const motionPatterns = {
    float:{position:[[0,0],[.038,.12],[-.055,.085],[-.018,-.018],[0,0]],
        rotation:[[0,0,0],[-6,12,3],[4,-11,-3],[-2,-3,1],[0,0,0]],
        squash:[[1,1],[.96,1.045],[.99,1.012],[1.035,.96],[1,1]]},
    sway:{rotation:[[0,0,0],[0,23,8],[0,-20,-8],[0,0,0]], squash:[[1,1],[.97,1.04],[1.03,.98],[1,1]]},
    bounce:{position:[[0,0],[0,-.035],[0,.43],[0,.12],[0,-.057],[0,.018],[0,0]],
        squash:[[1,1],[1.14,.86],[.91,1.12],[.98,1.025],[1.12,.89],[.98,1.02],[1,1]]},
    nod:{rotation:[[0,0,0],[23,6,0],[-12,-6,0],[0,0,0]]},
    turn:{rotation:[[0,0,0],[0,115,6],[0,245,-6],[0,360,0]]},
    recoil:{position:[[0,0],[-.11,-.06],[.08,.07],[0,0]],rotation:[[0,0,0],[-12,-14,-9],[6,7,5],[0,0,0]]}
};

const definitions = [
    ['Idle_A',3.45,'float'], ['Idle_B',4,'sway'], ['Idle_D',4.35,'nod'],
    ['Blocked_A',2.12,'recoil'], ['Blocked_B',2.8,'sway'], ['Blocked_C',2.35,'nod'],
    ['Bodymoves_A',3.3,'bounce'], ['Done_A',2.05,'bounce'], ['Done_B',2.5,'nod'], ['Done_C',2.7,'turn'],
    ['Logo_A',3.2,'turn'], ['Logo_B',2.9,'float'], ['Marketing_A',3.6,'float'],
    ['Marketing_B',2.5,'bounce'], ['Marketing_C',3.1,'turn'], ['Marketing_D',3.9,'sway'],
    ['Rotation_A',6,'turn'], ['Rotation_B',4.5,'turn'], ['Rotation_C',3.8,'sway'],
    ['Streaming_A',2.9,'float'], ['Streaming_B',2.6,'nod'], ['Streaming_C',3.1,'sway'],
    ['Working_A',2.8,'nod'], ['Working_B',3.3,'sway'], ['Working_C',3.75,'float'],
    ['Working_D',2.2,'recoil'], ['Working_E',2.6,'nod'], ['Working_F',4.2,'sway']
];
export const clips = Object.fromEntries(definitions.map(([name,duration,pattern]) => [name, {
    name, duration, tracks:Object.fromEntries(Object.entries(motionPatterns[pattern]).map(([track,values]) => [
        track, values.map((v,i) => ({t:Math.round(duration * i / (values.length-1) * 10000) / 10000,
            v, ease:[.43,0,.57,1]}))
    ]))
}]));
export const clipNames = Object.keys(clips);

const stateGroups = [
    [['idle','waiting','listening'],['Idle_A','Idle_B'],'moneta-neutral'],
    [['thinking','searching','computing','controlling','curious','suspicious'],['Idle_D','Working_B'],'moneta-curious'],
    [['working','coding','reading','running','writing','dragging','dictating'],['Working_A','Working_C'],'moneta-focus'],
    [['streaming','sending','receiving','uploading','progress','spawning','humming','notifying'],['Streaming_A','Streaming_B'],'moneta-calm'],
    [['happy','laughing','proud','approving','playful','excited','celebrate','finished','bouncing'],['Done_A','Done_B'],'moneta-happy'],
    [['failed','sad','blocked','angry','alerting'],['Blocked_A','Blocked_C'],'moneta-sad'],
    [['sleeping','drowsy','bored','powering-down'],['Idle_A'],'moneta-sleepy'],
    [['surprised','waking','scared'],['Bodymoves_A'],'moneta-surprised'],
    [['shy','confused'],['Idle_B'],'moneta-confused'],
    [['logo','showcase','turntable'],['Logo_A','Logo_B'],'moneta-neutral']
];
export const states = Object.fromEntries(stateGroups.flatMap(([names,clips,face]) => names.map(name => [
    name,{clips, face, ...(['finished','waking','celebrate'].includes(name) ? {next:'idle'} : {})}
])));
export const stateNames = Object.keys(states);

function easeProgress(progress, curve) {
    if (!curve || progress <= 0 || progress >= 1) return progress;
    const cubic = (t,a,b) => 3*(1-t)**2*t*a + 3*(1-t)*t*t*b + t**3;
    let left=0,right=1;
    for (let i=0;i<14;i++) {
        const middle=(left+right)/2;
        if (cubic(middle,curve[0],curve[2]) < progress) left=middle;
        else right=middle;
    }
    return cubic((left+right)/2,curve[1],curve[3]);
}
export function sampleClipTrack(keys, time) {
    if (time <= keys[0].t) return keys[0].v;
    const right=keys.findIndex(key=>key.t>=time);
    if (right<0) return keys.at(-1).v;
    const first=keys[right-1], second=keys[right];
    const blend=easeProgress((time-first.t)/(second.t-first.t),first.ease);
    return first.v.map((value,i)=>value+(second.v[i]-value)*blend);
}

const trackSizes={position:2,rotation:3,squash:2,scale:1,lids:1,opacity:1,eyeSize:1};
export function validClip(clip,faces) {
    if (!clip || !Object.hasOwn(clips,clip.name) || !Number.isFinite(clip.duration) ||
        clip.duration<=0 || clip.duration>120 || !clip.tracks || Array.isArray(clip.tracks)) return false;
    const allowed=new Set([...faces.map(face=>face.name),'blink']);
    return Object.entries(clip.tracks).every(([track,keys]) => {
        if ((track!=='expression' && !Object.hasOwn(trackSizes,track)) ||
            !Array.isArray(keys) || keys.length>100) return false;
        return keys.every((key,i)=>{
            if (!key || !Number.isFinite(key.t) || key.t<0 || key.t>clip.duration ||
                (i && keys[i-1].t>=key.t)) return false;
            if (track==='expression') return allowed.has(key.v);
            return Array.isArray(key.v) && key.v.length===trackSizes[track] &&
                key.v.every(value=>Number.isFinite(value) && Math.abs(value)<=10000) &&
                (key.ease===undefined || (Array.isArray(key.ease) && key.ease.length===4 && key.ease.every(Number.isFinite)));
        });
    });
}
