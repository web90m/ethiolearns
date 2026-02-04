<?php 
include "config.php";

// Get search query if submitted
$search = "";
if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Fetch songs from DB
if($search != ""){
    $songs = $conn->query("SELECT * FROM songs WHERE title LIKE '%$search%' ORDER BY id DESC");
} else {
    $songs = $conn->query("SELECT * FROM songs ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Music Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<nav>
    <h2>🎵 Music Platform</h2>
    <div>
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
        <a href="admin_login.php">Admin</a>
    </div>
</nav>

<!-- ================= SEARCH ================= -->
<section id="home" class="container">

    <form method="GET" style="grid-column:1/-1;text-align:center;margin-bottom:20px;">
        <input type="text" name="search" placeholder="Search songs..." 
               value="<?= htmlspecialchars($search) ?>" />
        <button type="submit">Search</button>
    </form>

    <div class="card" style="grid-column:1/-1;text-align:center">
        <h3>Listen & Enjoy</h3>
        <p>Click play to enjoy the latest music uploaded by admin.</p>
    </div>

<?php while($row = $songs->fetch_assoc()): ?>
    <div class="card">
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= htmlspecialchars($row['description']) ?></p>

        <audio controls preload="none">
            <source src="uploads/<?= htmlspecialchars($row['file']) ?>" type="audio/mpeg">
            Your browser does not support audio.
        </audio>
    </div>
<?php endwhile; ?>

</section>

<!-- ================= NOW PLAYING ================= -->
<div id="nowPlayingBar" style="
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#020617;
    color:#e5e7eb;
    padding:12px 20px;
    text-align:center;
    font-size:.9rem;
    display:none;
">
    ▶️ Now Playing: <span id="songTitle"></span>
</div>

<!-- ================= ABOUT ================= -->
<section id="about" class="container">
    <div class="card">
        <h3>About</h3>
        <p>
            This music platform allows users to listen to songs uploaded by admin.
            Built using HTML, CSS, JavaScript, PHP, and MySQL.
        </p>
    </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact" class="container">
    <div class="card">
        <h3>Contact</h3>
        <p>Email: support@musicplatform.com</p>
        <p>Phone: +251 900 000 000</p>
        <p>Ethiopia</p>
    </div>
</section>


<!-- ================= MODERN FOOTER ================= -->
<footer>
    <div class="footer-container">
        <p>© <?= date("Y") ?> Music Platform. All rights reserved.</p>
       
        <div class="social-links">
            <a href="https://www.facebook.com/" target="_blank" title="Facebook">
                <img src="icons/facebook.png" alt="Facebook">
            </a>
            <a href="https://t.me/" target="_blank" title="Telegram">
                <img src="icons/telegram.png" alt="Telegram">
            </a>
            <a href="https://www.youtube.com/" target="_blank" title="YouTube">
                <img src="icons/youtube.png" alt="YouTube">
            </a>
            <a href="https://www.instagram.com/" target="_blank" title="Instagram">
                <img src="icons/instagram.png" alt="Instagram">
            </a>
        </div>
    </div>
</footer>


<!-- ================= JS ================= -->
<script>
// ================= SINGLE PLAY =================
const audios = document.querySelectorAll('audio');
const nowPlayingBar = document.getElementById('nowPlayingBar');
const songTitleSpan = document.getElementById('songTitle');

audios.forEach(audio => {
    audio.addEventListener('play', () => {
        // Pause all other audios
        audios.forEach(a => { if(a !== audio) a.pause(); });

        // Show Now Playing bar
        nowPlayingBar.style.display = 'block';
        const title = audio.previousElementSibling ? audio.previousElementSibling.innerText : audio.src;
        songTitleSpan.innerText = title;
    });

    audio.addEventListener('pause', () => {
        // Hide bar if no audio is playing
        const anyPlaying = Array.from(audios).some(a => !a.paused);
        if(!anyPlaying) nowPlayingBar.style.display = 'none';
    });
});
</script>

</body>
</html>
