document.querySelectorAll('.sf-login').forEach(form=>{
  const phone=form.elements.phone, otp=form.elements.otp, status=form.querySelector('p');
  const submit=form.querySelector('[type=submit]'), reset=form.querySelector('[type=button]');
  let ticket='';
  function stage(value){
    ticket=value;
    phone.readOnly=!!ticket;
    otp.parentNode.hidden=reset.hidden=!ticket;
    otp.value='';
    otp.required=!!ticket;
    submit.textContent=ticket?'تأیید کد':'ارسال کد';
    (ticket?otp:phone).focus();
  }
  reset.onclick=()=>{stage('');status.textContent='';};
  form.onsubmit=async e=>{
    e.preventDefault();
    if(submit.disabled) return;
    submit.disabled=reset.disabled=true;
    status.textContent='لطفاً صبر کنید…';
    const data=new FormData(form);
    data.set('action','sermin_login');
    data.set('mode',ticket?'verify':'send');
    data.set('ticket',ticket);
    try{
      const answer=await (await fetch(form.action,{method:'POST',headers:{'X-Sermin-Login':'1'},body:data})).json();
      if(!answer.success) status.textContent=answer.data||'صفحه را تازه کنید.';
      else if(answer.data.ticket){
        stage(answer.data.ticket);
        status.textContent='کد تا دو دقیقه معتبر است. ارسال مجدد پس از یک دقیقه.';
      }else location.assign(answer.data.url);
    }catch{status.textContent='ارتباط برقرار نشد. دوباره تلاش کنید.';}
    finally{submit.disabled=reset.disabled=false;}
  };
});
