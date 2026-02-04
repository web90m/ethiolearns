<?php
include "config.php";

if(isset($_POST['upload'])){

    // 1️⃣ Get form data safely
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // 2️⃣ File info
    $fileName = $_FILES['file']['name'];
    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // 3️⃣ Allowed file types
    $allowed = ['mp3','wav','ogg'];
    if(!in_array($fileExt, $allowed)){
        die("Error: Only MP3, WAV, or OGG files are allowed.");
    }

    // 4️⃣ Create uploads folder if not exists
    $uploadDir = __DIR__ . "/uploads/";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    // 5️⃣ Generate unique file name
    $newName = time() . "_" . rand(1000,9999) . "." . $fileExt;
    $uploadPath = $uploadDir . $newName;

    // 6️⃣ Move uploaded file
    if(move_uploaded_file($fileTmp, $uploadPath)){
        // 7️⃣ Insert into database
        $conn->query("INSERT INTO songs (title, description, file)
                      VALUES ('$title','$description','$newName')");
        // 8️⃣ Redirect to admin dashboard
        header("Location: admin_dashboard.php");
        exit;
    } else {
        die("Upload failed. Please check folder permissions.");
    }
}
?>
