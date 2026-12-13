</main>
<footer class="s-foot footer-<?php echo esc_attr(sermin('foot_mode')); ?>">
<div class="s-shell">
<div class="foot-grid">
<div><a class="s-brand" href="<?php echo esc_url(home_url('/')); ?>">
<?php if(sermin('footer_logo')): ?><img src="<?php echo esc_url(sermin('footer_logo')); ?>" alt="<?php echo esc_attr(sermin('brand')); ?>"><?php else: echo esc_html(sermin('brand')); endif; ?></a>
<p><?php echo nl2br(esc_html(sermin('foot'))); ?></p></div>
<nav><strong><?php echo esc_html(sermin('links_title')); ?></strong>
<?php if(has_nav_menu('bottom')) wp_nav_menu(['theme_location'=>'bottom','depth'=>1,'container'=>false]); else {sermin_links(array_keys(sermin_pages())); echo '<a href="'.esc_url(sermin_shop()).'">'.esc_html(sermin('nav_shop')).'</a>';} ?></nav>
<div class="s-contacts"><strong><?php echo esc_html(sermin('contact_title')); ?></strong>
<?php sermin_contact(); ?></div>
<?php sermin_badge_enamad(); ?></div>
<small><?php echo esc_html(sermin('copyright')); ?></small>
</div></footer>
<?php sermin_dock(); wp_footer(); ?>
</body></html>
