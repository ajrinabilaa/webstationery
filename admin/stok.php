<?php 
require_once __DIR__.'/../config/db.php';

// Handle form submission for updating stock
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])){
    if($_POST['action'] === 'update_stock'){
        $barang_id = $_POST['barang_id'];
        $new_stock = $_POST['new_stock'];
        
        $stmt = $pdo->prepare('UPDATE barang SET stok = ? WHERE id = ?');
        $stmt->execute([$new_stock, $barang_id]);
        
        header('Location: stok.php?success=1');
        exit;
    }
    
    if($_POST['action'] === 'edit_barang'){
        try {
            $barang_id = $_POST['barang_id'];
            $nama = trim($_POST['nama'] ?? '');
            $harga = isset($_POST['harga']) ? (float)$_POST['harga'] : 0;
            $stok = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;
            $satuan = trim($_POST['satuan'] ?? 'pcs');

            if ($nama === '') {
                throw new Exception('Nama barang harus diisi');
            }
            if ($harga < 0) {
                throw new Exception('Harga tidak boleh negatif');
            }
            if ($stok < 0) {
                throw new Exception('Stok tidak boleh negatif');
            }
            if ($satuan === '') {
                $satuan = 'pcs';
            }

            $stmt = $pdo->prepare('UPDATE barang SET nama = ?, harga = ?, stok = ?, satuan = ? WHERE id = ?');
            $stmt->execute([$nama, $harga, $stok, $satuan, $barang_id]);
            
            header('Location: stok.php?success=1&highlight='.(int)$barang_id.'&name='.urlencode($nama));
            exit;
        } catch (Exception $e) {
            $msg = urlencode('Gagal mengedit barang: ' . $e->getMessage());
            header('Location: stok.php?error=' . $msg);
            exit;
        }
    }
    
    if($_POST['action'] === 'add_barang'){
        try {
            $nama = trim($_POST['nama'] ?? '');
            $harga = isset($_POST['harga']) ? (float)$_POST['harga'] : 0;
            $stok = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;
            $satuan = trim($_POST['satuan'] ?? 'pcs');

            if ($nama === '') {
                throw new Exception('Nama barang harus diisi');
            }
            if ($harga < 0) {
                throw new Exception('Harga tidak boleh negatif');
            }
            if ($stok < 0) {
                throw new Exception('Stok tidak boleh negatif');
            }
            if ($satuan === '') {
                $satuan = 'pcs';
            }

            $stmt = $pdo->prepare('INSERT INTO barang (nama, harga, stok, satuan) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nama, $harga, $stok, $satuan]);
            $newId = $pdo->lastInsertId();
            
            header('Location: stok.php?success=1&highlight='.(int)$newId.'&name='.urlencode($nama));
            exit;
        } catch (Exception $e) {
            $msg = urlencode('Gagal menambah barang: ' . $e->getMessage());
            header('Location: stok.php?error=' . $msg);
            exit;
        }
    }
    
    if($_POST['action'] === 'delete_barang'){
        $barang_id = $_POST['barang_id'];
        
        // Check if barang has transactions
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM barang_masuk WHERE barang_id = ?');
        $stmt->execute([$barang_id]);
        $masuk_count = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM barang_keluar WHERE barang_id = ?');
        $stmt->execute([$barang_id]);
        $keluar_count = $stmt->fetchColumn();
        
        if($masuk_count > 0 || $keluar_count > 0){
            header('Location: stok.php?error=Barang+tidak+bisa+dihapus+karena+memiliki+transaksi');
            exit;
        }
        
        $stmt = $pdo->prepare('DELETE FROM barang WHERE id = ?');
        $stmt->execute([$barang_id]);
        
        header('Location: stok.php?success=1');
        exit;
    }
}

// Handle search functionality
$search = $_GET['search'] ?? '';
$highlightId = isset($_GET['highlight']) ? (int)$_GET['highlight'] : 0;
$highlightName = isset($_GET['name']) ? $_GET['name'] : '';
$where_clause = '';
$params = [];

if (!empty($search)) {
    $where_clause = 'WHERE b.nama LIKE ?';
    $params[] = '%' . $search . '%';
}

// Get all barang with stock info (with search filter)
$sql = '
    SELECT b.*, 
           (SELECT IFNULL(SUM(qty), 0) FROM barang_masuk WHERE barang_id = b.id) as total_masuk,
           (SELECT IFNULL(SUM(qty), 0) FROM barang_keluar WHERE barang_id = b.id) as total_keluar
    FROM barang b 
    ' . $where_clause . '
    ORDER BY b.nama
';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$barang = $stmt->fetchAll();

// Calculate statistics
$total_barang = count($barang);
$total_stok = array_sum(array_column($barang, 'stok'));
$low_stock = array_filter($barang, function($b) { return $b['stok'] < 10; });

// Calculate total value
$total_value = 0;
foreach($barang as $b) {
    $total_value += $b['stok'] * $b['harga'];
}
?>
<?php require_once 'header.php'; ?>

<div class='row mb-4'>
  <div class='col-12'>
    <div class='d-flex justify-content-between align-items-center'>
      <div>
        <h1 class='mb-3'>Data List Item</h1>
        <p class='text-muted'>Kelola daftar item dan stok barang</p>
      </div>
      <a href='dashboard.php' class='btn btn-outline-secondary'>
        <i class='fas fa-arrow-left me-2'></i>Kembali ke Dashboard
      </a>
    </div>
  </div>
</div>

<?php if(isset($_GET['success'])): ?>
<div class='alert alert-success alert-dismissible fade show' role='alert'>
  Data berhasil disimpan!
  <?php if($highlightId): ?>
    <br><small>Barang ditambahkan: <strong><?=htmlspecialchars(urldecode($highlightName))?></strong> (ID: <?=$highlightId?>)</small>
  <?php endif; ?>
  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
</div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<div class='alert alert-danger alert-dismissible fade show' role='alert'>
  <?=htmlspecialchars($_GET['error'])?>
  <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
</div>
<?php endif; ?>

<!-- Statistics -->
<div class='row mb-4'>
  <div class='col-lg-3 col-md-6 mb-3'>
    <div class='card bg-primary text-white stats-card-modern'>
      <div class='card-body p-3'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-1' style='font-size: 0.9rem; opacity: 0.9;'>Total Barang</h6>
            <h4 class='mb-0' style='font-size: 1.5rem; font-weight: 700;'><?=$total_barang?></h4>
          </div>
          <div class='stats-icon-modern'>
            <i class='fas fa-box fa-lg'></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class='col-lg-3 col-md-6 mb-3'>
    <div class='card bg-success text-white stats-card-modern'>
      <div class='card-body p-3'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-1' style='font-size: 0.9rem; opacity: 0.9;'>Total Stok</h6>
            <h4 class='mb-0' style='font-size: 1.5rem; font-weight: 700;'><?=$total_stok?></h4>
          </div>
          <div class='stats-icon-modern'>
            <i class='fas fa-warehouse fa-lg'></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class='col-lg-3 col-md-6 mb-3'>
    <div class='card bg-warning text-white stats-card-modern'>
      <div class='card-body p-3'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-1' style='font-size: 0.9rem; opacity: 0.9;'>Stok Rendah</h6>
            <h4 class='mb-0' style='font-size: 1.5rem; font-weight: 700;'><?=count($low_stock)?></h4>
          </div>
          <div class='stats-icon-modern'>
            <i class='fas fa-exclamation-triangle fa-lg'></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class='col-lg-3 col-md-6 mb-3'>
    <div class='card bg-info text-white stats-card-modern'>
      <div class='card-body p-3'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-1' style='font-size: 0.9rem; opacity: 0.9;'>Nilai Stok</h6>
            <h4 class='mb-0' style='font-size: 1.2rem; font-weight: 700;'>Rp <?=number_format($total_value, 0, ',', '.')?></h4>
          </div>
          <div class='stats-icon-modern'>
            <i class='fas fa-dollar-sign fa-lg'></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Search Bar -->
<div class='row mb-3'>
  <div class='col-12'>
    <div class='card'>
      <div class='card-body'>
        <form method='GET' action='stok.php' class='d-flex justify-content-between align-items-center'>
          <div class='d-flex align-items-center gap-2'>
            <div class='input-group' style='width: 300px;'>
              <input type='text' name='search' class='form-control' placeholder='Cari nama barang...' 
                     value='<?=htmlspecialchars($search)?>'>
              <button class='btn btn-outline-primary' type='submit'>
                <i class='fas fa-search'></i> Cari
              </button>
            </div>
          </div>
          <div class='d-flex align-items-center gap-2'>
            <?php if(!empty($search)): ?>
            <span class='badge bg-info'>
              <i class='fas fa-search me-1'></i>
              Hasil pencarian: "<?=htmlspecialchars($search)?>" (<?=count($barang)?> item)
            </span>
            <?php endif; ?>
            <a href='stok.php' class='btn btn-outline-secondary'>
              <i class='fas fa-times'></i> Reset
            </a>
            <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#addBarangModal'>
              <i class='fas fa-plus'></i> Tambah Item
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Stock List -->
<div class='row'>
  <div class='col-12'>
    <div class='card'>
      <div class='card-header d-flex justify-content-between align-items-center'>
        <h5 class='mb-0'>Daftar Item</h5>
        <div class='d-flex align-items-center gap-2'>
          <span class='text-muted small'>
            Total: <?=count($barang)?> barang
          </span>
        </div>
      </div>
      <div class='card-body'>
        <div class='table-responsive'>
          <table class='table table-striped'>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>Harga</th>
                <th>Stok Saat Ini</th>
                <th>Total Masuk</th>
                <th>Total Keluar</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($barang)): ?>
              <tr>
                <td colspan='8' class='text-center text-muted'>
                  <?php if(!empty($search)): ?>
                    <i class='fas fa-search me-2'></i>
                    Tidak ditemukan barang dengan nama "<?=htmlspecialchars($search)?>"
                    <br><small class='text-muted'>Coba gunakan kata kunci yang berbeda</small>
                  <?php else: ?>
                    <i class='fas fa-box me-2'></i>
                    Belum ada data barang
                  <?php endif; ?>
                </td>
              </tr>
              <?php else: ?>
              <?php foreach($barang as $index => $b): ?>
              <?php $isHighlight = ($highlightId === (int)$b['id']); ?>
              <tr id='row-<?=$b['id']?>' class='<?=$isHighlight ? "table-success highlight-row" : ""?>'>
                <td><?=($index + 1)?></td>
                <td><?=htmlspecialchars($b['nama'])?></td>
                <td>Rp <?=number_format($b['harga'], 0, ',', '.')?></td>
                <td>
                  <span class='badge bg-<?=$b['stok'] < 10 ? 'danger' : ($b['stok'] < 20 ? 'warning' : 'success')?>'>
                    <?=$b['stok']?>
                  </span>
                </td>
                <td><?=$b['total_masuk']?></td>
                <td><?=$b['total_keluar']?></td>
                <td>
                  <?php if($b['stok'] < 10): ?>
                    <span class='badge bg-danger'>Stok Rendah</span>
                  <?php elseif($b['stok'] < 20): ?>
                    <span class='badge bg-warning'>Stok Sedang</span>
                  <?php else: ?>
                    <span class='badge bg-success'>Stok Cukup</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class='btn-group' role='group'>
                    <button class='btn btn-sm btn-outline-primary' data-bs-toggle='modal' data-bs-target='#editBarangModal<?=$b['id']?>'>
                      <i class='fas fa-edit'></i> Edit
                    </button>
                    <form method='post' style='display:inline'>
                      <input type='hidden' name='action' value='delete_barang'>
                      <input type='hidden' name='barang_id' value='<?=$b['id']?>'>
                      <button type='submit' class='btn btn-sm btn-outline-danger'>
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

