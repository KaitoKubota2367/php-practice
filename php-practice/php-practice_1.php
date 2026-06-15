<?php
// Q1 変数と文字列
$name = '安藤';

echo '私の名前は'. $name. 'です。'."\n";

// Q2 四則演算
$num = 5 * 4;

var_dump($num)."\n";

var_dump($num/2)."\n";

// Q3 日付操作
date_default_timezone_set('Asia/Tokyo');

echo '現在時刻は、'. date("Y年m月d日 H時i分s秒"). 'です。'."\n";

// Q4 条件分岐-1 if文
$device = 'a';

if($device === 'windows'){
    echo '使用OSは、windowsです。'."\n";
}elseif($device === 'mac'){
    echo '使用OSは、macです。'."\n";
} else{
    echo 'どちらでもありません。'."\n";
}

// Q5 条件分岐-2 三項演算子
$age = '1';

var_dump(is_numeric($age));

if($age < 18){
    echo '未成年です。'."\n";
}elseif($age >= 18){
    var_dump($age);
    echo '成人です。'."\n";
}else{
}

// Q6 配列
$arr = ['東京都', '茨城県', '栃木県', '千葉県', '群馬県', '埼玉県', '神奈川県'];
echo $arr[2].'と'.$arr[3].'は関東地方の都道府県です。'."\n";

// Q7 連想配列-1
$arr = ['東京都'=>'新宿区', '神奈川県'=>'横浜市', '千葉県'=>'千葉市', '埼玉県'=>'さいたま市', '栃木県'=>'宇都宮市', '群馬県'=>'前橋市', '茨城県'=>'水戸市'];
//echo $arr['東京都']."\n".$arr['神奈川県']."\n".$arr['千葉県']."\n".$arr['埼玉県']."\n".$arr['栃木県']."\n".$arr['群馬県']."\n".$arr['茨城県'];
foreach($arr as $x => $y){
    echo $y. "\n";
    
}

// Q8 連想配列-2
foreach($arr as $x => $y){
    if($x === '埼玉県'){
    echo "$x"."の県庁所在地は、"."$y"."です。"."\n";
}
}

// Q9 連想配列-3
$arr['愛知県'] = '名古屋市';
$arr['大阪府'] = '大阪市';
foreach($arr as $x => $y){
    if($x === '東京都' or $x === '神奈川県' or $x === '千葉県' or $x === '埼玉県' or $x === '栃木県' or $x === '群馬県' or $x === '茨城県'){
        echo "$x"."の県庁所在地は、"."$y"."です。"."\n";
    }else{
        echo "$x". "は関東地方ではありません。"."\n";
    }
    
}

// Q10 関数-1
function hello($name)
{
    echo $name. 'さん、こんにちは。'."\n";
}

hello('金谷');
hello('安藤');

// Q11 関数-2
function calcTaxInPrice($price)
{
    return $price*1.1;
}
$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price.'円の商品の税込み価格は'.$taxInPrice.'円です。'."\n";

// Q12 関数とif文
function distinguishNum($A)
{
    if($A%2 === 0){
        echo $A.'は偶数です。'."\n";
    }elseif($A%2 === 1){
        echo $A.'は奇数です。'."\n";
    }
}

distinguishNum($A = 2)."\n";

// Q13 関数とswitch文
function evaluateGrade($G)
{
    switch($G){
        case 'A':
        case 'B':
            echo '合格です。'."\n";
            break;
        
        case 'C':
            echo '合格ですが追加課題があります。'."\n";
            break;
        
        case 'D':
            echo '不合格です。'."\n";
            break;
        
        default:
            echo '判定不明です。講師に問い合わせてください。'."\n";
            break;
        
    }
}

evaluateGrade($G = 'B');
evaluateGrade($G = 'E');

?>