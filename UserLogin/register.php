
<?php
session_start(); // IMPORTANT
include 'db.php';

if (isset($_POST['register'])) 
{

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    // Check existing email
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
    echo "<script>alert('Email already registered!');</script>";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hashed_password, $phone);

        if ($stmt->execute()) {

            // 🔥 AUTO LOGIN
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['name'] = $name;

            // 🔥 REDIRECT TO DASHBOARD
            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #1A1A1A;
}

/* Layout */
.container {
    display: flex;
    height: 100vh;
}

/* LEFT IMAGE SIDE */
.left {
    width: 45%;
    background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945') no-repeat center/cover;
    position: relative;
}
/* Top left logo */
.top-logo {
    position: absolute;
    top: 20px;
    left: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: #D4AF37;
    font-weight: bold;
    font-size: 18px;
    
}

.top-logo img {
    border-radius: 50%;
    width: 60px;
    height: 60px;
    justify-content: center;
    filter: drop-shadow(0 0 8px rgba(11, 10, 6, 0.6));
    z-index: 100;
}
/* Dark overlay + text */
.overlay  {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(11, 11, 11, 0.5);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: #F5E6C8;
    text-align: center;
}

.overlay span {
    font-size: 50px;
    font-weight: bold;
    letter-spacing: 1px;
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    background: linear-gradient(135deg, #d6af2e, #F5E6C8);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}

.overlay h1 {
    font-size: 40px;
    color: #dfce95;
}


.overlay p {
    font-size: 18px;
}

/* RIGHT FORM SIDE */
.right {
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* FORM CARD */
.box {
    width: 350px;
    padding: 35px;
    background: linear-gradient(145deg, #2A2A2A, #1F1F1F);
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(212,175,55,0.2);
    border: 1px solid rgba(212,175,55,0.2);
    color: #FAF3E0;
}

/* Heading */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #D4AF37;
}

/* Inputs */
.field {
    position: relative;
    margin: 25px 0;
}

.field input {
    width: 100%;
    padding: 15px;
    border-radius: 10px;
    border: none;
    background: #1A1A1A;
    color: #FAF3E0;
}

.field label {
    position: absolute;
    top: 12px;
    left: 12px;
    color: #F5E6C8;
    transition: 0.3s;
}

.field input:focus + label,
.field input:valid + label {
    top: -18px;
    font-size: 12px;
    color: #D4AF37;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #D4AF37, #F59E0B);
    color: black;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    box-shadow: 0 0 15px rgba(245,158,11,0.6);
    transition: 0.4s;
    font-size: large
}

/* Message */
.msg {
    text-align: center;
    margin-top: 10px;
    color: #F59E0B;
}

/* Links */
a {
    color: #D4AF37;
}
a:hover {
    color: #F5E6C8;
}

/* 📱 MOBILE RESPONSIVE */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }

    .left {
        height: 40vh;
        width: 100%;
    }

    .right {
        width: 100%;
        height: 60vh;
    }
}
</style>


</head>
<body>
<div class="container">

    <!-- LEFT IMAGE -->
    <div class="left">

    <!-- TOP LOGO -->
    <div class="top-logo">
        <img src="NestifyLogo.jpeg" alt="Nestify Logo">
    
    </div>

    <div class="overlay">
        <span>NESTIFY</span>
        <h1>Experience Luxury Stay</h1>
        <p>Book premium rooms with comfort & elegance</p>
    </div>

</div>
    <!-- RIGHT FORM -->
    <div class="right">
        <div class="box">

            <h2>Register</h2> <!-- change to Login in login.php -->

            <form method="POST">

                <div class="field">
                    <input type="text" name="name" required>
                    <label>Name</label>
                </div>
                <div class="field">
    <input type="text" name="phone" required>
    <label>Phone Number</label>
</div>
                <div class="field">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="field">
                    <input type="password" id="password" name="password" minlength="8" maxlength="8" required>
                    <label>Password (8 characters) </label>
                </div>
                 <div class="field">
                    <input type="password" id="cpassword" name="cpassword" minlength="8" maxlength="8" required>
                    <label>Confirm Password </label>
                </div>
                <button type="submit" name="register">Register</button>
            </form>
            <span> </span>
            <p style="text-align:center;">
                Already have an account?
                <a href="ulogin.php">Login</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>