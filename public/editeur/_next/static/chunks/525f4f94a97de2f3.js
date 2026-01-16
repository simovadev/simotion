(globalThis.TURBOPACK||(globalThis.TURBOPACK=[])).push(["object"==typeof document?document.currentScript:void 0,97956,e=>{"use strict";let t,r;var o=e.i(38920),n=e.i(24604),i=e.i(51424),l=e.i(77899),s=e.i(13592),a=e.i(76366),c=e.i(62244),d=e.i(85930);let u={uniforms:{tDiffuse:{value:null},h:{value:1/512}},vertexShader:`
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
  `},m={uniforms:{tDiffuse:{value:null},v:{value:1/512}},vertexShader:`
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
  `},f=n.forwardRef(({scale:e=10,frames:t=1/0,opacity:r=1,width:o=1,height:i=1,blur:a=1,near:f=0,far:h=10,resolution:g=512,smooth:p=!0,color:y="#000000",depthWrite:v=!1,renderOrder:x,...w},b)=>{let M,E,S=n.useRef(null),D=(0,s.useThree)(e=>e.scene),k=(0,s.useThree)(e=>e.gl),z=n.useRef(null);o*=Array.isArray(e)?e[0]:e||1,i*=Array.isArray(e)?e[1]:e||1;let[P,T,j,C,R,U,F]=n.useMemo(()=>{let e=new d.WebGLRenderTarget(g,g),t=new d.WebGLRenderTarget(g,g);t.texture.generateMipmaps=e.texture.generateMipmaps=!1;let r=new d.PlaneGeometry(o,i).rotateX(Math.PI/2),n=new d.Mesh(r),l=new d.MeshDepthMaterial;l.depthTest=l.depthWrite=!1,l.onBeforeCompile=e=>{e.uniforms={...e.uniforms,ucolor:{value:new d.Color(y)}},e.fragmentShader=e.fragmentShader.replace("void main() {",`uniform vec3 ucolor;
           void main() {
          `),e.fragmentShader=e.fragmentShader.replace("vec4( vec3( 1.0 - fragCoordZ ), opacity );","vec4( ucolor * fragCoordZ * 2.0, ( 1.0 - fragCoordZ ) * 1.0 );")};let s=new d.ShaderMaterial(u),a=new d.ShaderMaterial(m);return a.depthTest=s.depthTest=!1,[e,r,l,n,s,a,t]},[g,o,i,e,y]),L=e=>{C.visible=!0,C.material=R,R.uniforms.tDiffuse.value=P.texture,R.uniforms.h.value=e/256,k.setRenderTarget(F),k.render(C,z.current),C.material=U,U.uniforms.tDiffuse.value=F.texture,U.uniforms.v.value=e/256,k.setRenderTarget(P),k.render(C,z.current),C.visible=!1},I=0;return(0,l.useFrame)(()=>{z.current&&(t===1/0||I<t)&&(I++,M=D.background,E=D.overrideMaterial,S.current.visible=!1,D.background=null,D.overrideMaterial=j,k.setRenderTarget(P),k.render(D,z.current),L(a),p&&L(.4*a),k.setRenderTarget(null),S.current.visible=!0,D.overrideMaterial=E,D.background=M)}),n.useImperativeHandle(b,()=>S.current,[]),n.createElement("group",(0,c.default)({"rotation-x":Math.PI/2},w,{ref:S}),n.createElement("mesh",{renderOrder:x,geometry:T,scale:[1,-1,1],rotation:[-Math.PI/2,0,0]},n.createElement("meshBasicMaterial",{transparent:!0,map:P.texture,opacity:r,depthWrite:v})),n.createElement("orthographicCamera",{ref:z,args:[-o/2,o/2,i/2,-i/2,f,h]}))});var h=e.i(80604),g=e.i(84551);let p=new d.Vector3,y=new d.Vector3,v=new d.Vector3,x=new d.Vector2;function w(e,t,r){let o=p.setFromMatrixPosition(e.matrixWorld);o.project(t);let n=r.width/2,i=r.height/2;return[o.x*n+n,-(o.y*i)+i]}let b=e=>1e-10>Math.abs(e)?0:e;function M(e,t,r=""){let o="matrix3d(";for(let r=0;16!==r;r++)o+=b(t[r]*e.elements[r])+(15!==r?",":")");return r+o}let E=(t=[1,-1,1,1,1,-1,1,1,1,-1,1,1,1,-1,1,1],e=>M(e,t)),S=(r=e=>[1/e,1/e,1/e,1,-1/e,-1/e,-1/e,-1,1/e,1/e,1/e,1,1,1,1,1],(e,t)=>M(e,r(t),"translate(-50%,-50%)")),D=n.forwardRef(({children:e,eps:t=.001,style:r,className:o,prepend:i,center:a,fullscreen:u,portal:m,distanceFactor:f,sprite:h=!1,transform:M=!1,occlude:D,onOcclude:k,castShadow:z,receiveShadow:P,material:T,geometry:j,zIndexRange:C=[0x1000037,0],calculatePosition:R=w,as:U="div",wrapperClass:F,pointerEvents:L="auto",...I},O)=>{let{gl:A,camera:G,scene:V,size:W,raycaster:$,events:H,viewport:N}=(0,s.useThree)(),[B]=n.useState(()=>document.createElement(U)),Y=n.useRef(null),K=n.useRef(null),X=n.useRef(0),q=n.useRef([0,0]),_=n.useRef(null),Z=n.useRef(null),Q=(null==m?void 0:m.current)||H.connected||A.domElement.parentNode,J=n.useRef(null),ee=n.useRef(!1),et=n.useMemo(()=>{var e;return D&&"blending"!==D||Array.isArray(D)&&D.length&&(e=D[0])&&"object"==typeof e&&"current"in e},[D]);n.useLayoutEffect(()=>{let e=A.domElement;D&&"blending"===D?(e.style.zIndex=`${Math.floor(C[0]/2)}`,e.style.position="absolute",e.style.pointerEvents="none"):(e.style.zIndex=null,e.style.position=null,e.style.pointerEvents=null)},[D]),n.useLayoutEffect(()=>{if(K.current){let e=Y.current=g.createRoot(B);if(V.updateMatrixWorld(),M)B.style.cssText="position:absolute;top:0;left:0;pointer-events:none;overflow:hidden;";else{let e=R(K.current,G,W);B.style.cssText=`position:absolute;top:0;left:0;transform:translate3d(${e[0]}px,${e[1]}px,0);transform-origin:0 0;`}return Q&&(i?Q.prepend(B):Q.appendChild(B)),()=>{Q&&Q.removeChild(B),e.unmount()}}},[Q,M]),n.useLayoutEffect(()=>{F&&(B.className=F)},[F]);let er=n.useMemo(()=>M?{position:"absolute",top:0,left:0,width:W.width,height:W.height,transformStyle:"preserve-3d",pointerEvents:"none"}:{position:"absolute",transform:a?"translate3d(-50%,-50%,0)":"none",...u&&{top:-W.height/2,left:-W.width/2,width:W.width,height:W.height},...r},[r,a,u,W,M]),eo=n.useMemo(()=>({position:"absolute",pointerEvents:L}),[L]);n.useLayoutEffect(()=>{var t,i;ee.current=!1,M?null==(t=Y.current)||t.render(n.createElement("div",{ref:_,style:er},n.createElement("div",{ref:Z,style:eo},n.createElement("div",{ref:O,className:o,style:r,children:e})))):null==(i=Y.current)||i.render(n.createElement("div",{ref:O,style:er,className:o,children:e}))});let en=n.useRef(!0);(0,l.useFrame)(e=>{if(K.current){G.updateMatrixWorld(),K.current.updateWorldMatrix(!0,!1);let e=M?q.current:R(K.current,G,W);if(M||Math.abs(X.current-G.zoom)>t||Math.abs(q.current[0]-e[0])>t||Math.abs(q.current[1]-e[1])>t){var r;let t,o,n,i,l=(r=K.current,t=p.setFromMatrixPosition(r.matrixWorld),o=y.setFromMatrixPosition(G.matrixWorld),n=t.sub(o),i=G.getWorldDirection(v),n.angleTo(i)>Math.PI/2),s=!1;et&&(Array.isArray(D)?s=D.map(e=>e.current):"blending"!==D&&(s=[V]));let a=en.current;s?en.current=function(e,t,r,o){let n=p.setFromMatrixPosition(e.matrixWorld),i=n.clone();i.project(t),x.set(i.x,i.y),r.setFromCamera(x,t);let l=r.intersectObjects(o,!0);if(l.length){let e=l[0].distance;return n.distanceTo(r.ray.origin)<e}return!0}(K.current,G,$,s)&&!l:en.current=!l,a!==en.current&&(k?k(!en.current):B.style.display=en.current?"block":"none");let c=Math.floor(C[0]/2),u=D?et?[C[0],c]:[c-1,0]:C;if(B.style.zIndex=`${function(e,t,r){if(t instanceof d.PerspectiveCamera||t instanceof d.OrthographicCamera){let o=p.setFromMatrixPosition(e.matrixWorld),n=y.setFromMatrixPosition(t.matrixWorld),i=o.distanceTo(n),l=(r[1]-r[0])/(t.far-t.near),s=r[1]-l*t.far;return Math.round(l*i+s)}}(K.current,G,u)}`,M){let[e,t]=[W.width/2,W.height/2],r=G.projectionMatrix.elements[5]*t,{isOrthographicCamera:o,top:n,left:i,bottom:l,right:s}=G,a=E(G.matrixWorldInverse),c=o?`scale(${r})translate(${b(-(s+i)/2)}px,${b((n+l)/2)}px)`:`translateZ(${r}px)`,d=K.current.matrixWorld;h&&((d=G.matrixWorldInverse.clone().transpose().copyPosition(d).scale(K.current.scale)).elements[3]=d.elements[7]=d.elements[11]=0,d.elements[15]=1),B.style.width=W.width+"px",B.style.height=W.height+"px",B.style.perspective=o?"":`${r}px`,_.current&&Z.current&&(_.current.style.transform=`${c}${a}translate(${e}px,${t}px)`,Z.current.style.transform=S(d,1/((f||10)/400)))}else{let t=void 0===f?1:function(e,t){if(t instanceof d.OrthographicCamera)return t.zoom;if(!(t instanceof d.PerspectiveCamera))return 1;{let r=p.setFromMatrixPosition(e.matrixWorld),o=y.setFromMatrixPosition(t.matrixWorld);return 1/(2*Math.tan(t.fov*Math.PI/180/2)*r.distanceTo(o))}}(K.current,G)*f;B.style.transform=`translate3d(${e[0]}px,${e[1]}px,0) scale(${t})`}q.current=e,X.current=G.zoom}}if(!et&&J.current&&!ee.current)if(M){if(_.current){let e=_.current.children[0];if(null!=e&&e.clientWidth&&null!=e&&e.clientHeight){let{isOrthographicCamera:t}=G;if(t||j)I.scale&&(Array.isArray(I.scale)?I.scale instanceof d.Vector3?J.current.scale.copy(I.scale.clone().divideScalar(1)):J.current.scale.set(1/I.scale[0],1/I.scale[1],1/I.scale[2]):J.current.scale.setScalar(1/I.scale));else{let t=(f||10)/400,r=e.clientWidth*t,o=e.clientHeight*t;J.current.scale.set(r,o,1)}ee.current=!0}}}else{let t=B.children[0];if(null!=t&&t.clientWidth&&null!=t&&t.clientHeight){let e=1/N.factor,r=t.clientWidth*e,o=t.clientHeight*e;J.current.scale.set(r,o,1),ee.current=!0}J.current.lookAt(e.camera.position)}});let ei=n.useMemo(()=>({vertexShader:M?void 0:`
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
      `}),[M]);return n.createElement("group",(0,c.default)({},I,{ref:K}),D&&!et&&n.createElement("mesh",{castShadow:z,receiveShadow:P,ref:J},j||n.createElement("planeGeometry",null),T||n.createElement("shaderMaterial",{side:d.DoubleSide,vertexShader:ei.vertexShader,fragmentShader:ei.fragmentShader})))});var k=e.i(46981),z=e.i(86389);e.i(83938);var P=e.i(57395),T=e.i(86892),j=e.i(48115),C=e.i(3496),R=e.i(2664);function U(e,t){if(0===e.length)return{position:new d.Vector3(0,10,0),rotation:new d.Vector3(0,0,0),intensity:1,color:"#ffffff",range:10,decay:2,angle:60,penumbra:0};if(1===e.length){let t=e[0].position||{x:0,y:10,z:0},r=e[0].rotation||{x:0,y:0,z:0};return{position:new d.Vector3(t.x,t.y,t.z),rotation:new d.Vector3(r.x,r.y,r.z),intensity:e[0].intensity,color:e[0].color,range:e[0].range??10,decay:e[0].decay??2,angle:e[0].angle??60,penumbra:e[0].penumbra??0}}let r=0;for(let o=0;o<e.length;o++)e[o].scrollPosition<=t&&(r=o);let o=Math.min(r+1,e.length-1),n=e[r],i=e[o];if(r===o){let e=n.position||{x:0,y:10,z:0},t=n.rotation||{x:0,y:0,z:0};return{position:new d.Vector3(e.x,e.y,e.z),rotation:new d.Vector3(t.x,t.y,t.z),intensity:n.intensity,color:n.color,range:n.range??10,decay:n.decay??2,angle:n.angle??60,penumbra:n.penumbra??0}}let l=(t-n.scrollPosition)/(i.scrollPosition-n.scrollPosition),s=l*l*(3-2*l),a=n.position||{x:0,y:10,z:0},c=i.position||{x:0,y:10,z:0},u=n.rotation||{x:0,y:0,z:0},m=i.rotation||{x:0,y:0,z:0};return{position:new d.Vector3(a.x+(c.x-a.x)*s,a.y+(c.y-a.y)*s,a.z+(c.z-a.z)*s),rotation:new d.Vector3(u.x+(m.x-u.x)*s,u.y+(m.y-u.y)*s,u.z+(m.z-u.z)*s),intensity:n.intensity+(i.intensity-n.intensity)*s,color:n.color,range:(n.range??10)+((i.range??10)-(n.range??10))*s,decay:(n.decay??2)+((i.decay??2)-(n.decay??2))*s,angle:(n.angle??60)+((i.angle??60)-(n.angle??60))*s,penumbra:(n.penumbra??0)+((i.penumbra??0)-(n.penumbra??0))*s}}function F({enabled:e}){let{camera:t,gl:r}=(0,s.useThree)(),o=(0,n.useRef)(.5),i=(0,n.useRef)(.002),a=(0,n.useRef)({forward:!1,backward:!1,left:!1,right:!1,up:!1,down:!1}),c=(0,n.useRef)({rightButton:!1,lastX:0,lastY:0});return(0,n.useEffect)(()=>{if(!e)return;let o=e=>{switch(e.key.toLowerCase()){case"w":case"arrowup":a.current.forward=!0;break;case"s":case"arrowdown":a.current.backward=!0;break;case"a":case"arrowleft":a.current.left=!0;break;case"d":case"arrowright":a.current.right=!0;break;case"e":case" ":a.current.up=!0;break;case"q":case"shift":a.current.down=!0}},n=e=>{switch(e.key.toLowerCase()){case"w":case"arrowup":a.current.forward=!1;break;case"s":case"arrowdown":a.current.backward=!1;break;case"a":case"arrowleft":a.current.left=!1;break;case"d":case"arrowright":a.current.right=!1;break;case"e":case" ":a.current.up=!1;break;case"q":case"shift":a.current.down=!1}},l=e=>{2===e.button&&(c.current.rightButton=!0,c.current.lastX=e.clientX,c.current.lastY=e.clientY,r.domElement.style.cursor="grabbing")},s=e=>{2===e.button&&(c.current.rightButton=!1,r.domElement.style.cursor="default")},u=e=>{if(!c.current.rightButton)return;let r=e.clientX-c.current.lastX,o=e.clientY-c.current.lastY;c.current.lastX=e.clientX,c.current.lastY=e.clientY;let n=new d.Euler(0,0,0,"YXZ");n.setFromQuaternion(t.quaternion),n.y-=r*i.current,n.x-=o*i.current,n.x=Math.max(-Math.PI/2,Math.min(Math.PI/2,n.x)),t.quaternion.setFromEuler(n)},m=e=>{e.preventDefault()};return window.addEventListener("keydown",o),window.addEventListener("keyup",n),r.domElement.addEventListener("mousedown",l),r.domElement.addEventListener("mouseup",s),r.domElement.addEventListener("mousemove",u),r.domElement.addEventListener("contextmenu",m),()=>{window.removeEventListener("keydown",o),window.removeEventListener("keyup",n),r.domElement.removeEventListener("mousedown",l),r.domElement.removeEventListener("mouseup",s),r.domElement.removeEventListener("mousemove",u),r.domElement.removeEventListener("contextmenu",m)}},[e,t,r]),(0,l.useFrame)(()=>{if(!e)return;let r=new d.Vector3,n=new d.Vector3,i=new d.Vector3(0,1,0);t.getWorldDirection(r),n.crossVectors(r,i).normalize();let l=new d.Vector3;a.current.forward&&l.add(r.multiplyScalar(o.current)),a.current.backward&&l.add(r.multiplyScalar(-o.current)),a.current.left&&l.add(n.multiplyScalar(-o.current)),a.current.right&&l.add(n.multiplyScalar(o.current)),a.current.up&&(l.y+=o.current),a.current.down&&(l.y-=o.current),t.position.add(l)}),null}function L({scrollProgress:e,animationConfig:t,freeCameraMode:r}){let{camera:o}=(0,s.useThree)(),i=(0,n.useRef)(new d.Vector3(0,8,55)),a=(0,n.useRef)(new d.Vector3(0,0,0)),c=(0,n.useRef)(!1);return(0,l.useFrame)(()=>{if(c.current&&!r){i.current.copy(o.position);let e=new d.Vector3;o.getWorldDirection(e),a.current.copy(o.position).add(e.multiplyScalar(10))}if(c.current=r,r||!t.camera?.keyframes||0===t.camera.keyframes.length)return;let n=function(e,t){if(0===e.length)return{position:new d.Vector3(0,5,50),lookAt:new d.Vector3(0,0,0),fov:28};if(1===e.length){let t=e[0],r=t.position||{x:0,y:5,z:50},o=t.lookAt||{x:0,y:0,z:0};return{position:new d.Vector3(r.x,r.y,r.z),lookAt:new d.Vector3(o.x,o.y,o.z),fov:t.fov}}let r=0;for(let o=0;o<e.length;o++)e[o].scrollPosition<=t&&(r=o);let o=Math.min(r+1,e.length-1),n=e[r],i=e[o];if(r===o){let e=n.position||{x:0,y:5,z:50},t=n.lookAt||{x:0,y:0,z:0};return{position:new d.Vector3(e.x,e.y,e.z),lookAt:new d.Vector3(t.x,t.y,t.z),fov:n.fov}}let l=(t-n.scrollPosition)/(i.scrollPosition-n.scrollPosition),s=l*l*(3-2*l),a=n.position||{x:0,y:5,z:50},c=i.position||{x:0,y:5,z:50},u=n.lookAt||{x:0,y:0,z:0},m=i.lookAt||{x:0,y:0,z:0};return{position:new d.Vector3(a.x+(c.x-a.x)*s,a.y+(c.y-a.y)*s,a.z+(c.z-a.z)*s),lookAt:new d.Vector3(u.x+(m.x-u.x)*s,u.y+(m.y-u.y)*s,u.z+(m.z-u.z)*s),fov:n.fov+(i.fov-n.fov)*s}}(t.camera.keyframes,e),l=t.camera.damping;i.current.lerp(n.position,l),a.current.lerp(n.lookAt,l),o.position.copy(i.current),o.lookAt(a.current),o instanceof d.PerspectiveCamera&&(o.fov=d.MathUtils.lerp(o.fov,n.fov,l),o.updateProjectionMatrix())}),null}function I({light:e,scrollProgress:t,lightGizmoMode:r,lightGizmoType:i,onLightGizmoChange:l,onLightRotationChange:s}){let a=(0,n.useRef)(null),c=(0,n.useRef)(null),u=(0,n.useRef)(null),{position:m,rotation:f,color:g,range:p,intensity:y}=e?.keyframes&&e.keyframes.length>0?U(e.keyframes,t):{position:{x:0,y:0,z:0},rotation:{x:0,y:0,z:0},color:"#ffffff",range:10,intensity:1},v=Math.max(1,.15*p),x=Math.max(2,.4*p);if((0,n.useEffect)(()=>{c.current&&(c.current.geometry.dispose(),c.current.geometry=new d.SphereGeometry(.5,16,16)),u.current&&(u.current.geometry.dispose(),u.current.geometry=new d.ConeGeometry(v,x,16))},[.5,v,x]),"ambient"===e.type||!e?.keyframes||0===e.keyframes.length)return null;let w=r===e.id,b={x:d.MathUtils.degToRad(f.x),y:d.MathUtils.degToRad(f.y),z:d.MathUtils.degToRad(f.z)};return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsxs)("group",{ref:a,position:[m.x,m.y,m.z],rotation:[b.x,b.y,b.z],children:[(0,o.jsxs)("mesh",{ref:c,children:[(0,o.jsx)("sphereGeometry",{args:[.5,16,16]}),(0,o.jsx)("meshBasicMaterial",{color:w?"#00ff00":g,transparent:!0,opacity:.9,depthTest:!1})]}),"directional"===e.type&&(0,o.jsxs)(o.Fragment,{children:[(0,o.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],children:[(0,o.jsx)("cylinderGeometry",{args:[.1,.1,p,8]}),(0,o.jsx)("meshBasicMaterial",{color:g,transparent:!0,opacity:.8,depthTest:!1})]}),(0,o.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],position:[0,-(.5*p),0],children:[(0,o.jsx)("coneGeometry",{args:[.5,1.5,8]}),(0,o.jsx)("meshBasicMaterial",{color:g,transparent:!0,opacity:.9,depthTest:!1})]})]}),"point"===e.type&&(0,o.jsxs)("mesh",{children:[(0,o.jsx)("sphereGeometry",{args:[.5*p,16,16]}),(0,o.jsx)("meshBasicMaterial",{color:g,wireframe:!0,transparent:!0,opacity:.5,depthTest:!1})]}),"spot"===e.type&&(0,o.jsxs)(o.Fragment,{children:[(0,o.jsxs)("mesh",{ref:u,rotation:[-Math.PI/2,0,0],children:[(0,o.jsx)("coneGeometry",{args:[v,x,16]}),(0,o.jsx)("meshBasicMaterial",{color:g,wireframe:!0,transparent:!0,opacity:.6,depthTest:!1})]}),(0,o.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],children:[(0,o.jsx)("cylinderGeometry",{args:[.05,.05,x,8]}),(0,o.jsx)("meshBasicMaterial",{color:g,transparent:!0,opacity:.9,depthTest:!1})]})]}),(0,o.jsx)(D,{position:[0,1.5,0],center:!0,distanceFactor:10,children:(0,o.jsxs)("div",{style:{background:w?"rgba(0, 255, 0, 0.95)":"rgba(0, 0, 0, 0.85)",color:"white",padding:"6px 12px",borderRadius:"8px",fontSize:"12px",fontWeight:"bold",whiteSpace:"nowrap",pointerEvents:"none",boxShadow:"0 2px 8px rgba(0, 0, 0, 0.3)",border:w?"2px solid #00ff00":"none"},children:[e.name,w&&` - ${"translate"===i?"Déplacement":"Rotation"}`]})})]}),w&&a.current&&(0,o.jsx)(h.TransformControls,{object:a.current,mode:i,size:1.2,enabled:w,onObjectChange:t=>{a.current&&("translate"===i&&l?l(e.id,{x:a.current.position.x,y:a.current.position.y,z:a.current.position.z}):"rotate"===i&&s&&s(e.id,{x:d.MathUtils.radToDeg(a.current.rotation.x),y:d.MathUtils.radToDeg(a.current.rotation.y),z:d.MathUtils.radToDeg(a.current.rotation.z)}))}})]})}function O({count:e=80}){let t=(0,n.useRef)(null),r=(0,n.useRef)([]);return(0,n.useEffect)(()=>{r.current=Array.from({length:e},()=>({position:new d.Vector3((Math.random()-.5)*100,(Math.random()-.5)*50,(Math.random()-.5)*100),speed:.002+.005*Math.random(),offset:Math.random()*Math.PI*2}))},[e]),(0,l.useFrame)(e=>{if(!t.current)return;let o=new d.Object3D;r.current.forEach((r,n)=>{r.position.y+=.005*Math.sin(.5*e.clock.elapsedTime+r.offset),o.position.copy(r.position),o.updateMatrix(),t.current.setMatrixAt(n,o.matrix)}),t.current.instanceMatrix.needsUpdate=!0}),(0,o.jsxs)("instancedMesh",{ref:t,args:[void 0,void 0,e],children:[(0,o.jsx)("sphereGeometry",{args:[.05,8,8]}),(0,o.jsx)("meshStandardMaterial",{color:"#d1d1d6",transparent:!0,opacity:.6})]})}function A({scrollProgress:e}){let t=e<.3?.8-1.5*e:Math.max(.2,.35-(e-.3)*.3);return(0,o.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],position:[0,-10,0],children:[(0,o.jsx)("planeGeometry",{args:[300,300]}),(0,o.jsx)("meshStandardMaterial",{color:"#f5f5f7",transparent:!0,opacity:t,metalness:.05,roughness:.95})]})}function G({scrollProgress:e,animationConfig:t,grabMode:r,onPositionChange:n,gizmoMode:i,gizmoType:l,onGizmoChange:s,lightGizmoMode:c,lightGizmoType:u,onLightGizmoChange:m,onLightRotationChange:h,freeCameraMode:g,showLightGizmos:p,selectedProductKeyframeIndex:y}){return(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(F,{enabled:g}),(0,o.jsx)(L,{scrollProgress:e,animationConfig:t,freeCameraMode:g}),t.lights.map(t=>{if(!t.visible)return null;let{position:r,rotation:n,intensity:i,color:l,range:s,decay:a,angle:c,penumbra:u}=U(t.keyframes,e),m={x:d.MathUtils.degToRad(n.x),y:d.MathUtils.degToRad(n.y),z:d.MathUtils.degToRad(n.z)};switch(t.type){case"ambient":return(0,o.jsx)("ambientLight",{intensity:i,color:l},t.id);case"directional":return(0,o.jsx)("directionalLight",{position:[r.x,r.y,r.z],intensity:i,color:l,castShadow:!0,"target-position":[r.x+Math.sin(m.y)*Math.cos(m.x),r.y-Math.sin(m.x),r.z+Math.cos(m.y)*Math.cos(m.x)]},t.id);case"point":return(0,o.jsx)("pointLight",{position:[r.x,r.y,r.z],intensity:i,color:l,distance:s,decay:a},t.id);case"spot":return(0,o.jsx)("spotLight",{position:[r.x,r.y,r.z],intensity:i,color:l,angle:d.MathUtils.degToRad(c),penumbra:u,distance:s,decay:a,"target-position":[r.x+Math.sin(m.y)*Math.cos(m.x),r.y-Math.sin(m.x),r.z+Math.cos(m.y)*Math.cos(m.x)]},t.id);default:return null}}),p&&t.lights.map(t=>(0,o.jsx)(I,{light:t,scrollProgress:e,lightGizmoMode:c,lightGizmoType:u,onLightGizmoChange:m,onLightRotationChange:h},`helper-${t.id}`)),(0,o.jsx)(k.DynamicProductsScene,{scrollProgress:e,animationConfig:t,gizmoMode:i,gizmoType:l,onGizmoChange:s,selectedKeyframeIndex:y}),(t.settings?.showGround??!1)&&(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)(A,{scrollProgress:e}),(0,o.jsx)(f,{position:[0,-10,0],opacity:.3,scale:100,blur:2.5,far:25,color:"#000000"})]}),(0,o.jsx)(O,{count:50}),(t.settings?.useEnvironmentLighting??!1)&&(0,o.jsx)(a.Environment,{preset:"studio"}),!t.settings?.useEnvironmentLighting&&(0,o.jsxs)(o.Fragment,{children:[(0,o.jsx)("hemisphereLight",{args:["#ffffff","#444444",1.5],position:[0,1,0]}),(0,o.jsx)("directionalLight",{position:[-10,10,10],intensity:3,color:"#ffffff"}),(0,o.jsx)("directionalLight",{position:[10,8,8],intensity:2,color:"#ffffff"}),(0,o.jsx)("directionalLight",{position:[0,5,-15],intensity:1.5,color:"#ffffff"})]})]})}function V(){let e=(0,n.useRef)(null),[t,r]=(0,n.useState)(0),[l,s]=(0,n.useState)(()=>{let e={...z.defaultConfig};return e.lights=e.lights.map(e=>e.keyframes&&0!==e.keyframes.length?e:{...e,keyframes:[{id:`lkf-${Date.now()}-${Math.random()}`,scrollPosition:0,position:{x:0,y:10,z:0},intensity:1,color:"#ffffff"}]}),e.htmlElements&&(e.htmlElements=e.htmlElements.map(e=>({...e,inFrontOf3D:void 0!==e.inFrontOf3D&&e.inFrontOf3D}))),e}),[a,c]=(0,n.useState)(0),[d,u]=(0,n.useState)(!1),[m,f]=(0,n.useState)(null),[h,g]=(0,n.useState)(null),[p,y]=(0,n.useState)("translate"),[v,x]=(0,n.useState)(null),[w,b]=(0,n.useState)("translate"),[M,E]=(0,n.useState)(!1),[S,D]=(0,n.useState)(!0),[k,U]=(0,n.useState)({}),[F,L]=(0,n.useState)(!1),[I,O]=(0,n.useState)(null),[A,V]=(0,n.useState)(null),[W,$]=(0,n.useState)(!1),[H,N]=(0,n.useState)(0),[B,Y]=(0,n.useState)({}),[K,X]=(0,n.useState)(null),[q,_]=(0,n.useState)(null),Z=(0,n.useRef)(null),Q=(0,n.useRef)(null),{elements:J,rescan:ee}=(0,P.useDOMScanner)({iframeRef:Z,continuous:F}),[et,er]=(0,n.useState)(null),[eo,en]=(0,n.useState)(null);(0,n.useEffect)(()=>{if(!Z.current&&!Q.current||!K&&!et)return;let e=e=>{if(!e)return;let r=e.contentDocument||e.contentWindow?.document;if(!r||!r.documentElement)return;let o=t*(r.documentElement.scrollHeight-e.clientHeight);r.documentElement.scrollTop=o,r.body.scrollTop=o};return e(Z.current),e(Q.current),()=>{}},[t,K,et]),(0,n.useEffect)(()=>{if(!Z.current&&!Q.current)return;let e={type:"UPDATE_VISIBILITY",config:l.htmlElements||[]};console.log("[ScrollExperience] Sending postMessage to iframes:",e),console.log("[ScrollExperience] htmlElements:",l.htmlElements),Z.current?.contentWindow&&(console.log("[ScrollExperience] Sending to iframe BEHIND"),Z.current.contentWindow.postMessage(e,"*")),Q.current?.contentWindow&&(console.log("[ScrollExperience] Sending to iframe FRONT"),Q.current.contentWindow.postMessage(e,"*"))},[l.htmlElements]),(0,n.useEffect)(()=>{let e=l.settings?.backgroundPageUrl;if(!e){X(null),er(null),en(null),_(null);return}console.log("[Simotion] Loading URL:",e);let t=e.startsWith("http://")||e.startsWith("https://");console.log("[Simotion] Fetching HTML:",t?"via proxy":"directly"),X(null),_(null),(async()=>{try{let r=t?`/api/simotion/proxy-html?url=${encodeURIComponent(e)}`:e;console.log("[Simotion] Fetching from:",r);let o=await fetch(r);if(!o.ok)throw Error(`HTTP ${o.status}`);let n=await o.text();console.log("[Simotion] HTML loaded, length:",n.length);let i=new DOMParser().parseFromString(n,"text/html"),l=(t?new URL(e):new URL(e,window.location.origin)).origin;i.querySelectorAll("img[src], script[src], link[href], a[href]").forEach(e=>{let t=e.hasAttribute("src")?"src":"href",r=e.getAttribute(t);if(r&&!r.startsWith("http")&&!r.startsWith("data:")&&!r.startsWith("#")){let o=r.startsWith("/")?l+r:l+"/"+r;e.setAttribute(t,o)}});let s="";i.querySelectorAll("style").forEach(e=>{s+=e.innerHTML+"\n"}),s=s.replace(/url\(['"]?(?!data:|http)([^'")]+)['"]?\)/g,(e,t)=>{let r=t.startsWith("/")?l+t:l+"/"+t;return`url('${r}')`}),er(i.body.innerHTML),en(s)}catch(e){console.error("[Simotion] Fetch failed:",e),_(e instanceof Error?e.message:"Erreur de chargement")}})();let r=()=>{if(console.log("[Simotion] Iframe loaded, rescanning DOM..."),Z.current)try{let e=Z.current.contentDocument||Z.current.contentWindow?.document;if(e){let t=e.createElement("style");t.textContent=`
              html, body {
                scrollbar-width: none !important; /* Firefox */
                -ms-overflow-style: none !important; /* IE/Edge */
              }
              html::-webkit-scrollbar,
              body::-webkit-scrollbar,
              *::-webkit-scrollbar {
                display: none !important;
              }
            `,e.head.appendChild(t)}}catch(e){console.warn("[Simotion] Could not inject scrollbar styles:",e)}setTimeout(()=>{ee()},500)};if(Z.current)return Z.current.addEventListener("load",r),()=>{Z.current?.removeEventListener("load",r)}},[l.settings?.backgroundPageUrl,ee]),(0,n.useEffect)(()=>{if(!et)return;console.log("[Simotion] srcDoc content injected, waiting for iframe to be ready...");let e=[];return[100,300,600,1e3,2e3].forEach(t=>{let r=setTimeout(()=>{Z.current?.contentDocument?.body&&(console.log("[Simotion] Rescanning srcDoc iframe after",t,"ms"),ee())},t);e.push(r)}),()=>{e.forEach(e=>clearTimeout(e))}},[et,ee]),(0,n.useEffect)(()=>{(async()=>{if(!(Object.keys(l.products).length>0))try{let e=(l.settings.modelsPath||"/models").replace(/^\/editeur/,""),t=await fetch(`/api/scan-models?path=${encodeURIComponent(e)}`);if(!t.ok)return void console.error("Failed to scan models:",t.status);let r=await t.json();console.log(`[ScrollExperience] Auto-loaded ${r.length} models`);let o={};r.forEach((e,t)=>{let n=`product-${e.id}`,i=(t-(r.length-1)/2)*8;o[n]={name:e.name,modelUrl:e.url,visible:!0,doubleSided:!0,keyframes:[{id:`${n}-kf-1`,scrollPosition:0,position:{x:i,y:0,z:0},rotation:{x:0,y:0,z:0},scale:1,opacity:1}]}}),s(e=>({...e,products:o,settings:{...e.settings,availableModels:r}}))}catch(e){console.error("[ScrollExperience] Error auto-loading models:",e)}})()},[]),(0,n.useEffect)(()=>{let t=()=>{!e.current||d||r(Math.min(Math.max(window.scrollY/(e.current.scrollHeight-window.innerHeight),0),1))};return window.addEventListener("scroll",t,{passive:!0}),()=>window.removeEventListener("scroll",t)},[d]),(0,n.useEffect)(()=>{let e=()=>{u(!1)};return window.addEventListener("wheel",e,{passive:!0}),()=>window.removeEventListener("wheel",e)},[]),(0,n.useEffect)(()=>{if(!h)return;let e=k[h];if(null!=e){let t=l.products[h];if(t?.keyframes?.[e]){let o=t.keyframes[e].scrollPosition;r(o),c(o),u(!0)}}},[h,p,k,l.products]);let ei=(0,n.useCallback)((e,r)=>{s(o=>{if(!o.products[e]?.keyframes)return o;let n=[...o.products[e].keyframes],i=k[e];if(null==i){i=0;for(let e=0;e<n.length;e++)n[e].scrollPosition<=t&&(i=e)}return i<0||i>=n.length?o:(n[i]={...n[i],position:r},{...o,products:{...o.products,[e]:{...o.products[e],keyframes:n}}})})},[t,k]),el=(0,n.useCallback)((e,r,o)=>{s(n=>{let i=n.products[e];if(!i)return n;let l=[...i.keyframes],s=k[e];if(null==s){s=0;for(let e=0;e<l.length;e++)l[e].scrollPosition<=t&&(s=e)}return s<0||s>=l.length?(console.warn(`[Gizmo] Invalid keyframe index: ${s}`),n):("position"===r?l[s]={...l[s],position:o}:l[s]={...l[s],rotation:o},{...n,products:{...n.products,[e]:{...i,keyframes:l}}})})},[t,k]),es=(0,n.useCallback)((e,r)=>{s(o=>{let n=o.lights.map(o=>{if(o.id!==e)return o;let n=[...o.keyframes],i=0;for(let e=0;e<n.length;e++)n[e].scrollPosition<=t&&(i=e);return n[i]={...n[i],position:r},{...o,keyframes:n}});return{...o,lights:n}})},[t]),ea=(0,n.useCallback)((e,r)=>{s(o=>{let n=o.lights.map(o=>{if(o.id!==e)return o;let n=[...o.keyframes],i=0;for(let e=0;e<n.length;e++)n[e].scrollPosition<=t&&(i=e);return n[i]={...n[i],rotation:r},{...o,keyframes:n}});return{...o,lights:n}})},[t]),ec=I?l.htmlElements.find(e=>e.selector===I.selector):null;function ed(e){if(!et)return"";let t=`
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
          ${eo||""}
        </style>
      </head>
      <body>
        ${et}
        ${t}
      </body>
      </html>
    `}let eu=(0,n.useMemo)(()=>(console.log("[ScrollExperience] Regenerating srcDocBehind"),ed(!1)),[et,eo]),em=(0,n.useMemo)(()=>(console.log("[ScrollExperience] Regenerating srcDocFront"),ed(!0)),[et,eo]);return(0,o.jsxs)("div",{ref:e,className:"h-[600vh] relative",children:[(0,o.jsx)(C.HTMLElementRenderer,{elements:l.htmlElements||[],scrollProgress:t,enabled:!0,iframeRef:Z,iframeFrontRef:Q}),(0,o.jsx)(T.HTMLElementOverlay,{elements:J,configuredElements:l.htmlElements||[],onElementSelect:e=>{O(e)},onElementHover:e=>{V(e)},enabled:F&&!W,selectedElement:I,iframeRef:Z}),(0,o.jsx)(j.ContextualMenu,{element:I,config:ec||null,currentScrollPosition:t,iframeRef:Z,selectedKeyframeId:ec?B[ec.id]:null,onSelectKeyframe:(e,t)=>{console.log("[Menu] Selecting keyframe:",t,"for element:",e),Y(r=>({...r,[e]:t}));let o=l.htmlElements.find(t=>t.id===e),n=o?.keyframes.find(e=>e.id===t);n&&(console.log("[Menu] Auto-scrolling to:",n.scrollPosition),r(n.scrollPosition),c(n.scrollPosition),u(!0))},onClose:()=>O(null),onAddElement:(e,r)=>{let o=window.getComputedStyle(e.element),n={id:`html-${Date.now()}-${Math.random().toString(36).substring(2,9)}`,name:r,selector:e.selector,originalStyles:{position:o.position,transform:o.transform,opacity:o.opacity,width:o.width,height:o.height},visible:!0,inFrontOf3D:!1,keyframes:[{id:`hkf-${Date.now()}`,scrollPosition:t,positionX:0,positionY:0,width:"auto",height:"auto",opacity:1,scale:1,rotation2D:0,transformOrigin:"center center",zIndex:5}]};s(e=>({...e,htmlElements:[...e.htmlElements,n]})),Y(e=>({...e,[n.id]:n.keyframes[0].id})),O(null)},onRemoveElement:e=>{s(t=>({...t,htmlElements:t.htmlElements.filter(t=>t.id!==e)})),O(null)},onUpdateKeyframe:(e,t)=>{console.log("[ScrollExperience] handleUpdateHTMLKeyframe called:",{elementId:e,keyframe:t,keyframeId:t.id}),s(r=>{let o={...r,htmlElements:r.htmlElements.map(r=>{if(r.id===e){let e=r.keyframes.map(e=>{let r=e.id===t.id;return console.log("[ScrollExperience] Comparing keyframes:",{existingId:e.id,newId:t.id,isMatch:r}),r?t:e});return console.log("[ScrollExperience] Updated keyframes:",e),{...r,keyframes:e.sort((e,t)=>e.scrollPosition-t.scrollPosition)}}return r})};return console.log("[ScrollExperience] New config:",o),o})},onAddKeyframe:e=>{let r={id:`hkf-${Date.now()}-${Math.random().toString(36).substring(2,9)}`,scrollPosition:t,positionX:0,positionY:0,width:"auto",height:"auto",opacity:1,scale:1,rotation2D:0,transformOrigin:"center center",zIndex:5};s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===e?{...t,keyframes:[...t.keyframes,r].sort((e,t)=>e.scrollPosition-t.scrollPosition)}:t)})),Y(t=>({...t,[e]:r.id}))},onDeleteKeyframe:(e,t)=>{s(r=>({...r,htmlElements:r.htmlElements.map(r=>r.id===e?{...r,keyframes:r.keyframes.filter(e=>e.id!==t)}:r)}))},onToggleVisibility:e=>{s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===e?{...t,visible:!t.visible}:t)}))},onUpdateName:(e,t)=>{s(r=>({...r,htmlElements:r.htmlElements.map(r=>r.id===e?{...r,name:t}:r)}))},onToggleInFrontOf3D:e=>{s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===e?{...t,inFrontOf3D:!t.inFrontOf3D}:t)}))}}),(0,o.jsx)(R.HTMLElementGizmo,{element:I,iframeRef:ec?.inFrontOf3D?Q:Z,onTranslate:(e,o)=>{if(!ec||!Z.current)return;let n=B[ec.id];console.log("[Gizmo] Selected keyframe ID:",n,"for element:",ec.id);let i=n;if(!i){if(0===ec.keyframes.length)return;console.log("[Gizmo] Using fallback keyframe:",i=ec.keyframes.reduce((e,r)=>Math.abs(r.scrollPosition-t)<Math.abs(e.scrollPosition-t)?r:e).id),Y(e=>({...e,[ec.id]:i}))}let l=ec.keyframes.find(e=>e.id===i);if(!l)return void console.warn("[Gizmo] Target keyframe not found:",i);W||(console.log("[Gizmo] Forcing scroll to keyframe position:",l.scrollPosition),$(!0),N(t),r(l.scrollPosition),c(l.scrollPosition),u(!0)),console.log("[Gizmo] Translating keyframe:",i,"delta:",{deltaX:e,deltaY:o}),console.log("[Gizmo] Current position:",{x:l.positionX,y:l.positionY});let a=Z.current.clientWidth,d=Z.current.clientHeight,m=e/a*100,f=o/d*100;console.log("[Gizmo] Delta in percent:",{deltaXPercent:m,deltaYPercent:f}),s(e=>({...e,htmlElements:e.htmlElements.map(e=>e.id===ec.id?{...e,keyframes:e.keyframes.map(e=>e.id===l.id?{...e,positionX:e.positionX+m,positionY:e.positionY+f}:e)}:e)}))},onRotate:e=>{if(!ec)return;let o=B[ec.id];if(!o){if(0===ec.keyframes.length)return;o=ec.keyframes.reduce((e,r)=>Math.abs(r.scrollPosition-t)<Math.abs(e.scrollPosition-t)?r:e).id,Y(e=>({...e,[ec.id]:o}))}let n=ec.keyframes.find(e=>e.id===o);n?(W||(console.log("[Gizmo] Forcing scroll to keyframe position:",n.scrollPosition),$(!0),N(t),r(n.scrollPosition),c(n.scrollPosition),u(!0)),s(t=>({...t,htmlElements:t.htmlElements.map(t=>t.id===ec.id?{...t,keyframes:t.keyframes.map(t=>t.id===n.id?{...t,rotation2D:t.rotation2D+e}:t)}:t)}))):console.warn("[Gizmo] Target keyframe not found:",o)},onDragStart:()=>{console.log("[Gizmo] Drag started")},onDragEnd:()=>{console.log("[Gizmo] Drag ended - restoring scroll:",H),$(!1),r(H),c(H),u(!0)},enabled:F&&null!==ec}),et&&(0,o.jsx)("iframe",{ref:Z,id:"simotion-preview-frame-behind",className:"simotion-injected-content",style:{position:"fixed",top:0,left:0,width:"100vw",height:"100vh",border:"none",zIndex:5,pointerEvents:"none",background:"#fff"},srcDoc:eu,title:"Simotion Preview Behind"}),et&&(0,o.jsx)("iframe",{ref:Q,id:"simotion-preview-frame-front",className:"simotion-injected-content",style:{position:"fixed",top:0,left:0,width:"100vw",height:"100vh",border:"none",zIndex:15,pointerEvents:"none",background:"transparent",display:l.htmlElements?.some(e=>e.inFrontOf3D)?"block":"none"},srcDoc:em,title:"Simotion Preview Front"}),q&&(0,o.jsxs)("div",{className:"fixed top-4 left-4 bg-red-500/90 text-white px-4 py-2 rounded-lg z-50 max-w-md simotion-ui",children:[(0,o.jsx)("p",{className:"font-semibold",children:"Erreur de chargement HTML"}),(0,o.jsx)("p",{className:"text-sm opacity-90",children:q})]}),(0,o.jsx)("div",{className:"fixed inset-0 z-10",style:{cursor:m?"grab":"auto",pointerEvents:"none"},children:(0,o.jsxs)(i.Canvas,{camera:{position:[0,8,55],fov:28},dpr:[1,2],style:{background:"transparent"},gl:{alpha:!0},children:[!K&&!et&&(0,o.jsx)("color",{attach:"background",args:["#fafafa"]}),(0,o.jsx)(G,{scrollProgress:t,animationConfig:l,grabMode:m,onPositionChange:ei,gizmoMode:h,gizmoType:p,onGizmoChange:el,lightGizmoMode:v,lightGizmoType:w,onLightGizmoChange:es,onLightRotationChange:ea,freeCameraMode:M,showLightGizmos:S,selectedProductKeyframeIndex:k})]})}),(0,o.jsx)(z.AnimationEditor,{config:l,onConfigChange:s,currentScroll:t,onScrollChange:e=>{c(e),u(!0),r(e)},grabMode:m,onGrabModeChange:f,gizmoMode:h,onGizmoModeChange:g,gizmoType:p,onGizmoTypeChange:y,lightGizmoMode:v,onLightGizmoModeChange:x,lightGizmoType:w,onLightGizmoTypeChange:b,freeCameraMode:M,onFreeCameraModeChange:E,showLightGizmos:S,onShowLightGizmosChange:D,selectedProductKeyframeIndex:k,onSelectProductKeyframe:(e,t)=>{if(U(r=>({...r,[e]:t})),null!=t){let o=l.products[e];if(o?.keyframes?.[t]){let e=o.keyframes[t].scrollPosition;r(e),c(e),u(!0)}}},selectedHTMLKeyframeId:B,onSelectHTMLKeyframe:(e,t)=>{if(Y(r=>({...r,[e]:t})),t){let o=l.htmlElements.find(t=>t.id===e),n=o?.keyframes.find(e=>e.id===t);if(n){let e=n.scrollPosition;r(e),c(e),u(!0)}}},simotionEnabled:F,onSimotionEnabledChange:L})]})}e.s(["ScrollExperience",()=>V],97956)}]);