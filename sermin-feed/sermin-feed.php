<?php
/**
 * Plugin Name: سرمین • فید مقایسه قیمت و متاهای ترب
 * Version: 2.0.0
 * Requires Plugins: woocommerce
 * Text Domain: sermin
 */
namespace SerminFeed;
defined('ABSPATH') || exit;
add_action('before_woocommerce_init',function(){
    if(class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables',__FILE__,true);
});
function row($p){
    if(!$p || !$p->is_type(['simple','variation']) || $p->get_status()!=='publish') return null;
    $parent=$p->get_parent_id()?wc_get_product($p->get_parent_id()):$p;
    if(!$parent || $parent->get_status()!=='publish' || get_post_field('post_password',$parent->get_id()) || $parent->get_catalog_visibility()==='hidden') return null;
    $available=$p->is_purchasable() && $p->is_in_stock() && !$p->is_on_backorder(1);
    $price=$available?(int)round(wc_get_price_to_display($p)):0;
    $old=$price && $p->is_on_sale()?(int)round(wc_get_price_to_display($p,['price'=>$p->get_regular_price()])):0;
    $images=array_map('wp_get_attachment_url',array_filter(array_unique(array_merge([$p->get_image_id(),$parent->get_image_id()],$parent->get_gallery_image_ids()))));
    $spec=[];
    foreach($parent->get_attributes() as $a){
        if($a->get_visible()) $spec[wc_attribute_label($a->get_name())]=$p->get_attribute($a->get_name())?:$parent->get_attribute($a->get_name());
    }
    return ['page_unique'=>(string)$p->get_id(),'page_url'=>$p->get_permalink(),'title'=>$p->get_name(),'availability'=>$available,
        'current_price'=>$price,'old_price'=>$old,'sale_price'=>$old?$price:null,'image_links'=>array_values(array_filter($images)),
        'spec'=>(object)$spec,'date_added'=>$p->get_date_created()?->date(DATE_ATOM),'date_updated'=>$p->get_date_modified()?->date(DATE_ATOM)];
}
function items($p){
    if(!$p)return [];
    if(!$p->is_type('variable')) return array_filter([row($p)]);
    $rows=[];
    foreach($p->get_children() as $id){
        $r=row(wc_get_product($id));
        if($r) $rows[]=$r;
    }
    return $rows;
}
add_action('rest_api_init',function(){
    register_rest_route('sermin/v1','/products',[
        'methods'=>'GET','permission_callback'=>'__return_true',
        'args'=>['page'=>['type'=>'integer','minimum'=>1,'maximum'=>100000,'default'=>1]],
        'callback'=>function($req){
            if(!function_exists('wc_get_products') || get_woocommerce_currency()!=='IRT') return new \WP_Error('no_irt','IRT required',['status'=>503]);
            $page=(int)$req['page'];
            $q=wc_get_products(['status'=>'publish','type'=>['simple','variable'],'limit'=>24,'page'=>$page,'paginate'=>true,'orderby'=>'ID','order'=>'ASC']);
            $rows=[];
            foreach($q->products as $p) array_push($rows,...items($p));
            $response=rest_ensure_response(['currency'=>'IRT','products'=>$rows,'next_page'=>$page<$q->max_num_pages?$page+1:null]);
            $response->header('Cache-Control','no-store');
            return $response;
        }
    ]);
});
add_action('wp_head',function(){
    if(!function_exists('is_product') || !is_product() || get_woocommerce_currency()!=='IRT') return;
    $p=wc_get_product(get_queried_object_id());
    $rows=items($p);
    if(!$rows) return;
    $selected=0;
    if($p->is_type('variable')){
        $attrs=[];
        foreach(array_keys($p->get_variation_attributes()) as $key){
            $field=wc_variation_attribute_name($key);
            if(isset($_GET[$field]) && is_string($_GET[$field])) $attrs[$field]=wc_clean(wp_unslash($_GET[$field]));
        }
        if($attrs) $selected=$p->get_data_store()->find_matching_product_variation($p,$attrs);
    }
    usort($rows,fn($a,$b)=>[!$a['availability'],$a['current_price']]<=>[!$b['availability'],$b['current_price']]);
    $r=$rows[0];
    foreach($rows as $item) if((int)$item['page_unique']===$selected) $r=$item;
    foreach(['product_id'=>$r['page_unique'],'product_name'=>$r['title'],'product_price'=>$r['current_price'],'product_old_price'=>$r['old_price']?:$r['current_price'],'availability'=>$r['availability']?'instock':'outofstock'] as $name=>$value){
        printf('<meta name="%s" content="%s">'."\n",esc_attr($name),esc_attr($value));
    }
    if(!defined('RANK_MATH_VERSION') && !empty($r['image_links'])) echo '<meta property="og:image" content="'.esc_url($r['image_links'][0]).'">';
},15);
