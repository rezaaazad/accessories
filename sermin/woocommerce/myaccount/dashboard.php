<?php
defined('ABSPATH') || exit;
$uid=get_current_user_id();
$orders=wc_get_orders(['customer_id'=>$uid,'limit'=>3,'orderby'=>'date','order'=>'DESC','type'=>'shop_order']);
?>
<div class="s-cards">
<?php foreach(['orders'=>['bag',__('سفارش‌های من','sermin')],'edit-address'=>['home',__('نشانی‌ها','sermin')],'edit-account'=>['user',__('مشخصات من','sermin')]] as $endpoint=>[$icon,$label]): ?>
<a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"><?php sermin_icon($icon); echo esc_html($label); ?></a>
<?php endforeach; ?>
</div>
<div class="s-row"><h2><?php esc_html_e('آخرین سفارش‌ها','sermin'); ?></h2><a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><?php esc_html_e('مشاهده همه ←','sermin'); ?></a></div>
<?php if(!$orders): ?>
<p><?php esc_html_e('سفارشی ثبت نکردید. از تازه‌های سرمین شروع کنید.','sermin'); ?></p>
<a class="s-btn" href="<?php echo esc_url(sermin_shop()); ?>"><?php esc_html_e('دیدن فروشگاه','sermin'); ?></a>
<?php endif; foreach($orders as $order): ?>
<a class="s-order" href="<?php echo esc_url($order->get_view_order_url()); ?>">
<strong><?php esc_html_e('سفارش','sermin'); ?> <?php echo esc_html($order->get_order_number()); ?></strong>
<time><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></time>
<span><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></span>
<b><?php echo wp_kses_post($order->get_formatted_order_total()); ?></b></a>
<?php endforeach;
do_action('woocommerce_account_dashboard');
