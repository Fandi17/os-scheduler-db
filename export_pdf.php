<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
include 'koneksi.php';

$q=mysqli_query($conn,"SELECT * FROM processes");
$html="<h2>Hasil Scheduling</h2><table border=1 width=100%>
<tr><th>PID</th><th>Arrival</th><th>Burst</th></tr>";
while($r=mysqli_fetch_assoc($q)){
$html.="<tr><td>$r[pid]</td><td>$r[arrival]</td><td>$r[burst]</td></tr>";
}
$html.="</table>";

$pdf=new Dompdf();
$pdf->loadHtml($html);
$pdf->render();
$pdf->stream("hasil.pdf",["Attachment"=>false]);
