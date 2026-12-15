(()=>{
 const motion=matchMedia('(prefers-reduced-motion: reduce)');
 for(const rail of document.querySelectorAll('.sr-rail')){
   const track=rail.querySelector('.sr-track,ul.products');
   const prev=rail.querySelector('[data-prev]'),next=rail.querySelector('[data-next]');
   const dots=rail.querySelector('.sr-dots'),play=rail.querySelector('[data-play]');
   const rtl=getComputedStyle(track).direction==='rtl';
   let pages=[],current=0,frame,timer,hover=false,playing=!!play&&!motion.matches;
   function schedule(){
     clearTimeout(timer);
     if(!play)return;
     play.textContent='';play.setAttribute('aria-pressed',String(playing));
     play.setAttribute('aria-label',playing?play.dataset.pause:play.dataset.start);
     if(playing&&!hover&&!document.hidden&&pages.length>1){
       timer=setTimeout(()=>go((current+1)%pages.length),Number(rail.dataset.interval)*1000);
     }
   }
   function go(i){
     if(pages[i]===undefined)return;
     track.scrollTo({left:pages[i]*(rtl?-1:1)});
     schedule();
   }
   function update(){
     const left=Math.abs(track.scrollLeft);
     current=pages.reduce((best,p,i)=>Math.abs(p-left)<Math.abs(pages[best]-left)?i:best,0);
     prev.disabled=current===0;next.disabled=current===pages.length-1;
     for(const [i,dot] of Array.from(dots.children).entries()){
       dot.setAttribute('aria-current',String(i===current));
       if(i===current)dots.scrollLeft=dot.offsetLeft-dots.offsetLeft+(dot.offsetWidth-dots.clientWidth)/2;
     }
   }
   function layout(){
     const items=Array.from(track.children).filter(el=>el.offsetWidth);
     const size=Number(getComputedStyle(rail).getPropertyValue('--visible'))||1;
     const max=track.scrollWidth-track.clientWidth;
     pages=[0];
     for(let i=size;i<items.length;i+=size){
       const x=Math.min(max,Math.abs(items[i].offsetLeft-items[0].offsetLeft));
       if(x>pages.at(-1)+1)pages.push(x);
     }
     dots.replaceChildren();
     const nav=next.parentElement;
     nav.style.display=pages.length>1?'':'none';
     track.tabIndex=pages.length>1?0:-1;
     if(pages.length>1)pages.forEach((_,i)=>{
       const btn=document.createElement('button');btn.type='button';
       btn.setAttribute('aria-label',dots.dataset.label+' '+(i+1));
       btn.setAttribute('aria-controls',track.id);
       btn.onclick=()=>go(i);dots.append(btn);
     });
     update();schedule();
   }
   prev.onclick=()=>go(current-1);next.onclick=()=>go(current+1);
   track.addEventListener('keydown',e=>{
     if(e.target!==track)return;
     const keys={ArrowLeft:rtl?1:-1,ArrowRight:rtl?-1:1,Home:-current,End:pages.length-1-current};
     if(Object.hasOwn(keys,e.key)){e.preventDefault();go(current+keys[e.key]);}
   });
   track.addEventListener('scroll',()=>{cancelAnimationFrame(frame);frame=requestAnimationFrame(update);},{passive:true});
   if(play){
     const pause=()=>{playing=false;schedule();};
     rail.addEventListener('focusin',e=>{if(e.target!==play)pause();});
     track.addEventListener('pointerdown',pause);
     rail.addEventListener('mouseenter',()=>{hover=true;schedule();});
     rail.addEventListener('mouseleave',()=>{hover=false;schedule();});
     motion.addEventListener('change',pause);
     document.addEventListener('visibilitychange',schedule);
     play.onclick=()=>{playing=!playing;schedule();};
   }
   layout();
   new ResizeObserver(layout).observe(track);
   for(const query of ['(max-width:760px)','(max-width:1000px)'])matchMedia(query).addEventListener('change',layout);
 }
})();
