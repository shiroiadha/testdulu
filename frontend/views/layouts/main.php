<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'JDIH Komnas HAM' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; background-color: #f8f9fa; }
        .nav-link { font-weight: 500; color: #333; margin: 0 5px; }
        .nav-link.active { font-weight: bold; border-bottom: 2px solid #000; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; padding: 80px 0; border-radius: 15px; margin-top: 20px; }
        .feature-card { transition: transform 0.2s; border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 10px; margin-bottom: 25px; }
        .star-rating input { position: absolute; opacity: 0; width: 0; height: 0; }
        .star-rating label { font-size: 32px; color: #d3d3d3; cursor: pointer; transition: color 0.15s ease-in-out; }
        .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #ffc107 !important; }
        .btn-custom-blue { background-color: #0d6efd; border-color: #0d6efd; color: white; font-weight: 600; padding: 10px 30px; border-radius: 8px; }
    </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php?r=site/index">
        <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Komnas_HAM.png" alt="Logo" height="40" class="me-2" onerror="this.src='https://via.placeholder.com/40'">
        <div>
          <span class="fw-bold d-block" style="font-size: 0.85rem; line-height:1.2;">JARINGAN DOKUMENTASI DAN INFORMASI HUKUM</span>
          <span class="fw-bold d-block" style="font-size: 0.85rem; line-height:1.2;">KOMISI NASIONAL HAK ASASI MANUSIA</span>
        </div>
      </a>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item"><a class="nav-link <?= ($actionId ?? 'index') == 'index' ? 'active' : '' ?>" href="index.php?r=site/index">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Dokumen Hukum</a></li>
          <li class="nav-item"><a class="nav-link <?= ($actionId ?? '') == 'survey' ? 'active' : '' ?>" href="index.php?r=site/survey">IKM</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <?php 
        if ($actionId === 'survey') {
            include __DIR__ . '/../site/survey.php';
        } else {
            include __DIR__ . '/../site/index.php';
        }
    ?>
  </div>

  <footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted" style="font-size: 0.9rem;">
      <p class="mb-1"><strong>Copyright &copy; 2026 Jaringan Dokumentasi dan Informasi Hukum Komnas HAM.</strong> All rights reserved.</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="https://cdn.vercel-insights.com/v1/script.js"></script>
</body>
</html>