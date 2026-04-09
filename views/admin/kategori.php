<?php
/**
 * Kelola Kategori
 */
$pageTitle = 'Kelola Kategori - ' . APP_NAME;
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
            <a class="nav-link active" href="<?= BASE_URL ?>?page=kategori">
                <i class="bi bi-tags"></i>Kelola Kategori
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
            <i class="bi bi-tags me-2"></i>Kelola Kategori
        </h2>
        
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <?= $flash['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
