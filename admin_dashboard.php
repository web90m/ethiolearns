<?php
include "config.php";
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>

<h2>Admin Dashboard</h2>

<form action="upload_song.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Song Title" required>
    <textarea name="description" placeholder="Song Description"></textarea>
    <input type="file" name="file" required>
    <button name="upload">Upload</button>
</form>

<hr>

<?php
$res = $conn->query("SELECT * FROM songs");
while($s = $res->fetch_assoc()):
?>
<div class="admin-song">
    <?= $s['title'] ?>
    <a href="delete_song.php?id=<?= $s['id'] ?>">❌ Delete</a>
</div>
<?php endwhile; ?>

<a href="logout.php">Logout</a>

</body>
</html>
