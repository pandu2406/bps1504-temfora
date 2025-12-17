<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
      </ul>
      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <div class="dropdown mr-3">
          <button class="dropbtn">
            <i class="far fa-user-circle mr-2" style="font-size: 21px;"></i>
            <span class="mr-2 d-none d-lg-inline text-gray-600"><?php echo $user['username'] ?></span>
          </button>
          <div class="dropdown-content">
            <a href="<?= base_url('auth/logout'); ?>"><i class="fas fa-sign-out-alt"></i>
              Logout</a>
          </div>
        </div>
      </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #023059">
      <!-- Brand Logo -->
      <a href="<?= base_url('dashboard'); ?>" class="brand-link" style="color: #ffffff;">
        <div class="row mx-auto">
          <div class="col mx-auto">
            <i class="far fa-envelope-open" style="font-size: 50px;"></i>
          </div>

          <div class="col mr-3">
            <span class="brand-text font-weight-small"><strong>TemFoRa</strong></span>
            <div class="brand-text font-weight-dark" style="font-size: 12px;"><strong>BPS Kab. Batang Hari</strong></div>
          </div>
        </div>


      </a>

      <!-- Sidebar -->
      <div class="sidebar">
      <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item">
              <a href="<?= base_url('dashboard') ?>" class="nav-link <?= $this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt nav-icon"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('suratKeluar') ?>" class="nav-link <?= $this->uri->segment(1) == 'suratKeluar' ? 'active' : '' ?>">
                <i class="far fa-paper-plane nav-icon"></i>
                <p>Surat Keluar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('suratMasuk') ?>" class="nav-link <?= $this->uri->segment(1) == 'suratMasuk' ? 'active' : '' ?>">
                <i class="fas fa-envelope-open-text nav-icon"></i>
                <p>Surat Masuk</p>
              </a>
            </li>
            <li class="nav-item has-treeview <?= $this->uri->segment(1) == 'suratSpk' || $this->uri->segment(1) == 'suratSk' || $this->uri->segment(1) == 'suratBast' || $this->uri->segment(1) == 'suratSop' ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link <?= $this->uri->segment(1) == 'suratSpk' || $this->uri->segment(1) == 'suratSk' || $this->uri->segment(1) == 'suratBast' || $this->uri->segment(1) == 'suratSop' ? 'active' : '' ?>">
                <i class="fas fa-mail-bulk nav-icon"></i>
                <p>
                  Surat Lainnya
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="<?= base_url('suratSpk') ?>" class="nav-link <?= $this->uri->segment(1) == 'suratSpk' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>SPK</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('suratSk') ?>" class="nav-link <?= $this->uri->segment(1) == 'suratSk' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>SK</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('suratBast') ?>" class="nav-link <?= $this->uri->segment(1) == 'suratBast' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>BAST</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('suratSop') ?>" class="nav-link <?= $this->uri->segment(1) == 'suratSop' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>SOP</p>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('formatSurat') ?>" class="nav-link <?= $this->uri->segment(1) == 'formatSurat' ? 'active' : '' ?>">
                <i class="fas fa-file-alt nav-icon"></i>
                <p>Format Surat</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('klasifikasiSurat') ?>" class="nav-link <?= $this->uri->segment(1) == 'klasifikasiSurat' ? 'active' : '' ?>">
                <i class="fas fa-table nav-icon"></i>
                <p>Klasifikasi Surat</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('dokumentasi') ?>" class="nav-link <?= $this->uri->segment(1) == 'dokumentasi' ? 'active' : '' ?>">
                <i class="fas fa-book nav-icon"></i>
                <p>Dokumentasi Surat</p>
              </a>
            </li>
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1><strong><?= $title ?></strong></h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active"><?= $title ?></li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->