<?php
namespace SerminFaraz;
defined('ABSPATH') || exit;
function enabled(){return ready() && cfg('otp') && function_exists('WC');}
function customer($user){
    return $user && array_values($user->roles)===['customer'] && !is_super_admin($user->ID) && !user_can($user,'manage_woocommerce') && !user_can($user,'edit_posts');
}
function lock_once($name,$ttl){
    global $wpdb;
    // Delete only expired rows. The unique option_name index serializes contenders.
    $deleted=$wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name=%s AND CAST(option_value AS UNSIGNED)<%d",$name,time()));
    if($deleted) wp_cache_delete($name,'options');
    return $wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%d,'no')",$name,time()+$ttl))===1;
}
register_activation_hook(__DIR__.'/sermin-faraz.php',function(){
    if(!wp_next_scheduled('sermin_faraz_clean')) wp_schedule_event(time()+300,'hourly','sermin_faraz_clean');
});
register_deactivation_hook(__DIR__.'/sermin-faraz.php',function(){wp_clear_scheduled_hook('sermin_faraz_clean');});
add_action('sermin_faraz_clean',function(){
    global $wpdb;
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s AND CAST(option_value AS UNSIGNED)<%d",$wpdb->esc_like('sf_throttle_').'%',time()));
});
function form(){
    if(!enabled()) return;
    $uid=get_current_user_id();
    if($uid && !customer(wp_get_current_user())) return;
    if($uid && ($verified=get_user_meta($uid,'_sf_verified',true))){
        echo '<p class="sf-linked">ورود پیامکی فعال است • <bdi dir="ltr">'.esc_html(substr($verified,0,4).'***'.substr($verified,-4)).'</bdi></p>';
        return;
    }
    wp_enqueue_script('sermin-faraz',plugins_url('login.js',__FILE__),[], '1.0.0', true);
    wp_enqueue_style('sermin-faraz',plugins_url('login.css',__FILE__),[], '1.0.0');
    ?>
    <form class="sf-login" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="post">
        <h2><?php echo $uid?'تأیید شماره برای ورود پیامکی':(cfg('signup')?'ورود یا عضویت با موبایل':'ورود با موبایل'); ?></h2>
        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('sf_login')); ?>">
        <label>شماره موبایل<input name="phone" type="tel" autocomplete="tel" placeholder="۰۹۱۲۱۲۳۴۵۶۷" required dir="ltr"></label>
        <label hidden>کد یک‌بارمصرف<input name="otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code" dir="ltr"></label>
        <p role="status"></p><button class="button" type="submit">ارسال کد</button>
        <button type="button" hidden>تغییر شماره یا ارسال مجدد</button>
    </form>
    <?php
}
add_action('woocommerce_before_customer_login_form',__NAMESPACE__.'\\form');
add_action('woocommerce_before_edit_account_form',__NAMESPACE__.'\\form');
add_shortcode('sermin_mobile_login',function(){ob_start();form();return ob_get_clean();});
function fail($msg='کد معتبر نیست یا منقضی شده است.'){ wp_send_json_error($msg); }
function post($key){return isset($_POST[$key]) && is_string($_POST[$key])?sanitize_text_field(wp_unslash($_POST[$key])):'';}
function handle(){
    if(($_SERVER['HTTP_X_SERMIN_LOGIN']??'')!=='1' || !enabled() || !check_ajax_referer('sf_login','nonce',false)) fail('صفحه را تازه کنید.');
    $phone=mobile(post('phone'));
    if(!$phone) fail('شماره موبایل را بررسی کنید.');
    $uid=get_current_user_id();
    if($uid && (!customer(wp_get_current_user()) || get_user_meta($uid,'_sf_verified',true))) fail();
    $hash=hash_hmac('sha256',$phone,wp_salt());
    $ip=hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'',wp_salt());
    $key='sf_otp_'.$hash;
    if(post('mode')==='send'){
        foreach([[$ip,6],[$hash,60]] as [$who,$seconds]){
            if(!lock_once('sf_throttle_'.$who,$seconds-1)) fail('برای ارسال مجدد کمی صبر کنید.');
        }
        foreach([[$hash,5],[$ip,20]] as [$who,$max]){
            $counter='sf_rate_'.$who.'_'.gmdate('YmdH');
            $n=(int)get_transient($counter);
            if($n>=$max) fail('سقف ارسال ساعتی پر شده است.');
            set_transient($counter,$n+1,HOUR_IN_SECONDS);
        }
        $code=(string)random_int(100000,999999);
        $ticket=bin2hex(random_bytes(24));
        delete_transient($key);
        if(!send($phone,cfg('otp'),[cfg('var')=>$code])) fail('ارسال کد انجام نشد. دوباره تلاش کنید.');
        set_transient($key,['uid'=>$uid,'token'=>wp_hash($ticket),'digest'=>wp_hash($ticket.$code),'expires'=>time()+120,'tries'=>0],120);
        wp_send_json_success(['ticket'=>$ticket]);
    }
    $ticket=post('ticket');
    $lock='sf_throttle_verify_'.$hash;
    if(!lock_once($lock,20)) fail('چند لحظه بعد تلاش کنید.');
    $result=verify($uid,$key,$phone,$ticket,digits(post('otp')));
    delete_option($lock);
    if(is_wp_error($result)) fail($result->get_error_message());
    if(!$result) fail();
    if(!$uid){
        wp_set_current_user($result->ID);
        wp_set_auth_cookie($result->ID,false,is_ssl());
        do_action('wp_login',$result->user_login,$result);
    }
    wp_send_json_success(['url'=>wc_get_page_permalink('myaccount')]);
}
function verify($uid,$key,$phone,$ticket,$otp){
    $state=get_transient($key);
    if(!$state || $state['uid']!==$uid || $state['expires']<=time() || !hash_equals($state['token'],wp_hash($ticket))) return false;
    if(!hash_equals($state['digest'],wp_hash($ticket.$otp))){
        if(++$state['tries']>=5) delete_transient($key);
        else set_transient($key,$state,max(1,$state['expires']-time()));
        return false;
    }
    if(!delete_transient($key)) return false;
    // Never infer identity from editable billing information or a username.
    $users=get_users(['meta_key'=>'_sf_verified','meta_value'=>$phone,'number'=>2]);
    $blocked=new \WP_Error('blocked','با روش قبلی وارد شوید و شماره را در جزئیات حساب تأیید کنید.');
    if($users) return !$uid && count($users)===1 && customer($users[0]) ? $users[0] : $blocked;
    if(!$uid){
        if(!cfg('signup') || get_users(['meta_key'=>'billing_phone','meta_value'=>$phone,'number'=>1])) return $blocked;
        $uid=wp_insert_user(['user_login'=>'s_'.bin2hex(random_bytes(12)),'user_pass'=>wp_generate_password(36,true,true),'role'=>'customer','display_name'=>'مشتری سرمین']);
        if(is_wp_error($uid)) return $blocked;
        update_user_meta($uid,'billing_phone',$phone);
    }
    $user=get_user_by('id',$uid);
    if(!customer($user) || !add_user_meta($uid,'_sf_verified',$phone,true)) return $blocked;
    return $user;
}
add_action('wp_ajax_nopriv_sermin_login',__NAMESPACE__.'\\handle');
add_action('wp_ajax_sermin_login',__NAMESPACE__.'\\handle');
