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


// Q8 連想配列-2


// Q9 連想配列-3


// Q10 関数-1


// Q11 関数-2


// Q12 関数とif文


// Q13 関数とswitch文


?>