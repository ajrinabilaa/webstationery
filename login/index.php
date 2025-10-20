<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if(isset($_SESSION['user'])) {
    header('Location: ../admin/dashboard.php');
    exit;
}

// Handle error from URL
$error = $_GET['error'] ?? '';

// Function to get redirect URL based on role
function getRedirectUrlByRole($role_id) {
    switch($role_id) {
        case 1: // Admin
            return '../admin/dashboard.php';
        case 3: // PIC
            return '../admin/dashboard.php';
        case 2: // User
            return '../admin/dashboard.php';
        default:
            return '../admin/dashboard.php';
    }
}

// Handle login form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if(!empty($email) && !empty($password)) {
        require_once __DIR__.'/../config/db.php';
        
        try {
            // Get user with role information
            $stmt = $pdo->prepare('
                SELECT u.*, r.name as role_name 
                FROM users u 
                LEFT JOIN roles r ON u.role_id = r.id 
                WHERE u.email = ? AND u.status = "active"
            ');
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if($user && password_verify($password, $user['password'])) {
                // Set session with role information
                $_SESSION['user'] = $user;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role_id'] = $user['role_id'];
                $_SESSION['role_name'] = $user['role_name'];
                $_SESSION['user_seksi'] = $user['seksi'];
                
                // Redirect based on role
                $redirect_url = getRedirectUrlByRole($user['role_id']);
                header('Location: ' . $redirect_url);
                exit;
            } else {
                $error = 'Email atau password salah!';
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan sistem!';
        }
    } else {
        $error = 'Email dan password harus diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Stationery</title>
    <link rel='icon' type='image/png' href='../Logo-Inalum.png'>
    <link rel='shortcut icon' type='image/png' href='../Logo-Inalum.png'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            background: url('../supply.jpg') center center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* Background Overlay */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }


        /* Floating Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .particle:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        .particle:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 40%;
            right: 30%;
            animation-delay: 1s;
        }

        .particle:nth-child(5) {
            width: 40px;
            height: 40px;
            bottom: 40%;
            right: 20%;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg); 
                opacity: 0.7;
            }
            50% { 
                transform: translateY(-30px) rotate(180deg); 
                opacity: 1;
            }
        }


        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
        }

        .login-form {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .login-form:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 40px 80px rgba(0, 0, 0, 0.25),
                0 0 0 1px rgba(255, 255, 255, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .login-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 24px 24px 0 0;
        }

        .login-form::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            z-index: -1;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .logo:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .logo-image {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 16px;
            box-shadow: none;
            transition: all 0.3s ease;
            background: transparent;
            padding: 0;
        }

        .logo-image:hover {
            transform: scale(1.05);
            opacity: 0.8;
        }

        .logo-text {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            letter-spacing: 0.5px;
        }

        .login-title {
            color: #2d3748;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: center;
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-control {
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 14px;
            padding: 16px 20px 16px 50px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            color: #2d3748;
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        }

        .form-control::placeholder {
            color: #a0aec0;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 
                0 0 0 4px rgba(102, 126, 234, 0.1),
                0 12px 40px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.95);
            outline: none;
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 16px;
            z-index: 5;
            transition: all 0.3s ease;
        }

        /* Password toggle icon specific styling */
        #togglePassword {
            font-size: 14px !important;
            right: 18px !important;
            left: auto !important;
            cursor: pointer;
        }

        .form-control:focus + .input-icon {
            color: #667eea;
            transform: translateY(-50%) scale(1.1);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 14px;
            padding: 16px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 45px rgba(102, 126, 234, 0.4);
            color: white;
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:disabled {
            opacity: 0.7;
            transform: none;
            cursor: not-allowed;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-form {
                padding: 35px 25px;
                margin: 15px;
            }
            
            .logo-text {
                font-size: 24px;
            }
            
            .login-title {
                font-size: 16px;
            }

            .logo {
                gap: 12px;
                padding: 12px;
            }

            .logo-image {
                width: 60px;
                height: 60px;
                background: transparent;
                box-shadow: none;
            }
        }

        @media (max-width: 480px) {
            .login-form {
                padding: 25px 20px;
                margin: 10px;
            }
            
            .form-control {
                padding: 14px 18px 14px 45px;
                font-size: 14px;
            }
            
            .btn-login {
                padding: 14px;
                font-size: 15px;
            }

            .logo-text {
                font-size: 22px;
            }

            .login-title {
                font-size: 14px;
            }

            .logo {
                flex-direction: column;
                gap: 8px;
                padding: 10px;
            }

            .logo-image {
                width: 55px;
                height: 55px;
                background: transparent;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-form">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo">
                    <img src="../Logo-Inalum.png" alt="Inalum Logo" class="logo-image">
                    <div class="logo-text"></div>
                </div>
                <h2 class="login-title">
                    SISTEM STATIONERY
                </h2>
            </div>


            <!-- Login Form -->
            <form method="POST" action="process.php">
                <div class="form-group">
                    <input type="text" name="email" class="form-control" placeholder="Username" required>
                    <i class="fas fa-user input-icon"></i>
                </div>
                
                <div class="form-group">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <i class="fas fa-eye input-icon" id="togglePassword"></i>
                </div>
                
                <button type="submit" class="btn-login">
                    Login
                </button>
          </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add loading state to login button
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = document.querySelector('.btn-login');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            btn.disabled = true;
            
            // Add loading animation
            btn.style.background = 'linear-gradient(135deg, #a0aec0 0%, #718096 100%)';
        });

        // Add focus effects to input fields
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
                this.parentElement.style.transition = 'all 0.3s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });

            // Add typing animation
            input.addEventListener('input', function() {
                this.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Add particle animation on mouse move
        document.addEventListener('mousemove', function(e) {
            const particles = document.querySelectorAll('.particle');
            particles.forEach((particle, index) => {
                const speed = (index + 1) * 0.5;
                const x = e.clientX * speed * 0.01;
                const y = e.clientY * speed * 0.01;
                particle.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = this;
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Add entrance animation
        window.addEventListener('load', function() {
            const loginForm = document.querySelector('.login-form');
            loginForm.style.opacity = '0';
            loginForm.style.transform = 'translateY(50px)';
            
            setTimeout(() => {
                loginForm.style.transition = 'all 0.8s ease';
                loginForm.style.opacity = '1';
                loginForm.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>