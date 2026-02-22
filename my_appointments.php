<?php
session_start();
include "db.php";


if(!isset($_SESSION['email'])){
  header("Location: login.php");
  exit();
}

$user_email = $_SESSION['email'];

/* CANCEL APPOINTMENT */
if(isset($_GET['cancel_id'])){
  $cancel_id = $_GET['cancel_id'];
  mysqli_query($conn,
    "UPDATE appointments 
     SET status='cancelled' 
     WHERE id='$cancel_id' AND user_email='$user_email'"
  );
  header("Location: my_appointments.php");
  exit();
}

/* FETCH USER APPOINTMENTS */
$result = mysqli_query($conn,
  "SELECT * FROM appointments 
   WHERE user_email='$user_email' 
   ORDER BY date DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Appointments</title>
<link rel="stylesheet" href="appointments.css">

</head>
<body>

<?php include "navbar.php"; ?>

<div class="appointments-page">
<h2>My Appointments</h2>

<table>
<tr>
  <th>Doctor</th>
  <th>Hospital</th>
  <th>Date</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
  while($row = mysqli_fetch_assoc($result)){
    $status = $row['status'];

    echo "<tr>
      <td>{$row['doctor_name']}</td>
      <td>{$row['hospital']}</td>
      <td>{$row['date']}</td>
      <td><span class='status {$status}'>$status</span></td>
      <td>";

    if($status == "pending" || $status == "approved"){
      echo "<a href='?cancel_id={$row['id']}' 
               onclick=\"return confirm('Cancel this appointment?')\"
               class='cancel-btn'>Cancel</a>";
    } else {
      echo "-";
    }

    echo "</td></tr>";
  }
}else{
  echo "<tr><td colspan='5'>No Appointments Found</td></tr>";
}
?>

</table>
</div>

</body>
</html>