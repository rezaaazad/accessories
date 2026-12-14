(()=>{
 const quote=document.querySelector('.s-single-plan');
 if(quote&&window.jQuery){
   const start=quote.innerHTML;
   window.jQuery('.variations_form').on('found_variation',(e,v)=>quote.innerHTML=v.sermin_quote||'')
   .on('reset_data',()=>quote.innerHTML=start);
 }
 const opener=document.querySelector('.s-compare-open');
 if(!opener)return;
 const target=document.querySelector('#s-diff .s-table');
 let ids=[],serial=0;
 try{ids=JSON.parse(localStorage.getItem('sermin.compare')||'[]').filter(Number.isInteger).slice(0,4);}catch{}
 function sync(){
   opener.hidden=!ids.length;
   opener.querySelector('b').textContent=ids.length;
   document.querySelectorAll('[data-compare]').forEach(btn=>btn.setAttribute('aria-pressed',String(ids.includes(+btn.dataset.compare))));
   try{localStorage.setItem('sermin.compare',JSON.stringify(ids));}catch{}
 }
 function el(tag,text){
   const elem=document.createElement(tag);elem.textContent=text;return elem;
 }
 async function show(){
   const token=++serial;
   target.textContent=serminText.msg0;
   try{
     const url=new URL(serminConfig.api);
     url.searchParams.set('include',ids.join(','));
     const res=await fetch(url);
     if(!res.ok)throw Error();
     const data=await res.json();
     if(serial!==token)return;
     const table=el('table',''),head=el('tr','');
     head.append(el('th',serminText.msg3));
     data.forEach(item=>{
       const cell=el('td',''),a=el('a',item.name),btn=el('button',serminText.msg1);
       if(/^https?:/.test(item.permalink))a.href=item.permalink;
       if(item.images[0]){const img=new Image();img.src=item.images[0].thumbnail;img.alt='';a.prepend(img);}
       btn.dataset.compare=item.id;
       cell.append(a,btn);head.append(cell);
     });
     table.append(head);
     const attrs=new Set(data.flatMap(p=>p.attributes.map(a=>a.name)));
     const rows=[[serminText.msg4,p=>(+p.prices.price/10**p.prices.currency_minor_unit).toLocaleString('fa-IR')+' '+p.prices.currency_symbol],[serminText.msg5,p=>p.is_in_stock?serminText.msg6:serminText.msg7]];
     for(const name of attrs)rows.push([name,p=>p.attributes.find(a=>a.name===name)?.terms.map(t=>t.name).join('، ')||'—']);
     for(const [label,get] of rows){
       const tr=el('tr','');tr.append(el('th',label));
       data.forEach(p=>tr.append(el('td',get(p))));table.append(tr);
     }
     target.replaceChildren(table);
     const clear=el('button',serminText.msg8);
     clear.onclick=()=>{ids=[];sync();target.closest('dialog').close();};
     target.append(clear);
   }catch{target.textContent=serminText.msg9;}
 }
 document.addEventListener('click',e=>{
   const btn=e.target.closest('[data-compare]');
   if(!btn)return;
   const id=+btn.dataset.compare;
   if(!ids.includes(id)&&ids.length===4){opener.click();return;}
   ids=ids.includes(id)?ids.filter(i=>i!==id):[...ids,id];
   sync();
   if(btn.closest('#s-diff'))ids.length?show():target.closest('dialog').close();
 });
 opener.addEventListener('click',show);
 document.addEventListener('sermin:updated',sync);
 sync();
})();
