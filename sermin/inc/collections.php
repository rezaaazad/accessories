<?php
defined('ABSPATH') || exit;

function sermin_refresh_collections(){
    update_option('sermin_collection_epoch',wp_generate_uuid4(),false);
}
foreach(['woocommerce_trash_product','woocommerce_delete_product_variation','save_post_product','save_post_product_variation','woocommerce_update_product','woocommerce_update_product_variation',
    'woocommerce_product_set_stock_status','woocommerce_variation_set_stock_status','woocommerce_product_set_stock',
    'woocommerce_variation_set_stock','woocommerce_scheduled_sales','woocommerce_update_product_sales','woocommerce_delete_product'] as $hook){
    add_action($hook,'sermin_refresh_collections',99,0);
}
add_action('set_object_terms',function($id,$terms,$ids,$taxonomy){
    if(in_array($taxonomy,['product_tag','product_cat','product_visibility'],true))sermin_refresh_collections();
},10,4);

function sermin_collection_ids($row){
    $source=$row['source'];
    $sort=$row['sort'];
    if($sort==='default') $sort=['manual'=>'manual','popular'=>'sales'][$source]??'new';
    $term=$row['term']??0;
    $ids=$row['ids']??'';
    $limit=$row['count'];
    $scope=[$source,$sort,$term,$ids,$limit,get_locale(),get_option('woocommerce_hide_out_of_stock_items'),get_option('sermin_collection_epoch','0')];
    $key='sermin_list_'.md5(wp_json_encode($scope));
    $cached=get_transient($key);
    if(is_array($cached))return $cached;
    $tax=[['taxonomy'=>'product_visibility','field'=>'slug','terms'=>['exclude-from-catalog'],'operator'=>'NOT IN']];
    if($source==='sale'||get_option('woocommerce_hide_out_of_stock_items')==='yes'){
        $tax[]=['taxonomy'=>'product_visibility','field'=>'slug','terms'=>['outofstock'],'operator'=>'NOT IN'];
    }
    $args=['post_type'=>'product','post_status'=>'publish','has_password'=>false,'fields'=>'ids','no_found_rows'=>true,
        'posts_per_page'=>$limit,'ignore_sticky_posts'=>true,'orderby'=>'date ID','order'=>'DESC'];
    if($source==='featured')$tax[]=['taxonomy'=>'product_visibility','field'=>'slug','terms'=>['featured']];
    if(in_array($source,['category','tag'],true)){
        if(!$term)return [];
        $tax[]=['taxonomy'=>$source==='category'?'product_cat':'product_tag','terms'=>[$term]];
    }
    $args['tax_query']=$tax;
    if($source==='sale'){
        $args['post__in']=wc_get_product_ids_on_sale()?:[0];
        $args['meta_query']=[['key'=>'_stock_status','value'=>'instock']];
    }
    if($source==='manual')$args['post__in']=wp_parse_id_list($ids)?:[0];
    if($sort==='manual')$args['orderby']='post__in';
    if($sort==='title')$args['orderby']='title ID';
    if(in_array($sort,['asc','desc','sales'],true)){
        $args['meta_key']=$sort==='sales'?'total_sales':'_price';
        $args['orderby']='meta_value_num ID';
    }
    if(in_array($sort,['old','asc','title'],true))$args['order']='ASC';
    $result=(new WP_Query($args))->posts;
    if($source==='sale'){
        $result=array_values(array_filter($result,static function($id){
            $p=wc_get_product($id);
            if(!$p || !$p->is_on_sale() || $p->get_stock_status()!=='instock')return false;
            if(!$p->is_type('variable'))return true;
            $prices=$p->get_variation_prices();
            foreach($prices['price'] as $variation=>$price){
                if($price<$prices['regular_price'][$variation] && ($v=wc_get_product($variation)) && $v->get_stock_status()==='instock')return true;
            }
            return false;
        }));
    }
    set_transient($key,$result,15*MINUTE_IN_SECONDS);
    return $result;
}
function sermin_home_slides(){
    $slides=[];
    for($i=1;$i<=5;$i++){
        $prefix=$i===1?'':'slide'.$i.'_';
        $slide=[];
        foreach(['hero','portrait','headline','intro','cta','target'] as $key)$slide[$key]=sermin($prefix.$key);
        if($i>1 && !$slide['hero'])continue;
        $slide['hero']=$slide['hero']?:sermin_asset('hero.webp');
        $slides[]=$slide;
    }
    return $slides;
}
function sermin_collection($row,$fixed){
    $key=$row['source'];
    $row['rail']=!$fixed || sermin($key.'_layout')==='carousel';
    $row['special']=$fixed && $key==='sale' && (sermin('sale_design')==='special' ||
        (sermin('sale_design')==='auto' && (get_theme_mod('sermin_sale_new') || (is_customize_preview() && empty(get_option('theme_mods_sermin')['sermin_sale_show'])))));
    $row['end']=$fixed && $key==='sale'?sermin_deadline(sermin('sale_until')):0;
    $row['modern']=$row['rail'] || $row['special'] || get_theme_mod('sermin_new_home',false) || array_key_exists('sermin_'.$key.'_layout',get_theme_mods());
    foreach(['desktop'=>sermin('cols'),'tablet'=>3,'mobile'=>sermin('small')] as $device=>$cols){
        foreach(['cols'=>$cols,'count'=>$fixed?sermin('count'):$row['count']] as $type=>$fallback){
            $setting=$fixed?sermin($key.'_'.$device.'_'.$type):'auto';
            if($setting!=='auto')$row['modern']=true;
            $row[$type==='cols'?'columns':'counts'][$device]=max(1,min($type==='cols'?8:48,(int)($setting==='auto'?$fallback:$setting)));
        }
    }
    $row['count']=max($row['counts']);
    $row['products']=sermin_collection_ids($row);
    return $row;
}
function sermin_home_plan(){
    $plan=[];
    foreach(sermin_sections() as $key=>$label){
        if(!sermin($key.'_show') || ($key==='promo'&&!sermin('promo_img')))continue;
        $row=['source'=>$key,'order'=>absint(sermin($key.'_order')),'title'=>sermin($key.'_title'),'sort'=>'default','rail'=>false];
        if($key==='banner'){
            $row['slides']=sermin_home_slides();
            $row['rail']=count($row['slides'])>1;
        }elseif(in_array($key,['latest','featured','sale','popular'],true)){
            if(!class_exists('WooCommerce'))continue;
            $row=sermin_collection($row,true);
            if(!$row['products'])continue;
        }
        $plan[]=$row;
    }
    if(class_exists('WooCommerce')){
        $rails=json_decode(sermin_clean_rails(get_theme_mod('sermin_carousels','[]')),true);
        foreach($rails as $rail){
            $row=sermin_collection($rail,false);
            if($row['products'])$plan[]=$row;
        }
    }
    usort($plan,fn($a,$b)=>$a['order']<=>$b['order']);
    return $plan;
}

