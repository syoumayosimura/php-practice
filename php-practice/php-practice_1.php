<?php
// Q1 変数と文字列
$name = "吉村";
echo "私の名前は「{$name}」です。";

// Q2 四則演算

$num = 5 * 4;
echo $num . "\n";
echo $num / 2;

// Q3 日付操作

$date = date("Y年m月d日 H時i分s秒");
echo "現在時刻は、{$date}です。";

// Q4 条件分岐-1 if文

$device = "windows";
if ($device === "windows" || $device === "mac") {
    echo "使用OSは{$device}です。";
} else {
    echo "どちらでもありません。";
}

// Q5 条件分岐-2 三項演算子

$age = 20;
echo ($age >= 18) ? "成人です。" : "未成年です。";

// Q6 配列

$kantou = ["東京", "神奈川", "埼玉", "栃木", "千葉", "茨城", "群馬"];
echo "{$kantou[3]}県と{$kantou[4]}県は関東地方の都道府県です。";

// Q7 連想配列-1

$kantouKenchoShozaichi = [
    "東京" => "新宿区",
    "神奈川" => "横浜市",
    "千葉" => "千葉市",
    "埼玉" => "さいたま市",
    "栃木" => "宇都宮市",
    "群馬" => "前橋市",
    "茨城" => "水戸市",
];

echo "{$kantouKenchoShozaichi['東京']}\n";
echo "{$kantouKenchoShozaichi['神奈川']}\n";
echo "{$kantouKenchoShozaichi['千葉']}\n";
echo "{$kantouKenchoShozaichi['埼玉']}\n";
echo "{$kantouKenchoShozaichi['栃木']}\n";
echo "{$kantouKenchoShozaichi['群馬']}\n";
echo "{$kantouKenchoShozaichi['茨城']}\n";

// Q8 連想配列-2

echo "埼玉県の県庁所在地は{$kantouKenchoShozaichi['埼玉']}です。";

// Q9 連想配列-3

$kantouKenchoShozaichi["愛知"] = "名古屋市";
$kantouKenchoShozaichi["大阪"] = "大阪市";

foreach ($kantouKenchoShozaichi as $prefecture => $capitalLocation) {
    if ($prefecture === "東京" || $prefecture === "神奈川" || $prefecture === "千葉" || $prefecture === "埼玉" || $prefecture === "栃木" || $prefecture === "群馬" || $prefecture === "茨城") {
        echo "{$prefecture}県の県庁所在地は、{$capitalLocation}です。\n";
    } else {
        echo "{$prefecture}は関東地方ではありません。\n";
    }
}

// Q10 関数-1

function hello($name) {
  return "{$name}さん、こんにちは。\n";
}

echo hello("金谷");
echo hello("安藤");

// Q11 関数-2

function calcTaxInPrice($price) {
    $taxRate = 0.1;
    $taxInPrice = $price * (1 + $taxRate);
    return round($taxInPrice);
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo "{$price}の税込価格は{$taxInPrice}円です。";

// Q12 関数とif文

function distinguishNumber($number) {
    if ($number % 2 === 0) {
        return "{$number}は偶数です。\n";
    } else {
        return "{$number}は奇数です。\n";
    }
}

echo distinguishNumber(11);
echo distinguishNumber(24);

// Q13 関数とswitch文

function evaluateGrade($grade) {
    switch (true) {
        case ($grade === 'A' || $grade === 'B'):
            return "合格です。\n";
        case ($grade === 'C'):
            return "合格ですが追加課題があります。\n";
        case ($grade === 'D'):
            return "不合格です。\n";
        default:
            return "判定不明です。講師に問い合わせてください。\n";
    }
}

echo evaluateGrade('A');
echo evaluateGrade('D');

?>