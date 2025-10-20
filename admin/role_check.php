<?php
// Role-based access control middleware
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: ../login/index.php');
    exit;
}

// Ambil role user
$userRole = $_SESSION['user']['role'] ?? $_SESSION['role'] ?? '';

// Cek role yang diizinkan untuk akses admin
$allowedRoles = ['admin', 'pic'];

if (!in_array($userRole, $allowedRoles)) {
    // Jika user/karyawan mencoba akses admin area
    if ($userRole === 'user') {
        header('Location: ../dashboard_user_modern.php');
        exit;
    } else {
        // Role tidak valid atau tidak ada
        header('Location: ../login/index.php');
        exit;
    }
}

// Log akses admin (optional)
error_log("Admin access: User " . ($_SESSION['user']['name'] ?? 'Unknown') . " with role " . $userRole);
?>
