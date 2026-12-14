<?php
/**
 * Plugin Name: سرمین • پیامک فراز
 * Description: ورود و عضویت مشتریان و اعلان وضعیت سفارش با پترن‌های فراز اس‌ام‌اس
 * Version: 2.0.0
 * Text Domain: sermin
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 */
namespace SerminFaraz;
defined('ABSPATH') || exit;
add_action('before_woocommerce_init',function(){
    if(class_exists('Automattic\WooCommerce\Utilities\FeaturesUtil'))
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables',__FILE__,true);
});
function cfg($key){
    if($key==='key' && defined('SERMIN_FARAZ_KEY')) return SERMIN_FARAZ_KEY;
    return get_option('sermin_faraz',[])[$key] ?? ($key==='var'?'code':'');
}
function digits($s){
    return strtr((string)$s,array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')));
}
function mobile($s){
    $s=preg_replace('/[\s()-]/','',digits($s));
    $s=preg_replace('/^(?:\+98|0098|98)(?=9)/','0',$s);
    return preg_match('/^09[0-9]{9}$/D',$s)?$s:'';
}
function ready(){return cfg('key') && cfg('line');}
function send($to,$pattern,$vars){
    if(!ready() || !$pattern || !mobile($to)) return false;
    $res=wp_remote_post('https://api.iranpayamak.com/ws/v1/sms/pattern',[
        'timeout'=>10,'redirection'=>0,
        'headers'=>['Api-Key'=>cfg('key'),'Content-Type'=>'application/json','Accept'=>'application/json'],
        'body'=>wp_json_encode(['code'=>$pattern,'recipient'=>mobile($to),'line_number'=>cfg('line'),
            'number_format'=>'english','attributes'=>(object)$vars]),
    ]);
    if(is_wp_error($res) || (int)wp_remote_retrieve_response_code($res)<200 || (int)wp_remote_retrieve_response_code($res)>=300) return false;
    $body=json_decode(wp_remote_retrieve_body($res),true);
    return ($body['status']??null)==='success';
}
add_action('admin_menu',function(){
    add_options_page(__('فراز سرمین','sermin'),__('فراز سرمین','sermin'),'manage_options','sermin-faraz',__NAMESPACE__.'\\settings');
});
function fields(){
    $items=['key'=>__('کلید API','sermin'),'line'=>__('خط خدماتی','sermin'),'otp'=>__('شناسه الگوی ورود','sermin'),'var'=>__('نام متغیر کد ورود','sermin'),'manager'=>__('شماره مدیر','sermin'),'admin_pattern'=>__('الگوی مدیر برای سفارش در حال انجام','sermin')];
    $items['track']=__('الگوی رهگیری • order و tracking','sermin');
    if(function_exists('wc_get_order_statuses')) foreach(wc_get_order_statuses() as $id=>$title){
        $items[$id]=__('الگوی مشتری • ','sermin').$title;
        if($id!=='wc-processing') $items['admin_'.$id]=__('الگوی مدیر • ','sermin').$title;
    }
    return $items;
}
function settings(){
    if(!current_user_can('manage_options')) return;
    if(isset($_POST['sf_save'])){
        check_admin_referer('sf_save');
        $new=[];
        foreach(fields() as $k=>$label){
            $new[$k]=sanitize_text_field(wp_unslash($_POST[$k]??''));
        }
        if(defined('SERMIN_FARAZ_KEY') || isset($_POST['clear_key'])) unset($new['key']);
        elseif(!$new['key']) $new['key']=cfg('key');
        $new['var']=$new['var']?:'code';
        $new['manager']=mobile($new['manager']);
        $new['line']=digits($new['line']);
        $new['signup']=isset($_POST['signup']);
        update_option('sermin_faraz',$new,false);
        echo '<div class="notice notice-success"><p>'.esc_html__('تنظیمات ذخیره شد.','sermin').'</p></div>';
    }
    echo '<div class="wrap"><h1>'.esc_html__('فراز اس‌ام‌اس سرمین','sermin').'</h1><p>'.esc_html__('کلید و خط خدماتی را وارد کنید. برای غیرفعال کردن هر رویداد، شناسه آن را خالی بگذارید.','sermin').'</p>
    <p>'.esc_html__('الگوی ورود فقط متغیر کد دارد. برای الگوهای سفارش فقط متغیر order با مقدار شماره سفارش تعریف کنید. متن هر وضعیت را در پنل فراز بنویسید.','sermin').'</p>
    <p>'.esc_html__('وضعیت کلید','sermin').' '.(cfg('key')?__('ثبت شده','sermin'):__('ثبت نشده','sermin')).'</p><form method="post">';
    wp_nonce_field('sf_save');
    echo '<table class="form-table">';
    foreach(fields() as $k=>$label){
        if($k==='key' && defined('SERMIN_FARAZ_KEY')) continue;
        printf('<tr><th><label for="sf-%1$s">%2$s</label></th><td><input class="regular-text" dir="ltr" id="sf-%1$s" name="%1$s" type="%3$s" autocomplete="off" value="%4$s"></td></tr>',esc_attr($k),esc_html($label),$k==='key'?'password':'text',$k==='key'?'':esc_attr(cfg($k)));
    }
    echo '</table><label><input type="checkbox" name="signup" '.checked(cfg('signup'),true,false).'>'.esc_html__(' ساخت حساب مشتری پس از تأیید شماره جدید','sermin').'</label>';
    if(!defined('SERMIN_FARAZ_KEY')) echo '<p><label><input type="checkbox" name="clear_key">'.esc_html__(' پاک کردن کلید ذخیره‌شده','sermin').'</label></p>';
    submit_button(__('ذخیره تنظیمات','sermin'),'primary','sf_save');
    echo '</form></div>';
}
require_once __DIR__.'/login.php';
require_once __DIR__.'/orders.php';