function sermin_collection_assets($plan){
    if(($plan[0]['source']??'')==='banner'){
        $first=$plan[0]['slides'][0];
        add_action('wp_head',static function()use($first){
            foreach(['hero','portrait'] as $name){
                if(!$first[$name])continue;
                $media=$first['portrait']?($name==='hero'?'(min-width:761px)':'(max-width:760px)'):'all';
                printf('<link rel="preload" as="image" fetchpriority="high" media="%s" href="%s">',esc_attr($media),esc_url($first[$name]));
            }
            printf('<link rel="preload" as="font" type="font/woff2" crossorigin href="%s">',esc_url(sermin_asset('font.woff2')));
        },2);
    }
    $css='';
    $controls=false;
    $modern=false;
    foreach($plan as $index=>$row){
        $controls=$controls || $row['rail'];
        if(!empty($row['end']))wp_enqueue_script('sermin-clock',sermin_asset('clock.js'),[],'2.1.0',true);
        if(!isset($row['products']))continue;
        $modern=$modern || $row['modern'];
        $id='#sr-'.$index;
        foreach(['desktop'=>'(min-width:1001px)','tablet'=>'(min-width:761px) and (max-width:1000px)','mobile'=>'(max-width:760px)'] as $device=>$media){
            $cols=$row['columns'][$device];$hide=$row['counts'][$device]+1;
            $css.="@media $media { $id{--visible:$cols} $id ul.products>li:nth-child(n+$hide){display:none} }";
        }
    }
    if($modern && (!is_page() || trim((string)get_post_field('post_content',get_queried_object_id()))==='')){
        // Only card markup is present here. Avoid loading single-product and checkout styles.
        foreach(['woocommerce-layout','woocommerce-smallscreen','woocommerce-general'] as $handle)wp_dequeue_style($handle);
    }
    if($modern && get_option('woocommerce_enable_ajax_add_to_cart')==='yes')wp_enqueue_script('wc-add-to-cart');
    if($css){
        wp_enqueue_style('sermin-home',sermin_asset('home.css'),['sermin'],'2.1.0');
        wp_add_inline_style('sermin-home',$css);
    }
    if($controls){
        wp_enqueue_style('sermin-rails',sermin_asset('rails.css'),['sermin'],'2.1.0');
        wp_enqueue_script('sermin-rails',sermin_asset('rails.js'),[],'2.1.0',true);
    }
}

