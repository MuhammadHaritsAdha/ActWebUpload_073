<?php
$target_dir = "uploads/";

// Pastikan folder uploads tersedia
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// -------------------------------------------------------------
// LOGIKA 1: PROSES HAPUS FILE
// -------------------------------------------------------------
if (isset($_POST["delete"]) && isset($_POST["file_to_delete"])) {
    $file_to_delete = basename($_POST["file_to_delete"]);
    $target_delete_file = $target_dir . $file_to_delete;

    // Proteksi keamanan dasar agar tidak menghapus file di luar folder uploads
    if (file_exists($target_delete_file) && $file_to_delete != '.' && $file_to_delete != '..') {
        if (unlink($target_delete_file)) {
            echo "<script>alert('Berkas berhasil dihapus!'); window.location.href='list-file.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus berkas.'); window.location.href='list-file.php';</script>";
        }
    } else {
        echo "<script>alert('Berkas tidak ditemukan.'); window.location.href='list-file.php';</script>";
    }
    exit;
}

// -------------------------------------------------------------
// LOGIKA 2: PROSES UNGGAH FILE
// -------------------------------------------------------------
if (isset($_POST["submit"])) {
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;

    // Periksa apakah berkas sudah ada
    if (file_exists($target_file)) {
        echo "<script>alert('Maaf, berkas sudah ada.'); window.location.href='index.html';</script>";
        $uploadOk = 0;
        exit;
    }

    // Periksa ukuran berkas (Maksimal 500KB)
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        echo "<script>alert('Maaf, berkas Anda terlalu besar (Maksimal 500KB).'); window.location.href='index.html';</script>";
        $uploadOk = 0;
        exit;
    }

    // Eksekusi pemindahan file dari temporary ke target folder
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            // Jika sukses upload, langsung arahkan user ke halaman daftar file
            echo "<script>alert('Berkas berhasil diunggah.'); window.location.href='list-file.php';</script>";
        } else {
            echo "<script>alert('Maaf, terjadi kesalahan saat mengunggah berkas.'); window.location.href='index.html';</script>";
        }
    }
    exit;
}
?>