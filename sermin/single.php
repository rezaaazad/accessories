<?php get_header(); while(have_posts()): the_post(); ?>
<article class="s-article">
<div class="s-title"><small><?php the_category(' • '); ?> • <?php echo esc_html(get_the_date()); ?></small>
<?php the_title('<h1>','</h1>'); ?></div>
<?php the_post_thumbnail('large'); the_content(); wp_link_pages(); the_tags('<p>',' • ','</p>'); ?>
<?php if(comments_open() || get_comments_number()) comments_template(); ?>
</article>
<?php
$q=new WP_Query(['category__in'=>wp_get_post_categories(get_the_ID()),'post__not_in'=>[get_the_ID()],'posts_per_page'=>3,'ignore_sticky_posts'=>true,'no_found_rows'=>true]);
if($q->have_posts()){ echo '<h2>'.esc_html__('بیشتر بخوانید','sermin').'</h2>'; sermin_journal($q,false); }
endwhile; get_footer();
