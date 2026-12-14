<?php
defined('ABSPATH') || exit;
// Exact gateway IDs and toman limits are merchant-specific. No payment processing here.
function sermin_ir_plans(){
    if(!function_exists('sermin') || get_woocommerce_currency()!=='IRT') return [];
    $plans=[];
    foreach(['snapp','torob','digi','azki'] as $name){
        $id=trim(sermin($name.'_id'));
        if(!$id) continue;
        $plans[$id]=['min'=>absint(sermin($name.'_min')),'max'=>absint(sermin($name.'_max'))];
    }
    return $plans;
}
function sermin_ir_allowed($id,$total){
    $range=sermin_ir_plans()[$id]??null;
    return !$range || ($total>=$range['min'] && (!$range['max'] || $total<=$range['max']));
}
add_filter('woocommerce_available_payment_gateways',function($gateways){
    if(is_admin() && !wp_doing_ajax()) return $gateways;
    $order=is_wc_endpoint_url('order-pay')?wc_get_order(absint(get_query_var('order-pay'))):false;
    if(!$order && !WC()->cart) return $gateways;
    $sum=$order?$order->get_total():WC()->cart->get_total('edit');
    foreach(array_keys($gateways) as $key) if(!sermin_ir_allowed($key,(float)$sum)) unset($gateways[$key]);
    return $gateways;
},99);
add_action('woocommerce_rest_checkout_process_payment_with_context',function($ctx){
    if(!sermin_ir_allowed($ctx->payment_method,(float)$ctx->order->get_total())){
        throw new Automattic\WooCommerce\StoreApi\Exceptions\RouteException('sermin_limits',__('مبلغ سفارش خارج از محدوده این روش پرداخت است.','sermin'),400);
    }
},1);
add_action('wp_enqueue_scripts',function(){
    if(!is_checkout() || !has_block('woocommerce/checkout') || !sermin_ir_plans() || !wp_script_is('wc-blocks-registry','registered')) return;
    wp_enqueue_script('sermin-limits',plugins_url('limits.js',__FILE__),['wc-blocks-registry'],'2.0.0',true);
    wp_localize_script('sermin-limits','serminRanges',sermin_ir_plans());
},110);
