<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php"); exit;
}
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO processes (pid,arrival,burst,priority) VALUES (
        '$_POST[pid]', $_POST[arrival], $_POST[burst], $_POST[priority]
    )");
    header("Location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>CPU Scheduler</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div style="text-align:right">
<a href="logout.php" class="red">Logout</a>
</div>

<h1>CPU Scheduling Simulator</h1>

<form method="post">
<input name="pid" placeholder="PID" required>
<input type="number" name="arrival" placeholder="Arrival" required>
<input type="number" name="burst" placeholder="Burst" required>
<input type="number" name="priority" placeholder="Priority" required>
<button name="tambah">Tambah</button>
</form>

<table>
<tr><th>PID</th><th>Arrival</th><th>Burst</th><th>Priority</th><th>Aksi</th></tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM processes");
while($p=mysqli_fetch_assoc($q)){
echo "<tr>
<td>$p[pid]</td><td>$p[arrival]</td><td>$p[burst]</td><td>$p[priority]</td>
<td>
<a href='edit.php?pid=$p[pid]'>Edit</a> |
<a href='hapus.php?pid=$p[pid]' onclick='return confirm(\"Hapus?\")'>Hapus</a>
</td>
</tr>";
}
?>
</table>

<form method="post" action="scheduler.php">
<select name="algo">
<option value="fcfs">FCFS</option>
<option value="rr">Round Robin</option>
</select>
<input type="number" name="quantum" placeholder="Quantum RR">
<button>Simulasi</button>
</form>

<form action="reset.php" method="post">
<button style="background:#dc3545">Reset Semua</button>
</form>

<a href="grafik.php">📊 Grafik</a>
</div>
</body>
</html>
