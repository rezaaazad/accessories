(()=>{
 const drawer=document.querySelector('#s-nav');
 function tab(id){
   drawer.querySelectorAll('.sm-tabs button').forEach(button=>{
     const target=button.getAttribute('aria-controls');
     button.setAttribute('aria-expanded',String(target===id));
     document.getElementById(target).hidden=target!==id;
   });
 }
 drawer.querySelectorAll('.sm-tabs button').forEach(btn=>btn.onclick=()=>tab(btn.getAttribute('aria-controls')));
 document.querySelectorAll('[data-open="s-nav"]').forEach(button=>{
    button.addEventListener('click',()=>tab(button.hasAttribute('data-cats')?'sm-cats':'sm-main'));
 });
 drawer.querySelectorAll('li.menu-item-has-children').forEach(li=>{
   const submenu=li.querySelector('ul');
   if(!submenu) return;
   const control=document.createElement('button');
   control.type='button';
   control.textContent='+';
   control.setAttribute('aria-label',serminText.msg10+li.querySelector('a').textContent);
   control.setAttribute('aria-expanded','false');
   submenu.hidden=true;
   control.onclick=()=>{
     submenu.hidden=!submenu.hidden;
     control.textContent=submenu.hidden?'+':'−';
     control.setAttribute('aria-expanded',String(!submenu.hidden));
   };
   li.prepend(control);
 });
 const popup=document.querySelector('#s-cart');
 function show(){
    if(!popup?.showModal || popup.open || !document.body.classList.contains('auto-cart')) return;
    document.querySelector('.s-drawer[open]')?.close();
    popup.showModal();
 }
 if(document.getElementById('sermin-added')) show();
 if(window.jQuery) window.jQuery(document.body).on('added_to_cart',show);
})();
