<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Cetak Kirim</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>">Pesanan</a></li>
            <li class="breadcrumb-item active">Cetak Kirim</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>
          <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
          <p><strong>Alamat:</strong> <?= htmlspecialchars(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? '')) ?></p>
          <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? '-') ?></p>
          <p><strong>Ekspedisi:</strong> <?= htmlspecialchars($pengiriman['ekspedisi'] ?? '-') ?></p>
          <p><strong>No Resi:</strong> <?= htmlspecialchars($pengiriman['no_resi'] ?? '-') ?></p>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jumlah</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($items as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($item['nama_produk'] ?? '-') ?></td>
                  <td><?= (int) ($item['jumlah'] ?? 0) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
          <button onclick="window.print()" class="btn btn-success">Cetak</button>
        </div>
      </div>
    </div>
  </section>
</div>