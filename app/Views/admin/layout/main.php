<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?> | Paragon Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">
    <style>
        .brand-link { background: #1565C0 !important; }
        .main-sidebar { background: #0a2342 !important; }
        .nav-sidebar .nav-link { color: rgba(255,255,255,.8) !important; }
        .nav-sidebar .nav-link:hover { color: #fff !important; background: rgba(21,101,192,.4) !important; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active { background: #1565C0 !important; color:#fff !important; }
        .content-header h1 { color: #0a2342; font-weight: 700; }
        .small-box.bg-danger { background: #1565C0 !important; }
        .btn-danger { background-color: #1565C0 !important; border-color: #1565C0 !important; }
        .btn-danger:hover { background-color: #0D47A1 !important; border-color: #0D47A1 !important; }
        .btn-outline-danger { color: #1565C0 !important; border-color: #1565C0 !important; }
        .btn-outline-danger:hover { background-color: #1565C0 !important; color: #fff !important; }
        .card-header.bg-danger, .card-header[style*="c8102e"] { background: #1565C0 !important; }
        .badge-danger { background-color: #1565C0 !important; }
        .text-danger { color: #1565C0 !important; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="fas fa-user-circle mr-1"></i> <?= esc(session()->get('admin_name')) ?>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="/admin/logout" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="/admin/dashboard" class="brand-link text-center">
            <span class="brand-text font-weight-bold">PARAGON ADMIN</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image"><i class="fas fa-user-circle fa-2x text-white ml-2"></i></div>
                <div class="info">
                    <a href="#" class="d-block"><?= esc(session()->get('admin_name')) ?></a>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="/admin/dashboard" class="nav-link <?= (uri_string() === 'admin/dashboard' || uri_string() === 'admin') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/company" class="nav-link <?= str_contains(uri_string(), 'admin/company') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-building"></i><p>Profil Perusahaan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/services" class="nav-link <?= str_contains(uri_string(), 'admin/services') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-box"></i><p>Layanan / Produk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/gallery" class="nav-link <?= str_contains(uri_string(), 'admin/gallery') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-images"></i><p>Galeri</p>
                        </a>
                    </li>
                    <li class="nav-header">E-COMMERCE</li>
                    <li class="nav-item">
                        <a href="/admin/categories" class="nav-link <?= str_contains(uri_string(), 'admin/categories') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-tags"></i><p>Kategori Produk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/products" class="nav-link <?= str_contains(uri_string(), 'admin/products') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-box-open"></i><p>Produk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/orders" class="nav-link <?= str_contains(uri_string(), 'admin/orders') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-shopping-cart"></i><p>Pesanan</p>
                        </a>
                    </li>
                    <li class="nav-header">PENGATURAN</li>
                    <li class="nav-item">
                        <a href="/admin/users" class="nav-link <?= str_contains(uri_string(), 'admin/users') ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-users"></i><p>User Admin</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/" target="_blank" class="nav-link">
                            <i class="nav-icon fas fa-globe"></i><p>Lihat Website</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/logout" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i><p class="text-danger">Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0"><?= esc($title ?? '') ?></h1>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">

                <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
                </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

                <?= $content_view ?? '' ?>

            </div>
        </div>
    </div>

    <footer class="main-footer">
        <strong>&copy; <?= date('Y') ?> PT Paragon Technology and Innovation.</strong> All rights reserved.
    </footer>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
</body>
</html>
