<?php
// Halaman request khusus untuk user/karyawan
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login/index.php');
    exit;
}

// Cek role - hanya user yang boleh akses
$userRole = $_SESSION['user']['role'] ?? $_SESSION['role'] ?? '';
if ($userRole !== 'user') {
    if (in_array($userRole, ['admin', 'pic'])) {
        header('Location: admin/dashboard.php');
        exit;
    } else {
        header('Location: login/index.php');
        exit;
    }
}

require_once 'config/db.php';

// Ambil data user
$userId = $_SESSION['user_id'];
$userName = $_SESSION['user']['name'] ?? $_SESSION['nama'] ?? 'User';
$userSeksi = $_SESSION['user']['seksi'] ?? $_SESSION['seksi'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $barang_id = (int)($_POST['barang_id'] ?? 0);
    $qty = (int)($_POST['qty'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');
    
    try {
        // Validasi input
        if (empty($barang_id) || empty($qty) || empty($keterangan)) {
            header('Location: user_request.php?error=empty_fields');
            exit;
        }
        
        if ($qty <= 0) {
            header('Location: user_request.php?error=invalid_qty');
            exit;
        }
        
        // Insert request
        $stmt = $pdo->prepare("INSERT INTO request_barang (user_id, barang_id, qty, keterangan, seksi, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$userId, $barang_id, $qty, $keterangan, $userSeksi]);
        
        header('Location: dashboard_user_modern.php?success=request_submitted');
        exit;
        
    } catch (Exception $e) {
        header('Location: user_request.php?error=system_error');
        exit;
    }
}

// Ambil daftar barang
try {
    // Cek apakah ada data barang
    $barangCount = $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
    
    if ($barangCount == 0) {
        // Jika tidak ada barang, buat sample data
        $sampleBarang = [
            ['name' => 'Pulpen Pilot', 'stok' => 100, 'satuan' => 'pcs'],
            ['name' => 'Kertas A4', 'stok' => 50, 'satuan' => 'rim'],
            ['name' => 'Stapler', 'stok' => 25, 'satuan' => 'pcs'],
            ['name' => 'Penghapus', 'stok' => 75, 'satuan' => 'pcs'],
            ['name' => 'Penggaris', 'stok' => 30, 'satuan' => 'pcs'],
            ['name' => 'Map Folder', 'stok' => 40, 'satuan' => 'pcs'],
            ['name' => 'Binder Clip', 'stok' => 200, 'satuan' => 'pcs'],
            ['name' => 'Tipe-X', 'stok' => 60, 'satuan' => 'pcs'],
            ['name' => 'Highlighter', 'stok' => 35, 'satuan' => 'pcs'],
            ['name' => 'Post-it Note', 'stok' => 80, 'satuan' => 'pack']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO barang (name, stok, satuan) VALUES (?, ?, ?)");
        foreach ($sampleBarang as $item) {
            $stmt->execute([$item['name'], $item['stok'], $item['satuan']]);
        }
    }
    
    // Ambil semua barang (tidak hanya yang stok > 0)
    $barang = $pdo->query("SELECT * FROM barang ORDER BY nama ASC")->fetchAll();
    
} catch (Exception $e) {
    $barang = [];
    error_log("Error loading barang: " . $e->getMessage());
}

// Ambil request history user (mendukung pencarian)
try {
    $q = trim($_GET['q'] ?? '');
    $like = "%" . $q . "%";
    if ($q !== '') {
        $userRequests = $pdo->prepare("\n        SELECT rb.*, b.nama as barang_name, rb.status, rb.created_at as tanggal_request\n        FROM request_barang rb\n        LEFT JOIN barang b ON b.id = rb.barang_id\n        WHERE rb.user_id = ? AND (b.nama LIKE ? OR rb.status LIKE ? OR DATE(rb.created_at) LIKE ?)\n        ORDER BY rb.created_at DESC\n        LIMIT 50\n        ");
        $userRequests->execute([$userId, $like, $like, $like]);
    } else {
        $userRequests = $pdo->prepare("\n        SELECT rb.*, b.nama as barang_name, rb.status, rb.created_at as tanggal_request\n        FROM request_barang rb\n        LEFT JOIN barang b ON b.id = rb.barang_id\n        WHERE rb.user_id = ?\n        ORDER BY rb.created_at DESC\n        LIMIT 50\n        ");
        $userRequests->execute([$userId]);
    }
    $requests = $userRequests->fetchAll();
} catch (Exception $e) {
    $requests = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Barang - WebStationery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #4facfe;
            --warning-color: #43e97b;
            --danger-color: #fa709a;
            --dark-color: #2d3748;
            --light-color: #f7fafc;
            --shadow: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-lg: 0 20px 40px rgba(0,0,0,0.15);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before { display: none; }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes floatingOrbs {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg);
                opacity: 0.7;
            }
            25% { 
                transform: translateY(-20px) rotate(90deg);
                opacity: 1;
            }
            50% { 
                transform: translateY(-40px) rotate(180deg);
                opacity: 0.8;
            }
            75% { 
                transform: translateY(-20px) rotate(270deg);
                opacity: 1;
            }
        }

        .header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 1rem 0;
            margin-bottom: 1rem;
            border-radius: 0 0 0.8rem 0.8rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
            min-height: 60px;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            background-size: 20px 20px;
            opacity: 0.3;
            animation: headerPattern 20s linear infinite;
        }

        @keyframes headerPattern {
            from { background-position: 0 0; }
            to { background-position: 200px 200px; }
        }

        .card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(247, 250, 252, 0.8));
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 0.8rem;
            box-shadow: var(--shadow);
            margin-bottom: 1rem;
            position: relative;
            overflow: hidden;
        }

        @keyframes cardFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-3px) rotate(0.5deg); }
            50% { transform: translateY(-6px) rotate(0deg); }
            75% { transform: translateY(-3px) rotate(-0.5deg); }
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .card-header {
            background: linear-gradient(135deg, #ffffff, #f7fafc);
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            border-radius: 0.8rem 0.8rem 0 0;
            padding: 1rem 1.25rem;
        }

        .card-header h5 {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 0.6rem;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            box-shadow: var(--shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-lg);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-outline-light {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.35);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.6rem;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            backdrop-filter: blur(15px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-outline-light:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.25), rgba(255, 255, 255, 0.15));
            color: white;
            transform: translateY(-1px) scale(1.02);
            box-shadow: var(--shadow);
        }

        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 0.6rem;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            box-shadow: var(--shadow);
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, var(--warning-color), #38f9d7) !important;
            color: white;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, var(--success-color), #00f2fe) !important;
            color: white;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, var(--danger-color), #fee140) !important;
            color: white;
        }

        .form-control, .form-select {
            border: 2px solid rgba(103, 126, 234, 0.2);
            border-radius: 0.6rem;
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(103, 126, 234, 0.25);
            background: white;
        }

        .table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 0.8rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            font-size: 0.9rem;
        }

        .table th {
            background: linear-gradient(135deg, #f7fafc, #f1f5f9);
            color: var(--dark-color);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 2px solid var(--primary-color);
            padding: 0.8rem 1rem;
        }

        .table td {
            color: var(--dark-color);
            font-weight: 500;
            font-size: 0.85rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            padding: 0.7rem 1rem;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(103, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
            transform: scale(1.005);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1.5rem;
            color: var(--dark-color);
            background: linear-gradient(135deg, rgba(247, 250, 252, 0.5), rgba(241, 245, 249, 0.3));
            border-radius: 1rem;
            border: 2px dashed rgba(103, 126, 234, 0.3);
            margin: 1.5rem 0;
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 0.8rem;
            opacity: 0.7;
            color: var(--primary-color);
        }

        .empty-state h4 {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.4rem;
        }

        .empty-state p {
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        /* Modern enhancements */
        .card-body {
            padding: 1.25rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .input-group {
            margin-bottom: 1rem;
        }

        .input-group-text {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 0.6rem 0 0 0.6rem;
            font-weight: 600;
        }

        .search-input {
            border-radius: 0 0.6rem 0.6rem 0;
        }

        .btn-search {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 0.6rem;
            color: white;
            padding: 0.6rem 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-search:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .alert {
            border-radius: 0.6rem;
            border: none;
            font-size: 0.9rem;
            padding: 0.8rem 1rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(79, 172, 254, 0.1), rgba(0, 242, 254, 0.1));
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(250, 112, 154, 0.1), rgba(254, 225, 64, 0.1));
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(67, 233, 123, 0.1), rgba(56, 249, 215, 0.1));
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .header {
                padding: 0.8rem 0;
                margin-bottom: 0.8rem;
            }
            
            .card {
                margin-bottom: 0.8rem;
            }
            
            .btn-primary, .btn-outline-light {
                font-size: 0.8rem;
                padding: 0.5rem 1rem;
            }
            
            .table {
                font-size: 0.8rem;
            }
            
            .table th, .table td {
                padding: 0.6rem 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 style="font-size: 1.5rem; font-weight: 700; margin: 0;"><i class="fas fa-shopping-cart me-2"></i>Request Item</h2>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-light text-dark" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;">
                        <i class="fas fa-user me-1"></i><?= htmlspecialchars($userName) ?>
                    </span>
                    <a href="dashboard_user_modern.php" class="btn btn-outline-light ms-2">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Request Form -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-plus me-2"></i>Buat Request Item
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="user_request.php">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="mb-3">
                                <label for="barang_id" class="form-label">Pilih Item</label>
                                <select class="form-select" id="barang_id" name="barang_id" required>
                                    <option value="">-- Pilih Item --</option>
                                    <?php if (empty($barang)): ?>
                                        <option value="" disabled>Belum ada Item tersedia</option>
                                    <?php else: ?>
                                        <?php foreach ($barang as $item): ?>
                                        <option value="<?= $item['id'] ?>" data-stok="<?= $item['stok'] ?>" data-satuan="<?= htmlspecialchars($item['satuan'] ?? 'pcs') ?>">
                                            <?= htmlspecialchars($item['nama']) ?> 
                                            (Stok: <?= $item['stok'] ?> <?= htmlspecialchars($item['satuan'] ?? 'pcs') ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <?php if (empty($barang)): ?>
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Belum ada Item tersedia. Silakan hubungi PIC.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="qty" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="qty" name="qty" min="1" required>
                                <div class="form-text">Stok tersedia: <span id="stok-info">-</span></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Alasan request Item..." required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Seksi/Departemen</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($userSeksi) ?>" readonly>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-1"></i>Ajukan Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Request History -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>History Request Saya
                            </h5>
                            <form class="d-flex" method="GET" action="user_request.php">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control search-input" name="q" placeholder="Cari item / status / tanggal" value="<?= htmlspecialchars($q ?? '') ?>">
                                    <button class="btn btn-search" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($requests)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada request</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($requests as $request): ?>
                                        <tr>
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
                                            <td><?= date('d/m/Y', strtotime($request['tanggal_request'])) ?></td>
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
    <script>
        // Update stok info when barang is selected
        document.getElementById('barang_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stokInfo = document.getElementById('stok-info');
            const qtyInput = document.getElementById('qty');
            
            if (selectedOption.value) {
                const stok = selectedOption.dataset.stok;
                const satuan = selectedOption.dataset.satuan || 'pcs';
                stokInfo.textContent = stok + ' ' + satuan;
                qtyInput.max = stok;
                qtyInput.placeholder = 'Masukkan jumlah (max: ' + stok + ')';
            } else {
                stokInfo.textContent = '-';
                qtyInput.max = '';
                qtyInput.placeholder = 'Masukkan jumlah';
            }
        });
        
        // Validate qty input
        document.getElementById('qty').addEventListener('input', function() {
            const maxStok = parseInt(this.max);
            if (this.value > maxStok) {
                this.setCustomValidity('Jumlah tidak boleh melebihi stok tersedia');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
