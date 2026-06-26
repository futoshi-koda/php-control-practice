<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=H, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>成績判定システム</h1>

    <?php
    $students = [
        ["name" => "田中太郎", "score" => 85],
        ["name" => "佐藤花子", "score" => 92],
        ["name" => "鈴木一郎", "score" => 78],
        ["name" => "高橋美咲", "score" => 65],
        ["name" => "伊藤健太", "score" => 58],
    ];
    $pass = 0;  //合格者数
    $fail = 0;  //不合格者数
    $total_score = 0;  //全生徒の合計得点
    
    // 成績判定関数
    function judgement($score)
    {
        if ($score >= 90) {
            return "A(優秀)";
        } elseif ($score >= 80) {
            return "B(良好)";
        } elseif ($score >= 70) {
            return "C(普通)";
        } elseif ($score >= 60) {
            return "D(要努力)";
        } else {
            return "F(不合格)";
        }
    }

    echo "<h2>【個別成績】</h2>";
    foreach ($students as $student) {
        echo $student["name"] . " : ";
        echo $student["score"] . "点 - 評価  : ";
        echo judgement($student["score"]);
        echo "<br>";

        $total_score += $student["score"];

        if ($student["score"] >= 60) {
            $pass++;
        } else {
            $fail++;
        }
    }
    echo "<h2>【統計情報】</h2>";
    echo "合格者数(60点以上) : ";
    echo $pass . "人<br>";
    echo "不合格者数(60点未満) : ";
    echo $fail . "人<br>";
    echo "平均点 : ";
    echo $total_score / ($pass + $fail) . "点";
    ?>

</body>

</html>