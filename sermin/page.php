<?php
get_header();
while(have_posts()): the_post();
if(function_exists('is_checkout') && is_checkout() && !is_order_received_page() && !is_checkout_pay_page()): ?>
<header class="s-title">
<h1><?php echo esc_html(sermin('pay_heading')); ?></h1>
<div class="s-steps"><a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php esc_html_e('۱  سبد خرید','sermin'); ?></a><strong><?php esc_html_e('۲  اطلاعات و پرداخت','sermin'); ?></strong><span><?php esc_html_e('۳  نتیجه سفارش','sermin'); ?></span></div>
<?php if(sermin('pay_note')) echo '<p>'.nl2br(esc_html(sermin('pay_note'))).'</p>'; ?>
</header>
<?php elseif(!function_exists('is_account_page') || !is_account_page() || !is_user_logged_in()):
    the_title('<h1 class="s-title">','</h1>');
endif;
the_content();wp_link_pages();
endwhile;get_footer();
