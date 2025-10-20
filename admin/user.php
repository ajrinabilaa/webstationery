<?php 
require_once 'header.php'; 
require_once __DIR__.'/../config/db.php';

// Get users data with roles - ordered by ID
    $rows = $pdo->query('SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON r.id=u.role_id ORDER BY u.id ASC')->fetchAll();
$roles = $pdo->query('SELECT * FROM roles')->fetchAll();
?>

<div class='d-flex justify-content-between align-items-center mb-3'>
  <h2>User Management</h2>
  <div>
    <a href='dashboard.php' class='btn btn-outline-secondary me-2'>
      <i class='fas fa-arrow-left me-1'></i>Kembali ke Dashboard
    </a>
    <button class='btn' style='background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;' onclick='openAddModal()'>
      <i class='fas fa-plus me-1'></i>Tambah User
    </button>
    <button class='btn ms-2' id='syncBtn' onclick='syncFromSimhc()' style='background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;' title='Sync data dari server SIMHC'>
      <i class='fas fa-sync-alt me-1'></i>Sync dari SIMHC
    </button>
  </div>
</div>

<!-- Statistics Cards -->
<div class='row mb-3'>
  <div class='col-md-2'>
    <div class='card' style='background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none; aspect-ratio: 1;'>
      <div class='card-body p-2 d-flex flex-column justify-content-center align-items-center text-center'>
        <h6 class='card-title mb-1' style='font-size: 0.75rem;'><i class='fas fa-users me-1'></i>Total Users</h6>
        <h6 class='mb-0'><?=count($rows)?></h6>
      </div>
    </div>
  </div>
  <div class='col-md-2'>
    <div class='card' style='background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; aspect-ratio: 1;'>
      <div class='card-body p-2 d-flex flex-column justify-content-center align-items-center text-center'>
        <h6 class='card-title mb-1' style='font-size: 0.75rem;'><i class='fas fa-check-circle me-1'></i>Active Users</h6>
        <h6 class='mb-0'><?=count(array_filter($rows, function($r) { return ($r['status'] ?? 'active') === 'active'; }))?></h6>
      </div>
    </div>
  </div>
</div>

