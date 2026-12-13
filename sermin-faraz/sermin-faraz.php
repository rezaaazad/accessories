<?php
/**
 * Plugin Name: سرمین • پیامک فراز
 * Description: ورود و عضویت مشتریان و اعلان وضعیت سفارش با پترن‌های فراز اس‌ام‌اس
 * Version: 1.0.0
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
    add_options_page('فراز سرمین','فراز سرمین','manage_options','sermin-faraz',__NAMESPACE__.'\\settings');
});
function fields(){
    $items=['key'=>'کلید API','line'=>'خط خدماتی','otp'=>'شناسه الگوی ورود','var'=>'نام متغیر کد ورود','manager'=>'شماره مدیر','admin_pattern'=>'الگوی مدیر برای سفارش در حال انجام'];
    if(function_exists('wc_get_order_statuses')) foreach(wc_get_order_statuses() as $id=>$title){
        $items[$id]='الگوی مشتری • '.$title;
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
        echo '<div class="notice notice-success"><p>تنظیمات ذخیره شد.</p></div>';
    }
    echo '<div class="wrap"><h1>فراز اس‌ام‌اس سرمین</h1><p>کلید و خط خدماتی را وارد کنید. برای غیرفعال کردن هر رویداد، شناسه آن را خالی بگذارید.</p>
    <p>الگوی ورود فقط متغیر کد دارد. برای الگوهای سفارش فقط متغیر order با مقدار شماره سفارش تعریف کنید. متن هر وضعیت را در پنل فراز بنویسید.</p>
    <p>وضعیت کلید: '.(cfg('key')?'ثبت شده':'ثبت نشده').'</p><form method="post">';
    wp_nonce_field('sf_save');
    echo '<table class="form-table">';
    foreach(fields() as $k=>$label){
        if($k==='key' && defined('SERMIN_FARAZ_KEY')) continue;
        printf('<tr><th><label for="sf-%1$s">%2$s</label></th><td><input class="regular-text" dir="ltr" id="sf-%1$s" name="%1$s" type="%3$s" autocomplete="off" value="%4$s"></td></tr>',esc_attr($k),esc_html($label),$k==='key'?'password':'text',$k==='key'?'':esc_attr(cfg($k)));
    }
    echo '</table><label><input type="checkbox" name="signup" '.checked(cfg('signup'),true,false).'> ساخت حساب مشتری پس از تأیید شماره جدید</label>';
    if(!defined('SERMIN_FARAZ_KEY')) echo '<p><label><input type="checkbox" name="clear_key"> پاک کردن کلید ذخیره‌شده</label></p>';
    submit_button('ذخیره تنظیمات','primary','sf_save');
    echo '</form></div>';
}
require_once __DIR__.'/login.php';
require_once __DIR__.'/orders.php';
