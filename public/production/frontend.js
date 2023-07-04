import{A as E}from"./chunk/aos@2.3.4.js";import"./chunk/@editorjs_checklist@1.4.0.js";(()=>{function w(){E.init({once:!0,duration:650});const i=document.querySelector("body");i==null||i.classList.remove("loader-init"),i==null||i.classList.add("loaded"),window.addEventListener("beforeunload",function(){i==null||i.classList.remove("loaded"),i==null||i.classList.add("reload")}),window.addEventListener("scroll",function(){var e=document.querySelector(".header-wrapper"),t=window.pageYOffset||document.documentElement.scrollTop;t>10?e.classList.add("active"):e.classList.remove("active")});const h=document.querySelector(".intro"),d=document.querySelector(".point-light"),f=document.querySelector(".wrapper"),v=document.querySelector(".services");function y(e,t,n,c,o,r){return Math.hypot(e-c,t-o)<=n+r}h&&d&&f&&(window.addEventListener("mousemove",e=>{const t=h.getBoundingClientRect(),n=d.getBoundingClientRect(),c=v.getBoundingClientRect(),o=n.width/2,r=n.height/2;let s=e.clientX-t.left,a=e.clientY-t.top;o+s>t.width&&(s=t.width-o),r+a>t.height&&(a=t.height-r),s<o&&(s=o),a<r&&(a=r),y(c.left+c.width/2,c.top+c.height/2,c.width/2,n.left+n.width/2,n.top+n.height/2,n.width/2)?d.style.opacity="0":d.style.opacity="1",d.style.left=`${s-o}px`,d.style.top=`${a-r}px`,f.style.left=`-${s-o}px`,f.style.top=`-${a-r}px`}),h.addEventListener("mouseover",()=>{d.style.display="block"}),h.addEventListener("mouseout",()=>{d.style.display="none"}));const u=(e,t,n,c)=>{const o=e.join("&nbsp;&nbsp;&nbsp;*&nbsp;&nbsp;&nbsp;"),r=`
            <div class="svg-circle" style="--size:${t}px;--direction: ${n}; --opacity: ${c}">
              <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 500 500">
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
          `;document.querySelector(".services").insertAdjacentHTML("beforeend",r)};u(["Digital Information","e-commerce and web solution"],350,"alternate-reverse",1),u(["API","ChatGPT","WP","APP","Hosting","CMS","SEO","SEM and SM"],480,"alternate",.7),((e=200)=>{const t=document.querySelector(".matrix"),n=t.getContext("2d");t.width=window.innerWidth,t.height=window.innerHeight;const c=["0","1"],o=30,r=Math.floor(t.width/o),s=[];for(let l=0;l<r;l++)s[l]=1;function a(){if(n){n.fillStyle="rgba(0, 0, 0, .1)",n.fillRect(0,0,t.width,t.height);for(let l=0;l<s.length;l++){const L=c[Math.floor(Math.random()*c.length)];n.fillStyle="#fff",n.fillText(L,l*o,s[l]*o),s[l]++,s[l]*o>t.height&&Math.random()>.95&&(s[l]=0)}}}setInterval(a,e)})(90),document.querySelectorAll(".product").forEach(e=>{e.addEventListener("mouseenter",function(){x(this)}),e.addEventListener("mouseleave",function(){S(this)})});function x(e){e.style.scale="0.5"}function S(e){e.style.scale="0.6"}const p=document.getElementById("scroll-down"),m=document.getElementById("section-1"),g=document.getElementById("header");p&&m&&g&&p.addEventListener("click",()=>{const e=g.offsetHeight,t=m.offsetTop-e;window.scrollTo({top:t,behavior:"smooth"})})}document.addEventListener("readystatechange",async i=>{i.target.readyState==="complete"&&w()})})();
//# sourceMappingURL=frontend.js.map
