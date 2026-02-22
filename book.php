<?php
session_start();
include "db.php";

if(!isset($_SESSION['email'])){
  header("Location: login.php");
  exit();
}

$user_email = $_SESSION['email'];
$doctor = $_GET['doctor'] ?? '';
$hospital = $_GET['hospital'] ?? '';

if(isset($_POST['confirm'])){
  $date = $_POST['date'];

  $sql = "INSERT INTO appointments 
          (user_email, doctor_name, hospital, date, status)
          VALUES ('$user_email','$doctor','$hospital','$date','pending')";

  if(mysqli_query($conn,$sql)){
    header("Location: my_appointments.php");
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="book-container">
<h2>Book Appointment</h2>

<form method="POST">
  <label>Doctor</label>
  <input type="text" value="<?php echo $doctor; ?>" readonly>

  <label>Hospital</label>
  <input type="text" value="<?php echo $hospital; ?>" readonly>

  <label>Select Date</label>
  <input type="date" name="date" required>

  <button type="submit" name="confirm">Confirm Appointment</button>
</form>
</div>

</body>
</html>