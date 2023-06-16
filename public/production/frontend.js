import{A as E}from"./chunk/aos@2.3.4.js";import"./chunk/@editorjs_checklist@1.4.0.js";(()=>{function v(){E.init({once:!0});const s=document.querySelector("body");s==null||s.classList.remove("loader-init"),s==null||s.classList.add("loaded"),window.addEventListener("beforeunload",function(){s==null||s.classList.remove("loaded"),s==null||s.classList.add("reload")}),window.addEventListener("scroll",function(){var e=document.querySelector(".header-wrapper"),t=window.pageYOffset||document.documentElement.scrollTop;t>10?e.classList.add("active"):e.classList.remove("active")});const h=document.querySelector(".intro"),d=document.querySelector(".point-light"),f=document.querySelector(".wrapper"),w=document.querySelector(".services");function y(e,t,n,c,o,r){return Math.hypot(e-c,t-o)<=n+r}h&&d&&f&&(window.addEventListener("mousemove",e=>{const t=h.getBoundingClientRect(),n=d.getBoundingClientRect(),c=w.getBoundingClientRect(),o=n.width/2,r=n.height/2;let i=e.clientX-t.left,a=e.clientY-t.top;o+i>t.width&&(i=t.width-o),r+a>t.height&&(a=t.height-r),i<o&&(i=o),a<r&&(a=r),y(c.left+c.width/2,c.top+c.height/2,c.width/2,n.left+n.width/2,n.top+n.height/2,n.width/2)?d.style.opacity="0":d.style.opacity="1",d.style.left=`${i-o}px`,d.style.top=`${a-r}px`,f.style.left=`-${i-o}px`,f.style.top=`-${a-r}px`}),h.addEventListener("mouseover",()=>{d.style.display="block"}),h.addEventListener("mouseout",()=>{d.style.display="none"}));const p=(e,t,n,c)=>{const o=e.join("&nbsp;&nbsp;&nbsp;*&nbsp;&nbsp;&nbsp;");o.length;const r=`
            <div class="svg-circle" style="--size:${t}px;--direction: ${n}; --opacity: ${c}">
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
                    ${o}
                  </textPath>
                </text>
              </svg>
            </div>
          `;document.querySelector(".services").insertAdjacentHTML("beforeend",r)};p(["Customized solution","Ecommerce Services","SEO"],350,"alternate",1),p(["Web Development (CMS)","Mobile Apps","Chatbot Services"],480,"alternate-reverse",.7),((e=200)=>{const t=document.querySelector(".matrix"),n=t.getContext("2d");t.width=window.innerWidth,t.height=window.innerHeight;const c=["0","1"],o=30,r=Math.floor(t.width/o),i=[];for(let l=0;l<r;l++)i[l]=1;function a(){if(n){n.fillStyle="rgba(0, 0, 0, .1)",n.fillRect(0,0,t.width,t.height);for(let l=0;l<i.length;l++){const S=c[Math.floor(Math.random()*c.length)];n.fillStyle="#fff",n.fillText(S,l*o,i[l]*o),i[l]++,i[l]*o>t.height&&Math.random()>.95&&(i[l]=0)}}}setInterval(a,e)})(90),document.querySelectorAll(".product").forEach(e=>{e.addEventListener("mouseenter",function(){x(this)}),e.addEventListener("mouseleave",function(){L(this)})});function x(e){e.style.scale="0.5"}function L(e){e.style.scale="0.6"}const u=document.getElementById("scroll-down"),m=document.getElementById("section-1"),g=document.getElementById("header");u&&m&&g&&u.addEventListener("click",()=>{const e=g.offsetHeight,t=m.offsetTop-e;window.scrollTo({top:t,behavior:"smooth"})})}document.addEventListener("readystatechange",async s=>{s.target.readyState==="complete"&&v()})})();
//# sourceMappingURL=frontend.js.map
