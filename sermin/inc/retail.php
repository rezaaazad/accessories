<?php
defined('ABSPATH') || exit;
function sermin_lenders(){
    return ['snapp'=>__('اسنپ‌پی','sermin'),'torob'=>__('ترب‌پی','sermin'),'digi'=>__('دیجی‌پی','sermin'),'azki'=>__('ازکی‌وام','sermin')];
}
function sermin_quotes($p){
    if(!$p || !$p->is_purchasable() || !$p->is_in_stock() || !function_exists('sermin_ir_allowed') || get_woocommerce_currency()!=='IRT') return '';
    $price=$p->is_type('variable')?$p->get_variation_price('min',true):wc_get_price_to_display($p);
    if(!$price) return '';
    $html='';
    $installed=WC()->payment_gateways()->payment_gateways();
    foreach(sermin_lenders() as $key=>$name){
        $id=trim(sermin($key.'_id'));
        $count=absint(sermin($key.'_count'));
        if(!$id || ($installed[$id]->enabled??'')!=='yes' || $count<2 || !sermin_ir_allowed($id,(float)$price)) continue;
        $html.='<span>'.esc_html(sprintf(__('قسطی با %1$s • %2$d قسط حدوداً','sermin'),$name,$count)).' '.wp_kses_post(wc_price(ceil($price/$count))).'</span>';
    }
    return $html;
}
add_action('woocommerce_after_shop_loop_item',function(){
    global $product;
    if(sermin('install_card')) echo '<div class="s-quotes">'.sermin_quotes($product).'</div>';
    if(sermin('compare')) echo '<button type="button" class="s-compare" aria-pressed="false" data-compare="'.absint($product->get_id()).'">'.esc_html__('مقایسه','sermin').'</button>';
},9);
add_action('woocommerce_single_product_summary',function(){
    global $product;
    if(sermin('install_page')) echo '<div class="s-quotes s-single-plan" aria-live="polite">'.sermin_quotes($product).'</div>';
},12);
add_filter('woocommerce_available_variation',function($data,$parent,$v){
    if(sermin('install_page')) $data['sermin_quote']=sermin_quotes($v);
    return $data;
},10,3);
add_action('woocommerce_product_options_general_product_data',function(){
    woocommerce_wp_textarea_input(['id'=>'_sermin_size','label'=>__('جدول سایز • جداکننده |','sermin')]);
});
add_action('woocommerce_admin_process_product_object',function($p){
    if(isset($_POST['_sermin_size']) && current_user_can('edit_post',$p->get_id())) $p->update_meta_data('_sermin_size',sanitize_textarea_field(wp_unslash($_POST['_sermin_size'])));
});
add_filter('woocommerce_product_tabs',function($tabs){
    global $product;
    $table=$product->get_meta('_sermin_size')?:sermin('size_guide');
    if($table) $tabs['size']=['title'=>__('راهنمای سایز','sermin'),'priority'=>19,'callback'=>function()use($table){
        echo '<div class="s-table"><table>';
        foreach(explode("\n",$table) as $i=>$line){
            $cell=$i?'td':'th';
            echo '<tr>';
            foreach(explode('|',$line) as $v) echo "<$cell>".esc_html(trim($v))."</$cell>";
            echo '</tr>';
        }
        echo '</table></div>';
    }];
    return $tabs;
});
add_action('woocommerce_before_thankyou',function($id){
    $o=wc_get_order($id);
    if(!$o) return;
    if($o->is_paid()) $text=__('پرداخت ثبت شد. جزئیات سفارش را در ادامه ببینید.','sermin');
    elseif($o->has_status(['failed','cancelled'])) $text=__('پرداخت تکمیل نشده است.','sermin');
    elseif($o->has_status(['pending','on-hold'])) $text=__('سفارش در انتظار تأیید پرداخت است. پیش از پرداخت مجدد وضعیت را بررسی کنید.','sermin');
    else $text=wc_get_order_status_name($o->get_status());
    echo '<div class="s-payment" role="status">'.esc_html($text).'</div>';
});
add_action('wp_footer',function(){
    if(!class_exists('WooCommerce') || is_checkout()) return;
    if(sermin('compare')){
        echo '<button class="s-compare-open" hidden data-open="s-diff">'.esc_html__('مقایسه','sermin').' <b></b></button>';
        sermin_drawer('s-diff',__('مقایسه محصولات','sermin'));
        echo '<div class="s-table" aria-live="polite"></div></dialog>';
    }
    echo '<div class="s-floating">';
    $digits=static function($v){return preg_replace('/\D/','',strtr($v,array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789'))));};
    if(sermin('call') && ($tel=$digits(sermin('phone')))) echo '<a href="tel:'.esc_attr($tel).'">'.esc_html__('تماس','sermin').'</a>';
    if($wa=$digits(sermin('whatsapp'))) echo '<a href="https://wa.me/'.esc_attr($wa).'" rel="noopener noreferrer">'.esc_html__('واتس‌اپ','sermin').'</a>';
    echo '</div>';
});
add_action('wp_enqueue_scripts',function(){
    $assets=['storefront'];
    if(function_exists('is_woocommerce') && (is_shop() || is_product_taxonomy() || is_search())) $assets[]='catalog';
    foreach($assets as $file) wp_enqueue_script('sermin-'.$file,sermin_asset($file.'.js'),['sermin'],'2.0.0',true);
    if(function_exists('is_checkout') && (is_checkout() || is_account_page() || is_cart())) wp_enqueue_style('sermin-checkout',sermin_asset('checkout.css'),['sermin-pages'],'2.0.0');
},115);
