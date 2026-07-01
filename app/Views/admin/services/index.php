<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-box mr-2"></i>Daftar Layanan / Produk</h3>
        <a href="/admin/services/create" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i>Tambah
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="thead-dark">
                <tr>
                    <th width="5%">#</th>
                    <th>Judul</th>
                    <th>Icon</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($services)): ?>
                <tr><td colspan="6" class="text-center py-4">Belum ada data layanan.</td></tr>
                <?php else: ?>
                <?php foreach ($services as $i => $s): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($s['title']) ?></td>
                    <td><i class="<?= esc($s['icon'] ?? 'fas fa-star') ?>"></i> <small><?= esc($s['icon'] ?? '') ?></small></td>
                    <td><?= $s['sort_order'] ?></td>
                    <td>
                        <?php if ($s['is_active']): ?>
                            <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/admin/services/edit/<?= $s['id'] ?>" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                        <a href="/admin/services/delete/<?= $s['id'] ?>" class="btn btn-danger btn-xs"
                           onclick="return confirm('Hapus layanan ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
