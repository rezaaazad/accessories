<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){load_theme_textdomain('sermin',get_template_directory().'/languages');});
add_action('template_redirect',function(){
    if(is_user_logged_in() || (function_exists('WC') && (is_cart() || is_checkout() || is_account_page() || isset($_GET['add-to-cart']) || (WC()->cart && !WC()->cart->is_empty())))){
        if(!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true);
        do_action('litespeed_control_set_nocache','Sermin private request');
        nocache_headers();
    }
},1);
add_action('wp',function(){
    if(!function_exists('rank_math_the_breadcrumbs') || !function_exists('is_woocommerce') || !is_woocommerce())return;
    remove_action('woocommerce_before_main_content','woocommerce_breadcrumb',20);
    add_action('woocommerce_before_main_content',function(){
        $crumb=rank_math_get_breadcrumbs();
        if($crumb)echo wp_kses_post($crumb);
        else woocommerce_breadcrumb();
    },20);
});
add_filter('rank_math/json_ld',function($graph){
    if(!is_page('faq') && !is_page_template('page-faq.php')) return $graph;
    foreach($graph as $entry) if(in_array('FAQPage',(array)($entry['@type']??[]),true))return $graph;
    $questions=[];
    foreach(explode("\n",sermin('faq')) as $row){
        $parts=array_map('trim',explode('|',$row,2));
        if(empty($parts[0])||empty($parts[1]))continue;
        $questions[]=['@type'=>'Question','name'=>wp_strip_all_tags($parts[0]),'acceptedAnswer'=>['@type'=>'Answer','text'=>wp_strip_all_tags($parts[1])]];
    }
    if($questions)$graph['serminFAQ']=['@type'=>'FAQPage','@id'=>get_permalink().'#faq','mainEntity'=>$questions];
    return $graph;
},98);
function sermin_app_url($file){return add_query_arg('sermin_app',$file,home_url('/'));}
add_action('template_redirect',function(){
    if(!isset($_GET['sermin_app']))return;
    $file=sanitize_key(wp_unslash($_GET['sermin_app']));
    if(!in_array($file,['manifest','worker'],true))return;
    nocache_headers();
    header('X-Content-Type-Options: nosniff');
    $on=sermin('pwa');
    if($file==='worker'){
        header('Content-Type: application/javascript; charset=utf-8');
        if(!$on)echo "self.addEventListener('activate',e=>e.waitUntil(self.registration.unregister()));";
        else readfile(get_template_directory().'/assets/worker.js');
        exit;
    }
    if(!$on){status_header(404);exit;}
    header('Content-Type: application/manifest+json; charset=utf-8');
    $manifest=['name'=>sermin('brand'),'short_name'=>sermin('brand'),'start_url'=>home_url('/'),'scope'=>home_url('/'),'display'=>'standalone','lang'=>'fa-IR','dir'=>'rtl','background_color'=>sermin('paper'),'theme_color'=>sermin('wine')];
    $icon=attachment_url_to_postid(sermin('app_icon'));
    foreach([192,512] as $size){
        $url=$icon?wp_get_attachment_image_url($icon,[$size,$size]):get_site_icon_url($size);
        if($url)$manifest['icons'][]=['sizes'=>$size.'x'.$size,'src'=>esc_url_raw($url)];
    }
    echo wp_json_encode($manifest);exit;
},0);
add_action('wp_head',function(){
    if(!sermin('pwa'))return;
    echo '<link rel="manifest" href="'.esc_url(sermin_app_url('manifest')).'">';
    echo '<script>if("serviceWorker"in navigator&&window.isSecureContext){navigator.serviceWorker.register('.wp_json_encode(sermin_app_url('worker')).').catch(()=>{});}</script>';
});

// ISO currency only in Rank Math structured data. Leave gateway and catalog values untouched.
function sermin_schema_currency(array $node): array {
    foreach ($node as $key=>$child) {
        if (is_array($child)) $node[$key]=sermin_schema_currency($child);
    }
    if (($node['priceCurrency']??'')==='IRT') {
        foreach (['price','highPrice','lowPrice','minPrice','maxPrice'] as $field) {
            if (isset($node[$field]) && is_numeric($node[$field])) {
                $node[$field]=(string)round(10*(float)$node[$field]);
            }
        }
        $node['priceCurrency']='IRR';
    }
    return $node;
}
add_filter('rank_math/json_ld','sermin_schema_currency',99);
