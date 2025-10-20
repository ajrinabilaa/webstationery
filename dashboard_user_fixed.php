<?php
// Dashboard untuk User/Karyawan
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    header('Location: login/index.php');
    exit;
}

// Cek role user
$userRole = $_SESSION['user']['role'] ?? $_SESSION['role'] ?? '';
if ($userRole !== 'user') {
    header('Location: login/index.php');
    exit;
}

require_once 'config/db.php';

// Ambil data user
$userId = $_SESSION['user_id'];
$userName = $_SESSION['user']['name'] ?? $_SESSION['nama'] ?? 'User';
$userSeksi = $_SESSION['user']['seksi'] ?? $_SESSION['seksi'] ?? '';

// Ambil statistik request user
try {
    // Total request user
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM request_barang WHERE user_id = ?");
    $stmt->execute([$userId]);
    $totalRequests = $stmt->fetch()['total'];
    
    // Request pending
    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM request_barang WHERE user_id = ? AND status = 'pending'");
    $stmt->execute([$userId]);
    $pendingRequests = $stmt->fetch()['pending'];
    
    // Request approved
    $stmt = $pdo->prepare("SELECT COUNT(*) as approved FROM request_barang WHERE user_id = ? AND status = 'approved'");
    $stmt->execute([$userId]);
    $approvedRequests = $stmt->fetch()['approved'];
    
    // Ambil request terbaru user
    $stmt = $pdo->prepare("
        SELECT rb.*, b.nama as barang_name, rb.status, rb.created_at as tanggal_request 
            FROM request_barang rb 
        LEFT JOIN barang b ON b.id = rb.barang_id 
        WHERE rb.user_id = ? 
        ORDER BY rb.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute([$userId]);
    $userRequests = $stmt->fetchAll();
    
} catch (Exception $e) {
    $totalRequests = 0;
    $pendingRequests = 0;
    $approvedRequests = 0;
    $userRequests = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - WebStationery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 1rem 0;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            font-size: 2rem;
            font-weight: bold;
            margin: 0;
        }
        .stat-card p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
        }
        .btn-success {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2><i class="fas fa-user me-2"></i>WebStationery System - User</h2>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-light text-dark fs-6">
                        <i class="fas fa-user me-1"></i><?= htmlspecialchars($userName) ?> User (Karyawan)
                    </span>
                    <a href="logout.php" class="btn btn-outline-light ms-2">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Dashboard Title -->
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-tachometer-alt me-2"></i>Dashboard User</h1>
                <p class="text-muted">Selamat datang, <?= htmlspecialchars($userName) ?>! Anda login sebagai User (Karyawan)</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-briefcase fa-2x"></i>
                        </div>
                        <div>
                            <h3><?= $totalRequests ?></h3>
                            <p>Total Request Saya</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <div>
                            <h3><?= $pendingRequests ?></h3>
                            <p>Request Pending</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <div>
                            <h3><?= $approvedRequests ?></h3>
                            <p>Request Disetujui</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Requests Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Request Saya
                        </h5>
                        <a href="user_request.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Request Baru
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($userRequests)): ?>
                            <div class="empty-state">
                                <i class="fas fa-box"></i>
                                <h4>Belum ada request Item</h4>
                                <p class="text-muted">Anda belum membuat request Item apapun.</p>
                                <a href="user_request.php" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i>Buat Request Pertama
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Item</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($userRequests as $request): ?>
                                        <tr>
                                            <td><?= date('d/m/Y H:i', strtotime($request['tanggal_request'])) ?></td>
                                            <td><?= htmlspecialchars($request['barang_name'] ?? 'N/A') ?></td>
                                                    <td><?= $request['qty'] ?></td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                switch($request['status']) {
                                                    case 'approved':
                                                        $statusClass = 'success';
                                                        break;
                                                    case 'rejected':
                                                        $statusClass = 'danger';
                                                        break;
                                                    default:
                                                        $statusClass = 'warning';
                                                }
                                                ?>
                                                <span class="badge bg-<?= $statusClass ?>">
                                                    <?= ucfirst($request['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($request['keterangan'] ?? '-') ?></td>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
