<?php

if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit();
}
?>

<link rel="stylesheet" href="style.css">
  <div class="logo">Doctor Search</div>
  <ul class="nav-links">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="index.php">Search Doctors</a></li>
    <li><a href="my_appointments.php">My Appointments</a></li>
    <li><a href="logout.php" class="logout">Logout</a></li>
  </ul>
</div>