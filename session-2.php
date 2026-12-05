<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

// Students Grading
$marks = 85;

if ($marks >= 80) {
    echo "Grade A";
} elseif ($marks >= 70) {
    echo "Grade B";
} elseif ($marks >= 50) {
    echo "Grade C";
} else {
    echo "Fail";
}

// When you know about the value student can give
$role = "admin";

switch ($role) {
    case "admin":
        echo "Admin Dashboard";
        break;

    case "student":
        echo "Student Dashboard";
        break;

    default:
        echo "Invalid Role";
}

// For loop for print 1-5 number
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

// While Loop for printing 1-5 number
$i = 1;

while ($i <= 5) {
    echo $i . "<br>";
    $i++;
}

// Do-While Loop for printing 1-5 number
$i = 1;

do {
    echo $i . "<br>";
    $i++;
} while ($i <= 5);


// Indexed Array
$students = ["Ali", "Sara", "Ahmed"];

// Accessing Array elements
echo $students[0];
echo $students[2];

// Updating Array Elements
$students[1] = "Ayesha";

echo $students[1];

//Adding new element
$students[] = "Hamza";

//Finding Array Length
// $students = ["Ali", "Sara", "Ahmed"];

echo count($students);

// Displaying Arrays Using For Loop
$students = ["Ali", "Sara", "Ahmed"];

for ($i = 0; $i < count($students); $i++) {
    echo $students[$i] . "<br>";
}

// Associative Arrays
$student = [
    "name" => "Ali",
    "age" => 20,
    "course" => "Web Development",
    "marks" => 85
];

// Accessing Values
echo $student["name"];
echo $student["course"];

// Updating Values
$student["marks"] = 90;

// Adding a New Key and Value
$student["city"] = "Karachi";


//ForEach Loop
$students = ["Ali", "Sara", "Ahmed"];

foreach ($students as $name) {
    echo $name . "<br>";
}

// For complete value with keys aswell
$student = [
    "Name" => "Ali",
    "Age" => 20,
    "Course" => "PHP"
];

foreach ($student as $key => $value) {
    echo $key . ": " . $value . "<br>";
}

// Example: Student Result System
$students = [
    "Ali" => 85,
    "Sara" => 40,
    "Ahmed" => 75,
    "Zain" => 35
];

foreach ($students as $name => $marks) {

    if ($marks >= 50) {
        echo $name . " - Pass <br>";
    } else {
        echo $name . " - Fail <br>";
    }
}

?>
</body>
</html>