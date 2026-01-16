(globalThis.TURBOPACK||(globalThis.TURBOPACK=[])).push(["object"==typeof document?document.currentScript:void 0,97956,e=>{"use strict";let t,r;var n=e.i(38920),o=e.i(24604),i=e.i(51424),l=e.i(77899),s=e.i(13592),a=e.i(76366),c=e.i(62244),d=e.i(85930);let m={uniforms:{tDiffuse:{value:null},h:{value:1/512}},vertexShader:`
      varying vec2 vUv;

      void main() {

        vUv = uv;
        gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

      }
  `,fragmentShader:`
    uniform sampler2D tDiffuse;
    uniform float h;

    varying vec2 vUv;

    void main() {

    	vec4 sum = vec4( 0.0 );

    	sum += texture2D( tDiffuse, vec2( vUv.x - 4.0 * h, vUv.y ) ) * 0.051;
    	sum += texture2D( tDiffuse, vec2( vUv.x - 3.0 * h, vUv.y ) ) * 0.0918;
    	sum += texture2D( tDiffuse, vec2( vUv.x - 2.0 * h, vUv.y ) ) * 0.12245;
    	sum += texture2D( tDiffuse, vec2( vUv.x - 1.0 * h, vUv.y ) ) * 0.1531;
    	sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y ) ) * 0.1633;
    	sum += texture2D( tDiffuse, vec2( vUv.x + 1.0 * h, vUv.y ) ) * 0.1531;
    	sum += texture2D( tDiffuse, vec2( vUv.x + 2.0 * h, vUv.y ) ) * 0.12245;
    	sum += texture2D( tDiffuse, vec2( vUv.x + 3.0 * h, vUv.y ) ) * 0.0918;
    	sum += texture2D( tDiffuse, vec2( vUv.x + 4.0 * h, vUv.y ) ) * 0.051;

    	gl_FragColor = sum;

    }
  `},u={uniforms:{tDiffuse:{value:null},v:{value:1/512}},vertexShader:`
    varying vec2 vUv;

    void main() {

      vUv = uv;
      gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

    }
  `,fragmentShader:`

  uniform sampler2D tDiffuse;
  uniform float v;

  varying vec2 vUv;

  void main() {

    vec4 sum = vec4( 0.0 );

    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y - 4.0 * v ) ) * 0.051;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y - 3.0 * v ) ) * 0.0918;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y - 2.0 * v ) ) * 0.12245;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y - 1.0 * v ) ) * 0.1531;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y ) ) * 0.1633;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y + 1.0 * v ) ) * 0.1531;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y + 2.0 * v ) ) * 0.12245;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y + 3.0 * v ) ) * 0.0918;
    sum += texture2D( tDiffuse, vec2( vUv.x, vUv.y + 4.0 * v ) ) * 0.051;

    gl_FragColor = sum;

  }
  `},f=o.forwardRef(({scale:e=10,frames:t=1/0,opacity:r=1,width:n=1,height:i=1,blur:a=1,near:f=0,far:h=10,resolution:g=512,smooth:y=!0,color:p="#000000",depthWrite:v=!1,renderOrder:x,...w},b)=>{let M,E,S=o.useRef(null),k=(0,s.useThree)(e=>e.scene),D=(0,s.useThree)(e=>e.gl),z=o.useRef(null);n*=Array.isArray(e)?e[0]:e||1,i*=Array.isArray(e)?e[1]:e||1;let[P,T,j,C,R,U,F]=o.useMemo(()=>{let e=new d.WebGLRenderTarget(g,g),t=new d.WebGLRenderTarget(g,g);t.texture.generateMipmaps=e.texture.generateMipmaps=!1;let r=new d.PlaneGeometry(n,i).rotateX(Math.PI/2),o=new d.Mesh(r),l=new d.MeshDepthMaterial;l.depthTest=l.depthWrite=!1,l.onBeforeCompile=e=>{e.uniforms={...e.uniforms,ucolor:{value:new d.Color(p)}},e.fragmentShader=e.fragmentShader.replace("void main() {",`uniform vec3 ucolor;
           void main() {
          `),e.fragmentShader=e.fragmentShader.replace("vec4( vec3( 1.0 - fragCoordZ ), opacity );","vec4( ucolor * fragCoordZ * 2.0, ( 1.0 - fragCoordZ ) * 1.0 );")};let s=new d.ShaderMaterial(m),a=new d.ShaderMaterial(u);return a.depthTest=s.depthTest=!1,[e,r,l,o,s,a,t]},[g,n,i,e,p]),L=e=>{C.visible=!0,C.material=R,R.uniforms.tDiffuse.value=P.texture,R.uniforms.h.value=e/256,D.setRenderTarget(F),D.render(C,z.current),C.material=U,U.uniforms.tDiffuse.value=F.texture,U.uniforms.v.value=e/256,D.setRenderTarget(P),D.render(C,z.current),C.visible=!1},I=0;return(0,l.useFrame)(()=>{z.current&&(t===1/0||I<t)&&(I++,M=k.background,E=k.overrideMaterial,S.current.visible=!1,k.background=null,k.overrideMaterial=j,D.setRenderTarget(P),D.render(k,z.current),L(a),y&&L(.4*a),D.setRenderTarget(null),S.current.visible=!0,k.overrideMaterial=E,k.background=M)}),o.useImperativeHandle(b,()=>S.current,[]),o.createElement("group",(0,c.default)({"rotation-x":Math.PI/2},w,{ref:S}),o.createElement("mesh",{renderOrder:x,geometry:T,scale:[1,-1,1],rotation:[-Math.PI/2,0,0]},o.createElement("meshBasicMaterial",{transparent:!0,map:P.texture,opacity:r,depthWrite:v})),o.createElement("orthographicCamera",{ref:z,args:[-n/2,n/2,i/2,-i/2,f,h]}))});var h=e.i(80604),g=e.i(84551);let y=new d.Vector3,p=new d.Vector3,v=new d.Vector3,x=new d.Vector2;function w(e,t,r){let n=y.setFromMatrixPosition(e.matrixWorld);n.project(t);let o=r.width/2,i=r.height/2;return[n.x*o+o,-(n.y*i)+i]}let b=e=>1e-10>Math.abs(e)?0:e;function M(e,t,r=""){let n="matrix3d(";for(let r=0;16!==r;r++)n+=b(t[r]*e.elements[r])+(15!==r?",":")");return r+n}let E=(t=[1,-1,1,1,1,-1,1,1,1,-1,1,1,1,-1,1,1],e=>M(e,t)),S=(r=e=>[1/e,1/e,1/e,1,-1/e,-1/e,-1/e,-1,1/e,1/e,1/e,1,1,1,1,1],(e,t)=>M(e,r(t),"translate(-50%,-50%)")),k=o.forwardRef(({children:e,eps:t=.001,style:r,className:n,prepend:i,center:a,fullscreen:m,portal:u,distanceFactor:f,sprite:h=!1,transform:M=!1,occlude:k,onOcclude:D,castShadow:z,receiveShadow:P,material:T,geometry:j,zIndexRange:C=[0x1000037,0],calculatePosition:R=w,as:U="div",wrapperClass:F,pointerEvents:L="auto",...I},O)=>{let{gl:A,camera:G,scene:V,size:W,raycaster:$,events:H,viewport:N}=(0,s.useThree)(),[B]=o.useState(()=>document.createElement(U)),Y=o.useRef(null),K=o.useRef(null),X=o.useRef(0),q=o.useRef([0,0]),_=o.useRef(null),Z=o.useRef(null),Q=(null==u?void 0:u.current)||H.connected||A.domElement.parentNode,J=o.useRef(null),ee=o.useRef(!1),et=o.useMemo(()=>{var e;return k&&"blending"!==k||Array.isArray(k)&&k.length&&(e=k[0])&&"object"==typeof e&&"current"in e},[k]);o.useLayoutEffect(()=>{let e=A.domElement;k&&"blending"===k?(e.style.zIndex=`${Math.floor(C[0]/2)}`,e.style.position="absolute",e.style.pointerEvents="none"):(e.style.zIndex=null,e.style.position=null,e.style.pointerEvents=null)},[k]),o.useLayoutEffect(()=>{if(K.current){let e=Y.current=g.createRoot(B);if(V.updateMatrixWorld(),M)B.style.cssText="position:absolute;top:0;left:0;pointer-events:none;overflow:hidden;";else{let e=R(K.current,G,W);B.style.cssText=`position:absolute;top:0;left:0;transform:translate3d(${e[0]}px,${e[1]}px,0);transform-origin:0 0;`}return Q&&(i?Q.prepend(B):Q.appendChild(B)),()=>{Q&&Q.removeChild(B),e.unmount()}}},[Q,M]),o.useLayoutEffect(()=>{F&&(B.className=F)},[F]);let er=o.useMemo(()=>M?{position:"absolute",top:0,left:0,width:W.width,height:W.height,transformStyle:"preserve-3d",pointerEvents:"none"}:{position:"absolute",transform:a?"translate3d(-50%,-50%,0)":"none",...m&&{top:-W.height/2,left:-W.width/2,width:W.width,height:W.height},...r},[r,a,m,W,M]),en=o.useMemo(()=>({position:"absolute",pointerEvents:L}),[L]);o.useLayoutEffect(()=>{var t,i;ee.current=!1,M?null==(t=Y.current)||t.render(o.createElement("div",{ref:_,style:er},o.createElement("div",{ref:Z,style:en},o.createElement("div",{ref:O,className:n,style:r,children:e})))):null==(i=Y.current)||i.render(o.createElement("div",{ref:O,style:er,className:n,children:e}))});let eo=o.useRef(!0);(0,l.useFrame)(e=>{if(K.current){G.updateMatrixWorld(),K.current.updateWorldMatrix(!0,!1);let e=M?q.current:R(K.current,G,W);if(M||Math.abs(X.current-G.zoom)>t||Math.abs(q.current[0]-e[0])>t||Math.abs(q.current[1]-e[1])>t){var r;let t,n,o,i,l=(r=K.current,t=y.setFromMatrixPosition(r.matrixWorld),n=p.setFromMatrixPosition(G.matrixWorld),o=t.sub(n),i=G.getWorldDirection(v),o.angleTo(i)>Math.PI/2),s=!1;et&&(Array.isArray(k)?s=k.map(e=>e.current):"blending"!==k&&(s=[V]));let a=eo.current;s?eo.current=function(e,t,r,n){let o=y.setFromMatrixPosition(e.matrixWorld),i=o.clone();i.project(t),x.set(i.x,i.y),r.setFromCamera(x,t);let l=r.intersectObjects(n,!0);if(l.length){let e=l[0].distance;return o.distanceTo(r.ray.origin)<e}return!0}(K.current,G,$,s)&&!l:eo.current=!l,a!==eo.current&&(D?D(!eo.current):B.style.display=eo.current?"block":"none");let c=Math.floor(C[0]/2),m=k?et?[C[0],c]:[c-1,0]:C;if(B.style.zIndex=`${function(e,t,r){if(t instanceof d.PerspectiveCamera||t instanceof d.OrthographicCamera){let n=y.setFromMatrixPosition(e.matrixWorld),o=p.setFromMatrixPosition(t.matrixWorld),i=n.distanceTo(o),l=(r[1]-r[0])/(t.far-t.near),s=r[1]-l*t.far;return Math.round(l*i+s)}}(K.current,G,m)}`,M){let[e,t]=[W.width/2,W.height/2],r=G.projectionMatrix.elements[5]*t,{isOrthographicCamera:n,top:o,left:i,bottom:l,right:s}=G,a=E(G.matrixWorldInverse),c=n?`scale(${r})translate(${b(-(s+i)/2)}px,${b((o+l)/2)}px)`:`translateZ(${r}px)`,d=K.current.matrixWorld;h&&((d=G.matrixWorldInverse.clone().transpose().copyPosition(d).scale(K.current.scale)).elements[3]=d.elements[7]=d.elements[11]=0,d.elements[15]=1),B.style.width=W.width+"px",B.style.height=W.height+"px",B.style.perspective=n?"":`${r}px`,_.current&&Z.current&&(_.current.style.transform=`${c}${a}translate(${e}px,${t}px)`,Z.current.style.transform=S(d,1/((f||10)/400)))}else{let t=void 0===f?1:function(e,t){if(t instanceof d.OrthographicCamera)return t.zoom;if(!(t instanceof d.PerspectiveCamera))return 1;{let r=y.setFromMatrixPosition(e.matrixWorld),n=p.setFromMatrixPosition(t.matrixWorld);return 1/(2*Math.tan(t.fov*Math.PI/180/2)*r.distanceTo(n))}}(K.current,G)*f;B.style.transform=`translate3d(${e[0]}px,${e[1]}px,0) scale(${t})`}q.current=e,X.current=G.zoom}}if(!et&&J.current&&!ee.current)if(M){if(_.current){let e=_.current.children[0];if(null!=e&&e.clientWidth&&null!=e&&e.clientHeight){let{isOrthographicCamera:t}=G;if(t||j)I.scale&&(Array.isArray(I.scale)?I.scale instanceof d.Vector3?J.current.scale.copy(I.scale.clone().divideScalar(1)):J.current.scale.set(1/I.scale[0],1/I.scale[1],1/I.scale[2]):J.current.scale.setScalar(1/I.scale));else{let t=(f||10)/400,r=e.clientWidth*t,n=e.clientHeight*t;J.current.scale.set(r,n,1)}ee.current=!0}}}else{let t=B.children[0];if(null!=t&&t.clientWidth&&null!=t&&t.clientHeight){let e=1/N.factor,r=t.clientWidth*e,n=t.clientHeight*e;J.current.scale.set(r,n,1),ee.current=!0}J.current.lookAt(e.camera.position)}});let ei=o.useMemo(()=>({vertexShader:M?void 0:`
          /*
            This shader is from the THREE's SpriteMaterial.
            We need to turn the backing plane into a Sprite
            (make it always face the camera) if "transfrom"
            is false.
          */
          #include <common>

          void main() {
            vec2 center = vec2(0., 1.);
            float rotation = 0.0;

            // This is somewhat arbitrary, but it seems to work well
            // Need to figure out how to derive this dynamically if it even matters
            float size = 0.03;

            vec4 mvPosition = modelViewMatrix * vec4( 0.0, 0.0, 0.0, 1.0 );
            vec2 scale;
            scale.x = length( vec3( modelMatrix[ 0 ].x, modelMatrix[ 0 ].y, modelMatrix[ 0 ].z ) );
            scale.y = length( vec3( modelMatrix[ 1 ].x, modelMatrix[ 1 ].y, modelMatrix[ 1 ].z ) );

            bool isPerspective = isPerspectiveMatrix( projectionMatrix );
            if ( isPerspective ) scale *= - mvPosition.z;

            vec2 alignedPosition = ( position.xy - ( center - vec2( 0.5 ) ) ) * scale * size;
            vec2 rotatedPosition;
            rotatedPosition.x = cos( rotation ) * alignedPosition.x - sin( rotation ) * alignedPosition.y;
            rotatedPosition.y = sin( rotation ) * alignedPosition.x + cos( rotation ) * alignedPosition.y;
            mvPosition.xy += rotatedPosition;

            gl_Position = projectionMatrix * mvPosition;
          }
      `,fragmentShader:`
        void main() {
          gl_FragColor = vec4(0.0, 0.0, 0.0, 0.0);
        }
      `}),[M]);return o.createElement("group",(0,c.default)({},I,{ref:K}),k&&!et&&o.createElement("mesh",{castShadow:z,receiveShadow:P,ref:J},j||o.createElement("planeGeometry",null),T||o.createElement("shaderMaterial",{side:d.DoubleSide,vertexShader:ei.vertexShader,fragmentShader:ei.fragmentShader})))});var D=e.i(46981),z=e.i(86389);e.i(83938);var P=e.i(57395),T=e.i(86892),j=e.i(48115),C=e.i(3496),R=e.i(2664);function U(e,t){if(0===e.length)return{position:new d.Vector3(0,10,0),rotation:new d.Vector3(0,0,0),intensity:1,color:"#ffffff",range:10,decay:2,angle:60,penumbra:0};if(1===e.length){let t=e[0].position||{x:0,y:10,z:0},r=e[0].rotation||{x:0,y:0,z:0};return{position:new d.Vector3(t.x,t.y,t.z),rotation:new d.Vector3(r.x,r.y,r.z),intensity:e[0].intensity,color:e[0].color,range:e[0].range??10,decay:e[0].decay??2,angle:e[0].angle??60,penumbra:e[0].penumbra??0}}let r=0;for(let n=0;n<e.length;n++)e[n].scrollPosition<=t&&(r=n);let n=Math.min(r+1,e.length-1),o=e[r],i=e[n];if(r===n){let e=o.position||{x:0,y:10,z:0},t=o.rotation||{x:0,y:0,z:0};return{position:new d.Vector3(e.x,e.y,e.z),rotation:new d.Vector3(t.x,t.y,t.z),intensity:o.intensity,color:o.color,range:o.range??10,decay:o.decay??2,angle:o.angle??60,penumbra:o.penumbra??0}}let l=(t-o.scrollPosition)/(i.scrollPosition-o.scrollPosition),s=l*l*(3-2*l),a=o.position||{x:0,y:10,z:0},c=i.position||{x:0,y:10,z:0},m=o.rotation||{x:0,y:0,z:0},u=i.rotation||{x:0,y:0,z:0};return{position:new d.Vector3(a.x+(c.x-a.x)*s,a.y+(c.y-a.y)*s,a.z+(c.z-a.z)*s),rotation:new d.Vector3(m.x+(u.x-m.x)*s,m.y+(u.y-m.y)*s,m.z+(u.z-m.z)*s),intensity:o.intensity+(i.intensity-o.intensity)*s,color:o.color,range:(o.range??10)+((i.range??10)-(o.range??10))*s,decay:(o.decay??2)+((i.decay??2)-(o.decay??2))*s,angle:(o.angle??60)+((i.angle??60)-(o.angle??60))*s,penumbra:(o.penumbra??0)+((i.penumbra??0)-(o.penumbra??0))*s}}function F({enabled:e}){let{camera:t,gl:r}=(0,s.useThree)(),n=(0,o.useRef)(.5),i=(0,o.useRef)(.002),a=(0,o.useRef)({forward:!1,backward:!1,left:!1,right:!1,up:!1,down:!1}),c=(0,o.useRef)({rightButton:!1,lastX:0,lastY:0});return(0,o.useEffect)(()=>{if(!e)return;let n=e=>{switch(e.key.toLowerCase()){case"w":case"arrowup":a.current.forward=!0;break;case"s":case"arrowdown":a.current.backward=!0;break;case"a":case"arrowleft":a.current.left=!0;break;case"d":case"arrowright":a.current.right=!0;break;case"e":case" ":a.current.up=!0;break;case"q":case"shift":a.current.down=!0}},o=e=>{switch(e.key.toLowerCase()){case"w":case"arrowup":a.current.forward=!1;break;case"s":case"arrowdown":a.current.backward=!1;break;case"a":case"arrowleft":a.current.left=!1;break;case"d":case"arrowright":a.current.right=!1;break;case"e":case" ":a.current.up=!1;break;case"q":case"shift":a.current.down=!1}},l=e=>{2===e.button&&(c.current.rightButton=!0,c.current.lastX=e.clientX,c.current.lastY=e.clientY,r.domElement.style.cursor="grabbing")},s=e=>{2===e.button&&(c.current.rightButton=!1,r.domElement.style.cursor="default")},m=e=>{if(!c.current.rightButton)return;let r=e.clientX-c.current.lastX,n=e.clientY-c.current.lastY;c.current.lastX=e.clientX,c.current.lastY=e.clientY;let o=new d.Euler(0,0,0,"YXZ");o.setFromQuaternion(t.quaternion),o.y-=r*i.current,o.x-=n*i.current,o.x=Math.max(-Math.PI/2,Math.min(Math.PI/2,o.x)),t.quaternion.setFromEuler(o)},u=e=>{e.preventDefault()};return window.addEventListener("keydown",n),window.addEventListener("keyup",o),r.domElement.addEventListener("mousedown",l),r.domElement.addEventListener("mouseup",s),r.domElement.addEventListener("mousemove",m),r.domElement.addEventListener("contextmenu",u),()=>{window.removeEventListener("keydown",n),window.removeEventListener("keyup",o),r.domElement.removeEventListener("mousedown",l),r.domElement.removeEventListener("mouseup",s),r.domElement.removeEventListener("mousemove",m),r.domElement.removeEventListener("contextmenu",u)}},[e,t,r]),(0,l.useFrame)(()=>{if(!e)return;let r=new d.Vector3,o=new d.Vector3,i=new d.Vector3(0,1,0);t.getWorldDirection(r),o.crossVectors(r,i).normalize();let l=new d.Vector3;a.current.forward&&l.add(r.multiplyScalar(n.current)),a.current.backward&&l.add(r.multiplyScalar(-n.current)),a.current.left&&l.add(o.multiplyScalar(-n.current)),a.current.right&&l.add(o.multiplyScalar(n.current)),a.current.up&&(l.y+=n.current),a.current.down&&(l.y-=n.current),t.position.add(l)}),null}function L({scrollProgress:e,animationConfig:t,freeCameraMode:r}){let{camera:n}=(0,s.useThree)(),i=(0,o.useRef)(new d.Vector3(0,8,55)),a=(0,o.useRef)(new d.Vector3(0,0,0)),c=(0,o.useRef)(!1);return(0,l.useFrame)(()=>{if(c.current&&!r){i.current.copy(n.position);let e=new d.Vector3;n.getWorldDirection(e),a.current.copy(n.position).add(e.multiplyScalar(10))}if(c.current=r,r||!t.camera?.keyframes||0===t.camera.keyframes.length)return;let o=function(e,t){if(0===e.length)return{position:new d.Vector3(0,5,50),lookAt:new d.Vector3(0,0,0),fov:28};if(1===e.length){let t=e[0],r=t.position||{x:0,y:5,z:50},n=t.lookAt||{x:0,y:0,z:0};return{position:new d.Vector3(r.x,r.y,r.z),lookAt:new d.Vector3(n.x,n.y,n.z),fov:t.fov}}let r=0;for(let n=0;n<e.length;n++)e[n].scrollPosition<=t&&(r=n);let n=Math.min(r+1,e.length-1),o=e[r],i=e[n];if(r===n){let e=o.position||{x:0,y:5,z:50},t=o.lookAt||{x:0,y:0,z:0};return{position:new d.Vector3(e.x,e.y,e.z),lookAt:new d.Vector3(t.x,t.y,t.z),fov:o.fov}}let l=(t-o.scrollPosition)/(i.scrollPosition-o.scrollPosition),s=l*l*(3-2*l),a=o.position||{x:0,y:5,z:50},c=i.position||{x:0,y:5,z:50},m=o.lookAt||{x:0,y:0,z:0},u=i.lookAt||{x:0,y:0,z:0};return{position:new d.Vector3(a.x+(c.x-a.x)*s,a.y+(c.y-a.y)*s,a.z+(c.z-a.z)*s),lookAt:new d.Vector3(m.x+(u.x-m.x)*s,m.y+(u.y-m.y)*s,m.z+(u.z-m.z)*s),fov:o.fov+(i.fov-o.fov)*s}}(t.camera.keyframes,e),l=t.camera.damping;i.current.lerp(o.position,l),a.current.lerp(o.lookAt,l),n.position.copy(i.current),n.lookAt(a.current),n instanceof d.PerspectiveCamera&&(n.fov=d.MathUtils.lerp(n.fov,o.fov,l),n.updateProjectionMatrix())}),null}function I({light:e,scrollProgress:t,lightGizmoMode:r,lightGizmoType:i,onLightGizmoChange:l,onLightRotationChange:s}){let a=(0,o.useRef)(null),c=(0,o.useRef)(null),m=(0,o.useRef)(null),{position:u,rotation:f,color:g,range:y,intensity:p}=e?.keyframes&&e.keyframes.length>0?U(e.keyframes,t):{position:{x:0,y:0,z:0},rotation:{x:0,y:0,z:0},color:"#ffffff",range:10,intensity:1},v=Math.max(1,.15*y),x=Math.max(2,.4*y);if((0,o.useEffect)(()=>{c.current&&(c.current.geometry.dispose(),c.current.geometry=new d.SphereGeometry(.5,16,16)),m.current&&(m.current.geometry.dispose(),m.current.geometry=new d.ConeGeometry(v,x,16))},[.5,v,x]),"ambient"===e.type||!e?.keyframes||0===e.keyframes.length)return null;let w=r===e.id,b={x:d.MathUtils.degToRad(f.x),y:d.MathUtils.degToRad(f.y),z:d.MathUtils.degToRad(f.z)};return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsxs)("group",{ref:a,position:[u.x,u.y,u.z],rotation:[b.x,b.y,b.z],children:[(0,n.jsxs)("mesh",{ref:c,children:[(0,n.jsx)("sphereGeometry",{args:[.5,16,16]}),(0,n.jsx)("meshBasicMaterial",{color:w?"#00ff00":g,transparent:!0,opacity:.9,depthTest:!1})]}),"directional"===e.type&&(0,n.jsxs)(n.Fragment,{children:[(0,n.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],children:[(0,n.jsx)("cylinderGeometry",{args:[.1,.1,y,8]}),(0,n.jsx)("meshBasicMaterial",{color:g,transparent:!0,opacity:.8,depthTest:!1})]}),(0,n.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],position:[0,-(.5*y),0],children:[(0,n.jsx)("coneGeometry",{args:[.5,1.5,8]}),(0,n.jsx)("meshBasicMaterial",{color:g,transparent:!0,opacity:.9,depthTest:!1})]})]}),"point"===e.type&&(0,n.jsxs)("mesh",{children:[(0,n.jsx)("sphereGeometry",{args:[.5*y,16,16]}),(0,n.jsx)("meshBasicMaterial",{color:g,wireframe:!0,transparent:!0,opacity:.5,depthTest:!1})]}),"spot"===e.type&&(0,n.jsxs)(n.Fragment,{children:[(0,n.jsxs)("mesh",{ref:m,rotation:[-Math.PI/2,0,0],children:[(0,n.jsx)("coneGeometry",{args:[v,x,16]}),(0,n.jsx)("meshBasicMaterial",{color:g,wireframe:!0,transparent:!0,opacity:.6,depthTest:!1})]}),(0,n.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],children:[(0,n.jsx)("cylinderGeometry",{args:[.05,.05,x,8]}),(0,n.jsx)("meshBasicMaterial",{color:g,transparent:!0,opacity:.9,depthTest:!1})]})]}),(0,n.jsx)(k,{position:[0,1.5,0],center:!0,distanceFactor:10,children:(0,n.jsxs)("div",{style:{background:w?"rgba(0, 255, 0, 0.95)":"rgba(0, 0, 0, 0.85)",color:"white",padding:"6px 12px",borderRadius:"8px",fontSize:"12px",fontWeight:"bold",whiteSpace:"nowrap",pointerEvents:"none",boxShadow:"0 2px 8px rgba(0, 0, 0, 0.3)",border:w?"2px solid #00ff00":"none"},children:[e.name,w&&` - ${"translate"===i?"Déplacement":"Rotation"}`]})})]}),w&&a.current&&(0,n.jsx)(h.TransformControls,{object:a.current,mode:i,size:1.2,enabled:w,onObjectChange:t=>{a.current&&("translate"===i&&l?l(e.id,{x:a.current.position.x,y:a.current.position.y,z:a.current.position.z}):"rotate"===i&&s&&s(e.id,{x:d.MathUtils.radToDeg(a.current.rotation.x),y:d.MathUtils.radToDeg(a.current.rotation.y),z:d.MathUtils.radToDeg(a.current.rotation.z)}))}})]})}function O({count:e=80}){let t=(0,o.useRef)(null),r=(0,o.useRef)([]);return(0,o.useEffect)(()=>{r.current=Array.from({length:e},()=>({position:new d.Vector3((Math.random()-.5)*100,(Math.random()-.5)*50,(Math.random()-.5)*100),speed:.002+.005*Math.random(),offset:Math.random()*Math.PI*2}))},[e]),(0,l.useFrame)(e=>{if(!t.current)return;let n=new d.Object3D;r.current.forEach((r,o)=>{r.position.y+=.005*Math.sin(.5*e.clock.elapsedTime+r.offset),n.position.copy(r.position),n.updateMatrix(),t.current.setMatrixAt(o,n.matrix)}),t.current.instanceMatrix.needsUpdate=!0}),(0,n.jsxs)("instancedMesh",{ref:t,args:[void 0,void 0,e],children:[(0,n.jsx)("sphereGeometry",{args:[.05,8,8]}),(0,n.jsx)("meshStandardMaterial",{color:"#d1d1d6",transparent:!0,opacity:.6})]})}function A({scrollProgress:e}){let t=e<.3?.8-1.5*e:Math.max(.2,.35-(e-.3)*.3);return(0,n.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],position:[0,-10,0],children:[(0,n.jsx)("planeGeometry",{args:[300,300]}),(0,n.jsx)("meshStandardMaterial",{color:"#f5f5f7",transparent:!0,opacity:t,metalness:.05,roughness:.95})]})}function G({scrollProgress:e,animationConfig:t,grabMode:r,onPositionChange:o,gizmoMode:i,gizmoType:l,onGizmoChange:s,lightGizmoMode:c,lightGizmoType:m,onLightGizmoChange:u,onLightRotationChange:h,freeCameraMode:g,showLightGizmos:y,selectedProductKeyframeIndex:p}){return(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(F,{enabled:g}),(0,n.jsx)(L,{scrollProgress:e,animationConfig:t,freeCameraMode:g}),t.lights.map(t=>{if(!t.visible)return null;let{position:r,rotation:o,intensity:i,color:l,range:s,decay:a,angle:c,penumbra:m}=U(t.keyframes,e),u={x:d.MathUtils.degToRad(o.x),y:d.MathUtils.degToRad(o.y),z:d.MathUtils.degToRad(o.z)};switch(t.type){case"ambient":return(0,n.jsx)("ambientLight",{intensity:i,color:l},t.id);case"directional":return(0,n.jsx)("directionalLight",{position:[r.x,r.y,r.z],intensity:i,color:l,castShadow:!0,"target-position":[r.x+Math.sin(u.y)*Math.cos(u.x),r.y-Math.sin(u.x),r.z+Math.cos(u.y)*Math.cos(u.x)]},t.id);case"point":return(0,n.jsx)("pointLight",{position:[r.x,r.y,r.z],intensity:i,color:l,distance:s,decay:a},t.id);case"spot":return(0,n.jsx)("spotLight",{position:[r.x,r.y,r.z],intensity:i,color:l,angle:d.MathUtils.degToRad(c),penumbra:m,distance:s,decay:a,"target-position":[r.x+Math.sin(u.y)*Math.cos(u.x),r.y-Math.sin(u.x),r.z+Math.cos(u.y)*Math.cos(u.x)]},t.id);default:return null}}),y&&t.lights.map(t=>(0,n.jsx)(I,{light:t,scrollProgress:e,lightGizmoMode:c,lightGizmoType:m,onLightGizmoChange:u,onLightRotationChange:h},`helper-${t.id}`)),(0,n.jsx)(D.DynamicProductsScene,{scrollProgress:e,animationConfig:t,gizmoMode:i,gizmoType:l,onGizmoChange:s,selectedKeyframeIndex:p}),(t.settings?.showGround??!1)&&(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)(A,{scrollProgress:e}),(0,n.jsx)(f,{position:[0,-10,0],opacity:.3,scale:100,blur:2.5,far:25,color:"#000000"})]}),(0,n.jsx)(O,{count:50}),(t.settings?.useEnvironmentLighting??!1)&&(0,n.jsx)(a.Environment,{preset:"studio"}),!t.settings?.useEnvironmentLighting&&(0,n.jsxs)(n.Fragment,{children:[(0,n.jsx)("hemisphereLight",{args:["#ffffff","#444444",1.5],position:[0,1,0]}),(0,n.jsx)("directionalLight",{position:[-10,10,10],intensity:3,color:"#ffffff"}),(0,n.jsx)("directionalLight",{position:[10,8,8],intensity:2,color:"#ffffff"}),(0,n.jsx)("directionalLight",{position:[0,5,-15],intensity:1.5,color:"#ffffff"})]})]})}function V(){let e=(0,o.useRef)(null),[t,r]=(0,o.useState)(0),[l,s]=(0,o.useState)(()=>{let e={...z.defaultConfig};return e.lights=e.lights.map(e=>e.keyframes&&0!==e.keyframes.length?e:{...e,keyframes:[{id:`lkf-${Date.now()}-${Math.random()}`,scrollPosition:0,position:{x:0,y:10,z:0},intensity:1,color:"#ffffff"}]}),e.htmlElements&&(e.htmlElements=e.htmlElements.map(e=>({...e,inFrontOf3D:void 0!==e.inFrontOf3D&&e.inFrontOf3D}))),e}),[a,c]=(0,o.useState)(0),[d,m]=(0,o.useState)(!1),[u,f]=(0,o.useState)(null),[h,g]=(0,o.useState)(null),[y,p]=(0,o.useState)("translate"),[v,x]=(0,o.useState)(null),[w,b]=(0,o.useState)("translate"),[M,E]=(0,o.useState)(!1),[S,k]=(0,o.useState)(!0),[D,U]=(0,o.useState)({}),[F,L]=(0,o.useState)(!1),[I,O]=(0,o.useState)(null),[A,V]=(0,o.useState)(null),[W,$]=(0,o.useState)(!1),[H,N]=(0,o.useState)({}),B=(0,o.useRef)(0),[Y,K]=(0,o.useState)(null),[X,q]=(0,o.useState)(null),_=(0,o.useRef)(null),Z=(0,o.useRef)(null),{elements:Q,rescan:J}=(0,P.useDOMScanner)({iframeRef:_,continuous:F}),[ee,et]=(0,o.useState)(null),[er,en]=(0,o.useState)(null);(0,o.useEffect)(()=>{if(!_.current&&!Z.current||!Y&&!ee)return;let e=e=>{if(!e)return;let r=e.contentDocument||e.contentWindow?.document;if(!r||!r.documentElement)return;let n=t*(r.documentElement.scrollHeight-e.clientHeight);r.documentElement.scrollTop=n,r.body.scrollTop=n};return e(_.current),e(Z.current),()=>{}},[t,Y,ee]),(0,o.useEffect)(()=>{if(!_.current&&!Z.current)return;let e={type:"UPDATE_VISIBILITY",config:l.htmlElements||[]};console.log("[ScrollExperience] Sending postMessage to iframes:",e),console.log("[ScrollExperience] htmlElements:",l.htmlElements),_.current?.contentWindow&&(console.log("[ScrollExperience] Sending to iframe BEHIND"),_.current.contentWindow.postMessage(e,"*")),Z.current?.contentWindow&&(console.log("[ScrollExperience] Sending to iframe FRONT"),Z.current.contentWindow.postMessage(e,"*"))},[l.htmlElements]),(0,o.useEffect)(()=>{let e=l.settings?.backgroundPageUrl;if(!e){K(null),et(null),en(null),q(null);return}console.log("[Simotion] Loading URL:",e);let t=e.startsWith("http://")||e.startsWith("https://");console.log("[Simotion] Fetching HTML:",t?"via proxy":"directly"),K(null),q(null),(async()=>{try{let r=t?`/api/simotion/proxy-html?url=${encodeURIComponent(e)}`:e;console.log("[Simotion] Fetching from:",r);let n=await fetch(r);if(!n.ok)throw Error(`HTTP ${n.status}`);let o=await n.text();console.log("[Simotion] HTML loaded, length:",o.length);let i=new DOMParser().parseFromString(o,"text/html"),l=(t?new URL(e):new URL(e,window.location.origin)).origin;i.querySelectorAll("img[src], script[src], link[href], a[href]").forEach(e=>{let t=e.hasAttribute("src")?"src":"href",r=e.getAttribute(t);if(r&&!r.startsWith("http")&&!r.startsWith("data:")&&!r.startsWith("#")){let n=r.startsWith("/")?l+r:l+"/"+r;e.setAttribute(t,n)}});let s="";i.querySelectorAll("style").forEach(e=>{s+=e.innerHTML+"\n"}),s=s.replace(/url\(['"]?(?!data:|http)([^'")]+)['"]?\)/g,(e,t)=>{let r=t.startsWith("/")?l+t:l+"/"+t;return`url('${r}')`}),et(i.body.innerHTML),en(s)}catch(e){console.error("[Simotion] Fetch failed:",e),q(e instanceof Error?e.message:"Erreur de chargement")}})();let r=()=>{if(console.log("[Simotion] Iframe loaded, rescanning DOM..."),_.current)try{let e=_.current.contentDocument||_.current.contentWindow?.document;if(e){let t=e.createElement("style");t.textContent=`
              html, body {
                scrollbar-width: none !important; /* Firefox */
                -ms-overflow-style: none !important; /* IE/Edge */
              }
              html::-webkit-scrollbar,
              body::-webkit-scrollbar,
              *::-webkit-scrollbar {
                display: none !important;
              }
            `,e.head.appendChild(t)}}catch(e){console.warn("[Simotion] Could not inject scrollbar styles:",e)}setTimeout(()=>{J()},500)};if(_.current)return _.current.addEventListener("load",r),()=>{_.current?.removeEventListener("load",r)}},[l.settings?.backgroundPageUrl,J]),(0,o.useEffect)(()=>{if(!ee)return;console.log("[Simotion] srcDoc content injected, waiting for iframe to be ready...");let e=[];return[100,300,600,1e3,2e3].forEach(t=>{let r=setTimeout(()=>{_.current?.contentDocument?.body&&(console.log("[Simotion] Rescanning srcDoc iframe after",t,"ms"),J())},t);e.push(r)}),()=>{e.forEach(e=>clearTimeout(e))}},[ee,J]),(0,o.useEffect)(()=>{(async()=>{if(!(Object.keys(l.products).length>0))try{let e=(l.settings.modelsPath||"/models").replace(/^\/editeur/,""),t=await fetch(`/api/scan-models?path=${encodeURIComponent(e)}`);if(!t.ok)return void console.error("Failed to scan models:",t.status);let r=await t.json();console.log(`[ScrollExperience] Auto-loaded ${r.length} models`);let n={};r.forEach((e,t)=>{let o=`product-${e.id}`,i=(t-(r.length-1)/2)*8;n[o]={name:e.name,modelUrl:e.url,visible:!0,doubleSided:!0,keyframes:[{id:`${o}-kf-1`,scrollPosition:0,position:{x:i,y:0,z:0},rotation:{x:0,y:0,z:0},scale:1,opacity:1}]}}),s(e=>({...e,products:n,settings:{...e.settings,availableModels:r}}))}catch(e){console.error("[ScrollExperience] Error auto-loading models:",e)}})()},[]),(0,o.useEffect)(()=>{let t=()=>{!e.current||d||r(Math.min(Math.max(window.scrollY/(e.current.scrollHeight-window.innerHeight),0),1))};return window.addEventListener("scroll",t,{passive:!0}),()=>window.removeEventListener("scroll",t)},[d]),(0,o.useEffect)(()=>{let e=()=>{m(!1)};return window.addEventListener("wheel",e,{passive:!0}),()=>window.removeEventListener("wheel",e)},[]),(0,o.useEffect)(()=>{if(!h)return;let e=D[h];if(null!=e){let t=l.products[h];if(t?.keyframes?.[e]){let n=t.keyframes[e].scrollPosition;r(n),c(n),m(!0)}}},[h,y,D,l.products]),(0,o.useEffect)(()=>{if(!I)return;let e=l.htmlElements.find(e=>e.selector===I.selector);if(!e)return;let t=H[e.id];if(!t)return;let n=e.keyframes.find(e=>e.id===t);n&&(console.log("[Timeline Sync] Syncing scroll to HTML keyframe:",n.scrollPosition),r(n.scrollPosition),c(n.scrollPosition),m(!0))},[I,H,l.htmlElements]);let eo=(0,o.useCallback)((e,r)=>{s(n=>{if(!n.products[e]?.keyframes)return n;let o=[...n.products[e].keyframes],i=D[e];if(null==i){i=0;for(let e=0;e<o.length;e++)o[e].scrollPosition<=t&&(i=e)}return i<0||i>=o.length?n:(o[i]={...o[i],position:r},{...n,products:{...n.products,[e]:{...n.products[e],keyframes:o}}})})},[t,D]),ei=(0,o.useCallback)((e,r,n)=>{s(o=>{let i=o.products[e];if(!i)return o;let l=[...i.keyframes],s=D[e];if(null==s){s=0;for(let e=0;e<l.length;e++)l[e].scrollPosition<=t&&(s=e)}return s<0||s>=l.length?(console.warn(`[Gizmo] Invalid keyframe index: ${s}`),o):("position"===r?l[s]={...l[s],position:n}:l[s]={...l[s],rotation:n},{...o,products:{...o.products,[e]:{...i,keyframes:l}}})})},[t,D]),el=(0,o.useCallback)((e,r)=>{s(n=>{let o=n.lights.map(n=>{if(n.id!==e)return n;let o=[...n.keyframes],i=0;for(let e=0;e<o.length;e++)o[e].scrollPosition<=t&&(i=e);return o[i]={...o[i],position:r},{...n,keyframes:o}});return{...n,lights:o}})},[t]),es=(0,o.useCallback)((e,r)=>{s(n=>{let o=n.lights.map(n=>{if(n.id!==e)return n;let o=[...n.keyframes],i=0;for(let e=0;e<o.length;e++)o[e].scrollPosition<=t&&(i=e);return o[i]={...o[i],rotation:r},{...n,keyframes:o}});return{...n,lights:o}})},[t]),ea=I?l.htmlElements.find(e=>e.selector===I.selector):null,ec=ea&&H[ea.id]?ea.keyframes.find(e=>e.id===H[ea.id]):null;function ed(e){if(!ee)return"";let t=`
      <script>
        // Store config globally so it can be updated via postMessage
        // IMPORTANT: Start with empty array, real config will be sent via postMessage
        window.simotionConfig = [];
        window.simotionMode = '${e?"front":"behind"}';

        function applyVisibility() {
          const config = window.simotionConfig;
          const isFront = window.simotionMode === 'front';

          console.log('[Simotion Debug] applyVisibility called');
          console.log('[Simotion Debug] Mode:', isFront ? 'FRONT' : 'BEHIND');
          console.log('[Simotion Debug] Config:', config);

          if (isFront) {
            // IFRAME FRONT: Hide everything, show ONLY inFrontOf3D elements
            console.log('[Simotion Debug] IFRAME FRONT - Hiding everything first');

            // First, hide everything including body
            document.body.style.visibility = 'hidden';
            let hiddenCount = 0;
            document.querySelectorAll('body *').forEach(el => {
              el.style.visibility = 'hidden';
              hiddenCount++;
            });
            console.log('[Simotion Debug] Hidden', hiddenCount, 'elements');

            // Then show ONLY the target elements (no need to show parents!)
            let shownCount = 0;
            config.forEach(el => {
              console.log('[Simotion Debug] Checking element:', el.selector, 'inFrontOf3D:', el.inFrontOf3D);
              const element = document.querySelector(el.selector);
              if (element && el.inFrontOf3D) {
                console.log('[Simotion Debug] Found element to show:', el.selector, element);
                // Show the element itself
                element.style.visibility = 'visible';
                shownCount++;

                // Show all its children (if any)
                const children = element.querySelectorAll('*');
                console.log('[Simotion Debug] Showing', children.length, 'children of', el.selector);
                children.forEach(child => {
                  child.style.visibility = 'visible';
                });

                // DO NOT show parents - visibility:visible on child works even if parent is hidden!
              } else if (element) {
                console.log('[Simotion Debug] Element found but inFrontOf3D=false:', el.selector);
              } else {
                console.log('[Simotion Debug] Element NOT found:', el.selector);
              }
            });
            console.log('[Simotion Debug] Shown', shownCount, 'elements in FRONT iframe');
          } else {
            // IFRAME BEHIND: Show everything by default, hide only inFrontOf3D elements
            // Reset all elements first
            document.body.style.visibility = 'visible';
            document.querySelectorAll('*').forEach(el => {
              if (el.style.visibility === 'hidden') {
                el.style.visibility = 'visible';
              }
            });

            // Then hide only inFrontOf3D elements
            config.forEach(el => {
              const element = document.querySelector(el.selector);
              if (element && el.inFrontOf3D) {
                element.style.visibility = 'hidden';
              }
            });
          }
        }

        // Listen for config updates via postMessage (MUST be registered immediately, not in DOMContentLoaded!)
        console.log('[Simotion Debug] Script loaded - registering message listener');
        window.addEventListener('message', (event) => {
          console.log('[Simotion Debug] Received message:', event.data);
          if (event.data.type === 'UPDATE_VISIBILITY' && event.data.config) {
            console.log('[Simotion Debug] Updating config via postMessage');
            window.simotionConfig = event.data.config;
            applyVisibility();
          }
        });

        // Apply on load
        window.addEventListener('DOMContentLoaded', () => {
          console.log('[Simotion Debug] DOMContentLoaded - Initial applyVisibility');
          applyVisibility();
        });
      </script>
    `;return`
      <!DOCTYPE html>
      <html>
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <base href="${l.settings?.backgroundPageUrl||""}">
        <style>
          * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* Force hide scrollbars on all elements */
            scrollbar-width: none !important; /* Firefox */
            -ms-overflow-style: none !important; /* IE/Edge */
            /* Force z-index low to stay behind 3D Canvas */
            z-index: 1 !important;
          }
          *::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
          }
          html, body {
            width: 100%;
            min-height: 100vh;
            overflow-y: auto !important; /* Allow vertical scroll */
            overflow-x: hidden !important; /* Hide horizontal scroll */
            ${e?"background: transparent !important;":""}
            /* Force z-index even lower for html/body */
            z-index: 0 !important;
          }
          ${er||""}
        </style>
      </head>
      <body>
        ${ee}
        ${t}
      </body>
      </html>
    `}let em=(0,o.useMemo)(()=>(console.log("[ScrollExperience] Regenerating srcDocBehind"),ed(!1)),[ee,er]),eu=(0,o.useMemo)(()=>(console.log("[ScrollExperience] Regenerating srcDocFront"),ed(!0)),[ee,er]);return(0,n.jsxs)("div",{ref:e,className:"h-[600vh] relative",children:[(0,n.jsx)(C.HTMLElementRenderer,{elements:l.htmlElements||[],scrollProgress:t,enabled:!0,iframeRef:_,iframeFrontRef:Z}),(0,n.jsx)(T.HTMLElementOverlay,{elements:Q,configuredElements:l.htmlElements||[],onElementSelect:e=>{O(e)},onElementHover:e=>{V(e)},enabled:F&&!W,selectedElement:I,iframeRef:_}),(0,n.jsx)(j.ContextualMenu,{element:I,config:ea||null,currentScrollPosition:t,iframeRef:_,selectedKeyframeId:ea?H[ea.id]:null,onSelectKeyframe:(e,t)=>{console.log("[Menu] Selecting keyframe:",t,"for element:",e),N(r=>({...r,[e]:t}));let n=l.htmlElements.find(t=>t.id===e),o=n?.keyframes.find(e=>e.id===t);o&&(console.log("[Menu] Auto-scrolling to:",o.scrollPosition),r(o.scrollPosition),c(o.scrollPosition),m(!0))},onClose:()=>O(null),onAddElement:(e,r)=>{let n=window.getComputedStyle(e.element),o={id:`html-${Date.now()}-${Math.random().toString(36).substring(2,9)}`,name:r,selector:e.selector,originalStyles:{position:n.position,transform:n.transform,opacity:n.opacity,width:n.width,height:n.height},visible:!0,inFrontOf3D:!1,keyframes:[{id:`hkf-${Date.now()}`,scrollPosition:t,positionX:0,positionY:0,width:"auto",height:"auto",opacity:1,scale:1,rotation2D:0,transformOrigin:"center center",zIndex:5}]};s(e=>({...e,htmlElements:[...e.htmlElements,o]})),N(e=>({...e,[o.id]:o.keyframes[0].id})),O(null)},onRemoveElement:e=>{s(t=>({...t,htmlElements:t.htmlElements.filter(t=>t.id!==e)})),O(null)},onUpdateKeyframe:(e,t)=>{console.log("[ScrollExperience] handleUpdateHTMLKeyframe called:",{elementId:e,keyframe:t,keyframeId:t.id}),s(r=>{let n={...r,htmlElements:r.htmlElements.map(r=>{if(r.id===e){let e=r.keyframes.map(e=>{let r=e.id===t.id;return console.log("[ScrollExperience] Comparing keyframes:",{existingId:e.id,newId:t.id,isMatch:r}),r?t:e});return console.log("[ScrollExperience] Updated keyframes:",e),{...r,keyframes:e.sort((e,t)=>e.scrollPosition-t.scrollPosition)}}return r})};return console.log("[ScrollExperience] New config:",n),n})},onAddKeyframe:e=>{let r=l.htmlElements.find(t=>t.id===e),n=null;if(r&&r.keyframes.length>0){let e=[...r.keyframes].sort((e,t)=>e.scrollPosition-t.scrollPosition);for(let r=e.length-1;r>=0;r--)if(e[r].scrollPosition<=t){n=e[r];break}!n&&e.length>0&&(n=e[0])}let o={id:`hkf-${Date.now()}-${Math.random().toString(36).substring(2,9)}`,scrollPosition:t,positionX:n?.positionX??0,positionY:n?.positionY??0,width:n?.width??"auto",height:n?.height??"auto",opacity:n?.opacity??1,scale:n?.scale??1,rotation2D:n?.rotation2D??0,transformOrigin:n?.transformOrigin??"center center",zIndex:n?.zIndex??5};console.log("[AddKeyframe] Creating new keyframe at",t,"based on:",n),s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===e?{...t,keyframes:[...t.keyframes,o].sort((e,t)=>e.scrollPosition-t.scrollPosition)}:t)})),N(t=>({...t,[e]:o.id}))},onDeleteKeyframe:(e,t)=>{s(r=>({...r,htmlElements:r.htmlElements.map(r=>r.id===e?{...r,keyframes:r.keyframes.filter(e=>e.id!==t)}:r)}))},onToggleVisibility:e=>{s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===e?{...t,visible:!t.visible}:t)}))},onUpdateName:(e,t)=>{s(r=>({...r,htmlElements:r.htmlElements.map(r=>r.id===e?{...r,name:t}:r)}))},onToggleInFrontOf3D:e=>{s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===e?{...t,inFrontOf3D:!t.inFrontOf3D}:t)}))}}),(0,n.jsx)(R.HTMLElementGizmo,{element:I,iframeRef:ea?.inFrontOf3D?Z:_,selectedKeyframe:ec,elementConfig:ea,onTranslate:(e,r)=>{if(!ea)return;let n=ea.inFrontOf3D?Z.current:_.current;if(!n)return;let o=H[ea.id];console.log("[Gizmo] Selected keyframe ID:",o,"for element:",ea.id);let i=o;if(!i){if(0===ea.keyframes.length)return;console.log("[Gizmo] Using fallback keyframe:",i=ea.keyframes.reduce((e,r)=>Math.abs(r.scrollPosition-t)<Math.abs(e.scrollPosition-t)?r:e).id),N(e=>({...e,[ea.id]:i}))}let l=ea.keyframes.find(e=>e.id===i);if(!l)return void console.warn("[Gizmo] Target keyframe not found:",i);console.log("[Gizmo] Translating keyframe:",i,"delta:",{deltaX:e,deltaY:r}),console.log("[Gizmo] Current position:",{x:l.positionX,y:l.positionY});let a=n.clientWidth,c=n.clientHeight,d=e/a*100,m=r/c*100;console.log("[Gizmo] Delta in percent:",{deltaXPercent:d,deltaYPercent:m}),s(e=>({...e,htmlElements:e.htmlElements.map(e=>e.id===ea.id?{...e,keyframes:e.keyframes.map(e=>e.id===l.id?{...e,positionX:e.positionX+d,positionY:e.positionY+m}:e)}:e)}))},onRotate:e=>{if(!ea)return;let r=H[ea.id];if(!r){if(0===ea.keyframes.length)return;r=ea.keyframes.reduce((e,r)=>Math.abs(r.scrollPosition-t)<Math.abs(e.scrollPosition-t)?r:e).id,N(e=>({...e,[ea.id]:r}))}let n=ea.keyframes.find(e=>e.id===r);n?s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===ea.id?{...t,keyframes:t.keyframes.map(t=>t.id===n.id?{...t,rotation2D:t.rotation2D+e}:t)}:t)})):console.warn("[Gizmo] Target keyframe not found:",r)},onDragStart:()=>{let e;if(!ea)return;let n=H[ea.id];(n?e=ea.keyframes.find(e=>e.id===n):ea.keyframes.length>0&&(e=ea.keyframes.reduce((e,r)=>Math.abs(r.scrollPosition-t)<Math.abs(e.scrollPosition-t)?r:e)),e)?(console.log("[Gizmo] Drag START - Forcing scroll to keyframe position:",e.scrollPosition),console.log("[Gizmo] Current scroll:",t),B.current=t,r(e.scrollPosition),c(e.scrollPosition),m(!0),$(!0)):console.warn("[Gizmo] No keyframe to drag")},onDragEnd:()=>{console.log("[Gizmo] Drag END - Restoring scroll to:",B.current),r(B.current),c(B.current),m(!0),$(!1)},enabled:F&&null!==ea}),ee&&(0,n.jsx)("iframe",{ref:_,id:"simotion-preview-frame-behind",className:"simotion-injected-content",style:{position:"fixed",top:0,left:0,width:"100vw",height:"100vh",border:"none",zIndex:5,pointerEvents:"none",background:"#fff"},srcDoc:em,title:"Simotion Preview Behind"}),ee&&(0,n.jsx)("iframe",{ref:Z,id:"simotion-preview-frame-front",className:"simotion-injected-content",style:{position:"fixed",top:0,left:0,width:"100vw",height:"100vh",border:"none",zIndex:15,pointerEvents:"none",background:"transparent",display:l.htmlElements?.some(e=>e.inFrontOf3D)?"block":"none"},srcDoc:eu,title:"Simotion Preview Front"}),X&&(0,n.jsxs)("div",{className:"fixed top-4 left-4 bg-red-500/90 text-white px-4 py-2 rounded-lg z-50 max-w-md simotion-ui",children:[(0,n.jsx)("p",{className:"font-semibold",children:"Erreur de chargement HTML"}),(0,n.jsx)("p",{className:"text-sm opacity-90",children:X})]}),(0,n.jsx)("div",{className:"fixed inset-0 z-10",style:{cursor:u?"grab":"auto",pointerEvents:"none"},children:(0,n.jsxs)(i.Canvas,{camera:{position:[0,8,55],fov:28},dpr:[1,2],style:{background:"transparent"},gl:{alpha:!0},children:[!Y&&!ee&&(0,n.jsx)("color",{attach:"background",args:["#fafafa"]}),(0,n.jsx)(G,{scrollProgress:t,animationConfig:l,grabMode:u,onPositionChange:eo,gizmoMode:h,gizmoType:y,onGizmoChange:ei,lightGizmoMode:v,lightGizmoType:w,onLightGizmoChange:el,onLightRotationChange:es,freeCameraMode:M,showLightGizmos:S,selectedProductKeyframeIndex:D})]})}),(0,n.jsx)(z.AnimationEditor,{config:l,onConfigChange:s,currentScroll:t,onScrollChange:e=>{c(e),m(!0),r(e)},grabMode:u,onGrabModeChange:f,gizmoMode:h,onGizmoModeChange:g,gizmoType:y,onGizmoTypeChange:p,lightGizmoMode:v,onLightGizmoModeChange:x,lightGizmoType:w,onLightGizmoTypeChange:b,freeCameraMode:M,onFreeCameraModeChange:E,showLightGizmos:S,onShowLightGizmosChange:k,selectedProductKeyframeIndex:D,onSelectProductKeyframe:(e,t)=>{if(U(r=>({...r,[e]:t})),null!=t){let n=l.products[e];if(n?.keyframes?.[t]){let e=n.keyframes[t].scrollPosition;r(e),c(e),m(!0)}}},selectedHTMLKeyframeId:H,onSelectHTMLKeyframe:(e,t)=>{if(N(r=>({...r,[e]:t})),t){let n=l.htmlElements.find(t=>t.id===e),o=n?.keyframes.find(e=>e.id===t);if(o){let e=o.scrollPosition;r(e),c(e),m(!0)}}},simotionEnabled:F,onSimotionEnabledChange:L})]})}e.s(["ScrollExperience",()=>V],97956)}]);