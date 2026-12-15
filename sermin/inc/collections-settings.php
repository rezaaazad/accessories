<?php
defined('ABSPATH') || exit;

function sermin_collection_fields(&$fields){
    $labels=sermin_sections();
    foreach(['latest','featured','sale','popular'] as $name){
        $section=&$fields[sprintf(__('محصولات خانه • %s','sermin'),$labels[$name])];
        $section[$name.'_layout']=[__('نمایش','sermin'),'grid',['grid'=>__('گرید','sermin'),'carousel'=>__('کاروسل','sermin')]];
        foreach(['desktop'=>__('دسکتاپ','sermin'),'tablet'=>__('تبلت','sermin'),'mobile'=>__('موبایل','sermin')] as $device=>$title){
            foreach(['count'=>__('تعداد محصول','sermin'),'cols'=>__('ستون یا آیتم نمایان','sermin')] as $kind=>$label){
                $section[$name.'_'.$device.'_'.$kind]=[$title.' • '.$label,'auto',['auto'=>__('ارث از تنظیمات عمومی','sermin')]+array_combine(range(1,$kind==='count'?48:8),range(1,$kind==='count'?48:8))];
            }
        }
        unset($section);
    }
    $section=&$fields[__('تخفیفات ویژه','sermin')];
    $section['sale_design']=[__('سبک','sermin'),'auto',['auto'=>__('خودکار','sermin'),'classic'=>__('کلاسیک','sermin'),'special'=>__('ویژه','sermin')]];
    $section['sale_bg']=[__('زمینه','sermin'),'#590d22','color'];
    $section['sale_text']=[__('عنوان و متن','sermin'),'#fbf8f5','color'];
    $section['sale_card']=[__('کارت محصول','sermin'),'#ffffff','color'];
    $section['sale_badge']=[__('زمینه درصد','sermin'),'#590515','color'];
    $section['sale_until']=[__('پایان به وقت سایت، میلادی YYYY-MM-DD HH:MM • خالی برای حذف','sermin'),''];
    unset($section);
    for($i=2;$i<=5;$i++){
        $key='slide'.$i.'_';
        $fields[sprintf(__('اسلاید %d • تصویر دسکتاپ برای فعال‌سازی','sermin'),$i)]=[
            $key.'hero'=>[__('عکس دسکتاپ','sermin'),'','image'],
            $key.'portrait'=>[__('عکس موبایل','sermin'),'','image'],
            $key.'headline'=>[__('عنوان','sermin'),''],
            $key.'intro'=>[__('متن','sermin'),'','textarea'],
            $key.'cta'=>[__('دکمه','sermin'),''],
            $key.'target'=>[__('لینک','sermin'),'','url'],
        ];
    }
}

add_action('after_switch_theme',function(){
    foreach(array_keys(get_theme_mods()) as $key){
        if(str_starts_with((string)$key,'sermin_'))return;
    }
    set_theme_mod('sermin_new_home',true);
});

// Mark only new activations of the sale section. Never rewrite existing theme settings.
add_filter('pre_update_option_theme_mods_sermin',function($mods,$old){
    if(is_array($mods) && !empty($mods['sermin_sale_show']) && empty($old['sermin_sale_show'])) $mods['sermin_sale_new']=true;
    return $mods;
},10,2);

