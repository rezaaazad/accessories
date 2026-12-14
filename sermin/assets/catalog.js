(()=>{
 let seq=0, controller;
 async function render(url,historyEntry=true){
   const old=document.querySelector('#content');
   if(!old||url.origin!==location.origin)return location.assign(url);
   controller?.abort();controller=new AbortController();
   const token=++seq;
   old.setAttribute('aria-busy','true');
   try{
     const res=await fetch(url,{signal:controller.signal});
     if(!res.ok)throw Error();
     const page=new DOMParser().parseFromString(await res.text(),'text/html');
     if(token!==seq)return;
     const main=page.querySelector('#content');
     if(!main?.querySelector('.s-catalog'))throw Error();
     old.replaceWith(main);
     document.title=page.title;
     if(historyEntry)history.pushState(null,'',url);
     document.dispatchEvent(new Event('sermin:updated'));
     const results=main.querySelector('.s-feed');
     results.tabIndex=-1;
     results.focus({preventScroll:true});
     main.querySelector('.s-catalog').scrollIntoView();
   }catch(error){if(error.name!=='AbortError')location.assign(url);}
 }
 document.addEventListener('submit',e=>{
   if(!e.target.matches('#s-filter'))return;
   e.preventDefault();
   const url=new URL(e.target.action);
   for(const [k,v] of new FormData(e.target))if(v && !(k==='scat'&&v==='0'))url.searchParams.set(k,v);
   render(url);
 });
 document.addEventListener('click',e=>{
   const a=e.target.closest('#s-filter a,.woocommerce-pagination a');
   if(a&&!e.ctrlKey&&!e.metaKey&&!e.shiftKey&&e.button===0){
     e.preventDefault();render(new URL(a.href));
   }
 });
 window.addEventListener('popstate',()=>render(new URL(location.href),false));
})();
