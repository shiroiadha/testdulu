<?php
$host = getenv('DB_HOST') ?: 'ildis_db';
$db   = getenv('DB_NAME') ?: 'ildis_db';
$user = getenv('DB_USER') ?: 'ildis_user';
$pass = getenv('DB_PASSWORD') ?: 'SecretPassword123!';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pertanyaanAktif = $pdo->query("SELECT * FROM survey_pertanyaan WHERE aktif = '1' ORDER BY urutan ASC")->fetchAll();
} catch (PDOException $e) { $pertanyaanAktif = []; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKM - JDIH Komnas HAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; }
        .nav-link { font-weight: 500; color: #333; margin: 0 5px; }
        .nav-link.active { font-weight: bold; border-bottom: 2px solid #000; }
        .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 10px; margin-bottom: 25px; }
        .star-rating input { position: absolute; opacity: 0; width: 0; height: 0; }
        .star-rating label { font-size: 32px; color: #d3d3d3; cursor: pointer; transition: color 0.15s ease-in-out; }
        .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #ffc107 !important; }
        .btn-custom-blue { background-color: #0d6efd; border-color: #0d6efd; color: white; font-weight: 600; padding: 10px 30px; border-radius: 8px; }
    </style>
</head>
<body>

  <div class="container py-5">
    <h2 class="fw-bold text-center mb-5">Indeks Kepuasan Masyarakat JDIH Komnas HAM</h2>
    <div class="row justify-content-center">
      <div class="col-md-9">
        <div id="alertSuccess" class="alert alert-success d-none"><i class="fas fa-check-circle me-2"></i> Terima kasih! Survei IKM Anda berhasil dikirimkan.</div>
        <form id="formSurveiIKM">
          <div class="mb-4"><label class="form-label fw-bold h5">Nama</label><input type="text" name="nama" class="form-control form-control-lg" placeholder="Masukkan nama Anda"></div>

          <?php if (!empty($pertanyaanAktif)): ?>
            <?php foreach ($pertanyaanAktif as $p): ?>
              <div class="mb-4">
                <label class="form-label fw-bold h5"><?= htmlspecialchars($p['pertanyaan']) ?></label>
                <div class="star-rating">
                  <?php for ($i=5; $i>=1; $i--): ?>
                    <input type="radio" id="p<?= $p['id'] ?>-<?= $i ?>" name="Jawaban[<?= $p['id'] ?>]" value="<?= $i ?>" required><label for="p<?= $p['id'] ?>-<?= $i ?>"><i class="fas fa-star"></i></label>
                  <?php endfor; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">Tidak ada pertanyaan survei aktif saat ini.</p>
          <?php endif; ?>

          <div class="mb-5"><label class="form-label fw-bold h5">Masukan</label><textarea name="komentar" class="form-control" rows="5" placeholder="Tuliskan Masukan Disini"></textarea></div>
          <div class="text-center"><button type="submit" class="btn btn-custom-blue btn-lg">Kirim Survei</button></div>
        </form>
      </div>
    </div>
  </div>

  <script>
  document.getElementById('formSurveiIKM').addEventListener('submit', function(e) {
      e.preventDefault();
      const backendUrl = `http://${window.location.hostname}:8000/index.php`;

      fetch(backendUrl, { method: 'POST', body: new FormData(this) })
      .then(response => response.json())
      .then(data => {
          if (data.status === 'success') {
              document.getElementById('alertSuccess').classList.remove('d-none');
              this.reset(); window.scrollTo({ top: 0, behavior: 'smooth' });
          } else { alert('Gagal menyimpan: ' + data.message); }
      })
      .catch(error => alert('Terjadi kesalahan koneksi Server: ' + error));
  });
  </script>
  <script defer src="https://cdn.vercel-insights.com/v1/script.js"></script>
</body>
</html>