<?php
$stmtSurvei = $pdo->query("SELECT s.*, COUNT(j.id) as total_jawaban FROM survey s LEFT JOIN survey_jawaban j ON s.id = j.id_survey GROUP BY s.id ORDER BY s.created_at DESC");
$hasilSurvei = $stmtSurvei->fetchAll();
?>
<div class="box box-primary">
  <div class="box-header bg-blue-header">
    <h3 class="box-title" style="font-size:16px;"><i class="fa fa-users"></i> Data Hasil Masuk (`survey` & `survey_jawaban`)</h3>
  </div>
  <div class="box-body">
    <table class="table table-bordered table-hover">
      <thead>
        <tr style="background:#f4f4f4;">
          <th style="width:40px;">No</th>
          <th>ID Survey</th>
          <th>Nama Responden</th>
          <th>Masukan / Komentar</th>
          <th>Waktu Pengisian</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($hasilSurvei)): ?>
          <?php foreach ($hasilSurvei as $index => $row): ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><code>SRV-<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></code></td>
            <td><b><?= htmlspecialchars($row['nama']) ?></b></td>
            <td><?= htmlspecialchars($row['komentar'] ?? '-') ?></td>
            <td><?= $row['created_at'] ?></td>
            <td><span class="label label-primary">Lengkap (<?= $row['total_jawaban'] ?> Jawaban)</span></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-muted">Belum ada data survei masuk.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>