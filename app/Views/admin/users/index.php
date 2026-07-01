<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-users mr-2"></i>Daftar User Admin</h3>
        <a href="/admin/users/create" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i>Tambah User
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="thead-dark">
                <tr>
                    <th width="5%">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr><td colspan="6" class="text-center py-4">Belum ada user.</td></tr>
                <?php else: ?>
                <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($u['name']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td>
                        <span class="badge badge-<?= $u['role'] === 'superadmin' ? 'danger' : 'primary' ?>">
                            <?= esc($u['role']) ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <a href="/admin/users/edit/<?= $u['id'] ?>" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                        <?php if ($u['id'] != session()->get('admin_id')): ?>
                        <a href="/admin/users/delete/<?= $u['id'] ?>" class="btn btn-danger btn-xs"
                           onclick="return confirm('Hapus user ini?')"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
