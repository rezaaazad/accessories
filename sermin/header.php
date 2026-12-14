<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('sermin'); ?>>
<?php wp_body_open(); ?>
<a class="s-skip" href="#content"><?php esc_html_e('رفتن به محتوا','sermin'); ?></a>
<?php if (sermin('notice')): ?>
<div class="s-bar"><?php if (sermin('notice_url')): ?><a href="<?php echo esc_url(sermin('notice_url')); ?>"><?php endif; echo esc_html(sermin('notice')); if (sermin('notice_url')) echo '</a>'; ?></div>
<?php endif; ?>
<header class="s-head head-<?php echo esc_attr(sermin('header_mode')); ?> <?php if(sermin('sticky')) echo 's-sticky'; ?>">
<div class="s-shell s-top">
<button class="s-mobile" data-open="s-nav" aria-label="<?php esc_attr_e('منو','sermin'); ?>"><?php sermin_icon('menu'); ?></button>
<?php sermin_search(); ?>
<a class="s-brand" href="<?php echo esc_url(home_url('/')); ?>">
<?php if(sermin('logo')): ?><img src="<?php echo esc_url(sermin('logo')); ?>" alt="<?php echo esc_attr(sermin('brand')); ?>"><?php else: echo esc_html(sermin('brand')); endif; ?>
</a>
<div class="s-tools">
<?php if(class_exists('WooCommerce')): ?>
<a class="s-desktop" aria-label="<?php esc_attr_e('حساب من','sermin'); ?>" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php sermin_icon('user'); ?></a>
<?php if(sermin('wish')): ?><button class="s-desktop" aria-label="<?php echo esc_attr(sermin('wishlist')); ?>" data-open="s-saved"><?php sermin_icon('heart'); ?></button><?php endif; ?>
<a href="<?php echo esc_url(wc_get_cart_url()); ?>" data-open="s-cart" aria-label="<?php echo esc_attr(sermin('cart')); ?>"><?php sermin_icon('bag'); echo sermin_badge(); ?></a>
<?php endif; ?>
</div></div>
<nav class="s-main" aria-label="<?php esc_attr_e('منوی اصلی','sermin'); ?>"><?php sermin_menu(); ?></nav>
</header>
<?php sermin_drawer('s-nav',__('منو','sermin')); sermin_search(); ?>
<?php sermin_mobile_menu(); ?>
<?php if(class_exists('WooCommerce')): ?>
<a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php echo esc_html(sermin('account')); ?></a>
<?php if(sermin('wish')): ?><button data-open="s-saved"><?php echo esc_html(sermin('wishlist')); ?></button><?php endif; endif; ?>
</dialog>
<?php if(class_exists('WooCommerce')):
sermin_drawer('s-cart',sermin('cart')); ?>
<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div></dialog>
<?php if(sermin('wish')) { sermin_drawer('s-saved',sermin('wishlist')); echo '<div aria-live="polite" id="s-list"></div></dialog>'; } endif; ?>
<main class="s-shell" id="content">