function sermin_rail_controls($id,$auto=false){
    ?>
    <div class="sr-nav">
    <button type="button" data-prev aria-controls="<?php echo esc_attr($id); ?>" aria-label="<?php esc_attr_e('قبلی','sermin'); ?>">‹</button>
    <div class="sr-dots" data-label="<?php esc_attr_e('صفحه','sermin'); ?>"></div>
    <button type="button" data-next aria-controls="<?php echo esc_attr($id); ?>" aria-label="<?php esc_attr_e('بعدی','sermin'); ?>">›</button>
    <?php if($auto): ?><button type="button" data-play aria-controls="<?php echo esc_attr($id); ?>" data-pause="<?php esc_attr_e('توقف پخش','sermin'); ?>" data-start="<?php esc_attr_e('شروع پخش','sermin'); ?>"></button><?php endif; ?>
    </div>
    <?php
}
function sermin_banner($row){
    if($row['rail'])echo '<section class="sr-rail sr-banner" aria-label="'.esc_attr__('بنرهای فروشگاه','sermin').'"><div id="sr-hero" class="sr-track" tabindex="0">';
    foreach($row['slides'] as $i=>$slide):
    $tag=$i?'h2':'h1'; ?>
    <section class="s-hero <?php echo esc_attr('copy-'.sermin('align')); ?>">
    <picture>
    <?php if($slide['portrait']): ?><source media="(max-width:760px)" srcset="<?php echo esc_url($slide['portrait']); ?>"><?php endif; ?>
    <img <?php echo $i?'loading="lazy"':'fetchpriority="high"'; ?> width="1600" height="600" src="<?php echo esc_url($slide['hero']); ?>" alt="">
    </picture>
    <div><?php echo '<'.$tag.'>'.esc_html($slide['headline']).'</'.$tag.'>'; ?>
    <?php if($slide['intro'])echo '<p>'.nl2br(esc_html($slide['intro'])).'</p>'; ?>
    <?php if($slide['cta']): ?><a class="s-btn" href="<?php echo esc_url($slide['target']?:sermin_shop()); ?>"><?php echo esc_html($slide['cta']); ?></a><?php endif; ?>
    </div></section>
    <?php endforeach;
    if($row['rail']){
        echo '</div>';sermin_rail_controls('sr-hero');echo '</section>';
    }
}

