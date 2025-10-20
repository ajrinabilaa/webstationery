<?php
// User Action API
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

$action = $_GET['action'] ?? '';
$userId = $_GET['id'] ?? '';

try {
    switch ($action) {
        case 'get':
            // Get user data
            $stmt = $pdo->prepare("SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Extract NIK from email
                $nik = '';
                if (strpos($user['email'], '') === 0) {
                    $nik = str_replace('', '', $user['email']);
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'nik' => $nik,
                        'seksi' => $user['seksi'],
                        'role_id' => $user['role_id'],
                        'role_name' => $user['role_name'],
                        'status' => $user['status']
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }
            break;
            
        case 'add':
            // Add new user
            $nik = $_POST['nik'] ?? '';
            $name = $_POST['nama'] ?? '';
            $seksi = $_POST['seksi'] ?? '';
            $role_id = $_POST['role_id'] ?? '';
            $status = $_POST['status'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($nik) || empty($name) || empty($role_id) || empty($status) || empty($password)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Semua field wajib harus diisi'
                ]);
                break;
            }
            
            if ($password !== $confirm_password) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Password dan konfirmasi password tidak sama'
                ]);
                break;
            }
            
            if (strlen($password) < 6) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Password minimal 6 karakter'
                ]);
                break;
            }
            
            // Check if user already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$nik]);
            if ($stmt->fetchColumn() > 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'User dengan namecode tersebut sudah ada'
                ]);
                break;
            }
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (email, name, password, seksi, role_id, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nik, $name, $hashedPassword, $seksi, $role_id, $status]);
            
            $newUserId = $pdo->lastInsertId();
            
            // Get role name
            $stmt = $pdo->prepare("SELECT name FROM roles WHERE id = ?");
            $stmt->execute([$role_id]);
            $roleName = $stmt->fetchColumn();
            
            echo json_encode([
                'success' => true,
                'message' => 'User berhasil ditambahkan',
                'data' => [
                    'id' => $newUserId,
                    'nik' => $nik,
                    'name' => $name,
                    'seksi' => $seksi,
                    'role_id' => $role_id,
                    'role_name' => $roleName,
                    'status' => $status
                ]
            ]);
            break;
            
        case 'update':
            // Update user data
            $id = $_POST['id'] ?? '';
            $name = $_POST['nama'] ?? '';
            $email = $_POST['nik'] ?? '';
            $seksi = $_POST['seksi'] ?? '';
            $role_id = $_POST['role_id'] ?? '';
            $status = $_POST['status'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($id) || empty($name) || empty($email)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Field wajib harus diisi'
                ]);
                break;
            }
            
            // Check if password is provided
            if (!empty($password)) {
                if ($password !== $confirm_password) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Password dan konfirmasi password tidak sama'
                    ]);
                    break;
                }
                
                if (strlen($password) < 6) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Password minimal 6 karakter'
                    ]);
                    break;
                }
                
                // Hash password and update with password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, seksi = ?, role_id = ?, status = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $email, $seksi, $role_id, $status, $hashedPassword, $id]);
            } else {
                // Update without password
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, seksi = ?, role_id = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $email, $seksi, $role_id, $status, $id]);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'User berhasil diupdate'
            ]);
            break;
            
        case 'delete':
            // Delete user
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
            break;
            
        case 'reset_password':
            // Reset user password
            $id = $_POST['id'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            
            if (empty($id) || empty($newPassword)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID dan password baru harus diisi'
                ]);
                break;
            }
            
            if (strlen($newPassword) < 6) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Password minimal 6 karakter'
                ]);
                break;
            }
            
            // Hash the new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Password berhasil direset'
            ]);
            break;
            
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
