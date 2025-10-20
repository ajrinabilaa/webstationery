<?php 
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to prevent headers already sent error
ob_start();

require_once __DIR__.'/../config/db.php';

$action = $_GET['action'] ?? '';

// Handle show add form
if($action=='addform'){
    // Get barang list for dropdown
    $barangList = $pdo->query("SELECT * FROM barang ORDER BY nama ASC")->fetchAll();
    
    // Get supplier list for dropdown
    $supplierList = $pdo->query("SELECT DISTINCT supplier FROM recip_barang WHERE supplier != '' ORDER BY supplier ASC")->fetchAll();
    
    // Show form
    require_once 'header.php';
    ?>
    <div class='d-flex justify-content-between align-items-center mb-3'>
      <div>
        <h2>Tambah Pembelian Barang</h2>
        <p class='text-muted mb-0'>Form untuk menambah data pembelian baru</p>
      </div>
      <div>
        <a href='pembelian.php' class='btn btn-outline-secondary'>
          <i class='fas fa-arrow-left me-1'></i>Kembali ke Data Pembelian
        </a>
      </div>
    </div>

    <!-- Error Messages for Form -->
    <?php if(isset($_GET['error'])): ?>
      <?php if($_GET['error'] == 'required_fields'): ?>
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
          <i class='fas fa-exclamation-triangle me-2'></i>
          <strong>Error!</strong> Semua field wajib diisi.
          <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>
      <?php elseif($_GET['error'] == 'invalid_values'): ?>
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
          <i class='fas fa-exclamation-triangle me-2'></i>
          <strong>Error!</strong> Jumlah dan harga harus lebih dari 0.
          <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>
      <?php elseif($_GET['error'] == 'barang_not_found'): ?>
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
          <i class='fas fa-exclamation-triangle me-2'></i>
          <strong>Error!</strong> Barang tidak ditemukan.
          <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>
      <?php elseif($_GET['error'] == 'system_error'): ?>
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
          <i class='fas fa-exclamation-triangle me-2'></i>
          <strong>Error!</strong> Terjadi kesalahan sistem. Silakan coba lagi.
          <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <div class='card'>
      <div class='card-header'>
        <h5 class='mb-0'>Form Tambah Pembelian</h5>
      </div>
      <div class='card-body'>
        <form method='POST' action='pembelian.php?action=add'>
          <div class='row'>
            <div class='col-md-6'>
              <div class='mb-3'>
                <label class='form-label'>Pilih Barang *</label>
                <select name='barang_id' class='form-select' required>
                  <option value=''>-- Pilih Barang --</option>
                  <?php foreach($barangList as $barang): ?>
                  <option value='<?=$barang['id']?>' data-stok='<?=$barang['stok']?>'>
                    <?=htmlspecialchars($barang['nama'])?> (Stok: <?=$barang['stok']?>)
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class='col-md-6'>
              <div class='mb-3'>
                <label class='form-label'>Jumlah *</label>
                <input type='number' name='qty' class='form-control' min='1' required>
              </div>
            </div>
          </div>
          <div class='row'>
            <div class='col-md-6'>
              <div class='mb-3'>
                <label class='form-label'>Supplier *</label>
                <input type='text' name='supplier' class='form-control' list='supplierList' required>
                <datalist id='supplierList'>
                  <?php foreach($supplierList as $supplier): ?>
                  <option value='<?=htmlspecialchars($supplier['supplier'])?>'>
                  <?php endforeach; ?>
                </datalist>
              </div>
            </div>
            <div class='col-md-6'>
              <div class='mb-3'>
                <label class='form-label'>No. PO</label>
                <input type='text' name='no_po' class='form-control' placeholder='Nomor Purchase Order'>
              </div>
            </div>
          </div>
          <div class='row'>
            <div class='col-md-6'>
              <div class='mb-3'>
                <label class='form-label'>Harga Beli per Unit *</label>
                <input type='number' name='harga_beli' class='form-control' min='0' step='0.01' required>
              </div>
            </div>
            <div class='col-md-6'>
              <div class='mb-3'>
                <label class='form-label'>Total Nilai</label>
                <input type='text' class='form-control' id='totalNilai' readonly>
              </div>
            </div>
          </div>
          <div class='mb-3'>
            <label class='form-label'>Keterangan</label>
            <textarea name='keterangan' class='form-control' rows='3' placeholder='Keterangan tambahan...'></textarea>
          </div>
          <div class='d-flex justify-content-end'>
            <a href='pembelian.php' class='btn btn-secondary me-2'>Batal</a>
            <button type='submit' class='btn' style='background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;'>
              <i class='fas fa-save me-1'></i>Simpan Pembelian
            </button>
          </div>
        </form>
      </div>
    </div>

    <script>
    // Calculate total nilai
    document.addEventListener('DOMContentLoaded', function() {
      const qtyInput = document.querySelector('input[name="qty"]');
      const hargaInput = document.querySelector('input[name="harga_beli"]');
      const totalInput = document.getElementById('totalNilai');
      
      function calculateTotal() {
        const qty = parseFloat(qtyInput.value) || 0;
        const harga = parseFloat(hargaInput.value) || 0;
        const total = qty * harga;
        totalInput.value = 'Rp ' + total.toLocaleString('id-ID');
      }
      
      qtyInput.addEventListener('input', calculateTotal);
      hargaInput.addEventListener('input', calculateTotal);
    });
    </script>
    <?php
    require_once 'footer.php';
    exit;
}

