<?php
// Q1 tic-tac問題
echo '1から100までのカウントを開始します' . PHP_EOL . PHP_EOL;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo 'tic-tac' . PHP_EOL;
    } elseif ($i % 4 === 0) {
        echo 'tic' . PHP_EOL;
    } elseif ($i % 5 === 0) {
        echo 'tac' . PHP_EOL;
    } else {
        echo $i . PHP_EOL;
    }
}

// Q2 多次元連想配列
$personalInfos = [
    ['name' => 'Aさん', 'mail' => 'aaa@mail.com', 'tel' => '09011112222'],
    ['name' => 'Bさん', 'mail' => 'bbb@mail.com', 'tel' => '08033334444'],
    ['name' => 'Cさん', 'mail' => 'ccc@mail.com', 'tel' => '09055556666'],
];
var_dump($personalInfos);
// 問題1
echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。' . PHP_EOL;
// 問題2
foreach ($personalInfos as $index => $personalInfo) {
    echo ($index + 1) . '番目の' . $personalInfo['name'] . 'のメールアドレスは' . $personalInfo['mail'] . 'で、電話番号は' . $personalInfo['tel'] . 'です。' . PHP_EOL;
}
// 問題3
$ageList = [25, 30, 18];
foreach ($personalInfos as $index => $personalInfo) {
    $personalInfos[$index]['age'] = $ageList[$index];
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
    echo $this->studentName . 'は' . $subject . 'の授業に参加しました。学籍番号：' . $this->studentId . PHP_EOL;
}
}
$yamada = new Student(120, '山田');
echo '学籍番号' . $yamada->studentId . '番の生徒は' . $yamada->studentName . 'です。' . PHP_EOL;

// Q4 オブジェクト-2
$yamada->attend('PHP');

// Q5 定義済みクラス
$oneMonthAgo = new DateTime('-1 month');
echo $oneMonthAgo->format('Y-m-d') . PHP_EOL;
$today = new DateTime();
$targetDay = new DateTime('1992-04-25');
$diff = $today->diff($targetDay);
echo 'あの日から' . $diff->days . '日経過しました。' . PHP_EOL;
?>