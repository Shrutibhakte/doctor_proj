<?php
include "db.php";

if(isset($_POST['register'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
  mysqli_query($conn,$sql);
  header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Register</h2>
<style>
body{
  margin:0;
  font-family:Arial, sans-serif;
  background:linear-gradient(to right,#4caf50,#e8f5e9);
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.box{
  background:white;
  padding:30px;
  border-radius:10px;
  width:350px;
  box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
h2{text-align:center;color:#2e7d32;}
input{
  width:100%;
  padding:10px;
  margin:10px 0;
  border-radius:5px;
  border:1px solid #ccc;
}
button{
  width:100%;
  padding:10px;
  background:#2e7d32;
  color:white;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
button:hover{background:#1b5e20;}
a{text-decoration:none;color:#2e7d32;}
</style>
</head>
<body>

<div class="box">
<h2>Register</h2>
<form method="post">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button name="register">Register</button>
</form>
<p style="text-align:center;">Already have account? <a href="login.php">Login</a></p>
</div>

</body>
</html>