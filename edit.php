<?php
include 'koneksi.php';
$pid=$_GET['pid'];

if(isset($_POST['update'])){
mysqli_query($conn,"UPDATE processes SET
arrival=$_POST[arrival], burst=$_POST[burst], priority=$_POST[priority]
WHERE pid='$pid'");
header("Location:index.php");
}

$p=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM processes WHERE pid='$pid'"));
?>
<form method="post">
<input value="<?= $p['arrival'] ?>" name="arrival">
<input value="<?= $p['burst'] ?>" name="burst">
<input value="<?= $p['priority'] ?>" name="priority">
<button name="update">Update</button>
</form>
