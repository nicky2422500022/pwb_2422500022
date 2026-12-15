  <aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="index3.html" class="brand-link">
      <img src="<?=  base_url('assets/') ?>dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <div class="sidebar">

      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?=  base_url('assets/') ?>dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Alexander Pierce</a>
        </div>
      </div>

      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <?php
        $uri = uri_string();
        $kategori_active = (strpos($uri, 'admin/kategori') === 0);
        $kota_active     = (strpos($uri, 'admin/kota') === 0);
        $produk_active   = (strpos($uri, 'admin/produk') === 0);
                $laporan_active  = (strpos($uri, 'admin/laporan') === 0);
                $master_open     = $kategori_active || $produk_active;
      ?>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item menu-open">
            <a href="#" class="nav-link <?= $master_open ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Master
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('admin/kategori') ?>" class="nav-link <?= $kategori_active ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kategori</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('admin/kota') ?>" class="nav-link <?= $kota_active ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kota</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('admin/produk') ?>" class="nav-link <?= $produk_active ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Produk</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
              <a href="<?= base_url('admin/pesanan') ?>" class="nav-link <?= $this->uri->segment(2) == 'pesanan' ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-receipt"></i>
                  <p>Pesanan</p>
              </a>
          </li>
          <li class="nav-item">
              <a href="<?= base_url('admin/laporan') ?>" class="nav-link <?= $laporan_active ? 'active' : '' ?>">
                  <i class="nav-icon fas fa-chart-line"></i>
                  <p>Laporan</p>
              </a>
          </li>
          <li class="nav-item">
              <a href="<?= base_url('admin/logout') ?>" class="nav-link">
                  <i class="nav-icon fas fa-th"></i>
                  <p>Logout</p>
              </a>
          </li>
        </ul>
      </nav>

    </div>

  </aside>

  <style>
    .main-sidebar .nav-treeview .nav-link.active {
      background-color: #ffffff;
      color: #343a40;
    }
    .main-sidebar .nav-treeview .nav-link.active .nav-icon,
    .main-sidebar .nav-treeview .nav-link.active p {
      color: #343a40;
    }
  </style>
