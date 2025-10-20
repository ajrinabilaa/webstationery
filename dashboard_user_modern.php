<?php
session_start();
require_once __DIR__.'/config/db.php';

// Check if user is logged in and has 'user' role
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'user') {
    header('Location: login/index.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$userName = $_SESSION['user']['name'];
$userEmail = $_SESSION['user']['email'];
$userSeksi = $_SESSION['user']['seksi'] ?? 'General';

// Hapus prefix nik_ dari namecode untuk tampilan
$displayNamecode = $userEmail;
if (strpos($userEmail, 'nik_') === 0) {
    $displayNamecode = str_replace('nik_', '', $userEmail);
}

try {
    // Total requests
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM request_barang WHERE user_id = ?");
    $stmt->execute([$userId]);
    $totalRequests = $stmt->fetch()['total'];
    
    // Request pending
    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM request_barang WHERE user_id = ? AND status = 'pending'");
    $stmt->execute([$userId]);
    $pendingRequests = $stmt->fetch()['pending'];
    
    // Request approved
    $stmt = $pdo->prepare("SELECT COUNT(*) as approved FROM request_barang WHERE user_id = ? AND status = 'approved'");
    $stmt->execute([$userId]);
    $approvedRequests = $stmt->fetch()['approved'];
    
    // Ambil request terbaru user
    $stmt = $pdo->prepare("
        SELECT rb.*, b.nama as barang_name, rb.status, rb.created_at as tanggal_request 
        FROM request_barang rb 
        LEFT JOIN barang b ON b.id = rb.barang_id 
        WHERE rb.user_id = ? 
        ORDER BY rb.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute([$userId]);
    $userRequests = $stmt->fetchAll();
    
} catch (Exception $e) {
    $totalRequests = 0;
    $pendingRequests = 0;
    $approvedRequests = 0;
    $userRequests = [];
    error_log("Error fetching user dashboard data: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - WebStationery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #4facfe;
            --warning-color: #43e97b;
            --danger-color: #fa709a;
            --dark-color: #2d3748;
            --light-color: #f7fafc;
            --shadow: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-lg: 0 20px 40px rgba(0,0,0,0.15);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            height: 100%;
            position: relative;
            overflow-x: hidden;
        }

        html {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            animation: floatingOrbs 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes floatingOrbs {
            0%, 100% { 
                transform: translateY(0px) scale(1);
                opacity: 0.5;
            }
            20% { 
                transform: translateY(-8px) scale(1.05);
                opacity: 0.7;
            }
            40% { 
                transform: translateY(-15px) scale(1.1);
                opacity: 0.6;
            }
            60% { 
                transform: translateY(-20px) scale(1.15);
                opacity: 0.65;
            }
            80% { 
                transform: translateY(-12px) scale(1.08);
                opacity: 0.75;
            }
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            min-height: 100vh;
            border-radius: 0 0 1.5rem 1.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
            animation: containerFloat 8s ease-in-out infinite;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        
        .main-content {
            padding: 2rem 0;
        }
        
        .main-content .container {
            padding-left: 2rem;
            padding-right: 2rem;
        }

        @keyframes containerFloat {
            0%, 100% { 
                transform: translateY(0px) scale(1); 
            }
            25% { 
                transform: translateY(-0.5px) scale(1.0005); 
            }
            50% { 
                transform: translateY(-1px) scale(1.001); 
            }
            75% { 
                transform: translateY(-0.5px) scale(1.0005); 
            }
        }

        .header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 1.5rem 0;
            border-radius: 0 0 1rem 1rem;
            position: relative;
            overflow: hidden;
            min-height: 80px;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            background-size: 20px 20px;
            opacity: 0.3;
            animation: headerPattern 20s linear infinite;
        }

        @keyframes headerPattern {
            from { background-position: 0 0; }
            to { background-position: 200px 200px; }
        }

        .welcome-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.1));
            backdrop-filter: blur(20px);
            border-radius: 0.8rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.4), rgba(255, 255, 255, 0.2));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            border: 2px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(247, 250, 252, 0.8));
            backdrop-filter: blur(15px);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
            animation: cardFloat 4s ease-in-out infinite, cardGlow 3s ease-in-out infinite;
            cursor: pointer;
        }

        @keyframes cardFloat {
            0%, 100% { 
                transform: translateY(0px) scale(1); 
                opacity: 1;
            }
            25% { 
                transform: translateY(-2px) scale(1.005); 
                opacity: 0.98;
            }
            50% { 
                transform: translateY(-4px) scale(1.01); 
                opacity: 0.96;
            }
            75% { 
                transform: translateY(-2px) scale(1.005); 
                opacity: 0.98;
            }
        }

        @keyframes cardGlow {
            0%, 100% { 
                box-shadow: 
                    0 4px 20px rgba(0, 0, 0, 0.08),
                    0 0 0 1px rgba(255, 255, 255, 0.4),
                    inset 0 1px 0 rgba(255, 255, 255, 0.6);
            }
            25% { 
                box-shadow: 
                    0 6px 25px rgba(0, 0, 0, 0.1),
                    0 0 0 1px rgba(255, 255, 255, 0.5),
                    inset 0 1px 0 rgba(255, 255, 255, 0.7),
                    0 0 15px rgba(102, 126, 234, 0.2);
            }
            50% { 
                box-shadow: 
                    0 8px 30px rgba(0, 0, 0, 0.12),
                    0 0 0 1px rgba(255, 255, 255, 0.6),
                    inset 0 1px 0 rgba(255, 255, 255, 0.8),
                    0 0 20px rgba(102, 126, 234, 0.25);
            }
            75% { 
                box-shadow: 
                    0 6px 25px rgba(0, 0, 0, 0.1),
                    0 0 0 1px rgba(255, 255, 255, 0.5),
                    inset 0 1px 0 rgba(255, 255, 255, 0.7),
                    0 0 15px rgba(102, 126, 234, 0.2);
            }
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .stat-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 
                0 15px 35px rgba(0, 0, 0, 0.12),
                0 0 0 1px rgba(255, 255, 255, 0.7),
                inset 0 2px 0 rgba(255, 255, 255, 0.8),
                0 0 25px rgba(102, 126, 234, 0.3);
            animation-play-state: paused;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .stat-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.2), transparent);
            border-radius: 25px;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .stat-icon.success {
            background: linear-gradient(135deg, var(--success-color), #00f2fe);
            color: white;
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, var(--warning-color), #38f9d7);
            color: white;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.3rem;
            text-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
        }

        .stat-label {
            color: var(--dark-color);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .content-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(247, 250, 252, 0.8));
            backdrop-filter: blur(15px);
            border-radius: 1.5rem;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            position: relative;
            animation: cardFloat 8s ease-in-out infinite;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .content-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .content-card-header {
            background: linear-gradient(135deg, #ffffff, #f7fafc);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            position: relative;
        }

        .content-card-header h5 {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.25rem;
        }

        .content-card-body {
            padding: 2rem;
        }

        .btn-modern {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modern:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-lg);
            color: white;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern th {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 700;
            color: var(--dark-color);
            border-bottom: 3px solid var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.875rem;
        }

        .table-modern td {
            padding: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            color: var(--dark-color);
            font-weight: 500;
        }

        .table-modern tr:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
            transform: scale(1.005);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .badge-modern {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow);
        }

        .badge-pending {
            background: linear-gradient(135deg, var(--warning-color), #38f9d7);
            color: white;
        }

        .badge-approved {
            background: linear-gradient(135deg, var(--success-color), #00f2fe);
            color: white;
        }

        .badge-rejected {
            background: linear-gradient(135deg, var(--danger-color), #fee140);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--dark-color);
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.5), rgba(241, 245, 249, 0.3));
            border-radius: 1.5rem;
            border: 2px dashed rgba(102, 126, 234, 0.3);
            margin: 2rem 0;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.7;
            color: var(--primary-color);
        }

        .empty-state h4 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .logout-btn {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.05));
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.75rem;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            backdrop-filter: blur(15px);
            font-size: 0.85rem;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.25), rgba(255, 255, 255, 0.15));
            color: white;
            transform: translateY(-1px) scale(1.02);
            box-shadow: var(--shadow);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .main-content {
            flex: 1;
        }

        .footer {
            background: linear-gradient(135deg, rgba(103, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-top: 1px solid rgba(103, 126, 234, 0.2);
            padding: 1.5rem 0 3rem 0;
            margin-top: auto;
            margin-bottom: 0;
            backdrop-filter: blur(10px);
        }

        .footer img {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        @media (max-width: 768px) {
            .main-content .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .welcome-section {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .content-card-header {
                padding: 1rem 1.5rem;
            }
            
            .content-card-body {
                padding: 1.5rem;
            }
            
            .header {
                padding: 1.5rem 0;
                min-height: auto;
            }
            
            .header .row {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .header .col-md-8 {
                margin-bottom: 1rem;
            }
            
            .header .col-md-4 {
                text-align: center !important;
            }
            
            .header h1 {
                font-size: 1.5rem !important;
            }
            
            .header p {
                font-size: 0.8rem !important;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .stat-card {
                padding: 1.5rem;
                touch-action: manipulation;
            }
            
            .btn-modern {
                width: 100%;
                justify-content: center;
                min-height: 48px;
                touch-action: manipulation;
            }
            
            .dashboard-container {
                animation: none;
            }
            
            .stat-card {
                animation: none;
            }
            
            .content-card {
                animation: none;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="text-start">
                            <h1 class="mb-2" style="font-size: 1.8rem; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard User
                            </h1>
                            <p class="mb-0 opacity-90" style="font-size: 0.9rem; font-weight: 500; letter-spacing: 0.3px;">
                                Sistem Stationery ATK - PT. INALUM (Persero)
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="logout.php" class="logout-btn">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="row align-items-center">
                    <div class="col-md-1 text-center">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <h4 style="font-size: 1.1rem; margin-bottom: 0.6rem; font-weight: 700; color: #2d3748;">
                            Selamat datang, <?= htmlspecialchars($userName) ?>!
                        </h4>
                        <div class="d-flex align-items-center mb-1">
                            <span style="font-size: 0.9rem; color: #4a5568; font-weight: 600;">
                                <i class="fas fa-building me-1"></i>Seksi: <?= htmlspecialchars($userSeksi) ?>
                            </span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span style="font-size: 0.85rem; color: #718096;">
                                <i class="fas fa-id-card me-1"></i>Namecode: <?= htmlspecialchars($displayNamecode) ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="user_request.php" class="btn-modern" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; border-radius: 0.6rem;">
                            <i class="fas fa-plus me-1"></i>Request Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <div class="stat-number"><?= $totalRequests ?></div>
                    <div class="stat-label">Total Request</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-number"><?= $pendingRequests ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="stat-number"><?= $approvedRequests ?></div>
                    <div class="stat-label">Approved</div>
                </div>
            </div>

            <!-- Request History -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5 class="mb-0" style="font-size: 1.2rem; font-weight: 700; color: #2d3748;">
                        <i class="fas fa-history me-2"></i>History Request Saya
                    </h5>
                </div>
                <div class="content-card-body">
                    <?php if (empty($userRequests)): ?>
                        <div class="empty-state">
                            <i class="fas fa-box" style="font-size: 3rem; color: #a0aec0;"></i>
                            <h4 style="font-size: 1.2rem; font-weight: 600; color: #4a5568; margin: 1rem 0 0.5rem;">Belum ada request</h4>
                            <p class="text-muted" style="margin-bottom: 1.5rem;">Anda belum membuat request Item apapun.</p>
                            <a href="user_request.php" class="btn-modern">
                                <i class="fas fa-plus" style="font-size: 1rem; font-weight: bold; color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.2);"></i>Buat Request Pertama
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th style="font-weight: 700; color: #2d3748;">ID</th>
                                        <th style="font-weight: 700; color: #2d3748;">Item</th>
                                        <th style="font-weight: 700; color: #2d3748;">Jumlah</th>
                                        <th style="font-weight: 700; color: #2d3748;">Status</th>
                                        <th style="font-weight: 700; color: #2d3748;">Tanggal Request</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($userRequests as $request): ?>
                                    <tr>
                                        <td><?= $request['id'] ?></td>
                                        <td><?= htmlspecialchars($request['barang_name'] ?? 'N/A') ?></td>
                                        <td><?= $request['qty'] ?></td>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            switch($request['status']) {
                                                case 'approved':
                                                    $statusClass = 'approved';
                                                    break;
                                                case 'rejected':
                                                    $statusClass = 'rejected';
                                                    break;
                                                default:
                                                    $statusClass = 'pending';
                                            }
                                            ?>
                                            <span class="badge-modern badge-<?= $statusClass ?>">
                                                <?= ucfirst($request['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($request['tanggal_request'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <img src="Logo-Inalum.png" alt="INALUM Logo" class="me-2" style="height: 30px; width: auto;">
                            <div>
                                <small class="text-muted">Sistem WebStationery</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            <i class="fas fa-building me-1"></i>PT. Indonesia Asahan Aluminium (Persero)
                        </small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Enhanced touch interactions for mobile
        if ('ontouchstart' in window) {
            document.querySelectorAll('.stat-card, .btn-modern').forEach(element => {
                element.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.99)';
                    this.style.transition = 'transform 0.1s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                });
                
                element.addEventListener('touchend', function() {
                    this.style.transform = '';
                    this.style.transition = 'transform 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                });
            });
        }

        // Smooth hover effects
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transition = 'all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            });
        });

        // Prevent animation on reduced motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('*').forEach(element => {
                element.style.animation = 'none';
                element.style.transition = 'none';
            });
        }
    </script>
</body>
</html>
St