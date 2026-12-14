// No caches for customer data, prices, checkout or payment callbacks.
self.addEventListener('fetch',event=>{
  if(event.request.mode==='navigate' && event.request.method==='GET'){
    event.respondWith(fetch(event.request).catch(()=>new Response(
      '<!doctype html><html dir="rtl" lang="fa"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><body style="font:18px Tahoma;background:#fbf8f5;color:#590d22;text-align:center;padding:15vh 1em"><h1>اتصال اینترنت قطع است</h1><p>پس از اتصال، صفحه را تازه کنید. پیش از پرداخت مجدد وضعیت سفارش را بررسی کنید.</p></body></html>',
      {status:503,headers:{'Content-Type':'text/html;charset=UTF-8','Cache-Control':'no-store'}})));
  }
});
