<?php

$target_dir = "uploads/";

// Membuat folder uploads jika belum ada
if (!file_exists($target_dir)) {

    mkdir($target_dir, 0777, true);
}

$file_name = time() . "_" . basename($_FILES["fileToUpload"]["name"]);

$target_file = $target_dir . $file_name;

// Ambil tipe file
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Format yang diperbolehkan
$allowed = ["jpg", "jpeg", "png", "gif", "webp"];

// Validasi gambar
if (!in_array($imageFileType, $allowed)) {

    echo "
    <script>
        alert('Hanya gambar JPG, PNG, JPEG, GIF, WEBP yang diperbolehkan!');
        window.location='index.php';
    </script>";

    exit();
}

// Upload gambar
if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {

    echo "
    <script>
        alert('Gambar berhasil diupload!');
        window.location='index.php';
    </script>";

} else {

    echo "
    <script>
        alert('Upload gambar gagal!');
        window.location='index.php';
    </script>";
}

?>