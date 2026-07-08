<?php
// Q1 tic-tac問題
for ($i = 1; $i < 101; $i++){
    if ($i % 4 == 0 and $i % 5 == 0){
        echo 'tic-tac'."\n";
    }elseif ($i % 4 == 0){
        echo 'tic'."\n";
    }elseif ($i % 5 == 0){
        echo 'tac'."\n";
    }else {
        echo $i."\n";
    }
}

// Q2 多次元連想配列
//問題1
echo $personalInfos[1]['name']. 'の電話番号は'. $personalInfos[1]['tel']. 'です。'. "\n";

//問題2
foreach ($personalInfos as $person => $information){
    echo ($person+1). '番目の'. $personalInfos[$person]['name']. 'のメールアドレスは'. $personalInfos[$person]['mail']. 'で、電話番号は'. $personalInfos[$person]['tel']. 'です。'. "\n";
}

//問題3
$ageList = [25, 30, 18];

foreach ($personalInfos as $person => $information){
    $personalInfos[$person]['age'] = $ageList[$person];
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

    public function attend()
    {
        echo '学籍番号'. $this->studentId. '番の生徒は'. $this->studentName. 'です。'. "\n";
    }
    
}

$yamada = new Student(120, '山田');

$yamada->attend();

// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($language)
    {
        echo $this->studentName.'は'. $language. 'の授業に参加しました。学籍番号：'. $this->studentId. "\n";
    }
    
}

$yamada = new Student(120, '山田');

$yamada->attend('PHP');

// Q5 定義済みクラス
//問題1

$date = new DateTime();

echo $date->format('Y-m-d'). "\n";

//問題2

$start = new DateTime('1992-04-25');
$intervalDays = $start->diff($date);

echo 'あの日から'. $intervalDays->format('%a'). '日経過しました。'. "\n";

?>