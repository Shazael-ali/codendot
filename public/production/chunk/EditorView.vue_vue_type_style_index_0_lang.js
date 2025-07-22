var m=(a,e,t)=>{if(!e.has(a))throw TypeError("Cannot "+t)};var h=(a,e,t)=>(m(a,e,"read from private field"),t?t.call(a):e.get(a)),$=(a,e,t)=>{if(e.has(a))throw TypeError("Cannot add the same private member more than once");e instanceof WeakSet?e.add(a):e.set(a,t)},_=(a,e,t,s)=>(m(a,e,"write to private field"),s?s.call(a,t):e.set(a,t),t);import{u as O}from"./@vue_runtime-dom@3.5.17.js";import{b as k,n as c}from"./app.js";import{f as w,e as S,a as T,k as M,l as z,t as P}from"./@vue_runtime-core@3.5.17.js";import{v as V,B as y}from"./@vue_reactivity@3.5.17.js";var b;class o{constructor(e){$(this,b,void 0);this.block=e,_(this,b,k("block"))}get id(){return`${h(this,b)}-${this.block.id}`}get classes(){return[]}}b=new WeakMap;class B extends o{render(){const{text:e,level:t,alignment:s}=this.block.data;return`
            <h${t} style="text-align: ${s};">${e}</h${t}>
        `}}const E=Object.freeze(Object.defineProperty({__proto__:null,default:B},Symbol.toStringTag,{value:"Module"}));class R extends o{render(){const{text:e,alignment:t}=this.block.data;return`
            <p style="text-align: ${t};">${e}</p>
        `}}const q=Object.freeze(Object.defineProperty({__proto__:null,default:R},Symbol.toStringTag,{value:"Module"}));class L extends o{render(){const{file:e,caption:t}=this.block.data;return`
            <figure class="figure" data-size="${e.size}" data-width="${e.width}" data-height="${e.height}" data-mime="${e.mime}" data-bit="${e.bit}">
                <img src="${e.url}" alt="${t||e.url}" style="max-width: 100%;" >
                ${t&&`<figcaption>${t}</figcaption>`||""}
            </figure>
        `}get classes(){const{withBorder:e,stretched:t,withBackground:s}=this.block.data,l=[];return e&&l.push("image-border"),t&&l.push("image-stretched"),s&&l.push("image-bg"),l}}const W=Object.freeze(Object.defineProperty({__proto__:null,default:L},Symbol.toStringTag,{value:"Module"}));class H extends o{render(){const{html:e}=this.block.data;return`
            ${e}
        `}}const I=Object.freeze(Object.defineProperty({__proto__:null,default:H},Symbol.toStringTag,{value:"Module"}));class C extends o{render(){var l,i,r,d,u;const{withHeadings:e,content:t}=this.block.data;let s="";return e==="true"&&(s=`
                <thead>
                    <tr>
                        ${(r=(i=(l=t==null?void 0:t[0])==null?void 0:l.map(n=>`<th>${n}</th>`))==null?void 0:i.join(""))!=null?r:""}
                    </tr>
                </thead>
            `,t.splice(0,1)),`
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    ${s}
                    <tbody>
                        ${(u=(d=t==null?void 0:t.map(n=>{var f,v;return`
                            <tr>${(v=(f=n==null?void 0:n.map(g=>`<td>${g}</td>`))==null?void 0:f.join(""))!=null?v:""}</tr>
                        `}))==null?void 0:d.join(""))!=null?u:""}
                    </tbody>
                </table>
            </div>
        `}}const A=Object.freeze(Object.defineProperty({__proto__:null,default:C},Symbol.toStringTag,{value:"Module"}));class N extends o{render(){const{service:e,source:t,embed:s,width:l=700,height:i=400,caption:r}=this.block.data;return`
            <div style="display: flex; width: 100%; height: ${i}px; flex-direction: column; overflow: hidden;">
                <iframe src="${s}" width="${l}" height="${i}" style="--width:${l}px;--height:${i}px; flex-grow: 1; border: none; margin: 0; padding: 0;" data-url="${t}"></iframe>
                ${r?`<div class="caption">${r}</div>`:""}
            </div>
        `}get classes(){const{service:e}=this.block.data;return[e]}}const D=Object.freeze(Object.defineProperty({__proto__:null,default:N},Symbol.toStringTag,{value:"Module"}));class F extends o{render(){return""}}const G=Object.freeze(Object.defineProperty({__proto__:null,default:F},Symbol.toStringTag,{value:"Module"}));class J extends o{render(){const{text:e,caption:t,alignment:s}=this.block.data;return`
            <div class="text" style="text-align:${s}">${e}</div>
            <div class="caption">${t}</div>
        `}}const K=Object.freeze(Object.defineProperty({__proto__:null,default:J},Symbol.toStringTag,{value:"Module"}));class Q extends o{render(){const{items:e,style:t}=this.block.data;return x(t==="ordered"?"ol":"ul",e)}}function x(a,e){return`
            <${a}>
                ${e.map(({content:t,items:s=[]})=>`<li><div>${t}</div>${x(a,s)}</li>`).join("")}
            </${a}>
        `}const U=Object.freeze(Object.defineProperty({__proto__:null,default:Q},Symbol.toStringTag,{value:"Module"}));class X extends o{render(){const{items:e,style:t}=this.block.data,s=t==="ordered"?"ol":"ul";return`
            <${s}>
                ${e.map(({text:l,checked:i})=>`<li class="${i?"checked":""}"><span class="mdi mdi-checkbox-${i?"marked":"blank"}-outline"></span>&nbsp;${l}</li>`).join("")}
            </${s}>
        `}}const Y=Object.freeze(Object.defineProperty({__proto__:null,default:X},Symbol.toStringTag,{value:"Module"}));class Z extends o{render(){const{type:e,message:t}=this.block.data;return`
            <div class="alert alert-${e}">${t}</div>
        `}}const ee=Object.freeze(Object.defineProperty({__proto__:null,default:Z},Symbol.toStringTag,{value:"Module"}));class te extends o{render(){const{title:e,message:t}=this.block.data;return`
            <div class="alert alert-warning">
                <h3>${e}</h3>
                <p>${t}</p>
            </div>
        `}}const ae=Object.freeze(Object.defineProperty({__proto__:null,default:te},Symbol.toStringTag,{value:"Module"}));class se extends o{render(){const{link:e,meta:{image:{url:t},title:s,description:l,keywords:i,site_name:r}}=this.block.data;return`
            <a href="${e}" target="_blank" class="link-view">
                <div class="image" style="--image: url(${t});"></div>
                <div class="info">
                    <h4 class="title">${s}</h4>
                    <p class="description">${l}</p>
                    <div class="keywords">${i}</div>
                    <div class="site">${r}</div>
                </div>
            </a>
        `}}const le=Object.freeze(Object.defineProperty({__proto__:null,default:se},Symbol.toStringTag,{value:"Module"}));class ie extends o{render(){const{title:e,image:t,text:s,direction:l,widthOptions:i}=this.block.data,r=i,d=12-i;return l=="right"?`<div class="row right">
	<div class="col-12 col-md-${r} text"  data-aos="fade-up">
		<div class="title">
			<h2>${e}</h2>
		</div>
		<div class="cont">
			<p>${c(s)}</p>
		</div>
	</div>
	<div class="col-12 col-md-${d} image">
		<div class="img"  data-aos="fade">
			<img src="${t.url}" alt="">
		</div>
	</div>
</div>
        `:`<div class="row left" >
	<div class="col-12 col-md-${d} image">
		<div class="img"  data-aos="fade">
			<img src="${t.url}" alt="">
		</div>
	</div>

	<div class="col-12 col-md-${r} text"  data-aos="fade-up">
		<div class="title">
			<h2>${e}</h2>
		</div>
		<div class="cont">
			<p>${c(s)}</p>
		</div>
	</div>
</div>
`}}const re=Object.freeze(Object.defineProperty({__proto__:null,default:ie},Symbol.toStringTag,{value:"Module"}));class oe extends o{render(){const{title:e,icon:t,text:s,direction:l,widthOptions:i}=this.block.data,r=i,d=12-i;return l=="right"?`<div class="row right">
	<div class="col-12 col-md-${r} li"  data-aos="fade-right">
		<div class="icon">
			<img src="${t.url}" alt="">
		</div>
		<div class="title">
			<h2>${c(e)}</h2>
		</div>
		
	</div>
	<div class="col-12 col-md-${d} text"  data-aos="fade">
	
		<div class="cont">
			<p>${c(s)}</p>
		</div>
	</div>
</div>
        `:`<div class="row left">
	<div class="col-12 col-md-${d} text"  data-aos="fade-left" data-aos="fade">
			<div class="cont">
			<p>${c(s)}</p>
		</div>
	</div>

	<div class="col-12 col-md-${r} li"  data-aos="fade-left">
	<div class="icon">
			<img src="${t.url}" alt="">
		</div>
		<div class="title">
			<h2>${c(e)}</h2>
		</div>
	</div>
</div>
`}}const de=Object.freeze(Object.defineProperty({__proto__:null,default:oe},Symbol.toStringTag,{value:"Module"})),j=Object.freeze(Object.defineProperty({__proto__:null,header:E,paragraph:q,image:W,raw:I,table:A,embed:D,delimiter:G,quote:K,list:U,checklist:Y,alert:ee,warning:ae,linkTool:le,ItemsRowTwo:re,ListRepeater:de},Symbol.toStringTag,{value:"Module"})),p={"call-out":a=>`<div class="tunes tunes-call-out">${a}</div>`,citation:a=>`<div class="tunes tunes-citation">${a}</div>`,details:a=>`<div class="tunes tunes-details">${a}</div>`},ne=Object.freeze(Object.defineProperty({__proto__:null,default:p},Symbol.toStringTag,{value:"Module"})),ce=Object.freeze(Object.defineProperty({__proto__:null,textVariant:ne},Symbol.toStringTag,{value:"Module"}));function ue(a,e){var t,s;if(Object.hasOwn(e.tunes,"textVariant")&&Object.hasOwn(ce,"textVariant")){const l=(s=p==null?void 0:p[(t=e.tunes)==null?void 0:t.textVariant])!=null?s:null;if(l)return l(a)}return a}function ve(a){var t;const e=[];return a.blocks.forEach(s=>{if(Object.hasOwn(j,s.type)){const l=j[s.type].default,i=new l(s);e.push(`
                <div id="${i.id}" class="block block-${s.type} ${i.classes.join(" ")}">
                    ${ue(i.render(),s)}
                </div>
            `)}}),(t=e.join(""))!=null?t:""}const be={class:"editor-view-wrapper"},fe=["innerHTML"],_e=w({__name:"EditorView",props:{content:{},rtl:{type:Boolean,default:!1}},setup(a){O(u=>({60891765:y(l),"049289eb":y(i)}));const{content:e,rtl:t}=a,s=V(null),l=t?"rtl":"ltr",i=t?"right !important":"left",r=S(()=>ve(e)),d=()=>{var n;((n=s.value)==null?void 0:n.querySelectorAll(".block-embed")).forEach(f=>{const v=f.querySelector("iframe");v&&v.addEventListener("load",g=>{})})};return T(()=>{d()}),(u,n)=>(P(),M("div",be,[z("div",{ref_key:"container",ref:s,innerHTML:r.value,class:"editor-view"},null,8,fe)]))}});export{_e as _};
//# sourceMappingURL=EditorView.vue_vue_type_style_index_0_lang.js.map
