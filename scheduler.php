<?php
include 'koneksi.php';

if (!isset($_POST['algo'])) {
    header("Location: index.php");
    exit;
}

$algo = $_POST['algo'];
$quantum = isset($_POST['quantum']) ? (int)$_POST['quantum'] : 0;

$q = mysqli_query($conn, "SELECT * FROM processes ORDER BY arrival ASC");
$processes = [];

while ($row = mysqli_fetch_assoc($q)) {
    $row['remaining'] = $row['burst'];
    $processes[] = $row;
}

$count = count($processes);
if ($count == 0) {
    die("Tidak ada proses.");
}

$time = 0;
$gantt = [];
$results = [];

/* ======================
   FCFS
====================== */
if ($algo == 'fcfs') {
    foreach ($processes as $p) {
        if ($time < $p['arrival']) {
            $time = $p['arrival'];
        }

        $start = $time;
        $waiting = $start - $p['arrival'];
        $time += $p['burst'];
        $turnaround = $time - $p['arrival'];

        $gantt[] = [$p['pid'], $start, $time];
        $results[] = [
            'pid' => $p['pid'],
            'waiting' => $waiting,
            'turnaround' => $turnaround
        ];
    }
}

/* ======================
   ROUND ROBIN
====================== */
if ($algo == 'rr') {
    if ($quantum <= 0) {
        die("Quantum harus diisi untuk Round Robin");
    }

    $queue = $processes;
    while (!empty($queue)) {
        foreach ($queue as $key => &$p) {
            if ($p['arrival'] <= $time && $p['remaining'] > 0) {

                $start = $time;
                $exec = min($quantum, $p['remaining']);
                $time += $exec;
                $p['remaining'] -= $exec;

                $gantt[] = [$p['pid'], $start, $time];

                if ($p['remaining'] == 0) {
                    $turnaround = $time - $p['arrival'];
                    $waiting = $turnaround - $p['burst'];

                    $results[] = [
                        'pid' => $p['pid'],
                        'waiting' => $waiting,
                        'turnaround' => $turnaround
                    ];
                    unset($queue[$key]);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Scheduling</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .box { width:80%; margin:auto; background:white; padding:20px; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #000; padding:8px; text-align:center; }
        .gantt span {
            display:inline-block;
            padding:8px 12px;
            border:1px solid #000;
            margin-right:3px;
            background:#ddd;
        }
        a, button {
            padding:8px 12px;
            text-decoration:none;
            color:white;
            background:#007bff;
            border-radius:4px;
            margin-right:5px;
        }
    </style>
</head>
<body>

<div class="box">
<h2>HASIL CPU SCHEDULING (<?= strtoupper($algo) ?>)</h2>

<!-- GANTT -->
<h3>Gantt Chart</h3>
<div class="gantt">
<?php foreach ($gantt as $g): ?>
    <span><?= $g[0] ?> (<?= $g[1] ?> - <?= $g[2] ?>)</span>
<?php endforeach; ?>
</div>

<!-- TABEL -->
<h3>Perhitungan Waktu</h3>
<table>
<tr>
    <th>PID</th>
    <th>Waiting Time</th>
    <th>Turnaround Time</th>
</tr>

<?php
$totalWT = 0;
$totalTAT = 0;

foreach ($results as $r):
    $totalWT += $r['waiting'];
    $totalTAT += $r['turnaround'];
?>
<tr>
    <td><?= $r['pid'] ?></td>
    <td><?= $r['waiting'] ?></td>
    <td><?= $r['turnaround'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php
$avgWT = round($totalWT / count($results), 2);
$avgTAT = round($totalTAT / count($results), 2);
?>

<p><b>Average Waiting Time:</b> <?= $avgWT ?></p>
<p><b>Average Turnaround Time:</b> <?= $avgTAT ?></p>

<a href="index.php">⬅ Kembali</a>
<a href="export_pdf.php" target="_blank" style="background:#dc3545;">
📄 Export PDF
</a>

</div>

</body>
</html>
