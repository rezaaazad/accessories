if(window.wc?.wcBlocksRegistry?.registerPaymentMethodExtensionCallbacks){
 const checks={};
 for(const [id,rule] of Object.entries(serminRanges)){
  checks[id]=({cart})=>{
   const sums=cart?.cartTotals||cart?.totals;
   if(sums?.total_price==null)return true;
   const amount=Number(sums.total_price)/10**Number(sums.currency_minor_unit||0);
   return amount>=rule.min&&(!rule.max||amount<=rule.max);
  };
 }
 window.wc.wcBlocksRegistry.registerPaymentMethodExtensionCallbacks('sermin-iran',checks);
}
