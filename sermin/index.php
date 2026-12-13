<?php
get_header();
if (is_archive()) the_archive_title('<h1>','</h1>');
if (is_search()) echo '<h1>جستجو برای '.esc_html(get_search_query()).'</h1>';
if (have_posts()):
    while (have_posts()): the_post(); ?>
    <article <?php post_class(); ?>>
        <?php if (is_singular()):
            the_title('<h1>','</h1>');
            the_content();
            wp_link_pages();
            if(comments_open() || get_comments_number()) comments_template();
        else:
            the_title('<h2><a href="'.esc_url(get_permalink()).'">','</a></h2>');
            the_excerpt();
        endif; ?>
    </article>
    <?php endwhile;
    the_posts_pagination();
else: ?>
    <h1>چیزی پیدا نشد</h1>
    <a class="s-btn" href="<?php echo esc_url(sermin_shop()); ?>">بازگشت به فروشگاه</a>
<?php endif; get_footer();
