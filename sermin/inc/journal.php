<?php
defined('ABSPATH') || exit;
function sermin_journal($query,$lead=true){
    if(!$query->have_posts()){
        echo '<p>'.esc_html__('هنوز نوشته‌ای در این بخش منتشر نشده است.','sermin').'</p>';
        return;
    }
    echo '<div class="s-posts '.($lead && sermin('lead')?'has-lead':'').'">';
    while($query->have_posts()){
        $query->the_post(); ?>
        <article>
        <a href="<?php the_permalink(); ?>">
        <?php if(has_post_thumbnail()) the_post_thumbnail('large'); else echo '<img loading="lazy" src="'.esc_url(sermin_asset('cat'.(get_the_ID()%4+1).'.webp')).'" alt="">'; ?>
        <div><small><?php $cats=get_the_category(); echo esc_html($cats[0]->name??''); ?> • <?php echo esc_html(get_the_date()); ?></small>
        <?php the_title('<h2>','</h2>'); ?>
        <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()),24)); ?></p>
        <strong><?php esc_html_e('مطالعه مطلب ←','sermin'); ?></strong></div></a></article>
    <?php }
    echo '</div>';
    wp_reset_postdata();
}
