<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ulogin.php");
    exit();
}

$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

/* RESET */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    letter-spacing: 0.3px;
}
h1, h2, h3, .logo {
    font-family: 'Playfair Display', serif;
    letter-spacing: 1px;
}


/* THEME VARIABLES */
:root {
    --bg: #1A1A1A;
    --card: #2A2A2A;
    --text: #FAF3E0;
    --gold: #D4AF37;
}

/* LIGHT MODE */
.light-mode {
    --bg: #ffffff;
    --card: #ffffff;
    --text: #000;
    --gold: #b8962e;
}

/* APPLY THEME */
body {
    background: var(--bg);
    color: var(--text);
    transition: 0.3s;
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

.light-mode .navbar {
    background: rgba(255,255,255,0.8);
}

.light-mode .nav-links a {
    color: #000 !important;
}
/* HERO */
.hero {
    height: 80vh;
    background: url('https://images.unsplash.com/photo-1501117716987-c8e1ecb2101c') center/cover;
    position: relative;
    overflow: hidden;
}
.hero-video {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: translate(-50%, -50%);
    z-index: 0;
}
.hero-logo {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin-bottom: 15px;
    object-fit: cover;
    box-shadow: 0 0 20px rgba(212,175,55,0.6);
    animation: floatLogo 3s ease-in-out infinite;
}

/* subtle floating animation */
@keyframes floatLogo {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
    100% { transform: translateY(0px); }
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: #F5E6C8;
    text-align: center;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    backdrop-filter: blur(2px);
    z-index: 1;
}
.hero h2 {
    font-size: 60px;
    background: linear-gradient(135deg, #D4AF37, #F5E6C8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-family: 'Playfair Display', serif;
    font-size: 65px;
    letter-spacing: 2px;
}

.hero-btn {
    margin-top: 20px;
    padding: 12px 25px;
    border-radius: 10px;
    border: 1px solid #D4AF37;
    background: transparent;
    color: #D4AF37;
    cursor: pointer;
}

.hero-btn:hover {
    background: #D4AF37;
    color: black;
}


/* LUXURY SECTION */
.luxury-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 80px 60px;
    background: #063d2f; /* deep green like your design */
    gap: 50px;
    flex-wrap: wrap;
}

/* TEXT SIDE */
.luxury-content {
    flex: 1;
    color: #7fffd4;
}

.luxury-content h2 {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    line-height: 1.3;
    margin-bottom: 20px;
    color: #7fffd4;
}

.luxury-content p {
    font-size: 15px;
    color: #d6f5ec;
    line-height: 1.8;
    max-width: 400px;
}

/* IMAGE SIDE */
.luxury-image {
    flex: 1;
    display: flex;
    justify-content: center;
}

.luxury-image img {
    width: 350px;
    height: 350px;
    object-fit: cover;

    /* Curved Canva-style shape */
    border-radius: 50% 20% 50% 20%;

    box-shadow: 0 10px 30px rgba(0,0,0,0.5);

    transition: 0.4s;
}

/* HOVER EFFECT */
.luxury-image img:hover {
    transform: scale(1.05);
}

/* LIGHT MODE */
.light-mode .luxury-section {
    background: #f5f5f5;
}

.light-mode .luxury-content h2 {
    color: #1A1A1A;
}

.light-mode .luxury-content p {
    color: #7e7737;
}

/* ACCOMMODATION SECTION */
.accommodation-section {
    background: #e6a4c4; /* soft pink */
    padding: 80px 40px;
    text-align: center;
}

/* TITLE */
.accommodation-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    margin-bottom: 50px;
    color: #1A1A1A;
}

/* GRID */
.accommodation-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

/* CARD */
.acc-card {
    width: 280px;
    transition: 0.4s;
}

/* IMAGE */
.acc-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
}

/* TEXT */
.acc-meta {
    font-size: 11px;
    margin-top: 10px;
    letter-spacing: 1px;
    color: #333;
}

.acc-card h3 {
    font-family: 'Playfair Display', serif;
    margin: 10px 0;
    font-size: 20px;
    color: #1A1A1A;
}

.acc-card span {
    font-size: 13px;
    color: #444;
}

/* HOVER EFFECT */
.acc-card:hover {
    transform: translateY(-10px) scale(1.05);
}

