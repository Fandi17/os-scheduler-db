<?php
include 'koneksi.php';

$q = mysqli_query($conn, "SELECT * FROM processes ORDER BY arrival ASC");
$base = [];
while ($r = mysqli_fetch_assoc($q)) {
    $base[] = $r;
}

if (count($base) == 0) {
    header("Location: index.php");
    exit;
}

/* ===== FUNGSI HITUNG ===== */
function hitung($data, $algo, $quantum = 2) {
    $time = 0; $res = []; $tl = [];

    foreach ($data as &$d) $d['remaining'] = $d['burst'];

    if ($algo == 'sjf')
        usort($data, fn($a,$b)=>$a['burst']<=>$b['burst']);
    if ($algo == 'priority')
        usort($data, fn($a,$b)=>$a['priority']<=>$b['priority']);

    if ($algo != 'rr') {
        foreach ($data as $p) {
            $wt = max(0, $time - $p['arrival']);
            $time += $p['burst'];
            $tat = $time - $p['arrival'];
            $res[] = ['wt'=>$wt,'tat'=>$tat];
        }
    } else {
        $q = $data;
        while (!empty($q)) {
            $p = array_shift($q);
            $exec = min($quantum, $p['remaining']);
            $time += $exec;
            $p['remaining'] -= $exec;

            if ($p['remaining'] > 0) {
                array_push($q, $p);
            } else {
                $tat = $time - $p['arrival'];
                $wt = $tat - $p['burst'];
                $res[] = ['wt'=>$wt,'tat'=>$tat];
            }
        }
    }

    $wt=0; $tat=0;
    foreach ($res as $r) {
        $wt += $r['wt'];
        $tat += $r['tat'];
    }

    return [
        'wt' => round($wt/count($res),2),
        'tat' => round($tat/count($res),2)
    ];
}

$fcfs = hitung($base, 'fcfs');
$sjf  = hitung($base, 'sjf');
$prio = hitung($base, 'priority');
$rr   = hitung($base, 'rr', 2);
?>

<!DOCTYPE html>
<html>
<head>
<title>Grafik Perbandingan</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container">
<h2>Grafik Perbandingan Algoritma</h2>

<canvas id="chartWT"></canvas>
<br>
<canvas id="chartTAT"></canvas>

<a href="index.php">⬅ Kembali</a>
</div>

<script>
const labels = ['FCFS','SJF','Priority','Round Robin'];

new Chart(document.getElementById('chartWT'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Average Waiting Time',
            data: [<?= $fcfs['wt'] ?>, <?= $sjf['wt'] ?>, <?= $prio['wt'] ?>, <?= $rr['wt'] ?>],
            backgroundColor: '#007bff'
        }]
    }
});

new Chart(document.getElementById('chartTAT'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Average Turnaround Time',
            data: [<?= $fcfs['tat'] ?>, <?= $sjf['tat'] ?>, <?= $prio['tat'] ?>, <?= $rr['tat'] ?>],
            backgroundColor: '#28a745'
        }]
    }
});
</script>

</body>
</html>
