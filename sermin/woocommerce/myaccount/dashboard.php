<?php
defined('ABSPATH') || exit;
$uid=get_current_user_id();
$orders=wc_get_orders(['customer_id'=>$uid,'limit'=>3,'orderby'=>'date','order'=>'DESC','type'=>'shop_order']);
?>
<div class="s-cards">
<?php foreach(['orders'=>['bag','سفارش‌های من'],'edit-address'=>['home','نشانی‌ها'],'edit-account'=>['user','مشخصات من']] as $endpoint=>[$icon,$label]): ?>
<a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"><?php sermin_icon($icon); echo esc_html($label); ?></a>
<?php endforeach; ?>
</div>
<div class="s-row"><h2>آخرین سفارش‌ها</h2><a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">مشاهده همه ←</a></div>
<?php if(!$orders): ?>
<p>سفارشی ثبت نکردید. از تازه‌های سرمین شروع کنید.</p>
<a class="s-btn" href="<?php echo esc_url(sermin_shop()); ?>">دیدن فروشگاه</a>
<?php endif; foreach($orders as $order): ?>
<a class="s-order" href="<?php echo esc_url($order->get_view_order_url()); ?>">
<strong>سفارش <?php echo esc_html($order->get_order_number()); ?></strong>
<time><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></time>
<span><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></span>
<b><?php echo wp_kses_post($order->get_formatted_order_total()); ?></b></a>
<?php endforeach;
do_action('woocommerce_account_dashboard');
