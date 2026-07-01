<div class="row">
    <div class="col-lg-4 col-6">
        <div class="small-box bg-primary">
            <div class="inner"><h3><?= $total_services ?></h3><p>Layanan / Produk</p></div>
            <div class="icon"><i class="fas fa-box"></i></div>
            <a href="/admin/services" class="small-box-footer">Kelola <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3><?= $total_gallery ?></h3><p>Foto Galeri</p></div>
            <div class="icon"><i class="fas fa-images"></i></div>
            <a href="/admin/gallery" class="small-box-footer">Kelola <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3><?= $total_users ?></h3><p>User Admin</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="/admin/users" class="small-box-footer">Kelola <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="background:#1565C0; color:#fff;">
        <h3 class="card-title"><i class="fas fa-tachometer-alt mr-2"></i>Selamat Datang, <?= esc(session()->get('admin_name')) ?></h3>
    </div>
    <div class="card-body">
        <p>Gunakan menu di sebelah kiri untuk mengelola konten website Paragon.</p>
        <div class="row mt-3">
            <div class="col-md-3 mb-2">
                <a href="/admin/company" class="btn btn-outline-primary btn-block"><i class="fas fa-building mr-2"></i>Profil Perusahaan</a>
            </div>
            <div class="col-md-3 mb-2">
                <a href="/admin/services" class="btn btn-outline-primary btn-block"><i class="fas fa-box mr-2"></i>Layanan / Produk</a>
            </div>
            <div class="col-md-3 mb-2">
                <a href="/admin/gallery" class="btn btn-outline-info btn-block"><i class="fas fa-images mr-2"></i>Galeri</a>
            </div>
            <div class="col-md-3 mb-2">
                <a href="/admin/users" class="btn btn-outline-success btn-block"><i class="fas fa-users mr-2"></i>User Admin</a>
            </div>
        </div>
    </div>
</div>
