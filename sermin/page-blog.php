<?php
/* Template Name: مجله سرمین */
get_header();
$custom=is_page();
if($custom && have_posts()){the_post();the_content();}
echo '<h1 class="s-title">'.esc_html(is_archive()?get_the_archive_title():sermin('journal')).'</h1><nav class="s-topics">';
sermin_links(['blog']);
foreach(get_categories(['number'=>12]) as $c) echo '<a href="'.esc_url(get_category_link($c)).'">'.esc_html($c->name).'</a>';
echo '</nav>';
$page=max(1,absint(get_query_var('paged')),absint(get_query_var('page')));
$q=$custom?new WP_Query(['post_type'=>'post','posts_per_page'=>10,'paged'=>$page,'ignore_sticky_posts'=>true]):$GLOBALS['wp_query'];
sermin_journal($q,$page===1);
echo '<nav class="s-pager">'.wp_kses_post((string)paginate_links(['current'=>$page,'total'=>$q->max_num_pages])).'</nav>';
get_footer();
