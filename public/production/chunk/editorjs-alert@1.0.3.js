import{g as _}from"./@editorjs_checklist@1.4.0.js";var j={exports:{}};(function(C,L){(function(h,v){C.exports=v()})(window,function(){return function(h){var v={};function u(c){if(v[c])return v[c].exports;var s=v[c]={i:c,l:!1,exports:{}};return h[c].call(s.exports,s,s.exports,u),s.l=!0,s.exports}return u.m=h,u.c=v,u.d=function(c,s,f){u.o(c,s)||Object.defineProperty(c,s,{enumerable:!0,get:f})},u.r=function(c){typeof Symbol<"u"&&Symbol.toStringTag&&Object.defineProperty(c,Symbol.toStringTag,{value:"Module"}),Object.defineProperty(c,"__esModule",{value:!0})},u.t=function(c,s){if(1&s&&(c=u(c)),8&s||4&s&&typeof c=="object"&&c&&c.__esModule)return c;var f=Object.create(null);if(u.r(f),Object.defineProperty(f,"default",{enumerable:!0,value:c}),2&s&&typeof c!="string")for(var d in c)u.d(f,d,function(b){return c[b]}.bind(null,d));return f},u.n=function(c){var s=c&&c.__esModule?function(){return c.default}:function(){return c};return u.d(s,"a",s),s},u.o=function(c,s){return Object.prototype.hasOwnProperty.call(c,s)},u.p="/",u(u.s=1)}([function(h,v){h.exports='<svg xmlns="http://www.w3.org/2000/svg" fill="#000" height="18" width="18" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"></path></svg>'},function(h,v,u){u.r(v),u.d(v,"default",function(){return x});var c=u(0),s=u.n(c);function f(a){return function(e){if(Array.isArray(e))return d(e)}(a)||function(e){if(typeof Symbol<"u"&&Symbol.iterator in Object(e))return Array.from(e)}(a)||function(e,n){if(!!e){if(typeof e=="string")return d(e,n);var r=Object.prototype.toString.call(e).slice(8,-1);if(r==="Object"&&e.constructor&&(r=e.constructor.name),r==="Map"||r==="Set")return Array.from(e);if(r==="Arguments"||/^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(r))return d(e,n)}}(a)||function(){throw new TypeError(`Invalid attempt to spread non-iterable instance.
In order to be iterable, non-array objects must have a [Symbol.iterator]() method.`)}()}function d(a,e){(e==null||e>a.length)&&(e=a.length);for(var n=0,r=new Array(e);n<e;n++)r[n]=a[n];return r}function b(a,e){var n=Object.keys(a);if(Object.getOwnPropertySymbols){var r=Object.getOwnPropertySymbols(a);e&&(r=r.filter(function(t){return Object.getOwnPropertyDescriptor(a,t).enumerable})),n.push.apply(n,r)}return n}function w(a){for(var e=1;e<arguments.length;e++){var n=arguments[e]!=null?arguments[e]:{};e%2?b(Object(n),!0).forEach(function(r){S(a,r,n[r])}):Object.getOwnPropertyDescriptors?Object.defineProperties(a,Object.getOwnPropertyDescriptors(n)):b(Object(n)).forEach(function(r){Object.defineProperty(a,r,Object.getOwnPropertyDescriptor(n,r))})}return a}function S(a,e,n){return e in a?Object.defineProperty(a,e,{value:n,enumerable:!0,configurable:!0,writable:!0}):a[e]=n,a}function m(a,e){for(var n=0;n<e.length;n++){var r=e[n];r.enumerable=r.enumerable||!1,r.configurable=!0,"value"in r&&(r.writable=!0),Object.defineProperty(a,r.key,r)}}function E(a,e,n){return e&&m(a.prototype,e),n&&m(a,n),a}/**
 * Alert block for the Editor.js.
 *
 * @author Vishal Telangre
 * @license MIT
 */u(2).toString();var x=function(){function a(e){var n=e.data,r=e.config,t=e.api,o=e.readOnly;(function(i,l){if(!(i instanceof l))throw new TypeError("Cannot call a class as a function")})(this,a),this.api=t,this.defaultType=r.defaultType||a.DEFAULT_TYPE,this.messagePlaceholder=r.messagePlaceholder||a.DEFAULT_MESSAGE_PLACEHOLDER,this.data={type:a.ALERT_TYPES.includes(n.type)?n.type:this.defaultType,message:n.message||""},this.container=void 0,this.readOnly=o}return E(a,[{key:"CSS",get:function(){return{settingsButton:this.api.styles.settingsButton,settingsButtonActive:this.api.styles.settingsButtonActive,wrapper:"cdx-alert",wrapperForType:function(e){return"cdx-alert-".concat(e)},message:"cdx-alert__message"}}}],[{key:"toolbox",get:function(){return{icon:s.a,title:"Alert"}}},{key:"enableLineBreaks",get:function(){return!0}},{key:"DEFAULT_TYPE",get:function(){return"info"}},{key:"DEFAULT_MESSAGE_PLACEHOLDER",get:function(){return"Type here..."}},{key:"ALERT_TYPES",get:function(){return["primary","secondary","info","success","warning","danger","light","dark"]}}]),E(a,[{key:"render",value:function(){var e=[this.CSS.wrapper,this.CSS.wrapperForType(this.data.type)];this.container=this._make("div",e);var n=this._make("div",[this.CSS.message],{contentEditable:!this.readOnly,innerHTML:this.data.message});return n.dataset.placeholder=this.messagePlaceholder,this.container.appendChild(n),this.container}},{key:"renderSettings",value:function(){var e=this,n=this._make("div");return a.ALERT_TYPES.forEach(function(r){var t=e._make("div",[e.CSS.settingsButton,e.CSS.wrapper,e.CSS.wrapperForType(r)],{innerHTML:"A"});e.data.type===r&&t.classList.add(e.CSS.settingsButtonActive),t.addEventListener("click",function(){e._changeAlertType(r),n.querySelectorAll(".".concat(e.CSS.settingsButton)).forEach(function(o){return o.classList.remove(e.CSS.settingsButtonActive)}),t.classList.add(e.CSS.settingsButtonActive)}),n.appendChild(t)}),n}},{key:"_changeAlertType",value:function(e){var n=this;this.data.type=e,a.ALERT_TYPES.forEach(function(r){var t=n.CSS.wrapperForType(r);n.container.classList.remove(t),e===r&&n.container.classList.add(t)})}},{key:"save",value:function(e){var n=e.querySelector(".".concat(this.CSS.message));return w(w({},this.data),{},{message:n.innerHTML})}},{key:"_make",value:function(e){var n,r=arguments.length>1&&arguments[1]!==void 0?arguments[1]:null,t=arguments.length>2&&arguments[2]!==void 0?arguments[2]:{},o=document.createElement(e);Array.isArray(r)?(n=o.classList).add.apply(n,f(r)):r&&o.classList.add(r);for(var i in t)o[i]=t[i];return o}},{key:"onPaste",value:function(e){var n=e.detail.data;this.data={type:this.defaultType,message:n.innerHTML||""}}}],[{key:"isReadOnlySupported",get:function(){return!0}},{key:"conversionConfig",get:function(){var e=this;return{export:function(n){return n.message},import:function(n){return{message:n,type:e.DEFAULT_TYPE}}}}},{key:"sanitize",get:function(){return{type:!1,message:!0}}}]),a}()},function(h,v,u){var c=u(3),s=u(4);typeof(s=s.__esModule?s.default:s)=="string"&&(s=[[h.i,s,""]]);var f={insert:"head",singleton:!1};c(s,f),h.exports=s.locals||{}},function(h,v,u){var c,s=function(){return c===void 0&&(c=Boolean(window&&document&&document.all&&!window.atob)),c},f=function(){var t={};return function(o){if(t[o]===void 0){var i=document.querySelector(o);if(window.HTMLIFrameElement&&i instanceof window.HTMLIFrameElement)try{i=i.contentDocument.head}catch{i=null}t[o]=i}return t[o]}}(),d=[];function b(t){for(var o=-1,i=0;i<d.length;i++)if(d[i].identifier===t){o=i;break}return o}function w(t,o){for(var i={},l=[],p=0;p<t.length;p++){var y=t[p],g=o.base?y[0]+o.base:y[0],A=i[g]||0,T="".concat(g," ").concat(A);i[g]=A+1;var O=b(T),k={css:y[1],media:y[2],sourceMap:y[3]};O!==-1?(d[O].references++,d[O].updater(k)):d.push({identifier:T,updater:r(k,o),references:1}),l.push(T)}return l}function S(t){var o=document.createElement("style"),i=t.attributes||{};if(i.nonce===void 0){var l=u.nc;l&&(i.nonce=l)}if(Object.keys(i).forEach(function(y){o.setAttribute(y,i[y])}),typeof t.insert=="function")t.insert(o);else{var p=f(t.insert||"head");if(!p)throw new Error("Couldn't find a style target. This probably means that the value for the 'insert' parameter is invalid.");p.appendChild(o)}return o}var m,E=(m=[],function(t,o){return m[t]=o,m.filter(Boolean).join(`
`)});function x(t,o,i,l){var p=i?"":l.media?"@media ".concat(l.media," {").concat(l.css,"}"):l.css;if(t.styleSheet)t.styleSheet.cssText=E(o,p);else{var y=document.createTextNode(p),g=t.childNodes;g[o]&&t.removeChild(g[o]),g.length?t.insertBefore(y,g[o]):t.appendChild(y)}}function a(t,o,i){var l=i.css,p=i.media,y=i.sourceMap;if(p?t.setAttribute("media",p):t.removeAttribute("media"),y&&btoa&&(l+=`
/*# sourceMappingURL=data:application/json;base64,`.concat(btoa(unescape(encodeURIComponent(JSON.stringify(y))))," */")),t.styleSheet)t.styleSheet.cssText=l;else{for(;t.firstChild;)t.removeChild(t.firstChild);t.appendChild(document.createTextNode(l))}}var e=null,n=0;function r(t,o){var i,l,p;if(o.singleton){var y=n++;i=e||(e=S(o)),l=x.bind(null,i,y,!1),p=x.bind(null,i,y,!0)}else i=S(o),l=a.bind(null,i,o),p=function(){(function(g){if(g.parentNode===null)return!1;g.parentNode.removeChild(g)})(i)};return l(t),function(g){if(g){if(g.css===t.css&&g.media===t.media&&g.sourceMap===t.sourceMap)return;l(t=g)}else p()}}h.exports=function(t,o){(o=o||{}).singleton||typeof o.singleton=="boolean"||(o.singleton=s());var i=w(t=t||[],o);return function(l){if(l=l||[],Object.prototype.toString.call(l)==="[object Array]"){for(var p=0;p<i.length;p++){var y=b(i[p]);d[y].references--}for(var g=w(l,o),A=0;A<i.length;A++){var T=b(i[A]);d[T].references===0&&(d[T].updater(),d.splice(T,1))}i=g}}}},function(h,v,u){(v=u(5)(!1)).push([h.i,`.cdx-alert {
  position: relative;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 10px;
}

.cdx-alert__message {
  outline: none;
}

.cdx-alert [contentEditable='true'][data-placeholder]::before {
  position: absolute;
  content: attr(data-placeholder);
  color: #707684;
  font-weight: normal;
  opacity: 0;
}

.cdx-alert [contentEditable='true'][data-placeholder]:empty::before {
  opacity: 1;
}

.cdx-alert [contentEditable='true'][data-placeholder]:empty:focus::before {
  opacity: 0;
}

.cdx-alert-primary {
  background-color: #ebf8ff;
  border: 1px solid #4299e1;
  color: #2b6cb0;
}

.cdx-alert-secondary {
  background-color: #f7fafc;
  border: 1px solid #cbd5e0;
  color: #222731;
}

.cdx-alert-info {
  background-color: #e6fdff;
  border: 1px solid #4cd4ce;
  color: #00727c;
}

.cdx-alert-success {
  background-color: #f0fff4;
  border: 1px solid #68d391;
  color: #2f855a;
}

.cdx-alert-warning {
  background-color: #fffaf0;
  border: 1px solid #ed8936;
  color: #c05621;
}

.cdx-alert-danger {
  background-color: #fff5f5;
  border: 1px solid #fc8181;
  color: #c53030;
}

.cdx-alert-light {
  background-color: #fff;
  border: 1px solid #edf2f7;
  color: #1a202c;
}

.cdx-alert-dark {
  background-color: #2d3748;
  border: 1px solid #1a202c;
  color: #d3d3d3;
}

.cdx-alert.cdx-settings-button {
  margin: 3px;
  width: 28px;
  height: 28px;
  opacity: 0.5;
}

.cdx-alert.cdx-settings-button:hover {
  opacity: 1;
}

.cdx-alert.cdx-settings-button--active,
.cdx-alert.ce-settings__button--focused {
  font-weight: bold;
  opacity: 0.9;
}
`,""]),h.exports=v},function(h,v,u){h.exports=function(c){var s=[];return s.toString=function(){return this.map(function(f){var d=function(b,w){var S=b[1]||"",m=b[3];if(!m)return S;if(w&&typeof btoa=="function"){var E=(a=m,e=btoa(unescape(encodeURIComponent(JSON.stringify(a)))),n="sourceMappingURL=data:application/json;charset=utf-8;base64,".concat(e),"/*# ".concat(n," */")),x=m.sources.map(function(r){return"/*# sourceURL=".concat(m.sourceRoot||"").concat(r," */")});return[S].concat(x).concat([E]).join(`
`)}var a,e,n;return[S].join(`
`)}(f,c);return f[2]?"@media ".concat(f[2]," {").concat(d,"}"):d}).join("")},s.i=function(f,d,b){typeof f=="string"&&(f=[[null,f,""]]);var w={};if(b)for(var S=0;S<this.length;S++){var m=this[S][0];m!=null&&(w[m]=!0)}for(var E=0;E<f.length;E++){var x=[].concat(f[E]);b&&w[x[0]]||(d&&(x[2]?x[2]="".concat(d," and ").concat(x[2]):x[2]=d),s.push(x))}},s}}]).default})})(j);const M=_(j.exports);export{M as A};
//# sourceMappingURL=editorjs-alert@1.0.3.js.map
