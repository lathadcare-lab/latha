<?php
include "connection.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
$name = $_POST["name"];
$surname = $_POST["surname"];
$email = $_POST["email"];
$cell = $_POST["cell"];
$date = $_POST["date"];
$time = $_POST["time"];

$sql = "INSERT INTO bookings(name, surname, email, cell, date, time) VALUES('$name','$surname', '$email', '$cell','$date','$time')";

if($conn->query($sql)==TRUE){
    header("Location: successful.php");
}else{
    echo "not successful";
   
}
}

?>