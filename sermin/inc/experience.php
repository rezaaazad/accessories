<?php
defined('ABSPATH') || exit;

add_filter('body_class',function($classes){
    $classes[]='cart-'.sermin('cart_mode');
    if(sermin('bar_enabled')) $classes[]='with-dock';
    if(sermin('auto_cart')) $classes[]='auto-cart';
    return $classes;
});
function sermin_pages(){
    return ['about'=>__('درباره ما','sermin'),'contact'=>__('تماس با ما','sermin'),'blog'=>sermin('journal'),'faq'=>__('پرسش‌های متداول','sermin'),'shipping'=>__('ارسال و بازگشت کالا','sermin')];
}
add_action('admin_menu',function(){
    add_theme_page(__('برگه‌های سرمین','sermin'),__('برگه‌های سرمین','sermin'),'edit_theme_options','sermin-pages',function(){
        if(!current_user_can('publish_pages')) return;
        echo '<div class="wrap"><h1>'.esc_html__('برگه‌های سرمین','sermin').'</h1><p>'.esc_html__('برگه‌های جدید پیش‌نویس هستند. متن، تصویر و اطلاعات واقعی را اضافه و سپس منتشر کنید. محتوای موجود تغییر نمی‌کند.','sermin').'</p>';
        if(isset($_POST['sermin_create'])) check_admin_referer('sermin_pages');
        foreach(sermin_pages() as $slug=>$name){
            $page=get_page_by_path($slug);
            if(!$page && isset($_POST['sermin_create'])){
                $id=wp_insert_post(['post_type'=>'page','post_status'=>'draft','post_title'=>$name,'post_name'=>$slug,'page_template'=>'page-'.$slug.'.php'],true);
                if(!is_wp_error($id)) $page=get_post($id);
            }
            if($page) echo '<p><a href="'.esc_url(get_edit_post_link($page)).'">'.esc_html($page->post_title).'</a> • '.esc_html(get_post_status_object($page->post_status)->label).'</p>';
        }
        echo '<form method="post">';
        wp_nonce_field('sermin_pages');
        submit_button(__('ساخت برگه‌های جدید','sermin'),'primary','sermin_create');
        echo '</form></div>';
    });
});
function sermin_links($slugs){
    foreach($slugs as $slug){
        $p=get_page_by_path($slug);
        if($p && $p->post_status==='publish') echo '<a href="'.esc_url(get_permalink($p)).'">'.esc_html($p->post_title).'</a>';
    }
}
function sermin_mobile_menu(){
    echo '<div class="sm-tabs"><button type="button" aria-expanded="true" aria-controls="sm-main">'.esc_html(sermin('nav_menu')).'</button><button type="button" aria-expanded="false" aria-controls="sm-cats">'.esc_html(sermin('nav_categories')).'</button></div><nav id="sm-main">';
    sermin_menu();
    echo '</nav><nav id="sm-cats" hidden>';
    $terms=taxonomy_exists('product_cat')?get_terms(['taxonomy'=>'product_cat','hide_empty'=>false,'exclude'=>[get_option('default_product_cat')]]):[];
    if(!$terms || is_wp_error($terms)) sermin_categories(true);
    else{
        $groups=[];
        foreach($terms as $term) $groups[$term->parent][]=$term;
        sermin_tree($groups,0);
    }
    echo '</nav>';
}
function sermin_tree(&$groups,$parent){
    foreach($groups[$parent]??[] as $t){
        $nested=isset($groups[$t->term_id]);
        $ln=get_term_link($t);
        if(is_wp_error($ln)) continue;
        if($nested) echo '<details><summary>'.esc_html($t->name).'</summary>';
        echo '<a href="'.esc_url($ln).'">'.($nested?__('همهٔ ','sermin'):'').esc_html($t->name).'</a>';
        if($nested){sermin_tree($groups,$t->term_id);echo '</details>';}
    }
}
function sermin_dock(){
    if(!sermin('bar_enabled') || !class_exists('WooCommerce')) return;
    $entries=[
        'home'=>[home_url('/'),'nav_home',is_front_page()],
        'grid'=>['#s-nav','nav_categories',is_product_taxonomy()],
        'bag'=>[wc_get_cart_url(),'nav_cart',is_cart()],
        'user'=>[wc_get_page_permalink('myaccount'),'nav_user',is_account_page()],
    ];
    echo '<nav class="s-dock" aria-label="'.esc_attr__('دسترسی سریع','sermin').'">';
    foreach($entries as $icon=>[$url,$label,$active]){
        echo '<a href="'.esc_url($url).'" '.($active?'aria-current="page"':'').($icon==='grid'?' data-open="s-nav" data-cats="1"':($icon==='bag'?' data-open="s-cart"':'')).'><span>';
        sermin_icon($icon);
        if($icon==='bag') echo sermin_badge();
        echo '</span>'.esc_html(sermin($label)).'</a>';
    }
    echo '</nav>';
}
function sermin_contact(){
    $phone=sermin('phone');
    $email=sanitize_email(sermin('mail'));
    if($phone) echo '<a dir="ltr" href="tel:'.esc_attr(preg_replace('/[^+0-9]/','',strtr($phone,array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789'))))).'">'.esc_html($phone).'</a>';
    if($email) echo '<a href="mailto:'.esc_attr($email).'">'.esc_html($email).'</a>';
    foreach(['hours','address'] as $key) if(sermin($key)) echo '<div>'.nl2br(esc_html(sermin($key))).'</div>';
    if(sermin('social')) echo '<a href="'.esc_url(sermin('social')).'">'.esc_html(sermin('social_title')).'</a>';
}
function sermin_badge_enamad(){
    $url=sermin('badge_url');
    $src=sermin('badge_src')?:sermin('badge');
    if(!$src || wp_parse_url($url,PHP_URL_HOST)!=='trustseal.enamad.ir' || wp_parse_url($url,PHP_URL_SCHEME)!=='https') return;
    if(sermin('badge_src') && (wp_parse_url($src,PHP_URL_HOST)!=='trustseal.enamad.ir' || wp_parse_url($src,PHP_URL_SCHEME)!=='https')) return;
    echo '<a class="s-trust" target="_blank" rel="noopener" referrerpolicy="origin" href="'.esc_url($url).'"><img alt="'.esc_attr__('نماد اعتماد الکترونیکی','sermin').'" width="104" loading="lazy" referrerpolicy="origin" referrer="'.esc_attr(sermin('badge_ref')).'" src="'.esc_url($src).'"></a>';
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('sermin-pages',sermin_asset('pages.css'),['sermin'],'2.0.0');
    wp_enqueue_script('sermin-pages',sermin_asset('pages.js'),['sermin'],'2.0.0',true);
},100);
add_action('woocommerce_before_account_navigation',function(){
    $u=wp_get_current_user();
    $bg=sermin('account_image')?:sermin_asset('hero.webp');
    echo '<div class="s-welcome"><img src="'.esc_url($bg).'" alt=""><div><small>'.esc_html(sermin('greet')).'</small><h2>'.esc_html($u->display_name).'</h2><a href="'.esc_url(wc_get_account_endpoint_url('edit-account')).'">'.esc_html__('ویرایش حساب ←','sermin').'</a></div></div>';
});
add_action('woocommerce_add_to_cart',function(){
    if(!wp_doing_ajax() && !is_admin() && !defined('REST_REQUEST') && WC()->session && sermin('auto_cart')) WC()->session->set('sermin_added',true);
});
add_action('wp_footer',function(){
    if(!function_exists('WC') || !WC()->session || !WC()->session->get('sermin_added')) return;
    WC()->session->__unset('sermin_added');
    if(!is_checkout() && !is_cart()) echo '<span hidden id="sermin-added"></span>';
});
