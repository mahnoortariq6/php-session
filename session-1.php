<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello world</h1>

    
    <?php
    // simple print
    echo "Hello from php";
    ?>
    <?php
    echo "<br>";
    ?>
    <?php
    echo "Hello from php";

    // single line comment

    /* multi
    line
    comment */

    // Variables

    $name="Mahnoor";
    $lastname="Tariq";

    // concatenate two strings
    echo $name . $lastname;
    
    $num1=4;
    $num2=4;

    // OPERATORS
    //Arithmetic Operators
    echo $num1 + $num2 . "<br>";
    echo $num1 - $num2 . "<br>";
    echo $num1 * $num2 . "<br>";
    echo $num1 / $num2 . "<br>";

    // Assignment Operators
    $newName=$name;
    // $num1 +=$num1;
    // $num1 -=$num1;
    $num1 *=$num1;

    echo $num1;
    echo var_dump(1==4);
    ?>
</body>
</html>