function sermin_discount_badge($html,$post,$product){
    $percent=0;
    if($product->is_type('variable')){
        $prices=$product->get_variation_prices();
        foreach($prices['price'] as $id=>$price){
            $regular=(float)$prices['regular_price'][$id];
            if($regular>0 && $price<$regular && ($v=wc_get_product($id)) && $v->get_stock_status()==='instock')
                $percent=max($percent,round(100*(1-$price/$regular)));
        }
    }else{
        $regular=(float)$product->get_regular_price();
        if($regular>0)$percent=round(100*(1-$product->get_price()/$regular));
    }
    if($percent<=0)return $html;
    $label=$product->is_type('variable')?__('تا %d٪','sermin'):__('%d٪','sermin');
    return '<span class="onsale">'.esc_html(sprintf($label,$percent)).'</span>';
}
function sermin_stock_label(){
    global $product;
    if(!$product->is_in_stock())echo '<span class="sr-unavailable">'.esc_html__('ناموجود','sermin').'</span>';
}
function sermin_lazy_card($attr){
    $attr['loading']='lazy';
    unset($attr['fetchpriority']);
    return $attr;
}
function sermin_cards($row,$track){
    $saved_loop=$GLOBALS['woocommerce_loop']??null;
    $saved_product=$GLOBALS['product']??null;
    $saved_post=$GLOBALS['post']??null;
    $quick=$row['modern'] && !has_action('woocommerce_after_shop_loop_item','woocommerce_template_loop_add_to_cart');
    if($quick)add_action('woocommerce_after_shop_loop_item','woocommerce_template_loop_add_to_cart',10);
    if($row['special'])add_filter('woocommerce_sale_flash','sermin_discount_badge',15,3);
    add_filter('wp_get_attachment_image_attributes','sermin_lazy_card',99);
    if($row['modern'])add_action('woocommerce_before_shop_loop_item_title','sermin_stock_label',11);
    wc_setup_loop(['name'=>'sermin','is_shortcode'=>true,'columns'=>$row['columns']['desktop'],'loop'=>0,'total'=>count($row['products'])]);
    $products=$row['products'];
    _prime_post_caches($products);
    echo '<div class="woocommerce columns-'.absint($row['columns']['desktop']).'"><ul id="'.esc_attr($track).'" class="products columns-'.absint($row['columns']['desktop']).'"'.($row['rail']?' tabindex="0"':'').'>';
    foreach($products as $id){
        $p=wc_get_product($id);
        if(!$p || !$p->is_visible() || $p->get_status()!=='publish' || post_password_required($id))continue;
        if($row['source']==='sale' && (!$p->is_on_sale() || $p->get_stock_status()!=='instock'))continue;
        $GLOBALS['post']=get_post($id);
        setup_postdata($GLOBALS['post']);
        $GLOBALS['product']=$p;
        wc_get_template_part('content','product');
    }
    echo '</ul></div>';
    $GLOBALS['post']=$saved_post;
    if($saved_post)setup_postdata($saved_post);
    $GLOBALS['product']=$saved_product;
    if($saved_loop===null)wc_reset_loop();else $GLOBALS['woocommerce_loop']=$saved_loop;
    remove_filter('wp_get_attachment_image_attributes','sermin_lazy_card',99);
    remove_action('woocommerce_before_shop_loop_item_title','sermin_stock_label',11);
    if($row['special'])remove_filter('woocommerce_sale_flash','sermin_discount_badge',15);
    if($quick)remove_action('woocommerce_after_shop_loop_item','woocommerce_template_loop_add_to_cart',10);
}
function sermin_product_section($row,$index){
    $id='sr-'.$index;
    $style=isset($row['bg'])?'background:'.$row['bg'].';':'';
    if($row['special'])foreach(['bg','text','card','badge'] as $key)$style.='--sale-'.$key.':'.sanitize_hex_color(sermin('sale_'.$key)).';';
    $classes='s-group sr-products'.($row['modern']?' sr-modern':'').($row['rail']?' sr-rail':'').($row['special']?' sr-sale':'').(isset($row['bg'])?' sr-custom':'');
    $title=$row['special'] && $row['title']===__('تخفیف‌ها','sermin')?__('تخفیفات ویژه','sermin'):$row['title'];
    ?>
    <section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($classes); ?>" style="<?php echo esc_attr($style); ?>"
        aria-label="<?php echo esc_attr($title?:__('محصولات','sermin')); ?>" data-interval="<?php echo empty($row['auto'])?0:absint($row['seconds']); ?>">
    <?php if(!empty($row['url']))echo '<a class="sr-all" href="'.esc_url($row['url']).'">'.esc_html__('مشاهده همه','sermin').' ←</a>';
    if($title)echo '<h2>'.esc_html($title).'</h2>';
    if(!empty($row['subtitle']))echo '<p>'.esc_html($row['subtitle']).'</p>';
    if($row['end']){
        $end=$row['end'];
        echo '<div class="sr-clock" data-end="'.absint($end).'" data-zone="'.esc_attr(wp_timezone_string()).'" data-done="'.esc_attr__('زمان پیشنهاد به پایان رسید','sermin').'">';
        echo esc_html__('پایان پیشنهاد','sermin').' <time datetime="'.esc_attr(gmdate('c',$end)).'">'.esc_html(wp_date('j F Y H:i',$end)).'</time> <b role="timer" dir="ltr"></b></div>';
    }
    sermin_cards($row,$id.'-items');
    if($row['rail'])sermin_rail_controls($id.'-items',!empty($row['auto']));
    echo '</section>';
}

add_filter('rank_math/frontend/description',function($description){
    if(!is_front_page() || trim((string)$description)!=='')return $description;
    return wp_strip_all_tags(implode(' • ',array_filter([sermin('headline'),sermin('foot')])));
});
add_filter('woocommerce_product_add_to_cart_text',function($label,$product){
    if(is_front_page() && !$product->is_in_stock())return __('مشاهده محصول','sermin').' • '.$product->get_name();
    return $label;
},15,2);
