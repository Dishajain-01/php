<?php

$name = "Disha";
$marks = 82;
$attendance = 78;      
$income = 180000;      

if ($marks >= 90) {
    $grade = "A+";
    $result = "Pass";
}
else if ($marks >= 80) {
    $grade = "A";
    $result = "Pass";
}
else if ($marks >= 70) {
    $grade = "B";
    $result = "Pass";
}
else if ($marks >= 60) {
    $grade = "C";
    $result = "Pass";
}
else {
    $grade = "F";
    $result = "Fail";
}

echo "Result: $result <br>";
echo "Grade: $grade <br><br>";


if ($result == "Pass" && $attendance >= 75 && $income <= 200000) {
    echo "<b>Scholarship Status:</b> Eligible ";
}
else if ($result == "Pass" && $attendance < 75) {
    echo "<b>Scholarship Status:</b> Not Eligible (Low Attendance)";
}
else if ($result == "Pass" && $income > 200000) {
    echo "<b>Scholarship Status:</b> Not Eligible (High Income)";
}
else {
    echo "<b>Scholarship Status:</b> Not Eligible (Failed)";
}

?>