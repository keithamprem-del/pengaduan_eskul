<?php
/**
 * Dashboard Admin
 */
$pageTitle = 'Dashboard Admin - ' . APP_NAME;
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
            <a class="nav-link active" href="<?= BASE_URL ?>?page=dashboard">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
            <a class="nav-link" href="<?= BASE_URL ?>?page=aspirasi">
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
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h2>
        
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <?= $flash['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card stat-primary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?= $totalPengaduan ?></h3>
                            <p>Total Pengaduan</p>
                        </div>
                        <i class="bi bi-envelope-paper display-5 opacity-50"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card stat-warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?= $menunggu ?></h3>
                            <p>Menunggu</p>
                        </div>
                        <i class="bi bi-hourglass-split display-5 opacity-50"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card stat-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?= $proses ?></h3>
                            <p>Diproses</p>
                        </div>
                        <i class="bi bi-gear display-5 opacity-50"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="stat-card stat-success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3><?= $selesai ?></h3>
                            <p>Selesai</p>
                        </div>
                        <i class="bi bi-check-circle display-5 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Info Cards -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="bi bi-people text-primary display-6"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 fw-bold"><?= $totalSiswa ?></h2>
                            <p class="text-muted mb-0">Total Siswa Terdaftar</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="bi bi-tags text-success display-6"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 fw-bold"><?= $totalKategori ?></h2>
                            <p class="text-muted mb-0">Kategori Pengaduan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
