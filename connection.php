<?php
$servername = "localhost";
$username ="root";
$password ="";
$dbname = "blue";

$conn= new mysqli($servername,$username,$password,$dbname,3307);
if($conn->connect_error){
    echo "connection failed";
}
?>
