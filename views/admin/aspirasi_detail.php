<?php
/**
 * Detail Aspirasi (Admin)
 */
$pageTitle = 'Detail Aspirasi - ' . APP_NAME;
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
        <a href="<?= BASE_URL ?>?page=aspirasi" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold">
                            <i class="bi bi-file-text me-2" style="color: var(--primary-color);"></i>
                            Detail Aspirasi #<?= $pengaduan['id_pelaporan'] ?>
                        </h4>
                        <?php
                            $statusClass = 'badge-menunggu';
                            if ($pengaduan['status'] === 'Proses') $statusClass = 'badge-proses';
                            if ($pengaduan['status'] === 'Selesai') $statusClass = 'badge-selesai';
                        ?>
                        <span class="badge badge-status <?= $statusClass ?>">
                            <?= htmlspecialchars($pengaduan['status'] ?? 'Menunggu') ?>
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small">NIS Siswa</label>
                                <p class="fw-semibold"><?= htmlspecialchars($pengaduan['nis']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Nama Siswa</label>
                                <p class="fw-semibold"><?= htmlspecialchars($pengaduan['nama_siswa'] ?? '-') ?></p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small">Kategori</label>
                                <p class="fw-semibold"><?= htmlspecialchars($pengaduan['ket_kategori']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Prioritas</label>
                                <p class="fw-semibold priority-<?= strtolower($pengaduan['prioritas'] ?? 'sedang') ?>">
                                    <i class="bi bi-flag-fill me-1"></i><?= $pengaduan['prioritas'] ?? 'Sedang' ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small">Lokasi</label>
                                <p class="fw-semibold"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($pengaduan['lokasi']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Tanggal Lapor</label>
                                <p class="fw-semibold"><i class="bi bi-calendar me-1"></i><?= date('d F Y, H:i', strtotime($pengaduan['tgl_lapor'])) ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-3">
                            <label class="text-muted small">Keterangan</label>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0"><?= nl2br(htmlspecialchars($pengaduan['ket'])) ?></p>
                            </div>
                        </div>
                        
                        <?php if (!empty($pengaduan['feedback'])): ?>
                            <hr>
                            <div class="mb-3">
                                <label class="text-muted small">
                                    <i class="bi bi-chat-dots me-1"></i>Feedback
                                </label>
                                <div class="bg-success bg-opacity-10 border border-success p-3 rounded">
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($pengaduan['feedback'])) ?></p>
                                    <?php if (!empty($pengaduan['username_admin'])): ?>
                                        <small class="text-muted mt-2 d-block">- <?= htmlspecialchars($pengaduan['username_admin']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Quick Update Panel -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-pencil-square me-2"></i>Update Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= BASE_URL ?>?action=update-status" method="POST">
                            <input type="hidden" name="id_aspirasi" value="<?= $pengaduan['id_pelaporan'] ?>">
                            
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="Menunggu" <?= ($pengaduan['status'] ?? '') === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                    <option value="Proses" <?= ($pengaduan['status'] ?? '') === 'Proses' ? 'selected' : '' ?>>Proses</option>
                                    <option value="Selesai" <?= ($pengaduan['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="feedback" class="form-label fw-semibold">Feedback</label>
                                <textarea class="form-control" name="feedback" rows="4" placeholder="Berikan tanggapan..."><?= htmlspecialchars($pengaduan['feedback'] ?? '') ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
