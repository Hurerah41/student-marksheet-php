 <?php

$rollNumber = $_POST["roll"];
$studentName = $_POST["name"];
$studentEmail = $_POST["email"];
$marks = [
    $_POST["sub1"],$_POST["sub2"],$_POST["sub3"],$_POST["sub4"],
    $_POST["sub5"],$_POST["sub6"],$_POST["sub7"]
];

$obtainedMarks = array_sum($marks);
$totalMarks = 700;
$percentage = ($obtainedMarks / $totalMarks)*100;

if($percentage >= 90){
    $grade = "A+";
}elseif($percentage >= 80){
    $grade = "A";
}elseif($percentage >= 70){
    $grade = "B";
}elseif($percentage >= 60){
    $grade = "C";
}elseif($percentage >= 50){
    $grade = "D";
}else{
    $grade = "F";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Marksheet</title>

    <style>
        body {
            background: #eef1f5;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        td {
            background: #fafafa;
        }

        .highlight {
            background: #fff5cc !important;
            font-weight: bold;
        }

        @media (max-width: 480px) {
            table th, table td {
                padding: 8px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
   

<div class="container">
    <h2>Student Marksheet</h2>

    <table>
        <tr><th>Roll Number</th><td><?= $rollNumber ?></td></tr>
        <tr><th>Name</th><td><?= $studentName ?></td></tr>
        <tr><th>Email</th><td><?= $studentEmail ?></td></tr>
        <tr><th>Total Marks</th><td>700</td></tr>
        <tr><th>Obtained Marks</th><td><?= $obtainedMarks ?></td></tr>
        <tr><th>Percentage</th><td><?= number_format($percentage,2) ?>%</td></tr>
        <tr class="highlight"><th>Final Grade</th><td><?= $grade ?></td></tr>
    </table>

    <h3 style="text-align:center; margin-bottom:10px;">Subject Wise Marks</h3>

    <table>
        <tr>
            <th>Subject</th>
            <th>Marks</th>
        </tr>

        <?php
        $subjectNames = ["English", "Computer Science", "Urdu", "Maths", "Islamiat", "Pakistan Studies","Calculus"];
        for ($i = 0; $i < 7; $i++) {
            echo "<tr><td>{$subjectNames[$i]} Marks"."</td><td>{$marks[$i]}</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>