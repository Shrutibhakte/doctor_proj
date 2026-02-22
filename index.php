<?php
session_start();

// If user not logged in, go to login page
if(!isset($_SESSION['email'])){
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Doctor Search</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo">Doctor Search</div>
  <ul>
    <li><a href="index.html">Home</a></li>
    <li><a href="my_appointments.php">My Appointments</a></li>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<!-- SEARCH FORM -->
<section class="hero">
  <div class="hero-content">
    <h1>Find a Doctor</h1>
    <p>Search by name, hospital, location and specialization</p>

    <form class="search-box" action="search.php" method="GET">
      <input type="text" name="doctor" placeholder="Doctor Name">

      <select name="specialization">
        <option value="">Select Specialization</option>
        <option>Cardiologist</option>
        <option>Dermatologist</option>
        <option>Orthopedic</option>
        <option>Neurologist</option>
      </select>

      <input type="text" name="hospital" placeholder="Hospital Name">
      <input type="text" name="location" placeholder="Location">

      <button type="submit">Search Doctor</button>
    </form>
  </div>
</section>

</body>
</html>