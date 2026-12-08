<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Kota</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item active">Kota</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <?php if ($this->session->flashdata('message')) : ?>
        <?= $this->session->flashdata('message') ?>
      <?php endif; ?>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Kota</h3>
          <div class="card-tools">
            <a href="<?= base_url('admin/kota/tambah') ?>" class="btn btn-labeled btn-primary">
              <span class="btn-label"><i class="fa fa-plus"></i></span> Kota
            </a>
          </div>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Kota</th>
                <th>Jenis</th>
                <th>Provinsi</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($list_kota as $k) : ?>
                <tr data-widget="expandable-table" aria-expanded="false">
                <td><?= $no ?></td>
                <td><?= $k['nama_kota022'] ?></td>
                <td><?= $k['jenis_kota022'] ?></td>
                <td><?= $k['provinsi022'] ?></td>
                <td><?= $k['status022'] ?></td>
                <td>
                  <a href="<?= base_url('admin/kota/ubah/' . $k['id_kota022']) ?>"><span class="badge bg-success">Ubah</span></a>
                  <a href="<?= base_url('admin/kota/hapus/' . $k['id_kota022']) ?>"><span class="badge bg-danger">Hapus</span></a>
                </td>
              </tr>
              <?php $no++; endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
