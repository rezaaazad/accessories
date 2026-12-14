<?php
defined('ABSPATH') || exit;

function sermin_badge(){
    $n=WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    return '<span class="s-badge">'.($n?absint($n):'').'</span>';
}
add_filter('woocommerce_add_to_cart_fragments',function($f){
    $f['span.s-badge']=sermin_badge();
    return $f;
});
function sermin_heart(){
    global $product;
    if (!sermin('wish') || !$product) return;
    echo '<button type="button" class="s-heart" data-id="'.absint($product->get_id()).'" aria-label="'.esc_attr__('علاقه‌مندی','sermin').'" aria-pressed="false">';
    sermin_icon('heart');
    echo '</button>';
}
add_action('wp',function(){
    if(!class_exists('WooCommerce')) return;
    remove_action('woocommerce_sidebar','woocommerce_get_sidebar');
    remove_action('woocommerce_before_main_content','woocommerce_output_content_wrapper');
    remove_action('woocommerce_after_main_content','woocommerce_output_content_wrapper_end');
    remove_action('woocommerce_before_shop_loop','woocommerce_result_count',20);
    if(!sermin('quick')) remove_action('woocommerce_after_shop_loop_item','woocommerce_template_loop_add_to_cart',10);
    add_action('woocommerce_after_shop_loop_item','sermin_heart',8);
    add_action('woocommerce_single_product_summary','sermin_heart',6);
    if(is_shop() || is_product_taxonomy()){
        add_action('woocommerce_shop_loop_header','sermin_catalog',40);
        add_action('woocommerce_after_main_content',function(){ echo '</div></div>'; },5);
    }
});
add_filter('body_class',function($classes){
    $classes[]='s-gallery-'.sermin('gallery');
    return $classes;
});
add_filter('loop_shop_per_page',function(){return absint(sermin('per_page'));},30);
add_filter('loop_shop_columns',function(){return absint(sermin('cols'));});
add_filter('woocommerce_page_title',function($title){
    return is_shop() && !is_search() ? esc_html(sermin('shop_title')) : $title;
});
add_filter('woocommerce_product_single_add_to_cart_text',function($text,$p){
    return $p->is_type(['simple','variable','variation']) && sermin('buy') ? sermin('buy') : $text;
},10,2);
add_filter('woocommerce_product_upsells_products_heading',function(){return sermin('match');});
add_filter('woocommerce_product_tabs',function($tabs){
    global $product;
    $care=$product->get_meta('_sermin_care') ?: sermin('care');
    if($care) $tabs['sermin_care']=['title'=>esc_html(sermin('care_title')),'priority'=>25,'callback'=>function() use($care){echo wpautop(esc_html($care));}];
    return $tabs;
});
add_action('woocommerce_product_options_general_product_data',function(){
    woocommerce_wp_textarea_input(['id'=>'_sermin_care','label'=>__('نحوه نگهداری','sermin'),'description'=>__('برای استفاده از متن عمومی سرمین خالی بگذارید.','sermin')]);
});
add_action('woocommerce_admin_process_product_object',function($p){
    if(current_user_can('edit_post',$p->get_id()) && isset($_POST['_sermin_care'])) $p->update_meta_data('_sermin_care',sanitize_textarea_field(wp_unslash($_POST['_sermin_care'])));
});
function sermin_param($name){
    return isset($_GET[$name]) && is_string($_GET[$name]) ? sanitize_text_field(wp_unslash($_GET[$name])) : '';
}
add_action('woocommerce_product_query',function($query){
    $category=absint(sermin_param('scat'));
    if($category){
        $groups=$query->get('tax_query') ?: [];
        $groups[]=['taxonomy'=>'product_cat','field'=>'term_id','terms'=>[$category]];
        $query->set('tax_query',$groups);
    }
    if (sermin_param('available')!=='1') return;
    $tax=$query->get('tax_query') ?: [];
    $tax[]=['taxonomy'=>'product_visibility','field'=>'name','terms'=>['outofstock'],'operator'=>'NOT IN'];
    $query->set('tax_query',$tax);
});
function sermin_catalog(){
    $show=sermin('filters');
    echo '<div class="s-shop">';
    if(sermin('shop_cats')) sermin_categories();
    echo '<div class="s-catalog '.($show?'has-filters ':'').'filter-'.esc_attr(sermin('side')).'">';
    if ($show):
        $base=is_product_taxonomy()?get_term_link(get_queried_object()):sermin_shop();
        if (is_wp_error($base)) $base=sermin_shop();
        ?>
        <aside>
        <button class="s-mobile s-btn" aria-controls="s-filter" aria-expanded="false" id="s-toggle"><?php echo esc_html(sermin('filter')); ?></button>
        <form method="get" id="s-filter" action="<?php echo esc_url($base); ?>">
        <h3><?php echo esc_html(sermin('filter')); ?></h3>
        <?php echo wc_query_string_form_fields($base,[], '', true);
        foreach (['orderby','s','post_type'] as $name) {
            if(sermin_param($name)!=='') echo '<input type="hidden" name="'.$name.'" value="'.esc_attr(sermin_param($name)).'">';
        } ?>
        <label><?php esc_html_e('دسته‌بندی','sermin');
        wp_dropdown_categories(['taxonomy'=>'product_cat','name'=>'scat','selected'=>absint(sermin_param('scat')),'hierarchical'=>true,'hide_empty'=>true,'show_option_all'=>__('همه','sermin')]); ?></label>
        <fieldset><legend><?php echo esc_html(sermin('range')); ?> (<?php echo esc_html(get_woocommerce_currency_symbol()); ?>)</legend>
        <div class="s-row">
        <?php foreach(['min_price'=>__('از','sermin'),'max_price'=>__('تا','sermin')] as $k=>$label): ?>
        <input type="number" step="any" min="0" name="<?php echo $k; ?>" aria-label="<?php echo esc_attr($label); ?>" placeholder="<?php echo esc_attr($label); ?>" value="<?php echo esc_attr(sermin_param($k)); ?>">
        <?php endforeach; ?>
        </div></fieldset>
        <?php foreach (wc_get_attribute_taxonomies() as $a):
            $slug=$a->attribute_name;
            $terms=get_terms(['taxonomy'=>wc_attribute_taxonomy_name($slug),'hide_empty'=>true,'number'=>100]);
            if (!$terms || is_wp_error($terms)) continue;
            $key='filter_'.$slug; ?>
            <label><?php echo esc_html($a->attribute_label); ?>
            <select name="<?php echo esc_attr($key); ?>"><option value=""><?php esc_html_e('همه','sermin'); ?></option>
            <?php foreach ($terms as $t) printf('<option value="%s" %s>%s</option>',esc_attr(urldecode($t->slug)),selected(sermin_param($key),urldecode($t->slug),false),esc_html($t->name)); ?>
            </select></label>
        <?php endforeach; ?>
        <label><input type="checkbox" name="available" value="1" <?php checked(sermin_param('available'),'1'); ?>> <?php echo esc_html(sermin('stock')); ?></label>
        <button class="s-btn"><?php echo esc_html(sermin('apply')); ?></button> <a href="<?php echo esc_url($base); ?>"><?php echo esc_html(sermin('reset')); ?></a>
        </form></aside>
    <?php endif;
    echo '<div class="s-feed">';
}
add_action('woocommerce_before_add_to_cart_button',function(){
    if(sermin('gift')) echo '<label class="s-gift"><input type="checkbox" name="sermin_gift" value="1"> '.esc_html(sermin('gift_label')).'</label>';
});
add_filter('woocommerce_add_cart_item_data',function($data){
    if (sermin('gift') && isset($_POST['sermin_gift']) && $_POST['sermin_gift']==='1') $data['sermin_wrap']='yes';
    return $data;
});
add_filter('woocommerce_get_item_data',function($rows,$item){
    if(!empty($item['sermin_wrap'])) $rows[]=['key'=>sermin('gift_label'),'value'=>__('بله','sermin')];
    return $rows;
},10,2);
add_action('woocommerce_checkout_create_order_line_item',function($line,$key,$data){
    if(!empty($data['sermin_wrap'])) $line->add_meta_data(sermin('gift_label'),__('بله','sermin'),true);
},10,3);