<!-- Add Barang Modal -->
<div class='modal fade' id='addBarangModal' tabindex='-1'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h5 class='modal-title'>Tambah Item Baru</h5>
        <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
      </div>
      <form method='post'>
        <div class='modal-body'>
          <input type='hidden' name='action' value='add_barang'>
          <div class='mb-3'>
            <label class='form-label'>Nama Item</label>
            <input type='text' name='nama' class='form-control' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Harga</label>
            <input type='number' name='harga' class='form-control' min='0' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Stok Awal</label>
            <input type='number' name='stok' class='form-control' min='0' value='0' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Satuan</label>
            <select name='satuan' class='form-select'>
              <option value='pcs'>Pcs</option>
              <option value='box'>Box</option>
              <option value='pack'>Pack</option>
              <option value='set'>Set</option>
              <option value='rim'>Rim</option>
              <option value='lusin'>Lusin</option>
              <option value='kodi'>Kodi</option>
            </select>
          </div>
        </div>
        <div class='modal-footer'>
          <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Batal</button>
          <button type='submit' class='btn btn-primary'>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Barang Modals -->
<?php foreach($barang as $b): ?>
<div class='modal fade' id='editBarangModal<?=$b['id']?>' tabindex='-1'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h5 class='modal-title'>Edit Barang - <?=htmlspecialchars($b['nama'])?></h5>
        <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
      </div>
      <form method='post'>
        <div class='modal-body'>
          <input type='hidden' name='action' value='edit_barang'>
          <input type='hidden' name='barang_id' value='<?=$b['id']?>'>
          <div class='mb-3'>
            <label class='form-label'>Nama Item</label>
            <input type='text' name='nama' class='form-control' value='<?=htmlspecialchars($b['nama'])?>' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Harga</label>
            <input type='number' name='harga' class='form-control' min='0' value='<?=$b['harga']?>' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Stok</label>
            <input type='number' name='stok' class='form-control' min='0' value='<?=$b['stok']?>' required>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Satuan</label>
            <select name='satuan' class='form-select'>
              <option value='pcs' <?=$b['satuan'] == 'pcs' ? 'selected' : ''?>>Pcs</option>
              <option value='box' <?=$b['satuan'] == 'box' ? 'selected' : ''?>>Box</option>
              <option value='pack' <?=$b['satuan'] == 'pack' ? 'selected' : ''?>>Pack</option>
              <option value='set' <?=$b['satuan'] == 'set' ? 'selected' : ''?>>Set</option>
              <option value='rim' <?=$b['satuan'] == 'rim' ? 'selected' : ''?>>Rim</option>
              <option value='lusin' <?=$b['satuan'] == 'lusin' ? 'selected' : ''?>>Lusin</option>
              <option value='kodi' <?=$b['satuan'] == 'kodi' ? 'selected' : ''?>>Kodi</option>
            </select>
          </div>
        </div>
        <div class='modal-footer'>
          <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Batal</button>
          <button type='submit' class='btn btn-primary'>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>

