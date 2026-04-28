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

    $room_id = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
    $guests = $_POST['guests'];
    $phone = $_POST['phone'];

    $check_in = date("Y-m-d");
    $check_out = date("Y-m-d", strtotime("+1 day"));
    $status = "Checked In";

    // 🔥 VALIDATE ROOM EXISTS
    $checkRoom = $conn->prepare("SELECT room_id FROM rooms WHERE room_id = ?");
    $checkRoom->bind_param("i", $room_id);
    $checkRoom->execute();
    $result = $checkRoom->get_result();

    if ($result->num_rows == 0) {
        die("Invalid Room Selected ❌");
    }

    // 🔥 INSERT BOOKING (SAFE)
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

    if ($stmt->execute()) {
        header("Location: my_bookings.php");
        exit();
    } else {
        die("Booking Failed ❌");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rooms | Nestify</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #1A1A1A;
    color: #FAF3E0;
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
.title {
    text-align: center;
    margin-top: 30px;
}

.rooms {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    padding: 40px;
}

.room-card {
    background: #2A2A2A;
    border-radius: 15px;
    overflow: hidden;
}

.room-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.room-info {
    padding: 15px;
}

.room-info h3 {
    color: #D4AF37;
}

.room-info button {
    width: 100%;
    padding: 10px;
    background: #D4AF37;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

/* MODAL */
.modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;

    opacity: 0;
    visibility: hidden;
    transition: 0.3s;
}

.modal.active {
    opacity: 1;
    visibility: visible;
}

.modal-content {
    background: #2A2A2A;
    padding: 30px;
    border-radius: 15px;
    width: 350px;
    text-align: center;
}

.modal-content input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}

.modal-content button {
    width: 100%;
    padding: 10px;
    background: #D4AF37;
    border: none;
}

.close {
    float: right;
    cursor: pointer;
}
</style>
</head>

<body>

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

<div class="title">
    <h1>Explore Our Rooms</h1>
</div>

<div class="rooms">

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
        <div class="room-info">
            <h3>Deluxe Room</h3>
            <p>₹2000</p>
            <button onclick="openModal(1)">Book Now</button>
        </div>
    </div>

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1560448075-bb485b067938">
        <div class="room-info">
            <h3>Sea View</h3>
            <p>₹3500</p>
            <button onclick="openModal(2)">Book Now</button>
        </div>
    </div>

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b">
        <div class="room-info">
            <h3>Luxury Suite</h3>
            <p>₹5000</p>
            <button onclick="openModal(3)">Book Now</button>
        </div>
    </div>

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267">
        <div class="room-info">
            <h3>Family Room</h3>
            <p>₹4000</p>
            <button onclick="openModal(4)">Book Now</button>
        </div>
    </div>

</div>

<!-- MODAL -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>

        <h2>Book Room</h2>

        <form method="POST">
            <input type="hidden" name="room_id" id="room_id">

            <input type="text" value="<?php echo $name; ?>" readonly>
            <input type="number" name="guests" placeholder="Guests" required>
            <input type="text" name="phone" placeholder="Phone" required>

            <button type="submit" name="book">Confirm Booking</button>
        </form>
    </div>
</div>

<script>
function openModal(id){
    document.getElementById("bookingModal").classList.add("active");
    document.getElementById("room_id").value = id;
}

function closeModal(){
    document.getElementById("bookingModal").classList.remove("active");
}

window.onclick = function(e){
    let modal = document.getElementById("bookingModal");
    if(e.target === modal){
        closeModal();
    }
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