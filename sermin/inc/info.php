<?php
defined('ABSPATH') || exit;
get_header();
while(have_posts()): the_post();
$pic=get_the_post_thumbnail_url(null,'large')?:sermin($kind.'_img');
?>
<section class="s-info">
<?php if($pic): ?><img src="<?php echo esc_url($pic); ?>" alt=""><?php endif; ?>
<div>
<small><?php echo esc_html(sermin('brand')); ?></small>
<?php the_title('<h1>','</h1>'); the_content();
if($kind==='contact'){
    echo '<div class="s-contacts">'; sermin_contact(); echo '</div>';
}
if($kind==='faq'){
    foreach(explode("\n",sermin('faq')) as $row){
        $parts=explode('|',$row,2);
        if(count($parts)===2) echo '<details><summary>'.esc_html($parts[0]).'</summary><p>'.esc_html($parts[1]).'</p></details>';
    }
}
if($kind==='about') echo '<a class="s-btn" href="'.esc_url(sermin_shop()).'">'.esc_html(sermin('cta')).'</a>';
?>
</div></section>
<?php endwhile; get_footer();
