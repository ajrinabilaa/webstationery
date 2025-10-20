<?php 
// Start output buffering to prevent headers already sent error
ob_start();

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'header.php'; 
require_once __DIR__.'/../config/db.php';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])){
    if($_POST['action'] === 'add'){
        $barang_id = isset($_POST['barang_id']) ? (int)$_POST['barang_id'] : 0;
        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;
        $supplier = isset($_POST['supplier']) ? trim($_POST['supplier']) : '';
        $no_po = isset($_POST['no_po']) ? trim($_POST['no_po']) : '';
        $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';
        
        // Validate input
        if($barang_id <= 0) {
            ob_clean();
            header('Location: recip.php?error=Barang+tidak+valid');
            exit;
        }
        
        if($qty <= 0) {
            ob_clean();
            header('Location: recip.php?error=Jumlah+harus+lebih+dari+0');
            exit;
        }
        
        if(empty($supplier)) {
            ob_clean();
            header('Location: recip.php?error=Supplier+harus+diisi');
            exit;
        }
        
        try {
            // Insert to recip table
            $stmt = $pdo->prepare('INSERT INTO recip_barang (barang_id, qty, supplier, no_po, keterangan) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$barang_id, $qty, $supplier, $no_po, $keterangan]);
            
            // Update stock
            $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
            $stmt->execute([$qty, $barang_id]);
            
            // Insert to barang_masuk for history
            $stmt = $pdo->prepare('INSERT INTO barang_masuk (barang_id, qty, created_at) VALUES (?, ?, NOW())');
            $stmt->execute([$barang_id, $qty]);
            
            ob_clean();
            header('Location: recip.php?success=Barang+berhasil+ditambahkan');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: recip.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
}

// Get all recip records
try {
    $stmt = $pdo->prepare('
        SELECT r.*, b.nama as barang_nama 
        FROM recip_barang r 
        JOIN barang b ON r.barang_id = b.id 
        ORDER BY r.created_at DESC
    ');
    $stmt->execute();
    $recip_records = $stmt->fetchAll();
} catch (Exception $e) {
    $recip_records = [];
}

// Get all barang for dropdown
try {
    $stmt = $pdo->prepare('SELECT * FROM barang ORDER BY nama');
    $stmt->execute();
    $barang_list = $stmt->fetchAll();
} catch (Exception $e) {
    $barang_list = [];
}

// Get all pending requests
try {
    $stmt = $pdo->prepare('
        SELECT r.*, b.nama as barang_nama, u.email as user_email 
        FROM request_barang r 
        JOIN barang b ON r.barang_id = b.id 
        JOIN users u ON r.user_id = u.id 
        WHERE r.status = "pending"
        ORDER BY r.created_at DESC
    ');
    $stmt->execute();
    $pending_requests = $stmt->fetchAll();
} catch (Exception $e) {
    $pending_requests = [];
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        Receipt & Approval
                    </h3>
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
                <div class="card-body">
                    <!-- Success/Error Messages -->
                    <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= htmlspecialchars($_GET['success']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($_GET['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Pending Requests for Approval -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-clock me-2"></i>
                                        Permintaan Menunggu Persetujuan
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if(empty($pending_requests)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>Tidak ada permintaan yang menunggu persetujuan</p>
                                    </div>
                                    <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>User</th>
                                                    <th>Barang</th>
                                                    <th>Jumlah</th>
                                                    <th>Keterangan</th>
                                                    <th>Tanggal</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($pending_requests as $index => $request): ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td><?= htmlspecialchars(str_replace('nik_', '', $request['user_email'])) ?></td>
                                                    <td><?= htmlspecialchars($request['barang_nama']) ?></td>
                                                    <td><?= $request['qty'] ?></td>
                                                    <td><?= htmlspecialchars($request['keterangan']) ?></td>
                                                    <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <form method="POST" action="request.php" style="display: inline;">
                                                                <input type="hidden" name="action" value="update_status">
                                                                <input type="hidden" name="id" value="<?= $request['id'] ?>">
                                                                <input type="hidden" name="status" value="approved">
                                                                <button type="submit" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-check me-1"></i>Setujui
                                                                </button>
                                                            </form>
                                                            <form method="POST" action="request.php" style="display: inline;">
                                                                <input type="hidden" name="action" value="update_status">
                                                                <input type="hidden" name="id" value="<?= $request['id'] ?>">
                                                                <input type="hidden" name="status" value="rejected">
                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-times me-1"></i>Tolak
                                                                </button>
                                                            </form>
                                                        </div>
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

                    <!-- Add Receipt Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-plus me-2"></i>
                                        Tambah Barang Masuk
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="recip.php">
                                        <input type="hidden" name="action" value="add">
                                        
                                        <div class="mb-3">
                                            <label for="barang_id" class="form-label">Pilih Barang</label>
                                            <select class="form-select" id="barang_id" name="barang_id" required>
                                                <option value="">-- Pilih Barang --</option>
                                                <?php foreach($barang_list as $barang): ?>
                                                <option value="<?= $barang['id'] ?>">
                                                    <?= htmlspecialchars($barang['nama']) ?> 
                                                    (Stok: <?= $barang['stok'] ?>)
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="qty" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="qty" name="qty" min="1" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="supplier" class="form-label">Supplier</label>
                                            <input type="text" class="form-control" id="supplier" name="supplier" required placeholder="Nama supplier">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="no_po" class="form-label">No. PO (Optional)</label>
                                            <input type="text" class="form-control" id="no_po" name="no_po" placeholder="Nomor Purchase Order">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="keterangan" class="form-label">Keterangan</label>
                                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan..."></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>
                                            Tambah Barang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Receipt History -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-history me-2"></i>
                                        Riwayat Barang Masuk
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Barang</th>
                                                    <th>Jumlah</th>
                                                    <th>Supplier</th>
                                                    <th>No. PO</th>
                                                    <th>Keterangan</th>
                                                    <th>Tanggal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(empty($recip_records)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">
                                                        <i class="fas fa-inbox me-2"></i>
                                                        Belum ada riwayat barang masuk
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach($recip_records as $index => $record): ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td><?= htmlspecialchars($record['barang_nama']) ?></td>
                                                    <td><?= $record['qty'] ?></td>
                                                    <td><?= htmlspecialchars($record['supplier']) ?></td>
                                                    <td><?= htmlspecialchars($record['no_po']) ?></td>
                                                    <td><?= htmlspecialchars($record['keterangan']) ?></td>
                                                    <td><?= date('d/m/Y H:i', strtotime($record['created_at'])) ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const barang_id = document.getElementById('barang_id').value;
    const qty = document.getElementById('qty').value;
    const supplier = document.getElementById('supplier').value;
    
    if(!barang_id || !qty || !supplier) {
        e.preventDefault();
        return false;
    }
    
    if(parseInt(qty) <= 0) {
        e.preventDefault();
        return false;
    }
});
</script>

<?php require_once 'footer.php'; ?>