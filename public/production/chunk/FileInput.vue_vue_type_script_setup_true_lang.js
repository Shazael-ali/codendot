import{F as S}from"./model.js";import{a as C,d as x}from"./api.js";import{M as E}from"./bootstrap@5.2.3_@popperjs_core@2.11.6.js";import{t as _,b as L,d as T}from"./app.js";import{f as w,t as p,k as f,F as B,l,s as k,v as $,m as I,z as h,y as A}from"./@vue_runtime-core@3.5.17.js";import{v as F}from"./@vue_reactivity@3.5.17.js";import{q as z,I as b}from"./@vue_shared@3.5.17.js";import{_ as N}from"./_plugin-vue_export-helper.js";function q(n){const i=document.createElement("template");return n=n.trim(),i.innerHTML=n,i.content.firstChild}const D={noText:_("No"),yesText:_("Yes"),text:_("Are you sure?"),title:null},M=n=>`
    <div
      class="modal"
      tabindex="-1"
      id="${n.id}"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            ${n.title?`
                <div
                    class="modal-header"
                >
                    ${n.title}
                </div>
            `:""}
          <div class="modal-body">
            ${n.text}
          </div>
          <div class="modal-footer">
             <button
                type="button"
                class="btn btn-secondary btn-ko"
              >${n.noText}</button>
              <button
                type="button"
                class="btn btn-primary btn-ok"
              >${n.yesText}</button>
          </div>
        </div>
      </div>
    </div>
`;function R(n={}){return new Promise(i=>{var c,u;const r=L(),o=M({...D,...n,id:r}),d=q(o);if(d){document.body.appendChild(d);const a=document.getElementById(r);if(a){var e=new E(a,{backdrop:"static",keyboard:!1});const v=y=>{e.hide(),a.remove(),i(y)};(c=a==null?void 0:a.querySelector(".btn-ok"))==null||c.addEventListener("click",()=>{v(!0)}),(u=a==null?void 0:a.querySelector(".btn-ko"))==null||u.addEventListener("click",()=>{v(!1)}),e.show()}}})}const V={class:"select-file-component"},j={class:"file-output"},H={class:"extension"},O={class:"mime"},P={class:"size"},U={class:"name"},W={key:0,class:"uploading"},Y={key:1,class:"actions"},G={key:1,class:"file-input"},J=["accept"],K=w({__name:"SelectFile",props:{section:{default:"files"},accept:{default:"*"},url:{default:null}},emits:["file","add","remove","done","view","cancel"],setup(n,{emit:i}){const r=n,o=F(r.url||null),d=F(!1),e=i,c=t=>{const s=t.target.files;s.length>0?u(s[0]):e("cancel")},u=t=>{e("add","file",t);const s=new FileReader;s.onload=m=>{const g=m.target.result;e("add","base64",g),a(g,t.name)},s.onerror=()=>{T.error(`Error occurred reading file: ${t.name}`)},s.readAsDataURL(t)},a=(t,s)=>{t?(d.value=!0,o.value=t,C().post("/media/file",{section:r.section,base64:t,name:s}).then(({data:m})=>{m={...m},o.value=m,e("file",m)}).finally(()=>{d.value=!1,e("done",t)})):x({title:"Something went wrong"})},v=()=>{o.value&&window.open(o.value.url,"_blank")},y=()=>{R({title:"Remove File"}).then(t=>{t&&(o.value=null,e("file",null),e("remove"))})};return(t,s)=>(p(),f("div",V,[o.value?(p(),f(B,{key:0},[l("div",j,[l("div",{class:z({icon:!0,[o.value.extension]:!0})},[l("div",H,b(o.value.extension),1),l("div",O,b(o.value.mime),1),l("div",P,b(o.value.size),1)],2),l("div",U,b(o.value.name),1)]),d.value?(p(),f("div",W,s[0]||(s[0]=[l("div",{class:"spinner-border text-primary",role:"status",style:{width:"3rem",height:"3rem"}},[l("span",{class:"visually-hidden"},"Loading...")],-1)]))):k("",!0),d.value?k("",!0):(p(),f("div",Y,[l("button",{type:"button",class:"btn btn-primary btn-sm",onClick:v},s[1]||(s[1]=[l("span",{class:"mdi mdi-eye"},null,-1)])),l("button",{type:"button",class:"btn btn-danger btn-sm",onClick:y},s[2]||(s[2]=[l("span",{class:"mdi mdi-delete"},null,-1)]))]))],64)):(p(),f("label",G,[l("input",{type:"file",onInput:c,class:"file-input",accept:Array.isArray(t.accept)?t.accept.join(","):t.accept},null,40,J),$(t.$slots,"add",{},()=>[s[3]||(s[3]=l("div",{class:"add-btn"},[l("span",{class:"mdi mdi-plus-thick"})],-1))],!0)]))]))}});const Q=N(K,[["__scopeId","data-v-f608de17"]]),ae=w({__name:"FileInput",props:{field:{},noLabel:{type:Boolean,default:!1},section:{default:"files"},accept:{default:"*"}},setup(n){const i=n,r=e=>{i.field.update(e)},o=(e,c)=>{i.field.touch({target:{value:c}})},d=e=>{i.field.blur({target:{value:e}})};return(e,c)=>(p(),I(S,{field:e.field,"no-label":e.noLabel},{default:h(()=>{var u;return[A(Q,{accept:e.accept,section:e.section,url:(u=e.field.value)!=null?u:null,onAdd:o,onFile:r,onDone:d},{add:h(()=>[$(e.$slots,"add")]),_:3},8,["accept","section","url"])]}),_:3},8,["field","no-label"]))}});export{ae as _,R as c};
//# sourceMappingURL=FileInput.vue_vue_type_script_setup_true_lang.js.map
