import{A as E}from"./chunk/aos@2.3.4.js";import"./chunk/@editorjs_checklist@1.4.0.js";(()=>{function v(){E.init({once:!0,duration:650});const i=document.querySelector("body");i==null||i.classList.remove("loader-init"),i==null||i.classList.add("loaded"),window.addEventListener("beforeunload",function(){i==null||i.classList.remove("loaded"),i==null||i.classList.add("reload")}),window.addEventListener("scroll",function(){var e=document.querySelector(".header-wrapper"),t=window.pageYOffset||document.documentElement.scrollTop;t>10?e.classList.add("active"):e.classList.remove("active")});const h=document.querySelector(".intro"),d=document.querySelector(".point-light"),f=document.querySelector(".wrapper"),w=document.querySelector(".services");function y(e,t,o,c,n,r){return Math.hypot(e-c,t-n)<=o+r}h&&d&&f&&(window.addEventListener("mousemove",e=>{const t=h.getBoundingClientRect(),o=d.getBoundingClientRect(),c=w.getBoundingClientRect(),n=o.width/2,r=o.height/2;let s=e.clientX-t.left,a=e.clientY-t.top;n+s>t.width&&(s=t.width-n),r+a>t.height&&(a=t.height-r),s<n&&(s=n),a<r&&(a=r),y(c.left+c.width/2,c.top+c.height/2,c.width/2,o.left+o.width/2,o.top+o.height/2,o.width/2)?d.style.opacity="0":d.style.opacity="1",d.style.left=`${s-n}px`,d.style.top=`${a-r}px`,f.style.left=`-${s-n}px`,f.style.top=`-${a-r}px`}),h.addEventListener("mouseover",()=>{d.style.display="block"}),h.addEventListener("mouseout",()=>{d.style.display="none"}));const u=(e,t,o,c)=>{const n=e.join("&nbsp;&nbsp;&nbsp;*&nbsp;&nbsp;&nbsp;"),r=`
            <div class="svg-circle" style="--size:${t}px;--direction: ${o}; --opacity: ${c}">
              <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 500 500">
                <title>Red Hot Chilli Peppers Logo</title>
                <defs>
                  <path d="M 250, 250 m -250, 0 a 250,250 0 1,0 500,0 a 250,250 0 1,0 -500,0" id="textcircle${t}" />
                  <style>
                    text {
                      font-size: ${t/20}px;
                      font-family:"Poppins", sans-serif;
                      font-weight: 700;
                      text-transform: uppercase;
                      letter-spacing: 3px;
                    }
                  </style>
                </defs>
                <text dx="0" dy="0" textpath="1600">
                  <textPath xlink:href="#textcircle${t}">
                    ${n}
                  </textPath>
                </text>
              </svg>
            </div>
          `;document.querySelector(".services").insertAdjacentHTML("beforeend",r)};u(["Customized solution","Ecommerce Services","SEO"],350,"alternate-reverse",1),u(["Web Development (CMS)","Mobile Apps","Chatbot Services"],480,"alternate",.7),((e=200)=>{const t=document.querySelector(".matrix"),o=t.getContext("2d");t.width=window.innerWidth,t.height=window.innerHeight;const c=["0","1"],n=30,r=Math.floor(t.width/n),s=[];for(let l=0;l<r;l++)s[l]=1;function a(){if(o){o.fillStyle="rgba(0, 0, 0, .1)",o.fillRect(0,0,t.width,t.height);for(let l=0;l<s.length;l++){const S=c[Math.floor(Math.random()*c.length)];o.fillStyle="#fff",o.fillText(S,l*n,s[l]*n),s[l]++,s[l]*n>t.height&&Math.random()>.95&&(s[l]=0)}}}setInterval(a,e)})(90),document.querySelectorAll(".product").forEach(e=>{e.addEventListener("mouseenter",function(){x(this)}),e.addEventListener("mouseleave",function(){L(this)})});function x(e){e.style.scale="0.5"}function L(e){e.style.scale="0.6"}const p=document.getElementById("scroll-down"),m=document.getElementById("section-1"),g=document.getElementById("header");p&&m&&g&&p.addEventListener("click",()=>{const e=g.offsetHeight,t=m.offsetTop-e;window.scrollTo({top:t,behavior:"smooth"})})}document.addEventListener("readystatechange",async i=>{i.target.readyState==="complete"&&v()})})();
//# sourceMappingURL=frontend.js.map
