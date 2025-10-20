<?php 
// Start output buffering to prevent headers already sent error
ob_start();

require_once 'header.php'; 
require_once __DIR__.'/../config/db.php';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])){
    if($_POST['action'] === 'add'){
        $barang_id = $_POST['barang_id'];
        $qty = $_POST['qty'];
        $keterangan = $_POST['keterangan'];
        
        try {
            // Insert to barang_masuk
            $stmt = $pdo->prepare('INSERT INTO barang_masuk (barang_id, qty, created_at) VALUES (?, ?, NOW())');
            $stmt->execute([$barang_id, $qty]);
            
            // Update stock
            $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
            $stmt->execute([$qty, $barang_id]);
            
            // Clear output buffer and redirect
            ob_clean();
            header('Location: penerimaan.php?success=1');
            exit;
        } catch (Exception $e) {
            // Clear output buffer and redirect with error
            ob_clean();
            header('Location: penerimaan.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
    
    if($_POST['action'] === 'update'){
        $id = $_POST['id'];
        $barang_id = $_POST['barang_id'];
        $qty = $_POST['qty'];
        $keterangan = $_POST['keterangan'];
        
        try {
            // Get old data first
            $stmt = $pdo->prepare('SELECT barang_id, qty FROM barang_masuk WHERE id = ?');
            $stmt->execute([$id]);
            $old_data = $stmt->fetch();
            
            if($old_data){
                // Revert old stock
                $stmt = $pdo->prepare('UPDATE barang SET stok = stok - ? WHERE id = ?');
                $stmt->execute([$old_data['qty'], $old_data['barang_id']]);
                
                // Update penerimaan record
                $stmt = $pdo->prepare('UPDATE barang_masuk SET barang_id = ?, qty = ? WHERE id = ?');
                $stmt->execute([$barang_id, $qty, $id]);
                
                // Apply new stock
                $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
                $stmt->execute([$qty, $barang_id]);
            }
            
            ob_clean();
            header('Location: penerimaan.php?success=1');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: penerimaan.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
    
    if($_POST['action'] === 'delete'){
        $id = $_POST['id'];
        
        try {
            // Get data first
            $stmt = $pdo->prepare('SELECT barang_id, qty FROM barang_masuk WHERE id = ?');
            $stmt->execute([$id]);
            $data = $stmt->fetch();
            
            if($data){
                // Revert stock
                $stmt = $pdo->prepare('UPDATE barang SET stok = stok - ? WHERE id = ?');
                $stmt->execute([$data['qty'], $data['barang_id']]);
                
                // Delete record
                $stmt = $pdo->prepare('DELETE FROM barang_masuk WHERE id = ?');
                $stmt->execute([$id]);
            }
            
            ob_clean();
            header('Location: penerimaan.php?success=1');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: penerimaan.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
    
    // Handle approval/rejection of requests
    if($_POST['action'] === 'update_status'){
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $status = isset($_POST['status']) ? $_POST['status'] : '';
        
        // Validate input
        if($id <= 0) {
            ob_clean();
            header('Location: penerimaan.php?error=ID+tidak+valid');
            exit;
        }
        
        if(!in_array($status, ['approved', 'rejected'])) {
            ob_clean();
            header('Location: penerimaan.php?error=Status+tidak+valid');
            exit;
        }
        
        try {
            $stmt = $pdo->prepare('UPDATE request_barang SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            
            ob_clean();
            header('Location: penerimaan.php?success=Status+berhasil+diupdate');
            exit;
        } catch (Exception $e) {
            ob_clean();
            header('Location: penerimaan.php?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
}

// Get all penerimaan records with barang info
$stmt = $pdo->query('
    SELECT bm.*, b.nama as barang_nama 
    FROM barang_masuk bm 
    LEFT JOIN barang b ON bm.barang_id = b.id 
    ORDER BY bm.created_at DESC
');
$penerimaan = $stmt->fetchAll();

// Get barang for dropdown
$barang = $pdo->query('SELECT * FROM barang ORDER BY nama')->fetchAll();

// Get pending requests for approval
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

<div class='row mb-4'>
  <div class='col-12'>
    <div class='d-flex justify-content-between align-items-center'>
      <div>
        <h1 class='mb-3'>Kelola Penerimaan Barang</h1>
        <p class='text-muted'>Kelola barang masuk ke gudang dan persetujuan permintaan</p>
      </div>
      <a href='dashboard.php' class='btn btn-outline-secondary'>
        <i class='fas fa-arrow-left me-2'></i>Kembali ke Dashboard
      </a>
    </div>
  </div>
</div>

<?php if(isset($_GET['success'])): ?>
<div class='alert alert-success alert-dismissible fade show' role='alert'>
  <i class='fas fa-check-circle'></i> Data berhasil disimpan!
  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
</div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<div class='alert alert-danger alert-dismissible fade show' role='alert'>
  <i class='fas fa-exclamation-triangle'></i> Error: <?=htmlspecialchars($_GET['error'])?>
  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
</div>
<?php endif; ?>

<!-- Pending Requests Section -->
<?php if(!empty($pending_requests)): ?>
<div class='row mb-4'>
  <div class='col-12'>
    <div class='card'>
      <div class='card-header'>
        <h5 class='mb-0'>
          <i class='fas fa-clock me-2'></i>
          Permintaan Menunggu Persetujuan
        </h5>
      </div>
      <div class='card-body'>
        <div class='table-responsive'>
          <table class='table table-striped table-hover'>
            <thead>
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Seksi</th>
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
                <td><span class="badge bg-info"><?= htmlspecialchars($request['seksi']) ?></span></td>
                <td><?= htmlspecialchars($request['barang_nama']) ?></td>
                <td><?= $request['qty'] ?></td>
                <td><?= htmlspecialchars($request['keterangan']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($request['created_at'])) ?></td>
                <td>
                  <div class='btn-group' role='group'>
                    <form method='POST' action='penerimaan.php' style='display: inline;'>
                      <input type='hidden' name='action' value='update_status'>
                      <input type='hidden' name='id' value='<?= $request['id'] ?>'>
                      <input type='hidden' name='status' value='approved'>
                      <button type='submit' class='btn btn-success btn-sm'>
                        <i class='fas fa-check me-1'></i>Setujui
                      </button>
                    </form>
                    <form method='POST' action='penerimaan.php' style='display: inline;'>
                      <input type='hidden' name='action' value='update_status'>
                      <input type='hidden' name='id' value='<?= $request['id'] ?>'>
                      <input type='hidden' name='status' value='rejected'>
                      <button type='submit' class='btn btn-danger btn-sm'>
                        <i class='fas fa-times me-1'></i>Tolak
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Add Penerimaan Form -->
<div class='row mb-4'>
  <div class='col-12'>
    <div class='card'>
      <div class='card-header'>
        <h5 class='mb-0'>Tambah Penerimaan Barang</h5>
      </div>
      <div class='card-body'>
        <form method='post' id='penerimaanForm'>
          <input type='hidden' name='action' value='add'>
          <div class='row'>
            <div class='col-md-4 mb-3'>
              <label class='form-label'><i class='fas fa-box'></i> Barang</label>
              <select name='barang_id' class='form-select' required>
                <option value=''>Pilih Barang</option>
                <?php foreach($barang as $b): ?>
                <option value='<?=$b['id']?>' data-stok='<?=$b['stok']?>'><?=htmlspecialchars($b['nama'])?> (Stok: <?=$b['stok']?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class='col-md-2 mb-3'>
              <label class='form-label'><i class='fas fa-hashtag'></i> Jumlah</label>
              <input type='number' name='qty' class='form-control' min='1' required id='qtyInput'>
              <small class='text-muted'>Min: 1</small>
            </div>
            <div class='col-md-4 mb-3'>
              <label class='form-label'><i class='fas fa-comment'></i> Keterangan</label>
              <input type='text' name='keterangan' class='form-control' placeholder='Keterangan penerimaan'>
            </div>
            <div class='col-md-2 mb-3'>
              <label class='form-label'>&nbsp;</label>
              <button type='submit' class='btn btn-info d-block w-100' id='submitBtn'>
                <i class='fas fa-plus'></i> Tambah
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Penerimaan List -->
<div class='row'>
  <div class='col-12'>
    <div class='card'>
      <div class='card-header'>
        <h5 class='mb-0'>Daftar Penerimaan Barang</h5>
      </div>
      <div class='card-body'>
        <div class='table-responsive'>
          <table class='table table-striped'>
            <thead>
              <tr>
                <th>ID</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($penerimaan)): ?>
              <tr>
                <td colspan='5' class='text-center text-muted'>Belum ada data penerimaan</td>
              </tr>
              <?php else: ?>
              <?php foreach($penerimaan as $p): ?>
              <tr>
                <td><?=$p['id']?></td>
                <td><?=htmlspecialchars($p['barang_nama'])?></td>
                <td>
                  <span class='badge bg-success'><?=$p['qty']?></span>
                </td>
                <td><?=date('d/m/Y H:i', strtotime($p['created_at']))?></td>
                <td>
                  <div class='btn-group' role='group'>
                    <button class='btn btn-sm btn-warning' onclick='editPenerimaan(<?= htmlspecialchars(json_encode($p)) ?>)' title='Edit Data'>
                      <i class='fas fa-edit'></i> Edit
                    </button>
                    <form method='post' style='display:inline'>
                      <input type='hidden' name='action' value='delete'>
                      <input type='hidden' name='id' value='<?=$p['id']?>'>
                      <button type='submit' class='btn btn-sm btn-danger' title='Hapus Data'>
                        <i class='fas fa-trash'></i> Hapus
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

<!-- Modern Edit Modal -->
<div id="editModal" class="modern-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeEditModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-edit"></i>
                Edit Penerimaan Barang
            </h3>
            <button class="modal-close" onclick="closeEditModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="editForm" method="POST" action="penerimaan.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label for="edit_barang_id">Pilih Barang</label>
                    <select id="edit_barang_id" name="barang_id" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach($barang as $b): ?>
                        <option value="<?= $b['id'] ?>" data-stock="<?= $b['stok'] ?>">
                            <?= htmlspecialchars($b['nama']) ?> 
                            (Stok: <?= $b['stok'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text">Pilih barang yang akan diedit</small>
                </div>
                
                <div class="form-group">
                    <label for="edit_qty">Jumlah</label>
                    <input type="number" id="edit_qty" name="qty" class="form-control" min="1" required>
                    <small class="form-text">Masukkan jumlah yang baru</small>
                </div>
                
                <div class="form-group">
                    <label for="edit_keterangan">Keterangan</label>
                    <textarea id="edit_keterangan" name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan..."></textarea>
                    <small class="form-text">Keterangan tambahan (opsional)</small>
                </div>
            </form>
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

<script>
// Global variable to store current record being edited
let currentEditRecord = null;

// Edit penerimaan function - Modern modal approach
function editPenerimaan(record) {
    console.log('Editing penerimaan:', record);
    currentEditRecord = record;
    
    // Fill modal with current data
    document.getElementById('edit_id').value = record.id;
    document.getElementById('edit_barang_id').value = record.barang_id;
    document.getElementById('edit_qty').value = record.qty;
    document.getElementById('edit_keterangan').value = record.keterangan || '';
    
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
    
    const newQty = document.getElementById('edit_qty').value;
    const newBarangId = document.getElementById('edit_barang_id').value;
    const newKeterangan = document.getElementById('edit_keterangan').value;
    
    // Validation
    if (!newQty || isNaN(newQty) || parseInt(newQty) <= 0) {
        return;
    }
    
    if (!newBarangId) {
        return;
    }
    
    // Submit form
    document.getElementById('editForm').submit();
}

// Form validation and feedback
document.getElementById('penerimaanForm').addEventListener('submit', function(e) {
    const qty = document.getElementById('qtyInput').value;
    const submitBtn = document.getElementById('submitBtn');
    
    if (qty < 1) {
        e.preventDefault();
        return;
    }
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    submitBtn.disabled = true;
});

// Auto-clear alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        if (alert.classList.contains('show')) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    });
}, 5000);

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('editModal').style.display === 'block') {
        closeEditModal();
    }
});
</script>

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

/* Table Styling */
.table th {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  font-weight: 600;
  padding: 12px 8px;
}

.table td {
  padding: 10px 8px;
  vertical-align: middle;
}

.table tbody tr:hover {
  background-color: rgba(102, 126, 234, 0.05);
}

/* Badge Styling */
.badge {
  font-size: 0.8rem;
  padding: 6px 10px;
  border-radius: 15px;
}

/* Button Group Styling */
.btn-group .btn {
  margin-right: 5px;
}

.btn-group .btn:last-child {
  margin-right: 0;
}

/* Form Styling */
.form-control:focus, .form-select:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Responsive Design */
@media (max-width: 768px) {
  .table-responsive {
    font-size: 0.9rem;
  }
  
  .btn-group .btn {
    font-size: 0.75rem;
    padding: 4px 8px;
  }
  
  .badge {
    font-size: 0.7rem;
    padding: 4px 8px;
  }
  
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

@media (max-width: 576px) {
  .table-responsive {
    font-size: 0.8rem;
  }
  
  .btn-group .btn {
    font-size: 0.7rem;
    padding: 3px 6px;
  }
  
  .btn-group .btn i {
    display: none;
  }
}
</style>

<?php require_once 'footer.php'; ?>
