<?php
defined('ABSPATH') || exit;

// One schema drives the Customizer, validation and storefront defaults.
function sermin_fields() {
    static $fields;
    if (isset($fields)) return $fields;
    $fields = [
        __('رنگ و اندازه','sermin') => [
            'wine'=>[__('رنگ تیتر و آیکن','sermin'),'#590d22','color'],
            'button'=>[__('زمینه دکمه','sermin'),'#590515','color'],
            'contrast'=>[__('متن دکمه','sermin'),'#ffffff','color'],
            'paper'=>[__('پس‌زمینه سایت','sermin'),'#fbf8f5','color'],
            'ink'=>[__('متن اصلی','sermin'),'#231a19','color'],
            'line'=>[__('خطوط جداکننده','sermin'),'#ded4ce','color'],
            'width'=>[__('عرض محتوا','sermin'),1440,[1120=>1120,1280=>1280,1440=>1440,1600=>1600]],
            'size'=>[__('اندازه متن','sermin'),16,[14=>14,16=>16,18=>18]],
            'radius'=>[__('گردی گوشه‌ها','sermin'),0,[0=>0,6=>6,12=>12,20=>20]],
            'gap'=>[__('فاصله کارت‌ها','sermin'),16,[8=>8,12=>12,16=>16,24=>24]],
        ],
        __('سربرگ و پایین صفحه','sermin') => [
            'brand'=>[__('نام فروشگاه','sermin'),'SERMIN'],
            'logo'=>[__('لوگوی تصویری','sermin'),'','image'],
            'notice'=>[__('پیام بالای صفحه (خالی برای حذف)','sermin'),''],
            'notice_url'=>[__('پیوند پیام','sermin'),'','url'],
            'bar'=>[__('رنگ نوار پیام','sermin'),'#570514','color'],
            'sticky'=>[__('سربرگ چسبان','sermin'),false,'checkbox'],
            'search'=>[__('متن جستجو','sermin'),__('جستجو…','sermin')],
            'foot'=>[__('توضیح پایین صفحه','sermin'),__('اکسسوری، استیل و بدلیجات سرمین','sermin'),'textarea'],
            'phone'=>[__('شماره تماس','sermin'),''],
            'social'=>[__('پیوند اینستاگرام','sermin'),'','url'],
            'copyright'=>[__('متن حقوق سایت','sermin'),__('تمامی حقوق برای سرمین محفوظ است.','sermin')],
            'footer_bg'=>[__('رنگ پاورقی','sermin'),'#f3ece5','color'],
        ],
        __('منو و سربرگ','sermin') => [
            'header_bg'=>[__('رنگ سربرگ','sermin'),'#fbf8f5','color'],
            'header_mode'=>[__('چیدمان سربرگ','sermin'),'classic',['classic'=>__('لوگو وسط','sermin'),'compact'=>__('لوگو راست و منو در یک ردیف','sermin')]],
            'bar_enabled'=>[__('نوار پایین موبایل','sermin'),true,'checkbox'],
            'nav_bg'=>[__('رنگ نوار پایین','sermin'),'#fffdfb','color'],
            'nav_home'=>[__('صفحه نخست','sermin'),__('خانه','sermin')],
            'nav_shop'=>[__('فروشگاه','sermin'),__('فروشگاه','sermin')],
            'nav_categories'=>[__('عنوان دسته‌ها','sermin'),__('دسته‌بندی‌ها','sermin')],
            'nav_menu'=>[__('عنوان منوی اصلی','sermin'),__('منوی اصلی','sermin')],
            'nav_cart'=>[__('عنوان سبد','sermin'),__('سبد خرید','sermin')],
            'nav_user'=>[__('عنوان حساب','sermin'),__('حساب من','sermin')],
            'auto_cart'=>[__('باز شدن خودکار سبد پس از خرید','sermin'),true,'checkbox'],
            'cart_mode'=>[__('سبد خرید','sermin'),'popup',['popup'=>__('پنجره وسط','sermin'),'side'=>__('کشویی','sermin')]],
        ],
        __('ارتباط، پاورقی و اعتماد','sermin') => [
            'foot_mode'=>[__('چیدمان پاورقی','sermin'),'columns',['columns'=>__('ستونی','sermin'),'center'=>__('وسط‌چین','sermin')]],
            'footer_logo'=>[__('لوگوی پایین صفحه','sermin'),'','image'],
            'badge'=>[__('تصویر نماد اعتماد','sermin'),'','image'],
            'badge_url'=>[__('نشانی تأیید نماد در trustseal.enamad.ir','sermin'),'','url'],
            'badge_src'=>[__('آدرس رسمی تصویر نماد از کد اینماد','sermin'),'','url'],
            'badge_ref'=>[__('مقدار referrer در کد نماد','sermin'),''],
            'mail'=>[__('ایمیل پشتیبانی','sermin'),''],
            'address'=>[__('نشانی','sermin'),'', 'textarea'],
            'hours'=>[__('ساعت پاسخگویی','sermin'),''],
            'faq'=>[__('سؤال و جواب، هر خط سؤال | پاسخ','sermin'),'','textarea'],
            'about_img'=>[__('تصویر درباره ما','sermin'),'','image'],
            'contact_img'=>[__('تصویر تماس با ما','sermin'),'','image'],
            'links_title'=>[__('عنوان لینک‌ها','sermin'),__('همراه سرمین','sermin')],
            'contact_title'=>[__('عنوان اطلاعات تماس','sermin'),__('راه‌های ارتباطی','sermin')],
        ],
        __('مجله و پنل مشتری','sermin') => [
            'journal'=>[__('نام بلاگ','sermin'),__('مجله سرمین','sermin')],
            'blog_cols'=>[__('ستون‌های بلاگ','sermin'),3,[2=>2,3=>3,4=>4]],
            'lead'=>[__('نمایش ویژه اولین نوشته','sermin'),true,'checkbox'],
            'blog_home'=>[__('مطالب مجله در انتهای صفحه نخست','sermin'),false,'checkbox'],
            'greet'=>[__('خوشامدگویی','sermin'),__('به سرمین خوش اومدی','sermin')],
            'pay_heading'=>[__('عنوان تسویه','sermin'),__('تکمیل خرید','sermin')],
            'pay_note'=>[__('توضیحات پرداخت','sermin'),'','textarea'],
            'account_image'=>[__('عکس پس‌زمینه پنل مشتری','sermin'),'','image'],
        ],
        __('بنر اصلی','sermin') => [
            'hero'=>[__('تصویر دسکتاپ','sermin'),'','image'],
            'portrait'=>[__('تصویر مستقل موبایل','sermin'),'','image'],
            'headline'=>[__('تیتر','sermin'),__('درخشش روزمره','sermin')],
            'intro'=>[__('زیرتیتر','sermin'),'','textarea'],
            'cta'=>[__('متن دکمه','sermin'),__('مشاهده کالکشن','sermin')],
            'target'=>[__('لینک دکمه (پیش‌فرض فروشگاه)','sermin'),'','url'],
            'hero_color'=>[__('رنگ تیتر بنر','sermin'),'#590515','color'],
            'align'=>[__('جای متن در دسکتاپ','sermin'),'right',['right'=>__('راست','sermin'),'left'=>__('چپ','sermin'),'center'=>__('وسط','sermin')]],
            'ratio'=>[__('ارتفاع بنر دسکتاپ','sermin'),'2.65',['3.2'=>__('کوتاه','sermin'),'2.65'=>__('معمولی','sermin'),'2.1'=>__('بلند','sermin')]],
            'focus'=>[__('مرکز برش تصویر موبایل','sermin'),20,[0=>__('چپ','sermin'),20=>__('کمی چپ','sermin'),50=>__('وسط','sermin'),80=>__('کمی راست','sermin'),100=>__('راست','sermin')]],
        ],
        __('چیدمان خانه','sermin') => [
            'count'=>[__('تعداد کالا در هر بخش','sermin'),8,[4=>4,6=>6,8=>8,12=>12,16=>16]],
            'promo_img'=>[__('عکس بنر دوم','sermin'),'','image'],
            'promo_url'=>[__('پیوند بنر دوم','sermin'),'','url'],
        ],
        __('نوشته‌های فروشگاه','sermin') => [
            'account'=>[__('حساب مشتری','sermin'),__('حساب کاربری','sermin')],
            'wishlist'=>[__('فهرست ذخیره','sermin'),__('علاقه‌مندی‌ها','sermin')],
            'cart'=>[__('عنوان سبد','sermin'),__('سبد خرید','sermin')],
            'filter'=>[__('عنوان فیلتر','sermin'),__('فیلترها','sermin')],
            'range'=>[__('عنوان قیمت','sermin'),__('محدوده قیمت','sermin')],
            'stock'=>[__('گزینه موجودی','sermin'),__('فقط کالاهای موجود','sermin')],
            'apply'=>[__('دکمه فیلتر','sermin'),__('اعمال فیلتر','sermin')],
            'reset'=>[__('دکمه بازنشانی','sermin'),__('پاک کردن','sermin')],
            'care_title'=>[__('عنوان راهنما','sermin'),__('نحوه نگهداری','sermin')],
            'related'=>[__('عنوان محصولات مرتبط','sermin'),__('محصولات مرتبط','sermin')],
            'social_title'=>[__('متن شبکه اجتماعی','sermin'),__('اینستاگرام','sermin')],
            'empty_wish'=>[__('علاقه‌مندی خالی','sermin'),__('هنوز محصولی ذخیره نکردید.','sermin')],
            'not_found'=>[__('جستجوی بدون نتیجه','sermin'),__('محصولی پیدا نشد.','sermin')],
        ],
        __('دسته‌ها','sermin') => [
            'cat_shape'=>[__('نمای دسکتاپ','sermin'),'wide',['wide'=>__('مستطیل','sermin'),'circle'=>__('گرد','sermin'),'square'=>__('مربع','sermin')]],
            'mobile_shape'=>[__('نمای موبایل','sermin'),'circle',['wide'=>__('مستطیل','sermin'),'circle'=>__('گرد','sermin'),'square'=>__('مربع','sermin')]],
            'shop_cats'=>[__('نمایش در فروشگاه','sermin'),true,'checkbox'],
        ],
        __('فروشگاه و محصول','sermin') => [
            'shop_title'=>[__('عنوان فروشگاه','sermin'),__('فروشگاه سرمین','sermin')],
            'cols'=>[__('ستون دسکتاپ','sermin'),4,[2=>2,3=>3,4=>4,5=>5]],
            'small'=>[__('ستون موبایل','sermin'),2,[1=>1,2=>2]],
            'per_page'=>[__('تعداد در صفحه','sermin'),16,[12=>12,16=>16,24=>24,32=>32]],
            'photo'=>[__('نسبت عکس محصول','sermin'),'1',['1'=>__('مربع','sermin'),'4/5'=>__('عمودی','sermin'),'4/3'=>__('افقی','sermin'),'16/9'=>__('عریض','sermin')]],
            'filters'=>[__('نمایش فیلترها','sermin'),true,'checkbox'],
            'side'=>[__('محل فیلترها','sermin'),'right',['right'=>__('راست','sermin'),'left'=>__('چپ','sermin')]],
            'gallery'=>[__('جای گالری','sermin'),'right',['right'=>__('راست','sermin'),'left'=>__('چپ','sermin')]],
            'quick'=>[__('خرید از فهرست','sermin'),false,'checkbox'],
            'wish'=>[__('علاقه‌مندی‌ها','sermin'),true,'checkbox'],
            'gift'=>[__('درخواست بسته‌بندی هدیه بدون هزینه','sermin'),false,'checkbox'],
            'gift_label'=>[__('عنوان گزینه هدیه','sermin'),__('بسته‌بندی هدیه','sermin')],
            'care'=>[__('راهنمای نگهداری پیش‌فرض','sermin'),__('برای حفظ ظاهر اکسسوری، از تماس مستقیم با عطر و مواد شوینده خودداری کنید.','sermin'),'textarea'],
            'match'=>[__('عنوان محصولات مکمل','sermin'),__('ست پیشنهادی','sermin')],
            'buy'=>[__('متن دکمه خرید تکی','sermin'),__('افزودن به سبد خرید','sermin')],
        ],
    ];
    $fields[__('خرید و موبایل','sermin')]=[
        'install_card'=>[__('نمایش اقساط در کارت','sermin'),false,'checkbox'],
        'install_page'=>[__('نمایش اقساط محصول','sermin'),false,'checkbox'],
        'size_guide'=>[__('راهنمای سایز • ستون‌ها با | و هر ردیف در خط جدید','sermin'),'','textarea'],
        'compare'=>[__('مقایسه کالاها','sermin'),true,'checkbox'],
        'whatsapp'=>[__('واتس‌اپ • شماره با پیش‌شماره کشور','sermin'),''],
        'call'=>[__('دکمه شناور تماس','sermin'),false,'checkbox'],
        'pwa'=>[__('وب‌اپ قابل نصب','sermin'),false,'checkbox'],
        'app_icon'=>[__('آیکون مربعی ۵۱۲ پیکسل','sermin'),'','image'],
    ];
    foreach(sermin_lenders() as $slug=>$name){
        $fields[__('شرایط اقساط','sermin')][$slug.'_id']=[$name.__(' • شناسه دقیق افزونه درگاه','sermin'),''];
        $fields[__('شرایط اقساط','sermin')][$slug.'_min']=[$name.__(' • حداقل تومان','sermin'),0,'number'];
        $fields[__('شرایط اقساط','sermin')][$slug.'_max']=[$name.__(' • حداکثر تومان (صفر بدون سقف)','sermin'),0,'number'];
        $fields[__('شرایط اقساط','sermin')][$slug.'_count']=[$name.__(' • تعداد اقساط مساوی','sermin'),4,'number'];
    }
    $home = &$fields[__('چیدمان خانه','sermin')];
    $order = 0;
    foreach (sermin_sections() as $key=>$name) {
        $home[$key.'_show'] = [sprintf(__('نمایش %s','sermin'),$name),in_array($key,['banner','cats','latest','page'],true),'checkbox'];
        $home[$key.'_order'] = [sprintf(__('ترتیب %s (عدد کوچک‌تر بالاتر)','sermin'),$name),++$order*10,'number'];
        if (!in_array($key,['banner','page'],true)) $home[$key.'_title'] = [sprintf(__('عنوان %s','sermin'),$name),$key==='cats'?'':$name];
    }
    foreach ([__('گردنبند','sermin'),__('گوشواره','sermin'),__('دستبند','sermin'),__('انگشتر','sermin'),'','','',''] as $i=>$name) {
        $n=$i+1;
        $fields[__('دسته‌ها','sermin')]["cat$n"]=[sprintf(__('جایگاه %s • عنوان (خالی برای حذف)','sermin'),$n),$name];
        $fields[__('دسته‌ها','sermin')]["img$n"]=[sprintf(__('عکس %s','sermin'),$n),'','image'];
        $fields[__('دسته‌ها','sermin')]["url$n"]=[sprintf(__('لینک %s (خودکار با نام دسته)','sermin'),$n),'','url'];
    }
    sermin_collection_fields($fields);
    return $fields;
}
function sermin_sections() {
    return ['banner'=>__('بنر اصلی','sermin'),'cats'=>__('دسته‌بندی‌ها','sermin'),'latest'=>__('تازه‌ها','sermin'),'promo'=>__('بنر دوم','sermin'),'featured'=>__('منتخب سرمین','sermin'),'sale'=>__('تخفیف‌ها','sermin'),'popular'=>__('پرفروش‌ها','sermin'),'page'=>__('محتوای برگه نخست','sermin')];
}
function sermin($key) {
    static $defaults;
    if (!isset($defaults)) $defaults=array_merge(...array_values(sermin_fields()));
    return get_theme_mod('sermin_'.$key,$defaults[$key][1] ?? '');
}
add_action('customize_register',function($c){
    $c->add_panel('sermin',['title'=>__('فروشگاه سرمین','sermin'),'priority'=>10]);
    foreach (sermin_fields() as $name=>$rows) {
        $section='sermin_'.array_key_first($rows).'_panel';
        $c->add_section($section,['title'=>$name,'panel'=>'sermin']);
        foreach ($rows as $key=>$field) {
            [$label,$default]=$field;
            $kind=$field[2]??'text';
            $type=is_array($kind)?'select':$kind;
            $id='sermin_'.$key;
            $clean=['color'=>'sanitize_hex_color','textarea'=>'sanitize_textarea_field','image'=>'esc_url_raw','url'=>'esc_url_raw','checkbox'=>'rest_sanitize_boolean','number'=>'absint'];
            $sanitize=$clean[$type]??'sanitize_text_field';
            if ($type==='select') $sanitize=static function($v) use ($kind,$default) {
                return is_scalar($v) && isset($kind[$v]) ? $v : $default;
            };
            $c->add_setting($id,['default'=>$default,'sanitize_callback'=>$sanitize]);
            $args=['section'=>$section,'label'=>$label];
            if ($type==='color') $c->add_control(new WP_Customize_Color_Control($c,$id,$args));
            elseif ($type==='image') $c->add_control(new WP_Customize_Image_Control($c,$id,$args));
            else $c->add_control($id,$args+['type'=>$type,'choices'=>is_array($kind)?$kind:[]]);
        }
    }
});
