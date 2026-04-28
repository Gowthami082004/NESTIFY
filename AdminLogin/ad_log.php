<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
</head>
<body>
    <h2>Welcome,Gowthami </h2>
    <form action="" method="post">


  <label>Username</label>
  <input type="text" name="username" required><br>

  <label>Password:</label>
  <input type="password" name="password" required><br>

  <br>
  <button type="submit" name="logbtn">LogIn</button>

</body>
</html>
<?php
if (isset($_POST['logbtn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "nestify");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Check admin credentials
    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $rs = mysqli_query($conn, $sql);

    if (mysqli_num_rows($rs) == 1){
        echo "<script>alert('Login Successful');</script>";
        // Redirect to admin dashboard (example)
        echo "<script>window.location.href='';</script>";
    } 
    else {
        echo "<script>alert('Invalid Username or Password');</script>";
        echo "<script>window.location.href='ad_log.php';</script>";
    }

    mysqli_close($conn);
}
?>