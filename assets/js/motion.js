/* Decorative only. No handlers on the login form or its fields. */
(() => {
    'use strict';
    const stage = document.querySelector('.wwd-scene');
    if (!stage || !window.ResizeObserver) return;
    const canvas = stage.querySelector('canvas');
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    const toggle = stage.querySelector('.wwd-motion-toggle');
    const preference = matchMedia('(prefers-reduced-motion: reduce)');
    const { sin, cos, PI, min, max, hypot } = Math;
    const tau = 2 * PI;
    let width = 0, height = 0, size = 0, t = 0, last = 0, raf = 0;
    let x = 0, y = 0, targetX = 0, targetY = 0;
    let visible = false, paused = preference.matches;
    let waves = [];
    let seed = 1219;
    const random = () => (seed = seed * 16807 % 2147483647) / 2147483647;
    const stars = Array.from({length: 300}, () => [random(), random(), random(), random()]);

    function oval(cx, cy, rx, ry, color, angle = 0) {
        ctx.beginPath();
        ctx.ellipse(cx, cy, rx, ry, angle, 0, tau);
        ctx.fillStyle = color;
        ctx.fill();
    }
    function gradient(g, colors) {
        colors.forEach((c, i) => g.addColorStop(i / (colors.length - 1), c));
        return g;
    }
    function glow(cx, cy, radius, colors) {
        return gradient(ctx.createRadialGradient(cx, cy, 0, cx, cy, radius), colors);
    }

    // Two halves of each ring pass behind and in front of the sphere.
    function orbit() {
        for (const [a,b,c,d] of stars) {
            ctx.globalAlpha = .5 + .32 * sin(t * 1.6 + d * 17);
            oval(a * width + x * 20 * c, b * height + y * c * 20, .25 + c, .25 + c, '#e8f4ff');
        }
        ctx.globalAlpha = 1;
        ctx.translate(width * .5 + x * size * .056, height * .48 + y * size * .055);
        const r = size * .225;
        ctx.rotate(-.43 + y * .21 + .045 * sin(t * .45));
        oval(0,0,r*2.15,r*2.15,glow(0,0,r*2.15,['#3985ff','#4453ee6b','#201a8000']));
        function rings(start) {
            for (let i=0;i<64;i++) {
                if ((i>34 && i<41) || i===20) continue;
                ctx.beginPath();
                const a = r * (1.33 + i * .013);
                ctx.ellipse(0,0,a,a * (.25 + x * .06),0,start,start+PI);
                ctx.lineWidth = i%9===0 ? 1.15 : .65;
                ctx.strokeStyle = i<35 ? 'rgba(170,207,255,'+(.34 + .22 * sin(i * 35))+')' : '#cbb5ff80';
                ctx.stroke();
            }
            const phase = (t * .46 + .48) % tau;
            if (phase >= start && phase < start+PI) {
                const px = r * 2.26 * cos(phase), py = r * 2.26 * (.25+x*.06) * sin(phase);
                oval(px,py,r*.22,r*.22,glow(px,py,r*.22,['#fff','#7dafff44','#57bfff00']));
                oval(px,py,r*.044,r*.044,'white');
            }
        }
        rings(PI);
        const sphere = gradient(ctx.createRadialGradient(-r*.57,-r*.78,0,-r*.16,-r*.24,r*1.35),
            ['#fff8df','#ffa889','#c65392','#654bb2','#293b92','#121f58','#060d2a','#060e23','#213667']);
        oval(0,0,r,r,sphere);
        ctx.save();
        ctx.clip();
        for (let i=-61;i<60;i++) {
            const h = r*i/60;
            ctx.beginPath();
            ctx.ellipse(0,h,r*1.15,r*(.06 + .045*cos(i/20)),0,0,PI);
            ctx.strokeStyle = 'rgba(255,230,220,'+(.045+.035*sin(28*i))+')';
            ctx.lineWidth = .009*r;
            ctx.stroke();
        }
        ctx.restore();
        rings(0);
        const moonX = -1.32*r + cos(t*.28)*r*.23, moonY = -1.55*r + sin(t*.28)*r*.13;
        oval(moonX,moonY,.155*r,.155*r,glow(moonX-.09*r,moonY-.12*r,.31*r,['#f6fcff','#899ce2','#243562','#0f1740']));
    }

    // Layered cubic curves, with the control points pulled toward the pointer.
    function silk() {
        ctx.translate(width/2,height/2);
        ctx.rotate(-.36);
        const span = width * .74 + height * .26;
        const colors = [
            ['#f8899600','#ff8e80','#ffb764','#ff7a66','#fc437200'],
            ['#860d4d00','#f0346f','#ffa3a2','#ffbc9b','#fa6d6c00'],
            ['#873bb000','#a92c80','#f66797','#ffc8a7','#fcae7500'],
            ['#46239400','#953685','#ff839a','#ec4460','#db434700']
        ];
        for (let j=0;j<4;j++) {
            const paint = gradient(ctx.createLinearGradient(-span,0,span,0),colors[j]);
            ctx.strokeStyle = paint;
            const angle = t*.47+j*1.32;
            for (let i=0;i<96;i++) {
                const s = i/95;
                const y0 = (j-1.6)*height*.19 + height*.23*(s-.5);
                const twist = angle + s*1.32;
                ctx.beginPath();
                ctx.moveTo(-span, y0 - height*.26*sin(twist));
                ctx.bezierCurveTo(
                    -span*(.33 + .32*sin(twist)) + x*size*.38,
                    y0 - height*(.56*cos(twist) - y*.45),
                    span*(.25 + .34*cos(twist)) + x*size*.34,
                    y0 + height*(.63*sin(twist*.97+j*.6) + y*.37),
                    span, y0 + height*.25*cos(twist));
                ctx.lineWidth = .75 + s*size*.0028;
                ctx.globalAlpha = .12 + .43*s*s;
                ctx.stroke();
            }
        }
        for(const [a,b,c,d] of stars.slice(0,75)){
            ctx.globalAlpha = .28 + .24*cos(t+d*20);
            oval((a-.5)*span*2,((b+t*.017*d)%1-.5)*height*1.55,c*1.7,c*1.7,'#fff2c4');
        }
        ctx.globalAlpha = 1;
    }

    function fish(px, py, angle, length, phase, dark) {
        ctx.save();
        ctx.translate(px,py);
        ctx.rotate(angle);
        ctx.scale(length/100,length/100);
        const tail = sin(t*3.1+phase)*12;
        const fin = .32*sin(t*3.1+phase-.8);
        oval(-9,6,42,11,'#12504928');
        for(const side of [-1,1]) {
            oval(2,side*13,12,4,'#fff4d8c4',-side*(.66+fin));
        }
        ctx.beginPath();
        ctx.moveTo(-27,0);
        ctx.quadraticCurveTo(-40,tail*.45,-58,tail-11);
        ctx.quadraticCurveTo(-54,tail,-62,tail+12);
        ctx.quadraticCurveTo(-43,tail*.7,-27,4);
        ctx.fillStyle = '#fff6dbcd';
        ctx.fill();
        ctx.beginPath();
        ctx.moveTo(38,0);
        ctx.bezierCurveTo(35,-20,-6,-16,-43,tail*.55-2);
        ctx.lineTo(-43,tail*.55+2);
        ctx.bezierCurveTo(-6,16,35,20,38,0);
        ctx.fillStyle = dark ? '#193f49' : '#fff8de';
        ctx.fill();
        ctx.save();
        ctx.clip();
        oval(22,-5,9,13,'#ed5b30',.35);
        oval(-2,6,13,9,'#fe7135',-.2);
        oval(-24,tail*.24-5,8,7,'#f15631');
        oval(7,-7,4,5,'#182f39');
        oval(-10,1,6,4,'#1d363b');
        oval(0,-4,30,3,'#ffffff4d');
        ctx.restore();
        oval(31,7,1.7,1.4,'#0e2930');
        oval(31,-7,1.7,1.4,'#0e2930');
        ctx.restore();
    }

    function pond() {
        for(const [a,b,c,d] of stars.slice(0,96)) {
            const px = a*width, py = b*height+sin(t*.42+d*50)*7;
            oval(px,py,2+size*.044*c,2+size*.044*c,glow(px,py,2+size*.044*c,['#fffed82c','#fffed800']));
        }
        const radius = min(width,height*1.42);
        for(let i=0;i<5;i++){
            const phase = i*1.26+t*.22;
            const rx = width*(.24 + i*.019), ry = height*(.215+i*.025);
            const px = width*.5 + rx*cos(phase), py=height*.5+ry*sin(phase);
            const dx=(width*.5+x*width*.5-px),dy=(height*.5+y*height*.5-py);
            const pull = min(1,hypot(x,y)*1.5)*.24;
            fish(px+dx*pull,py+dy*pull,Math.atan2(ry*cos(phase),-rx*sin(phase))+.08*sin(t*2+i),radius*(.21+.047*cos(i*2)),i,i===3);
        }
        for(const [a,b,s] of [[.06,.08,1.4],[.18,.025,.78],[.08,.245,.62],[.92,.91,1.45],[.8,.97,.68],[.96,.72,.74],[.85,.8,.42],[.98,.12,.58]]) {
            ctx.save();
            ctx.translate(a*width+x*s*6,b*height+sin(t*.5+a*21)*4);
            ctx.rotate(a*44+t*.012);
            const r = size*.115*s;
            ctx.beginPath();ctx.moveTo(0,0);ctx.arc(0,0,r,.33,tau);ctx.closePath();
            ctx.fillStyle = glow(-r*.4,-r*.5,r*1.75,['#9eca89','#549d76','#207569']);
            ctx.fill();
            for(let i=.45;i<tau;i+=.294){
                ctx.beginPath();ctx.moveTo(0,0);ctx.lineTo(cos(i)*r,sin(i)*r);
                ctx.strokeStyle='#c9e99452';ctx.stroke();
            }
            ctx.restore();
        }
        for (const [a,b] of [[.135,.145],[.895,.875]]){
            ctx.save();ctx.translate(a*width,b*height+sin(t*.5)*3);ctx.rotate(.04*t);
            for(let i=0;i<16;i++){
                ctx.rotate(2.75);
                oval(size*.024,0,size*(.041-i*.0015),size*.012,i<8?'#ffd9cf':'#fff8e4');
            }
            oval(0,0,size*.012,size*.012,'#ffb73b');ctx.restore();
        }
        for (const wave of waves) {
            const age=t-wave.time;
            for(let i=0;i<3;i++) {
                const progress=age*.53-i*.12;
                if(progress<=0 || progress>=1) continue;
                ctx.lineWidth=1.6;
                ctx.strokeStyle='rgba(255,255,255,'+(.7*(1-progress))+')';
                ctx.beginPath();ctx.arc(wave.x,wave.y,size*.36*progress,0,tau);ctx.stroke();
            }
        }
    }

    function prism() {
        const unit = min(width*.048,height*.079);
        ctx.translate(width/2,height*.58);
        function face(color,...points) {
            ctx.beginPath();
            points.forEach(([a,b])=>ctx.lineTo(a,b));
            ctx.closePath();
            ctx.fillStyle=color;ctx.fill();
            ctx.lineWidth=.018;ctx.strokeStyle='#ffffff88';ctx.stroke();
        }
        for(let i=-9;i<=9;i++){
            for(let j=-9;j<=9;j++){
                if(i*i+j*j>87) continue;
                const px=(i-j)*unit*.715,py=(i+j)*unit*.365;
                const distance=hypot(px-x*width*.5,py-y*height*.5);
                const wave=sin(.71*hypot(i,j)-t*1.35);
                const lift=unit*(1.9+.8*wave+1.93*Math.exp(-distance*distance/(unit*unit*9)));
                const shade=230+wave*14+cos(i*.45+t*.5)*12;
                const cap=lift/unit;
                ctx.save();ctx.translate(px,py-lift);ctx.scale(unit*.68,unit*.68);
                ctx.lineWidth=.01;
                const v=cap/.68;
                const light=cap>3.1;
                const front=gradient(ctx.createLinearGradient(0,0,0,v),light?['#30d8e6','#5182ec']:['hsl('+shade+' 84% 66%)','#393799']);
                const side=gradient(ctx.createLinearGradient(0,0,0,v),light?['#8beeff','#438efe']:['hsl('+shade+' 90% 80%)','#6363dd']);
                face(front,[-1,0],[0,.51],[0,v+.51],[-1,v]);
                face(side,[0,.51],[1,0],[1,v],[0,v+.51]);
                face(light?'#e4fffe':'hsl('+shade+' 100% '+(91+wave*6)+'%)',[-1,0],[0,-.51],[1,0],[0,.51]);
                ctx.restore();
            }
        }
    }

    const renderers = {orbit,silk,pond,prism};
    function draw() {
        const render = renderers[stage.dataset.scene];
        if (!width || !height || !render) return;
        ctx.clearRect(0,0,width,height);
        ctx.save();
        render();
        ctx.restore();
    }
    function loop(now) {
        raf=0;
        if (!visible || paused || document.hidden) return;
        if (now-last >= 1000/32) {
            const delta=min((now-last)/1000,.065);
            last=now;
            t+=delta;
            x+=(targetX-x)*delta*4.8;
            y+=(targetY-y)*delta*4.8;
            waves=waves.filter(w=>t-w.time<2.5);
            draw();
        }
        raf=requestAnimationFrame(loop);
    }
    function sync() {
        cancelAnimationFrame(raf);
        toggle.hidden=false;
        toggle.dataset.paused=String(paused);
        toggle.setAttribute('aria-label',paused?toggle.dataset.play:toggle.dataset.stop);
        toggle.title=toggle.getAttribute('aria-label');
        visible=!!stage.clientWidth && !!stage.clientHeight && !!renderers[stage.dataset.scene] && inView;
        if (!visible || document.hidden) return;
        width=stage.clientWidth;
        height=stage.clientHeight;
        size=min(width,height);
        const scale=min(window.devicePixelRatio || 1, 2, Math.sqrt(1400000/(width*height)));
        canvas.width=Math.round(width*scale);
        canvas.height=Math.round(height*scale);
        ctx.setTransform(scale,0,0,scale,0,0);
        draw();
        if (!paused) raf=requestAnimationFrame(loop);
    }
    let inView=true;
    toggle.addEventListener('click',()=>{ paused=!paused; sync(); });
    let touchReset;
    function track(event) {
        if (paused) return;
        clearTimeout(touchReset);
        if (event.pointerType === 'touch') {
            touchReset = setTimeout(() => { targetX = targetY = 0; }, 1400);
        }
        const bounds=canvas.getBoundingClientRect();
        const cx=event.clientX-bounds.left, cy=event.clientY-bounds.top;
        targetX=cx/bounds.width*2-1;
        targetY=cy/bounds.height*2-1;
        if(stage.dataset.scene==='pond' && (!waves.length || t-waves[waves.length-1].time>.22)){
            waves.push({x:cx,y:cy,time:t});
        }
    }
    canvas.addEventListener('pointermove',track,{passive:true});
    canvas.addEventListener('pointerdown',track,{passive:true});
    canvas.addEventListener('pointerleave',event=>{
        if (event.pointerType !== 'touch') targetX=targetY=0;
    });
    if (preference.addEventListener) preference.addEventListener('change',()=>{paused=preference.matches;sync();});
    document.addEventListener('visibilitychange',sync);
    new ResizeObserver(sync).observe(stage);
    new MutationObserver(sync).observe(stage,{attributes:true,attributeFilter:['data-scene']});
    if (window.IntersectionObserver) new IntersectionObserver(entries=>{inView=entries[0].isIntersecting;sync();}).observe(stage);
    sync();
})();