.acc-card:hover img {
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

/* LIGHT MODE FIX */
.light-mode .accommodation-section {
    background: #f8c8dc;
}
/* SEARCH */
.search-bar {
    text-align: center;
    margin: 30px;
}

.search-bar input {
    width: 50%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: var(--card);
    color: var(--text);
}

/* CATEGORY */
.categories {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.cat {
    padding: 10px 20px;
    border-radius: 20px;
    background: var(--card);
    cursor: pointer;
    transition: 0.3s;
}

.cat:hover {
    background: linear-gradient(135deg, #D4AF37, #F59E0B);
    color: black;
    transform: scale(1.1);
}

/* ROOMS GRID */
.rooms {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    padding: 50px;
}

/* ROOM CARD */
.room-card {
    border-radius: 15px;
    overflow: hidden;
    background: var(--card);
    transition: 0.4s;
}

.room-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(212,175,55,0.3);
    border: 1px solid var(--gold);
}

.room-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.room-info {
    padding: 15px;
}

.room-info h3 {
    color: var(--gold);
    font-family: 'Playfair Display', serif;
    font-size: 20px;
}

.room-info p {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
}

.room-info button {
    width: 100%;
    padding: 10px;
    background: linear-gradient(135deg, #D4AF37, #F59E0B);
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

/* OFFERS */
.offers {
    background: #0b5d46;
    padding: 60px;
    text-align: center;
}

.offer-grid {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin-top: 30px;
}

.offer-card {
    width: 250px;
    transition: 0.3s;
}

.offer-card img {
    width: 100%;
    border-radius: 15px;
}

.offer-card:hover {
    transform: scale(1.05);
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 20px;
    color: gray;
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

<!-- HERO -->
<div class="hero">
    <!-- 🎥 ADD VIDEO HERE -->
    <video autoplay muted loop playsinline class="hero-video">
        <source src="Background.mp4" type="video/mp4">
    </video>

    <div class="hero-overlay">
        <h1>Welcome to</h1>
        <img src="NestifyLogo.jpeg" class="hero-logo">
        <h2>Nestify Hotel</h2>
        <p>Luxury Stay Experience</p>
        <a href="room.php">
        <button class="hero-btn">Explore Rooms</button>
        </a>
    </div>
</div>
<!-- LUXURY SECTION -->
<div class="luxury-section">

    <div class="luxury-content">
        <h2>Welcome to your luxurious home away from home</h2>

        <p>
            Experience comfort, elegance, and unforgettable stays at Nestify. 
            Our rooms are designed to give you a perfect blend of luxury and warmth, 
            making every moment of your stay truly special.
        </p>
    </div>

    <div class="luxury-image">
        <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
    </div>

</div>

<!-- ACCOMMODATIONS SECTION -->
<div class="accommodation-section">

    <h2>Accommodations</h2>

    <div class="accommodation-grid">

        <div class="acc-card">
            <img src="https://images.unsplash.com/photo-1560448075-bb485b067938">
            <p class="acc-meta">2 ADULTS | 1 CHILD</p>
            <h3>Deluxe Room</h3>
            <span>from ₹2000 / night</span>
        </div>

        <div class="acc-card">
            <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
            <p class="acc-meta">2 ADULTS | 1 CHILD</p>
            <h3>Sea View Room</h3>
            <span>from ₹3500 / night</span>
        </div>

        <div class="acc-card">
            <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b">
            <p class="acc-meta">4 ADULTS | 2 CHILDREN</p>
            <h3>Luxury Suite</h3>
            <span>from ₹5000 / night</span>
        </div>

    </div>

</div>
<!-- SEARCH -->
<div class="search-bar">
    <input type="text" placeholder="Search rooms...">
</div>

<!-- CATEGORY -->
<div class="categories">
    <div class="cat">All</div>
    <div class="cat">Deluxe</div>
    <div class="cat">Suite</div>
    <div class="cat">Luxury</div>
</div>

<!-- ROOMS -->
<div class="rooms">

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
        <div class="room-info">
            <h3>Deluxe Room</h3>
            <p>₹2000 / night</p>
            <button>Book Now</button>
        </div>
    </div>

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1560448075-bb485b067938">
        <div class="room-info">
            <h3>Sea View</h3>
            <p>₹3500 / night</p>
            <button>Book Now</button>
        </div>
    </div>

    <div class="room-card">
        <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b">
        <div class="room-info">
            <h3>Luxury Suite</h3>
            <p>₹5000 / night</p>
            <button>Book Now</button>
        </div>
    </div>

</div>

<!-- OFFERS -->
<div class="offers">
    <h2>Promos & Offers</h2>

    <div class="offer-grid">
        <div class="offer-card">
            <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1">
            <h3>Early Bird</h3>
        </div>

        <div class="offer-card">
            <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
            <h3>Stay 5 Nights</h3>
        </div>

        <div class="offer-card">
            <img src="https://images.unsplash.com/photo-1560448075-bb485b067938">
            <h3>Members Club</h3>
        </div>
    </div>
</div>

<div class="footer">
    © 2026 Nestify Hotel
</div>

<!-- THEME JS -->
<script>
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