<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Input Pengiriman</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>">Pesanan</a></li>
            <li class="breadcrumb-item active">Input Pengiriman</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

          <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
          <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>

          <form method="post" action="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>">
            <div class="form-group">
              <label for="tanggal_kirim">Tanggal Kirim</label>
              <input type="date" class="form-control" id="tanggal_kirim" name="tanggal_kirim" value="<?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
              <label for="ekspedisi">Ekspedisi</label>
              <input type="text" class="form-control" id="ekspedisi" name="ekspedisi" value="<?= htmlspecialchars($pengiriman['ekspedisi'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label for="no_resi">No Resi</label>
              <input type="text" class="form-control" id="no_resi" name="no_resi" value="<?= htmlspecialchars($pengiriman['no_resi'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-danger">Kembali</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>