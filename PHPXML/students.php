<html>
<head>
<style>
*{
font-weight:bold;
font-size:25px;}
</style>
</head>
<body bgcolor="pink">

<?php

$enrollmentNumber = $_POST['enrollment_number']; 


$xml = simplexml_load_file('students.xml');

$found = false;
foreach ($xml->student as $student) {
    if ((int)$student->enrollment_number === (int)$enrollmentNumber) {
        $found = true;
        $name = (string)$student->name;
        $subject1 = (int)$student->subjects->subject1;
        $subject2 = (int)$student->subjects->subject2;
        $subject3 = (int)$student->subjects->subject3;
        $subject4 = (int)$student->subjects->subject4;
        $subject5 = (int)$student->subjects->subject5;
        $totalMarks = $subject1 + $subject2 + $subject3 + $subject4 + $subject5;
        $percentage = ($totalMarks / 500) * 100;

        // Output student information
        echo "Student Name: $name<br>";
        echo "Enrollment Number: $enrollmentNumber<br>";
        echo "Marks Obtained:<br>";
        echo "Subject 1: $subject1<br>";
        echo "Subject 2: $subject2<br>";
        echo "Subject 3: $subject3<br>";
        echo "Subject 4: $subject4<br>";
        echo "Subject 5: $subject5<br>";
        echo "Total Marks: $totalMarks<br>";
        echo "Percentage: $percentage%";
        break;
    }
}

if (!$found) {
    echo "Student with Enrollment Number $enrollmentNumber not found.";
}
?>
</body>
</html>


