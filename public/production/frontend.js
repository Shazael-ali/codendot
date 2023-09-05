import{A as $}from"./chunk/aos@2.3.4.js";import"./chunk/@editorjs_checklist@1.4.0.js";(()=>{function x(){$.init({once:!0,duration:650});const s=document.querySelector("body");s==null||s.classList.remove("loader-init"),s==null||s.classList.add("loaded"),window.addEventListener("beforeunload",function(){s==null||s.classList.remove("loaded"),s==null||s.classList.add("reload")});const f=document.querySelectorAll(".cnd-slide-background"),p=document.querySelectorAll(".cnd-slide-project");let h=0;function L(){f[h].classList.remove("active"),p[h].classList.remove("active"),h=(h+1)%f.length,f[h].classList.add("active"),p[h].classList.add("active")}setInterval(L,5e3),window.addEventListener("scroll",function(){var e=document.querySelector(".header-wrapper"),t=window.pageYOffset||document.documentElement.scrollTop;t>10?e.classList.add("active"):e.classList.remove("active")});const u=document.querySelector(".intro"),d=document.querySelector(".point-light"),m=document.querySelector(".wrapper"),S=document.querySelector(".services");function E(e,t,n,c,o,l){return Math.hypot(e-c,t-o)<=n+l}u&&d&&m&&(window.addEventListener("mousemove",e=>{const t=u.getBoundingClientRect(),n=d.getBoundingClientRect(),c=S.getBoundingClientRect(),o=n.width/2,l=n.height/2;let i=e.clientX-t.left,a=e.clientY-t.top;o+i>t.width&&(i=t.width-o),l+a>t.height&&(a=t.height-l),i<o&&(i=o),a<l&&(a=l),E(c.left+c.width/2,c.top+c.height/2,c.width/2,n.left+n.width/2,n.top+n.height/2,n.width/2)?d.style.opacity="0":d.style.opacity="1",d.style.left=`${i-o}px`,d.style.top=`${a-l}px`,m.style.left=`-${i-o}px`,m.style.top=`-${a-l}px`}),u.addEventListener("mouseover",()=>{d.style.display="block"}),u.addEventListener("mouseout",()=>{d.style.display="none"}));const g=(e,t,n,c)=>{const o=e.join("&nbsp;&nbsp;&nbsp;*&nbsp;&nbsp;&nbsp;"),l=`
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
          `;document.querySelector(".services").insertAdjacentHTML("beforeend",l)};g(["Digital Transformation","e-commerce","web solution"],350,"alternate-reverse",1),g(["API","ChatGPT","WordPress","APP","Hosting","CMS","SEO","SEM","SM"],480,"alternate",.7),((e=200)=>{const t=document.querySelector(".matrix"),n=t.getContext("2d");t.width=window.innerWidth,t.height=window.innerHeight;const c=["0","1"],o=30,l=Math.floor(t.width/o),i=[];for(let r=0;r<l;r++)i[r]=1;function a(){if(n){n.fillStyle="rgba(0, 0, 0, .1)",n.fillRect(0,0,t.width,t.height);for(let r=0;r<i.length;r++){const P=c[Math.floor(Math.random()*c.length)];n.fillStyle="#fff",n.fillText(P,r*o,i[r]*o),i[r]++,i[r]*o>t.height&&Math.random()>.95&&(i[r]=0)}}}setInterval(a,e)})(90),document.querySelectorAll(".product").forEach(e=>{e.addEventListener("mouseenter",function(){q(this)}),e.addEventListener("mouseleave",function(){B(this)})});function q(e){e.style.scale="0.5"}function B(e){e.style.scale="0.6"}const v=document.getElementById("scroll-down"),w=document.getElementById("section-1"),y=document.getElementById("header");v&&w&&y&&v.addEventListener("click",()=>{const e=y.offsetHeight,t=w.offsetTop-e;window.scrollTo({top:t,behavior:"smooth"})})}document.addEventListener("readystatechange",async s=>{s.target.readyState==="complete"&&x()})})();
//# sourceMappingURL=frontend.js.map
