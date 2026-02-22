<?php
session_start();
include "navbar.php";

$conn = mysqli_connect("localhost","root","","doctor_db");

$doctor = $_GET['doctor'];
$specialization = $_GET['specialization'];
$hospital = $_GET['hospital'];
$location = $_GET['location'];

$sql = "SELECT * FROM doctors WHERE 1";

if($doctor!="") $sql .= " AND name LIKE '%$doctor%'";
if($specialization!="") $sql .= " AND specialization='$specialization'";
if($hospital!="") $sql .= " AND hospital LIKE '%$hospital%'";
if($location!="") $sql .= " AND location LIKE '%$location%'";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Results</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="search.css">

</head>
<body>

<div class="header">
  <h1>Doctor Search Results</h1>
</div>
<a href="index.php" class="back-line">⬅ Back to Search</a>

<div class="results">
<?php
if(mysqli_num_rows($result)>0){
  while($row = mysqli_fetch_assoc($result)){
  echo '
  <div class="card">
    <h3>'.$row['name'].'</h3>
    <p><b>Specialization:</b> '.$row['specialization'].'</p>
    <p><b>Hospital:</b> '.$row['hospital'].'</p>
    <p><b>Location:</b> '.$row['location'].'</p>
    <a href="book.php?doctor='.$row['name'].'&hospital='.$row['hospital'].'" class="book-btn">Book</a>
  </div>';

    
  }
}else{
  echo "<p>No doctor found</p>";
}
?>
</div>

</body>
</html>