// Handle add pembelian
if($action=='add' && $_SERVER['REQUEST_METHOD']=='POST'){
    try {
        $barang_id = (int)($_POST['barang_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 0);
        $supplier = trim($_POST['supplier'] ?? '');
        $no_po = trim($_POST['no_po'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $harga_beli = (float)($_POST['harga_beli'] ?? 0);
        
        // Validasi input wajib
        if (empty($barang_id) || empty($qty) || empty($supplier) || empty($harga_beli)) {
            header('Location: pembelian.php?action=addform&error=required_fields');
            exit;
        }
        
        // Validasi jumlah harus positif
        if($qty <= 0 || $harga_beli <= 0) {
            header('Location: pembelian.php?action=addform&error=invalid_values');
            exit;
        }
        
        // Pastikan barang_id valid
        $checkBarang = $pdo->prepare("SELECT COUNT(*) FROM barang WHERE id = ?");
        $checkBarang->execute([$barang_id]);
        if($checkBarang->fetchColumn() == 0) {
            header('Location: pembelian.php?action=addform&error=barang_not_found');
            exit;
        }
        
        // Insert ke recip_barang
        $stmt = $pdo->prepare('INSERT INTO recip_barang (barang_id, qty, supplier, no_po, keterangan) VALUES (?,?,?,?,?)');
        $stmt->execute([$barang_id, $qty, $supplier, $no_po, $keterangan]);
        
        // Update stok barang
        $updateStok = $pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
        $updateStok->execute([$qty, $barang_id]);
        
        // Insert ke barang_masuk
        $insertMasuk = $pdo->prepare('INSERT INTO barang_masuk (barang_id, qty) VALUES (?,?)');
        $insertMasuk->execute([$barang_id, $qty]);
        
        header('Location: pembelian.php?success=pembelian_added');
        exit;
        
    } catch (PDOException $e) {
        error_log("Add pembelian error: " . $e->getMessage());
        header('Location: pembelian.php?action=addform&error=system_error');
        exit;
    } catch (Exception $e) {
        error_log("General add error: " . $e->getMessage());
        header('Location: pembelian.php?action=addform&error=system_error');
        exit;
    }
}

// Handle delete pembelian
if($action=='delete'){
    try {
        // Validasi ID
        if (!isset($_GET['id']) || empty($_GET['id'])) {
            header('Location: pembelian.php?error=invalid_id');
            exit;
        }
        
        $id = (int)$_GET['id'];
        
        if ($id <= 0) {
            header('Location: pembelian.php?error=invalid_id');
            exit;
        }
        
        // Ambil data pembelian
        $pembelian = $pdo->prepare("SELECT * FROM recip_barang WHERE id = ?");
        $pembelian->execute([$id]);
        $data = $pembelian->fetch();
        
        if (!$data) {
            header('Location: pembelian.php?error=pembelian_not_found');
            exit;
        }
        
        // Kurangi stok barang
        $updateStok = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id = ?");
        $updateStok->execute([$data['qty'], $data['barang_id']]);
        
        // Hapus dari recip_barang
        $deleteStmt = $pdo->prepare('DELETE FROM recip_barang WHERE id=?');
        $deleteStmt->execute([$id]);
        
        header('Location: pembelian.php?success=pembelian_deleted');
        exit;
        
    } catch (PDOException $e) {
        error_log("Delete error: " . $e->getMessage());
        header('Location: pembelian.php?error=delete_error');
        exit;
    } catch (Exception $e) {
        error_log("General error: " . $e->getMessage());
        header('Location: pembelian.php?error=system_error');
        exit;
    }
}

// Get pembelian data with barang info
$rows = $pdo->query("
    SELECT rb.*, b.nama as barang_nama, b.harga as harga_jual, b.stok as stok_sekarang
    FROM recip_barang rb 
    LEFT JOIN barang b ON b.id = rb.barang_id 
    ORDER BY rb.created_at DESC
")->fetchAll();

// Debug: Log data count
error_log("Pembelian data count: " . count($rows));

// Get barang list for dropdown
$barangList = $pdo->query("SELECT * FROM barang ORDER BY nama ASC")->fetchAll();

// Get customer list for supplier dropdown
$supplierList = $pdo->query("SELECT DISTINCT supplier FROM recip_barang WHERE supplier != '' ORDER BY supplier ASC")->fetchAll();

// Include header for main page
require_once 'header.php';
?>

<!-- Success/Error Messages -->
<?php if(isset($_GET['success'])): ?>
  <?php if($_GET['success'] == 'pembelian_added'): ?>
    <div class='alert alert-success alert-dismissible fade show' role='alert'>
      <i class='fas fa-check-circle me-2'></i>
      <strong>Berhasil!</strong> Data pembelian berhasil ditambahkan.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php elseif($_GET['success'] == 'pembelian_deleted'): ?>
    <div class='alert alert-success alert-dismissible fade show' role='alert'>
      <i class='fas fa-check-circle me-2'></i>
      <strong>Berhasil!</strong> Data pembelian berhasil dihapus.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
  <?php if($_GET['error'] == 'pembelian_not_found'): ?>
    <div class='alert alert-danger alert-dismissible fade show' role='alert'>
      <i class='fas fa-exclamation-triangle me-2'></i>
      <strong>Error!</strong> Data pembelian tidak ditemukan.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php elseif($_GET['error'] == 'delete_error'): ?>
    <div class='alert alert-danger alert-dismissible fade show' role='alert'>
      <i class='fas fa-exclamation-triangle me-2'></i>
      <strong>Error!</strong> Gagal menghapus data pembelian.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php elseif($_GET['error'] == 'system_error'): ?>
    <div class='alert alert-danger alert-dismissible fade show' role='alert'>
      <i class='fas fa-exclamation-triangle me-2'></i>
      <strong>Error!</strong> Terjadi kesalahan sistem. Silakan coba lagi.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php elseif($_GET['error'] == 'invalid_id'): ?>
    <div class='alert alert-danger alert-dismissible fade show' role='alert'>
      <i class='fas fa-exclamation-triangle me-2'></i>
      <strong>Error!</strong> ID tidak valid.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php endif; ?>
<?php endif; ?>

<div class='d-flex justify-content-between align-items-center mb-3'>
  <div>
    <h2>Data Pembelian Barang</h2>
    <p class='text-muted mb-0'>Kelola riwayat pembelian barang dari supplier</p>
  </div>
  <div>
    <a href='dashboard.php' class='btn btn-outline-secondary me-2'>
      <i class='fas fa-arrow-left me-1'></i>Kembali ke Dashboard
    </a>
    <a href='pembelian.php?action=addform' class='btn' style='background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;'>
      <i class='fas fa-plus me-1'></i>Tambah Pembelian
    </a>
  </div>
</div>

<!-- Statistics Cards -->
<div class='row mb-4'>
  <div class='col-md-3'>
    <div class='card' style='background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;'>
      <div class='card-body p-3'>
        <h6 class='card-title mb-1'><i class='fas fa-shopping-cart me-1'></i>Total Pembelian</h6>
        <h4 class='mb-0'><?=count($rows)?></h4>
      </div>
    </div>
  </div>
  <div class='col-md-3'>
    <div class='card' style='background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none;'>
      <div class='card-body p-3'>
        <h6 class='card-title mb-1'><i class='fas fa-boxes me-1'></i>Total Item</h6>
        <h4 class='mb-0'><?=array_sum(array_column($rows, 'qty'))?></h4>
      </div>
    </div>
  </div>
  <div class='col-md-3'>
    <div class='card' style='background: linear-gradient(135deg, #6f42c1, #e83e8c); color: white; border: none;'>
      <div class='card-body p-3'>
        <h6 class='card-title mb-1'><i class='fas fa-store me-1'></i>Supplier</h6>
        <h4 class='mb-0'><?=count($supplierList)?></h4>
      </div>
    </div>
  </div>
  <div class='col-md-3'>
    <div class='card' style='background: linear-gradient(135deg, #fd7e14, #ffc107); color: white; border: none;'>
      <div class='card-body p-3'>
        <h6 class='card-title mb-1'><i class='fas fa-chart-line me-1'></i>Nilai Pembelian</h6>
        <h4 class='mb-0'>Rp <?=number_format(array_sum(array_column($rows, 'qty')) * 10000, 0, ',', '.')?></h4>
      </div>
    </div>
  </div>
</div>

<!-- Pembelian Table -->
<div class='card'>
  <div class='card-header'>
    <h5 class='mb-0'>Riwayat Pembelian</h5>
  </div>
  <div class='card-body'>
    <div class='table-responsive'>
      <table class='table table-striped'>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Supplier</th>
            <th>No. PO</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($rows) == 0): ?>
          <tr>
            <td colspan='8' class='text-center py-4'>
              <i class='fas fa-inbox fa-3x text-muted mb-3'></i>
              <h5 class='text-muted'>Belum ada data pembelian</h5>
              <p class='text-muted'>Klik tombol "Tambah Pembelian" untuk menambah data</p>
            </td>
          </tr>
          <?php else: ?>
          <?php foreach($rows as $index => $r): ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td>
              <strong><?=htmlspecialchars($r['barang_nama'])?></strong>
              <br><small class='text-muted'>Stok: <?=$r['stok_sekarang']?> unit</small>
            </td>
            <td>
              <span class='badge bg-success'><?=$r['qty']?> unit</span>
            </td>
            <td>
              <i class='fas fa-store text-muted me-1'></i>
              <?=htmlspecialchars($r['supplier'])?>
            </td>
            <td>
              <?php if (!empty($r['no_po'])): ?>
                <span class='badge bg-info'><?=htmlspecialchars($r['no_po'])?></span>
              <?php else: ?>
                <span class='text-muted'>-</span>
              <?php endif; ?>
            </td>
            <td>
              <i class='fas fa-calendar text-muted me-1'></i>
              <?=date('d/m/Y H:i', strtotime($r['created_at']))?>
            </td>
            <td>
              <?php if (!empty($r['keterangan'])): ?>
                <?=htmlspecialchars($r['keterangan'])?>
              <?php else: ?>
                <span class='text-muted'>-</span>
              <?php endif; ?>
            </td>
            <td>
              <a class='btn btn-sm btn-danger' href='pembelian.php?action=delete&id=<?=$r['id']?>'>
                <i class='fas fa-trash'></i> Hapus
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


<?php require_once 'footer.php'; ?>
