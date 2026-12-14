<?php
namespace SerminFaraz;
defined('ABSPATH') || exit;

// Only queue IDs. Resolve recipient and status again at execution time.
function admin_pattern($status){
    return cfg($status==='processing'?'admin_pattern':'admin_wc-'.$status);
}
add_action('sermin_tracking_added',function($id){
    if(ready() && cfg('track') && function_exists('as_enqueue_async_action')) as_enqueue_async_action('sermin_faraz_notify',[(int)$id,'tracking','customer'],'sermin-faraz',true);
});
function enqueue($id,$status){
    if(!ready() || !function_exists('as_enqueue_async_action')) return;
    foreach(['customer','manager'] as $target){
        if($target==='manager' ? (!cfg('manager')||!admin_pattern($status)) : !cfg('wc-'.$status)) continue;
        as_enqueue_async_action('sermin_faraz_notify',[(int)$id,$status,$target],'sermin-faraz',true);
    }
}
add_action('woocommerce_order_status_changed',function($id,$from,$to){enqueue($id,$to);},10,3);
foreach(['woocommerce_checkout_order_processed','woocommerce_store_api_checkout_order_processed'] as $event){
    add_action($event,function($value){
        $o=is_object($value)?$value:wc_get_order($value);
        if($o && $o->has_status('pending')) enqueue($o->get_id(),'pending');
    });
}
add_action('sermin_faraz_notify',function($id,$status,$target){
    if(!function_exists('wc_get_order')) return;
    $order=wc_get_order($id);
    $tracking=$status==='tracking';
    if(!$order || (!$tracking && !$order->has_status($status))) return;
    $code=$order->get_meta('_sermin_tracking');
    if($tracking && !$code) return;
    $manager=$target==='manager';
    $pattern=$tracking?cfg('track'):($manager?admin_pattern($status):cfg('wc-'.$status));
    if(!$pattern || !ready()) return;
    $mark='_sf_sent_'.$target.'_'.$status.($tracking?'_'.md5($code):'');
    if($order->get_meta($mark)) return;
    $lock='sf_order_'.md5($id.$mark);
    if(!lock_once($lock,90)) return;
    try{
        $order->read_meta_data(true);
        if($order->get_meta($mark)) return;
        $vars=['order'=>(string)$order->get_order_number()];
        if($tracking) $vars['tracking']=$code;
        $ok=send($manager?cfg('manager'):$order->get_billing_phone(),$pattern,$vars);
        if($ok){
            $order->update_meta_data($mark,time());
            $order->save_meta_data();
        }
        $order->add_order_note(__('فراز • ','sermin').($manager?__('مدیر','sermin'):__('مشتری','sermin')).' • '.wc_get_order_status_name($status).' • '.($ok?__('درخواست پذیرفته شد','sermin'):__('ارسال ناموفق؛ شماره، خط و الگو را بررسی کنید.','sermin')));
    } finally {delete_option($lock);}
},10,3);
add_filter('woocommerce_order_actions',function($actions){
    $actions['sermin_retry']=__('تلاش مجدد پیامک‌های ناموفق وضعیت فعلی','sermin');
    return $actions;
});
add_action('woocommerce_order_action_sermin_retry',function($o){enqueue($o->get_id(),$o->get_status());do_action('sermin_tracking_added',$o->get_id());});
