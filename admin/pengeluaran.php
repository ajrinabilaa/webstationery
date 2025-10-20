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
        $customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
        $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';
        
        // Validate input
        if($barang_id <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=Barang+tidak+valid');
            exit;
        }
        
        if($qty <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=Jumlah+harus+lebih+dari+0');
            exit;
        }
        
        if($customer_id <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=Customer+tidak+valid');
            exit;
        }
        
        try {
            // Check if stock is sufficient
            $stmt = $pdo->prepare('SELECT stok FROM barang WHERE id = ?');
            $stmt->execute([$barang_id]);
            $current_stock = $stmt->fetchColumn();
            
            if($current_stock < $qty){
                ob_clean();
                header('Location: pengeluaran.php?error=Stok+tidak+cukup.+Stok+tersedia:+' . $current_stock);
                exit;
            }
            
            // Insert to barang_keluar
            $stmt = $pdo->prepare('INSERT INTO barang_keluar (barang_id, qty, customer_id, keterangan, created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute([$barang_id, $qty, $customer_id, $keterangan]);
            
            // Update stock
            $stmt = $pdo->prepare('UPDATE barang SET stok = stok - ? WHERE id = ?');
            $stmt->execute([$qty, $barang_id]);
            
            ob_clean();
            header('Location: pengeluaran.php?success=Barang+berhasil+keluar');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: pengeluaran.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
    
    if($_POST['action'] === 'update'){
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $barang_id = isset($_POST['barang_id']) ? (int)$_POST['barang_id'] : 0;
        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;
        $customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
        $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';
        
        // Validate input
        if($id <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=ID+tidak+valid');
            exit;
        }
        
        if($barang_id <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=Barang+tidak+valid');
            exit;
        }
        
        if($qty <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=Jumlah+harus+lebih+dari+0');
            exit;
        }
        
        try {
            // Get old data first
            $stmt = $pdo->prepare('SELECT barang_id, qty FROM barang_keluar WHERE id = ?');
            $stmt->execute([$id]);
            $old_data = $stmt->fetch();
            
            if($old_data){
                // Revert old stock
                $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
                $stmt->execute([$old_data['qty'], $old_data['barang_id']]);
                
                // Check if new stock is sufficient
                $stmt = $pdo->prepare('SELECT stok FROM barang WHERE id = ?');
                $stmt->execute([$barang_id]);
                $current_stock = $stmt->fetchColumn();
                
                if($current_stock < $qty){
                    ob_clean();
                    header('Location: pengeluaran.php?error=Stok+tidak+cukup');
                    exit;
                }
                
                // Update pengeluaran record
                $stmt = $pdo->prepare('UPDATE barang_keluar SET barang_id = ?, qty = ?, customer_id = ?, keterangan = ? WHERE id = ?');
                $stmt->execute([$barang_id, $qty, $customer_id, $keterangan, $id]);
                
                // Apply new stock
                $stmt = $pdo->prepare('UPDATE barang SET stok = stok - ? WHERE id = ?');
                $stmt->execute([$qty, $barang_id]);
            }
            
            ob_clean();
            header('Location: pengeluaran.php?success=Data+berhasil+diupdate');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: pengeluaran.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
    
    if($_POST['action'] === 'delete'){
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if($id <= 0) {
            ob_clean();
            header('Location: pengeluaran.php?error=ID+tidak+valid');
            exit;
        }
        
        try {
            // Get data first
            $stmt = $pdo->prepare('SELECT barang_id, qty FROM barang_keluar WHERE id = ?');
            $stmt->execute([$id]);
            $data = $stmt->fetch();
            
            if($data){
                // Revert stock
                $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
                $stmt->execute([$data['qty'], $data['barang_id']]);
                
                // Delete record
                $stmt = $pdo->prepare('DELETE FROM barang_keluar WHERE id = ?');
                $stmt->execute([$id]);
            }
            
            ob_clean();
            header('Location: pengeluaran.php?success=Data+berhasil+dihapus');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: pengeluaran.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
}

// Get all pengeluaran records
try {
    $stmt = $pdo->prepare('
        SELECT p.*, b.nama as barang_nama, c.nama as customer_nama 
        FROM barang_keluar p 
        JOIN barang b ON p.barang_id = b.id 
        LEFT JOIN customer c ON p.customer_id = c.id 
        ORDER BY p.created_at DESC
    ');
    $stmt->execute();
    $pengeluaran_records = $stmt->fetchAll();
} catch (Exception $e) {
    $pengeluaran_records = [];
}

// Get all barang for dropdown
try {
    $stmt = $pdo->prepare('SELECT * FROM barang ORDER BY nama');
    $stmt->execute();
    $barang_list = $stmt->fetchAll();
} catch (Exception $e) {
    $barang_list = [];
}

// Get all customers for dropdown
try {
    $stmt = $pdo->prepare('SELECT * FROM customer ORDER BY nama');
    $stmt->execute();
    $customer_list = $stmt->fetchAll();
} catch (Exception $e) {
    $customer_list = [];
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Purchasing Item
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

                    <!-- Add Pengeluaran Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-plus me-2"></i>
                                        Catat Purchasing Item
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="pengeluaran.php">
                                        <input type="hidden" name="action" value="add">
                                        
                                        <div class="mb-3">
                                            <label for="barang_id" class="form-label">Pilih Barang</label>
                                            <select class="form-select" id="barang_id" name="barang_id" required>
                                                <option value="">-- Pilih Barang --</option>
                                                <?php foreach($barang_list as $barang): ?>
                                                <option value="<?= $barang['id'] ?>" data-stock="<?= $barang['stok'] ?>">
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
                                            <label for="customer_id" class="form-label">Penerima</label>
                                            <select class="form-select" id="customer_id" name="customer_id" required>
                                                <option value="">-- Pilih Penerima --</option>
                                                <?php foreach($customer_list as $customer): ?>
                                                <option value="<?= $customer['id'] ?>">
                                                    <?= htmlspecialchars($customer['nama']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="keterangan" class="form-label">Keterangan</label>
                                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan purchasing..."></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-arrow-right me-2"></i>
                                            Catat Purchasing
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengeluaran Records -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-list me-2"></i>
                                        Riwayat Purchasing Item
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
                                                    <th>Penerima</th>
                                                    <th>Keterangan</th>
                                                    <th>Tanggal</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(empty($pengeluaran_records)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">
                                                        <i class="fas fa-inbox me-2"></i>
                                                        Belum ada riwayat purchasing
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach($pengeluaran_records as $index => $record): ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td><?= htmlspecialchars($record['barang_nama']) ?></td>
                                                    <td><?= $record['qty'] ?></td>
                                                    <td><?= htmlspecialchars($record['customer_nama'] ?? 'N/A') ?></td>
                                                    <td><?= htmlspecialchars($record['keterangan']) ?></td>
                                                    <td><?= date('d/m/Y H:i', strtotime($record['created_at'])) ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <button type="button" class="btn btn-warning btn-sm" 
                                                                    onclick="editRecord(<?= htmlspecialchars(json_encode($record)) ?>)"
                                                                    title="Edit Data">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </button>
                                                            <form method="POST" action="pengeluaran.php" style="display: inline;">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $record['id'] ?>">
                                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                                        title="Hapus Data">
                                                                    <i class="fas fa-trash"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </div>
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

<!-- Modern Edit Modal -->
<div id="editModal" class="modern-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeEditModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-edit"></i>
                Edit Purchasing Item
            </h3>
            <button class="modal-close" onclick="closeEditModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="edit_qty_modal">Jumlah Barang</label>
                <input type="number" id="edit_qty_modal" class="form-control" min="1" required>
                <small class="form-text">Masukkan jumlah yang baru</small>
            </div>
            <div class="form-group">
                <label for="edit_keterangan_modal">Keterangan</label>
                <textarea id="edit_keterangan_modal" class="form-control" rows="3" placeholder="Masukkan keterangan..."></textarea>
                <small class="form-text">Keterangan tambahan (opsional)</small>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeEditModal()">
                <i class="fas fa-times"></i> Batal
            </button>
            <button type="button" class="btn btn-primary" onclick="saveEdit()">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </div>
</div>

<style>
/* Modern Modal Styles */
.modern-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    animation: fadeIn 0.3s ease-out;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(5px);
}

.modal-content {
    position: relative;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow: hidden;
    animation: slideIn 0.3s ease-out;
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-title {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.modal-body {
    padding: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 0.95rem;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

.form-text {
    display: block;
    margin-top: 5px;
    color: #6c757d;
    font-size: 0.85rem;
}

.modal-footer {
    padding: 20px 25px;
    background: #f8f9fa;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { 
        opacity: 0;
        transform: translate(-50%, -60%);
    }
    to { 
        opacity: 1;
        transform: translate(-50%, -50%);
    }
}

/* Responsive */
@media (max-width: 576px) {
    .modal-content {
        width: 95%;
        margin: 20px;
    }
    
    .modal-header {
        padding: 15px 20px;
    }
    
    .modal-body {
        padding: 20px;
    }
    
    .modal-footer {
        padding: 15px 20px;
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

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
    const customer_id = document.getElementById('customer_id').value;
    
    if(!barang_id || !qty || !customer_id) {
        e.preventDefault();
        return false;
    }
    
    if(parseInt(qty) <= 0) {
        e.preventDefault();
        return false;
    }
});

// Global variable to store current record being edited
let currentEditRecord = null;

// Edit record function - Modern modal approach
function editRecord(record) {
    console.log('Editing record:', record);
    currentEditRecord = record;
    
    // Fill modal with current data
    document.getElementById('edit_qty_modal').value = record.qty;
    document.getElementById('edit_keterangan_modal').value = record.keterangan || '';
    
    // Show modal
    document.getElementById('editModal').style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

// Close modal function
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.body.style.overflow = 'auto'; // Restore scrolling
    currentEditRecord = null;
}

// Save edit function
function saveEdit() {
    if (!currentEditRecord) {
        return;
    }
    
    const newQty = document.getElementById('edit_qty_modal').value;
    const newKeterangan = document.getElementById('edit_keterangan_modal').value;
    
    // Validation
    if (!newQty || isNaN(newQty) || parseInt(newQty) <= 0) {
        return;
    }
    
    // Create form to submit update
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'pengeluaran.php';
    form.style.display = 'none';
    
    // Add all required fields
    const fields = {
        'action': 'update',
        'id': currentEditRecord.id,
        'barang_id': currentEditRecord.barang_id,
        'qty': newQty,
        'customer_id': currentEditRecord.customer_id,
        'keterangan': newKeterangan
    };
    
    for (const [name, value] of Object.entries(fields)) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.appendChild(input);
    }
    
    // Submit form
    document.body.appendChild(form);
    form.submit();
}

// Stock validation for add form
document.getElementById('barang_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stock = selectedOption.getAttribute('data-stock');
    const qtyInput = document.getElementById('qty');
    
    if(stock) {
        qtyInput.setAttribute('max', stock);
        qtyInput.setAttribute('placeholder', 'Maksimal: ' + stock);
    }
});

// Simple edit functionality without Bootstrap dependency

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('editModal').style.display === 'block') {
        closeEditModal();
    }
});
</script>

<?php require_once 'footer.php'; ?>