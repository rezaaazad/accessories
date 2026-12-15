<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/inc/settings.php';
require_once __DIR__.'/inc/store.php';
require_once __DIR__.'/inc/experience.php';

add_action('after_setup_theme', function(){
    foreach (['title-tag','post-thumbnails','woocommerce','wc-product-gallery-lightbox','wc-product-gallery-slider','wc-product-gallery-zoom','responsive-embeds','align-wide','automatic-feed-links'] as $support) add_theme_support($support);
    register_nav_menus(['top'=>__('منوی اصلی سرمین','sermin'),'bottom'=>__('پایین صفحه','sermin')]);
});
function sermin_asset($file) {return get_template_directory_uri().'/assets/'.$file;}
function sermin_shop() {return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');}
add_action('wp_enqueue_scripts',function(){
    $version=wp_get_theme(get_template())->get('Version');
    wp_enqueue_style('sermin',get_template_directory_uri().'/style.css',[],$version);
    $css=':root{';
    foreach (['wine','button','contrast','paper','ink','line','bar','footer_bg','hero_color','header_bg','nav_bg'] as $key) {
        $css.='--s-'.$key.':'.sanitize_hex_color(sermin($key)).';';
    }
    foreach (['width','size','radius','gap','cols','small','blog_cols','ratio','photo','focus'] as $key) {
        $unit=in_array($key,['width','size','radius','gap'],true)?'px':($key==='focus'?'%':'');
        $css.='--s-'.$key.':'.preg_replace('~[^0-9./]~','',(string)sermin($key)).$unit.';';
    }
    wp_add_inline_style('sermin',$css.'}');
    wp_enqueue_script('sermin',sermin_asset('shop.js'),[],$version,true);
    wp_localize_script('sermin','serminText',[
        'msg0'=>__('در حال دریافت…','sermin'),
        'msg1'=>__('حذف','sermin'),
        'msg2'=>__('دریافت محصولات انجام نشد.','sermin'),
        'msg3'=>__('کالا','sermin'),
        'msg4'=>__('قیمت','sermin'),
        'msg5'=>__('موجودی','sermin'),
        'msg6'=>__('موجود','sermin'),
        'msg7'=>__('ناموجود','sermin'),
        'msg8'=>__('پاک کردن فهرست','sermin'),
        'msg9'=>__('دریافت اطلاعات انجام نشد.','sermin'),
        'msg10'=>__('زیرمنوی ','sermin'),
    ]);
    wp_localize_script('sermin','serminConfig',['empty'=>sermin('empty_wish'),'notFound'=>sermin('not_found'),'api'=>class_exists('WooCommerce')?esc_url_raw(rest_url('wc/store/v1/products')):'']);
    if (class_exists('WooCommerce') && !is_checkout()) wp_enqueue_script('wc-cart-fragments');
},99);
function sermin_icon($id){
    $paths=[
        'bag'=>'M4 7h16l1 14H3L4 7zm4 1V6a4 4 0 0 1 8 0v2',
        'heart'=>'M12 21 3 12C-3 5 6-1 12 6c6-7 15-1 9 6Z',
        'user'=>'M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm-9 10a9 8 0 0 1 18 0Z',
        'home'=>'M2 11 12 2l10 9M5 9v12h5v-7h4v7h5V9',
        'grid'=>'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'shop'=>'M3 10v11h18V10M2 10l2-7h16l2 7q-2 4-5 0-3 4-5 0-3 4-5 0-3 4-5 0M9 21v-6h6v6',
        'menu'=>'M2 5h20M2 12h20M2 19h20',
        'find'=>'M10 17a7 7 0 1 0 0-14 7 7 0 0 0 0 14zm5-2 7 7',
    ];
    echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.esc_attr($paths[$id]).'"/></svg>';
}
function sermin_categories($text=false){
    static $items;
    if (!isset($items)){
        $items=[];
        for ($i=1;$i<=8;$i++){
            $name=sermin("cat$i");
            if (!$name) continue;
            $term=get_term_by('name',$name,'product_cat');
            $img=sermin("img$i");
            if (!$img && $term) $img=wp_get_attachment_image_url(get_term_meta($term->term_id,'thumbnail_id',true),'medium_large');
            $url=sermin("url$i") ?: ($term?get_term_link($term):add_query_arg(['post_type'=>'product','s'=>$name],home_url('/')));
            $items[]=[$name,$img?:sermin_asset('cat'.(($i-1)%4+1).'.webp'),is_wp_error($url)?sermin_shop():$url];
        }
    }
    if (!$text) echo '<div class="s-cats d-'.esc_attr(sermin('cat_shape')).' m-'.esc_attr(sermin('mobile_shape')).'">';
    foreach ($items as [$label,$image,$href]) {
        echo '<a href="'.esc_url($href).'">';
        if (!$text) echo '<img width="640" height="360" decoding="async" loading="lazy" fetchpriority="low" src="'.esc_url($image).'" alt="">';
        echo esc_html($label).'</a>';
    }
    if (!$text) echo '</div>';
}
function sermin_menu(){
    if (has_nav_menu('top')) wp_nav_menu(['theme_location'=>'top','container'=>false,'depth'=>2]);
    else {
        sermin_categories(true);
        echo '<a href="'.esc_url(sermin_shop()).'">'.esc_html(sermin('nav_shop')).'</a>'; sermin_links(['blog','about','contact']);
    }
}
function sermin_search(){
    echo '<form class="s-search" role="search" action="'.esc_url(home_url('/')).'"><input name="s" type="search" autocomplete="off" aria-label="'.esc_attr__('جستجو','sermin').'" placeholder="'.esc_attr(sermin('search')).'">';
    if (class_exists('WooCommerce')) echo '<input type="hidden" name="post_type" value="product">';
    echo '<button aria-label="'.esc_attr__('جستجو','sermin').'">';
    sermin_icon('find');
    echo '</button><div class="s-results" aria-live="polite" hidden></div></form>';
}
function sermin_drawer($id,$title){
    echo '<dialog class="s-drawer" id="'.esc_attr($id).'" aria-label="'.esc_attr($title).'"><div class="s-row"><strong>'.esc_html($title).'</strong><form method="dialog"><button aria-label="'.esc_attr__('بستن','sermin').'">×</button></form></div>';
}
require_once __DIR__.'/inc/journal.php';
require_once __DIR__.'/inc/retail.php';
require_once __DIR__.'/inc/integration.php';
require_once __DIR__.'/inc/collections-settings.php';
require_once __DIR__.'/inc/collections.php';
