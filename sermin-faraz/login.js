document.querySelectorAll('.sf-login').forEach(form=>{
  form.querySelector('.sf-password')?.addEventListener('click',()=>document.querySelector('.woocommerce-form-login #username')?.focus());
  const phone=form.elements.phone, otp=form.elements.otp, status=form.querySelector('p');
  const submit=form.querySelector('[type=submit]'), reset=form.querySelector('[type=button]:not(.sf-password)');
  const again=form.querySelector('.sf-again'),timer=form.querySelector('.sf-time');
  let ticket='',interval;
  function cooldown(seconds){
    const until=Date.now()+1000*seconds;
    const tick=()=>{
      const left=Math.max(0,Math.ceil((until-Date.now())/1000));
      again.disabled=left>0;
      timer.textContent=left?serminLoginText.msg0+left.toLocaleString('fa-IR')+serminLoginText.msg1:'';
      if(!left) clearInterval(interval);
    };
    clearInterval(interval);interval=setInterval(tick,500);tick();
  }
  again.onclick=()=>{stage('');form.requestSubmit();};
  function stage(value){
    ticket=value;
    phone.readOnly=!!ticket;again.hidden=!ticket;timer.hidden=!ticket;
    otp.parentNode.hidden=reset.hidden=!ticket;
    otp.value='';
    otp.required=!!ticket;
    submit.textContent=ticket?serminLoginText.msg2:serminLoginText.msg3;
    (ticket?otp:phone).focus();
  }
  reset.onclick=()=>{stage('');status.textContent='';};
  form.onsubmit=async e=>{
    e.preventDefault();
    if(submit.disabled) return;
    submit.disabled=reset.disabled=true;
    status.textContent=serminLoginText.msg4;
    const data=new FormData(form);
    data.set('action','sermin_login');
    data.set('mode',ticket?'verify':'send');
    data.set('ticket',ticket);
    try{
      const answer=await (await fetch(form.action,{method:'POST',headers:{'X-Sermin-Login':'1'},body:data})).json();
      if(!answer.success) status.textContent=answer.data||serminLoginText.msg5;
      else if(answer.data.ticket){
        stage(answer.data.ticket);cooldown(answer.data.retry);
        status.textContent=serminLoginText.msg6;
      }else location.assign(answer.data.url);
    }catch{status.textContent=serminLoginText.msg7;}
    finally{submit.disabled=reset.disabled=false;}
  };
});
