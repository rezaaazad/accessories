<?php
defined('ABSPATH') || exit;

// One schema drives the Customizer, validation and storefront defaults.
function sermin_fields() {
    static $fields;
    if (isset($fields)) return $fields;
    $fields = [
        'رنگ و اندازه' => [
            'wine'=>['رنگ تیتر و آیکن','#590d22','color'],
            'button'=>['زمینه دکمه','#590515','color'],
            'contrast'=>['متن دکمه','#ffffff','color'],
            'paper'=>['پس‌زمینه سایت','#fbf8f5','color'],
            'ink'=>['متن اصلی','#231a19','color'],
            'line'=>['خطوط جداکننده','#ded4ce','color'],
            'width'=>['عرض محتوا',1440,[1120=>1120,1280=>1280,1440=>1440,1600=>1600]],
            'size'=>['اندازه متن',16,[14=>14,16=>16,18=>18]],
            'radius'=>['گردی گوشه‌ها',0,[0=>0,6=>6,12=>12,20=>20]],
            'gap'=>['فاصله کارت‌ها',16,[8=>8,12=>12,16=>16,24=>24]],
        ],
        'سربرگ و پایین صفحه' => [
            'brand'=>['نام فروشگاه','SERMIN'],
            'logo'=>['لوگوی تصویری','','image'],
            'notice'=>['پیام بالای صفحه (خالی برای حذف)',''],
            'notice_url'=>['پیوند پیام','','url'],
            'bar'=>['رنگ نوار پیام','#570514','color'],
            'sticky'=>['سربرگ چسبان',false,'checkbox'],
            'search'=>['متن جستجو','جستجو…'],
            'foot'=>['توضیح پایین صفحه','اکسسوری، استیل و بدلیجات سرمین','textarea'],
            'phone'=>['شماره تماس',''],
            'social'=>['پیوند اینستاگرام','','url'],
            'copyright'=>['متن حقوق سایت','تمامی حقوق برای سرمین محفوظ است.'],
            'footer_bg'=>['رنگ پاورقی','#f3ece5','color'],
        ],
        'منو و سربرگ' => [
            'header_bg'=>['رنگ سربرگ','#fbf8f5','color'],
            'header_mode'=>['چیدمان سربرگ','classic',['classic'=>'لوگو وسط','compact'=>'لوگو راست و منو در یک ردیف']],
            'bar_enabled'=>['نوار پایین موبایل',true,'checkbox'],
            'nav_bg'=>['رنگ نوار پایین','#fffdfb','color'],
            'nav_home'=>['صفحه نخست','خانه'],
            'nav_shop'=>['فروشگاه','فروشگاه'],
            'nav_categories'=>['عنوان دسته‌ها','دسته‌بندی‌ها'],
            'nav_menu'=>['عنوان منوی اصلی','منوی اصلی'],
            'nav_cart'=>['عنوان سبد','سبد خرید'],
            'nav_user'=>['عنوان حساب','حساب من'],
            'auto_cart'=>['باز شدن خودکار سبد پس از خرید',true,'checkbox'],
            'cart_mode'=>['سبد خرید','popup',['popup'=>'پنجره وسط','side'=>'کشویی']],
        ],
        'ارتباط، پاورقی و اعتماد' => [
            'foot_mode'=>['چیدمان پاورقی','columns',['columns'=>'ستونی','center'=>'وسط‌چین']],
            'footer_logo'=>['لوگوی پایین صفحه','','image'],
            'badge'=>['تصویر نماد اعتماد','','image'],
            'badge_url'=>['نشانی تأیید نماد در trustseal.enamad.ir','','url'],
            'badge_src'=>['آدرس رسمی تصویر نماد از کد اینماد','','url'],
            'badge_ref'=>['مقدار referrer در کد نماد',''],
            'mail'=>['ایمیل پشتیبانی',''],
            'address'=>['نشانی','', 'textarea'],
            'hours'=>['ساعت پاسخگویی',''],
            'faq'=>['سؤال و جواب، هر خط سؤال | پاسخ','','textarea'],
            'about_img'=>['تصویر درباره ما','','image'],
            'contact_img'=>['تصویر تماس با ما','','image'],
            'links_title'=>['عنوان لینک‌ها','همراه سرمین'],
            'contact_title'=>['عنوان اطلاعات تماس','راه‌های ارتباطی'],
        ],
        'مجله و پنل مشتری' => [
            'journal'=>['نام بلاگ','مجله سرمین'],
            'blog_cols'=>['ستون‌های بلاگ',3,[2=>2,3=>3,4=>4]],
            'lead'=>['نمایش ویژه اولین نوشته',true,'checkbox'],
            'blog_home'=>['مطالب مجله در انتهای صفحه نخست',false,'checkbox'],
            'greet'=>['خوشامدگویی','به سرمین خوش اومدی'],
            'pay_heading'=>['عنوان تسویه','تکمیل خرید'],
            'pay_note'=>['توضیحات پرداخت','','textarea'],
            'account_image'=>['عکس پس‌زمینه پنل مشتری','','image'],
        ],
        'بنر اصلی' => [
            'hero'=>['تصویر دسکتاپ','','image'],
            'portrait'=>['تصویر مستقل موبایل','','image'],
            'headline'=>['تیتر','درخشش روزمره'],
            'intro'=>['زیرتیتر','','textarea'],
            'cta'=>['متن دکمه','مشاهده کالکشن'],
            'target'=>['لینک دکمه (پیش‌فرض فروشگاه)','','url'],
            'hero_color'=>['رنگ تیتر بنر','#590515','color'],
            'align'=>['جای متن در دسکتاپ','right',['right'=>'راست','left'=>'چپ','center'=>'وسط']],
            'ratio'=>['ارتفاع بنر دسکتاپ','2.65',['3.2'=>'کوتاه','2.65'=>'معمولی','2.1'=>'بلند']],
            'focus'=>['مرکز برش تصویر موبایل',20,[0=>'چپ',20=>'کمی چپ',50=>'وسط',80=>'کمی راست',100=>'راست']],
        ],
        'چیدمان خانه' => [
            'count'=>['تعداد کالا در هر بخش',8,[4=>4,6=>6,8=>8,12=>12,16=>16]],
            'promo_img'=>['عکس بنر دوم','','image'],
            'promo_url'=>['پیوند بنر دوم','','url'],
        ],
        'نوشته‌های فروشگاه' => [
            'account'=>['حساب مشتری','حساب کاربری'],
            'wishlist'=>['فهرست ذخیره','علاقه‌مندی‌ها'],
            'cart'=>['عنوان سبد','سبد خرید'],
            'filter'=>['عنوان فیلتر','فیلترها'],
            'range'=>['عنوان قیمت','محدوده قیمت'],
            'stock'=>['گزینه موجودی','فقط کالاهای موجود'],
            'apply'=>['دکمه فیلتر','اعمال فیلتر'],
            'reset'=>['دکمه بازنشانی','پاک کردن'],
            'care_title'=>['عنوان راهنما','نحوه نگهداری'],
            'related'=>['عنوان محصولات مرتبط','محصولات مرتبط'],
            'social_title'=>['متن شبکه اجتماعی','اینستاگرام'],
            'empty_wish'=>['علاقه‌مندی خالی','هنوز محصولی ذخیره نکردید.'],
            'not_found'=>['جستجوی بدون نتیجه','محصولی پیدا نشد.'],
        ],
        'دسته‌ها' => [
            'cat_shape'=>['نمای دسکتاپ','wide',['wide'=>'مستطیل','circle'=>'گرد','square'=>'مربع']],
            'mobile_shape'=>['نمای موبایل','circle',['wide'=>'مستطیل','circle'=>'گرد','square'=>'مربع']],
            'shop_cats'=>['نمایش در فروشگاه',true,'checkbox'],
        ],
        'فروشگاه و محصول' => [
            'shop_title'=>['عنوان فروشگاه','فروشگاه سرمین'],
            'cols'=>['ستون دسکتاپ',4,[2=>2,3=>3,4=>4,5=>5]],
            'small'=>['ستون موبایل',2,[1=>1,2=>2]],
            'per_page'=>['تعداد در صفحه',16,[12=>12,16=>16,24=>24,32=>32]],
            'photo'=>['نسبت عکس محصول','1',['1'=>'مربع','4/5'=>'عمودی','4/3'=>'افقی','16/9'=>'عریض']],
            'filters'=>['نمایش فیلترها',true,'checkbox'],
            'side'=>['محل فیلترها','right',['right'=>'راست','left'=>'چپ']],
            'gallery'=>['جای گالری','right',['right'=>'راست','left'=>'چپ']],
            'quick'=>['خرید از فهرست',false,'checkbox'],
            'wish'=>['علاقه‌مندی‌ها',true,'checkbox'],
            'gift'=>['درخواست بسته‌بندی هدیه بدون هزینه',false,'checkbox'],
            'gift_label'=>['عنوان گزینه هدیه','بسته‌بندی هدیه'],
            'care'=>['راهنمای نگهداری پیش‌فرض','برای حفظ ظاهر اکسسوری، از تماس مستقیم با عطر و مواد شوینده خودداری کنید.','textarea'],
            'match'=>['عنوان محصولات مکمل','ست پیشنهادی'],
            'buy'=>['متن دکمه خرید تکی','افزودن به سبد خرید'],
        ],
    ];
    $home = &$fields['چیدمان خانه'];
    $order = 0;
    foreach (sermin_sections() as $key=>$name) {
        $home[$key.'_show'] = ["نمایش $name",in_array($key,['banner','cats','latest','page'],true),'checkbox'];
        $home[$key.'_order'] = ["ترتیب $name (عدد کوچک‌تر بالاتر)",++$order*10,'number'];
        if (!in_array($key,['banner','page'],true)) $home[$key.'_title'] = ["عنوان $name",$key==='cats'?'':$name];
    }
    foreach (['گردنبند','گوشواره','دستبند','انگشتر','','','',''] as $i=>$name) {
        $n=$i+1;
        $fields['دسته‌ها']["cat$n"]=["جایگاه $n • عنوان (خالی برای حذف)",$name];
        $fields['دسته‌ها']["img$n"]=["عکس $n",'','image'];
        $fields['دسته‌ها']["url$n"]=["لینک $n (خودکار با نام دسته)",'','url'];
    }
    return $fields;
}
function sermin_sections() {
    return ['banner'=>'بنر اصلی','cats'=>'دسته‌بندی‌ها','latest'=>'تازه‌ها','promo'=>'بنر دوم','featured'=>'منتخب سرمین','sale'=>'تخفیف‌ها','popular'=>'پرفروش‌ها','page'=>'محتوای برگه نخست'];
}
function sermin($key) {
    static $defaults;
    if (!isset($defaults)) $defaults=array_merge(...array_values(sermin_fields()));
    return get_theme_mod('sermin_'.$key,$defaults[$key][1] ?? '');
}
add_action('customize_register',function($c){
    $c->add_panel('sermin',['title'=>'فروشگاه سرمین','priority'=>10]);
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
