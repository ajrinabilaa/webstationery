<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle logout action
if(isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Destroy all session data
    session_unset();
    session_destroy();
    
    // Clear session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Redirect to login page
    header('Location: index.php');
    exit;
}

// Include database connection (PDO)
require_once __DIR__.'/../config/db.php';

// Function to get redirect URL based on role
function getRedirectUrlByRole($role) {
    switch($role) {
        case 'admin':
            return '../admin/dashboard.php';
        case 'pic':
            return '../admin/dashboard.php'; // PIC sama dengan admin
                    case 'user':
                        return '../dashboard_user_modern.php';
        default:
            return '../dashboard_user_fixed.php';
    }
}

// Redirect if already logged in
if(isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'] ?? 'user';
    $redirect_url = getRedirectUrlByRole($role);
    header('Location: ' . $redirect_url);
    exit;
}

// Handle login form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if(!empty($email) && !empty($password)) {
        try {
            // Query untuk mencari user berdasarkan email ATAU namecode (NIK)
            $sql = "SELECT u.id, u.email, u.name, u.password, u.status, u.seksi, r.name as role_name 
                    FROM users u 
                    LEFT JOIN roles r ON r.id = u.role_id 
                    WHERE (u.email = ? OR u.email = ?) AND u.status = 'active'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email, 'nik_' . $email]);
            $user = $stmt->fetch();
            
            // Cek apakah user ditemukan
            if (!$user) {
                header('Location: index.php?error=invalid_credentials');
                exit;
            }
            
            // Verifikasi password menggunakan password_verify()
            if (password_verify($password, $user['password'])) {
                // Set session dengan data user
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role_name'],
                    'seksi' => $user['seksi']
                ];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role_name'];
                $_SESSION['nama'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['seksi'] = $user['seksi'];
                
                // Redirect berdasarkan role
                $redirect_url = getRedirectUrlByRole($user['role_name']);
                header('Location: ' . $redirect_url);
                exit;
            } else {
                // Password tidak valid
                header('Location: index.php?error=invalid_credentials');
                exit;
            }
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            header('Location: index.php?error=system_error');
            exit;
        }
    } else {
        // Empty fields
        header('Location: index.php?error=empty_fields');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>