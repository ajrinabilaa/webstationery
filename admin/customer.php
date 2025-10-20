<?php 
// Start output buffering to prevent headers already sent error
ob_start();

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

try {
    require_once 'header.php'; 
    require_once __DIR__.'/../config/db.php';
} catch (Exception $e) {
    error_log("Customer page error: " . $e->getMessage());
    // Redirect to dashboard if there's an error
    header('Location: dashboard.php');
    exit;
}

$action = $_GET['action'] ?? '';

// Handle add purchasing item
if($action=='add' && $_SERVER['REQUEST_METHOD']=='POST'){
    try {
        $nama = trim($_POST['nama'] ?? ''); 
        $email = trim($_POST['email'] ?? '');
        $telp = trim($_POST['telp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        
        // Validasi input wajib
        if (empty($nama) || empty($telp)) {
            header('Location: customer.php?error=required_fields');
            exit;
        }
        
        // Cek apakah nama vendor sudah terdaftar
        $check = $pdo->prepare("SELECT COUNT(*) FROM customer WHERE nama = ?");
        $check->execute([$nama]);
        $exists = $check->fetchColumn();

        if ($exists > 0) {
            header('Location: customer.php?error=name_exists');
            exit;
        }
        
        $pdo->prepare('INSERT INTO customer (nama,telp,alamat) VALUES (?,?,?)')->execute([$nama,$telp,$alamat]);
        header('Location: customer.php?success=vendor_added');
        exit;
        
    } catch (PDOException $e) {
        error_log("Add vendor error: " . $e->getMessage());
        header('Location: customer.php?error=system_error');
        exit;
    }
}

// Handle delete purchasing item
if($action=='delete'){
    try {
        // Validasi ID
        if (!isset($_GET['id']) || empty($_GET['id'])) {
            header('Location: customer.php?error=invalid_id');
            exit;
        }
        
        $id = (int)$_GET['id'];
        if ($id <= 0) {
            header('Location: customer.php?error=invalid_id');
            exit;
        }
        
        // Cek apakah vendor ada
        $check = $pdo->prepare("SELECT COUNT(*) FROM customer WHERE id = ?");
        $check->execute([$id]);
        $exists = $check->fetchColumn();
        
        if ($exists == 0) {
            header('Location: customer.php?error=vendor_not_found');
            exit;
        }
        
        $pdo->prepare('DELETE FROM customer WHERE id=?')->execute([$id]); 
        header('Location: customer.php?success=vendor_deleted');
        exit;
        
    } catch (PDOException $e) {
        error_log("Delete vendor error: " . $e->getMessage());
        header('Location: customer.php?error=delete_error');
        exit;
    }
}

// Get purchasing items data
try {
    $rows = $pdo->query('SELECT * FROM customer ORDER BY id ASC')->fetchAll();
} catch (PDOException $e) {
    error_log("Customer query error: " . $e->getMessage());
    $rows = []; // Set empty array if query fails
}

// Clean URL if there's a system error (remove error parameter)
if (isset($_GET['error']) && $_GET['error'] == 'system_error') {
    // Don't redirect immediately, just clean the URL for next time
    $cleanUrl = strtok($_SERVER["REQUEST_URI"], '?');
    if ($cleanUrl !== $_SERVER["REQUEST_URI"]) {
        // URL has parameters, but we'll let the page load normally
    }
}
?>
<!-- Success/Error Messages -->
<?php if(isset($_GET['success'])): ?>
  <?php if($_GET['success'] == 'vendor_added'): ?>
    <div class='alert alert-success alert-dismissible fade show' role='alert'>
      <i class='fas fa-check-circle me-2'></i>
      <strong>Berhasil!</strong> Vendor berhasil ditambahkan.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php if(isset($_GET['success'])): ?>
  <?php if($_GET['success'] == 'vendor_deleted'): ?>
    <div class='alert alert-success alert-dismissible fade show' role='alert'>
      <i class='fas fa-check-circle me-2'></i>
      <strong>Berhasil!</strong> Vendor berhasil dihapus.
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>
  <?php endif; ?>
<?php endif; ?>

<div class='d-flex justify-content-between align-items-center mb-3'>
  <div>
    <h2>Data Purchasing Item</h2>
    <p class='text-muted mb-0'>Kelola data untuk pembelian barang</p>
  </div>
  <div>
    <a href='dashboard.php' class='btn btn-outline-secondary me-2'>
      <i class='fas fa-arrow-left me-1'></i>Kembali ke Dashboard
    </a>
    <button class='btn btn-sm btn-success' data-bs-toggle='modal' data-bs-target='#addVendorModal'>
      <i class='fas fa-plus'></i> Tambah
    </button>
  </div>
</div>
<div class='card'>
  <div class='card-header'>
    <h5 class='mb-0'>Daftar <span class='badge bg-info ms-2'><?=count($rows)?> Vendor</span></h5>
  </div>
  <div class='card-body'>
    <div class='table-responsive'>
      <table class='table table-striped'>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Vendor</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach($rows as $r): ?>
          <tr>
            <td>
              <span class='badge bg-primary'><?=$no?></span>
            </td>
            <td>
              <strong><?=htmlspecialchars($r['nama'])?></strong>
            </td>
            <td>
              <i class='fas fa-phone text-muted me-1'></i>
              <?=htmlspecialchars($r['telp'])?>
            </td>
            <td>
              <?php if (!empty($r['alamat'])): ?>
                <i class='fas fa-map-marker-alt text-muted me-1'></i>
                <?=htmlspecialchars($r['alamat'])?>
              <?php else: ?>
                <span class='text-muted'>-</span>
              <?php endif; ?>
            </td>
            <td>
              <a class='btn btn-sm btn-danger' href='customer.php?action=delete&id=<?=$r['id']?>'>
                <i class='fas fa-trash'></i> Hapus
              </a>
            </td>
          </tr>
          <?php $no++; endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- Add Vendor Modal -->
<div class='modal fade' id='addVendorModal' tabindex='-1' aria-labelledby='addVendorModalLabel' aria-hidden='true'>
  <div class='modal-dialog modal-lg'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h5 class='modal-title' id='addVendorModalLabel'>
          <i class='fas fa-plus me-2'></i>Tambah Vendor Baru
        </h5>
        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
      </div>
      <form method='post' action='customer.php?action=add'>
        <div class='modal-body'>
          <!-- Error Messages -->
          <?php if(isset($_GET['error'])): ?>
            <?php if($_GET['error'] == 'required_fields'): ?>
              <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i>
                <strong>Error!</strong> Nama vendor dan nomor telepon wajib diisi.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>
            <?php elseif($_GET['error'] == 'name_exists'): ?>
              <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i>
                <strong>Error!</strong> Nama vendor sudah terdaftar.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>
            <?php elseif($_GET['error'] == 'system_error'): ?>
              <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <i class='fas fa-info-circle me-2'></i>
                <strong>Info!</strong> Silakan coba lagi atau hubungi administrator.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>
            <?php elseif($_GET['error'] == 'vendor_not_found'): ?>
              <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i>
                <strong>Error!</strong> Vendor tidak ditemukan.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>
            <?php elseif($_GET['error'] == 'delete_error'): ?>
              <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i>
                <strong>Error!</strong> Gagal menghapus vendor.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>
            <?php elseif($_GET['error'] == 'invalid_id'): ?>
              <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='fas fa-exclamation-triangle me-2'></i>
                <strong>Error!</strong> ID vendor tidak valid.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>
            <?php endif; ?>
          <?php endif; ?>
          
          <div class='row'>
            <div class='col-md-6 mb-3'>
              <label class='form-label'>Nama Vendor <span class='text-danger'>*</span></label>
              <input name='nama' class='form-control' placeholder='Masukkan nama vendor' required>
            </div>
            <div class='col-md-6 mb-3'>
              <label class='form-label'>Nomor Telepon <span class='text-danger'>*</span></label>
              <input name='telp' type='tel' class='form-control' placeholder='Masukkan nomor telepon' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-12 mb-3'>
              <label class='form-label'>Alamat</label>
              <textarea name='alamat' class='form-control' placeholder='Masukkan alamat vendor' rows='3'></textarea>
            </div>
          </div>
        </div>
        <div class='modal-footer'>
          <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>
            <i class='fas fa-times me-1'></i>Batal
          </button>
          <button type='submit' class='btn btn-success'>
            <i class='fas fa-save me-1'></i>Simpan Vendor
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Auto-open modal if there's an error
document.addEventListener('DOMContentLoaded', function() {
    <?php if(isset($_GET['error'])): ?>
        try {
            var modal = new bootstrap.Modal(document.getElementById('addVendorModal'));
            modal.show();
        } catch (e) {
            console.error('Modal error:', e);
        }
    <?php endif; ?>
    
    // Auto-hide system error messages after 5 seconds
    var systemErrorAlert = document.querySelector('.alert-warning');
    if (systemErrorAlert) {
        setTimeout(function() {
            var bsAlert = new bootstrap.Alert(systemErrorAlert);
            bsAlert.close();
        }, 5000);
    }
    
    // Clean URL after page load (remove error parameters)
    <?php if(isset($_GET['error']) && $_GET['error'] == 'system_error'): ?>
        setTimeout(function() {
            if (window.history.replaceState) {
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        }, 1000);
    <?php endif; ?>
});
</script>

<?php require_once 'footer.php'; ?>
