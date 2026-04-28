
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <h2>Welcome! Register Here,</h2>
    <form action="SignIn.php" method="post">

  <label>Username:</label>
  <input type="text" name="fullname" required><br>

  <label>Adress:</label>
  
  <input type="text" name="adress" required><br>

  <label>Gender:</label>
  <input type="text" name="gender" required><br>

  <label>Email:</label>
  <input type="email" name="email" required><br>

  <label>Password:</label>
  <input type="password" name="password" required><br>

  <label>Confirm Password:</label>
  <input type="password" name="cpassword" required><br>

  <label>
    <input type="checkbox" required> I agree to the Terms & Conditions </label>
<br>
  <button type="submit" name="regbtn">Register</button>
  <a href="IndexLogin.php">Login</a>If already have an account<br>
</form>
</body>
</html>

<?php
if(isset($_POST['regbtn']))
{
$name=$_POST['fullname'];
$adress=$_POST['adress'];
$gender=$_POST['gender'];
$email=$_POST['email'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];

if(isset($_POST['regbtn']))
{
  $error=array();
  if(empty('$name'))
    $error[]="Enter Your Full Name";

  if(empty('$adress'))
    $error[]="Enter Adress";

  if(empty('$gender'))
    $error[]="Enter Gender";

  if(empty('$email'))
    $error[]="Enter Email";

  if(empty('$password'))
    $error[]="Enter your Password";

  if(empty('$cpassword'))
    $error[]="Confirm your Password";

  if ($password !== $cpassword)
     $error[] = "Passwords do not match";

if(empty($error))
{
  $con=@mysqli_connect('localhost','root','','nestify');
  $qry="insert into customer
  value('".$name."','".$adress."','".$gender."','".$email."','".$password."','".$cpassword."')";
  $rs=mysqli_query($con,$qry);
  if($rs)
  {
    echo"<script>alert(' Resgistered Succesfully');</script>";
    echo"<script>window.location.href='signIn.html';</script>";
  }
}
else
  {
    $msg="";
    foreach($error as $er)
        $msg=$msg."\\n".$er;
    echo"<script>alert('$msg');</script>";
    echo"<script>window.location.href='signIn.html';</script>";
  }
}
}
?>

