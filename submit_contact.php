<?php
echo "welcome to the stage where we are ready to get connected to a database <br>";
/*
ways to connect to a MySQL Database
1. MySQL extension 
2. PDO
*/
// connecting to the Database
$servername = "localhost";
$username = "root";
$password = "";
$db = "db";
//create a connection
$conn = mysqli_connect($servername, $username, $password, $db);
// Save into database
$sql = "INSERT INTO infodata (name, email, mobile, message)
VALUES ('name', 'email', 'mobile', 'message')";
//Die if connection was not successfull
if (!$conn){
    die("sorry we failed to connect: ". mysqli_connect_error());
}
else{
    echo "connection was successfull";
}
?>