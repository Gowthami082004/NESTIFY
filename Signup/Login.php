<?php
session_start();
if(!isset($_POST['fullname']))
{
  header("Location:IndexLogin.php");
  exit;
}
if(isset($_GET['logout']))
{
    session_unset();
    session_destroy();
    header("Location:IndexLogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $_SESSION["valuser"]="Admin@Gow08";
        $_SESSION["valpassword"]="Kharvi123";

        if(($_SESSION['fullname']=$_SESSION["valuser"])and ($_SESSION['password']=$_SESSION["valpassword"]))
        {
            echo"<h2>Welcome! ".$_SESSION['fullname'] ."You're Logged In..</h2>";
            echo"<a href='SignIn.php?logout=true'>Logout</a>";
        }
        else
        {
            echo"<script>alert('Invalid User❌');
            window.location.href='SignIn.php';</script>";
        }
    ?>
</body>
</html>