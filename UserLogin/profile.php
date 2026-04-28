<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ulogin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// FETCH USER DETAILS
$user = $conn->query("SELECT * FROM users WHERE user_id='$user_id'")->fetch_assoc();

// FETCH BOOKINGS + ROOM DETAILS
$query = "SELECT b.*, r.room_type, r.price 
          FROM bookings b
          JOIN rooms r ON b.room_id = r.room_id
          WHERE b.user_id='$user_id'";

$result = $conn->query($query);

// ROOM IMAGES
$room_images = [
    1 => "https://images.unsplash.com/photo-1505691938895-1758d7feb511",
    2 => "https://images.unsplash.com/photo-1560448075-bb485b067938",
    3 => "https://images.unsplash.com/photo-1582719478250-c89cae4dc85b",
    4 => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267"
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile | Nestify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&family=Playfair+Display&display=swap" rel="stylesheet">

<style>

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #1A1A1A;
    color: #FAF3E0;
    transition: 0.3s;
}

/* LIGHT MODE */
.light {
    background: #ffffff;
    color: #000;
}

/* NAVBAR */
.navbar {
    position: sticky;
    top: 0;
    display: flex;
    justify-content: space-between;
    padding: 15px 40px;
    background: rgba(20,20,20,0.6);
    backdrop-filter: blur(12px);
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img {
    width: 40px;
    border-radius: 50%;
}

.nav-links a {
    margin: 0 10px;
    color: #F5E6C8;
    text-decoration: none;
}

.nav-links a:hover {
    color: #D4AF37;
}

.logout { color: red; }

.nav-right {
    display: flex;
    gap: 10px;
    align-items: center;
}

/* PROFILE */
.profile {
    max-width: 900px;
    margin: 30px auto;
    background: #2A2A2A;
    padding: 25px;
    border-radius: 15px;
}

.info {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 15px;
}

.info div {
    background: #1F1F1F;
    padding: 10px;
    border-radius: 8px;
}

/* BOOKINGS */
.bookings {
    max-width: 1000px;
    margin: 30px auto;
}

.booking-card {
    display: flex;
    gap: 20px;
    background: #2A2A2A;
    margin-bottom: 20px;
    border-radius: 15px;
    overflow: hidden;
}

.booking-card img {
    width: 250px;
}

.details {
    padding: 15px;
}

.status {
    padding: 5px 10px;
    border-radius: 20px;
    color: white;
}

.checkedin { background: green; }
.checkedout { background: gray; }
.cancelled { background: red; }

button {
    padding: 5px 10px;
    cursor: pointer;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <img src="NestifyLogo.jpeg">
        <b>NESTIFY</b>
    </div>

    <div class="nav-links">
        <a href="dashboard.php">Home</a>
        <a href="room.php">Rooms</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="nav-right">
        <!-- ✅ FIXED HERE -->
        <span>👋 <?php echo $user['name']; ?></span>
        <button onclick="toggleTheme()">🌙</button>
    </div>

</div>

<!-- PROFILE -->
<div class="profile">
    <h2>My Profile</h2>

    <div class="info">
        <div><b>User ID:</b> <?php echo $user['user_id']; ?></div>
        <div><b>Name:</b> <?php echo $user['name']; ?></div>
        <div><b>Email:</b> <?php echo $user['email']; ?></div>
        <div><b>Phone:</b> <?php echo $user['phone'] ?? "Not Provided"; ?></div>
    </div>
</div>

<!-- BOOKINGS -->
<div class="bookings">
    <h2 style="text-align:center;">My Bookings</h2>

    <?php if ($result->num_rows > 0) { 
        while($row = $result->fetch_assoc()) {

        $statusClass = strtolower(str_replace(" ", "", $row['status']));
    ?>

    <div class="booking-card">
        <img src="<?php echo $room_images[$row['room_id']] ?? ''; ?>">

        <div class="details">
            <h3><?php echo $row['room_type']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>
            <p>Guests: <?php echo $row['guests']; ?></p>
            <p>Phone: <?php echo $row['phone']; ?></p>
            <p>Check-in: <?php echo $row['check_in']; ?></p>
            <p>Check-out: <?php echo $row['check_out']; ?></p>

            <span class="status <?php echo $statusClass; ?>">
                <?php echo $row['status']; ?>
            </span>
        </div>
    </div>

    <?php } } else { ?>

    <h3 style="text-align:center;color:gray;">No bookings yet 😔</h3>

    <?php } ?>

</div>

<script>
function toggleTheme(){
    document.body.classList.toggle("light");
}
</script>

</body>
</html>