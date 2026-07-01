<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user mr-2"></i><?= esc($title) ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= $user ? '/admin/users/update/' . $user['id'] : '/admin/users/store' ?>" method="post">
            <?= csrf_field() ?>
                <div class="form-group">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?= esc($user['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password <?= $user ? '(kosongkan jika tidak ingin mengubah)' : '<span class="text-danger">*</span>' ?></label>
                <input type="password" name="password" class="form-control" <?= !$user ? 'required' : '' ?> minlength="6">
                <small class="text-muted">Minimal 6 karakter</small>
            </div>
            <div class="form-group">
                <label>Role <span class="text-danger">*</span></label>
                <select name="role" class="form-control" required>
                    <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="superadmin" <?= ($user['role'] ?? '') === 'superadmin' ? 'selected' : '' ?>>Super Admin</option>
                </select>
            </div>
            <a href="/admin/users" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Simpan</button>
        </form>
    </div>
</div>
