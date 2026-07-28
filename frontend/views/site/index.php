<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - JDIH Komnas HAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; background-color: #f8f9fa; }
        .nav-link { font-weight: 500; color: #333; margin: 0 5px; }
        .nav-link.active { font-weight: bold; border-bottom: 2px solid #000; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; padding: 80px 0; border-radius: 15px; margin-top: 20px; }
        .feature-card { transition: transform 0.2s; border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

  <!-- Konten Utama -->
  <div class="container mb-5">
    <!-- Hero Banner -->
    <div class="hero-section text-center px-4">
      <h1 class="display-5 fw-bold mb-3">Portal JDIH Komnas HAM</h1>
      <p class="lead mb-4" style="max-width: 700px; margin: 0 auto;">Wadah informasi, katalog, dan dokumentasi instrumen hukum serta hak asasi manusia yang terpadu dan mudah diakses oleh publik.</p>
      <div class="d-flex justify-content-center gap-3">
        <a href="#" class="btn btn-light btn-lg px-4 fw-semibold text-primary"><i class="fas fa-search me-2"></i>Cari Dokumen</a>
        <a href="survey.php" class="btn btn-outline-light btn-lg px-4 fw-semibold"><i class="fas fa-poll me-2"></i>Isi Survei IKM</a>
      </div>
    </div>

    <!-- Pilihan Layanan -->
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="card feature-card h-100 p-4 text-center bg-white">
          <div class="card-body">
            <div class="mb-3 text-primary"><i class="fas fa-book-open fa-3x"></i></div>
            <h4 class="card-title fw-bold">Dokumen Hukum</h4>
            <p class="card-text text-muted">Akses koleksi peraturan, undang-undang, dan monografi terkait HAM secara lengkap dan gratis.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card feature-card h-100 p-4 text-center bg-white">
          <div class="card-body">
            <div class="mb-3 text-primary"><i class="fas fa-gavel fa-3x"></i></div>
            <h4 class="card-title fw-bold">Produk Hukum</h4>
            <p class="card-text text-muted">Pantau pembentukan peraturan internal dan standar operasional prosedur di lingkungan Komnas HAM.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card feature-card h-100 p-4 text-center bg-white">
          <div class="card-body">
            <div class="mb-3 text-warning"><i class="fas fa-star fa-3x"></i></div>
            <h4 class="card-title fw-bold">Survei Kepuasan (IKM)</h4>
            <p class="card-text text-muted">Bantu kami meningkatkan kualitas layanan publik dengan mengisi survei Indeks Kepuasan Masyarakat.</p>
            <a href="survey.php" class="btn btn-primary mt-2 btn-sm px-3">Mulai Survei &rarr;</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="https://cdn.vercel-insights.com/v1/script.js"></script>
</body>
</html>