<!-- Users Table -->
<div class='card'>
  <div class='card-body'>
    <!-- Toolbar Pencarian -->
    <div class="row g-2 align-items-center mb-3">
      <div class="col-md-6">
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
          <input type="text" id="searchInput" class="form-control" placeholder="Cari namecode / nama / seksi">
        </div>
      </div>
      <div class="col-md-3 d-none">
        <select id="statusFilter" class="form-select">
          <option value="">Semua Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
      <div class="col-md-3 d-none">
        <select id="seksiFilter" class="form-select">
          <option value="">Semua Seksi</option>
        </select>
      </div>
      <div class="col-12 mt-1">
        <small class="text-muted">Menampilkan <span id="visibleRows"><?=count($rows)?></span> pengguna</small>
      </div>
    </div>
    <div class='table-responsive'>
      <table class='table table-striped' id='usersTable'>
        <thead>
          <tr>
            <th>Namecode</th>
            <th>Nama</th>
            <th>Seksi/Departemen</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r): ?>
          <?php 
            $nik = '';
            if (strpos($r['email'], 'nik_') === 0) {
              $nik = str_replace('nik_', '', $r['email']);
            }
            
            $roleText = trim($r['role_name'] ?? '');
            if ($roleText === '') { $roleText = '-'; }
            $statusText = $r['status'] ?? 'active';
            $statusClass = ($statusText === 'active') ? 'success' : 'danger';
            
            // Handle seksi - show from database, keep original data
            $seksi = trim($r['seksi'] ?? '');
            if (empty($seksi) || $seksi === '-') {
              $seksi = '-';
            }
          ?>
          <tr data-id="<?=$r['id']?>" data-name="<?=htmlspecialchars($r['name'], ENT_QUOTES)?>" data-nik="<?=htmlspecialchars($nik, ENT_QUOTES)?>" data-seksi="<?=htmlspecialchars($seksi, ENT_QUOTES)?>" data-status="<?=htmlspecialchars($statusText, ENT_QUOTES)?>">
            <td><code><?=htmlspecialchars($nik ?: '-')?></code></td>
            <td><?=htmlspecialchars($r['name'])?></td>
            <td><?=htmlspecialchars($seksi)?></td>
            <td>
              <span class='badge bg-<?=($roleText === 'admin' ? 'primary' : 'secondary')?>'>
                <?=htmlspecialchars(ucfirst($roleText))?>
              </span>
            </td>
            <td>
              <span class='badge bg-<?=$statusClass?>'><?=htmlspecialchars(ucfirst($statusText))?></span>
            </td>
            <td>
              <button class='btn btn-sm me-2' onclick='openEditModal(<?=$r['id']?>)' title='Edit User' style='background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; border: none;'>
                <i class='fas fa-edit'></i>
              </button>
              <button class='btn btn-sm me-2' onclick='openResetPasswordModal(<?=$r['id']?>, "<?=htmlspecialchars($r['name'], ENT_QUOTES)?>")' title='Reset Password' style='background: linear-gradient(135deg, #6f42c1, #5a32a3); color: white; border: none;'>
                <i class='fas fa-key'></i>
              </button>
              <button class='btn btn-sm' onclick='openDeleteModal(<?=$r['id']?>, "<?=htmlspecialchars($r['name'], ENT_QUOTES)?>")' title='Hapus User' style='background: linear-gradient(135deg, #dc3545, #e74c3c); color: white; border: none;'>
                <i class='fas fa-trash'></i>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white;">
        <h5 class="modal-title" id="addUserModalLabel">
          <i class="fas fa-user-plus me-2"></i>Tambah User Baru
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>
      <div class="modal-body">
        <form id="addUserForm">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Namecode <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="nik" id="addNik" required>
        </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="nama" id="addNama" required>
        </div>
      </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Seksi/Departemen</label>
              <input type="text" class="form-control" name="seksi" id="addSeksi">
        </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Role <span class="text-danger">*</span></label>
              <select class="form-select" name="role_id" id="addRole" required>
                <?php foreach($roles as $role): ?>
                <option value="<?=$role['id']?>"><?=ucfirst($role['name'])?></option>
              <?php endforeach; ?>
            </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" class="form-control" name="password" id="addPassword" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('addPassword')">
                  <i class="fas fa-eye" id="addPasswordIcon"></i>
                </button>
              </div>
              <small class="text-muted">Minimal 6 karakter</small>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" class="form-control" name="confirm_password" id="addConfirmPassword" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('addConfirmPassword')">
                  <i class="fas fa-eye" id="addConfirmPasswordIcon"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select" name="status" id="addStatus" required>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            </div>
        </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>Batal
        </button>
        <button type="button" class="btn" onclick="saveUser()" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;">
          <i class="fas fa-save me-1"></i>Simpan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white;">
        <h5 class="modal-title" id="editUserModalLabel">
          <i class="fas fa-user-edit me-2"></i>Edit User
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editUserForm">
          <input type="hidden" name="id" id="editId">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Namecode <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="nik" id="editNik" required>
        </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="nama" id="editNama" required>
        </div>
      </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Seksi/Departemen</label>
              <input type="text" class="form-control" name="seksi" id="editSeksi">
        </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Role <span class="text-danger">*</span></label>
              <select class="form-select" name="role_id" id="editRole" required>
                <?php foreach($roles as $role): ?>
                <option value="<?=$role['id']?>"><?=ucfirst($role['name'])?></option>
              <?php endforeach; ?>
            </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Password Baru</label>
              <div class="input-group">
                <input type="password" class="form-control" name="password" id="editPassword">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('editPassword')">
                  <i class="fas fa-eye" id="editPasswordIcon"></i>
                </button>
              </div>
              <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Konfirmasi Password Baru</label>
              <div class="input-group">
                <input type="password" class="form-control" name="confirm_password" id="editConfirmPassword">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('editConfirmPassword')">
                  <i class="fas fa-eye" id="editConfirmPasswordIcon"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select" name="status" id="editStatus" required>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>Batal
        </button>
        <button type="button" class="btn" onclick="updateUser()" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none;">
          <i class="fas fa-save me-1"></i>Update
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white;">
        <h5 class="modal-title" id="deleteUserModalLabel">
          <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus user <strong id="deleteUserName"></strong>?</p>
        <p class="text-danger"><small><i class="fas fa-exclamation-circle me-1"></i>Tindakan ini tidak dapat dibatalkan!</small></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>Batal
        </button>
        <button type="button" class="btn btn-danger" onclick="deleteUser()">
          <i class="fas fa-trash me-1"></i>Ya, Hapus
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white;">
      <i class="fas fa-check-circle me-2"></i>
      <strong class="me-auto">Berhasil</strong>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body" id="successToastBody">
      <!-- Toast message will be inserted here -->
    </div>
  </div>
  
  <div id="errorToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white;">
      <i class="fas fa-exclamation-circle me-2"></i>
      <strong class="me-auto">Error</strong>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body" id="errorToastBody">
      <!-- Toast message will be inserted here -->
    </div>
  </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #6f42c1, #5a32a3); color: white;">
        <h5 class="modal-title" id="resetPasswordModalLabel">
          <i class="fas fa-key me-2"></i>Reset Password
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="resetPasswordForm">
          <input type="hidden" name="id" id="resetPasswordId">
          <div class="mb-3">
            <label class="form-label">User: <strong id="resetPasswordUserName"></strong></label>
          </div>
          <div class="mb-3">
            <label class="form-label">Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" class="form-control" name="new_password" id="resetNewPassword" required>
              <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('resetNewPassword')">
                <i class="fas fa-eye" id="resetNewPasswordIcon"></i>
              </button>
            </div>
            <small class="text-muted">Minimal 6 karakter</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" class="form-control" name="confirm_new_password" id="resetConfirmPassword" required>
              <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('resetConfirmPassword')">
                <i class="fas fa-eye" id="resetConfirmPasswordIcon"></i>
              </button>
            </div>
          </div>
          <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Perhatian:</strong> Reset password akan mengubah password user dan user harus login ulang dengan password baru.
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>Batal
        </button>
        <button type="button" class="btn" onclick="resetPassword()" style="background: linear-gradient(135deg, #6f42c1, #5a32a3); color: white; border: none;">
          <i class="fas fa-key me-1"></i>Reset Password
        </button>
      </div>
    </div>
  </div>
