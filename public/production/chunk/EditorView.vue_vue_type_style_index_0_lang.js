var h=(a,e,t)=>{if(!e.has(a))throw TypeError("Cannot "+t)};var $=(a,e,t)=>(h(a,e,"read from private field"),t?t.call(a):e.get(a)),_=(a,e,t)=>{if(e.has(a))throw TypeError("Cannot add the same private member more than once");e instanceof WeakSet?e.add(a):e.set(a,t)},y=(a,e,t,l)=>(h(a,e,"write to private field"),l?l.call(a,t):e.set(a,t),t);import{u as O}from"./@vue_runtime-dom@3.2.47.js";import{b as k,n as c}from"./app.js";import{f as w,e as S,o as T,j as M,k as z,m as P}from"./@vue_runtime-core@3.2.47.js";import{l as V,u as m}from"./@vue_reactivity@3.2.47.js";var b;class o{constructor(e){_(this,b,void 0);this.block=e,y(this,b,k("block"))}get id(){return`${$(this,b)}-${this.block.id}`}get classes(){return[]}}b=new WeakMap;class E extends o{render(){const{text:e,level:t,alignment:l}=this.block.data;return`
            <h${t} style="text-align: ${l};">${e}</h${t}>
        `}}const B=Object.freeze(Object.defineProperty({__proto__:null,default:E},Symbol.toStringTag,{value:"Module"}));class R extends o{render(){const{text:e,alignment:t}=this.block.data;return`
            <p style="text-align: ${t};">${e}</p>
        `}}const q=Object.freeze(Object.defineProperty({__proto__:null,default:R},Symbol.toStringTag,{value:"Module"}));class L extends o{render(){const{file:e,caption:t}=this.block.data;return`
            <figure class="figure" data-size="${e.size}" data-width="${e.width}" data-height="${e.height}" data-mime="${e.mime}" data-bit="${e.bit}">
                <img src="${e.url}" alt="${t||e.url}" style="max-width: 100%;" >
                ${t&&`<figcaption>${t}</figcaption>`||""}
            </figure>
        `}get classes(){const{withBorder:e,stretched:t,withBackground:l}=this.block.data,s=[];return e&&s.push("image-border"),t&&s.push("image-stretched"),l&&s.push("image-bg"),s}}const W=Object.freeze(Object.defineProperty({__proto__:null,default:L},Symbol.toStringTag,{value:"Module"}));class H extends o{render(){const{html:e}=this.block.data;return`
            ${e}
        `}}const I=Object.freeze(Object.defineProperty({__proto__:null,default:H},Symbol.toStringTag,{value:"Module"}));class C extends o{render(){var s,i,r,d,u;const{withHeadings:e,content:t}=this.block.data;let l="";return e==="true"&&(l=`
                <thead>
                    <tr>
                        ${(r=(i=(s=t==null?void 0:t[0])==null?void 0:s.map(n=>`<th>${n}</th>`))==null?void 0:i.join(""))!=null?r:""}
                    </tr>
                </thead>
            `,t.splice(0,1)),`
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    ${l}
                    <tbody>
                        ${(u=(d=t==null?void 0:t.map(n=>{var f,v;return`
                            <tr>${(v=(f=n==null?void 0:n.map(g=>`<td>${g}</td>`))==null?void 0:f.join(""))!=null?v:""}</tr>
                        `}))==null?void 0:d.join(""))!=null?u:""}
                    </tbody>
                </table>
            </div>
        `}}const A=Object.freeze(Object.defineProperty({__proto__:null,default:C},Symbol.toStringTag,{value:"Module"}));class N extends o{render(){const{service:e,source:t,embed:l,width:s=700,height:i=400,caption:r}=this.block.data;return`
            <div style="display: flex; width: 100%; height: ${i}px; flex-direction: column; overflow: hidden;">
                <iframe src="${l}" width="${s}" height="${i}" style="--width:${s}px;--height:${i}px; flex-grow: 1; border: none; margin: 0; padding: 0;" data-url="${t}"></iframe>
                ${r?`<div class="caption">${r}</div>`:""}
            </div>
        `}get classes(){const{service:e}=this.block.data;return[e]}}const D=Object.freeze(Object.defineProperty({__proto__:null,default:N},Symbol.toStringTag,{value:"Module"}));class F extends o{render(){return""}}const G=Object.freeze(Object.defineProperty({__proto__:null,default:F},Symbol.toStringTag,{value:"Module"}));class J extends o{render(){const{text:e,caption:t,alignment:l}=this.block.data;return`
            <div class="text" style="text-align:${l}">${e}</div>
            <div class="caption">${t}</div>
        `}}const K=Object.freeze(Object.defineProperty({__proto__:null,default:J},Symbol.toStringTag,{value:"Module"}));class Q extends o{render(){const{items:e,style:t}=this.block.data;return x(t==="ordered"?"ol":"ul",e)}}function x(a,e){return`
            <${a}>
                ${e.map(({content:t,items:l=[]})=>`<li><div>${t}</div>${x(a,l)}</li>`).join("")}
            </${a}>
        `}const U=Object.freeze(Object.defineProperty({__proto__:null,default:Q},Symbol.toStringTag,{value:"Module"}));class X extends o{render(){const{items:e,style:t}=this.block.data,l=t==="ordered"?"ol":"ul";return`
            <${l}>
                ${e.map(({text:s,checked:i})=>`<li class="${i?"checked":""}"><span class="mdi mdi-checkbox-${i?"marked":"blank"}-outline"></span>&nbsp;${s}</li>`).join("")}
            </${l}>
        `}}const Y=Object.freeze(Object.defineProperty({__proto__:null,default:X},Symbol.toStringTag,{value:"Module"}));class Z extends o{render(){const{type:e,message:t}=this.block.data;return`
            <div class="alert alert-${e}">${t}</div>
        `}}const ee=Object.freeze(Object.defineProperty({__proto__:null,default:Z},Symbol.toStringTag,{value:"Module"}));class te extends o{render(){const{title:e,message:t}=this.block.data;return`
            <div class="alert alert-warning">
                <h3>${e}</h3>
                <p>${t}</p>
            </div>
        `}}const ae=Object.freeze(Object.defineProperty({__proto__:null,default:te},Symbol.toStringTag,{value:"Module"}));class le extends o{render(){const{link:e,meta:{image:{url:t},title:l,description:s,keywords:i,site_name:r}}=this.block.data;return`
            <a href="${e}" target="_blank" class="link-view">
                <div class="image" style="--image: url(${t});"></div>
                <div class="info">
                    <h4 class="title">${l}</h4>
                    <p class="description">${s}</p>
                    <div class="keywords">${i}</div>
                    <div class="site">${r}</div>
                </div>
            </a>
        `}}const se=Object.freeze(Object.defineProperty({__proto__:null,default:le},Symbol.toStringTag,{value:"Module"}));class ie extends o{render(){const{title:e,image:t,text:l,direction:s,widthOptions:i}=this.block.data,r=i,d=12-i;return s=="right"?`<div class="row right">
	<div class="col-12 col-md-${r} text"  data-aos="fade-up">
		<div class="title">
			<h2>${e}</h2>
		</div>
		<div class="cont">
			<p>${c(l)}</p>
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
			<p>${c(l)}</p>
		</div>
	</div>
</div>
`}}const re=Object.freeze(Object.defineProperty({__proto__:null,default:ie},Symbol.toStringTag,{value:"Module"}));class oe extends o{render(){const{title:e,icon:t,text:l,direction:s,widthOptions:i}=this.block.data,r=i,d=12-i;return s=="right"?`<div class="row right">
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
			<p>${c(l)}</p>
		</div>
	</div>
</div>
        `:`<div class="row left">
	<div class="col-12 col-md-${d} text"  data-aos="fade-left" data-aos="fade">
			<div class="cont">
			<p>${c(l)}</p>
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
`}}const de=Object.freeze(Object.defineProperty({__proto__:null,default:oe},Symbol.toStringTag,{value:"Module"})),j=Object.freeze(Object.defineProperty({__proto__:null,header:B,paragraph:q,image:W,raw:I,table:A,embed:D,delimiter:G,quote:K,list:U,checklist:Y,alert:ee,warning:ae,linkTool:se,ItemsRowTwo:re,ListRepeater:de},Symbol.toStringTag,{value:"Module"})),p={"call-out":a=>`<div class="tunes tunes-call-out">${a}</div>`,citation:a=>`<div class="tunes tunes-citation">${a}</div>`,details:a=>`<div class="tunes tunes-details">${a}</div>`},ne=Object.freeze(Object.defineProperty({__proto__:null,default:p},Symbol.toStringTag,{value:"Module"})),ce=Object.freeze(Object.defineProperty({__proto__:null,textVariant:ne},Symbol.toStringTag,{value:"Module"}));function ue(a,e){var t,l;if(Object.hasOwn(e.tunes,"textVariant")&&Object.hasOwn(ce,"textVariant")){const s=(l=p==null?void 0:p[(t=e.tunes)==null?void 0:t.textVariant])!=null?l:null;if(s)return s(a)}return a}function ve(a){var t;const e=[];return a.blocks.forEach(l=>{if(Object.hasOwn(j,l.type)){const s=j[l.type].default,i=new s(l);e.push(`
                <div id="${i.id}" class="block block-${l.type} ${i.classes.join(" ")}">
                    ${ue(i.render(),l)}
                </div>
            `)}}),(t=e.join(""))!=null?t:""}const be={class:"editor-view-wrapper"},fe=["innerHTML"],_e=w({__name:"EditorView",props:{content:null,rtl:{type:Boolean,default:!1}},setup(a){const{content:e,rtl:t}=a;O(u=>({60891765:m(s),"049289eb":m(i)}));const l=V(null),s=t?"rtl":"ltr",i=t?"right !important":"left",r=S(()=>ve(e)),d=()=>{var n;((n=l.value)==null?void 0:n.querySelectorAll(".block-embed")).forEach(f=>{const v=f.querySelector("iframe");v&&v.addEventListener("load",g=>{})})};return T(()=>{d()}),(u,n)=>(P(),M("div",be,[z("div",{ref_key:"container",ref:l,innerHTML:m(r),class:"editor-view"},null,8,fe)]))}});export{_e as _};
//# sourceMappingURL=EditorView.vue_vue_type_style_index_0_lang.js.map
