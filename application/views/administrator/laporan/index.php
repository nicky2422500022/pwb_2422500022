<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Laporan Penjualan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item active">Laporan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= base_url('admin/laporan') ?>" class="form-inline mb-3">
            <label for="tgl_mulai" class="mr-2">Tanggal Mulai</label>
            <input type="date" class="form-control mr-3" id="tgl_mulai" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai ?? '') ?>">
            <label for="tgl_akhir" class="mr-2">Tanggal Akhir</label>
            <input type="date" class="form-control mr-3" id="tgl_akhir" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir ?? '') ?>">
            <button type="submit" class="btn btn-primary mr-2">Tampil</button>
            <button type="button" onclick="window.print()" class="btn btn-success">Cetak</button>
          </form>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Total Pesanan</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($list_laporan)) : ?>
                <tr>
                  <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
                </tr>
              <?php else : ?>
                <?php $no = 1;
                $total = 0;
                foreach ($list_laporan as $laporan) :
                    $total += (int) ($laporan['total_pesanan'] ?? 0); ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($laporan['tanggal_pesanan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($laporan['nama_pelanggan'] ?? '-') ?></td>
                    <td>Rp. <?= number_format($laporan['total_pesanan'] ?? 0) ?></td>
                  </tr>
                <?php endforeach; ?>
                <tr>
                  <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                  <td><strong>Rp. <?= number_format($total) ?></strong></td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>