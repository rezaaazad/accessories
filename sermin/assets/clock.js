document.querySelectorAll('.sr-clock').forEach(clock=>{
 const end=Number(clock.dataset.end)*1000, timer=clock.querySelector('b');
 try{
   clock.querySelector('time').textContent=new Intl.DateTimeFormat('fa-IR-u-ca-persian',{dateStyle:'long',timeStyle:'short',timeZone:clock.dataset.zone}).format(end);
 }catch{}
 function tick(){
   const left=Math.ceil((end-Date.now())/1000);
   if(left<=0){clock.textContent=clock.dataset.done;return;}
   timer.textContent=[Math.floor(left/86400),Math.floor(left/3600)%24,Math.floor(left/60)%60,left%60].map(n=>n.toLocaleString('fa-IR',{minimumIntegerDigits:2,useGrouping:false})).join(' : ');
   setTimeout(tick,1000);
 }
 tick();
});
