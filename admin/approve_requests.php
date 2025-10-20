<?php
// Halaman untuk admin approve/reject request
require_once 'header.php';
require_once __DIR__.'/../config/db.php';

// Handle approve/reject action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $requestId = (int)($_POST['request_id'] ?? 0);
    $action = $_POST['action'];
    $adminNote = trim($_POST['admin_note'] ?? '');
    
    try {
        if ($action === 'approve') {
            $stmt = $pdo->prepare("UPDATE request_barang SET status = 'approved', admin_note = ?, approved_at = NOW() WHERE id = ?");
            $stmt->execute([$adminNote, $requestId]);
            $message = "Request berhasil disetujui!";
        } elseif ($action === 'reject') {
            $stmt = $pdo->prepare("UPDATE request_barang SET status = 'rejected', admin_note = ?, rejected_at = NOW() WHERE id = ?");
            $stmt->execute([$adminNote, $requestId]);
            $message = "Request berhasil ditolak!";
        }
        
        header('Location: approve_requests.php?success=' . urlencode($message));
        exit;
        
    } catch (Exception $e) {
        header('Location: approve_requests.php?error=system_error');
        exit;
    }
}

// Ambil semua request yang pending
try {
    $requests = $pdo->query("
        SELECT rb.*, u.name as user_name, u.seksi, b.nama as barang_name, b.stok as barang_stok
        FROM request_barang rb 
        LEFT JOIN users u ON u.id = rb.user_id 
        LEFT JOIN barang b ON b.id = rb.barang_id 
        WHERE rb.status = 'pending'
        ORDER BY rb.created_at ASC
    ")->fetchAll();
} catch (Exception $e) {
    $requests = [];
}

// Ambil statistik
try {
    $stats = $pdo->query("
        SELECT 
            COUNT(*) as total_pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as total_approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as total_rejected
        FROM request_barang
    ")->fetch();
} catch (Exception $e) {
    $stats = ['total_pending' => 0, 'total_approved' => 0, 'total_rejected' => 0];
}
?>

<div class='row mb-4'>
    <div class='col-12'>
        <div class='d-flex justify-content-between align-items-center mb-3'>
            <h2><i class='fas fa-check-circle me-2'></i>Approve Request Barang</h2>
            <a href='dashboard.php' class='btn btn-outline-secondary'>
                <i class='fas fa-arrow-left me-1'></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class='row mb-4'>
    <div class='col-md-4'>
        <div class='card' style='background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; border: none;'>
            <div class='card-body'>
                <h5 class='card-title'><i class='fas fa-clock me-2'></i>Pending Requests</h5>
                <h3><?= $stats['total_pending'] ?></h3>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card' style='background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none;'>
            <div class='card-body'>
                <h5 class='card-title'><i class='fas fa-check me-2'></i>Approved</h5>
                <h3><?= $stats['total_approved'] ?></h3>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card' style='background: linear-gradient(135deg, #dc3545, #e74c3c); color: white; border: none;'>
            <div class='card-body'>
                <h5 class='card-title'><i class='fas fa-times me-2'></i>Rejected</h5>
                <h3><?= $stats['total_rejected'] ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Requests Table -->
<div class='row'>
    <div class='col-12'>
        <div class='card'>
            <div class='card-header'>
                <h5 class='mb-0'>
                    <i class='fas fa-list me-2'></i>Request yang Menunggu Persetujuan
                </h5>
            </div>
            <div class='card-body'>
                <?php if (empty($requests)): ?>
                    <div class='text-center py-5'>
                        <i class='fas fa-check-circle fa-3x text-success mb-3'></i>
                        <h4>Tidak ada request pending</h4>
                        <p class='text-muted'>Semua request sudah diproses</p>
                    </div>
                <?php else: ?>
                    <div class='table-responsive'>
                        <table class='table table-hover'>
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Seksi</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Stok Tersedia</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal Request</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($request['user_name']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($request['seksi']) ?></td>
                                    <td><?= htmlspecialchars($request['barang_name']) ?></td>
                                    <td>
                                        <span class='badge bg-primary'><?= $request['jumlah'] ?></span>
                                    </td>
                                    <td>
                                        <span class='badge bg-info'><?= $request['barang_stok'] ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($request['keterangan']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                                    <td>
                                        <div class='btn-group' role='group'>
                                            <button class='btn btn-success btn-sm' onclick='approveRequest(<?= $request['id'] ?>, "<?= htmlspecialchars($request['barang_name']) ?>", <?= $request['qty'] ?>, <?= $request['barang_stok'] ?>)'>
                                                <i class='fas fa-check'></i> Approve
                                            </button>
                                            <button class='btn btn-danger btn-sm' onclick='rejectRequest(<?= $request['id'] ?>, "<?= htmlspecialchars($request['barang_name']) ?>")'>
                                                <i class='fas fa-times'></i> Reject
                                            </button>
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

<!-- Approve Modal -->
<div class='modal fade' id='approveModal' tabindex='-1'>
    <div class='modal-dialog'>
        <div class='modal-content'>
            <div class='modal-header'>
                <h5 class='modal-title'>Approve Request</h5>
                <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
            </div>
            <form method='POST' action='approve_requests.php'>
                <div class='modal-body'>
                    <input type='hidden' name='action' value='approve'>
                    <input type='hidden' name='request_id' id='approve_request_id'>
                    
                    <div class='mb-3'>
                        <label class='form-label'>Barang</label>
                        <input type='text' class='form-control' id='approve_barang' readonly>
                    </div>
                    
                    <div class='mb-3'>
                        <label class='form-label'>Jumlah Request</label>
                        <input type='text' class='form-control' id='approve_jumlah' readonly>
                    </div>
                    
                    <div class='mb-3'>
                        <label class='form-label'>Stok Tersedia</label>
                        <input type='text' class='form-control' id='approve_stok' readonly>
                    </div>
                    
                    <div class='mb-3'>
                        <label for='approve_note' class='form-label'>Catatan PIC (Opsional)</label>
                        <textarea class='form-control' id='approve_note' name='admin_note' rows='3' placeholder='Catatan untuk user...'></textarea>
                    </div>
                    
                    <div class='alert alert-warning'>
                        <i class='fas fa-exclamation-triangle me-2'></i>
                        Pastikan stok mencukupi sebelum approve!
                    </div>
                </div>
                <div class='modal-footer'>
                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Batal</button>
                    <button type='submit' class='btn btn-success'>Approve Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class='modal fade' id='rejectModal' tabindex='-1'>
    <div class='modal-dialog'>
        <div class='modal-content'>
            <div class='modal-header'>
                <h5 class='modal-title'>Reject Request</h5>
                <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
            </div>
            <form method='POST' action='approve_requests.php'>
                <div class='modal-body'>
                    <input type='hidden' name='action' value='reject'>
                    <input type='hidden' name='request_id' id='reject_request_id'>
                    
                    <div class='mb-3'>
                        <label class='form-label'>Barang</label>
                        <input type='text' class='form-control' id='reject_barang' readonly>
                    </div>
                    
                    <div class='mb-3'>
                        <label for='reject_note' class='form-label'>Alasan Penolakan</label>
                        <textarea class='form-control' id='reject_note' name='admin_note' rows='3' placeholder='Berikan alasan mengapa request ditolak...' required></textarea>
                    </div>
                </div>
                <div class='modal-footer'>
                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Batal</button>
                    <button type='submit' class='btn btn-danger'>Reject Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function approveRequest(requestId, barangName, jumlah, stok) {
    document.getElementById('approve_request_id').value = requestId;
    document.getElementById('approve_barang').value = barangName;
    document.getElementById('approve_jumlah').value = jumlah;
    document.getElementById('approve_stok').value = stok;
    
    // Warning if stok tidak mencukupi
    if (jumlah > stok) {
        document.querySelector('#approveModal .alert').innerHTML = 
            '<i class="fas fa-exclamation-triangle me-2"></i><strong>PERINGATAN:</strong> Jumlah request (' + jumlah + ') melebihi stok tersedia (' + stok + ')!';
        document.querySelector('#approveModal .alert').className = 'alert alert-danger';
    } else {
        document.querySelector('#approveModal .alert').innerHTML = 
            '<i class="fas fa-check-circle me-2"></i>Stok mencukupi untuk request ini.';
        document.querySelector('#approveModal .alert').className = 'alert alert-success';
    }
    
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function rejectRequest(requestId, barangName) {
    document.getElementById('reject_request_id').value = requestId;
    document.getElementById('reject_barang').value = barangName;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>

<?php require_once 'footer.php'; ?>
