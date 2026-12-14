<?php
/**
 * Plugin Name: سرمین • عملیات فروشگاه ایران
 * Version: 2.0.0
 * Requires PHP: 8.3
 * Requires Plugins: woocommerce
 * Text Domain: sermin
 * License: GPL-3.0-or-later
 */
defined('ABSPATH') || exit;
add_action('before_woocommerce_init',static function(){
    if(class_exists(Automattic\WooCommerce\Utilities\FeaturesUtil::class)){
        Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables',__FILE__,true);
    }
});
require __DIR__.'/calendar.php';
add_action('plugins_loaded',static function(){
    if(!class_exists('WooCommerce')) return;
    foreach(['shipping','orders','manager','payments'] as $module) require __DIR__.'/'.$module.'.php';
},25);
