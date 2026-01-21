(globalThis.TURBOPACK||(globalThis.TURBOPACK=[])).push(["object"==typeof document?document.currentScript:void 0,85724,e=>{"use strict";let t,n;var i=e.i(38920),a=e.i(24604),o=e.i(51424),r=e.i(13592),s=e.i(77899),l=e.i(62244),c=e.i(85930),d=Object.defineProperty;class h{constructor(){((e,t,n)=>{let i,a;a=void 0,(i="symbol"!=typeof t?t+"":t)in e?d(e,i,{enumerable:!0,configurable:!0,writable:!0,value:a}):e[i]=a})(this,"_listeners")}addEventListener(e,t){void 0===this._listeners&&(this._listeners={});let n=this._listeners;void 0===n[e]&&(n[e]=[]),-1===n[e].indexOf(t)&&n[e].push(t)}hasEventListener(e,t){if(void 0===this._listeners)return!1;let n=this._listeners;return void 0!==n[e]&&-1!==n[e].indexOf(t)}removeEventListener(e,t){if(void 0===this._listeners)return;let n=this._listeners[e];if(void 0!==n){let e=n.indexOf(t);-1!==e&&n.splice(e,1)}}dispatchEvent(e){if(void 0===this._listeners)return;let t=this._listeners[e.type];if(void 0!==t){e.target=this;let n=t.slice(0);for(let t=0,i=n.length;t<i;t++)n[t].call(this,e);e.target=null}}}var u=Object.defineProperty,p=(e,t,n)=>{let i;return(i="symbol"!=typeof t?t+"":t)in e?u(e,i,{enumerable:!0,configurable:!0,writable:!0,value:n}):e[i]=n,n};let f=new c.Ray,m=new c.Plane,v=Math.cos(Math.PI/180*70),g=(e,t)=>(e%t+t)%t;class b extends h{constructor(e,t){super(),p(this,"object"),p(this,"domElement"),p(this,"enabled",!0),p(this,"target",new c.Vector3),p(this,"minDistance",0),p(this,"maxDistance",1/0),p(this,"minZoom",0),p(this,"maxZoom",1/0),p(this,"minPolarAngle",0),p(this,"maxPolarAngle",Math.PI),p(this,"minAzimuthAngle",-1/0),p(this,"maxAzimuthAngle",1/0),p(this,"enableDamping",!1),p(this,"dampingFactor",.05),p(this,"enableZoom",!0),p(this,"zoomSpeed",1),p(this,"enableRotate",!0),p(this,"rotateSpeed",1),p(this,"enablePan",!0),p(this,"panSpeed",1),p(this,"screenSpacePanning",!0),p(this,"keyPanSpeed",7),p(this,"zoomToCursor",!1),p(this,"autoRotate",!1),p(this,"autoRotateSpeed",2),p(this,"reverseOrbit",!1),p(this,"reverseHorizontalOrbit",!1),p(this,"reverseVerticalOrbit",!1),p(this,"keys",{LEFT:"ArrowLeft",UP:"ArrowUp",RIGHT:"ArrowRight",BOTTOM:"ArrowDown"}),p(this,"mouseButtons",{LEFT:c.MOUSE.ROTATE,MIDDLE:c.MOUSE.DOLLY,RIGHT:c.MOUSE.PAN}),p(this,"touches",{ONE:c.TOUCH.ROTATE,TWO:c.TOUCH.DOLLY_PAN}),p(this,"target0"),p(this,"position0"),p(this,"zoom0"),p(this,"_domElementKeyEvents",null),p(this,"getPolarAngle"),p(this,"getAzimuthalAngle"),p(this,"setPolarAngle"),p(this,"setAzimuthalAngle"),p(this,"getDistance"),p(this,"getZoomScale"),p(this,"listenToKeyEvents"),p(this,"stopListenToKeyEvents"),p(this,"saveState"),p(this,"reset"),p(this,"update"),p(this,"connect"),p(this,"dispose"),p(this,"dollyIn"),p(this,"dollyOut"),p(this,"getScale"),p(this,"setScale"),this.object=e,this.domElement=t,this.target0=this.target.clone(),this.position0=this.object.position.clone(),this.zoom0=this.object.zoom,this.getPolarAngle=()=>d.phi,this.getAzimuthalAngle=()=>d.theta,this.setPolarAngle=e=>{let t=g(e,2*Math.PI),i=d.phi;i<0&&(i+=2*Math.PI),t<0&&(t+=2*Math.PI);let a=Math.abs(t-i);2*Math.PI-a<a&&(t<i?t+=2*Math.PI:i+=2*Math.PI),h.phi=t-i,n.update()},this.setAzimuthalAngle=e=>{let t=g(e,2*Math.PI),i=d.theta;i<0&&(i+=2*Math.PI),t<0&&(t+=2*Math.PI);let a=Math.abs(t-i);2*Math.PI-a<a&&(t<i?t+=2*Math.PI:i+=2*Math.PI),h.theta=t-i,n.update()},this.getDistance=()=>n.object.position.distanceTo(n.target),this.listenToKeyEvents=e=>{e.addEventListener("keydown",ee),this._domElementKeyEvents=e},this.stopListenToKeyEvents=()=>{this._domElementKeyEvents.removeEventListener("keydown",ee),this._domElementKeyEvents=null},this.saveState=()=>{n.target0.copy(n.target),n.position0.copy(n.object.position),n.zoom0=n.object.zoom},this.reset=()=>{n.target.copy(n.target0),n.object.position.copy(n.position0),n.object.zoom=n.zoom0,n.object.updateProjectionMatrix(),n.dispatchEvent(i),n.update(),s=r.NONE},this.update=(()=>{let t=new c.Vector3,a=new c.Vector3(0,1,0),o=new c.Quaternion().setFromUnitVectors(e.up,a),p=o.clone().invert(),g=new c.Vector3,x=new c.Quaternion,y=2*Math.PI;return function(){let w=n.object.position;o.setFromUnitVectors(e.up,a),p.copy(o).invert(),t.copy(w).sub(n.target),t.applyQuaternion(o),d.setFromVector3(t),n.autoRotate&&s===r.NONE&&V(2*Math.PI/60/60*n.autoRotateSpeed),n.enableDamping?(d.theta+=h.theta*n.dampingFactor,d.phi+=h.phi*n.dampingFactor):(d.theta+=h.theta,d.phi+=h.phi);let P=n.minAzimuthAngle,S=n.maxAzimuthAngle;isFinite(P)&&isFinite(S)&&(P<-Math.PI?P+=y:P>Math.PI&&(P-=y),S<-Math.PI?S+=y:S>Math.PI&&(S-=y),P<=S?d.theta=Math.max(P,Math.min(S,d.theta)):d.theta=d.theta>(P+S)/2?Math.max(P,d.theta):Math.min(S,d.theta)),d.phi=Math.max(n.minPolarAngle,Math.min(n.maxPolarAngle,d.phi)),d.makeSafe(),!0===n.enableDamping?n.target.addScaledVector(b,n.dampingFactor):n.target.add(b),n.zoomToCursor&&T||n.object.isOrthographicCamera?d.radius=B(d.radius):d.radius=B(d.radius*u),t.setFromSpherical(d),t.applyQuaternion(p),w.copy(n.target).add(t),n.object.matrixAutoUpdate||n.object.updateMatrix(),n.object.lookAt(n.target),!0===n.enableDamping?(h.theta*=1-n.dampingFactor,h.phi*=1-n.dampingFactor,b.multiplyScalar(1-n.dampingFactor)):(h.set(0,0,0),b.set(0,0,0));let E=!1;if(n.zoomToCursor&&T){let i=null;if(n.object instanceof c.PerspectiveCamera&&n.object.isPerspectiveCamera){let e=t.length();i=B(e*u);let a=e-i;n.object.position.addScaledVector(L,a),n.object.updateMatrixWorld()}else if(n.object.isOrthographicCamera){let e=new c.Vector3(M.x,M.y,0);e.unproject(n.object),n.object.zoom=Math.max(n.minZoom,Math.min(n.maxZoom,n.object.zoom/u)),n.object.updateProjectionMatrix(),E=!0;let a=new c.Vector3(M.x,M.y,0);a.unproject(n.object),n.object.position.sub(a).add(e),n.object.updateMatrixWorld(),i=t.length()}else console.warn("WARNING: OrbitControls.js encountered an unknown camera type - zoom to cursor disabled."),n.zoomToCursor=!1;null!==i&&(n.screenSpacePanning?n.target.set(0,0,-1).transformDirection(n.object.matrix).multiplyScalar(i).add(n.object.position):(f.origin.copy(n.object.position),f.direction.set(0,0,-1).transformDirection(n.object.matrix),Math.abs(n.object.up.dot(f.direction))<v?e.lookAt(n.target):(m.setFromNormalAndCoplanarPoint(n.object.up,n.target),f.intersectPlane(m,n.target))))}else n.object instanceof c.OrthographicCamera&&n.object.isOrthographicCamera&&(E=1!==u)&&(n.object.zoom=Math.max(n.minZoom,Math.min(n.maxZoom,n.object.zoom/u)),n.object.updateProjectionMatrix());return u=1,T=!1,!!(E||g.distanceToSquared(n.object.position)>l||8*(1-x.dot(n.object.quaternion))>l)&&(n.dispatchEvent(i),g.copy(n.object.position),x.copy(n.object.quaternion),E=!1,!0)}})(),this.connect=e=>{n.domElement=e,n.domElement.style.touchAction="none",n.domElement.addEventListener("contextmenu",et),n.domElement.addEventListener("pointerdown",q),n.domElement.addEventListener("pointercancel",$),n.domElement.addEventListener("wheel",J)},this.dispose=()=>{var e,t,i,a,o,r;n.domElement&&(n.domElement.style.touchAction="auto"),null==(e=n.domElement)||e.removeEventListener("contextmenu",et),null==(t=n.domElement)||t.removeEventListener("pointerdown",q),null==(i=n.domElement)||i.removeEventListener("pointercancel",$),null==(a=n.domElement)||a.removeEventListener("wheel",J),null==(o=n.domElement)||o.ownerDocument.removeEventListener("pointermove",Q),null==(r=n.domElement)||r.ownerDocument.removeEventListener("pointerup",$),null!==n._domElementKeyEvents&&n._domElementKeyEvents.removeEventListener("keydown",ee)};const n=this,i={type:"change"},a={type:"start"},o={type:"end"},r={NONE:-1,ROTATE:0,DOLLY:1,PAN:2,TOUCH_ROTATE:3,TOUCH_PAN:4,TOUCH_DOLLY_PAN:5,TOUCH_DOLLY_ROTATE:6};let s=r.NONE;const l=1e-6,d=new c.Spherical,h=new c.Spherical;let u=1;const b=new c.Vector3,x=new c.Vector2,y=new c.Vector2,w=new c.Vector2,P=new c.Vector2,S=new c.Vector2,E=new c.Vector2,j=new c.Vector2,A=new c.Vector2,O=new c.Vector2,L=new c.Vector3,M=new c.Vector2;let T=!1;const C=[],N={};function _(){return Math.pow(.95,n.zoomSpeed)}function V(e){n.reverseOrbit||n.reverseHorizontalOrbit?h.theta+=e:h.theta-=e}function z(e){n.reverseOrbit||n.reverseVerticalOrbit?h.phi+=e:h.phi-=e}const U=(()=>{let e=new c.Vector3;return function(t,n){e.setFromMatrixColumn(n,0),e.multiplyScalar(-t),b.add(e)}})(),I=(()=>{let e=new c.Vector3;return function(t,i){!0===n.screenSpacePanning?e.setFromMatrixColumn(i,1):(e.setFromMatrixColumn(i,0),e.crossVectors(n.object.up,e)),e.multiplyScalar(t),b.add(e)}})(),D=(()=>{let e=new c.Vector3;return function(t,i){let a=n.domElement;if(a&&n.object instanceof c.PerspectiveCamera&&n.object.isPerspectiveCamera){let o=n.object.position;e.copy(o).sub(n.target);let r=e.length();U(2*t*(r*=Math.tan(n.object.fov/2*Math.PI/180))/a.clientHeight,n.object.matrix),I(2*i*r/a.clientHeight,n.object.matrix)}else a&&n.object instanceof c.OrthographicCamera&&n.object.isOrthographicCamera?(U(t*(n.object.right-n.object.left)/n.object.zoom/a.clientWidth,n.object.matrix),I(i*(n.object.top-n.object.bottom)/n.object.zoom/a.clientHeight,n.object.matrix)):(console.warn("WARNING: OrbitControls.js encountered an unknown camera type - pan disabled."),n.enablePan=!1)}})();function k(e){n.object instanceof c.PerspectiveCamera&&n.object.isPerspectiveCamera||n.object instanceof c.OrthographicCamera&&n.object.isOrthographicCamera?u=e:(console.warn("WARNING: OrbitControls.js encountered an unknown camera type - dolly/zoom disabled."),n.enableZoom=!1)}function R(e){if(!n.zoomToCursor||!n.domElement)return;T=!0;let t=n.domElement.getBoundingClientRect(),i=e.clientX-t.left,a=e.clientY-t.top,o=t.width,r=t.height;M.x=i/o*2-1,M.y=-(a/r*2)+1,L.set(M.x,M.y,1).unproject(n.object).sub(n.object.position).normalize()}function B(e){return Math.max(n.minDistance,Math.min(n.maxDistance,e))}function H(e){x.set(e.clientX,e.clientY)}function F(e){P.set(e.clientX,e.clientY)}function Y(){if(1==C.length)x.set(C[0].pageX,C[0].pageY);else{let e=.5*(C[0].pageX+C[1].pageX),t=.5*(C[0].pageY+C[1].pageY);x.set(e,t)}}function G(){if(1==C.length)P.set(C[0].pageX,C[0].pageY);else{let e=.5*(C[0].pageX+C[1].pageX),t=.5*(C[0].pageY+C[1].pageY);P.set(e,t)}}function W(){let e=C[0].pageX-C[1].pageX,t=C[0].pageY-C[1].pageY,n=Math.sqrt(e*e+t*t);j.set(0,n)}function X(e){if(1==C.length)y.set(e.pageX,e.pageY);else{let t=ei(e),n=.5*(e.pageX+t.x),i=.5*(e.pageY+t.y);y.set(n,i)}w.subVectors(y,x).multiplyScalar(n.rotateSpeed);let t=n.domElement;t&&(V(2*Math.PI*w.x/t.clientHeight),z(2*Math.PI*w.y/t.clientHeight)),x.copy(y)}function Z(e){if(1==C.length)S.set(e.pageX,e.pageY);else{let t=ei(e),n=.5*(e.pageX+t.x),i=.5*(e.pageY+t.y);S.set(n,i)}E.subVectors(S,P).multiplyScalar(n.panSpeed),D(E.x,E.y),P.copy(S)}function K(e){var t;let i=ei(e),a=e.pageX-i.x,o=e.pageY-i.y,r=Math.sqrt(a*a+o*o);A.set(0,r),O.set(0,Math.pow(A.y/j.y,n.zoomSpeed)),t=O.y,k(u/t),j.copy(A)}function q(e){var t,i,o;!1!==n.enabled&&(0===C.length&&(null==(t=n.domElement)||t.ownerDocument.addEventListener("pointermove",Q),null==(i=n.domElement)||i.ownerDocument.addEventListener("pointerup",$)),o=e,C.push(o),"touch"===e.pointerType?function(e){switch(en(e),C.length){case 1:switch(n.touches.ONE){case c.TOUCH.ROTATE:if(!1===n.enableRotate)return;Y(),s=r.TOUCH_ROTATE;break;case c.TOUCH.PAN:if(!1===n.enablePan)return;G(),s=r.TOUCH_PAN;break;default:s=r.NONE}break;case 2:switch(n.touches.TWO){case c.TOUCH.DOLLY_PAN:if(!1===n.enableZoom&&!1===n.enablePan)return;n.enableZoom&&W(),n.enablePan&&G(),s=r.TOUCH_DOLLY_PAN;break;case c.TOUCH.DOLLY_ROTATE:if(!1===n.enableZoom&&!1===n.enableRotate)return;n.enableZoom&&W(),n.enableRotate&&Y(),s=r.TOUCH_DOLLY_ROTATE;break;default:s=r.NONE}break;default:s=r.NONE}s!==r.NONE&&n.dispatchEvent(a)}(e):function(e){let t;switch(e.button){case 0:t=n.mouseButtons.LEFT;break;case 1:t=n.mouseButtons.MIDDLE;break;case 2:t=n.mouseButtons.RIGHT;break;default:t=-1}switch(t){case c.MOUSE.DOLLY:if(!1===n.enableZoom)return;R(e),j.set(e.clientX,e.clientY),s=r.DOLLY;break;case c.MOUSE.ROTATE:if(e.ctrlKey||e.metaKey||e.shiftKey){if(!1===n.enablePan)return;F(e),s=r.PAN}else{if(!1===n.enableRotate)return;H(e),s=r.ROTATE}break;case c.MOUSE.PAN:if(e.ctrlKey||e.metaKey||e.shiftKey){if(!1===n.enableRotate)return;H(e),s=r.ROTATE}else{if(!1===n.enablePan)return;F(e),s=r.PAN}break;default:s=r.NONE}s!==r.NONE&&n.dispatchEvent(a)}(e))}function Q(e){!1!==n.enabled&&("touch"===e.pointerType?function(e){switch(en(e),s){case r.TOUCH_ROTATE:if(!1===n.enableRotate)return;X(e),n.update();break;case r.TOUCH_PAN:if(!1===n.enablePan)return;Z(e),n.update();break;case r.TOUCH_DOLLY_PAN:if(!1===n.enableZoom&&!1===n.enablePan)return;n.enableZoom&&K(e),n.enablePan&&Z(e),n.update();break;case r.TOUCH_DOLLY_ROTATE:if(!1===n.enableZoom&&!1===n.enableRotate)return;n.enableZoom&&K(e),n.enableRotate&&X(e),n.update();break;default:s=r.NONE}}(e):function(e){if(!1!==n.enabled)switch(s){case r.ROTATE:let t;if(!1===n.enableRotate)return;y.set(e.clientX,e.clientY),w.subVectors(y,x).multiplyScalar(n.rotateSpeed),(t=n.domElement)&&(V(2*Math.PI*w.x/t.clientHeight),z(2*Math.PI*w.y/t.clientHeight)),x.copy(y),n.update();break;case r.DOLLY:var i,a;if(!1===n.enableZoom)return;(A.set(e.clientX,e.clientY),O.subVectors(A,j),O.y>0)?(i=_(),k(u/i)):O.y<0&&(a=_(),k(u*a)),j.copy(A),n.update();break;case r.PAN:if(!1===n.enablePan)return;S.set(e.clientX,e.clientY),E.subVectors(S,P).multiplyScalar(n.panSpeed),D(E.x,E.y),P.copy(S),n.update()}}(e))}function $(e){var t,i,a;(function(e){delete N[e.pointerId];for(let t=0;t<C.length;t++)if(C[t].pointerId==e.pointerId)return void C.splice(t,1)})(e),0===C.length&&(null==(t=n.domElement)||t.releasePointerCapture(e.pointerId),null==(i=n.domElement)||i.ownerDocument.removeEventListener("pointermove",Q),null==(a=n.domElement)||a.ownerDocument.removeEventListener("pointerup",$)),n.dispatchEvent(o),s=r.NONE}function J(e){if(!1!==n.enabled&&!1!==n.enableZoom&&(s===r.NONE||s===r.ROTATE)){var t,i;e.preventDefault(),n.dispatchEvent(a),(R(e),e.deltaY<0)?(t=_(),k(u*t)):e.deltaY>0&&(i=_(),k(u/i)),n.update(),n.dispatchEvent(o)}}function ee(e){if(!1!==n.enabled&&!1!==n.enablePan){let t=!1;switch(e.code){case n.keys.UP:D(0,n.keyPanSpeed),t=!0;break;case n.keys.BOTTOM:D(0,-n.keyPanSpeed),t=!0;break;case n.keys.LEFT:D(n.keyPanSpeed,0),t=!0;break;case n.keys.RIGHT:D(-n.keyPanSpeed,0),t=!0}t&&(e.preventDefault(),n.update())}}function et(e){!1!==n.enabled&&e.preventDefault()}function en(e){let t=N[e.pointerId];void 0===t&&(t=new c.Vector2,N[e.pointerId]=t),t.set(e.pageX,e.pageY)}function ei(e){return N[(e.pointerId===C[0].pointerId?C[1]:C[0]).pointerId]}this.dollyIn=(e=_())=>{k(u*e),n.update()},this.dollyOut=(e=_())=>{k(u/e),n.update()},this.getScale=()=>u,this.setScale=e=>{k(e),n.update()},this.getZoomScale=()=>_(),void 0!==t&&this.connect(t),this.update()}}let x=a.forwardRef(({makeDefault:e,camera:t,regress:n,domElement:i,enableDamping:o=!0,keyEvents:c=!1,onChange:d,onStart:h,onEnd:u,...p},f)=>{let m=(0,r.useThree)(e=>e.invalidate),v=(0,r.useThree)(e=>e.camera),g=(0,r.useThree)(e=>e.gl),x=(0,r.useThree)(e=>e.events),y=(0,r.useThree)(e=>e.setEvents),w=(0,r.useThree)(e=>e.set),P=(0,r.useThree)(e=>e.get),S=(0,r.useThree)(e=>e.performance),E=t||v,j=i||x.connected||g.domElement,A=a.useMemo(()=>new b(E),[E]);return(0,s.useFrame)(()=>{A.enabled&&A.update()},-1),a.useEffect(()=>(c&&A.connect(!0===c?j:c),A.connect(j),()=>void A.dispose()),[c,j,n,A,m]),a.useEffect(()=>{let e=e=>{m(),n&&S.regress(),d&&d(e)},t=e=>{h&&h(e)},i=e=>{u&&u(e)};return A.addEventListener("change",e),A.addEventListener("start",t),A.addEventListener("end",i),()=>{A.removeEventListener("start",t),A.removeEventListener("end",i),A.removeEventListener("change",e)}},[d,h,u,A,m,y]),a.useEffect(()=>{if(e){let e=P().controls;return w({controls:A}),()=>w({controls:e})}},[e,A]),a.createElement("primitive",(0,l.default)({ref:f,object:A,enableDamping:o},p))});var y=c,w=c;let P=new w.Box3,S=new w.Vector3;class E extends w.InstancedBufferGeometry{constructor(){super(),this.isLineSegmentsGeometry=!0,this.type="LineSegmentsGeometry",this.setIndex([0,2,1,2,3,1,2,4,3,4,5,3,4,6,5,6,7,5]),this.setAttribute("position",new w.Float32BufferAttribute([-1,2,0,1,2,0,-1,1,0,1,1,0,-1,0,0,1,0,0,-1,-1,0,1,-1,0],3)),this.setAttribute("uv",new w.Float32BufferAttribute([-1,2,1,2,-1,1,1,1,-1,-1,1,-1,-1,-2,1,-2],2))}applyMatrix4(e){let t=this.attributes.instanceStart,n=this.attributes.instanceEnd;return void 0!==t&&(t.applyMatrix4(e),n.applyMatrix4(e),t.needsUpdate=!0),null!==this.boundingBox&&this.computeBoundingBox(),null!==this.boundingSphere&&this.computeBoundingSphere(),this}setPositions(e){let t;e instanceof Float32Array?t=e:Array.isArray(e)&&(t=new Float32Array(e));let n=new w.InstancedInterleavedBuffer(t,6,1);return this.setAttribute("instanceStart",new w.InterleavedBufferAttribute(n,3,0)),this.setAttribute("instanceEnd",new w.InterleavedBufferAttribute(n,3,3)),this.computeBoundingBox(),this.computeBoundingSphere(),this}setColors(e,t=3){let n;e instanceof Float32Array?n=e:Array.isArray(e)&&(n=new Float32Array(e));let i=new w.InstancedInterleavedBuffer(n,2*t,1);return this.setAttribute("instanceColorStart",new w.InterleavedBufferAttribute(i,t,0)),this.setAttribute("instanceColorEnd",new w.InterleavedBufferAttribute(i,t,t)),this}fromWireframeGeometry(e){return this.setPositions(e.attributes.position.array),this}fromEdgesGeometry(e){return this.setPositions(e.attributes.position.array),this}fromMesh(e){return this.fromWireframeGeometry(new w.WireframeGeometry(e.geometry)),this}fromLineSegments(e){let t=e.geometry;return this.setPositions(t.attributes.position.array),this}computeBoundingBox(){null===this.boundingBox&&(this.boundingBox=new w.Box3);let e=this.attributes.instanceStart,t=this.attributes.instanceEnd;void 0!==e&&void 0!==t&&(this.boundingBox.setFromBufferAttribute(e),P.setFromBufferAttribute(t),this.boundingBox.union(P))}computeBoundingSphere(){null===this.boundingSphere&&(this.boundingSphere=new w.Sphere),null===this.boundingBox&&this.computeBoundingBox();let e=this.attributes.instanceStart,t=this.attributes.instanceEnd;if(void 0!==e&&void 0!==t){let n=this.boundingSphere.center;this.boundingBox.getCenter(n);let i=0;for(let a=0,o=e.count;a<o;a++)S.fromBufferAttribute(e,a),i=Math.max(i,n.distanceToSquared(S)),S.fromBufferAttribute(t,a),i=Math.max(i,n.distanceToSquared(S));this.boundingSphere.radius=Math.sqrt(i),isNaN(this.boundingSphere.radius)&&console.error("THREE.LineSegmentsGeometry.computeBoundingSphere(): Computed radius is NaN. The instanced position data is likely to have NaN values.",this)}}toJSON(){}applyMatrix(e){return console.warn("THREE.LineSegmentsGeometry: applyMatrix() has been renamed to applyMatrix4()."),this.applyMatrix4(e)}}var j=c,A=e.i(41245),O=e.i(31566);class L extends j.ShaderMaterial{constructor(e){super({type:"LineMaterial",uniforms:j.UniformsUtils.clone(j.UniformsUtils.merge([A.UniformsLib.common,A.UniformsLib.fog,{worldUnits:{value:1},linewidth:{value:1},resolution:{value:new j.Vector2(1,1)},dashOffset:{value:0},dashScale:{value:1},dashSize:{value:1},gapSize:{value:1}}])),vertexShader:`
				#include <common>
				#include <fog_pars_vertex>
				#include <logdepthbuf_pars_vertex>
				#include <clipping_planes_pars_vertex>

				uniform float linewidth;
				uniform vec2 resolution;

				attribute vec3 instanceStart;
				attribute vec3 instanceEnd;

				#ifdef USE_COLOR
					#ifdef USE_LINE_COLOR_ALPHA
						varying vec4 vLineColor;
						attribute vec4 instanceColorStart;
						attribute vec4 instanceColorEnd;
					#else
						varying vec3 vLineColor;
						attribute vec3 instanceColorStart;
						attribute vec3 instanceColorEnd;
					#endif
				#endif

				#ifdef WORLD_UNITS

					varying vec4 worldPos;
					varying vec3 worldStart;
					varying vec3 worldEnd;

					#ifdef USE_DASH

						varying vec2 vUv;

					#endif

				#else

					varying vec2 vUv;

				#endif

				#ifdef USE_DASH

					uniform float dashScale;
					attribute float instanceDistanceStart;
					attribute float instanceDistanceEnd;
					varying float vLineDistance;

				#endif

				void trimSegment( const in vec4 start, inout vec4 end ) {

					// trim end segment so it terminates between the camera plane and the near plane

					// conservative estimate of the near plane
					float a = projectionMatrix[ 2 ][ 2 ]; // 3nd entry in 3th column
					float b = projectionMatrix[ 3 ][ 2 ]; // 3nd entry in 4th column
					float nearEstimate = - 0.5 * b / a;

					float alpha = ( nearEstimate - start.z ) / ( end.z - start.z );

					end.xyz = mix( start.xyz, end.xyz, alpha );

				}

				void main() {

					#ifdef USE_COLOR

						vLineColor = ( position.y < 0.5 ) ? instanceColorStart : instanceColorEnd;

					#endif

					#ifdef USE_DASH

						vLineDistance = ( position.y < 0.5 ) ? dashScale * instanceDistanceStart : dashScale * instanceDistanceEnd;
						vUv = uv;

					#endif

					float aspect = resolution.x / resolution.y;

					// camera space
					vec4 start = modelViewMatrix * vec4( instanceStart, 1.0 );
					vec4 end = modelViewMatrix * vec4( instanceEnd, 1.0 );

					#ifdef WORLD_UNITS

						worldStart = start.xyz;
						worldEnd = end.xyz;

					#else

						vUv = uv;

					#endif

					// special case for perspective projection, and segments that terminate either in, or behind, the camera plane
					// clearly the gpu firmware has a way of addressing this issue when projecting into ndc space
					// but we need to perform ndc-space calculations in the shader, so we must address this issue directly
					// perhaps there is a more elegant solution -- WestLangley

					bool perspective = ( projectionMatrix[ 2 ][ 3 ] == - 1.0 ); // 4th entry in the 3rd column

					if ( perspective ) {

						if ( start.z < 0.0 && end.z >= 0.0 ) {

							trimSegment( start, end );

						} else if ( end.z < 0.0 && start.z >= 0.0 ) {

							trimSegment( end, start );

						}

					}

					// clip space
					vec4 clipStart = projectionMatrix * start;
					vec4 clipEnd = projectionMatrix * end;

					// ndc space
					vec3 ndcStart = clipStart.xyz / clipStart.w;
					vec3 ndcEnd = clipEnd.xyz / clipEnd.w;

					// direction
					vec2 dir = ndcEnd.xy - ndcStart.xy;

					// account for clip-space aspect ratio
					dir.x *= aspect;
					dir = normalize( dir );

					#ifdef WORLD_UNITS

						// get the offset direction as perpendicular to the view vector
						vec3 worldDir = normalize( end.xyz - start.xyz );
						vec3 offset;
						if ( position.y < 0.5 ) {

							offset = normalize( cross( start.xyz, worldDir ) );

						} else {

							offset = normalize( cross( end.xyz, worldDir ) );

						}

						// sign flip
						if ( position.x < 0.0 ) offset *= - 1.0;

						float forwardOffset = dot( worldDir, vec3( 0.0, 0.0, 1.0 ) );

						// don't extend the line if we're rendering dashes because we
						// won't be rendering the endcaps
						#ifndef USE_DASH

							// extend the line bounds to encompass  endcaps
							start.xyz += - worldDir * linewidth * 0.5;
							end.xyz += worldDir * linewidth * 0.5;

							// shift the position of the quad so it hugs the forward edge of the line
							offset.xy -= dir * forwardOffset;
							offset.z += 0.5;

						#endif

						// endcaps
						if ( position.y > 1.0 || position.y < 0.0 ) {

							offset.xy += dir * 2.0 * forwardOffset;

						}

						// adjust for linewidth
						offset *= linewidth * 0.5;

						// set the world position
						worldPos = ( position.y < 0.5 ) ? start : end;
						worldPos.xyz += offset;

						// project the worldpos
						vec4 clip = projectionMatrix * worldPos;

						// shift the depth of the projected points so the line
						// segments overlap neatly
						vec3 clipPose = ( position.y < 0.5 ) ? ndcStart : ndcEnd;
						clip.z = clipPose.z * clip.w;

					#else

						vec2 offset = vec2( dir.y, - dir.x );
						// undo aspect ratio adjustment
						dir.x /= aspect;
						offset.x /= aspect;

						// sign flip
						if ( position.x < 0.0 ) offset *= - 1.0;

						// endcaps
						if ( position.y < 0.0 ) {

							offset += - dir;

						} else if ( position.y > 1.0 ) {

							offset += dir;

						}

						// adjust for linewidth
						offset *= linewidth;

						// adjust for clip-space to screen-space conversion // maybe resolution should be based on viewport ...
						offset /= resolution.y;

						// select end
						vec4 clip = ( position.y < 0.5 ) ? clipStart : clipEnd;

						// back to clip space
						offset *= clip.w;

						clip.xy += offset;

					#endif

					gl_Position = clip;

					vec4 mvPosition = ( position.y < 0.5 ) ? start : end; // this is an approximation

					#include <logdepthbuf_vertex>
					#include <clipping_planes_vertex>
					#include <fog_vertex>

				}
			`,fragmentShader:`
				uniform vec3 diffuse;
				uniform float opacity;
				uniform float linewidth;

				#ifdef USE_DASH

					uniform float dashOffset;
					uniform float dashSize;
					uniform float gapSize;

				#endif

				varying float vLineDistance;

				#ifdef WORLD_UNITS

					varying vec4 worldPos;
					varying vec3 worldStart;
					varying vec3 worldEnd;

					#ifdef USE_DASH

						varying vec2 vUv;

					#endif

				#else

					varying vec2 vUv;

				#endif

				#include <common>
				#include <fog_pars_fragment>
				#include <logdepthbuf_pars_fragment>
				#include <clipping_planes_pars_fragment>

				#ifdef USE_COLOR
					#ifdef USE_LINE_COLOR_ALPHA
						varying vec4 vLineColor;
					#else
						varying vec3 vLineColor;
					#endif
				#endif

				vec2 closestLineToLine(vec3 p1, vec3 p2, vec3 p3, vec3 p4) {

					float mua;
					float mub;

					vec3 p13 = p1 - p3;
					vec3 p43 = p4 - p3;

					vec3 p21 = p2 - p1;

					float d1343 = dot( p13, p43 );
					float d4321 = dot( p43, p21 );
					float d1321 = dot( p13, p21 );
					float d4343 = dot( p43, p43 );
					float d2121 = dot( p21, p21 );

					float denom = d2121 * d4343 - d4321 * d4321;

					float numer = d1343 * d4321 - d1321 * d4343;

					mua = numer / denom;
					mua = clamp( mua, 0.0, 1.0 );
					mub = ( d1343 + d4321 * ( mua ) ) / d4343;
					mub = clamp( mub, 0.0, 1.0 );

					return vec2( mua, mub );

				}

				void main() {

					#include <clipping_planes_fragment>

					#ifdef USE_DASH

						if ( vUv.y < - 1.0 || vUv.y > 1.0 ) discard; // discard endcaps

						if ( mod( vLineDistance + dashOffset, dashSize + gapSize ) > dashSize ) discard; // todo - FIX

					#endif

					float alpha = opacity;

					#ifdef WORLD_UNITS

						// Find the closest points on the view ray and the line segment
						vec3 rayEnd = normalize( worldPos.xyz ) * 1e5;
						vec3 lineDir = worldEnd - worldStart;
						vec2 params = closestLineToLine( worldStart, worldEnd, vec3( 0.0, 0.0, 0.0 ), rayEnd );

						vec3 p1 = worldStart + lineDir * params.x;
						vec3 p2 = rayEnd * params.y;
						vec3 delta = p1 - p2;
						float len = length( delta );
						float norm = len / linewidth;

						#ifndef USE_DASH

							#ifdef USE_ALPHA_TO_COVERAGE

								float dnorm = fwidth( norm );
								alpha = 1.0 - smoothstep( 0.5 - dnorm, 0.5 + dnorm, norm );

							#else

								if ( norm > 0.5 ) {

									discard;

								}

							#endif

						#endif

					#else

						#ifdef USE_ALPHA_TO_COVERAGE

							// artifacts appear on some hardware if a derivative is taken within a conditional
							float a = vUv.x;
							float b = ( vUv.y > 0.0 ) ? vUv.y - 1.0 : vUv.y + 1.0;
							float len2 = a * a + b * b;
							float dlen = fwidth( len2 );

							if ( abs( vUv.y ) > 1.0 ) {

								alpha = 1.0 - smoothstep( 1.0 - dlen, 1.0 + dlen, len2 );

							}

						#else

							if ( abs( vUv.y ) > 1.0 ) {

								float a = vUv.x;
								float b = ( vUv.y > 0.0 ) ? vUv.y - 1.0 : vUv.y + 1.0;
								float len2 = a * a + b * b;

								if ( len2 > 1.0 ) discard;

							}

						#endif

					#endif

					vec4 diffuseColor = vec4( diffuse, alpha );
					#ifdef USE_COLOR
						#ifdef USE_LINE_COLOR_ALPHA
							diffuseColor *= vLineColor;
						#else
							diffuseColor.rgb *= vLineColor;
						#endif
					#endif

					#include <logdepthbuf_fragment>

					gl_FragColor = diffuseColor;

					#include <tonemapping_fragment>
					#include <${O.version>=154?"colorspace_fragment":"encodings_fragment"}>
					#include <fog_fragment>
					#include <premultiplied_alpha_fragment>

				}
			`,clipping:!0}),this.isLineMaterial=!0,this.onBeforeCompile=function(){this.transparent?this.defines.USE_LINE_COLOR_ALPHA="1":delete this.defines.USE_LINE_COLOR_ALPHA},Object.defineProperties(this,{color:{enumerable:!0,get:function(){return this.uniforms.diffuse.value},set:function(e){this.uniforms.diffuse.value=e}},worldUnits:{enumerable:!0,get:function(){return"WORLD_UNITS"in this.defines},set:function(e){!0===e?this.defines.WORLD_UNITS="":delete this.defines.WORLD_UNITS}},linewidth:{enumerable:!0,get:function(){return this.uniforms.linewidth.value},set:function(e){this.uniforms.linewidth.value=e}},dashed:{enumerable:!0,get:function(){return"USE_DASH"in this.defines},set(e){!!e!="USE_DASH"in this.defines&&(this.needsUpdate=!0),!0===e?this.defines.USE_DASH="":delete this.defines.USE_DASH}},dashScale:{enumerable:!0,get:function(){return this.uniforms.dashScale.value},set:function(e){this.uniforms.dashScale.value=e}},dashSize:{enumerable:!0,get:function(){return this.uniforms.dashSize.value},set:function(e){this.uniforms.dashSize.value=e}},dashOffset:{enumerable:!0,get:function(){return this.uniforms.dashOffset.value},set:function(e){this.uniforms.dashOffset.value=e}},gapSize:{enumerable:!0,get:function(){return this.uniforms.gapSize.value},set:function(e){this.uniforms.gapSize.value=e}},opacity:{enumerable:!0,get:function(){return this.uniforms.opacity.value},set:function(e){this.uniforms.opacity.value=e}},resolution:{enumerable:!0,get:function(){return this.uniforms.resolution.value},set:function(e){this.uniforms.resolution.value.copy(e)}},alphaToCoverage:{enumerable:!0,get:function(){return"USE_ALPHA_TO_COVERAGE"in this.defines},set:function(e){!!e!="USE_ALPHA_TO_COVERAGE"in this.defines&&(this.needsUpdate=!0),!0===e?(this.defines.USE_ALPHA_TO_COVERAGE="",this.extensions.derivatives=!0):(delete this.defines.USE_ALPHA_TO_COVERAGE,this.extensions.derivatives=!1)}}}),this.setValues(e)}}let M=O.version>=125?"uv1":"uv2",T=new y.Vector4,C=new y.Vector3,N=new y.Vector3,_=new y.Vector4,V=new y.Vector4,z=new y.Vector4,U=new y.Vector3,I=new y.Matrix4,D=new y.Line3,k=new y.Vector3,R=new y.Box3,B=new y.Sphere,H=new y.Vector4;function F(e,t,i){return H.set(0,0,-t,1).applyMatrix4(e.projectionMatrix),H.multiplyScalar(1/H.w),H.x=n/i.width,H.y=n/i.height,H.applyMatrix4(e.projectionMatrixInverse),H.multiplyScalar(1/H.w),Math.abs(Math.max(H.x,H.y))}class Y extends y.Mesh{constructor(e=new E,t=new L({color:0xffffff*Math.random()})){super(e,t),this.isLineSegments2=!0,this.type="LineSegments2"}computeLineDistances(){let e=this.geometry,t=e.attributes.instanceStart,n=e.attributes.instanceEnd,i=new Float32Array(2*t.count);for(let e=0,a=0,o=t.count;e<o;e++,a+=2)C.fromBufferAttribute(t,e),N.fromBufferAttribute(n,e),i[a]=0===a?0:i[a-1],i[a+1]=i[a]+C.distanceTo(N);let a=new y.InstancedInterleavedBuffer(i,2,1);return e.setAttribute("instanceDistanceStart",new y.InterleavedBufferAttribute(a,1,0)),e.setAttribute("instanceDistanceEnd",new y.InterleavedBufferAttribute(a,1,1)),this}raycast(e,i){let a,o,r=this.material.worldUnits,s=e.camera;null!==s||r||console.error('LineSegments2: "Raycaster.camera" needs to be set in order to raycast against LineSegments2 while worldUnits is set to false.');let l=void 0!==e.params.Line2&&e.params.Line2.threshold||0;t=e.ray;let c=this.matrixWorld,d=this.geometry,h=this.material;if(n=h.linewidth+l,null===d.boundingSphere&&d.computeBoundingSphere(),B.copy(d.boundingSphere).applyMatrix4(c),r)a=.5*n;else{let e=Math.max(s.near,B.distanceToPoint(t.origin));a=F(s,e,h.resolution)}if(B.radius+=a,!1!==t.intersectsSphere(B)){if(null===d.boundingBox&&d.computeBoundingBox(),R.copy(d.boundingBox).applyMatrix4(c),r)o=.5*n;else{let e=Math.max(s.near,R.distanceToPoint(t.origin));o=F(s,e,h.resolution)}R.expandByScalar(o),!1!==t.intersectsBox(R)&&(r?function(e,i){let a=e.matrixWorld,o=e.geometry,r=o.attributes.instanceStart,s=o.attributes.instanceEnd,l=Math.min(o.instanceCount,r.count);for(let o=0;o<l;o++){D.start.fromBufferAttribute(r,o),D.end.fromBufferAttribute(s,o),D.applyMatrix4(a);let l=new y.Vector3,c=new y.Vector3;t.distanceSqToSegment(D.start,D.end,c,l),c.distanceTo(l)<.5*n&&i.push({point:c,pointOnLine:l,distance:t.origin.distanceTo(c),object:e,face:null,faceIndex:o,uv:null,[M]:null})}}(this,i):function(e,i,a){let o=i.projectionMatrix,r=e.material.resolution,s=e.matrixWorld,l=e.geometry,c=l.attributes.instanceStart,d=l.attributes.instanceEnd,h=Math.min(l.instanceCount,c.count),u=-i.near;t.at(1,z),z.w=1,z.applyMatrix4(i.matrixWorldInverse),z.applyMatrix4(o),z.multiplyScalar(1/z.w),z.x*=r.x/2,z.y*=r.y/2,z.z=0,U.copy(z),I.multiplyMatrices(i.matrixWorldInverse,s);for(let i=0;i<h;i++){if(_.fromBufferAttribute(c,i),V.fromBufferAttribute(d,i),_.w=1,V.w=1,_.applyMatrix4(I),V.applyMatrix4(I),_.z>u&&V.z>u)continue;if(_.z>u){let e=_.z-V.z,t=(_.z-u)/e;_.lerp(V,t)}else if(V.z>u){let e=V.z-_.z,t=(V.z-u)/e;V.lerp(_,t)}_.applyMatrix4(o),V.applyMatrix4(o),_.multiplyScalar(1/_.w),V.multiplyScalar(1/V.w),_.x*=r.x/2,_.y*=r.y/2,V.x*=r.x/2,V.y*=r.y/2,D.start.copy(_),D.start.z=0,D.end.copy(V),D.end.z=0;let l=D.closestPointToPointParameter(U,!0);D.at(l,k);let h=y.MathUtils.lerp(_.z,V.z,l),p=h>=-1&&h<=1,f=U.distanceTo(k)<.5*n;if(p&&f){D.start.fromBufferAttribute(c,i),D.end.fromBufferAttribute(d,i),D.start.applyMatrix4(s),D.end.applyMatrix4(s);let n=new y.Vector3,o=new y.Vector3;t.distanceSqToSegment(D.start,D.end,o,n),a.push({point:o,pointOnLine:n,distance:t.origin.distanceTo(o),object:e,face:null,faceIndex:i,uv:null,[M]:null})}}}(this,s,i))}}onBeforeRender(e){let t=this.material.uniforms;t&&t.resolution&&(e.getViewport(T),this.material.uniforms.resolution.value.set(T.z,T.w))}}class G extends E{constructor(){super(),this.isLineGeometry=!0,this.type="LineGeometry"}setPositions(e){let t=e.length-3,n=new Float32Array(2*t);for(let i=0;i<t;i+=3)n[2*i]=e[i],n[2*i+1]=e[i+1],n[2*i+2]=e[i+2],n[2*i+3]=e[i+3],n[2*i+4]=e[i+4],n[2*i+5]=e[i+5];return super.setPositions(n),this}setColors(e,t=3){let n=e.length-t,i=new Float32Array(2*n);if(3===t)for(let a=0;a<n;a+=t)i[2*a]=e[a],i[2*a+1]=e[a+1],i[2*a+2]=e[a+2],i[2*a+3]=e[a+3],i[2*a+4]=e[a+4],i[2*a+5]=e[a+5];else for(let a=0;a<n;a+=t)i[2*a]=e[a],i[2*a+1]=e[a+1],i[2*a+2]=e[a+2],i[2*a+3]=e[a+3],i[2*a+4]=e[a+4],i[2*a+5]=e[a+5],i[2*a+6]=e[a+6],i[2*a+7]=e[a+7];return super.setColors(i,t),this}fromLine(e){let t=e.geometry;return this.setPositions(t.attributes.position.array),this}}class W extends Y{constructor(e=new G,t=new L({color:0xffffff*Math.random()})){super(e,t),this.isLine2=!0,this.type="Line2"}}let X=a.forwardRef(function({points:e,color:t=0xffffff,vertexColors:n,linewidth:i,lineWidth:o,segments:s,dashed:d,...h},u){var p,f;let m=(0,r.useThree)(e=>e.size),v=a.useMemo(()=>s?new Y:new W,[s]),[g]=a.useState(()=>new L),b=(null==n||null==(p=n[0])?void 0:p.length)===4?4:3,x=a.useMemo(()=>{let i=s?new E:new G,a=e.map(e=>{let t=Array.isArray(e);return e instanceof c.Vector3||e instanceof c.Vector4?[e.x,e.y,e.z]:e instanceof c.Vector2?[e.x,e.y,0]:t&&3===e.length?[e[0],e[1],e[2]]:t&&2===e.length?[e[0],e[1],0]:e});if(i.setPositions(a.flat()),n){t=0xffffff;let e=n.map(e=>e instanceof c.Color?e.toArray():e);i.setColors(e.flat(),b)}return i},[e,s,n,b]);return a.useLayoutEffect(()=>{v.computeLineDistances()},[e,v]),a.useLayoutEffect(()=>{d?g.defines.USE_DASH="":delete g.defines.USE_DASH,g.needsUpdate=!0},[d,g]),a.useEffect(()=>()=>{x.dispose(),g.dispose()},[x]),a.createElement("primitive",(0,l.default)({object:v,ref:u},h),a.createElement("primitive",{object:x,attach:"geometry"}),a.createElement("primitive",(0,l.default)({object:g,attach:"material",color:t,vertexColors:!!n,resolution:[m.width,m.height],linewidth:null!=(f=null!=i?i:o)?f:1,dashed:d,transparent:4===b},h)))});var Z=e.i(35338);class K{paths=new Map;activePath=null;rafId=null;createPath(e){this.paths.set(e.id,e),console.log(`[CameraPathManager] Created path: ${e.name}`)}deletePath(e){this.paths.delete(e),this.activePath?.path.id===e&&this.stop()}getPath(e){return this.paths.get(e)}getAllPaths(){return Array.from(this.paths.values())}play(e,t,n){let i=this.paths.get(e);if(!i)return void console.error(`[CameraPathManager] Path not found: ${e}`);this.stop(),this.activePath={path:i,currentProgress:n?.startProgress||0,isPlaying:!0,isPaused:!1,startTime:performance.now()-(n?.startProgress||0)*i.duration,loop:n?.loop||!1,loopCount:n?.loopCount||1/0,currentLoop:0};let a=()=>{if(!this.activePath||!this.activePath.isPlaying)return;let e=(performance.now()-this.activePath.startTime)/this.activePath.path.duration;if(e>=1)if(this.activePath.loop){if(this.activePath.currentLoop++,this.activePath.currentLoop>=this.activePath.loopCount)return void this.stop();this.activePath.startTime=performance.now(),e=0}else e=1,this.activePath.isPlaying=!1;this.activePath.currentProgress=e,t(this.getCameraStateAtProgress(this.activePath.path,e)),this.activePath.isPlaying&&(this.rafId=requestAnimationFrame(a))};this.rafId=requestAnimationFrame(a)}pause(){this.activePath&&(this.activePath.isPaused=!0,this.activePath.isPlaying=!1,null!==this.rafId&&(cancelAnimationFrame(this.rafId),this.rafId=null))}resume(){this.activePath&&this.activePath.isPaused&&(this.activePath.isPaused=!1,this.activePath.isPlaying=!0,this.activePath.startTime=performance.now()-this.activePath.currentProgress*this.activePath.path.duration,this.play(this.activePath.path.id,()=>{},{startProgress:this.activePath.currentProgress}))}stop(){null!==this.rafId&&(cancelAnimationFrame(this.rafId),this.rafId=null),this.activePath=null}seek(e,t){this.activePath&&(this.activePath.currentProgress=Math.max(0,Math.min(1,e)),this.activePath.startTime=performance.now()-this.activePath.currentProgress*this.activePath.path.duration,t(this.getCameraStateAtProgress(this.activePath.path,this.activePath.currentProgress)))}getCameraStateAtProgress(e,t){if(0===e.points.length)return{position:new c.Vector3(0,0,10),lookAt:new c.Vector3(0,0,0),fov:75,roll:0,up:new c.Vector3(0,1,0)};if(1===e.points.length){let t=e.points[0];return{position:t.position.clone(),lookAt:t.lookAt?.clone()||new c.Vector3(0,0,0),fov:t.fov||75,roll:t.roll||0,up:new c.Vector3(0,1,0)}}let n=this.getPositionOnPath(e,t),i=this.getLookAtOnPath(e,t),a=this.getFOVOnPath(e,t),o=this.getRollOnPath(e,t),r=this.calculateUpVector(n,i,o);return{position:n,lookAt:i,fov:a,roll:o,up:r}}getPositionOnPath(e,t){let n=e.points,i=t*(e.closed?n.length:n.length-1),a=Math.floor(i),o=n[a%n.length],r=n[(a+1)%n.length],s=o.handleOut||o.position.clone().add(new c.Vector3(1,0,0)),l=r.handleIn||r.position.clone().add(new c.Vector3(-1,0,0));return this.cubicBezier(o.position,s,l,r.position,i-a)}getLookAtOnPath(e,t){let n=e.points,i=t*(e.closed?n.length:n.length-1),a=Math.floor(i),o=n[a%n.length],r=n[(a+1)%n.length],s=o.lookAt||new c.Vector3(0,0,0),l=r.lookAt||new c.Vector3(0,0,0);return new c.Vector3().lerpVectors(s,l,i-a)}getFOVOnPath(e,t){let n=e.points,i=t*(e.closed?n.length:n.length-1),a=Math.floor(i),o=n[a%n.length],r=n[(a+1)%n.length],s=o.fov||75;return s+((r.fov||75)-s)*(i-a)}getRollOnPath(e,t){let n=e.points,i=t*(e.closed?n.length:n.length-1),a=Math.floor(i),o=n[a%n.length],r=n[(a+1)%n.length],s=o.roll||0;return s+((r.roll||0)-s)*(i-a)}calculateUpVector(e,t,n){let i=new c.Vector3(0,1,0);if(0===n)return i;let a=new c.Vector3().subVectors(t,e).normalize(),o=new c.Vector3().crossVectors(i,a).normalize(),r=n*Math.PI/180,s=new c.Vector3;return s.copy(i).multiplyScalar(Math.cos(r)),s.addScaledVector(o,Math.sin(r)),s.normalize()}cubicBezier(e,t,n,i,a){let o=a*a,r=o*a,s=1-a,l=s*s,d=l*s,h=new c.Vector3;return h.x=d*e.x+3*l*a*t.x+3*s*o*n.x+r*i.x,h.y=d*e.y+3*l*a*t.y+3*s*o*n.y+r*i.y,h.z=d*e.z+3*l*a*t.z+3*s*o*n.z+r*i.z,h}getActivePathState(){return this.activePath}isPlaying(){return this.activePath?.isPlaying||!1}getCurrentProgress(){return this.activePath?.currentProgress||0}generatePreviewPoints(e,t=100){let n=[];for(let i=0;i<t;i++){let a=i/(t-1);n.push(this.getPositionOnPath(e,a))}return n}calculatePathLength(e,t=100){let n=0,i=this.getPositionOnPath(e,0);for(let a=1;a<t;a++){let o=a/(t-1),r=this.getPositionOnPath(e,o);n+=i.distanceTo(r),i=r}return n}dispose(){this.stop(),this.paths.clear()}}function q({pathManager:e,isPlaying:t}){let{camera:n}=(0,r.useThree)(),i=(0,a.useRef)(n);return(0,s.useFrame)(()=>{if(!t)return;let n=e.getActivePathState();if(!n)return;let a=e.getCameraStateAtProgress(n.path,n.currentProgress);i.current.position.copy(a.position),i.current.lookAt(a.lookAt),i.current.up.copy(a.up),i.current instanceof c.PerspectiveCamera&&(i.current.fov=a.fov,i.current.updateProjectionMatrix())}),null}function Q({path:e}){let t=new K().generatePreviewPoints(e,100);return(0,i.jsxs)(i.Fragment,{children:[(0,i.jsx)(X,{points:t,color:"#3b82f6",lineWidth:3}),e.points.map((e,t)=>(0,i.jsxs)("group",{children:[(0,i.jsxs)("mesh",{position:e.position,children:[(0,i.jsx)("sphereGeometry",{args:[.3,16,16]}),(0,i.jsx)("meshStandardMaterial",{color:"#3b82f6"})]}),e.lookAt&&(0,i.jsxs)(i.Fragment,{children:[(0,i.jsxs)("mesh",{position:e.lookAt,children:[(0,i.jsx)("sphereGeometry",{args:[.15,8,8]}),(0,i.jsx)("meshStandardMaterial",{color:"#ef4444"})]}),(0,i.jsx)(X,{points:[e.position,e.lookAt],color:"#ef4444",lineWidth:1,dashed:!0,dashScale:50,dashSize:.5,gapSize:.5})]}),(0,i.jsx)("mesh",{position:e.position.clone().add(new c.Vector3(0,.5,0)),children:(0,i.jsx)("sprite",{children:(0,i.jsx)("spriteMaterial",{color:"#ffffff"})})})]},t))]})}function $({showPath:e,currentPath:t}){return(0,i.jsxs)(i.Fragment,{children:[(0,i.jsx)("ambientLight",{intensity:.5}),(0,i.jsx)("directionalLight",{position:[10,10,5],intensity:1}),(0,i.jsx)("pointLight",{position:[-10,-10,-5],intensity:.5}),(0,i.jsxs)("mesh",{rotation:[-Math.PI/2,0,0],position:[0,-2,0],receiveShadow:!0,children:[(0,i.jsx)("planeGeometry",{args:[50,50]}),(0,i.jsx)("meshStandardMaterial",{color:"#1e293b"})]}),(0,i.jsxs)("mesh",{position:[0,0,0],castShadow:!0,children:[(0,i.jsx)("boxGeometry",{args:[2,2,2]}),(0,i.jsx)("meshStandardMaterial",{color:"#3b82f6"})]}),(0,i.jsxs)("mesh",{position:[5,0,5],castShadow:!0,children:[(0,i.jsx)("sphereGeometry",{args:[1,32,32]}),(0,i.jsx)("meshStandardMaterial",{color:"#ef4444"})]}),(0,i.jsxs)("mesh",{position:[-5,0,5],castShadow:!0,children:[(0,i.jsx)("coneGeometry",{args:[1,2,32]}),(0,i.jsx)("meshStandardMaterial",{color:"#10b981"})]}),(0,i.jsxs)("mesh",{position:[0,0,-5],castShadow:!0,children:[(0,i.jsx)("torusGeometry",{args:[1,.4,16,100]}),(0,i.jsx)("meshStandardMaterial",{color:"#f59e0b"})]}),e&&t&&(0,i.jsx)(Q,{path:t})]})}function J(){let[e]=(0,a.useState)(()=>new K),[t,n]=(0,a.useState)("orbital"),[r,s]=(0,a.useState)(!1),[l,d]=(0,a.useState)(!0),[h,u]=(0,a.useState)(0),[p,f]=(0,a.useState)(null),m=(0,a.useRef)(null);(0,a.useEffect)(()=>{let t=function(e,t,n,i,a,o=8,r=1e4){let s=[];for(let e=0;e<o;e++){let t=e/o*Math.PI*2,i=new c.Vector3(n.x+10*Math.cos(t),n.y+5,n.z+10*Math.sin(t));s.push({position:i,lookAt:n.clone(),fov:75})}return{id:e,name:t,points:s,closed:!0,tension:.5,duration:r,easing:"linear"}}("orbital","Orbital Path",new c.Vector3(0,0,0),0,0,12,1e4);e.createPath(t);let n=function(e,t,n,i=1e4){return{id:e,name:t,points:n.map(e=>({position:e.position.clone(),lookAt:e.lookAt.clone(),fov:e.fov||75})),closed:!1,tension:.5,duration:i,easing:"easeInOutCubic"}}("flythrough","Flythrough",[{position:new c.Vector3(-10,5,-10),lookAt:new c.Vector3(0,0,0)},{position:new c.Vector3(-5,3,0),lookAt:new c.Vector3(0,0,0)},{position:new c.Vector3(0,2,5),lookAt:new c.Vector3(5,0,5),fov:45},{position:new c.Vector3(5,4,5),lookAt:new c.Vector3(-5,0,5)},{position:new c.Vector3(10,6,0),lookAt:new c.Vector3(0,0,0),fov:90}],15e3);e.createPath(n);let i=[{position:new c.Vector3(0,10,15),lookAt:new c.Vector3(0,0,0),fov:60},{position:new c.Vector3(8,8,8),lookAt:new c.Vector3(5,0,5),fov:45},{position:new c.Vector3(12,3,0),lookAt:new c.Vector3(0,0,-5),fov:75},{position:new c.Vector3(8,2,-8),lookAt:new c.Vector3(-5,0,5),fov:60},{position:new c.Vector3(0,5,-12),lookAt:new c.Vector3(0,0,0),fov:50},{position:new c.Vector3(-8,7,-8),lookAt:new c.Vector3(0,0,0),fov:70},{position:new c.Vector3(-12,4,0),lookAt:new c.Vector3(5,0,5),fov:55},{position:new c.Vector3(-8,6,8),lookAt:new c.Vector3(0,0,0),fov:65}];e.createPath({id:"cinematic",name:"Cinematic",points:i,closed:!0,tension:.6,duration:2e4,easing:"easeInOutCubic"}),f(t)},[e]),(0,a.useEffect)(()=>{if(!r)return;let t=setInterval(()=>{u(e.getCurrentProgress())},16);return()=>clearInterval(t)},[r,e]);let v=()=>{e.stop(),s(!1),u(0)};return(0,i.jsxs)("div",{className:"h-screen flex flex-col bg-slate-900 text-white",children:[(0,i.jsx)("div",{className:"flex items-center justify-between p-4 border-b border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800",children:(0,i.jsxs)("div",{children:[(0,i.jsx)("h1",{className:"text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent",children:"Week 3 Day 2: Camera Path Editor"}),(0,i.jsx)("p",{className:"text-sm text-gray-400",children:"Cinematic camera animations with Bezier curves and advanced controls"})]})}),(0,i.jsxs)("div",{className:"flex-1 flex overflow-hidden",children:[(0,i.jsxs)("div",{className:"flex-1 relative",children:[(0,i.jsx)(o.Canvas,{shadows:!0,camera:{position:[15,10,15],fov:75},children:(0,i.jsxs)(a.Suspense,{fallback:null,children:[(0,i.jsx)($,{showPath:l,currentPath:p}),r&&(0,i.jsx)(q,{pathManager:e,isPlaying:r}),!r&&(0,i.jsx)(x,{makeDefault:!0})]})}),(0,i.jsx)("div",{className:"absolute top-4 left-4 bg-slate-900/90 backdrop-blur-sm rounded-lg p-4 border border-slate-700",children:(0,i.jsxs)("div",{className:"space-y-3",children:[(0,i.jsxs)("div",{children:[(0,i.jsx)("label",{className:"text-xs text-gray-400 block mb-1",children:"Camera Path"}),(0,i.jsxs)("select",{value:t,onChange:t=>{var i;return i=t.target.value,void(v(),n(i),f(e.getPath(i)||null))},disabled:r,className:"w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded text-sm",children:[(0,i.jsx)("option",{value:"orbital",children:"Orbital Path"}),(0,i.jsx)("option",{value:"flythrough",children:"Flythrough"}),(0,i.jsx)("option",{value:"cinematic",children:"Cinematic"})]})]}),(0,i.jsx)("div",{className:"flex gap-2",children:r?(0,i.jsx)(Z.Button,{onClick:v,size:"sm",variant:"destructive",className:"flex-1",children:"Stop"}):(0,i.jsx)(Z.Button,{onClick:()=>{!m.current||e.getPath(t)&&(s(!0),e.play(t,e=>{m.current&&(m.current.position.copy(e.position),m.current.lookAt(e.lookAt),m.current.up.copy(e.up),m.current instanceof c.PerspectiveCamera&&(m.current.fov=e.fov,m.current.updateProjectionMatrix()))},{loop:!0}))},size:"sm",className:"flex-1",children:"Play Path"})}),(0,i.jsx)("div",{children:(0,i.jsxs)("label",{className:"flex items-center gap-2 text-sm cursor-pointer",children:[(0,i.jsx)("input",{type:"checkbox",checked:l,onChange:e=>d(e.target.checked),className:"w-4 h-4"}),"Show Path"]})}),r&&(0,i.jsxs)("div",{className:"mt-2",children:[(0,i.jsx)("div",{className:"text-xs text-gray-400 mb-1",children:"Progress"}),(0,i.jsx)("div",{className:"w-full h-2 bg-slate-700 rounded-full overflow-hidden",children:(0,i.jsx)("div",{className:"h-full bg-blue-500 transition-all",style:{width:`${100*h}%`}})}),(0,i.jsxs)("div",{className:"text-xs text-gray-500 mt-1 text-center",children:[Math.round(100*h),"%"]})]})]})})]}),(0,i.jsxs)("div",{className:"w-80 border-l border-slate-700 overflow-y-auto p-4 bg-slate-900/50",children:[(0,i.jsx)("h3",{className:"text-lg font-semibold mb-4",children:"Camera Path Features"}),(0,i.jsxs)("div",{className:"space-y-4",children:[(0,i.jsxs)("div",{className:"bg-slate-800/50 rounded-lg p-4 border border-slate-700",children:[(0,i.jsx)("h4",{className:"text-sm font-semibold mb-2 text-blue-400",children:"Bezier Curves"}),(0,i.jsx)("p",{className:"text-xs text-gray-300",children:"Smooth camera paths using cubic Bezier interpolation with customizable control points."})]}),(0,i.jsxs)("div",{className:"bg-slate-800/50 rounded-lg p-4 border border-slate-700",children:[(0,i.jsx)("h4",{className:"text-sm font-semibold mb-2 text-purple-400",children:"Dynamic FOV"}),(0,i.jsx)("p",{className:"text-xs text-gray-300",children:"Field of view can change smoothly along the path for cinematic effects like dolly zoom."})]}),(0,i.jsxs)("div",{className:"bg-slate-800/50 rounded-lg p-4 border border-slate-700",children:[(0,i.jsx)("h4",{className:"text-sm font-semibold mb-2 text-green-400",children:"Look-At Targets"}),(0,i.jsx)("p",{className:"text-xs text-gray-300",children:"Define what the camera looks at each control point. Automatically interpolates orientation."})]}),(0,i.jsxs)("div",{className:"bg-slate-800/50 rounded-lg p-4 border border-slate-700",children:[(0,i.jsx)("h4",{className:"text-sm font-semibold mb-2 text-yellow-400",children:"Camera Roll"}),(0,i.jsx)("p",{className:"text-xs text-gray-300",children:"Add roll rotation for dutch angles and dynamic camera movements."})]})]}),p&&(0,i.jsxs)("div",{className:"mt-6 bg-slate-800/50 rounded-lg p-4 border border-slate-700",children:[(0,i.jsx)("h4",{className:"text-sm font-semibold mb-3",children:"Path Details"}),(0,i.jsxs)("div",{className:"space-y-2 text-xs",children:[(0,i.jsxs)("div",{className:"flex justify-between",children:[(0,i.jsx)("span",{className:"text-gray-400",children:"Name:"}),(0,i.jsx)("span",{children:p.name})]}),(0,i.jsxs)("div",{className:"flex justify-between",children:[(0,i.jsx)("span",{className:"text-gray-400",children:"Points:"}),(0,i.jsx)("span",{children:p.points.length})]}),(0,i.jsxs)("div",{className:"flex justify-between",children:[(0,i.jsx)("span",{className:"text-gray-400",children:"Duration:"}),(0,i.jsxs)("span",{children:[(p.duration/1e3).toFixed(1),"s"]})]}),(0,i.jsxs)("div",{className:"flex justify-between",children:[(0,i.jsx)("span",{className:"text-gray-400",children:"Closed:"}),(0,i.jsx)("span",{children:p.closed?"Yes":"No"})]}),(0,i.jsxs)("div",{className:"flex justify-between",children:[(0,i.jsx)("span",{className:"text-gray-400",children:"Easing:"}),(0,i.jsx)("span",{children:p.easing})]})]})]}),(0,i.jsxs)("div",{className:"mt-6 bg-slate-800/50 rounded-lg p-4 border border-slate-700",children:[(0,i.jsx)("h4",{className:"text-sm font-semibold mb-3",children:"Path Types"}),(0,i.jsxs)("div",{className:"space-y-2 text-xs text-gray-300",children:[(0,i.jsxs)("div",{children:[(0,i.jsx)("strong",{className:"text-blue-400",children:"Orbital:"})," Circular path around a target point"]}),(0,i.jsxs)("div",{children:[(0,i.jsx)("strong",{className:"text-purple-400",children:"Flythrough:"})," Linear path through waypoints"]}),(0,i.jsxs)("div",{children:[(0,i.jsx)("strong",{className:"text-green-400",children:"Cinematic:"})," Complex path with varying FOV"]})]})]})]})]})]})}e.s(["default",()=>J],85724)}]);