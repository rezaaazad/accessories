(() => {
  const api = window.serminConfig?.api;
  const key = 'sermin.saved.v1';
  const list = document.querySelector('#s-list');
  let saved = [];
  try {
    const ids = JSON.parse(localStorage.getItem(key));
    if (Array.isArray(ids)) saved = ids.filter(Number.isInteger).slice(0,100);
  } catch {}
  function sync() {
    document.querySelectorAll('.s-heart').forEach(el => {
      el.setAttribute('aria-pressed',String(saved.includes(+el.dataset.id)));
    });
  }
  async function products(params, target, signal) {
    target.hidden = false;
    target.textContent = 'در حال دریافت…';
    try {
      const url = new URL(api);
      for (const [k,v] of Object.entries(params)) url.searchParams.set(k,v);
      const response = await fetch(url,{signal});
      if (!response.ok) throw Error();
      const items = await response.json();
      target.replaceChildren();
      if (!items.length) target.textContent=serminConfig.notFound;
      for (const item of items) {
        const row = document.createElement('div');
        const link = document.createElement('a');
        const image = new Image();
        row.className='s-result';
        if (!/^https?:\/\//i.test(item.permalink)) continue;
        link.href=item.permalink;
        if (item.images[0]) {
          image.src=item.images[0].thumbnail;
          image.alt='';
          link.append(image);
        }
        link.append(document.createTextNode(item.name));
        row.append(link);
        if (target===list) {
          const remove = document.createElement('button');
          remove.dataset.id=item.id;
          remove.className='s-heart';
          remove.textContent='حذف';
          row.append(remove);
        }
        target.append(row);
      }
    } catch (e) {
      if (e.name!=='AbortError') target.textContent='دریافت محصولات انجام نشد.';
    }
  }
  let refresh;
  function showSaved() {
    refresh?.abort();
    refresh=new AbortController();
    if (saved.length) products({include:saved.join(','),per_page:100},list,refresh.signal);
    else list.textContent=serminConfig.empty;
  }
  sync();
  document.addEventListener('click',e=>{
    const trigger=e.target.closest('[data-open]');
    const heart=e.target.closest('.s-heart');
    if (trigger) {
      const dialog=document.getElementById(trigger.dataset.open);
      if (!dialog?.showModal) return;
      e.preventDefault();
      trigger.closest('dialog')?.close();
      if (dialog.id==='s-saved') showSaved();
      dialog.showModal();
    }
    if (heart) {
      const id=+heart.dataset.id;
      saved=saved.includes(id)?saved.filter(v=>v!==id):[id,...saved].slice(0,100);
      try {localStorage.setItem(key,JSON.stringify(saved));} catch {}
      sync();
      if(heart.closest('#s-list')) showSaved();
    }
    if(e.target.matches('dialog')) {
      const rect=e.target.getBoundingClientRect();
      if(e.clientX<rect.left || e.clientX>rect.right) e.target.close();
    }
    document.querySelectorAll('.s-results').forEach(box=>{
      if(!box.parentElement.contains(e.target)) box.hidden=true;
    });
  });
  const toggle=document.querySelector('#s-toggle');
  toggle?.addEventListener('click',()=>{
    toggle.setAttribute('aria-expanded',String(toggle.getAttribute('aria-expanded')!=='true'));
  });
  document.querySelector('#s-filter')?.addEventListener('submit',e=>{
    for(const input of e.target.elements) if(input.name && !input.value) input.disabled=true;
  });
  if(api) document.querySelectorAll('.s-search').forEach(form=>{
    let timer, controller;
    const target=form.querySelector('.s-results');
    form.addEventListener('input',()=>{
      clearTimeout(timer);
      controller?.abort();
      target.hidden=true;
      const search=form.elements.s.value.trim();
      if(search.length<2) return;
      controller=new AbortController();
      timer=setTimeout(()=>products({search,per_page:5},target,controller.signal),320);
    });
    form.addEventListener('keydown',e=>{if(e.key==='Escape') target.hidden=true;});
  });
})();
document.querySelectorAll('.s-swatches').forEach(box=>{
  const select=box.parentElement.querySelector('select');
  if(!select) return;
  const colors=JSON.parse(box.dataset.colors);
  const buttons=new Map();
  for(const opt of select.options){
    if(!opt.value) continue;
    const button=document.createElement('button');
    button.type='button';
    button.setAttribute('aria-label',opt.text);
    button.title=opt.text;
    if(colors[opt.value]) button.style.backgroundColor=colors[opt.value];
    else button.textContent=opt.text;
    button.addEventListener('click',()=>{
      select.value=opt.value;
      select.dispatchEvent(new Event('change',{bubbles:true}));
    });
    buttons.set(opt.value,button);
    box.append(button);
  }
  function update(){
    for(const [value,b] of buttons){
      const option=Array.from(select.options).find(o=>o.value===value);
      b.disabled=!option||option.disabled;
      b.setAttribute('aria-pressed',String(select.value===value));
    }
  }
  update();
  select.addEventListener('change',update);
  if(window.jQuery) window.jQuery(select.form).on('woocommerce_update_variation_values reset_data found_variation',update);
});
