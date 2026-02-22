<?php
session_start();
if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="page">

  <!-- NAVBAR -->
  <div class="navbar">
    <div class="logo">Doctor Search</div>
    <div class="nav-links">
      <a href="dashboard.php">Dashboard</a>
      <a href="index.php">Search</a>
      <a href="my_appointments.php">Appointments</a>
      <a href="logout.php" class="logout">Logout</a>
    </div>
  </div>

  <!-- CONTENT -->
  <div class="content">
    <h1>Welcome, <?php echo $_SESSION['user']; ?></h1>
    <p>Choose an option below</p>

    <div class="cards">
      <div class="card">
        <h3>Search Doctors</h3>
        <p>Find doctors by specialization and location.</p>
        <a href="index.php">Go</a>
      </div>

      <div class="card">
        <h3>Book Appointment</h3>
        <p>Choose a doctor and book easily.</p>
        <a href="index.php">Book</a>
      </div>

      <div class="card">
        <h3>My Appointments</h3>
        <p>View your booked appointments.</p>
        <a href="my_appointments.php">View</a>
      </div>

      <div class="card danger">
        <h3>Logout</h3>
        <p>Exit from your account safely.</p>
        <a href="logout.php">Logout</a>
      </div>
    </div>
  </div>

</div>

</body>
</html>