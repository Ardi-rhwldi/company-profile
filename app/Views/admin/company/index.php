<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-building mr-2"></i>Profil Perusahaan</h3>
    </div>
    <div class="card-body">
        <form action="/admin/company/update" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
                <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= esc($company['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tagline</label>
                        <input type="text" name="tagline" class="form-control" value="<?= esc($company['tagline'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Perusahaan</label>
                        <textarea name="description" class="form-control" rows="4"><?= esc($company['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Visi</label>
                        <textarea name="vision" class="form-control" rows="3"><?= esc($company['vision'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Misi</label>
                        <textarea name="mission" class="form-control" rows="4"><?= esc($company['mission'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="address" class="form-control" rows="3"><?= esc($company['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= esc($company['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($company['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Logo Perusahaan</label>
                        <?php if (!empty($company['logo'])): ?>
                            <div class="mb-2"><img src="<?= base_url('uploads/' . $company['logo']) ?>" height="60" alt="Logo"></div>
                        <?php endif; ?>
                        <input type="file" name="logo" class="form-control-file" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Gambar Hero</label>
                        <?php if (!empty($company['hero_image'])): ?>
                            <div class="mb-2"><img src="<?= base_url('uploads/' . $company['hero_image']) ?>" height="60" alt="Hero"></div>
                        <?php endif; ?>
                        <input type="file" name="hero_image" class="form-control-file" accept="image/*">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
        </form>
    </div>
</div>
