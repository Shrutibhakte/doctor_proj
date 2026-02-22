<?php
include "db.php";
session_start();

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = mysqli_query($conn,$sql);
  $row = mysqli_fetch_assoc($result);

  if($row && password_verify($password,$row['password'])){
    $_SESSION['user'] = $row['name'];
    $_SESSION['role'] = $row['role'];
    $_SESSION['email'] = $row['email'];
    header("Location: dashboard.php");
  } else {
    echo "Invalid login";
  }
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Login</h2>
<style>
body{
  margin:0;
  font-family:Arial, sans-serif;
  background:linear-gradient(to right,#2196f3,#e3f2fd);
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
h2{text-align:center;color:#1976d2;}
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
  background:#1976d2;
  color:white;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
button:hover{background:#0d47a1;}
a{text-decoration:none;color:#1976d2;}
.error{color:red;text-align:center;}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button name="login">Login</button>
</form>
<p style="text-align:center;">New user? <a href="register.php">Register</a></p>
</div>

</form>
</body>
</html>