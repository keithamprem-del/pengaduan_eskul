<?php
/**
 * Kelola Aspirasi
 */
$pageTitle = 'Kelola Aspirasi - ' . APP_NAME;
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" style="width: 260px;">
        <div class="px-3 py-4 text-white">
            <h5 class="fw-bold">
                <i class="bi bi-shield-check me-2"></i>Admin Panel
            </h5>
            <small class="text-white-50">Selamat datang, <?= $_SESSION['admin_username'] ?></small>
        </div>
        
        <nav class="nav flex-column">
            <a class="nav-link" href="<?= BASE_URL ?>?page=dashboard">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
            <a class="nav-link active" href="<?= BASE_URL ?>?page=aspirasi">
                <i class="bi bi-chat-left-text"></i>Kelola Aspirasi
            </a>

            <a class="nav-link" href="<?= BASE_URL ?>?page=history">
                <i class="bi bi-clock-history"></i>History Pengaduan
            </a>
            <hr class="my-3 bg-white opacity-25">
            <a class="nav-link" href="<?= BASE_URL ?>?action=logout-admin">
                <i class="bi bi-box-arrow-left"></i>Logout
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="flex-grow-1 content-wrapper">
        <h2 class="page-title">
            <i class="bi bi-chat-left-text me-2"></i>Kelola Aspirasi
        </h2>
        
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <?= $flash['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <!-- Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-center">
                    <input type="hidden" name="page" value="aspirasi">
                    <div class="col-auto">
                        <label class="form-label mb-0 fw-semibold">Filter Status:</label>
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="Menunggu" <?= $statusFilter === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Proses" <?= $statusFilter === 'Proses' ? 'selected' : '' ?>>Proses</option>
                        </select>
                    </div>
                    <?php if ($statusFilter): ?>
                        <div class="col-auto">
                            <a href="<?= BASE_URL ?>?page=aspirasi" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Reset
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <!-- Tabel Aspirasi -->
        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($aspirasi)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted display-3"></i>
                        <p class="text-muted mt-2">Tidak ada aspirasi</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>NIS</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Prioritas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($aspirasi as $item): ?>
                                    <tr>
                                        <td>#<?= $item['id_aspirasi'] ?></td>
                                        <td><?= htmlspecialchars($item['nis'] ?? '-') ?></td>
                                        <td>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($item['ket_kategori'] ?? '-') ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($item['lokasi'] ?? '-') ?></td>
                                        <td>
                                            <?= htmlspecialchars(substr($item['ket'] ?? '', 0, 50)) ?>
                                            <?= strlen($item['ket'] ?? '') > 50 ? '...' : '' ?>
                                        </td>
                                        <td><?= isset($item['tgl_lapor']) ? date('d M Y', strtotime($item['tgl_lapor'])) : '-' ?></td>
                                        <td>
                                            <?php
                                                $statusClass = 'badge-menunggu';
                                                if ($item['status'] === 'Proses') $statusClass = 'badge-proses';
                                                if ($item['status'] === 'Selesai') $statusClass = 'badge-selesai';
                                            ?>
                                            <span class="badge badge-status <?= $statusClass ?>"><?= $item['status'] ?></span>
                                        </td>
                                        <td>
                                            <span class="priority-<?= strtolower($item['prioritas']) ?>">
                                                <i class="bi bi-flag-fill me-1"></i><?= $item['prioritas'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#updateModal<?= $item['id_aspirasi'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Modals (dipindahkan ke luar tabel) -->
                    <?php foreach ($aspirasi as $item): ?>
                        <div class="modal fade" id="updateModal<?= $item['id_aspirasi'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= BASE_URL ?>?action=update-status" method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Aspirasi #<?= $item['id_aspirasi'] ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id_aspirasi" value="<?= $item['id_aspirasi'] ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Keterangan Lengkap</label>
                                                <div class="bg-light p-3 rounded">
                                                    <?= nl2br(htmlspecialchars($item['ket'] ?? '-')) ?>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="status" class="form-label fw-semibold">Status</label>
                                                <select class="form-select" name="status" required>
                                                    <option value="Menunggu" <?= $item['status'] === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                                    <option value="Proses" <?= $item['status'] === 'Proses' ? 'selected' : '' ?>>Proses</option>
                                                    <option value="Selesai" <?= $item['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="feedback" class="form-label fw-semibold">Feedback (Opsional)</label>
                                                <textarea class="form-control" name="feedback" rows="3" placeholder="Berikan tanggapan atau tindak lanjut..."><?= htmlspecialchars($item['feedback'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-check-circle me-1"></i>Simpan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
