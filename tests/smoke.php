<?php
// Run with wp eval-file tests/smoke.php on staging after activating the four packages.
defined('WP_CLI') && WP_CLI || exit;
$check=static function($pass,$name){
    if(!$pass) WP_CLI::error($name);
    WP_CLI::success($name);
};
$check(wp_get_theme()->get_template()==='sermin' && wp_get_theme('sermin')->get('Version')==='2.0.0','Theme');
$check(class_exists('WooCommerce') && get_woocommerce_currency()==='IRT','WooCommerce IRT');
$check(Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled(),'HPOS');
$check(function_exists('SerminFaraz\\mobile') && SerminFaraz\mobile('+۹۸۹۱۲۱۲۳۴۵۶۷')==='09121234567','Mobile normalization');
$check(function_exists('SerminFeed\\items'),'Comparison feed');
$check(function_exists('sermin_ir_jalali') && sermin_ir_jalali(new DateTimeImmutable('2026-03-21'))===[1405,1,1],'Nowruz');
$offer=sermin_schema_currency(['offers'=>['priceCurrency'=>'IRT','price'=>'790000']]);
$check($offer['offers']===['priceCurrency'=>'IRR','price'=>'7900000'] && sermin_schema_currency($offer)===$offer,'ISO currency');
$gateways=WC()->payment_gateways()->payment_gateways();
foreach(sermin_ir_plans() as $id=>$rule){
    $check(isset($gateways[$id]),'Registered gateway '.$id);
    $min=$rule['min']; $max=$rule['max'];
    $check(sermin_ir_allowed($id,$min) && (!$min || !sermin_ir_allowed($id,$min-1)),'Minimum '.$id);
    $check(!$max || (sermin_ir_allowed($id,$max) && !sermin_ir_allowed($id,$max+1)),'Maximum '.$id);
}
