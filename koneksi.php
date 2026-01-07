<?php
$conn = mysqli_connect("localhost", "root", "", "os_scheduler");
if (!$conn) {
    die("Koneksi gagal");
}
