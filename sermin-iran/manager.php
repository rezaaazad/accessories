<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    add_menu_page(__('مدیریت سرمین','sermin'),__('سرمین','sermin'),'manage_woocommerce','sermin-manager','sermin_ir_admin','dashicons-store',3);
});
add_action('admin_post_sermin_manage',function(){
    $id=absint($_POST['item']??0);
    $kind=sanitize_key($_POST['kind']??'');
    check_admin_referer("sermin_{$kind}_{$id}");
    if(!current_user_can('manage_woocommerce')) wp_die('403','',['response'=>403]);
    $ok=false;
    if($kind==='order' && current_user_can('edit_shop_order',$id)){
        $order=wc_get_order($id);
        $status=sanitize_key(wp_unslash($_POST['value']??''));
        if($order && isset(wc_get_order_statuses()['wc-'.$status]) && $status!=='refunded' && $order->has_status(sanitize_key($_POST['before']??''))) {
            $ok=$order->update_status($status,__('پنل سرمین','sermin'),true);
        }
    }elseif($kind==='stock' && current_user_can('edit_post',$id)){
        $product=wc_get_product($id);
        $qty=filter_var($_POST['value']??'',FILTER_VALIDATE_INT);
        if($product && $product->managing_stock() && $product->get_stock_managed_by_id()===$id && $qty!==false && $qty>=0 && $qty<=1000000 && (string)$product->get_stock_quantity()===($_POST['before']??'')){
            $ok=wc_update_product_stock($product,$qty,'set')!==false;
        }
    }
    wp_safe_redirect(add_query_arg(['page'=>'sermin-manager','tab'=>$kind,'saved'=>(int)$ok],admin_url('admin.php')));
    exit;
});
function sermin_ir_admin_form($kind,$id,$value){
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field("sermin_{$kind}_{$id}");
    foreach(['action'=>'sermin_manage','kind'=>$kind,'item'=>$id,'before'=>$value] as $n=>$v) echo '<input type="hidden" name="'.esc_attr($n).'" value="'.esc_attr($v).'">';
    if($kind==='order'){
        echo '<select name="value" aria-label="'.esc_attr__('وضعیت سفارش','sermin').'">';
        foreach(wc_get_order_statuses() as $slug=>$name){
            $s=substr($slug,3);
            if($s!=='refunded') printf('<option value="%s" %s>%s</option>',esc_attr($s),selected($s,$value,false),esc_html($name));
        }
        echo '</select>';
    }else echo '<input type="number" aria-label="'.esc_attr__('تعداد','sermin').'" name="value" required min="0" max="1000000" value="'.esc_attr($value).'">';
    echo '<button class="button button-primary">'.esc_html__('ذخیره','sermin').'</button></form>';
}
function sermin_ir_admin(){
    if(!current_user_can('manage_woocommerce')) return;
    $tab=($_GET['tab']??'')==='stock'?'stock':'order';
    $page=max(1,absint($_GET['paged']??1));
    echo '<div class="wrap sir" dir="rtl"><h1>'.esc_html__('مدیریت سرمین','sermin').'</h1>';
    if(isset($_GET['saved'])) echo '<p>'.esc_html($_GET['saved']==='1'?__('ذخیره شد','sermin'):__('تغییر ثبت نشد. وضعیت تازه را بررسی کنید.','sermin')).'</p>';
    $tz=new DateTimeZone('Asia/Tehran');
    $day=DateTimeImmutable::createFromFormat('!Y-m-d',sanitize_text_field(wp_unslash($_GET['day']??'')),$tz)?:new DateTimeImmutable('today',$tz);
    $date=$day->format('Y-m-d');
    $key='sir_sales_'.$date;
    $data=get_transient($key);
    if($data===false){
        $n=0;$sum=0;$i=1;
        do{
            $batch=wc_get_orders(['type'=>'shop_order','status'=>array_keys(wc_get_order_statuses()),'date_paid'=>$day->getTimestamp().'...'.($day->modify('+1 day')->getTimestamp()-1),'limit'=>50,'page'=>$i++,'paginate'=>true,'orderby'=>'ID','order'=>'ASC']);
            foreach($batch->orders as $o) if($o->get_currency()===get_woocommerce_currency()){
                $sum+=(float)$o->get_total()-(float)$o->get_total_refunded();
                ++$n;
            }
        }while($i<=$batch->max_num_pages);
        $data=[$n,$sum];
        set_transient($key,$data,90);
    }
    ?>
    <style>.sir{max-width:1000px}.sir header{padding:22px;border-radius:16px;background:#570514;color:white;margin-block:16px}.sir header strong{font-size:21px;display:block;margin:12px 0}.sir section{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr));gap:12px;margin:12px 0}.sir article{background:#fff;padding:18px;border-radius:12px;border:1px solid #e6dbd5}.sir form{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.sir input,.sir select{max-width:100%}.sir .button-primary{background:#590d22;border-color:#590d22}.sir .button{min-height:40px;line-height:38px}.sir a{color:#590d22}</style>
    <header><?php echo esc_html__('فروش پرداخت‌شده پس از کسر بازپرداخت‌ها • تهران','sermin').' '.esc_html(wp_date('j F Y',$day->getTimestamp(),$tz)); ?>
    <strong><?php echo wp_kses_post(wc_price($data[1])).' • '.esc_html(sprintf(__('%d پرداخت','sermin'),$data[0])); ?></strong>
    <form><input type="hidden" name="page" value="sermin-manager"><input name="day" type="date" value="<?php echo esc_attr($date); ?>" aria-label="<?php esc_attr_e('تاریخ میلادی گزارش','sermin'); ?>"><button class="button"><?php esc_html_e('مشاهده روز','sermin'); ?></button></form></header>
    <a class="button" href="?page=sermin-manager"><?php esc_html_e('سفارش‌ها','sermin'); ?></a>
    <a class="button" href="?page=sermin-manager&amp;tab=stock"><?php esc_html_e('موجودی','sermin'); ?></a><section>
    <?php
    $args=['page'=>$page,'limit'=>18,'paginate'=>true,'orderby'=>'date','order'=>'DESC'];
    if($tab==='order'){
        $result=wc_get_orders($args+['type'=>'shop_order','status'=>array_keys(wc_get_order_statuses())]);
        foreach($result->orders as $o){
            if(!current_user_can('edit_shop_order',$o->get_id())) continue;
            echo '<article><a href="'.esc_url($o->get_edit_order_url()).'">#'.esc_html($o->get_order_number().' • '.$o->get_formatted_billing_full_name()).'</a><p>'.esc_html(wc_format_datetime($o->get_date_created())).' • '.wp_kses_post($o->get_formatted_order_total()).'</p>';
            if(!$o->has_status('refunded')) sermin_ir_admin_form('order',$o->get_id(),$o->get_status());
            else echo esc_html(wc_get_order_status_name($o->get_status()));
            echo '</article>';
        }
    }else{
        $result=wc_get_products($args+['type'=>['simple','variation','variable'],'status'=>'publish']);
        foreach($result->products as $p){
            if(!current_user_can('edit_post',$p->get_id())) continue;
            echo '<article><a href="'.esc_url(get_edit_post_link($p->get_parent_id()?:$p->get_id())).'">'.esc_html($p->get_name().' • '.$p->get_sku()).'</a><p>'.esc_html($p->is_in_stock()?__('موجود','sermin'):__('ناموجود','sermin')).'</p>';
            if($p->managing_stock() && $p->get_stock_managed_by_id()===$p->get_id()) sermin_ir_admin_form('stock',$p->get_id(),$p->get_stock_quantity());
            echo '</article>';
        }
    }
    echo '</section>'.wp_kses_post((string)paginate_links(['base'=>add_query_arg(['tab'=>$tab,'paged'=>'%#%']),'format'=>'','current'=>$page,'total'=>$result->max_num_pages])).'</div>';
}
