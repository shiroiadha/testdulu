<?php
$stmtList = $pdo->query("SELECT * FROM survey_pertanyaan ORDER BY urutan ASC");
$pertanyaanList = $stmtList->fetchAll();
$totalData = count($pertanyaanList);

$stmtMax = $pdo->query("SELECT IFNULL(MAX(urutan), 0) + 1 AS next_urutan FROM survey_pertanyaan");
$nextUrutan = $stmtMax->fetch()['next_urutan'];
?>

<?php if (isset($_GET['status']) && $_GET['status'] == 'error_duplicate'): ?>
  <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-exclamation-triangle"></i> Gagal! Nomor urut kemunculan sudah digunakan oleh pertanyaan lain.</div>
<?php endif; ?>

<div class="panel panel-primary">
  <div class="panel-heading" style="padding: 8px 15px;">
    <div class="pull-right" style="margin-top: 2px;"><span>Ditampilkan 1 - <?= $totalData ?> dari <?= $totalData ?> Data</span></div>
    <span class="grid-header-title"><i class="fa fa-book"></i> Data Pertanyaan IKM</span>
    <div class="clearfix"></div>
  </div>

  <div class="panel-body" style="padding: 10px;">
    <div class="row" style="margin-bottom: 10px;">
      <div class="col-md-12 text-right">
        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalAdd"><i class="fa fa-plus-circle"></i> Tambah Data</button>
        <div class="btn-group">
          <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown"><i class="fa fa-share-square-o"></i> <span class="caret"></span></button>
          <ul class="dropdown-menu dropdown-menu-right text-left">
            <li class="dropdown-header">Export Page Data</li>
            <li><a href="#"><i class="fa fa-file-code-o text-primary"></i> HTML</a></li>
            <li><a href="#"><i class="fa fa-file-text-o text-info"></i> CSV</a></li>
            <li><a href="#"><i class="fa fa-file-excel-o text-success"></i> Excel</a></li>
            <li><a href="#"><i class="fa fa-file-pdf-o text-danger"></i> PDF</a></li>
          </ul>
        </div>
        <button class="btn btn-default btn-sm" title="Full Screen"><i class="fa fa-expand"></i> All</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-bordered table-hover">
        <thead>
          <tr style="background:#f9f9f9; color:#337ab7;">
            <th style="width:40px; text-align:center;">No</th>
            <th>Teks Pertanyaan</th>
            <th style="width:90px; text-align:center;">Urutan</th>
            <th style="width:120px; text-align:center;">Status</th>
            <th style="width:120px; text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($pertanyaanList)): ?>
            <?php foreach ($pertanyaanList as $index => $row): ?>
            <tr>
              <td style="text-align:center;"><?= $index + 1 ?></td>
              <td><?= htmlspecialchars($row['pertanyaan']) ?></td>
              <td style="text-align:center;"><?= $row['urutan'] ?></td>
              <td style="text-align:center;">
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="action_type" value="toggle_status">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="current_status" value="<?= $row['aktif'] ?>">
                  <?php if ($row['aktif'] == '1'): ?>
                    <button type="submit" class="btn btn-xs btn-success"><i class="fa fa-eye"></i> Aktif</button>
                  <?php else: ?>
                    <button type="submit" class="btn btn-xs btn-default"><i class="fa fa-eye-slash text-muted"></i> Sembunyi</button>
                  <?php endif; ?>
                </form>
              </td>
              <td style="text-align:center;" class="btn-action-group">
                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit<?= $row['id'] ?>" title="Ubah Data"><i class="fa fa-pencil"></i></button>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                  <input type="hidden" name="action_type" value="delete">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-trash"></i></button>
                </form>
              </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="POST">
                    <div class="modal-header bg-primary">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title" style="color:white;">Ubah Data Pertanyaan #<?= $row['id'] ?></h4>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="action_type" value="update">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <div class="form-group">
                        <label>Teks Pertanyaan</label>
                        <textarea name="pertanyaan" class="form-control" rows="3" required><?= htmlspecialchars($row['pertanyaan']) ?></textarea>
                      </div>
                      <div class="form-group">
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="<?= $row['urutan'] ?>" required>
                      </div>
                      <div class="form-group">
                        <label>Status Tampil</label>
                        <select name="aktif" class="form-control">
                          <option value="1" <?= $row['aktif'] == '1' ? 'selected' : '' ?>>Aktif (1)</option>
                          <option value="0" <?= $row['aktif'] == '0' ? 'selected' : '' ?>>Sembunyi (0)</option>
                        </select>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada data pertanyaan.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalAdd" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header bg-success">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" style="color:white;">Tambah Pertanyaan IKM Baru</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action_type" value="create">
          <div class="form-group">
            <label>Teks Pertanyaan</label>
            <textarea name="pertanyaan" class="form-control" rows="3" placeholder="Tuliskan pertanyaan survei..." required></textarea>
          </div>
          <div class="form-group">
            <label>Urutan Tampil</label>
            <input type="number" name="urutan" class="form-control" value="<?= $nextUrutan ?>" required>
          </div>
          <div class="form-group">
            <label>Status Tampil</label>
            <select name="aktif" class="form-control">
              <option value="1">Aktif (1)</option>
              <option value="0">Sembunyi (0)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Simpan Pertanyaan</button>
        </div>
      </form>
    </div>
  </div>
</div>