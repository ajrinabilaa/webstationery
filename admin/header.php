<?php 
// Include role checking
require_once 'role_check.php';
?>
<!doctype html>
<html>
<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>Admin - WebStationery</title>
  <meta name='description' content='Sistem Manajemen Stok Alat Tulis INALUM'>
  <meta name='keywords' content='manajemen stok, alat tulis, inalum, inventory'>
  <link rel='icon' type='image/png' href='../Logo-Inalum.png'>
  <link rel='shortcut icon' type='image/png' href='../Logo-Inalum.png'>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN' crossorigin='anonymous'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' integrity='sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==' crossorigin='anonymous'>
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
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      margin: 0;
      padding: 0;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 280px;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      z-index: 1000;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: var(--shadow-lg);
      backdrop-filter: blur(10px);
      padding-bottom: 40px;
      display: flex;
      flex-direction: column;
    }

    .sidebar.collapsed {
      width: 80px;
    }
    
    .sidebar.collapsed .sidebar-menu span {
      opacity: 0;
      transform: translateX(-20px);
      transition: all 0.3s ease;
    }
    
    .sidebar.collapsed .sidebar-menu i {
      margin-right: 0;
      transform: scale(1.1);
    }
    
    .sidebar.collapsed .sidebar-brand {
      justify-content: center;
    }
    
    .sidebar.collapsed .sidebar-brand img {
      margin-right: 0;
    }

    .sidebar-header {
      padding: 20px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      background: rgba(255,255,255,0.05);
    }

    .sidebar-brand {
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .sidebar-brand img {
      height: 35px;
      width: auto;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      transition: all 0.3s ease;
      object-fit: contain;
    }

    .sidebar-brand:hover img {
      transform: scale(1.05);
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }

    .sidebar-menu {
      list-style: none;
      padding: 10px 0 100px 0;
      margin: 0;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
    }

    .sidebar-menu li {
      margin: 0;
    }
    
    .sidebar-menu li:last-child {
      margin-bottom: 50px;
    }

    .sidebar-menu a {
      display: flex;
      align-items: center;
      padding: 15px 25px;
      color: rgba(255,255,255,0.85);
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-left: 4px solid transparent;
      position: relative;
      overflow: hidden;
    }

    .sidebar-menu a::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 0;
      height: 100%;
      background: linear-gradient(90deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
      transition: width 0.3s ease;
    }

    .sidebar-menu a:hover::before {
      width: 100%;
    }

    .sidebar-menu a:hover {
      background: rgba(255,255,255,0.08);
      color: white;
      border-left-color: var(--accent-color);
      transform: translateX(5px);
    }

    .sidebar-menu a.active {
      background: rgba(255,255,255,0.15);
      color: white;
      border-left-color: var(--accent-color);
      box-shadow: inset 0 0 20px rgba(255,255,255,0.1);
    }

    .sidebar-menu a.active::after {
      content: '';
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      width: 4px;
      height: 20px;
      background: var(--accent-color);
      border-radius: 2px;
    }

    .sidebar-menu i {
      width: 24px;
      margin-right: 15px;
      text-align: center;
      font-size: 1.1rem;
      transition: all 0.3s ease;
    }

    .sidebar-menu span {
      transition: all 0.3s ease;
      white-space: nowrap;
    }

    .menu-title {
      padding: 10px 25px 5px 25px;
      margin: 0;
    }

    .menu-title span {
      color: rgba(255,255,255,0.6);
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      display: block;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      padding-bottom: 8px;
    }

    .sidebar-menu a:hover i {
      transform: scale(1.1);
    }

    .main-content {
      margin-left: 280px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      min-height: 100vh;
    }

    .main-content.expanded {
      margin-left: 80px;
    }

    .topbar {
      background: rgba(255,255,255,0.98);
      padding: 15px 30px;
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(102, 126, 234, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .sidebar-toggle {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border: 2px solid rgba(255, 255, 255, 0.2);
      color: white;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(10px);
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .sidebar-toggle::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .sidebar-toggle:hover::before {
      left: 100%;
    }

    .sidebar-toggle:hover {
      background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
      border-color: rgba(255, 255, 255, 0.3);
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .sidebar-toggle:active {
      transform: translateY(0);
      box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }

    /* User Info Styling */
    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-email {
      color: var(--primary-color);
      font-weight: 600;
      font-size: 0.95rem;
      background: rgba(102, 126, 234, 0.1);
      padding: 8px 15px;
      border-radius: 20px;
      border: 1px solid rgba(102, 126, 234, 0.2);
    }

    .logout-btn {
      color: #dc3545;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      background: rgba(220, 53, 69, 0.1);
      padding: 8px 15px;
      border-radius: 20px;
      border: 1px solid rgba(220, 53, 69, 0.2);
      transition: all 0.3s ease;
    }

    .logout-btn:hover {
      background: rgba(220, 53, 69, 0.2);
      color: #dc3545;
      transform: translateY(-1px);
    }

    /* Responsive Navbar */
    @media (max-width: 768px) {
      .topbar {
        padding: 12px 20px;
      }
      
      .user-info {
        gap: 10px;
      }
      
      .user-email {
        font-size: 0.85rem;
        padding: 6px 12px;
      }
      
      .logout-btn {
        font-size: 0.8rem;
        padding: 6px 12px;
      }
    }

    @media (max-width: 576px) {
      .topbar {
        padding: 10px 15px;
      }
      
      .user-info {
        gap: 8px;
      }
      
      .user-email {
        font-size: 0.8rem;
        padding: 5px 10px;
      }
      
      .logout-btn {
        font-size: 0.75rem;
        padding: 5px 10px;
      }
      
      .logout-btn i {
        display: none;
      }
    }
    
    .sidebar-toggle i {
      transition: all 0.3s ease;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .user-info span {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 600;
      font-size: 0.95rem;
    }

    .content-area {
      padding: 40px;
      background: transparent;
    }

    /* Card Styles */
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--shadow);
      transition: all 0.3s ease;
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }

    .card-header {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
      border-bottom: 1px solid rgba(0,0,0,0.05);
      border-radius: 20px 20px 0 0 !important;
      padding: 25px;
    }

    .card-body {
      padding: 30px;
    }

    /* Button Styles */
    .btn {
      border-radius: 12px;
      font-weight: 600;
      padding: 12px 24px;
      transition: all 0.3s ease;
      border: none;
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .btn:hover::before {
      left: 100%;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* Table Styles */
    .table {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .table thead th {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border: none;
      padding: 20px 15px;
      font-weight: 600;
    }

    .table tbody tr {
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background: rgba(102, 126, 234, 0.05);
      transform: scale(1.01);
    }

    /* Form Styles */
    .form-control, .form-select {
      border-radius: 12px;
      border: 2px solid rgba(0,0,0,0.1);
      padding: 15px 20px;
      transition: all 0.3s ease;
      background: rgba(255,255,255,0.9);
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
      transform: translateY(-2px);
    }

    /* Badge Styles */
    .badge {
      border-radius: 20px;
      padding: 8px 16px;
      font-weight: 600;
    }

    /* Alert Styles */
    .alert {
      border-radius: 15px;
      border: none;
      box-shadow: var(--shadow);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        width: 280px;
        z-index: 1050;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
      }
      
      .sidebar.show,
      .sidebar:not(.mobile-hidden) {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
        width: 100%;
      }
      
      .content-area {
        padding: 20px;
      }
      
      .topbar {
        padding: 15px 20px;
        position: sticky;
        top: 0;
        z-index: 1040;
        background: rgba(255,255,255,0.98);
        backdrop-filter: blur(15px);
      }
      
      .sidebar-toggle {
        display: block;
        position: relative;
        z-index: 1060;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.2);
        padding: 12px 16px;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        border-radius: 10px;
      }
      
      .sidebar-toggle:hover {
        background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        transform: none;
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
      }
    }
    
    @media (max-width: 576px) {
      .sidebar {
        width: 100%;
        max-width: 280px;
      }
      
      .content-area {
        padding: 15px;
      }
      
      .card-body {
        padding: 20px;
      }
      
      .topbar {
        padding: 12px 15px;
        background: rgba(255,255,255,0.99);
      }
      
      .sidebar-toggle {
        padding: 10px 12px;
        font-size: 1rem;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: 2px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
      }
      
      .user-info {
        gap: 10px;
      }
      
      .user-info span {
        font-size: 0.85rem;
      }
    }


    /* Loading Animation */
    .loading {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid rgba(255,255,255,.3);
      border-radius: 50%;
      border-top-color: #fff;
      animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* Fade In Animation */
    .fade-in {
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class='sidebar' id='sidebar'>
  <div class='sidebar-header'>
    <a href='dashboard.php' class='sidebar-brand'>
      <img src='../Logo-Inalum.png' alt='Logo INALUM' style='height: 30px; width: auto; object-fit: contain; filter: brightness(0) invert(1);'>
    </a>
  </div>
  <ul class='sidebar-menu'>
    <li class='menu-title'>
      <span>Menu</span>
    </li>
    <li><a href='dashboard.php' class='<?=basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''?>'>
      <i class='fas fa-tachometer-alt'></i>
      <span>Dashboard</span>
    </a></li>
    <li><a href='request.php' class='<?=basename($_SERVER['PHP_SELF']) == 'request.php' ? 'active' : ''?>'>
      <i class='fas fa-clipboard-list'></i>
      <span>Request Item</span>
    </a></li>
    <li><a href='recip.php' class='<?=basename($_SERVER['PHP_SELF']) == 'recip.php' ? 'active' : ''?>'>
      <i class='fas fa-receipt'></i>
      <span>Receipt</span>
    </a></li>
    <li><a href='penerimaan.php' class='<?=basename($_SERVER['PHP_SELF']) == 'penerimaan.php' ? 'active' : ''?>'>
      <i class='fas fa-truck'></i>
      <span>Penerimaan Barang</span>
    </a></li>
    <li><a href='pengeluaran.php' class='<?=basename($_SERVER['PHP_SELF']) == 'pengeluaran.php' ? 'active' : ''?>'>
      <i class='fas fa-shopping-bag'></i>
      <span>Purchasing Item</span>
    </a></li>
    <li><a href='stok.php' class='<?=basename($_SERVER['PHP_SELF']) == 'stok.php' ? 'active' : ''?>'>
      <i class='fas fa-list-alt'></i>
      <span>Data List Item</span>
    </a></li>
    <li><a href='pembelian.php' class='<?=basename($_SERVER['PHP_SELF']) == 'pembelian.php' ? 'active' : ''?>'>
      <i class='fas fa-shopping-cart'></i>
      <span>Data Pembelian Barang</span>
    </a></li>
    <li><a href='customer.php' class='<?=basename($_SERVER['PHP_SELF']) == 'customer.php' ? 'active' : ''?>'>
      <i class='fas fa-sliders-h'></i>
      <span>Data Purchasing Item</span>
    </a></li>
    <li><a href='user.php' class='<?=basename($_SERVER['PHP_SELF']) == 'user.php' ? 'active' : ''?>'>
      <i class='fas fa-user-cog'></i>
      <span>User</span>
    </a></li>
  </ul>
  <div style='height: 20px;'></div>
</div>

<div class='main-content' id='mainContent'>
  <div class='topbar'>
    <div>
      <button class='sidebar-toggle' onclick='toggleSidebar()'>
        <i class='fas fa-bars'></i>
      </button>
      </div>
    <div class='user-info'>
      <?php 
        $fullEmail = isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : '';
        $sessionName = isset($_SESSION['user']['name']) ? $_SESSION['user']['name'] : '';
        
        // Hapus prefix nik_ dari email untuk display
        $displayEmail = $fullEmail;
        if (strpos($fullEmail, 'nik_') === 0) {
          $displayEmail = str_replace('nik_', '', $fullEmail);
        }
        
        $displayName = $sessionName !== '' ? $sessionName : ($displayEmail !== '' ? explode('@', $displayEmail)[0] : 'User');
      ?>
      <span class='user-email' title='<?=htmlspecialchars($fullEmail)?>'><?=htmlspecialchars($displayName)?></span>
      <a href='logout.php' class='logout-btn'>
        <i class='fas fa-sign-out-alt'></i> Logout
      </a>
    </div>
  </div>
  <div class='content-area'>
    <script>
      // Bersihkan sisa modal/backdrop jika ada (mencegah layar gelap)
      document.addEventListener('DOMContentLoaded', function() {
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('padding-right');
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(function(el){ el.remove(); });
      });
    </script>
