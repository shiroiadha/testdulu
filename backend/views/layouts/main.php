<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ILDIS Admin - <?= ucfirst($page ?? 'Dashboard') ?></title>
    <!-- Bootstrap 3, AdminLTE v2 & FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        html, body { height: 100%; margin: 0; padding: 0; font-family: 'Source Sans Pro', 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #ecf0f5; }
        .wrapper { display: flex; flex-direction: column; min-height: 100vh; position: relative; overflow-x: hidden; }
        .main-header { background-color: #dd4b39; height: 50px; flex-shrink: 0; z-index: 1030; }
        .main-sidebar { width: 230px; background-color: #222d32; position: absolute; top: 50px; bottom: 0; left: 0; z-index: 810; min-height: calc(100% - 50px); }
        .content-wrapper { margin-left: 230px; padding: 15px; background-color: #ecf0f5; flex: 1 0 auto; min-height: calc(100vh - 101px); }
        .main-footer { margin-left: 230px; padding: 15px; background: #fff; border-top: 1px solid #d2d6de; flex-shrink: 0; z-index: 820; }
        
        /* Kartik GridView Styling */
        .panel-primary > .panel-heading { background-color: #337ab7; border-color: #337ab7; }
        .grid-header-title { font-size: 16px; font-weight: bold; }
        .table-filter-row input, .table-filter-row select { height: 28px; padding: 2px 8px; font-size: 12px; }
        .btn-action-group .btn { padding: 2px 6px; font-size: 11px; }

        .user-panel { padding: 10px; background-color: #1a2226; color: #fff; }
        .sidebar-menu { list-style: none; margin: 0; padding: 0; }
        .sidebar-menu header { color: #4b646f; background: #1a2226; padding: 10px 25px 10px 15px; font-size: 12px; }
        .sidebar-menu li a { color: #b8c7ce; display: block; padding: 12px 15px; text-decoration: none; }
        .sidebar-menu li.active a, .sidebar-menu li a:hover { color: #fff; background: #1e282c; border-left: 3px solid #dd4b39; }
        .sidebar-menu .treeview-menu { display: block; padding-left: 10px; background: #2c3b41; list-style: none; }
        .sidebar-menu .treeview-menu li a { padding: 8px 15px; font-size: 13px; }
        .sidebar-menu .treeview-menu li.sub-active a { color: #fff; font-weight: bold; }
        .box { position: relative; border-radius: 3px; background: #ffffff; border-top: 3px solid #d2d6de; margin-bottom: 20px; width: 100%; box-shadow: 0 1px 1px rgba(0,0,0,0.1); }
        .box-body { padding: 15px; }
        .bg-blue-header { background-color: #0085a1 !important; color: white !important; }
    </style>
</head>
<body class="hold-transition skin-red sidebar-mini">

<div class="wrapper">
    <?php include __DIR__ . '/header.php'; ?>
    <?php include __DIR__ . '/leftside.php'; ?>
    
    <div class="content-wrapper">
        <section class="content-header" style="padding-bottom: 15px;">
          <h1 style="margin:0; font-size:22px;">
                <?= ucfirst($page ?? 'dashboard') ?>
                <small style="font-size:13px;">Home > <?= ucfirst($page ?? 'dashboard') ?></small>
            </h1>
        </section>

        <section class="content">
            <?php 
                $page = $_GET['page'] ?? 'dashboard';
                $sub  = $_GET['sub'] ?? 'pertanyaan';

                if ($page == 'survey') {
                    // Ubah jalur folder dari ikm ke survey
                    include __DIR__ . '/../survey/index.php';
                } elseif ($page == 'berita') {
                    echo '<div class="alert alert-info">Halaman Manajemen Berita</div>';
                } else {
                    echo '<div class="alert alert-success">Selamat Datang di Dashboard Utama ILDIS Admin</div>';
                }
            ?>
        </section>
    </div>

    <?php include __DIR__ . '/footer.php'; ?>
</div>

</body>
</html>