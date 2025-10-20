<?php 
// Start output buffering to prevent headers already sent error
ob_start();

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set default user_id if not in session (for testing purposes)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 2; // Use existing user ID 2 (nabila)
}

require_once 'header.php'; 
require_once __DIR__.'/../config/db.php';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])){
    if($_POST['action'] === 'add'){
        $user_id = $_SESSION['user_id'] ?? null;
        $barang_id = isset($_POST['barang_id']) ? (int)$_POST['barang_id'] : 0;
        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;
        $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';
        $seksi = isset($_POST['seksi']) ? trim($_POST['seksi']) : '';
        
        try {
            // Validasi data tidak lengkap
            if(empty($user_id) || empty($barang_id) || empty($qty) || empty($keterangan) || empty($seksi)) {
                header('Location: request.php?action=add&error=incomplete_data');
                exit;
            }
            
            // Validasi jumlah harus positif
            if($qty <= 0) {
                header('Location: request.php?action=add&error=invalid_qty');
                exit;
            }
            
            // Pastikan user_id valid
            $checkUser = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = ?");
            $checkUser->execute([$user_id]);
            if($checkUser->fetchColumn() == 0) {
                header('Location: ../login.php?error=user_not_found');
                exit;
            }
            
            // Pastikan barang_id valid
            $checkBarang = $pdo->prepare("SELECT COUNT(*) FROM barang WHERE id = ?");
            $checkBarang->execute([$barang_id]);
            if($checkBarang->fetchColumn() == 0) {
                header('Location: request.php?action=add&error=item_not_found');
                exit;
            }
            
            // Insert ke tabel request_barang
            $stmt = $pdo->prepare('INSERT INTO request_barang (user_id, barang_id, qty, keterangan, seksi, status) VALUES (?, ?, ?, ?, ?, "pending")');
            $stmt->execute([$user_id, $barang_id, $qty, $keterangan, $seksi]);
            
            header('Location: request.php?success=request_submitted');
            exit;
            
        } catch (PDOException $e) {
            header('Location: request.php?action=add&error=system_error');
            exit;
        }
    }
    
    if($_POST['action'] === 'update_status'){
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $status = isset($_POST['status']) ? $_POST['status'] : '';
        
        try {
            // Validate input
            if($id <= 0) {
                header('Location: request.php?error=invalid_id');
                exit;
            }
            
            if(!in_array($status, ['approved', 'rejected'])) {
                header('Location: request.php?error=invalid_status');
                exit;
            }
            
            $stmt = $pdo->prepare('UPDATE request_barang SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            
            $statusText = $status === 'approved' ? 'disetujui' : 'ditolak';
            header('Location: request.php?success=request_' . $status);
            exit;
            
        } catch (PDOException $e) {
            header('Location: request.php?error=system_error');
            exit;
        }
    }
}

// Get all requests
try {
    $stmt = $pdo->prepare('
        SELECT r.*, b.nama as barang_nama, u.email as user_email, u.name as user_name, u.seksi as user_seksi
        FROM request_barang r 
        JOIN barang b ON r.barang_id = b.id 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.created_at DESC
    ');
    $stmt->execute();
    $requests = $stmt->fetchAll();
} catch (Exception $e) {
    $requests = [];
}

// Get all barang for dropdown
try {
    $stmt = $pdo->prepare('SELECT * FROM barang ORDER BY nama');
    $stmt->execute();
    $barang_list = $stmt->fetchAll();
} catch (Exception $e) {
    $barang_list = [];
}

// Get unique seksi from users table (from SIMHC data)
try {
    $stmt = $pdo->prepare('SELECT DISTINCT seksi FROM users WHERE seksi IS NOT NULL AND seksi != "" AND seksi != "-" ORDER BY seksi');
    $stmt->execute();
    $seksi_list = $stmt->fetchAll();
} catch (Exception $e) {
    $seksi_list = [];
}

// Get current user's seksi for auto-selection
$current_user_seksi = '';
if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare('SELECT seksi FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
        if ($user_data && !empty($user_data['seksi']) && $user_data['seksi'] !== '-') {
            $current_user_seksi = $user_data['seksi'];
        }
    } catch (Exception $e) {
        $current_user_seksi = '';
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>
                        Request Item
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

                    <!-- Add Request Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-plus me-2"></i>
                                        Ajukan Request Item
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="request.php?action=add">
                                        <input type="hidden" name="action" value="add">
                                        
                                        <div class="mb-3">
                                            <label for="barang_id" class="form-label">Pilih Item</label>
                                            <select class="form-select" id="barang_id" name="barang_id" required>
                                                <option value="">-- Pilih Item --</option>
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
                                            <label for="keterangan" class="form-label">Keterangan</label>
                                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required placeholder="Alasan permintaan barang..."></textarea>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="seksi" class="form-label">Seksi/Bagian</label>
                                            <select class="form-select" id="seksi" name="seksi" required>
                                                <option value="">-- Pilih Seksi --</option>
                                                <?php foreach($seksi_list as $seksi): ?>
                                                <option value="<?= htmlspecialchars($seksi['seksi']) ?>" 
                                                    <?= ($current_user_seksi === $seksi['seksi']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($seksi['seksi']) ?>
                                                    <?= ($current_user_seksi === $seksi['seksi']) ? ' (Seksi Anda)' : '' ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if($current_user_seksi): ?>
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Seksi Anda: <strong><?= htmlspecialchars($current_user_seksi) ?></strong>
                                            </small>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane me-2"></i>
                                            Kirim Permintaan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Requests List -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-list me-2"></i>
                                        Daftar Request Item
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>User</th>
                                                    <th>Seksi</th>
                                                    <th>Item</th>
                                                    <th>Jumlah</th>
                                                    <th>Keterangan</th>
                                                    <th>Status</th>
                                                    <th>Tanggal</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(empty($requests)): ?>
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">
                                                        <i class="fas fa-inbox me-2"></i>
                                                        Belum ada permintaan
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach($requests as $index => $request): ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td>
                                                        <div class="fw-bold"><?= htmlspecialchars($request['user_name']) ?></div>
                                                        <small class="text-muted"><?= htmlspecialchars(str_replace('nik_', '', $request['user_email'])) ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info"><?= htmlspecialchars($request['seksi']) ?></span>
                                                        <?php if($request['seksi'] !== $request['user_seksi']): ?>
                                                        <br><small class="text-muted">User: <?= htmlspecialchars($request['user_seksi']) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($request['barang_nama']) ?></td>
                                                    <td><?= $request['qty'] ?></td>
                                                    <td><?= htmlspecialchars($request['keterangan']) ?></td>
                                                    <td>
                                                        <?php
                                                        $status_class = '';
                                                        $status_text = '';
                                                        switch($request['status']) {
                                                            case 'pending':
                                                                $status_class = 'warning';
                                                                $status_text = 'Menunggu';
                                                                break;
                                                            case 'approved':
                                                                $status_class = 'success';
                                                                $status_text = 'Disetujui';
                                                                break;
                                                            case 'rejected':
                                                                $status_class = 'danger';
                                                                $status_text = 'Ditolak';
                                                                break;
                                                        }
                                                        ?>
                                                        <span class="badge bg-<?= $status_class ?>">
                                                            <?= $status_text ?>
                                                        </span>
                                                    </td>
                                                    <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                                                    <td>
                                                        <?php if($request['status'] == 'pending'): ?>
                                                        <div class="btn-group" role="group">
                                                            <form method="POST" action="request.php" style="display: inline;">
                                                                <input type="hidden" name="action" value="update_status">
                                                                <input type="hidden" name="id" value="<?= $request['id'] ?>">
                                                                <input type="hidden" name="status" value="approved">
                                                                <button type="submit" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                            <form method="POST" action="request.php" style="display: inline;">
                                                                <input type="hidden" name="action" value="update_status">
                                                                <input type="hidden" name="id" value="<?= $request['id'] ?>">
                                                                <input type="hidden" name="status" value="rejected">
                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                        <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </td>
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
    const keterangan = document.getElementById('keterangan').value;
    const seksi = document.getElementById('seksi').value;
    
    if(!barang_id || !qty || !keterangan || !seksi) {
        e.preventDefault();
        return false;
    }
    
    if(parseInt(qty) <= 0) {
        e.preventDefault();
        return false;
    }
    
    // Validasi khusus untuk seksi
    if(seksi === '') {
        e.preventDefault();
        return false;
    }
});
</script>

<?php require_once 'footer.php'; ?>