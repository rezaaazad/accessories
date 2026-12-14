(()=>{
 const fields=['billing','shipping','calc_shipping'];
 function attach(){
  for(const name of fields){
   for(const sep of ['_','-']){
    const get=key=>document.getElementById(name+sep+key);
    const city=get('city'),state=get('state'),country=get('country');
    if(!(city instanceof HTMLInputElement)||!state)continue;
    const id=city.id+'-suggest';
    let list=document.getElementById(id);
    if(!list){list=document.createElement('datalist');list.id=id;document.body.append(list);}
    const region=(!country||country.value==='IR')?state.value:'';
    if(list.dataset.state!==region){
      list.dataset.state=region;
      list.replaceChildren(...(serminCities[region]||[]).map(s=>new Option(s,s)));
    }
    city.setAttribute('list',id);
   }
  }
 }
 let task;
 const schedule=()=>{clearTimeout(task);task=setTimeout(attach,80);};
 document.addEventListener('change',schedule);
 new MutationObserver(schedule).observe(document.querySelector('main')||document.body,{childList:true,subtree:true});
 if(window.jQuery) window.jQuery(document.body).on('updated_checkout country_to_state_changed',schedule);
 attach();
})();
