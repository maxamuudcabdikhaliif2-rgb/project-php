
<?php

// echo "<p>Welcome to PHP</p>";

// echo "<p>My name is Maxamuud</p>";

// echo "<p>PHP is Working!</p>";
// echo "<p>My name is Maxamuud</p>";
// echo "<p>My name is Maxamuud</p>";

//read/write on file
// $fileName = "variables.txt";
// $file = fopen($fileName, "w");

// if ($file === false) {
//     echo "Error opening the file.";
// } else {
//     fwrite($file, "Hello, this is a test message.");
    
// } fclose($file);

// //function
// function shiine() {
//     echo "<p>My name is Maxamuud</p>";
// }
// shiine();


//  function add($num1, $num2) {
//  $result = $num1 + $num2;
//     echo $result;
//     }
//  add(50, 10);

//Defoult parameters

// function to($myName = "Maxamuud") {
//     echo "My name is $myName";
// }
// to("shine");
 
//Dynamic functions
function sayHello() {
    echo "Hello, World!";
}
$function_holder = "sayHello";
$function_holder();