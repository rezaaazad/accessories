<?php
namespace SerminFaraz;
defined('ABSPATH') || exit;

// Only queue IDs. Resolve recipient and status again at execution time.
function enqueue($id,$status){
    if(!ready() || !function_exists('as_enqueue_async_action')) return;
    foreach(['customer','manager'] as $target){
        if($target==='manager' ? ($status!=='processing'||!cfg('manager')||!cfg('admin_pattern')) : !cfg('wc-'.$status)) continue;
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
    if(!$order || !$order->has_status($status)) return;
    $manager=$target==='manager';
    $pattern=cfg($manager?'admin_pattern':'wc-'.$status);
    if(!$pattern || !ready()) return;
    $mark='_sf_sent_'.$target.'_'.$status;
    if($order->get_meta($mark)) return;
    $lock='sf_order_'.md5($id.$mark);
    if(!lock_once($lock,90)) return;
    try{
        $order->read_meta_data(true);
        if($order->get_meta($mark)) return;
        $ok=send($manager?cfg('manager'):$order->get_billing_phone(),$pattern,['order'=>(string)$order->get_order_number()]);
        if($ok){
            $order->update_meta_data($mark,time());
            $order->save_meta_data();
        }
        $order->add_order_note('فراز • '.($manager?'مدیر':'مشتری').' • '.wc_get_order_status_name($status).' • '.($ok?'درخواست پذیرفته شد':'ارسال ناموفق؛ شماره، خط و الگو را بررسی کنید.'));
    } finally {delete_option($lock);}
},10,3);
add_filter('woocommerce_order_actions',function($actions){
    $actions['sermin_retry']='تلاش مجدد پیامک‌های ناموفق وضعیت فعلی';
    return $actions;
});
add_action('woocommerce_order_action_sermin_retry',function($o){enqueue($o->get_id(),$o->get_status());});
