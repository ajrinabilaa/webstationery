<?php 
require_once __DIR__.'/../config/db.php';

$action = $_GET['action'] ?? '';
$message = '';
$message_type = '';

// Handle success messages
if(isset($_GET['success'])) {
    $message = 'Barang berhasil ditambahkan!';
    $message_type = 'success';
}
if(isset($_GET['updated'])) {
    $message = 'Barang berhasil diupdate!';
    $message_type = 'success';
}
if(isset($_GET['deleted'])) {
    $message = 'Barang berhasil dihapus!';
    $message_type = 'success';
}

// Handle add barang via modal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action'] ?? '') == 'add_barang') {
  try {
      $nama_barang = trim($_POST['nama'] ?? '');
      $harga = floatval($_POST['harga'] ?? 0);
      $stok = intval($_POST['stok'] ?? 0);
      $satuan = trim($_POST['satuan'] ?? 'pcs');

      if (empty($nama_barang)) {
          throw new Exception('Nama barang harus diisi!');
      }
      if ($harga < 0) {
          throw new Exception('Harga tidak boleh negatif!');
      }
      if ($stok < 0) {
          throw new Exception('Stok tidak boleh negatif!');
      }

      $stmt = $pdo->prepare('INSERT INTO barang (nama, harga, stok, satuan) VALUES (?,?,?,?)');
      $stmt->execute([$nama_barang, $harga, $stok, $satuan]);

      header('Location: barang.php?success=1');
      exit;

  } catch (Exception $e) {
      $message = 'Error: ' . $e->getMessage();
      $message_type = 'danger';
  }
}