<style>
/* Modern Stats Cards */
.stats-card-modern {
  border: none;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.stats-card-modern:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stats-card-modern::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, rgba(255,255,255,0.3), rgba(255,255,255,0.1));
}

.stats-icon-modern {
  opacity: 0.8;
  transition: all 0.3s ease;
}

.stats-card-modern:hover .stats-icon-modern {
  opacity: 1;
  transform: scale(1.1);
}

/* Responsive Design */
@media (max-width: 768px) {
  .stats-card-modern {
    margin-bottom: 1rem;
  }
  
  .stats-card-modern .card-body {
    padding: 1rem !important;
  }
  
  .stats-card-modern h4 {
    font-size: 1.2rem !important;
  }
  
  .stats-card-modern h6 {
    font-size: 0.8rem !important;
  }
}

@media (max-width: 576px) {
  .stats-card-modern {
    margin-bottom: 0.75rem;
  }
  
  .stats-card-modern .card-body {
    padding: 0.75rem !important;
  }
  
  .stats-card-modern h4 {
    font-size: 1rem !important;
  }
  
  .stats-card-modern h6 {
    font-size: 0.75rem !important;
  }
  
  .stats-icon-modern i {
    font-size: 1rem !important;
  }
}

/* Table Responsive */
.table-responsive {
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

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

/* Badge Styles */
.badge {
  font-size: 0.75rem;
  padding: 6px 10px;
  border-radius: 20px;
}

/* Button Styles */
.btn-sm {
  padding: 4px 8px;
  font-size: 0.75rem;
  border-radius: 6px;
}

/* Modal Styles */
.modal-content {
  border-radius: 15px;
  border: none;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 15px 15px 0 0;
  border: none;
}

.modal-header .btn-close {
  filter: brightness(0) invert(1);
}
</style>
<script>
  // Auto scroll to highlighted row after successful add
  (function(){
    const params = new URLSearchParams(window.location.search);
    const highlight = params.get('highlight');
    if (highlight) {
      const el = document.getElementById('row-' + highlight);
      if (el) {
        el.scrollIntoView({behavior: 'smooth', block: 'center'});
      }
    }
  })();
</script>

<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js'></script>
<?php require_once 'footer.php'; ?>