// Swatches are a view of WooCommerce's native select, which owns availability.
add_action('pa_color_add_form_fields','sermin_color_picker');
add_action('pa_color_edit_form_fields','sermin_color_picker');
function sermin_color_picker($term){
    $edit=$term instanceof WP_Term;
    $value=$edit?get_term_meta($term->term_id,'_sermin_hex',true):'';
    echo $edit?'<tr class="form-field"><th>'.esc_html__('رنگ سرمین','sermin').'</th><td>':'<div class="form-field">';
    wp_nonce_field('sermin_swatch','sermin_swatch_nonce');
    echo '<label>'.esc_html__('کد رنگ (اختیاری) ','sermin').'<input name="sermin_hex" dir="ltr" placeholder="#D4AF77" value="'.esc_attr($value).'"></label>';
    echo $edit?'</td></tr>':'</div>';
}
add_action('created_pa_color','sermin_save_color');
add_action('edited_pa_color','sermin_save_color');
function sermin_save_color($id){
    if (!current_user_can('edit_term',$id) || !isset($_POST['sermin_hex'],$_POST['sermin_swatch_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sermin_swatch_nonce'])),'sermin_swatch')) return;
    $hex=sanitize_hex_color(wp_unslash($_POST['sermin_hex']));
    if ($hex) update_term_meta($id,'_sermin_hex',$hex);
    else delete_term_meta($id,'_sermin_hex');
}
add_filter('woocommerce_dropdown_variation_attribute_options_html',function($html,$args){
    if ($args['attribute']!=='pa_color' || !$args['product']) return $html;
    $colors=[];
    foreach(wc_get_product_terms($args['product']->get_id(),'pa_color') as $term){
        $hex=sanitize_hex_color(get_term_meta($term->term_id,'_sermin_hex',true));
        if($hex) $colors[$term->slug]=$hex;
    }
    return $colors ? $html.'<div class="s-swatches" data-colors="'.esc_attr(wp_json_encode($colors)).'"></div>':$html;
},10,2);
add_action('woocommerce_single_product_summary',function(){
    global $product;
    foreach ($product->get_attributes() as $a){
        if(!$a->get_visible() || $a->get_variation()) continue;
        $name=$a->get_name();
        echo '<div class="s-spec"><strong>'.esc_html(wc_attribute_label($name)).'</strong> '.esc_html($product->get_attribute($name)).'</div>';
    }
},22);
add_filter('woocommerce_product_related_products_heading',function(){return sermin('related');});
