</main>
<footer class="s-foot">
<div class="s-shell">
<div class="s-row"><strong class="s-brand"><?php echo esc_html(sermin('brand')); ?></strong>
<?php if(sermin('phone')) echo '<a dir="ltr" href="tel:'.esc_attr(preg_replace('/[^+0-9]/','',sermin('phone'))).'">'.esc_html(sermin('phone')).'</a>';
if(sermin('social')) echo '<a href="'.esc_url(sermin('social')).'">'.esc_html(sermin('social_title')).'</a>'; ?>
</div>
<p><?php echo nl2br(esc_html(sermin('foot'))); ?></p>
<?php wp_nav_menu(['theme_location'=>'bottom','fallback_cb'=>false,'depth'=>1]); ?>
<small><?php echo esc_html(sermin('copyright')); ?></small>
</div></footer>
<?php wp_footer(); ?>
</body></html>
