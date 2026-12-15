<?php
$plan=sermin_home_plan();
add_action('wp_enqueue_scripts',static function()use($plan){sermin_collection_assets($plan);},120);
get_header();
foreach($plan as $index=>$row):
    $key=$row['source'];
    if(isset($row['products'])): sermin_product_section($row,$index);
    elseif($key==='banner'): sermin_banner($row);
    elseif($key==='page'):
    if (is_page() && have_posts()): the_post(); the_content(); endif;
else:
    $title=sermin($key.'_title');
    if ($key==='promo' && !sermin('promo_img')) continue;
    if ($key==='cats') { if ($title) echo '<h2>'.esc_html($title).'</h2>'; sermin_categories(); continue; }
    if ($key==='promo') {
        echo '<a class="s-promo" href="'.esc_url(sermin('promo_url')?:sermin_shop()).'"><img loading="lazy" src="'.esc_url(sermin('promo_img')).'" alt="'.esc_attr($title).'"></a>';
        continue;
    }
endif; endforeach;
if(sermin("blog_home")){echo "<h2>".esc_html(sermin("journal"))."</h2>"; sermin_journal(new WP_Query(["posts_per_page"=>3,"ignore_sticky_posts"=>true,"no_found_rows"=>true]),false);}
get_footer();
