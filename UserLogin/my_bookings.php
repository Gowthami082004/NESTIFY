<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ulogin.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// BOOKING LOGIC
if (isset($_POST['book'])) {

    $room_id = (int)$_POST['room_id'];
    $guests = (int)$_POST['guests'];
    $phone = $_POST['phone'];

    $check_in = date("Y-m-d");
    $check_out = date("Y-m-d", strtotime("+1 day"));
    $status = "Checked In";

    // CHECK ROOM AVAILABILITY
    $check = $conn->prepare("SELECT * FROM bookings WHERE room_id=? AND status='Checked In'");
    $check->bind_param("i", $room_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        echo "<script>alert('Room already booked!');</script>";
    } else {

        $stmt = $conn->prepare("INSERT INTO bookings 
        (user_id, room_id, check_in, check_out, guests, phone, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iississ",
            $user_id,
            $room_id,
            $check_in,
            $check_out,
            $guests,
            $phone,
            $status
        );

        $stmt->execute();
        header("Location: my_bookings.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rooms | Nestify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:Poppins;
background:#1A1A1A;
color:#fff;
}

/* GLASS NAVBAR */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 15px 40px;

    background: rgba(20, 20, 20, 0.6);
    backdrop-filter: blur(12px);

    border-bottom: 1px solid rgba(212,175,55,0.3);
}

/* LOGO */
.logo {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: bold;
    background: linear-gradient(135deg, #D4AF37, #F5E6C8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: flex;
    align-items: center;
    gap: 10px;
}
.logo img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 0 10px rgba(212,175,55,0.6);
}

.logo span {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    background: linear-gradient(135deg, #D4AF37, #F5E6C8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
/* NAV LINKS */
.nav-links {
    display: flex;
    gap: 30px;
}

.nav-links a {
    text-decoration: none;
    color: var(--text);
    font-weight: 500;
    position: relative;
    transition: 0.3s;
     font-family: 'Poppins', sans-serif;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* UNDERLINE ANIMATION */
.nav-links a::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: -6px;
    left: 0;
    background: linear-gradient(135deg, #D4AF37, #F59E0B);
    transition: 0.3s;
}
#themeToggle {
    padding: 6px 12px;
    border-radius: 10px;
    border: none;
    cursor: pointer;

    background: linear-gradient(135deg, #D4AF37, #F59E0B);
    color: black;
    font-weight: bold;

    transition: 0.3s;
}

#themeToggle:hover {
    transform: scale(1.1);
    box-shadow: 0 0 10px rgba(212,175,55,0.6);
}
.nav-links a:hover::after {
    width: 100%;
}

/* HOVER EFFECT */
.nav-links a:hover {
    color: #D4AF37;
    transform: translateY(-2px);
}

/* LOGOUT SPECIAL */
.logout {
    color: #ff6b6b !important;
}

.logout:hover {
    color: red !important;
}

/* RIGHT SIDE */
.nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* USER NAME */
.user {
    font-weight: 500;
}

/* THEME BUTTON */
#themeToggle {
    padding: 6px 12px;
    border-radius: 10px;
    border: none;
    cursor: pointer;

    background: linear-gradient(135deg, #D4AF37, #F59E0B);
    color: black;
    font-weight: bold;

    transition: 0.3s;
}

#themeToggle:hover {
    transform: scale(1.1);
    box-shadow: 0 0 10px rgba(212,175,55,0.6);
}
/* TITLE */
.title{
text-align:center;
margin-top:20px;
}

/* ROOMS */
.rooms{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
padding:40px;
}

.room-card{
background:#2A2A2A;
padding:20px;
border-radius:12px;
text-align:center;
transition:0.3s;
}

.room-card:hover{
transform:translateY(-5px);
}

/* BUTTON */
button{
padding:10px;
width:100%;
border:none;
border-radius:6px;
cursor:pointer;
background:linear-gradient(135deg,#D4AF37,#F59E0B);
font-weight:bold;
}

button:disabled{
background:gray;
}

/* MODAL */
.modal{
position:fixed;
inset:0;
background:rgba(0,0,0,0.6);
backdrop-filter:blur(8px);
display:flex;
align-items:center;
justify-content:center;
opacity:0;
visibility:hidden;
transition:0.3s;
}

.modal.active{
opacity:1;
visibility:visible;
}

.modal-box{
background:#2A2A2A;
padding:25px;
border-radius:10px;
width:320px;
text-align:center;
}

.modal-box input{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:6px;
}

.close-btn{
margin-top:10px;
background:red;
color:white;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <img src="NestifyLogo.jpeg" alt="logo">
        <span>NESTIFY</span>
    </div>

    <div class="nav-links">
        <a href="dashboard.php">Home</a>
        <a href="room.php">Rooms</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="nav-right">
        <span class="user">👋 <?php echo $name; ?></span>
        <button id="themeToggle">🌙</button>
    </div>

</div>

<!-- TITLE -->
<div class="title">
    <h1>Explore Our Rooms</h1>
</div>

<!-- ROOMS -->
<div class="rooms">

<?php
$rooms = $conn->query("SELECT * FROM rooms");
while($r = $rooms->fetch_assoc()){

    $check = $conn->query("SELECT * FROM bookings WHERE room_id=".$r['room_id']." AND status='Checked In'");
?>

<div class="room-card">
    <h3><?php echo $r['room_type']; ?></h3>
    <p>₹<?php echo $r['price']; ?></p>
    <p>Capacity: <?php echo $r['capacity']; ?></p>

    <?php if($check->num_rows > 0){ ?>
        <button disabled>Booked</button>
    <?php } else { ?>
        <button onclick="openModal(<?php echo $r['room_id']; ?>)">Book Now</button>
    <?php } ?>
</div>

<?php } ?>

</div>

<!-- MODAL -->
<div id="modal" class="modal">
<div class="modal-box">

    <h3>Book Room</h3>

    <form method="POST">
        <input type="hidden" name="room_id" id="room_id">

        <input type="number" name="guests" placeholder="Guests" required>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <button name="book">Confirm Booking</button>
    </form>

    <button class="close-btn" onclick="closeModal()">Close</button>

</div>
</div>

<script>
function openModal(id){
    document.getElementById("modal").classList.add("active");
    document.getElementById("room_id").value = id;
}

function closeModal(){
    document.getElementById("modal").classList.remove("active");
}

document.addEventListener("DOMContentLoaded", function () {

    const btn = document.getElementById("themeToggle");

    btn.onclick = () => {
        document.body.classList.toggle("light-mode");

        if (document.body.classList.contains("light-mode")) {
            localStorage.setItem("theme", "light");
            btn.textContent = "☀️";
        } else {
            localStorage.setItem("theme", "dark");
            btn.textContent = "🌙";
        }
    };

    if (localStorage.getItem("theme") === "light") {
        document.body.classList.add("light-mode");
        btn.textContent = "☀️";
    }
});

</script>

</body>
</html>