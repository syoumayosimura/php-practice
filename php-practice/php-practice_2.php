<?php
// Q1 tic-tac問題

echo "1から100までのカウントを開始します\n";
for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo "tic-tac\n";
    } elseif ($i % 4 === 0) {
        echo "tic\n";
    } elseif ($i % 5 === 0) {
        echo "tac\n";
    } else {
        echo $i . "\n";
    }
}

// Q2 多次元連想配列

$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];
echo "{$personalInfos[1]['name']}の電話番号は{$personalInfos[1]['tel']}です。\n";

foreach ($personalInfos as $index => $info) {
    $obj = (object)$info;
    echo $index + 1 . "番目の{$obj->name}のメールアドレスは{$obj->mail}で、電話番号は{$obj->tel}です。\n";
}

$ageList = [25, 30, 18];
foreach ($ageList as $index => $age) {
    $personalInfos[$index]['age'] = $age;
}
var_dump($personalInfos);

// Q3 オブジェクト-1

class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo "{$this->studentName}が{$subject}の授業に出席しました。学歴番号：{$this->studentId}\n";
    }
}
$student1 = new Student(1, '吉村');
echo "学籍番号{$student1->studentId}の生徒は{$student1->studentName}です。\n";

// Q4 オブジェクト-2

$student1->attend('PHP');

// Q5 定義済みクラス

// 一か月前の日付を取得
$oneMonthAgo = new DateTime();
$oneMonthAgo->modify('-1 month');
echo $oneMonthAgo->format('Y-m-d') . "\n";

//今日の日付と1992年4月25日との日付の差を取得
$today = new DateTime();
$anniversary = new DateTime('1992-04-25');
$interval = $today->diff($anniversary);
echo "あの日から{$interval->days}日経過しまいた。";
?>