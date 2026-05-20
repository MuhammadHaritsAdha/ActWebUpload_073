<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar File</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Daftar File Hasil Upload</h2>
    <ul class="file-list">
        <?php
        $dir = "uploads/";

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $files = array_diff(scandir($dir), array('.', '..'));

        if (count($files) > 0) {
            foreach ($files as $file) {
                $filePath = $dir . $file;
                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                
                echo '<li class="file-item">';
                echo '<div class="file-info">';
                
                if ($isImage) {
                    echo '<img src="' . $filePath . '" class="file-thumbnail" alt="">';
                } else {
                    echo '<span style="font-size: 20px; color: #bca38c;">📄</span>';
                }
                
                echo '<span class="file-name">' . htmlspecialchars($file) . '</span>';
                echo '</div>';
                
                // Kumpulan Tombol Aksi (Unduh & Hapus)
                echo '<div class="action-buttons">';
                // Tombol Unduh
                echo '<a href="' . $filePath . '" download="' . htmlspecialchars($file) . '" class="btn-action btn-download">Unduh</a>';
                
                // Tombol Hapus
                echo '<form action="upload.php" method="post" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus file ini?\')" style="display:inline;">';
                echo '<input type="hidden" name="file_to_delete" value="' . htmlspecialchars($file) . '">';
                echo '<button type="submit" name="delete" class="btn-action btn-delete">Hapus</button>';
                echo '</form>';
                echo '</div>';
                
                echo '</li>';
            }
        } else {
            echo '<p style="color: #8d8478; text-align: center; font-size: 14px;">Belum ada file yang diunggah.</p>';
        }
        ?>
    </ul>

    <a href="index.html" class="btn btn-secondary" style="margin-top: 15px;">Kembali ke Unggah</a>
</div>

</body>
</html>