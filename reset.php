<?php
include 'koneksi.php';

/* hapus semua proses */
mysqli_query($conn, "TRUNCATE TABLE processes");

/* kembali ke halaman utama */
header("Location: index.php");
exit;
