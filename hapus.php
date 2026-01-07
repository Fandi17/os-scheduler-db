<?php
include 'koneksi.php';

$pid = $_GET['pid'];
mysqli_query($conn, "DELETE FROM processes WHERE pid='$pid'");
header("Location: index.php");
