<?php
session_start();
if(isset($_POST['logbtn']))
{
    $_SESSION['fullname']=$name;
    $_SESSION['email']=$email;
    $_SESSION['password']=$password;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
</head>
<body>
    <h2>Welcome,Again</h2>
    <form action="Login.php" method="post">

  <label>Username:</label>
  <input type="text" name="fullname" required><br>

  <label>Email:</label>
  <input type="email" name="email" required><br>

  <label>Password:</label>
  <input type="password" name="password" required><br>

  <br>
  <button type="submit" name="logbtn">LogIn</button>

</body>
</html>