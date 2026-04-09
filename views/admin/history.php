<?php
/**
 * History / Arsip Pengaduan Eskul
 * Hanya menampilkan pengaduan yang sudah Selesai
 */
$pageTitle = 'History Pengaduan - ' . APP_NAME;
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
            <a class="nav-link" href="<?= BASE_URL ?>?page=aspirasi">
                <i class="bi bi-chat-left-text"></i>Kelola Aspirasi
            </a>

            <a class="nav-link active" href="<?= BASE_URL ?>?page=history">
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
            <i class="bi bi-clock-history me-2"></i>History Pengaduan Eskul
        </h2>
        
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <?= $flash['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <!-- Tabel Arsip Pengaduan (Selesai) -->
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-archive me-2"></i>Arsip Pengaduan Selesai
                </h5>
                <span class="badge bg-success rounded-pill"><?= count($pengaduan) ?> data</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pengaduan)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted display-3"></i>
                        <p class="text-muted mt-2">Belum ada pengaduan yang selesai</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID</th>
                                    <th>NIS</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Prioritas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($pengaduan as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>#<?= $item['id_aspirasi'] ?></td>
                                        <td><?= htmlspecialchars($item['nis'] ?? '-') ?></td>
                                        <td>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($item['ket_kategori'] ?? '-') ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($item['lokasi'] ?? '-') ?></td>
                                        <td>
                                            <?= htmlspecialchars(substr($item['ket'] ?? '', 0, 40)) ?>
                                            <?= strlen($item['ket'] ?? '') > 40 ? '...' : '' ?>
                                        </td>
                                        <td>
                                            <small><?= isset($item['tgl_lapor']) ? date('d M Y', strtotime($item['tgl_lapor'])) : '-' ?></small>
                                        </td>
                                        <td>
                                            <span class="badge badge-status badge-selesai">Selesai</span>
                                        </td>
                                        <td>
                                            <span class="priority-<?= strtolower($item['prioritas']) ?>">
                                                <i class="bi bi-flag-fill me-1"></i><?= $item['prioritas'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
