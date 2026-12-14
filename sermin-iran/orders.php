<?php
defined('ABSPATH') || exit;
add_action('woocommerce_admin_order_data_after_shipping_address',function($order){
    if(!current_user_can('edit_shop_order',$order->get_id())) return;
    wp_nonce_field('sermin_track_'.$order->get_id(),'sermin_track_nonce');
    woocommerce_wp_text_input(['id'=>'sermin_track','label'=>__('کد رهگیری مرسوله','sermin'),'value'=>$order->get_meta('_sermin_tracking')]);
    woocommerce_wp_text_input(['id'=>'sermin_carrier','label'=>__('پیوند پیگیری شرکت حمل','sermin'),'type'=>'url','value'=>$order->get_meta('_sermin_carrier')]);
});
add_action('woocommerce_process_shop_order_meta',function($id){
    if(!isset($_POST['sermin_track_nonce'],$_POST['sermin_track']) || !current_user_can('edit_shop_order',$id)
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sermin_track_nonce'])),'sermin_track_'.$id)) return;
    $order=wc_get_order($id);
    if(!$order) return;
    $old=$order->get_meta('_sermin_tracking');
    $code=substr(preg_replace('/[^a-zA-Z0-9-]/','',strtr(sanitize_text_field(wp_unslash($_POST['sermin_track'])),array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')))),0,64);
    $order->update_meta_data('_sermin_tracking',$code);
    $order->update_meta_data('_sermin_carrier',esc_url_raw(wp_unslash($_POST['sermin_carrier']??''),['https']));
    $order->save_meta_data();
    if($code && $old!==$code) do_action('sermin_tracking_added',$id);
},60);
function sermin_ir_tracking($order){
    $code=$order->get_meta('_sermin_tracking');
    if(!$code) return;
    echo '<p>'.esc_html__('رهگیری مرسوله','sermin').' <bdi>'.esc_html($code).'</bdi> ';
    if($order->get_meta('_sermin_carrier')) echo '<a rel="noopener noreferrer" target="_blank" href="'.esc_url($order->get_meta('_sermin_carrier')).'">'.esc_html__('پیگیری','sermin').'</a>';
    echo '</p>';
}
function sermin_ir_invoice_url($order){
    return wp_nonce_url(add_query_arg(['action'=>'sermin_invoice','id'=>$order->get_id()],admin_url('admin-post.php')),'sermin_bill_'.$order->get_id());
}
add_action('woocommerce_order_details_after_order_table',function($order){
    sermin_ir_tracking($order);
    if(is_user_logged_in()) echo '<a class="button" href="'.esc_url(sermin_ir_invoice_url($order)).'">'.esc_html__('چاپ فاکتور','sermin').'</a>';
});
add_filter('woocommerce_my_account_my_orders_actions',function($actions,$order){
    $actions['invoice']=['url'=>sermin_ir_invoice_url($order),'name'=>__('فاکتور','sermin')];
    return $actions;
},10,2);
add_action('admin_post_sermin_invoice',function(){
    $id=absint($_GET['id']??0);
    check_admin_referer('sermin_bill_'.$id);
    $order=wc_get_order($id);
    if(!$order || ($order->get_customer_id()!==get_current_user_id() && !current_user_can('edit_shop_order',$id))) wp_die('403','',['response'=>403]);
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');
    ?><!doctype html><html dir="rtl" lang="fa"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo esc_html(get_bloginfo('name').' #'.$order->get_order_number()); ?></title>
    <style>body{margin:4vw auto;max-width:760px;padding:1rem;font:15px/2 Tahoma,sans-serif}h1{color:#590d22}table{width:100%;border-collapse:collapse}th,td{text-align:right;border-bottom:1px solid #ddd;padding:.6em}button{background:#590d22;color:white;padding:10px 24px;border:0}@media print{button{display:none}}</style>
    <body><button onclick="window.print()"><?php esc_html_e('چاپ','sermin'); ?></button><h1><?php bloginfo('name'); ?></h1>
    <h2><?php echo esc_html(sprintf(__('فاکتور سفارش %s','sermin'),$order->get_order_number())); ?></h2>
    <p><?php echo esc_html(wc_format_datetime($order->get_date_created()).' • '.wc_get_order_status_name($order->get_status()).' • '.$order->get_payment_method_title()); ?></p>
    <?php echo wp_kses_post($order->get_formatted_billing_address()); sermin_ir_tracking($order); ?>
    <table><thead><tr><th><?php esc_html_e('کالا','sermin'); ?></th><th><?php esc_html_e('تعداد','sermin'); ?></th><th><?php esc_html_e('مبلغ','sermin'); ?></th></tr></thead><tbody>
    <?php foreach($order->get_items() as $item): ?>
    <tr><td><?php echo esc_html($item->get_name()); wc_display_item_meta($item); ?></td><td><?php echo esc_html($item->get_quantity()); ?></td><td><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></td></tr>
    <?php endforeach; foreach($order->get_order_item_totals() as $row) echo '<tr><th colspan="2">'.esc_html($row['label']).'</th><td>'.wp_kses_post($row['value']).'</td></tr>'; ?>
    </tbody></table></body></html><?php exit;
});