</div>

<script>
let currentUserId = null;

// Open Add Modal
function openAddModal() {
    // Reset form
    document.getElementById('addUserForm').reset();
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('addUserModal'));
    modal.show();
}

// Open Edit Modal
function openEditModal(userId) {
    currentUserId = userId;
    
    // Fetch user data
    fetch(`user_action.php?action=get&id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Fill form with user data
                document.getElementById('editId').value = data.data.id;
                document.getElementById('editNik').value = data.data.nik;
                document.getElementById('editNama').value = data.data.nama;
                document.getElementById('editSeksi').value = data.data.seksi;
                document.getElementById('editRole').value = data.data.role_id;
                document.getElementById('editStatus').value = data.data.status;
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
                modal.show();
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            showToast('error', 'Gagal mengambil data user');
        });
}

// Open Delete Modal
function openDeleteModal(userId, userName) {
    currentUserId = userId;
    document.getElementById('deleteUserName').textContent = userName;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    modal.show();
}

// Open Reset Password Modal
function openResetPasswordModal(userId, userName) {
    currentUserId = userId;
    document.getElementById('resetPasswordId').value = userId;
    document.getElementById('resetPasswordUserName').textContent = userName;
    
    // Reset form
    document.getElementById('resetPasswordForm').reset();
    document.getElementById('resetPasswordId').value = userId;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
    modal.show();
}

// Toggle Password Visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + 'Icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Save User (Add)
function saveUser() {
    const formData = new FormData(document.getElementById('addUserForm'));
    formData.append('action', 'add');
    
    fetch('user_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
            modal.hide();
            
            // Add new row to table
            addUserToTable(data.data);
            
            // Show success message
            showToast('success', data.message);
            
            // Update statistics
            updateStatistics();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'Gagal menyimpan user');
    });
}

// Update User (Edit)
function updateUser() {
    const formData = new FormData(document.getElementById('editUserForm'));
    formData.append('action', 'edit');
    
    fetch('user_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
            modal.hide();
            
            // Update row in table
            updateUserInTable(data.data);
            
            // Show success message
            showToast('success', data.message);
            
            // Update statistics
            updateStatistics();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'Gagal memperbarui user');
    });
}

// Delete User
function deleteUser() {
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', currentUserId);
    
    fetch('user_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteUserModal'));
            modal.hide();
            
            // Remove row from table
            removeUserFromTable(currentUserId);
            
            // Show success message
            showToast('success', data.message);
            
            // Update statistics
            updateStatistics();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'Gagal menghapus user');
    });
}

// Add User to Table
function addUserToTable(userData) {
    const tbody = document.querySelector('#usersTable tbody');
    const row = document.createElement('tr');
    row.setAttribute('data-id', userData.id);
    
    const nik = userData.nik || '-';
    const seksi = userData.seksi || 'Unknown';
    const roleText = userData.role_id === 1 ? 'Admin' : 'User';
    const statusClass = userData.status === 'active' ? 'success' : 'danger';
    
    row.innerHTML = `
        <td>${userData.id}</td>
        <td><code>${nik}</code></td>
        <td>${userData.nama}</td>
        <td>${seksi}</td>
        <td><span class="badge bg-${userData.role_id === 1 ? 'primary' : 'secondary'}">${roleText}</span></td>
        <td><span class="badge bg-${statusClass}">${userData.status.charAt(0).toUpperCase() + userData.status.slice(1)}</span></td>
        <td>
            <button class="btn btn-sm me-2" onclick="openEditModal(${userData.id})" title="Edit User" style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; border: none;">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm" onclick="openDeleteModal(${userData.id}, '${userData.nama}')" title="Hapus User" style="background: linear-gradient(135deg, #dc3545, #e74c3c); color: white; border: none;">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    
    tbody.appendChild(row);
}

// Update User in Table
function updateUserInTable(userData) {
    const row = document.querySelector(`tr[data-id="${userData.id}"]`);
    if (row) {
        const nik = userData.nik || '-';
        const seksi = userData.seksi || 'Unknown';
        const roleText = userData.role_id === 1 ? 'Admin' : 'User';
        const statusClass = userData.status === 'active' ? 'success' : 'danger';
        
        row.innerHTML = `
            <td>${userData.id}</td>
            <td><code>${nik}</code></td>
            <td>${userData.nama}</td>
            <td>${seksi}</td>
            <td><span class="badge bg-${userData.role_id === 1 ? 'primary' : 'secondary'}">${roleText}</span></td>
            <td><span class="badge bg-${statusClass}">${userData.status.charAt(0).toUpperCase() + userData.status.slice(1)}</span></td>
            <td>
                <button class="btn btn-sm me-2" onclick="openEditModal(${userData.id})" title="Edit User" style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; border: none;">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm" onclick="openDeleteModal(${userData.id}, '${userData.nama}')" title="Hapus User" style="background: linear-gradient(135deg, #dc3545, #e74c3c); color: white; border: none;">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
    }
}

// Remove User from Table
function removeUserFromTable(userId) {
    const row = document.querySelector(`tr[data-id="${userId}"]`);
    if (row) {
        row.remove();
    }
}

// Update Statistics
function updateStatistics() {
    // Reload page to update statistics
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Show Toast Notification
function showToast(type, message) {
    const toastId = type === 'success' ? 'successToast' : 'errorToast';
    const toastBodyId = type === 'success' ? 'successToastBody' : 'errorToastBody';
    
    document.getElementById(toastBodyId).textContent = message;
    
    const toast = new bootstrap.Toast(document.getElementById(toastId));
    toast.show();
}

// Check SIMHC server status on page load
function checkSimhcStatus() {
    fetch('api/sync_simhc.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success && data.error_type === 'server_unavailable') {
            const syncBtn = document.getElementById('syncBtn');
            if (syncBtn) {
                syncBtn.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Server Tidak Tersedia';
                syncBtn.disabled = true;
                syncBtn.classList.add('btn-warning');
                syncBtn.style.background = 'linear-gradient(135deg, #ffc107, #e0a800)';
            }
        }
    })
    .catch(error => {
        console.log('SIMHC status check failed:', error);
    });
}

// Search and Filter Functions
function initializeSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const seksiFilter = document.getElementById('seksiFilter');
    const table = document.getElementById('usersTable');
    const rows = table.querySelectorAll('tbody tr');
    const visibleRowsSpan = document.getElementById('visibleRows');
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const seksiValue = seksiFilter.value;
        
        let visibleCount = 0;
        
        rows.forEach(row => {
            const name = row.dataset.name.toLowerCase();
            const nik = row.dataset.nik.toLowerCase();
            const seksi = row.dataset.seksi.toLowerCase();
            const status = row.dataset.status;
            
            const matchesSearch = name.includes(searchTerm) || nik.includes(searchTerm) || seksi.includes(searchTerm);
            const matchesStatus = !statusValue || status === statusValue;
            const matchesSeksi = !seksiValue || seksi === seksiValue.toLowerCase();
            
            if (matchesSearch && matchesStatus && matchesSeksi) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        visibleRowsSpan.textContent = visibleCount;
    }
    
    // Event listeners
    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    seksiFilter.addEventListener('change', filterTable);
}

// Clear Filters
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('seksiFilter').value = '';
    initializeSearchAndFilter();
}

// Refresh Table
function refreshTable() {
    location.reload();
}

// Sync from SIMHC
function syncFromSimhc() {
    const syncBtn = document.getElementById('syncBtn');
    const originalText = syncBtn.innerHTML;
    
    // Show loading state
    syncBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Syncing...';
    syncBtn.disabled = true;
    
    fetch('api/sync_simhc.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', `Berhasil sync ${data.updated_count} user dari SIMHC`);
            // Refresh table after successful sync
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            // Handle different error types
            if (data.error_type === 'server_unavailable') {
                showToast('warning', data.message + ' ' + (data.suggestion || ''));
                // Disable sync button temporarily
                syncBtn.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Server Tidak Tersedia';
                syncBtn.disabled = true;
                syncBtn.classList.add('btn-warning');
                return;
            } else {
                showToast('error', data.message || 'Gagal sync dari SIMHC');
            }
        }
    })
    .catch(error => {
        console.error('Sync error:', error);
        showToast('error', 'Terjadi kesalahan saat sync dari SIMHC. Periksa koneksi internet atau hubungi administrator.');
    })
    .finally(() => {
        // Only restore button if not disabled due to server unavailable
        if (!syncBtn.disabled || !syncBtn.classList.contains('btn-warning')) {
            syncBtn.innerHTML = originalText;
            syncBtn.disabled = false;
        }
    });
}

// Update User in Table (Enhanced)
function updateUserInTable(userData) {
    const row = document.querySelector(`tr[data-id="${userData.id}"]`);
    if (row) {
        const nik = userData.nik || '-';
        const seksi = userData.seksi || '-';
        const roleText = userData.role_id === 1 ? 'Admin' : 'User';
        const statusClass = userData.status === 'active' ? 'success' : 'danger';
        const seksiBadgeClass = getSeksiBadgeClass(seksi);
        
        // Update data attributes
        row.dataset.name = userData.nama;
        row.dataset.nik = nik;
        row.dataset.seksi = seksi;
        row.dataset.status = userData.status;
        
        // Update NIK cell
        const nikCell = row.cells[1];
        nikCell.innerHTML = `<code class='bg-light px-2 py-1 rounded'>${nik}</code>`;
        
        // Update name cell
        row.cells[2].textContent = userData.nama;
        
        // Update seksi cell
        const seksiCell = row.cells[3];
        if (seksi !== '-') {
            seksiCell.innerHTML = `<span class='badge ${seksiBadgeClass} fs-6'>${seksi}</span>`;
        } else {
            seksiCell.innerHTML = `<span class='text-muted'><i class='fas fa-minus'></i></span>`;
        }
        
        // Update role cell
        const roleCell = row.cells[4];
        roleCell.innerHTML = `<span class='badge bg-${userData.role_id === 1 ? 'primary' : 'secondary'} fs-6'>${roleText}</span>`;
        
        // Update status cell
        const statusCell = row.cells[5];
        statusCell.innerHTML = `<span class='badge bg-${statusClass} fs-6'><i class='fas fa-circle me-1' style='font-size: 0.5em;'></i>${userData.status.charAt(0).toUpperCase() + userData.status.slice(1)}</span>`;
    }
}

// Get Seksi Badge Class (JavaScript version)
function getSeksiBadgeClass(seksi) {
    if (!seksi || seksi === '-') {
        return 'bg-secondary';
    }
    
    const seksiColors = {
        'SRO': 'bg-primary',
        'SCO': 'bg-info', 
        'SCA': 'bg-success',
        'SRP': 'bg-warning',
        'SPO': 'bg-danger',
        'SSW': 'bg-dark',
        'SMT': 'bg-primary',
        'SCP': 'bg-info',
        'SMO': 'bg-success',
        'SMM': 'bg-warning',
        'SGA': 'bg-danger',
        'SRC': 'bg-dark',
        'SQA': 'bg-primary',
        'POP': 'bg-info',
        'SES': 'bg-success',
        'PMN': 'bg-warning',
        'SLP': 'bg-danger',
        'PCT': 'bg-dark',
        'PAS': 'bg-primary'
    };
    
    return seksiColors[seksi] || 'bg-secondary';
}

// Reset Password
function resetPassword() {
    const formData = new FormData(document.getElementById('resetPasswordForm'));
    formData.append('action', 'reset_password');
    
    // Validate passwords match
    const newPassword = document.getElementById('resetNewPassword').value;
    const confirmPassword = document.getElementById('resetConfirmPassword').value;
    
    if (newPassword !== confirmPassword) {
        showToast('error', 'Password dan konfirmasi password tidak sama');
        return;
    }
    
    if (newPassword.length < 6) {
        showToast('error', 'Password minimal 6 karakter');
        return;
    }
    
    fetch('user_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal'));
            modal.hide();
            
            // Show success message
            showToast('success', 'Password berhasil direset');
        } else {
            showToast('error', data.message || 'Gagal reset password');
        }
    })
    .catch(error => {
        console.error('Reset password error:', error);
        showToast('error', 'Terjadi kesalahan saat reset password');
    });
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    console.log('User Management System Initialized');
    initializeSearchAndFilter();
    // Check SIMHC status after a short delay
    setTimeout(checkSimhcStatus, 1000);
});
</script>

<?php require_once 'footer.php'; ?>