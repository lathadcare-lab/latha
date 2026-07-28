<?php

include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="lucky.css">
</head>
<body>
    <header>
        <img src="love.png" alt="">
        <a href="index.php" class="logo">Home</a>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#about">About Us</a></li>
         <li><a href="#contact">Contact Us</a></li>
</header>
    <div class="wrapper">
<h1>Bookings</h1>
 <form action="bookings.php" method="POST">
    <div class="input-box">
        <label for="name"><b>Name:</b></label>
        <input type="text"  name="name" required><br/br><br/br>
        <label for="surname"><b>Surname:</b></label>
        <input type="text"  name="surname" required><br/br><br/br>
        <label for="tel"><b>Phone no:</b></label>
        <input type="tel"   name="cell" placeholder="0681846879" required><br/br><br/br>
        <label for="email"><b>Email</b></label>
        <input type="email" name="email">
        <label for="date"><b>Date:</b></label>
        <input type="date"  name="date" required><br/br><br/br>
        <label for="time"><b>Time:</b></label>
        <input type="time"  name="time" required><br/br><br/br>
    </div>
    <input type="submit" value="Done" class="log">
</form>     
</body>
</html>