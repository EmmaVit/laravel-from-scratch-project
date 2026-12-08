<?php

    $firstName = 'Emmanuel';
    $lastName = 'Addae';
    $age = 20;
    $country = 'Ghana';
    $university = 'UMaT';
    $course = 'Computer Science';

    $fullName = $firstName . ' ' . $lastName;

//    echo 'My name is ' . $fullName . '.'; echo '<br>';
    echo "My name is $fullName";
    echo 'I am ' . $age . ' years old.'; echo '<br>';
    echo 'I am from ' . $country . '<br>';
//    echo '<br>';
    echo 'I study ' . $course . ' at ' . $university;

    echo '<br>';

    echo 'My name is ' .  $fullName . ' and I am ' . $age . ' years old. I study ' . $course.'.';

    // two ways or methods of echo a data variable
    echo '<br>';
    echo 'My name is ' . $fullName;
    echo '<br>';
    echo '<br>';
    echo "My name is $fullName";
    echo '<br>';
    echo '<br>';
    print 'My name is ' . $fullName;


// checking data type
#var_dump();

//$name = "Emmanuel";
$age = 18;
$height = 17.5;
$isStudent = true;

var_dump($firstName);
echo "<br>";
var_dump($age);
echo "<br>";
var_dump($height);
echo "<br>";
var_dump($isStudent);
echo "<br>";

