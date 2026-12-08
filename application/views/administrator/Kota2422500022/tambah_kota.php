<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Tambah Kota</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/kota') ?>">Kota</a></li>
            <li class="breadcrumb-item active">Tambah</li>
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
      <?php if (validation_errors()) : ?>
        <div class="alert alert-danger"><?= validation_errors() ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Tambah Kota</h3></div>
        <div class="card-body">
          <form method="post">
            <div class="form-group">
              <label>Nama Kota</label>
              <input type="text" class="form-control" name="nama_kota022" value="<?= set_value('nama_kota022') ?>" required>
              <?= form_error('nama_kota022', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Jenis Kota</label>
              <select class="form-control" name="jenis_kota022" required>
                <option value="">-- Pilih --</option>
                <option value="Kota" <?= set_value('jenis_kota022')=='Kota'?'selected':'' ?>>Kota</option>
                <option value="Kabupaten" <?= set_value('jenis_kota022')=='Kabupaten'?'selected':'' ?>>Kabupaten</option>
              </select>
              <?= form_error('jenis_kota022', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Provinsi</label>
              <input type="text" class="form-control" name="provinsi022" maxlength="10" value="<?= set_value('provinsi022') ?>" required>
              <?= form_error('provinsi022', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Status</label>
              <select class="form-control" name="status022" required>
                <option value="">-- Pilih --</option>
                <option value="Aktif" <?= set_value('status022')=='Aktif'?'selected':'' ?>>Aktif</option>
                <option value="Tidak Aktif" <?= set_value('status022')=='Tidak Aktif'?'selected':'' ?>>Tidak Aktif</option>
              </select>
              <?= form_error('status022', '<small class="text-danger">', '</small>') ?>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
            <a href="<?= base_url('admin/kota') ?>" class="btn btn-secondary">Kembali</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>