function sermin_deadline($value){
    if(!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/D',$value))return 0;
    $date=DateTimeImmutable::createFromFormat('!Y-m-d H:i',$value,wp_timezone());
    return $date && $date->format('Y-m-d H:i')===$value?$date->getTimestamp():0;
}
function sermin_rail_sources(){
    return ['category'=>__('دسته','sermin'),'tag'=>__('برچسب','sermin'),'sale'=>__('تخفیف‌دار','sermin'),
        'popular'=>__('پرفروش','sermin'),'latest'=>__('تازه‌ها','sermin'),'featured'=>__('منتخب','sermin'),'manual'=>__('شناسه دستی','sermin')];
}
function sermin_rail_sorts(){
    return ['default'=>__('مطابق منبع','sermin'),'new'=>__('جدیدترین','sermin'),'old'=>__('قدیمی‌ترین','sermin'),
        'asc'=>__('ارزان‌ترین','sermin'),'desc'=>__('گران‌ترین','sermin'),'sales'=>__('بیشترین فروش','sermin'),'title'=>__('نام','sermin')];
}
function sermin_clean_rails($raw){
    $rows=is_string($raw)?json_decode($raw,true,8):null;
    if(!is_array($rows) || !array_is_list($rows))return '[]';
    $clean=[];
    foreach($rows as $row){
        if(!is_array($row))continue;
        $get=static fn($k,$d='')=>isset($row[$k]) && is_scalar($row[$k])?trim((string)$row[$k]):$d;
        $int=static fn($k,$d,$max,$min=1)=>max($min,min($max,(int)$get($k,$d)));
        $numbers=strtr($get('ids'),array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')));
        $ids=preg_split('/[\s،,]+/u',$numbers,-1,PREG_SPLIT_NO_EMPTY);
        $ids=array_filter($ids,static fn($id)=>ctype_digit($id) && (int)$id>0);
        $clean[]=[
            'title'=>sanitize_text_field($get('title')),'subtitle'=>sanitize_text_field($get('subtitle')),
            'source'=>isset(sermin_rail_sources()[$get('source')])?$get('source'):'latest',
            'term'=>$int('term',0,PHP_INT_MAX,0),'ids'=>implode(',',array_slice(wp_parse_id_list($ids),0,48)),
            'count'=>$int('count',8,48),'sort'=>isset(sermin_rail_sorts()[$get('sort')])?$get('sort'):'default',
            'url'=>esc_url_raw($get('url'),['https','http']),'order'=>$int('order',35,99999,0),
            'bg'=>sanitize_hex_color($get('bg'))?:'#fbf8f5',
            'auto'=>in_array($get('auto'),['1','true'],true),'seconds'=>$int('seconds',5,60,2),
        ];
    }
    return wp_json_encode($clean,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}
add_action('customize_register',function($c){
    $c->get_setting('sermin_sale_until')->validate_callback=static function($valid,$value){
        if($value!=='' && !sermin_deadline($value))$valid->add('date',__('تاریخ و ساعت میلادی معتبر وارد کنید.','sermin'));
        return $valid;
    };
    $id='sermin_carousels';
    $c->add_section($id,['panel'=>'sermin','title'=>__('کاروسل‌های سفارشی','sermin')]);
    $c->add_setting($id,['default'=>'[]','sanitize_callback'=>'sermin_clean_rails']);
    $c->add_control(new class($c,$id,['section'=>$id]) extends WP_Customize_Control {
        public function render_content(){
            echo '<div class="sr-editor"><p>'.esc_html__('ترتیب عددی بین همه بخش‌ها اعمال می‌شود. فلش‌ها جای دو کاروسل را عوض می‌کنند.','sermin').'</p><div class="sr-list"></div><button type="button" class="button button-primary sr-add">'.esc_html__('افزودن کاروسل','sermin').'</button></div>';
        }
    });
},20);
add_action('customize_controls_enqueue_scripts',function(){
    wp_enqueue_script('sermin-editor',sermin_asset('editor.js'),['customize-controls'],'2.1.0',true);
    $terms=[];
    foreach(['category'=>'product_cat','tag'=>'product_tag'] as $key=>$taxonomy){
        $options=taxonomy_exists($taxonomy)?get_terms(['taxonomy'=>$taxonomy,'hide_empty'=>false,'fields'=>'id=>name']):[];
        $terms[$key]=[0=>__('انتخاب کنید','sermin')]+(is_array($options)?$options:[]);
    }
    wp_localize_script('sermin-editor','serminEditor',[
        'terms'=>$terms,'sources'=>sermin_rail_sources(),'sorts'=>sermin_rail_sorts(),
        'labels'=>['title'=>__('عنوان','sermin'),'subtitle'=>__('زیرعنوان','sermin'),'source'=>__('منبع','sermin'),
        'term'=>__('دسته یا برچسب','sermin'),'ids'=>__('شناسه محصولات با ویرگول','sermin'),'count'=>__('تعداد','sermin'),
        'sort'=>__('چینش','sermin'),'url'=>__('لینک مشاهده همه','sermin'),'order'=>__('ترتیب صفحه','sermin'),
        'bg'=>__('پس‌زمینه','sermin'),'auto'=>__('پخش خودکار','sermin'),'seconds'=>__('فاصله به ثانیه','sermin')],
        'up'=>__('بالا','sermin'),'down'=>__('پایین','sermin'),'remove'=>__('حذف','sermin'),'name'=>__('کاروسل','sermin')
    ]);
});
