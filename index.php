<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar Modern</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- Upload --> 
    <div class="card">

        <h1>Upload Gambar</h1>

        <form action="upload.php" method="post" enctype="multipart/form-data">

            <div class="upload-box">

                <input 
                type="file" 
                name="fileToUpload" 
                id="fileToUpload"
                accept="image/*"
                onchange="previewImage()"
                required>

                <div id="preview-container">

                    <img id="preview-image">

                    <p id="preview-name"></p>

                </div>

            </div>

            <button type="submit" name="submit">
                Upload Gambar
            </button>

        </form>

    </div>

    <!-- Gambar Uploaded -->
    <div class="card">

        <h2>Gambar Yang Sudah Diupload</h2>

        <div class="file-list">

            <?php

            $folder = "uploads/";

            if (is_dir($folder)) {

                $files = scandir($folder);

                if (count($files) > 2) {

                    foreach ($files as $file) {

                        if ($file != "." && $file != "..") {

                            $path = $folder . $file;

                            echo "<div class='file-item'>";

                            echo "<img src='$path' class='preview'>";

                            echo "<div class='file-info'>";
                            echo "<p>$file</p>";
                            echo "</div>";

                           echo "<div class='action-buttons'>";

echo '<a class="download-btn" 
href="' . $path . '" 
download>
Unduh
</a>';

echo '<a class="delete-btn" 
href="delete.php?file=' . urlencode($file) . '" 
onclick="return confirm(\'Yakin ingin menghapus gambar ini?\')">
Hapus
</a>';

echo "</div>";
                        }
                    }

                } else {

                    echo "<p class='empty'>Belum ada gambar diupload.</p>";
                }
            }

            ?>

        </div>

    </div>

</div>

<script>

function previewImage() {

    const file = document.getElementById("fileToUpload").files[0];

    const previewImage = document.getElementById("preview-image");

    const previewName = document.getElementById("preview-name");

    if(file){

        previewName.innerHTML = file.name;

        const reader = new FileReader();

        reader.onload = function(e){

            previewImage.src = e.target.result;
            previewImage.style.display = "block";
        }

        reader.readAsDataURL(file);
    }
}

</script>

</body>
</html>