<?php
$modelsPath = __DIR__ . '/../../models';
$detectedMenus = [];

if (is_dir($modelsPath)) {
    foreach (scandir($modelsPath) as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) === 'php' && strpos($file, 'Search') === false) {
            $modelName = pathinfo($file, PATHINFO_FILENAME);
            $routeKey  = strtolower($modelName);

            $label = $modelName;
            $icon  = 'fa-circle-o';

            if ($routeKey === 'berita') {
                $label = 'Berita';
                $icon  = 'fa-newspaper-o';
            } elseif ($routeKey === 'survey') {
                $label = 'Survei IKM';
                $icon  = 'fa-comments-o';
            }

            $detectedMenus[] = ['name' => $modelName, 'key' => $routeKey, 'label' => $label, 'icon' => $icon];
        }
    }
}
?>
<aside class="main-sidebar">
  <div class="user-panel">
    <div class="pull-left info">
      <p style="margin: 0;">administrator</p>
      <small class="text-success"><i class="fa fa-circle text-success"></i> Online</small>
    </div>
    <div class="clearfix"></div>
  </div>

  <ul class="sidebar-menu">
    <li class="header">MAIN NAVIGATION</li>
    <li class="<?= $page == 'dashboard' ? 'active' : '' ?>"><a href="index.php?page=dashboard"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
    <li><a href="#"><i class="fa fa-book"></i> <span>Dokumen Hukum</span></a></li>
    <li><a href="#"><i class="fa fa-check-square-o"></i> <span>Verifikasi</span></a></li>
    <li><a href="#"><i class="fa fa-refresh"></i> <span>Sirkulasi</span></a></li>

    <?php foreach ($detectedMenus as $menu): ?>
      <?php if ($menu['key'] === 'survey'): ?>
        <li class="treeview <?= $page == 'survey' ? 'active' : '' ?>">
          <a href="#"><i class="fa <?= $menu['icon'] ?>"></i> <span><?= $menu['label'] ?></span></a>
          <ul class="treeview-menu">
            <li class="<?= ($page == 'survey' && ($_GET['sub'] ?? 'pertanyaan') == 'pertanyaan') ? 'sub-active' : '' ?>">
              <a href="index.php?page=survey&sub=pertanyaan"><i class="fa fa-circle-o"></i> List Pertanyaan (CRUD)</a>
            </li>
            <li class="<?= ($page == 'survey' && ($_GET['sub'] ?? '') == 'hasil') ? 'sub-active' : '' ?>">
              <a href="index.php?page=survey&sub=hasil"><i class="fa fa-circle-o"></i> Hasil Survei</a>
            </li>
            <li class="<?= ($page == 'survey' && ($_GET['sub'] ?? '') == 'laporan') ? 'sub-active' : '' ?>">
              <a href="index.php?page=survey&sub=laporan"><i class="fa fa-circle-o"></i> Laporan Rerata & Chart</a>
            </li>
          </ul>
        </li>
      <?php else: ?>
        <li class="<?= $page == $menu['key'] ? 'active' : '' ?>">
          <a href="index.php?page=<?= $menu['key'] ?>"><i class="fa <?= $menu['icon'] ?>"></i> <span><?= $menu['label'] ?></span></a>
        </li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ul>
</aside>