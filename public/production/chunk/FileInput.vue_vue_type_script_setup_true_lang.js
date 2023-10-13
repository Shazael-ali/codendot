import{F as S}from"./model.js";import{a as $,d as I}from"./api.js";import{M as C}from"./bootstrap@5.2.3_@popperjs_core@2.11.6.js";import{t as h,b as E,d as L}from"./app.js";import{f as F,q as f,j as p,F as T,k as n,m as g,t as w,y as B,z as A,l as z,x as k,v as N}from"./@vue_runtime-core@3.2.47.js";import{l as x}from"./@vue_reactivity@3.2.47.js";import{n as q,I as _}from"./@vue_shared@3.2.47.js";import{_ as D}from"./_plugin-vue_export-helper.js";function M(e){const s=document.createElement("template");return e=e.trim(),s.innerHTML=e,s.content.firstChild}const R={noText:h("No"),yesText:h("Yes"),text:h("Are you sure?"),title:null},V=e=>`
    <div
      class="modal"
      tabindex="-1"
      id="${e.id}"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            ${e.title?`
                <div
                    class="modal-header"
                >
                    ${e.title}
                </div>
            `:""}
          <div class="modal-body">
            ${e.text}
          </div>
          <div class="modal-footer">
             <button
                type="button"
                class="btn btn-secondary btn-ko"
              >${e.noText}</button>
              <button
                type="button"
                class="btn btn-primary btn-ok"
              >${e.yesText}</button>
          </div>
        </div>
      </div>
    </div>
`;function j(e={}){return new Promise(s=>{var r,u;const d=E(),o=V({...R,...e,id:d}),c=M(o);if(c){document.body.appendChild(c);const l=document.getElementById(d);if(l){var a=new C(l,{backdrop:"static",keyboard:!1});const v=t=>{a.hide(),l.remove(),s(t)};(r=l==null?void 0:l.querySelector(".btn-ok"))==null||r.addEventListener("click",()=>{v(!0)}),(u=l==null?void 0:l.querySelector(".btn-ko"))==null||u.addEventListener("click",()=>{v(!1)}),a.show()}}})}const b=e=>(B("data-v-f608de17"),e=e(),A(),e),H={class:"select-file-component"},O={class:"file-output"},P={class:"extension"},U={class:"mime"},W={class:"size"},Y={class:"name"},G={key:0,class:"uploading"},J=b(()=>n("div",{class:"spinner-border text-primary",role:"status",style:{width:"3rem",height:"3rem"}},[n("span",{class:"visually-hidden"},"Loading...")],-1)),K=[J],Q={key:1,class:"actions"},X=b(()=>n("span",{class:"mdi mdi-eye"},null,-1)),Z=[X],ee=b(()=>n("span",{class:"mdi mdi-delete"},null,-1)),te=[ee],se={key:1,class:"file-input"},oe=["accept"],ne=b(()=>n("div",{class:"add-btn"},[n("span",{class:"mdi mdi-plus-thick"})],-1)),ae=F({__name:"SelectFile",props:{section:{default:"files"},accept:{default:"*"},url:{default:null}},emits:["file","add","remove","done","view","cancel"],setup(e,{emit:s}){const d=e,o=x(d.url||null),c=x(!1),a=t=>{const i=t.target.files;i.length>0?r(i[0]):s("cancel")},r=t=>{s("add","file",t);const i=new FileReader;i.onload=m=>{const y=m.target.result;s("add","base64",y),u(y,t.name)},i.onerror=()=>{L.error(`Error occurred reading file: ${t.name}`)},i.readAsDataURL(t)},u=(t,i)=>{t?(c.value=!0,o.value=t,$().post("/media/file",{section:d.section,base64:t,name:i}).then(({data:m})=>{m={...m},o.value=m,s("file",m)}).finally(()=>{c.value=!1,s("done",t)})):I({title:"Something went wrong"})},l=()=>{o.value&&window.open(o.value.url,"_blank")},v=()=>{j({title:"Remove File"}).then(t=>{t&&(o.value=null,s("file",null),s("remove"))})};return(t,i)=>(f(),p("div",H,[o.value?(f(),p(T,{key:0},[n("div",O,[n("div",{class:q({icon:!0,[o.value.extension]:!0})},[n("div",P,_(o.value.extension),1),n("div",U,_(o.value.mime),1),n("div",W,_(o.value.size),1)],2),n("div",Y,_(o.value.name),1)]),c.value?(f(),p("div",G,K)):g("",!0),c.value?g("",!0):(f(),p("div",Q,[n("button",{type:"button",class:"btn btn-primary btn-sm",onClick:l},Z),n("button",{type:"button",class:"btn btn-danger btn-sm",onClick:v},te)]))],64)):(f(),p("label",se,[n("input",{type:"file",onInput:a,class:"file-input",accept:Array.isArray(e.accept)?e.accept.join(","):e.accept},null,40,oe),w(t.$slots,"add",{},()=>[ne],!0)]))]))}});const le=D(ae,[["__scopeId","data-v-f608de17"]]),ve=F({__name:"FileInput",props:{field:null,noLabel:{type:Boolean,default:!1},section:{default:"files"},accept:{default:"*"}},setup(e){const s=e,d=a=>{s.field.update(a)},o=(a,r)=>{s.field.touch({target:{value:r}})},c=a=>{s.field.blur({target:{value:a}})};return(a,r)=>(f(),z(S,{field:e.field,"no-label":e.noLabel},{default:k(()=>{var u;return[N(le,{accept:e.accept,section:e.section,url:(u=e.field.value)!=null?u:null,onAdd:o,onFile:d,onDone:c},{add:k(()=>[w(a.$slots,"add")]),_:3},8,["accept","section","url"])]}),_:3},8,["field","no-label"]))}});export{ve as _,j as c};
//# sourceMappingURL=FileInput.vue_vue_type_script_setup_true_lang.js.map
