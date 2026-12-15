// Fond « grotte de glace » animé : shader WebGL plein écran, léger et sans dépendance.
(() => {
    const canvas = document.getElementById('iceBg');
    if (!canvas) return;
    const gl = canvas.getContext('webgl', { antialias: false, alpha: false, powerPreference: 'low-power' });
    if (!gl) { document.documentElement.classList.add('no-ice'); return; }

    const vs = 'attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}';
    const fs = `
precision mediump float;
uniform vec2 r; uniform float t; uniform vec2 m; uniform float s;
float h(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5453);}
float n(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);
 return mix(mix(h(i),h(i+vec2(1,0)),f.x),mix(h(i+vec2(0,1)),h(i+vec2(1,1)),f.x),f.y);}
float fbm(vec2 p){float v=0.,a=.5;for(int i=0;i<5;i++){v+=a*n(p);p=p*2.03+vec2(1.7,9.2);a*=.5;}return v;}
float ridge(vec2 p){float v=0.,a=.5;for(int i=0;i<4;i++){v+=a*(1.-abs(n(p)*2.-1.));p*=2.1;a*=.5;}return v;}
void main(){
 vec2 uv=(gl_FragCoord.xy-.5*r)/r.y;
 uv+=m*.04; uv.y+=s*.25;
 float T=t*.045;
 vec2 q=vec2(fbm(uv*1.6+T),fbm(uv*1.6-T+4.));
 vec2 w=vec2(fbm(uv*2.2+q*1.8+vec2(1.7,9.2)+T*1.3),fbm(uv*2.2+q*1.8+vec2(8.3,2.8)-T));
 float f=fbm(uv*2.4+w*2.2);
 // stries de glace / eau qui s'enroulent
 float swirl=smoothstep(.45,.95,fbm(uv*3.+w*3.5+T*2.));
 // fissures
 float c=pow(ridge(uv*3.2+q*.6),6.)*.55;
 vec3 deep=vec3(.01,.05,.08), mid=vec3(.03,.3,.46), ice=vec3(.4,.85,.97), glow=vec3(.86,.93,1.);
 vec3 col=mix(deep,mid,smoothstep(.2,.75,f));
 col=mix(col,ice,swirl*.85);
 col+=c*vec3(.55,.9,1.);
 // lumière blanche-rosée au fond de la grotte
 float L=exp(-3.2*length((uv-vec2(.08,.32))*vec2(1.,1.4)));
 col+=L*mix(glow,vec3(1.,.86,.9),.35)*(.38+.4*f);
 // vignette
 col*=1.-.75*smoothstep(.35,1.25,length(uv*vec2(.85,1.)));
 col=mix(col,deep,smoothstep(.2,1.,-uv.y)*.85);
 gl_FragColor=vec4(col,1.);
}`;
    const sh = (type, src) => { const o = gl.createShader(type); gl.shaderSource(o, src); gl.compileShader(o); return o; };
    const prog = gl.createProgram();
    gl.attachShader(prog, sh(gl.VERTEX_SHADER, vs));
    gl.attachShader(prog, sh(gl.FRAGMENT_SHADER, fs));
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) { document.documentElement.classList.add('no-ice'); return; }
    gl.useProgram(prog);
    const buf = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const loc = gl.getAttribLocation(prog, 'p');
    gl.enableVertexAttribArray(loc);
    gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
    const U = (k) => gl.getUniformLocation(prog, k);
    const uR = U('r'), uT = U('t'), uM = U('m'), uS = U('s');

    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    // Rendu en basse résolution puis étiré par le CSS : très économe, et le flou sied à la glace.
    const scale = window.innerWidth < 700 ? 0.35 : 0.5;
    let mx = 0, my = 0, tmx = 0, tmy = 0, scroll = 0;
    addEventListener('pointermove', (e) => { tmx = e.clientX / innerWidth - 0.5; tmy = 0.5 - e.clientY / innerHeight; }, { passive: true });
    addEventListener('scroll', () => { scroll = Math.min(scrollY / (innerHeight * 3), 1); }, { passive: true });

    function resize() {
        const w = Math.max(1, Math.floor(innerWidth * scale)), hh = Math.max(1, Math.floor(innerHeight * scale));
        if (canvas.width !== w || canvas.height !== hh) { canvas.width = w; canvas.height = hh; gl.viewport(0, 0, w, hh); }
        gl.uniform2f(uR, w, hh);
    }
    const t0 = performance.now();
    function frame(now) {
        resize();
        mx += (tmx - mx) * 0.04; my += (tmy - my) * 0.04;
        gl.uniform1f(uT, (now - t0) / 1000 + 20);
        gl.uniform2f(uM, mx, my);
        gl.uniform1f(uS, scroll);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
        canvas.classList.add('on');
        pending = !reduce && !document.hidden;
        if (pending) requestAnimationFrame(frame);
    }
    let pending = true;
    document.addEventListener('visibilitychange', () => { if (!document.hidden && !reduce && !pending) { pending = true; requestAnimationFrame(frame); } });
    requestAnimationFrame(frame);
})();
