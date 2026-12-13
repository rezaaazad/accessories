<?php
get_header();
$sections=sermin_sections();
uksort($sections,static function($a,$b){return sermin($a.'_order')<=>sermin($b.'_order');});
foreach ($sections as $key=>$label):
    if (!sermin($key.'_show')) continue;
    if ($key==='banner'): ?>
<section class="s-hero <?php echo esc_attr('copy-'.sermin('align')); ?>">
<picture>
<?php if(sermin('portrait')): ?><source media="(max-width:760px)" srcset="<?php echo esc_url(sermin('portrait')); ?>"><?php endif; ?>
<img fetchpriority="high" src="<?php echo esc_url(sermin('hero')?:sermin_asset('hero.webp')); ?>" alt="">
</picture>
<div><h1><?php echo esc_html(sermin('headline')); ?></h1>
<?php if(sermin('intro')) echo '<p>'.nl2br(esc_html(sermin('intro'))).'</p>'; ?>
<?php if(sermin('cta')): ?><a class="s-btn" href="<?php echo esc_url(sermin('target')?:sermin_shop()); ?>"><?php echo esc_html(sermin('cta')); ?></a><?php endif; ?>
</div></section>
<?php elseif ($key==='page'):
    if (is_page() && have_posts()): the_post(); the_content(); endif;
else:
    $title=sermin($key.'_title');
    if ($key==='promo' && !sermin('promo_img')) continue;
    if ($key==='cats') { if ($title) echo '<h2>'.esc_html($title).'</h2>'; sermin_categories(); continue; }
    if ($key==='promo') {
        echo '<a class="s-promo" href="'.esc_url(sermin('promo_url')?:sermin_shop()).'"><img loading="lazy" src="'.esc_url(sermin('promo_img')).'" alt="'.esc_attr($title).'"></a>';
        continue;
    }
    if (!class_exists('WooCommerce')) continue;
    $params=['latest'=>'orderby="date"','popular'=>'best_selling="true"','sale'=>'on_sale="true"','featured'=>'visibility="featured"'];
    $products=do_shortcode('[products limit="'.absint(sermin('count')).'" columns="'.absint(sermin('cols')).'" '.$params[$key].']');
    if (strpos($products,'<li')!==false) {
        echo '<section class="s-group">';
        if ($title) echo '<h2>'.esc_html($title).'</h2>';
        echo $products.'</section>';
    }
endif; endforeach;
if(sermin("blog_home")){echo "<h2>".esc_html(sermin("journal"))."</h2>"; sermin_journal(new WP_Query(["posts_per_page"=>3,"ignore_sticky_posts"=>true,"no_found_rows"=>true]),false);}
get_footer();