// Handle add barang
if($action=='add' && $_SERVER['REQUEST_METHOD']=='POST'){
    try {
        $nama_barang = trim($_POST['nama_barang'] ?? '');
        $harga = floatval($_POST['harga'] ?? 0);
        $stok = intval($_POST['stok'] ?? 0);
        $satuan = trim($_POST['satuan'] ?? 'pcs');
        
        // Validation
        if(empty($nama_barang)) {
            throw new Exception('Nama barang harus diisi!');
        }
        if($harga < 0) {
            throw new Exception('Harga tidak boleh negatif!');
        }
        if($stok < 0) {
            throw new Exception('Stok tidak boleh negatif!');
        }
        if(empty($satuan)) {
            $satuan = 'pcs'; // Default value
        }
        
        $stmt = $pdo->prepare('INSERT INTO barang (nama, harga, stok, satuan) VALUES (?,?,?,?)');
        $stmt->execute([$nama_barang,$harga,$stok,$satuan]);
        
        // Redirect to prevent form resubmission
        header('Location: barang.php?success=1');
        exit;
        
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Handle edit barang
if($action=='edit' && $_SERVER['REQUEST_METHOD']=='POST'){
    try {
        $id = intval($_POST['id'] ?? 0);
        $nama_barang = trim($_POST['nama_barang'] ?? '');
        $harga = floatval($_POST['harga'] ?? 0);
        $stok = intval($_POST['stok'] ?? 0);
        $satuan = trim($_POST['satuan'] ?? 'pcs');
        
        // Validation
        if($id <= 0) {
            throw new Exception('ID barang tidak valid!');
        }
        if(empty($nama_barang)) {
            throw new Exception('Nama barang harus diisi!');
        }
        if($harga < 0) {
            throw new Exception('Harga tidak boleh negatif!');
        }
        if($stok < 0) {
            throw new Exception('Stok tidak boleh negatif!');
        }
        if(empty($satuan)) {
            $satuan = 'pcs'; // Default value
        }
        
        $stmt = $pdo->prepare('UPDATE barang SET nama=?, harga=?, stok=?, satuan=? WHERE id=?');
        $stmt->execute([$nama_barang,$harga,$stok,$satuan,$id]);
        
        // Redirect to prevent form resubmission
        header('Location: barang.php?updated=1');
        exit;
        
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

// Handle delete barang
if($action=='delete'){
    try {
        $id = intval($_POST['id'] ?? ($_GET['id'] ?? 0));
        if($id <= 0) {
            throw new Exception('ID barang tidak valid!');
        }
        
        $stmt = $pdo->prepare('DELETE FROM barang WHERE id=?');
        $stmt->execute([$id]);
        
        // Redirect to prevent form resubmission
        ob_clean();
        header('Location: barang.php?deleted=1');
        exit;
        
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $message_type = 'danger';
    }
}

$items = $pdo->query('SELECT * FROM barang ORDER BY id ASC')->fetchAll();
?>
<?php require_once 'header.php'; ?>

<?php if($message): ?>
<div class="alert alert-<?=$message_type?> alert-dismissible fade show" role="alert">
  <i class="fas fa-<?=$message_type=='success'?'check-circle':'exclamation-triangle'?> me-2"></i>
  <?=htmlspecialchars($message)?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class='d-flex justify-content-between align-items-center mb-3'>
  <h2>Data Barang</h2>
  <div>
    <a href='dashboard.php' class='btn btn-outline-secondary me-2'>
      <i class='fas fa-arrow-left me-1'></i>Kembali ke Dashboard
    </a>
<!-- Tombol Modal Tambah Barang -->
<button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#addBarangModal'>
      <i class='fas fa-plus'></i> Tambah Barang
    </button>
  </div>
</div>


<table class='table table-striped'>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Barang</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Satuan</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach($items as $index => $it): ?>
  <tr>
    <td><?=($index + 1)?></td>
    <td><?=htmlspecialchars($it['nama'])?></td>
      <td>Rp <?=number_format($it['harga'], 2)?></td>
    <td><?=htmlspecialchars($it['stok'])?></td>
      <td><?=htmlspecialchars($it['satuan'] ?? 'pcs')?></td>
      <td>
        <a class='btn btn-sm btn-primary' href='barang.php?action=editform&id=<?=$it['id']?>'>
          <i class="fas fa-edit me-1"></i>Edit
        </a>
        <form method='post' action='barang.php?action=delete' style='display:inline'>
          <input type='hidden' name='id' value='<?=$it['id']?>'>
          <button type='submit' class='btn btn-sm btn-danger'>
            <i class="fas fa-trash me-1"></i>Hapus
          </button>
        </form>
    </td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php if($action=='addform'): ?>
<div class="card">
  <div class="card-header">
    <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Barang Baru</h3>
  </div>
  <div class="card-body">
    <form method='post' action='barang.php?action=add' id="addBarangForm" onsubmit="return validateAddForm()">
      <div class='row'>
        <div class='col-md-6 mb-3'>
          <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
          <input name='nama_barang' class='form-control' placeholder="Masukkan nama barang" required>
          <div class="form-text">Nama barang harus unik dan jelas</div>
        </div>
        <div class='col-md-3 mb-3'>
          <label class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input name='harga' type='number' step='0.01' min='0' class='form-control' placeholder="0" required>
          </div>
          <div class="form-text">Harga dalam rupiah</div>
        </div>
        <div class='col-md-3 mb-3'>
          <label class="form-label fw-bold">Stok Awal <span class="text-danger">*</span></label>
          <input name='stok' type='number' min='0' class='form-control' value='0' required>
          <div class="form-text">Jumlah stok awal</div>
        </div>
      </div>
      <div class='row'>
        <div class='col-md-6 mb-3'>
          <label class="form-label fw-bold">Satuan</label>
          <select name='satuan' class='form-control'>
            <option value='pcs'>Pcs</option>
            <option value='box'>Box</option>
            <option value='pack'>Pack</option>
            <option value='set'>Set</option>
            <option value='rim'>Rim</option>
            <option value='lusin'>Lusin</option>
            <option value='kodi'>Kodi</option>
          </select>
          <div class="form-text">Satuan barang</div>
        </div>
      </div>
      <div class="d-flex gap-2">
        <button type='submit' class='btn btn-success'>
          <i class="fas fa-save me-1"></i>Simpan
        </button>
        <a href='barang.php' class='btn btn-secondary'>
          <i class="fas fa-times me-1"></i>Batal
        </a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if($action=='editform'):
  $id = intval($_GET['id'] ?? 0);
  $row = $pdo->query('SELECT * FROM barang WHERE id='.$id)->fetch();
  if(!$row) {
    echo '<div class="alert alert-danger">Barang tidak ditemukan!</div>';
  } else {
?>
<div class="card">
  <div class="card-header">
    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Barang</h3>
  </div>
  <div class="card-body">
    <form method='post' action='barang.php?action=edit' id="editBarangForm" onsubmit="return validateEditForm()">
  <input type='hidden' name='id' value='<?=htmlspecialchars($row['id'])?>'>
      <div class='row'>
        <div class='col-md-6 mb-3'>
          <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
          <input name='nama_barang' value='<?=htmlspecialchars($row['nama'])?>' class='form-control' placeholder="Masukkan nama barang" required>
          <div class="form-text">Nama barang harus unik dan jelas</div>
        </div>
        <div class='col-md-3 mb-3'>
          <label class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input name='harga' type='number' step='0.01' min='0' value='<?=htmlspecialchars($row['harga'])?>' class='form-control' required>
          </div>
          <div class="form-text">Harga dalam rupiah</div>
        </div>
        <div class='col-md-3 mb-3'>
          <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
          <input name='stok' type='number' min='0' value='<?=htmlspecialchars($row['stok'])?>' class='form-control' required>
          <div class="form-text">Jumlah stok saat ini</div>
        </div>
      </div>
      <div class='row'>
        <div class='col-md-6 mb-3'>
          <label class="form-label fw-bold">Satuan</label>
          <select name='satuan' class='form-control'>
            <option value='pcs' <?=$row['satuan']=='pcs'?'selected':''?>>Pcs</option>
            <option value='box' <?=$row['satuan']=='box'?'selected':''?>>Box</option>
            <option value='pack' <?=$row['satuan']=='pack'?'selected':''?>>Pack</option>
            <option value='set' <?=$row['satuan']=='set'?'selected':''?>>Set</option>
            <option value='rim' <?=$row['satuan']=='rim'?'selected':''?>>Rim</option>
            <option value='lusin' <?=$row['satuan']=='lusin'?'selected':''?>>Lusin</option>
            <option value='kodi' <?=$row['satuan']=='kodi'?'selected':''?>>Kodi</option>
          </select>
          <div class="form-text">Satuan barang</div>
        </div>
      </div>
      <div class="d-flex gap-2">
        <button type='submit' class='btn btn-primary'>
          <i class="fas fa-save me-1"></i>Update
        </button>
        <a href='barang.php' class='btn btn-secondary'>
          <i class="fas fa-times me-1"></i>Batal
        </a>
      </div>
</form>
  </div>
</div>
<?php 
  }
endif; ?>

<!-- Add Barang Modal -->
<div class='modal fade' id='addBarangModal' tabindex='-1' aria-labelledby='addBarangModalLabel' aria-hidden='true'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h5 class='modal-title' id='addBarangModalLabel'><i class='fas fa-plus-circle me-2'></i>Tambah Barang Baru</h5>
        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
      </div>
      <form method='post' id='addBarangModalForm'>
        <div class='modal-body'>
          <input type='hidden' name='action' value='add_barang'>
          <div class='mb-3'>
            <label class='form-label fw-bold'>Nama Barang <span class='text-danger'>*</span></label>
            <input type='text' name='nama' class='form-control' placeholder='Masukkan nama barang' required>
          </div>
          <div class='mb-3'>
            <label class='form-label fw-bold'>Harga <span class='text-danger'>*</span></label>
            <div class='input-group'>
              <span class='input-group-text'>Rp</span>
              <input type='number' name='harga' class='form-control' min='0' step='0.01' placeholder='0' required>
            </div>
          </div>
          <div class='mb-3'>
            <label class='form-label fw-bold'>Stok Awal <span class='text-danger'>*</span></label>
            <input type='number' name='stok' class='form-control' min='0' value='0' required>
          </div>
          <div class='mb-3'>
            <label class='form-label fw-bold'>Satuan</label>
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
          <button type='submit' class='btn btn-primary'>
            <i class='fas fa-save me-1'></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
// Simple form validation
function validateAddForm() {
    const nama = document.querySelector('input[name="nama_barang"]').value.trim();
    const harga = parseFloat(document.querySelector('input[name="harga"]').value);
    const stok = parseInt(document.querySelector('input[name="stok"]').value);
    
    if (!nama) {
        document.querySelector('input[name="nama_barang"]').focus();
        return false;
    }
    
    if (isNaN(harga) || harga < 0) {
        document.querySelector('input[name="harga"]').focus();
        return false;
    }
    
    if (isNaN(stok) || stok < 0) {
        document.querySelector('input[name="stok"]').focus();
        return false;
    }
    
    return true;
}

function validateEditForm() {
    const nama = document.querySelector('input[name="nama_barang"]').value.trim();
    const harga = parseFloat(document.querySelector('input[name="harga"]').value);
    const stok = parseInt(document.querySelector('input[name="stok"]').value);
    
    if (!nama) {
        document.querySelector('input[name="nama_barang"]').focus();
        return false;
    }
    
    if (isNaN(harga) || harga < 0) {
        document.querySelector('input[name="harga"]').focus();
        return false;
    }
    
    if (isNaN(stok) || stok < 0) {
        document.querySelector('input[name="stok"]').focus();
        return false;
    }
    
    return true;
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.parentNode) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);
            }
        }, 5000);
    });
});
</script>

<?php require_once 'footer.php'; ?>