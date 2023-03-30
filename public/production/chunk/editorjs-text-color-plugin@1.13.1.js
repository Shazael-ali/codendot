import{g as it}from"./@editorjs_checklist@1.4.0.js";var tt={exports:{}};(function(nt,st){(function(O,C){nt.exports=C()})(window,function(){return function(O){var C={};function p(a){if(C[a])return C[a].exports;var d=C[a]={i:a,l:!1,exports:{}};return O[a].call(d.exports,d,d.exports,p),d.l=!0,d.exports}return p.m=O,p.c=C,p.d=function(a,d,k){p.o(a,d)||Object.defineProperty(a,d,{enumerable:!0,get:k})},p.r=function(a){typeof Symbol<"u"&&Symbol.toStringTag&&Object.defineProperty(a,Symbol.toStringTag,{value:"Module"}),Object.defineProperty(a,"__esModule",{value:!0})},p.t=function(a,d){if(1&d&&(a=p(a)),8&d||4&d&&typeof a=="object"&&a&&a.__esModule)return a;var k=Object.create(null);if(p.r(k),Object.defineProperty(k,"default",{enumerable:!0,value:a}),2&d&&typeof a!="string")for(var S in a)p.d(k,S,function(A){return a[A]}.bind(null,S));return k},p.n=function(a){var d=a&&a.__esModule?function(){return a.default}:function(){return a};return p.d(d,"a",d),d},p.o=function(a,d){return Object.prototype.hasOwnProperty.call(a,d)},p.p="/",p(p.s=2)}([function(O,C,p){p.r(C),p.d(C,"handleCSSVariables",function(){return d}),p.d(C,"throttle",function(){return k}),p.d(C,"setDefaultColorCache",function(){return S}),p.d(C,"getDefaultColorCache",function(){return A}),p.d(C,"setCustomColorCache",function(){return P}),p.d(C,"getCustomColorCache",function(){return m});var a="editor-js-text-color-cache";function d(x){return function(h){return y=h,(typeof y=="string"||y instanceof String)&&h.includes("--");var y}(x)?function(h){return window.getComputedStyle(document.documentElement).getPropertyValue(h)}(function(h){var y=/\((.*?)\)/.exec(h);if(y)return y[1]}(x)):x}function k(x,h){var y;return function(){for(var j=arguments.length,L=new Array(j),B=0;B<j;B++)L[B]=arguments[B];y||(y=setTimeout(function(){x.apply(void 0,L),y=null},h))}}function S(x,h){return sessionStorage.setItem("".concat(a,"-").concat(h),JSON.stringify(x)),x}function A(x,h){var y=sessionStorage.getItem("".concat(a,"-").concat(h));return y?JSON.parse(y):x}function P(x,h){sessionStorage.setItem("".concat(a,"-").concat(h,"-custom"),JSON.stringify(x))}function m(x){var h=sessionStorage.getItem("".concat(a,"-").concat(x,"-custom"));return h?JSON.parse(h):null}},function(O,C,p){var a=p(3);typeof a=="string"&&(a=[[O.i,a,""]]);var d={hmr:!0,transform:void 0,insertInto:void 0};p(5)(a,d),a.locals&&(O.exports=a.locals)},function(O,C,p){function a(m,x){for(var h=0;h<x.length;h++){var y=x[h];y.enumerable=y.enumerable||!1,y.configurable=!0,"value"in y&&(y.writable=!0),Object.defineProperty(m,y.key,y)}}var d=p(7),k=p(0),S=k.getDefaultColorCache,A=k.handleCSSVariables;p(1).toString();var P=function(){function m(j){var L=j.config,B=j.api;(function(z,I){if(!(z instanceof I))throw new TypeError("Cannot call a class as a function")})(this,m),this.api=B,this.config=L,this.pluginType=this.config.type||"text",this.hasCustomPicker=this.config.customPicker||!1,this.color=A(S(this.config.defaultColor,this.pluginType)),this.button=null,this.iconClasses={base:this.api.styles.inlineToolButton,active:this.api.styles.inlineToolButtonActive}}var x,h,y;return x=m,y=[{key:"isInline",get:function(){return!0}},{key:"sanitize",get:function(){return{font:!0,span:!0}}}],(h=[{key:"render",value:function(){var j=this;this.button=document.createElement("button"),this.button.type="button",this.button.classList.add("colorPlugin"),this.button.classList.add(this.iconClasses.base);var L=new d.ColorPlugin({onColorPicked:function(B){j.color=B},hasCustomPicker:this.hasCustomPicker,defaultColor:this.config.defaultColor,colorCollections:this.config.colorCollections,type:this.pluginType});return this.button.appendChild(L),this.button}},{key:"surround",value:function(j){this.pluginType==="marker"?document.execCommand("backColor",!1,this.color):document.execCommand("foreColor",!1,this.color)}},{key:"checkState",value:function(){}}])&&a(x.prototype,h),y&&a(x,y),m}();O.exports=P},function(O,C,p){(O.exports=p(4)(!1)).push([O.i,`.picker_wrapper.popup {
  z-index: 99;
  width: 170px;
  margin: 0;
  box-shadow: 0 0 10px 1px #eaeaea;
  background: #ffffff;
}

.picker_arrow {
  display: none;
}

.layout_default .picker_slider, .layout_default .picker_selector {
  padding: 5px;
}

.colorPlugin.ce-inline-tool {
  width: 30px;
  border-radius: 3px;
}
`,""])},function(O,C){O.exports=function(p){var a=[];return a.toString=function(){return this.map(function(d){var k=function(S,A){var P=S[1]||"",m=S[3];if(!m)return P;if(A&&typeof btoa=="function"){var x=(y=m,"/*# sourceMappingURL=data:application/json;charset=utf-8;base64,"+btoa(unescape(encodeURIComponent(JSON.stringify(y))))+" */"),h=m.sources.map(function(j){return"/*# sourceURL="+m.sourceRoot+j+" */"});return[P].concat(h).concat([x]).join(`
`)}var y;return[P].join(`
`)}(d,p);return d[2]?"@media "+d[2]+"{"+k+"}":k}).join("")},a.i=function(d,k){typeof d=="string"&&(d=[[null,d,""]]);for(var S={},A=0;A<this.length;A++){var P=this[A][0];typeof P=="number"&&(S[P]=!0)}for(A=0;A<d.length;A++){var m=d[A];typeof m[0]=="number"&&S[m[0]]||(k&&!m[2]?m[2]=k:k&&(m[2]="("+m[2]+") and ("+k+")"),a.push(m))}},a}},function(O,C,p){var a,d,k={},S=(a=function(){return window&&document&&document.all&&!window.atob},function(){return d===void 0&&(d=a.apply(this,arguments)),d}),A=function(c){return document.querySelector(c)},P=function(c){var s={};return function(u){if(typeof u=="function")return u();if(s[u]===void 0){var f=A.call(this,u);if(window.HTMLIFrameElement&&f instanceof window.HTMLIFrameElement)try{f=f.contentDocument.head}catch{f=null}s[u]=f}return s[u]}}(),m=null,x=0,h=[],y=p(6);function j(c,s){for(var u=0;u<c.length;u++){var f=c[u],g=k[f.id];if(g){g.refs++;for(var b=0;b<g.parts.length;b++)g.parts[b](f.parts[b]);for(;b<f.parts.length;b++)g.parts.push(D(f.parts[b],s))}else{var E=[];for(b=0;b<f.parts.length;b++)E.push(D(f.parts[b],s));k[f.id]={id:f.id,refs:1,parts:E}}}}function L(c,s){for(var u=[],f={},g=0;g<c.length;g++){var b=c[g],E=s.base?b[0]+s.base:b[0],w={css:b[1],media:b[2],sourceMap:b[3]};f[E]?f[E].parts.push(w):u.push(f[E]={id:E,parts:[w]})}return u}function B(c,s){var u=P(c.insertInto);if(!u)throw new Error("Couldn't find a style target. This probably means that the value for the 'insertInto' parameter is invalid.");var f=h[h.length-1];if(c.insertAt==="top")f?f.nextSibling?u.insertBefore(s,f.nextSibling):u.appendChild(s):u.insertBefore(s,u.firstChild),h.push(s);else if(c.insertAt==="bottom")u.appendChild(s);else{if(typeof c.insertAt!="object"||!c.insertAt.before)throw new Error(`[Style Loader]

 Invalid value for parameter 'insertAt' ('options.insertAt') found.
 Must be 'top', 'bottom', or Object.
 (https://github.com/webpack-contrib/style-loader#insertat)
`);var g=P(c.insertInto+" "+c.insertAt.before);u.insertBefore(s,g)}}function z(c){if(c.parentNode===null)return!1;c.parentNode.removeChild(c);var s=h.indexOf(c);s>=0&&h.splice(s,1)}function I(c){var s=document.createElement("style");return c.attrs.type===void 0&&(c.attrs.type="text/css"),U(s,c.attrs),B(c,s),s}function U(c,s){Object.keys(s).forEach(function(u){c.setAttribute(u,s[u])})}function D(c,s){var u,f,g,b;if(s.transform&&c.css){if(!(b=s.transform(c.css)))return function(){};c.css=b}if(s.singleton){var E=x++;u=m||(m=I(s)),f=M.bind(null,u,E,!1),g=M.bind(null,u,E,!0)}else c.sourceMap&&typeof URL=="function"&&typeof URL.createObjectURL=="function"&&typeof URL.revokeObjectURL=="function"&&typeof Blob=="function"&&typeof btoa=="function"?(u=function(w){var R=document.createElement("link");return w.attrs.type===void 0&&(w.attrs.type="text/css"),w.attrs.rel="stylesheet",U(R,w.attrs),B(w,R),R}(s),f=J.bind(null,u,s),g=function(){z(u),u.href&&URL.revokeObjectURL(u.href)}):(u=I(s),f=H.bind(null,u),g=function(){z(u)});return f(c),function(w){if(w){if(w.css===c.css&&w.media===c.media&&w.sourceMap===c.sourceMap)return;f(c=w)}else g()}}O.exports=function(c,s){if(typeof DEBUG<"u"&&DEBUG&&typeof document!="object")throw new Error("The style-loader cannot be used in a non-browser environment");(s=s||{}).attrs=typeof s.attrs=="object"?s.attrs:{},s.singleton||typeof s.singleton=="boolean"||(s.singleton=S()),s.insertInto||(s.insertInto="head"),s.insertAt||(s.insertAt="bottom");var u=L(c,s);return j(u,s),function(f){for(var g=[],b=0;b<u.length;b++){var E=u[b];(w=k[E.id]).refs--,g.push(w)}for(f&&j(L(f,s),s),b=0;b<g.length;b++){var w;if((w=g[b]).refs===0){for(var R=0;R<w.parts.length;R++)w.parts[R]();delete k[w.id]}}}};var F,N=(F=[],function(c,s){return F[c]=s,F.filter(Boolean).join(`
`)});function M(c,s,u,f){var g=u?"":f.css;if(c.styleSheet)c.styleSheet.cssText=N(s,g);else{var b=document.createTextNode(g),E=c.childNodes;E[s]&&c.removeChild(E[s]),E.length?c.insertBefore(b,E[s]):c.appendChild(b)}}function H(c,s){var u=s.css,f=s.media;if(f&&c.setAttribute("media",f),c.styleSheet)c.styleSheet.cssText=u;else{for(;c.firstChild;)c.removeChild(c.firstChild);c.appendChild(document.createTextNode(u))}}function J(c,s,u){var f=u.css,g=u.sourceMap,b=s.convertToAbsoluteUrls===void 0&&g;(s.convertToAbsoluteUrls||b)&&(f=y(f)),g&&(f+=`
/*# sourceMappingURL=data:application/json;base64,`+btoa(unescape(encodeURIComponent(JSON.stringify(g))))+" */");var E=new Blob([f],{type:"text/css"}),w=c.href;c.href=URL.createObjectURL(E),w&&URL.revokeObjectURL(w)}},function(O,C){O.exports=function(p){var a=typeof window<"u"&&window.location;if(!a)throw new Error("fixUrls requires window.location");if(!p||typeof p!="string")return p;var d=a.protocol+"//"+a.host,k=d+a.pathname.replace(/\/[^\/]*$/,"/");return p.replace(/url\s*\(((?:[^)(]|\((?:[^)(]+|\([^)(]*\))*\))*)\)/gi,function(S,A){var P,m=A.trim().replace(/^"(.*)"$/,function(x,h){return h}).replace(/^'(.*)'$/,function(x,h){return h});return/^(#|data:|http:\/\/|https:\/\/|file:\/\/\/|\s*$)/i.test(m)?S:(P=m.indexOf("//")===0?m:m.indexOf("/")===0?d+m:k+m.replace(/^\.\//,""),"url("+JSON.stringify(P)+")")})}},function(O,C,p){function a(r){return(a=typeof Symbol=="function"&&typeof Symbol.iterator=="symbol"?function(n){return typeof n}:function(n){return n&&typeof Symbol=="function"&&n.constructor===Symbol&&n!==Symbol.prototype?"symbol":typeof n})(r)}function d(r,n){if(!(r instanceof n))throw new TypeError("Cannot call a class as a function")}function k(r,n){for(var e=0;e<n.length;e++){var t=n[e];t.enumerable=t.enumerable||!1,t.configurable=!0,"value"in t&&(t.writable=!0),Object.defineProperty(r,t.key,t)}}function S(r,n,e){return n&&k(r.prototype,n),e&&k(r,e),r}function A(r,n){if(typeof n!="function"&&n!==null)throw new TypeError("Super expression must either be null or a function");r.prototype=Object.create(n&&n.prototype,{constructor:{value:r,writable:!0,configurable:!0}}),n&&j(r,n)}function P(r){var n=y();return function(){var e,t=L(r);if(n){var i=L(this).constructor;e=Reflect.construct(t,arguments,i)}else e=t.apply(this,arguments);return m(this,e)}}function m(r,n){return!n||a(n)!=="object"&&typeof n!="function"?function(e){if(e===void 0)throw new ReferenceError("this hasn't been initialised - super() hasn't been called");return e}(r):n}function x(r){var n=typeof Map=="function"?new Map:void 0;return(x=function(e){if(e===null||(t=e,Function.toString.call(t).indexOf("[native code]")===-1))return e;var t;if(typeof e!="function")throw new TypeError("Super expression must either be null or a function");if(n!==void 0){if(n.has(e))return n.get(e);n.set(e,i)}function i(){return h(e,arguments,L(this).constructor)}return i.prototype=Object.create(e.prototype,{constructor:{value:i,enumerable:!1,writable:!0,configurable:!0}}),j(i,e)})(r)}function h(r,n,e){return(h=y()?Reflect.construct:function(t,i,o){var l=[null];l.push.apply(l,i);var v=new(Function.bind.apply(t,l));return o&&j(v,o.prototype),v}).apply(null,arguments)}function y(){if(typeof Reflect>"u"||!Reflect.construct||Reflect.construct.sham)return!1;if(typeof Proxy=="function")return!0;try{return Date.prototype.toString.call(Reflect.construct(Date,[],function(){})),!0}catch{return!1}}function j(r,n){return(j=Object.setPrototypeOf||function(e,t){return e.__proto__=t,e})(r,n)}function L(r){return(L=Object.setPrototypeOf?Object.getPrototypeOf:function(n){return n.__proto__||Object.getPrototypeOf(n)})(r)}p.r(C),p.d(C,"ColorPlugin",function(){return W});var B=function(r){A(e,r);var n=P(e);function e(){var t;return d(this,e),(t=n.call(this)).attachShadow({mode:"open"}).innerHTML=`
        <style>
        :host{ 
            position:relative; 
            display:inline-flex; 
            padding: .25em .625em;
            box-sizing:border-box; 
            vertical-align: middle;
            line-height: 1.8;
            width: 5px;
            overflow:hidden; 
            align-items:center;
            justify-content: center;
            font-size: 14px; 
            color: var(--fontColor,#333);  
            border-radius: var(--borderRadius,.25em);
            background: var(--fontColor,#333); 
            transition:background .3s,box-shadow .3s,border-color .3s,color .3s;
        }
        :host([shape="circle"]){ 
            border-radius:50%; 
        }
        /*
        :host(:not([disabled]):active){
            z-index:1;
            transform:translateY(.1em);
        }
        */
        :host([disabled]),:host([loading]){
            pointer-events: none; 
            opacity:.6; 
        }
        :host([block]){ 
            display:flex; 
        }
        :host([disabled]:not([type])){ 
            background:rgba(0,0,0,.1); 
        }
        :host([disabled]) .btn,:host([loading]) .btn{ 
            cursor: not-allowed; 
            pointer-events: all; 
        }
        :host(:not([type="primary"]):not([type="danger"]):not([disabled]):hover),
        :host(:not([type="primary"]):not([type="danger"]):focus-within),
        :host([type="flat"][focus]){ 
            color:var(--themeColor,#42b983); 
            border-color: var(--themeColor,#42b983); 
        }
        :host(:not([type="primary"]):not([type="danger"])) .btn::after{ 
            background-image: radial-gradient(circle, var(--themeColor,#42b983) 10%, transparent 10.01%); 
        }
        :host([type="primary"]){ 
            color: #fff; 
            background:var(--themeBackground,var(--themeColor,#42b983));
        }
        :host([type="danger"]){ 
            color: #fff; 
            background:var(--themeBackground,var(--dangerColor,#ff7875));
        }
        :host([type="dashed"]){ 
            border-style:dashed 
        }
        :host([type="flat"]),:host([type="primary"]),:host([type="danger"]){ 
            border:0;
            padding: calc( .25em + 1px ) calc( .625em + 1px );
        }
        :host([type="flat"]) .btn::before{ 
            content:''; 
            position:absolute; 
            background:var(--themeColor,#42b983);
            pointer-events:none; 
            left:0; 
            right:0; 
            top:0; 
            bottom:0; 
            opacity:0; 
            transition:.3s;
        }
        :host([type="flat"]:not([disabled]):hover) .btn::before{ 
            opacity:.1 
        }
        :host(:not([disabled]):hover){ 
            z-index:1 
        }
        :host([type="flat"]:focus-within) .btn:before,
        :host([type="flat"][focus]) .btn:before{ 
            opacity:.2; 
        }
        :host(:focus-within){ 
            /*box-shadow: 0 0 10px rgba(0,0,0,0.1);*/ 
        }
        .btn{ 
            background:none; 
            outline:0; 
            border:0; 
            position: 
            absolute; 
            left:0; 
            top:0;
            width:100%;
            height:100%;
            padding:0;
            user-select: none;
            cursor: unset;
        }
        xy-loading{ 
            margin-right: 0.35em;  
        }
        ::-moz-focus-inner{
            border:0;
        }
        .btn::before{
            content: "";
            display: block;
            position: absolute;
            width: 100%;
            height: 100%;
            left:0;
            top:0;
            transition:.2s;
            background:#fff;
            opacity:0;
        }
        :host(:not([disabled]):active) .btn::before{ 
            opacity:.2;
        }
        .btn::after {
            content: "";
            display: block;
            position: absolute;
            width: 100%;
            height: 100%;
            left: var(--x,0); 
            top: var(--y,0);
            pointer-events: none;
            background-image: radial-gradient(circle, #fff 10%, transparent 10.01%);
            background-repeat: no-repeat;
            background-position: 50%;
            transform: translate(-50%,-50%) scale(10);
            opacity: 0;
            transition: transform .3s, opacity .8s;
        }
        .btn:not([disabled]):active::after {
            transform: translate(-50%,-50%) scale(0);
            opacity: .3;
            transition: 0s;
        }
        xy-icon{
            margin-right: 0.35em;
            transition: none;
        }
        :host(:empty) xy-icon{
            margin: auto;
        }
        :host(:empty){
            padding: .65em;
        }
        :host([type="flat"]:empty),:host([type="primary"]:empty){ 
            padding: calc( .65em + 1px );
        }
        ::slotted(xy-icon){
            transition: none;
        }
        :host([href]){
            cursor:pointer;
        }
        </style>
        <`.concat(t.href?"a":"button"," ").concat(t.htmltype?'type="'+t.htmltype+'"':""," ").concat(t.download&&t.href?'download="'+t.download+'"':""," ").concat(t.href?'href="'+t.href+'" target="'+t.target+'" rel="'+t.rel+'"':"",' class="btn" id="btn"></').concat(t.href?"a":"button",">").concat(!t.loading&&t.icon&&t.icon!="null"?'<xy-icon id="icon" name='+t.icon+"></xy-icon>":"",`<slot></slot>
        `),t}return S(e,null,[{key:"observedAttributes",get:function(){return["disabled","icon","loading","href","htmltype"]}}]),S(e,[{key:"focus",value:function(){this.btn.focus()}},{key:"connectedCallback",value:function(){this.btn=this.shadowRoot.getElementById("btn"),this.ico=this.shadowRoot.getElementById("icon"),this.load=document.createElement("xy-loading"),this.load.style.color="inherit",this.btn.addEventListener("mousedown",function(t){if(!this.disabled){var i=this.getBoundingClientRect(),o=i.left,l=i.top;this.style.setProperty("--x",t.clientX-o+"px"),this.style.setProperty("--y",t.clientY-l+"px")}}),this.addEventListener("click",function(t){this.toggle&&(this.checked=!this.checked)}),this.btn.addEventListener("keydown",function(t){switch(t.keyCode){case 13:t.stopPropagation()}}),this.disabled=this.disabled,this.loading=this.loading}},{key:"attributeChangedCallback",value:function(t,i,o){t=="disabled"&&this.btn&&(o!==null?(this.btn.setAttribute("disabled","disabled"),this.href&&this.btn.removeAttribute("href")):(this.btn.removeAttribute("disabled"),this.href&&(this.btn.href=this.href))),t=="loading"&&this.btn&&(o!==null?(this.shadowRoot.prepend(this.load),this.btn.setAttribute("disabled","disabled")):(this.shadowRoot.removeChild(this.load),this.btn.removeAttribute("disabled"))),t=="icon"&&this.ico&&(this.ico.name=o),t=="href"&&this.btn&&(this.disabled||(this.btn.href=o)),t=="htmltype"&&this.btn&&(this.btn.type=o)}},{key:"disabled",get:function(){return this.getAttribute("disabled")!==null},set:function(t){t===null||t===!1?this.removeAttribute("disabled"):this.setAttribute("disabled","")}},{key:"toggle",get:function(){return this.getAttribute("toggle")!==null}},{key:"htmltype",get:function(){return this.getAttribute("htmltype")},set:function(t){this.setAttribute("htmltype",t)}},{key:"name",get:function(){return this.getAttribute("name")}},{key:"checked",get:function(){return this.getAttribute("checked")!==null},set:function(t){t===null||t===!1?this.removeAttribute("checked"):this.setAttribute("checked","")}},{key:"href",get:function(){return this.getAttribute("href")},set:function(t){this.setAttribute("href",t)}},{key:"target",get:function(){return this.getAttribute("target")||"_blank"}},{key:"rel",get:function(){return this.getAttribute("rel")}},{key:"download",get:function(){return this.getAttribute("download")}},{key:"icon",get:function(){return this.getAttribute("icon")},set:function(t){this.setAttribute("icon",t)}},{key:"loading",get:function(){return this.getAttribute("loading")!==null},set:function(t){t===null||t===!1?this.removeAttribute("loading"):this.setAttribute("loading","")}}]),e}(x(HTMLElement));customElements.get("xy-button")||customElements.define("xy-button",B);var z=function(r){A(e,r);var n=P(e);function e(){var t;return d(this,e),(t=n.call(this)).attachShadow({mode:"open"}).innerHTML=`
        <style>
        :host {
            display:inline-flex;
        }
        ::slotted(xy-button:not(:first-of-type):not(:last-of-type)){
            border-radius:0;
        }
        ::slotted(xy-button){
            margin:0!important;
        }
        ::slotted(xy-button:not(:first-of-type)){
            margin-left:-1px!important;
        }
        ::slotted(xy-button[type]:not([type="dashed"]):not(:first-of-type)){
            margin-left:1px!important;
        }
        ::slotted(xy-button:first-of-type){
            border-top-right-radius: 0;
            border-bottom-right-radius: 0px;
        }
        ::slotted(xy-button:last-of-type){
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
        </style>
        <slot></slot>
        `,t}return S(e,null,[{key:"observedAttributes",get:function(){return["disabled"]}}]),S(e,[{key:"connectedCallback",value:function(){}},{key:"attributeChangedCallback",value:function(t,i,o){}},{key:"disabled",get:function(){return this.getAttribute("disabled")!==null},set:function(t){t===null||t===!1?this.removeAttribute("disabled"):this.setAttribute("disabled","")}}]),e}(x(HTMLElement));function I(r){return(I=typeof Symbol=="function"&&typeof Symbol.iterator=="symbol"?function(n){return typeof n}:function(n){return n&&typeof Symbol=="function"&&n.constructor===Symbol&&n!==Symbol.prototype?"symbol":typeof n})(r)}function U(r,n,e,t,i,o,l){try{var v=r[o](l),_=v.value}catch(T){return void e(T)}v.done?n(_):Promise.resolve(_).then(t,i)}function D(r){return function(){var n=this,e=arguments;return new Promise(function(t,i){var o=r.apply(n,e);function l(_){U(o,t,i,l,v,"next",_)}function v(_){U(o,t,i,l,v,"throw",_)}l(void 0)})}}function F(r,n){if(!(r instanceof n))throw new TypeError("Cannot call a class as a function")}function N(r,n){for(var e=0;e<n.length;e++){var t=n[e];t.enumerable=t.enumerable||!1,t.configurable=!0,"value"in t&&(t.writable=!0),Object.defineProperty(r,t.key,t)}}function M(r,n,e){return n&&N(r.prototype,n),e&&N(r,e),r}function H(r,n){if(typeof n!="function"&&n!==null)throw new TypeError("Super expression must either be null or a function");r.prototype=Object.create(n&&n.prototype,{constructor:{value:r,writable:!0,configurable:!0}}),n&&g(r,n)}function J(r){var n=f();return function(){var e,t=b(r);if(n){var i=b(this).constructor;e=Reflect.construct(t,arguments,i)}else e=t.apply(this,arguments);return c(this,e)}}function c(r,n){return!n||I(n)!=="object"&&typeof n!="function"?function(e){if(e===void 0)throw new ReferenceError("this hasn't been initialised - super() hasn't been called");return e}(r):n}function s(r){var n=typeof Map=="function"?new Map:void 0;return(s=function(e){if(e===null||(t=e,Function.toString.call(t).indexOf("[native code]")===-1))return e;var t;if(typeof e!="function")throw new TypeError("Super expression must either be null or a function");if(n!==void 0){if(n.has(e))return n.get(e);n.set(e,i)}function i(){return u(e,arguments,b(this).constructor)}return i.prototype=Object.create(e.prototype,{constructor:{value:i,enumerable:!1,writable:!0,configurable:!0}}),g(i,e)})(r)}function u(r,n,e){return(u=f()?Reflect.construct:function(t,i,o){var l=[null];l.push.apply(l,i);var v=new(Function.bind.apply(t,l));return o&&g(v,o.prototype),v}).apply(null,arguments)}function f(){if(typeof Reflect>"u"||!Reflect.construct||Reflect.construct.sham)return!1;if(typeof Proxy=="function")return!0;try{return Date.prototype.toString.call(Reflect.construct(Date,[],function(){})),!0}catch{return!1}}function g(r,n){return(g=Object.setPrototypeOf||function(e,t){return e.__proto__=t,e})(r,n)}function b(r){return(b=Object.setPrototypeOf?Object.getPrototypeOf:function(n){return n.__proto__||Object.getPrototypeOf(n)})(r)}customElements.get("xy-button-group")||customElements.define("xy-button-group",z);var E=function(r){H(e,r);var n=J(e);function e(t){var i;return F(this,e),(i=n.call(this)).attachShadow({mode:"open"}).innerHTML=`
        <style>
        :host{
            position:absolute;
            display:flex;
            box-shadow: 2px 2px 15px rgba(0,0,0,0.15);
            box-sizing: border-box;
            transform:scale(0);
            opacity:0.5;
            border-radius: 3px;
            z-index:10;
            transition:.3s cubic-bezier(.645, .045, .355, 1);
            transform-origin:inherit;
            background:#fff;
            visibility:hidden;
        }
        .popcon-content{
            box-sizing: border-box;
            display:flex;
            width: max-content;
            padding: 0 15px;
            flex:1;
            flex-direction:column;
        }
        .popcon-title {
            line-height: 30px;
            padding: 15px 30px 0 0;
            font-weight: 700;
            font-size: 14px;
            color: #4c5161;
            user-select: none;
            cursor: default;
        }
        .popcon-body {
            flex: 1;
            padding: 5px 0 15px 0;
        }
        .popcon-footer {
            padding: 3px 0 15px 0;
            margin-top: -3px;
            text-align: right;
            white-space: nowrap;
        }
        .btn-close{
            position:absolute;
            right:10px;
            top:10px;
            border:0;
        }
        .popcon-footer xy-button {
            font-size: .8em;
            margin-left: .8em;
        }
        .popcon-type{
            display:flex;
            width:30px;
            height:30px;
            font-size:22px;
            margin: 15px -10px 0 15px;
        }
        /*
        :host(:not([type="confirm"])) .popcon-type,
        :host(:not([type="confirm"])) .popcon-footer,
        :host(:not([type])) .popcon-title,
        :host(:not([type])) .btn-close{
            display:none;
        }
        */
        :host([type="confirm"]){
            min-width:250px;
        }
        :host([type="confirm"]) .popcon-body{
            font-size:14px;
        }
        :host(:not([type])) .popcon-content,:host(:not([type])) .popcon-body{
            padding: 0;
        }
        </style>
            `.concat((t||i.type)==="confirm"?'<xy-icon id="popcon-type" class="popcon-type" name="question-circle" color="var(--waringColor,#faad14)"></xy-icon>':"",`
            <div class="popcon-content">
                `).concat((t||i.type)!==null?'<div class="popcon-title" id="title">'+i.title+'</div><xy-button class="btn-close" id="btn-close" icon="close"></xy-button>':"",`
                <div class="popcon-body">
                    <slot></slot>
                </div>
                `).concat((t||i.type)==="confirm"?'<div class="popcon-footer"><xy-button id="btn-cancel">'+i.canceltext+'</xy-button><xy-button id="btn-submit" type="primary">'+i.oktext+"</xy-button></div>":"",`
            </div>
        `),i}return M(e,null,[{key:"observedAttributes",get:function(){return["open","title","oktext","canceltext","loading","type"]}}]),M(e,[{key:"connectedCallback",value:function(){var t=this;this.remove=!1,this.type&&(this.titles=this.shadowRoot.getElementById("title"),this.btnClose=this.shadowRoot.getElementById("btn-close")),this.type=="confirm"&&(this.btnCancel=this.shadowRoot.getElementById("btn-cancel"),this.btnSubmit=this.shadowRoot.getElementById("btn-submit")),this.addEventListener("transitionend",function(i){i.propertyName==="transform"&&t.open&&(t.type=="confirm"&&t.btnSubmit.focus(),t.type=="pane"&&t.btnClose.focus(),t.dispatchEvent(new CustomEvent("open")))}),this.addEventListener("transitionend",function(i){i.propertyName!=="transform"||t.open||(t.remove&&t.parentNode.removeChild(t),t.dispatchEvent(new CustomEvent("close")))}),this.addEventListener("click",function(i){i.target.closest("[autoclose]")&&(t.open=!1,window.xyActiveElement.focus())}),this.type&&this.btnClose.addEventListener("click",function(){t.open=!1,window.xyActiveElement.focus()}),this.type=="confirm"&&(this.btnCancel.addEventListener("click",D(regeneratorRuntime.mark(function i(){return regeneratorRuntime.wrap(function(o){for(;;)switch(o.prev=o.next){case 0:t.dispatchEvent(new CustomEvent("cancel")),t.open=!1,window.xyActiveElement.focus();case 3:case"end":return o.stop()}},i)}))),this.btnSubmit.addEventListener("click",function(){t.dispatchEvent(new CustomEvent("submit")),t.loading||(t.open=!1,window.xyActiveElement.focus())}))}},{key:"attributeChangedCallback",value:function(t,i,o){t=="open"&&this.shadowRoot&&o==null&&this.stopfocus,t=="loading"&&this.shadowRoot&&(this.btnSubmit.loading=o!==null),t=="title"&&this.titles&&o!==null&&(this.titles.innerHTML=o),t=="oktext"&&this.btnSubmit&&o!==null&&(this.btnSubmit.innerHTML=o),t=="canceltext"&&this.btnCancel&&o!==null&&(this.btnCancel.innerHTML=o)}},{key:"open",get:function(){return this.getAttribute("open")!==null},set:function(t){t===null||t===!1?(this.removeAttribute("open"),this.parentNode.removeAttribute("open")):(this.setAttribute("open",""),this.parentNode.setAttribute("open",""),this.loading&&(this.loading=!1))}},{key:"stopfocus",get:function(){return this.getAttribute("stopfocus")!==null}},{key:"title",get:function(){return this.getAttribute("title")||"popcon"},set:function(t){this.setAttribute("title",t)}},{key:"type",get:function(){return this.getAttribute("type")},set:function(t){t===null||t===!1?this.removeAttribute("type"):this.setAttribute("type",t)}},{key:"oktext",get:function(){return this.getAttribute("oktext")||"confirm"},set:function(t){this.setAttribute("oktext",t)}},{key:"canceltext",get:function(){return this.getAttribute("canceltext")||"cancel"},set:function(t){this.setAttribute("canceltext",t)}},{key:"loading",get:function(){return this.getAttribute("loading")!==null},set:function(t){t===null||t===!1?this.removeAttribute("loading"):this.setAttribute("loading","")}}]),e}(s(HTMLElement));customElements.get("xy-popcon")||customElements.define("xy-popcon",E);var w=function(r){H(e,r);var n=J(e);function e(){var t;return F(this,e),(t=n.call(this)).attachShadow({mode:"open"}).innerHTML=`
        <style>
        :host {
            display:inline-block;
            position:relative;
            overflow:visible;
        }
        :host([dir="top"]) ::slotted(xy-popcon){
            bottom:100%;
            left:50%;
            transform:translate(-50%,-10px) scale(0);
            transform-origin: center bottom;
        }
        :host([dir="top"]) ::slotted(xy-popcon[open]),
        :host([dir="top"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="top"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(-50%,-10px) scale(1);
        }
        :host([dir="right"]) ::slotted(xy-popcon){
            left:100%;
            top:50%;
            transform:translate(10px,-50%) scale(0);
            transform-origin: left;
        }
        :host([dir="right"]) ::slotted(xy-popcon[open]),
        :host([dir="right"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="right"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(10px,-50%) scale(1);
        }
        :host([dir="bottom"]) ::slotted(xy-popcon){
            top:100%;
            left:50%;
            transform:translate(-50%,10px) scale(0);
            transform-origin: center top;
        }
        :host([dir="bottom"]) ::slotted(xy-popcon[open]),
        :host([dir="bottom"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="bottom"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(-50%,10px) scale(1);
        }
        :host([dir="left"]) ::slotted(xy-popcon){
            right:100%;
            top:50%;
            transform:translate(-10px,-50%) scale(0);
            transform-origin: right;
        }
        :host([dir="left"]) ::slotted(xy-popcon[open]),
        :host([dir="left"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="left"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(-10px,-50%) scale(1);
        }
        :host([dir="lefttop"]) ::slotted(xy-popcon){
            right:100%;
            top:0;
            transform:translate(-10px) scale(0);
            transform-origin: right top;
        }
        :host([dir="lefttop"]) ::slotted(xy-popcon[open]),
        :host([dir="lefttop"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="lefttop"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(-10px) scale(1);
        }
        :host([dir="leftbottom"]) ::slotted(xy-popcon){
            right:100%;
            bottom:0;
            transform:translate(-10px) scale(0);
            transform-origin: right bottom;
        }
        :host([dir="leftbottom"]) ::slotted(xy-popcon[open]),
        :host([dir="leftbottom"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="leftbottom"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(-10px) scale(1);
        }
        :host([dir="topleft"]) ::slotted(xy-popcon){
            bottom:100%;
            left:0;
            transform:translate(0,-10px) scale(0);
            transform-origin: left bottom;
        }
        :host([dir="topleft"]) ::slotted(xy-popcon[open]),
        :host([dir="topleft"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="topleft"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(0,-10px) scale(1);
        }
        :host([dir="topright"]) ::slotted(xy-popcon){
            bottom:100%;
            right:0;
            transform:translate(0,-10px) scale(0);
            transform-origin: right bottom;
        }
        :host([dir="topright"]) ::slotted(xy-popcon[open]),
        :host([dir="topright"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="topright"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(0,-10px) scale(1);
        }
        :host([dir="righttop"]) ::slotted(xy-popcon){
            left:100%;
            top:0;
            transform:translate(10px) scale(0);
            transform-origin: left top;
        }
        :host([dir="righttop"]) ::slotted(xy-popcon[open]),
        :host([dir="righttop"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="righttop"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(10px) scale(1);
        }
        :host([dir="rightbottom"]) ::slotted(xy-popcon){
            left:100%;
            bottom:0;
            transform:translate(10px) scale(0);
            transform-origin: left bottom;
        }
        :host([dir="rightbottom"]) ::slotted(xy-popcon[open]),
        :host([dir="rightbottom"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="rightbottom"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(10px) scale(1);
        }
        :host([dir="bottomleft"]) ::slotted(xy-popcon),
        :host(:not([dir])) ::slotted(xy-popcon){
            left:0;
            top:100%;
            transform:translate(0,10px) scale(0);
            transform-origin: left top;
        }
        :host(:not([dir])) ::slotted(xy-popcon[open]),
        :host(:not([dir])[trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host(:not([dir])[trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon),
        :host([dir="bottomleft"]) ::slotted(xy-popcon[open]),
        :host([dir="bottomleft"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="bottomleft"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(0,10px) scale(1);
        }
        :host([dir="bottomright"]) ::slotted(xy-popcon){
            right:0;
            top:100%;
            transform:translate(0,10px) scale(0);
            transform-origin: right top;
        }
        :host([dir="bottomright"]) ::slotted(xy-popcon[open]),
        :host([dir="bottomright"][trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([dir="bottomright"][trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            transform:translate(0,10px) scale(1);
        }
        :host([trigger="contextmenu"]) ::slotted(xy-popcon){
            right:auto;
            bottom:auto;
            left:var(--x,0);
            top:var(--y,100%);
            transform-origin: left top;
            transform:translate(5px,5px) scale(0);
            transition: .15s;
        }
        :host([trigger="contextmenu"]) ::slotted(xy-popcon[open]){
            transform:translate(5px,5px) scale(1);
        }
        :host ::slotted(xy-popcon[open]),
        :host([trigger="hover"]:not([disabled]):hover) ::slotted(xy-popcon),
        :host([trigger="focus"]:not([disabled]):focus-within) ::slotted(xy-popcon){
            opacity:1;
            visibility:visible;
        }
        slot{
            border-radius: inherit;
        }
        </style>
        <slot></slot>
        `,t}return M(e,null,[{key:"observedAttributes",get:function(){return["title","oktext","canceltext","loading","type"]}}]),M(e,[{key:"show",value:function(t){var i=this;if(this.popcon=this.querySelector("xy-popcon"),this.disabled)(this.popcon||this).dispatchEvent(new CustomEvent("submit"));else if(this.popcon||(this.popcon=new E(this.type),this.popcon.type=this.type,this.appendChild(this.popcon),this.popcon.title=this.title||"popover",this.popcon.innerHTML=this.content||"",this.type=="confirm"&&(this.popcon.oktext=this.oktext||"confirm",this.popcon.canceltext=this.canceltext||"cancel",this.popcon.onsubmit=function(){return i.dispatchEvent(new CustomEvent("submit"))},this.popcon.oncancel=function(){return i.dispatchEvent(new CustomEvent("cancel"))})),this.trigger==="contextmenu"){var o=this.getBoundingClientRect(),l=o.x,v=o.y;this.popcon.style.setProperty("--x",t.clientX-l+"px"),this.popcon.style.setProperty("--y",t.clientY-v+"px"),this.popcon.open=!0}else(t.path||t.composedPath&&t.composedPath()).includes(this.popcon)||(window.xyActiveElement=document.activeElement,this.accomplish?this.popcon.open=!0:this.popcon.open=!this.popcon.open);return this.popcon}},{key:"connectedCallback",value:function(){var t=this;this.popcon=this.querySelector("xy-popcon"),this.trigger&&this.trigger!=="click"||this.addEventListener("click",this.show),this.trigger==="contextmenu"&&this.addEventListener("contextmenu",function(i){i.preventDefault(),(i.path||i.composedPath&&i.composedPath()).includes(t.popcon)||t.show(i)}),document.addEventListener("mousedown",function(i){var o=i.path||i.composedPath&&i.composedPath();(t.popcon&&!o.includes(t.popcon)&&!t.popcon.loading&&!o.includes(t.children[0])||t.trigger==="contextmenu"&&!o.includes(t.popcon)&&i.which=="1")&&(t.popcon.open=!1)})}},{key:"attributeChangedCallback",value:function(t,i,o){t=="loading"&&this.popcon&&(this.popcon.loading=o!==null),t=="title"&&this.popcon&&o!==null&&(this.popcon.title=o),t=="oktext"&&this.popcon&&o!==null&&(this.popcon.oktext=o),t=="canceltext"&&this.popcon&&o!==null&&(this.popcon.canceltext=o)}},{key:"title",get:function(){return this.getAttribute("title")||"popcon"},set:function(t){this.setAttribute("title",t)}},{key:"trigger",get:function(){return this.getAttribute("trigger")}},{key:"disabled",get:function(){return this.getAttribute("disabled")!==null},set:function(t){t===null||t===!1?this.removeAttribute("disabled"):this.setAttribute("disabled","")}},{key:"type",get:function(){return this.getAttribute("type")},set:function(t){this.setAttribute("type",t)}},{key:"accomplish",get:function(){return this.getAttribute("accomplish")!==null}},{key:"content",get:function(){return this.getAttribute("content")}},{key:"oktext",get:function(){return this.getAttribute("oktext")},set:function(t){this.setAttribute("oktext",t)}},{key:"canceltext",get:function(){return this.getAttribute("canceltext")},set:function(t){this.setAttribute("canceltext",t)}},{key:"dir",get:function(){return this.getAttribute("dir")},set:function(t){this.setAttribute("dir",t)}},{key:"loading",get:function(){return this.getAttribute("loading")!==null},set:function(t){t===null||t===!1?this.removeAttribute("loading"):this.setAttribute("loading","")}}]),e}(s(HTMLElement));customElements.get("xy-popover")||customElements.define("xy-popover",w),p(1);var R=p(0);function q(r){return(q=typeof Symbol=="function"&&typeof Symbol.iterator=="symbol"?function(n){return typeof n}:function(n){return n&&typeof Symbol=="function"&&n.constructor===Symbol&&n!==Symbol.prototype?"symbol":typeof n})(r)}function Y(r,n){for(var e=0;e<n.length;e++){var t=n[e];t.enumerable=t.enumerable||!1,t.configurable=!0,"value"in t&&(t.writable=!0),Object.defineProperty(r,t.key,t)}}function G(r,n,e){return n&&Y(r.prototype,n),e&&Y(r,e),r}function et(r,n){return!n||q(n)!=="object"&&typeof n!="function"?function(e){if(e===void 0)throw new ReferenceError("this hasn't been initialised - super() hasn't been called");return e}(r):n}function X(r){var n=typeof Map=="function"?new Map:void 0;return(X=function(e){if(e===null||(t=e,Function.toString.call(t).indexOf("[native code]")===-1))return e;var t;if(typeof e!="function")throw new TypeError("Super expression must either be null or a function");if(n!==void 0){if(n.has(e))return n.get(e);n.set(e,i)}function i(){return K(e,arguments,$(this).constructor)}return i.prototype=Object.create(e.prototype,{constructor:{value:i,enumerable:!1,writable:!0,configurable:!0}}),V(i,e)})(r)}function K(r,n,e){return(K=Q()?Reflect.construct:function(t,i,o){var l=[null];l.push.apply(l,i);var v=new(Function.bind.apply(t,l));return o&&V(v,o.prototype),v}).apply(null,arguments)}function Q(){if(typeof Reflect>"u"||!Reflect.construct||Reflect.construct.sham)return!1;if(typeof Proxy=="function")return!0;try{return Date.prototype.toString.call(Reflect.construct(Date,[],function(){})),!0}catch{return!1}}function V(r,n){return(V=Object.setPrototypeOf||function(e,t){return e.__proto__=t,e})(r,n)}function $(r){return($=Object.setPrototypeOf?Object.getPrototypeOf:function(n){return n.__proto__||Object.getPrototypeOf(n)})(r)}var ot=["#ff1300","#EC7878","#9C27B0","#673AB7","#3F51B5","#0070FF","#03A9F4","#00BCD4","#4CAF50","#8BC34A","#CDDC39","#FFE500","#FFBF00","#FF9800","#795548","#9E9E9E","#5A5A5A","#FFF"],W=function(r){(function(o,l){if(typeof l!="function"&&l!==null)throw new TypeError("Super expression must either be null or a function");o.prototype=Object.create(l&&l.prototype,{constructor:{value:o,writable:!0,configurable:!0}}),l&&V(o,l)})(i,r);var n,e,t=(n=i,e=Q(),function(){var o,l=$(n);if(e){var v=$(this).constructor;o=Reflect.construct(l,arguments,v)}else o=l.apply(this,arguments);return et(this,o)});function i(o){var l;(function(_,T){if(!(_ instanceof T))throw new TypeError("Cannot call a class as a function")})(this,i);var v=(l=t.call(this)).attachShadow({mode:"open"});return l.colorCollections=o.colorCollections||ot,l.onColorPicked=o.onColorPicked,l.defaulColor=Object(R.handleCSSVariables)(o.defaultColor||l.colorCollections[0]),l.pluginType=o.type,l.hasCustomPicker=o.hasCustomPicker,l.customColor=Object(R.getCustomColorCache)(l.pluginType),v.innerHTML=`
        <style>
        :host{
            display:inline-block;
            width:15px;
            font-size:14px;
            border: none;
        }
        :host([block]){
            display:block;
        }
        :host([disabled]){
            pointer-events:none;
        }
        
        :host(:focus-within) xy-popover,:host(:hover) xy-popover{ 
            z-index: 2;
        }
        input[type="color"]{
            -webkit-appearance: none;
            outline: none;
            border: none;
        }
        xy-popover{
            width:100%;
            height:35px;
            margin-right: 3px;
        }
        xy-popover:hover {
            border-radius: 0 5px 5px 0;
            background: rgba(203, 203, 203, 0.49);
        }
        .color-btn {
            border: 1px solid #cab9b9;
            margin: 18px 2px 2px 2px;
            width: 6px;
            height: 6px;
            opacity: 0.9;
            padding: 1px 0 1px 0;
            color: var(--themeColor, #42b983);
            background: var(--themeColor, #42b983);
            font-weight: bolder;
            border-radius: 2px;
        }
        .color-btn:hover {
            opacity: 1;
            z-index: auto;
        }
        xy-popover{
            display:block;
        }
        xy-popcon{
            position: fixed;
            min-width:100%;
        }
        #custom-picker {
            position: relative;
            top: -1px;
            background-color: rgb(250, 250, 250);
            border-color: rgb(255 118 21) rgb(245 80 80 / 74%) #89c1c9 #95d5b6;
            border-width: 3px;
            border-radius: 8px;
            height: 18px;
        }
        .pop-footer{
            display:flex;
            justify-content:flex-end;
            padding:0 .8em .8em;
        }
        .pop-footer xy-button{
            font-size: .8em;
            margin-left: .8em;
        }
        .color-btn::before{
            content:'';
            position:absolute;
            left:5px;
            top:5px;
            right:5px;
            bottom:5px;
            z-index:-1;
            background: linear-gradient(45deg, #ddd 25%,transparent 0,transparent 75%,#ddd 0 ), linear-gradient(45deg, #ddd 25%, transparent 0, transparent 75%, #ddd 0);
            background-position: 0 0,5px 5px;
            background-size: 10px 10px;
        }
        .color-sign {
           max-width: 220px;
           padding: 10px;
           display:grid;
           cursor: default;
           grid-template-columns: repeat(auto-fit, minmax(15px, 1fr));
           grid-gap: 10px;     
        }
        .color-sign>button {
            position: relative;
            width: 16px;
            height: 16px;
            border-radius: 6px;
            border: 1px solid #b8b9b49e;
            outline: 0;
            opacity: 0.9;
        }
        .color-sign>button:hover {
            cursor: pointer;
            opacity: 1;
        }
        .color-section {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .color-fire-btn {
            font-size: 17px;
            font-weight: bold;
            height: 28px;
            padding-top: 8px;
            padding-right: 1px;
            margin-left: 3px;
            text-shadow: 2px 0 0 #cab9b9;
            padding-left: 3px;
            border-radius: 5px 0 0 5px;
        }
        .color-fire-btn:hover {
            font-size: 17px;
            font-weight: bold;
            text-shadow: 2px 0 0 #cab9b9;
            background: rgba(203, 203, 203, 0.49);
            border-radius: 5px 0 0 5px;
        }
        .color-fire-btn-text {
            margin-right: 2px;
        }
        </style>
        <section class="color-section">
            <div class="color-fire-btn" id="color-fire-btn">
                `.concat(l.pluginType==="marker"?`
    <div class="marker-icon">
        <svg height="13px" width="14px" viewBox="1 0 511.99849 511"  xmlns="http://www.w3.org/2000/svg"><path d="m111.707031 269.585938 186.09375-186.09375 131.203125 131.203124-186.09375 186.09375zm0 0"/><path d="m319.027344 62.265625 61.769531-61.765625 131.203125 131.203125-61.769531 61.765625zm0 0"/><path d="m0 469.4375 42.484375-42.488281 43.058594 43.058593-42.484375 42.484376zm0 0"/><path d="m130.125 472.140625 33.003906-33.003906 57.730469-17.957031-129.539063-129.539063-17.960937 57.726563-33.003906 33.007812zm0 0"/></svg>
    </div>`:'<div class="color-fire-btn-text">A</div>',`
            </div>
            <xy-popover id="popover" `).concat(l.dir?"dir='"+l.dir+"'":"",`>
                <xy-button class="color-btn" id="color-btn" `).concat(l.disabled?"disabled":"",`>_</xy-button>
                <xy-popcon id="popcon">
                    <div class="color-sign" id="colors">
                        `).concat(l.hasCustomPicker?'<button id="custom-picker" class="rainbow-mask"/>':"",`
                        `).concat(l.colorCollections.map(function(_){return'<button style="background-color:'+_+'" data-color='+_+"></button>"}).join(""),`
                    </div>
                </xy-popcon>
            </xy-popover>
        </section>`),l}return G(i,null,[{key:"observedAttributes",get:function(){return["disabled","dir"]}}]),G(i,[{key:"focus",value:function(){this.colorBtn.focus()}},{key:"connectedCallback",value:function(){var o=this;this.popover=this.shadowRoot.getElementById("popover"),this.popcon=this.shadowRoot.getElementById("popcon"),this.colorBtn=this.shadowRoot.getElementById("color-btn"),this.colors=this.shadowRoot.getElementById("colors"),this.colors.addEventListener("click",function(l){var v=l.target.closest("button");v&&v.id!=="custom-picker"&&(o.nativeclick=!0,o.value=Object(R.handleCSSVariables)(v.dataset.color),o.onColorPicked(o.value))}),this.hasCustomPicker&&this.setupCustomPicker(),this.value=this.defaultvalue}},{key:"disconnectedCallback",value:function(){this.pickerInput&&document.body.removeChild(this.pickerInput)}},{key:"setupCustomPicker",value:function(){var o=this,l=!1;this.customPicker=this.shadowRoot.getElementById("custom-picker");var v=this.customPicker;v.style.backgroundColor=this.customColor,this.customPicker.addEventListener("click",function(_){if(l)l=!1;else{o.pickerInput&&document.body.removeChild(o.pickerInput),o.pickerInput=document.createElement("input");var T=o.pickerInput,Z=o.popcon.getBoundingClientRect();T.setAttribute("type","color"),T.value=o.customColor,T.style.position="fixed",T.style.left="".concat(Z.x+3,"px"),T.style.top="".concat(Z.y+10,"px"),T.style.pointerEvents="none",T.style.zIndex="999",T.style.opacity="0",T.addEventListener("input",Object(R.throttle)(function(rt){o.nativeclick=!0,o.value=Object(R.handleCSSVariables)(rt.target.value),o.onColorPicked(o.value),Object(R.setCustomColorCache)(o.value,o.pluginType),v.style.backgroundColor=o.value,l=!0,v.click()},30)),document.body.appendChild(T),setTimeout(function(){T.focus(),T.click()},0)}})}},{key:"attributeChangedCallback",value:function(o,l,v){o=="disabled"&&this.colorBtn&&(v!=null?this.colorBtn.setAttribute("disabled","disabled"):this.colorBtn.removeAttribute("disabled")),o=="dir"&&this.popover&&v!=null&&(this.popover.dir=v)}},{key:"defaultvalue",get:function(){return this.defaulColor},set:function(o){this.setAttribute("defaultvalue",o)}},{key:"value",get:function(){return this.$value},set:function(o){o&&(this.$value=o,this.colorBtn.style.setProperty("--themeColor",this.nativeclick?Object(R.setDefaultColorCache)(o,this.pluginType):Object(R.getDefaultColorCache)(o,this.pluginType)),this.nativeclick?(this.nativeclick=!1,this.dispatchEvent(new CustomEvent("change",{detail:{value:this.value}}))):this.colorPane?this.colorPane.value=this.value:this.defaultvalue=this.value)}},{key:"type",get:function(){return this.getAttribute("type")}},{key:"disabled",get:function(){return this.getAttribute("disabled")!==null},set:function(o){o===null||o===!1?this.removeAttribute("disabled"):this.setAttribute("disabled","")}},{key:"dir",get:function(){return this.getAttribute("dir")},set:function(o){this.setAttribute("dir",o)}}]),i}(X(HTMLElement));customElements.get("xy-color-picker")||customElements.define("xy-color-picker",W)}])})})(tt);const at=it(tt.exports);export{at as C};
//# sourceMappingURL=editorjs-text-color-plugin@1.13.1.js.map
