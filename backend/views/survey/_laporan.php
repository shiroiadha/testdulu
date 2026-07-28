<?php
$sort = $_GET['sort'] ?? 'default';
$orderBy = "p.urutan ASC";
if ($sort == 'highest') { $orderBy = "rerata DESC"; }
elseif ($sort == 'lowest') { $orderBy = "rerata ASC"; }

$stmtLaporan = $pdo->query("SELECT p.id, p.pertanyaan, COUNT(j.id) as total_respon, AVG(j.nilai) as rerata FROM survey_pertanyaan p LEFT JOIN survey_jawaban j ON p.id = j.id_pertanyaan GROUP BY p.id ORDER BY $orderBy");
$laporanData = $stmtLaporan->fetchAll();

$stmtRerataAll = $pdo->query("SELECT AVG(nilai) as rerata_total FROM survey_jawaban");
$rerataAll = round($stmtRerataAll->fetch()['rerata_total'] ?? 0, 2);

$chartLabels = [];
$chartScores = [];
foreach ($laporanData as $row) {
    $chartLabels[] = "Q" . $row['id'] . ": " . substr($row['pertanyaan'], 0, 30) . "...";
    $chartScores[] = round($row['rerata'] ?? 0, 2);
}
?>
<div class="well well-sm" style="background:#eaf7ff; border-color:#bce8f1; margin-bottom:15px;">
  <h4 style="margin:5px 0;"><strong>Indeks Rerata Skor Keseluruhan:</strong> <span class="label label-success" style="font-size:18px;"><?= $rerataAll ?> / 5.00</span></h4>
</div>

<div class="box box-info">
  <div class="box-header with-border">
    <h3 class="box-title"><i class="fa fa-bar-chart"></i> Grafik Visualisasi Nilai IKM</h3>
  </div>
  <div class="box-body">
    <div class="form-group pull-right" style="margin-bottom: 15px;">
      <label>Urutkan Laporan & Chart:</label>
      <select class="form-control input-sm" style="width: 200px; display:inline-block;" onchange="location = this.value;">
        <option value="index.php?page=survey&sub=laporan&sort=default" <?= $sort == 'default' ? 'selected' : '' ?>>Default (Urutan Pertanyaan)</option>
        <option value="index.php?page=survey&sub=laporan&sort=highest" <?= $sort == 'highest' ? 'selected' : '' ?>>Skor Tertinggi → Terendah</option>
        <option value="index.php?page=survey&sub=laporan&sort=lowest" <?= $sort == 'lowest' ? 'selected' : '' ?>>Skor Terendah → Tertinggi</option>
      </select>
    </div>
    <div class="clearfix"></div>
    <div style="height: 300px;"><canvas id="ikmChart"></canvas></div>
  </div>
</div>

<div class="box box-primary">
  <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-table"></i> Tabel Detail Laporan IKM Per Pertanyaan</h3></div>
  <div class="box-body">
    <table class="table table-bordered table-striped">
      <thead><tr style="background:#f4f4f4;"><th style="width:50px;">ID</th><th>Butir Pertanyaan</th><th style="width:130px;">Total Respon</th><th style="width:150px;">Rerata Skor (1-5)</th></tr></thead>
      <tbody>
        <?php foreach ($laporanData as $row): ?>
        <tr><td>Q<?= $row['id'] ?></td><td><?= htmlspecialchars($row['pertanyaan']) ?></td><td><?= $row['total_respon'] ?> Masukan</td><td><span class="label label-info" style="font-size:13px;"><?= round($row['rerata'] ?? 0, 2) ?> / 5.00</span></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const ctx = document.getElementById('ikmChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{ label: 'Rerata Nilai IKM (Skala 1 - 5)', data: <?= json_encode($chartScores) ?>, backgroundColor: 'rgba(54, 162, 235, 0.6)', borderColor: 'rgba(54, 162, 235, 1)', borderWidth: 1 }]
    },
    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 5 } } }
});
</script>