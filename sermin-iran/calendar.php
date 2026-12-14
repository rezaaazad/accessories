<?php
defined('ABSPATH') || exit;
// Civil display dates only. ISO fields, order queries and gateway data stay Gregorian.
function sermin_ir_jalali(DateTimeInterface $date): array {
    $y=(int)$date->format('Y'); $m=(int)$date->format('n'); $d=(int)$date->format('j');
    $days=[0,31,59,90,120,151,181,212,243,273,304,334];
    $leap=$y+($m>2?1:0);
    $n=355666+365*$y+intdiv($leap+3,4)-intdiv($leap+99,100)+intdiv($leap+399,400)+$d+$days[$m-1];
    $jy=-1595+33*intdiv($n,12053);
    $n%=12053;
    $jy+=4*intdiv($n,1461);
    $n%=1461;
    if($n>365){$jy+=intdiv($n-1,365);$n=($n-1)%365;}
    return $n<186?[$jy,1+intdiv($n,31),1+$n%31]:[$jy,7+intdiv($n-186,30),1+($n-186)%30];
}
function sermin_ir_display_date($format,$stamp,$tz){
    $date=(new DateTimeImmutable('@'.$stamp))->setTimezone($tz);
    [$y,$m,$d]=sermin_ir_jalali($date);
    $month=explode(' ','فروردین اردیبهشت خرداد تیر مرداد شهریور مهر آبان آذر دی بهمن اسفند')[$m-1];
    $week=explode(' ','یکشنبه دوشنبه سه‌شنبه چهارشنبه پنجشنبه جمعه شنبه')[$date->format('w')];
    $map=['Y'=>$y,'y'=>$y%100,'n'=>$m,'m'=>sprintf('%02d',$m),'F'=>$month,'M'=>$month,'d'=>sprintf('%02d',$d),'j'=>$d,'l'=>$week,'D'=>$week,'a'=>$date->format('G')<12?'ق.ظ':'ب.ظ'];
    $map['A']=$map['a'];
    $s='';
    foreach(preg_split('//u',$format,-1,PREG_SPLIT_NO_EMPTY) as $ch) $s.=$map[$ch]??$date->format($ch);
    return $s;
}
add_filter('wp_date',function($s,$format,$stamp,$tz){
    if(strpos(determine_locale(),'fa')!==0 || (isset($GLOBALS["wp_query"]) && is_feed()) || (defined('REST_REQUEST') && REST_REQUEST)) return $s;
    if(!preg_match('/[dj]/',$format) || !preg_match('/[FMmn]/',$format) || preg_match('/[^YymMnFdjlDHisghaA:, .،\/\-]/u',$format) || str_starts_with($format,'Y-m-d')) return $s;
    return sermin_ir_display_date($format,$stamp,$tz);
},12,4);
add_filter('woocommerce_date_format',function($format){return str_starts_with(determine_locale(),'fa')?'j F Y':$format;});
