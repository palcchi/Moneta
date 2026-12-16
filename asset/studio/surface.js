// Local coordinates use the front of the avatar as positive Z.
export function headSurface({type,width,height,depth,roundness}) {
    const w=width/2,h=height/2,d=depth/2;
    const core=type==='capsule'?Math.max(0,h-Math.min(w,d)):0;
    const round=Math.max(0,Math.min(1,roundness ?? 0));
    const rounding=Math.min(w,h,d)*round;

    function depthAt(x,y) {
        if (type==='diamond') return d*(1-Math.abs(x)/w-Math.abs(y)/h);
        if (type==='cube') {
            if (rounding===0) return Math.abs(x)<=w && Math.abs(y)<=h ? d : -1;
            const cornerX=Math.max(0,Math.abs(x)-w+rounding);
            const cornerY=Math.max(0,Math.abs(y)-h+rounding);
            const remaining=rounding**2-cornerX**2-cornerY**2;
            return remaining<0 ? -1 : d-rounding+Math.sqrt(remaining);
        }
        const yOnCap=Math.max(0,Math.abs(y)-core)/(h-core);
        const remaining=1-(x/w)**2-yOnCap**2;
        return remaining<0 ? -1 : d*Math.sqrt(remaining);
    }

    return function at(x,y) {
        const z=depthAt(x,y);
        if (z<0) return null;
        const epsilon=.05;
        const axisSlope=(before,after)=>((after<0?z:after)-(before<0?z:before))/(2*epsilon);
        const nx=-axisSlope(depthAt(x-epsilon,y),depthAt(x+epsilon,y));
        const ny=-axisSlope(depthAt(x,y-epsilon),depthAt(x,y+epsilon));
        return {point:[x,y,z],normal:[nx,ny,1]};
    };
}

const pointBetween=(a,b,t)=>[a[0]+(b[0]-a[0])*t,a[1]+(b[1]-a[1])*t];
const toPath=points=>points.map(([x,y],index)=>(index?'L':'M')+x.toFixed(2)+' '+y.toFixed(2)).join(' ')+'Z';

export function surfaceDecal(surface, rotate, project, perspective) {
    function sample(uv) {
        const item=surface(...uv);
        if (!item) return {uv,visible:false};
        const point=rotate(item.point);
        const direction=rotate(item.normal);
        // This is the front-facing half of the projection used for the body.
        const visible=direction[2]*(1+point[2]*perspective) >
            perspective*(direction[0]*point[0]+direction[1]*point[1]);
        return {uv,point,visible};
    }

    function boundary(inside,outside) {
        let visible=inside;
        let hidden=outside;
        for (let i=0;i<9;i++) {
            const middle=sample(pointBetween(visible.uv,hidden.uv,.5));
            if (middle.visible) visible=middle;
            else hidden=middle;
        }
        return visible.point;
    }

    return function decal(polygon) {
        if (!polygon.length) return '';
        const vertices=polygon.map(sample);
        const visible=[];
        let previous=vertices.at(-1);
        for (const current of vertices) {
            if (current.visible!==previous.visible) visible.push(boundary(
                current.visible?current:previous,current.visible?previous:current));
            if (current.visible) visible.push(current.point);
            previous=current;
        }
        return visible.length>2?toPath(visible.map(project)):'';
    };
}

export function ellipseContour(x,y,w,h) {
    return Array.from({length:36},(_,i)=>{
        const theta=i*2*Math.PI/36;
        return [x+Math.cos(theta)*w/2,y+Math.sin(theta)*h/2];
    });
}

export function curveContour(left,top,right,bottom) {
    const quad=(control,from,to,t)=>pointBetween(pointBetween(from,control,t),pointBetween(control,to,t),t);
    return Array.from({length:40},(_,i)=>i<20 ?
        quad(top,left,right,i/20):quad(bottom,right,left,(i-20)/20));
}
