<?php
defined('ABSPATH') || exit;
add_action('woocommerce_shipping_init',function(){
    if(class_exists('Sermin_IR_Delivery')) return;
    class Sermin_IR_Delivery extends WC_Shipping_Method {
        public function __construct($instance_id=0){
            $this->id='sermin_delivery';
            $this->instance_id=absint($instance_id);
            $this->method_title=__('ارسال سرمین','sermin');
            $this->supports=['shipping-zones','instance-settings','instance-settings-modal'];
            $this->instance_form_fields=[
                'title'=>['title'=>__('عنوان روش','sermin'),'default'=>'','type'=>'text'],
                'service'=>['type'=>'select','title'=>__('روش','sermin'),'options'=>self::names(),'default'=>'post'],
                'cost'=>['type'=>'price','title'=>__('هزینه به واحد فروشگاه','sermin'),'default'=>'','description'=>__('خالی یعنی غیرفعال','sermin')],
                'free'=>['type'=>'price','title'=>__('حداقل خرید برای ارسال رایگان پس از تخفیف، صفر برای لغو','sermin'),'default'=>'0'],
                'province'=>['type'=>'select','title'=>__('استان پیک','sermin'),'options'=>[''=>'—']+WC()->countries->get_states('IR')],
                'cities'=>['type'=>'text','title'=>__('شهرهای پیک با ویرگول','sermin')],
            ];
            $this->title=$this->get_option('title') ?: (self::names()[$this->get_option('service')]??'');
            add_action('woocommerce_update_options_shipping_'.$this->id,[$this,'process_admin_options']);
        }
        private static function names(){
            return ['post'=>__('پست پیشتاز','sermin'),'tipax'=>__('تیپاکس','sermin'),'local'=>__('پیک شهری','sermin')];
        }
        public function calculate_shipping($package=[]){
            $dest=$package['destination'];
            if(($dest['country']??'')!=='IR'||!is_numeric($this->get_option('cost'))) return;
            if($this->get_option('service')==='local'){
                $cities=array_map('trim',preg_split('/[,،]/u',$this->get_option('cities')));
                if(!$this->get_option('province') || $dest['state']!==$this->get_option('province') || empty($dest['city']) || !in_array(trim($dest['city']),$cities,true)) return;
            }
            $min=(float)$this->get_option('free');
            $cost=$min>0 && $package['contents_cost']>=$min ? 0 : max(0,(float)$this->get_option('cost'));
            $this->add_rate(['id'=>$this->get_rate_id(),'label'=>$this->title,'cost'=>$cost,'package'=>$package]);
        }
    }
});
add_filter('woocommerce_shipping_methods',function($methods){
    $methods['sermin_delivery']='Sermin_IR_Delivery';
    return $methods;
});
add_action('wp_enqueue_scripts',function(){
    if(defined('PWS_VERSION') || (!is_checkout() && !is_account_page() && !is_cart())) return;
    wp_enqueue_script('sermin-city',plugins_url('cities.js',__FILE__),[],'2.0.0',true);
    wp_localize_script('sermin-city','serminCities',json_decode(file_get_contents(__DIR__.'/cities.json'),true));
});
