<?php require_once 'header.php'; require_once __DIR__.'/../config/db.php';
// simple stats
$tot_barang = $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();
$stok_total = $pdo->query('SELECT IFNULL(SUM(stok),0) FROM barang')->fetchColumn();
$tot_users = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$tot_customer = $pdo->query('SELECT COUNT(*) FROM customer')->fetchColumn();
?>
<div class='row mb-4 fade-in' style='margin-top: -10px;'>
  <div class='col-12'>
    <div class='d-flex justify-content-between align-items-center mb-3'>
      <div>
        <h2 class='mb-1' style='background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 700; font-size: 2rem;'>Dashboard</h2>
        <p class='text-muted mb-0' style='font-size: 0.95rem;'>Selamat datang di sistem stationery</p>
      </div>
      <div class='text-end'>
        <small class='text-muted' style='font-size: 0.85rem;'>Terakhir diupdate: <?=date('d M Y, H:i')?></small>
      </div>
    </div>
  </div>
</div>

<!-- Statistik Cards -->
<div class='row mb-5 fade-in'>
  <div class='col-lg-3 col-md-6 mb-4'>
    <div class='card h-100 stats-card' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; position: relative; overflow: hidden;'>
      <div class='card-body p-4'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-2 opacity-75'>Total Barang</h6>
            <h2 class='mb-0 fw-bold counter' data-target='<?=htmlspecialchars($tot_barang)?>'><?=htmlspecialchars($tot_barang)?></h2>
            <small class='opacity-75'>Jenis barang</small>
          </div>
          <div class='d-flex align-items-center'>
            <i class='fas fa-cubes fa-3x opacity-75 stats-icon'></i>
          </div>
        </div>
        <div class='mt-3'>
          <small class='opacity-75'>📈 +12% dari bulan lalu</small>
        </div>
      </div>
      <div class='stats-decoration'></div>
    </div>
  </div>
  
  <div class='col-lg-3 col-md-6 mb-4'>
    <div class='card h-100 stats-card' style='background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; position: relative; overflow: hidden;'>
      <div class='card-body p-4'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-2 opacity-75'>Total Stok</h6>
            <h2 class='mb-0 fw-bold counter' data-target='<?=htmlspecialchars($stok_total)?>'><?=htmlspecialchars($stok_total)?></h2>
            <small class='opacity-75'>Unit tersedia</small>
          </div>
          <div class='d-flex align-items-center'>
            <i class='fas fa-chart-line fa-3x opacity-75 stats-icon'></i>
          </div>
        </div>
        <div class='mt-3'>
          <small class='opacity-75'>📊 Stok optimal</small>
        </div>
      </div>
      <div class='stats-decoration'></div>
    </div>
  </div>
  
  <div class='col-lg-3 col-md-6 mb-4'>
    <div class='card h-100 stats-card' style='background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none; position: relative; overflow: hidden;'>
      <div class='card-body p-4'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-2 opacity-75'>Total Users</h6>
            <h2 class='mb-0 fw-bold counter' data-target='<?=htmlspecialchars($tot_users)?>'><?=htmlspecialchars($tot_users)?></h2>
            <small class='opacity-75'>Pengguna aktif</small>
          </div>
          <div class='d-flex align-items-center'>
            <i class='fas fa-user-check fa-3x opacity-75 stats-icon'></i>
          </div>
        </div>
        <div class='mt-3'>
          <small class='opacity-75'>👥 Tim yang terdaftar</small>
        </div>
      </div>
      <div class='stats-decoration'></div>
    </div>
  </div>
  
  <div class='col-lg-3 col-md-6 mb-4'>
    <div class='card h-100 stats-card' style='background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none; position: relative; overflow: hidden;'>
      <div class='card-body p-4'>
        <div class='d-flex justify-content-between align-items-center'>
          <div>
            <h6 class='card-title mb-2 opacity-75'>Total Customer</h6>
            <h2 class='mb-0 fw-bold counter' data-target='<?=htmlspecialchars($tot_customer)?>'><?=htmlspecialchars($tot_customer)?></h2>
            <small class='opacity-75'>Pelanggan</small>
          </div>
          <div class='d-flex align-items-center'>
            <i class='fas fa-handshake fa-3x opacity-75 stats-icon'></i>
          </div>
        </div>
        <div class='mt-3'>
          <small class='opacity-75'>🤝 Relasi bisnis</small>
        </div>
      </div>
      <div class='stats-decoration'></div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class='row mb-5 fade-in'>
  <div class='col-12'>
    <h3 class='mb-4' style='color: var(--dark-color); font-weight: 600;'>Menu Utama</h3>
  </div>
</div>

<div class='row fade-in'>
  <div class='col-lg-4 col-md-6 mb-4'>
    <div class='card modern-menu-card' style='cursor: pointer; position: relative; overflow: hidden; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 18px;' onclick='window.location.href="approve_requests.php"'>
      <div class='card-body p-4 text-white'>
        <div class='d-flex justify-content-between align-items-start mb-3'>
          <div>
            <h5 class='card-title mb-1 fw-bold' style='font-size: 1.2rem;'>Approve Requests</h5>
            <p class='mb-0 opacity-75' style='font-size: 0.9rem;'>Persetujuan Request</p>
          </div>
          <div class='menu-icon-modern'>
            <i class='fas fa-check-circle fa-xl'></i>
          </div>
        </div>
        <p class='card-text mb-3 opacity-90' style='font-size: 0.85rem; line-height: 1.4;'>Approve atau reject request barang dari user/karyawan</p>
        <div class='d-flex justify-content-between align-items-center'>
          <div class='status-info'>
            <small class='text-white opacity-75' style='font-size: 0.7rem;'>⚡ Approve/Reject Request</small>
          </div>
          <div class='arrow-container' style='width: 32px; height: 32px;'>
            <i class='fas fa-arrow-right' style='font-size: 0.9rem;'></i>
          </div>
        </div>
      </div>
      <div class='menu-decoration-modern'></div>
    </div>
  </div>
  
  <div class='col-lg-4 col-md-6 mb-4'>
    <div class='card modern-menu-card' style='cursor: pointer; position: relative; overflow: hidden; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none; border-radius: 18px;' onclick='window.location.href="recip.php"'>
      <div class='card-body p-4 text-white'>
        <div class='d-flex justify-content-between align-items-start mb-3'>
          <div>
            <h5 class='card-title mb-1 fw-bold' style='font-size: 1.2rem;'>Receipt</h5>
            <p class='mb-0 opacity-75' style='font-size: 0.9rem;'>Penerimaan Supplier</p>
          </div>
          <div class='menu-icon-modern'>
            <i class='fas fa-file-invoice-dollar fa-xl'></i>
          </div>
        </div>
        <p class='card-text mb-3 opacity-90' style='font-size: 0.85rem; line-height: 1.4;'>Kelola penerimaan item dari supplier secara terintegrasi</p>
        <div class='d-flex justify-content-between align-items-center'>
          <div class='status-info'>
            <small class='text-white opacity-75' style='font-size: 0.7rem;'>💰 8 Invoice Terbaru</small>
          </div>
          <div class='arrow-container' style='width: 32px; height: 32px;'>
            <i class='fas fa-arrow-right' style='font-size: 0.9rem;'></i>
          </div>
        </div>
      </div>
      <div class='menu-decoration-modern'></div>
    </div>
  </div>
  
  <div class='col-lg-4 col-md-6 mb-4'>
    <div class='card modern-menu-card' style='cursor: pointer; position: relative; overflow: hidden; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border: none; border-radius: 18px;' onclick='window.location.href="penerimaan.php"'>
      <div class='card-body p-4 text-white'>
        <div class='d-flex justify-content-between align-items-start mb-3'>
          <div>
            <h5 class='card-title mb-1 fw-bold' style='font-size: 1.2rem;'>Penerimaan</h5>
            <p class='mb-0 opacity-75' style='font-size: 0.9rem;'>Barang Masuk</p>
          </div>
          <div class='menu-icon-modern'>
            <i class='fas fa-dolly fa-xl'></i>
          </div>
        </div>
        <p class='card-text mb-3 opacity-90' style='font-size: 0.85rem; line-height: 1.4;'>Kelola item masuk ke gudang dengan sistem yang terorganisir</p>
        <div class='d-flex justify-content-between align-items-center'>
          <div class='status-info'>
            <small class='text-white opacity-75' style='font-size: 0.7rem;'>📦 15 Item Masuk</small>
          </div>
          <div class='arrow-container' style='width: 32px; height: 32px;'>
            <i class='fas fa-arrow-right' style='font-size: 0.9rem;'></i>
          </div>
        </div>
      </div>
      <div class='menu-decoration-modern'></div>
    </div>
  </div>
  
  <div class='col-lg-4 col-md-6 mb-4'>
    <div class='card modern-menu-card' style='cursor: pointer; position: relative; overflow: hidden; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border: none; border-radius: 18px;' onclick='window.location.href="pengeluaran.php"'>
      <div class='card-body p-4 text-white'>
        <div class='d-flex justify-content-between align-items-start mb-3'>
          <div>
            <h5 class='card-title mb-1 fw-bold' style='font-size: 1.2rem;'>Purchasing Item</h5>
            <p class='mb-0 opacity-75' style='font-size: 0.9rem;'>Item Keluar</p>
          </div>
          <div class='menu-icon-modern'>
            <i class='fas fa-shipping-fast fa-xl'></i>
          </div>
        </div>
        <p class='card-text mb-3 opacity-90' style='font-size: 0.85rem; line-height: 1.4;'>Kelola pengeluaran item dari gudang dengan tracking yang akurat</p>
        <div class='d-flex justify-content-between align-items-center'>
          <div class='status-info'>
            <small class='text-white opacity-75' style='font-size: 0.7rem;'>🚚 5 Pengiriman Aktif</small>
          </div>
          <div class='arrow-container' style='width: 32px; height: 32px;'>
            <i class='fas fa-arrow-right' style='font-size: 0.9rem;'></i>
          </div>
        </div>
      </div>
      <div class='menu-decoration-modern'></div>
    </div>
  </div>
  
  <div class='col-lg-4 col-md-6 mb-4'>
    <div class='card modern-menu-card' style='cursor: pointer; position: relative; overflow: hidden; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); border: none; border-radius: 18px;' onclick='window.location.href="stok.php"'>
      <div class='card-body p-4 text-white'>
        <div class='d-flex justify-content-between align-items-start mb-3'>
          <div>
            <h5 class='card-title mb-1 fw-bold' style='font-size: 1.2rem;'>Data List Item</h5>
            <p class='mb-0 opacity-75' style='font-size: 0.9rem;'>Monitoring</p>
          </div>
          <div class='menu-icon-modern'>
            <i class='fas fa-warehouse fa-xl'></i>
          </div>
        </div>
        <p class='card-text mb-3 opacity-90' style='font-size: 0.85rem; line-height: 1.4;'>Lihat dan kelola stok item dengan real-time monitoring</p>
        <div class='d-flex justify-content-between align-items-center'>
          <div class='status-info'>
            <small class='text-white opacity-75' style='font-size: 0.7rem;'>📊 1,250 Item Tersedia</small>
          </div>
          <div class='arrow-container' style='width: 32px; height: 32px;'>
            <i class='fas fa-arrow-right' style='font-size: 0.9rem;'></i>
          </div>
        </div>
      </div>
      <div class='menu-decoration-modern'></div>
    </div>
  </div>
  
  <div class='col-lg-4 col-md-6 mb-4'>
    <div class='card modern-menu-card' style='cursor: pointer; position: relative; overflow: hidden; background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%); border: none; border-radius: 18px;' onclick='window.location.href="customer.php"'>
      <div class='card-body p-4 text-white'>
        <div class='d-flex justify-content-between align-items-start mb-3'>
          <div>
            <h5 class='card-title mb-1 fw-bold' style='font-size: 1.2rem;'>Data Purchasing Item</h5>
            <p class='mb-0 opacity-75' style='font-size: 0.9rem;'>Data Master</p>
          </div>
          <div class='menu-icon-modern'>
            <i class='fas fa-sliders-h fa-xl'></i>
          </div>
        </div>
        <p class='card-text mb-3 opacity-90' style='font-size: 0.85rem; line-height: 1.4;'>Kelola data vendor dan supplier dengan konfigurasi yang fleksibel</p>
        <div class='d-flex justify-content-between align-items-center'>
          <div class='status-info'>
            <small class='text-white opacity-75' style='font-size: 0.7rem;'>⚙️ <?=htmlspecialchars($tot_customer)?> Vendor Aktif</small>
          </div>
          <div class='arrow-container' style='width: 32px; height: 32px;'>
            <i class='fas fa-arrow-right' style='font-size: 0.9rem;'></i>
          </div>
        </div>
      </div>
      <div class='menu-decoration-modern'></div>
    </div>
  </div>
</div>

<style>
/* Enhanced Dashboard Styles */
.fade-in {
  animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Stats Cards */
.stats-card {
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  border-radius: 15px;
  position: relative;
  overflow: hidden;
}

.stats-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.stats-card .stats-icon {
  transition: all 0.3s ease;
}

.stats-card:hover .stats-icon {
  transform: scale(1.1) rotate(5deg);
}

.stats-decoration {
  position: absolute;
  top: -50px;
  right: -50px;
  width: 100px;
  height: 100px;
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
  transition: all 0.3s ease;
}

.stats-card:hover .stats-decoration {
  transform: scale(1.2);
  background: rgba(255,255,255,0.2);
}

/* Counter Animation */
.counter {
  transition: all 0.3s ease;
}

/* Modern Menu Cards */
.modern-menu-card {
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0,0,0,0.1);
}

.modern-menu-card:hover {
  transform: translateY(-12px) scale(1.02);
  box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}

.modern-menu-card:hover .menu-icon-modern {
  transform: scale(1.15) rotate(5deg);
}

.modern-menu-card:hover .arrow-container {
  transform: translateX(8px);
}

.modern-menu-card:hover .menu-decoration-modern {
  transform: translateX(100%);
}

.menu-icon-modern {
  transition: all 0.3s ease;
  opacity: 0.9;
}

.modern-menu-card:hover .menu-icon-modern {
  opacity: 1;
}

.arrow-container {
  transition: all 0.3s ease;
  background: rgba(255,255,255,0.2);
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(10px);
}

.modern-menu-card:hover .arrow-container {
  background: rgba(255,255,255,0.3);
  transform: translateX(8px);
}

.menu-decoration-modern {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.15) 50%, transparent 70%);
  transform: translateX(-100%);
  transition: all 0.6s ease;
}

/* Enhanced Badge */
.badge {
  font-weight: 500;
  letter-spacing: 0.5px;
  transition: all 0.3s ease;
}

.modern-menu-card:hover .badge {
  transform: scale(1.05);
  background: rgba(255,255,255,0.3) !important;
}

/* Responsive Design */
@media (max-width: 768px) {
  .stats-card:hover,
  .modern-menu-card:hover {
    transform: none;
  }
  
  .stats-card:hover .stats-icon,
  .modern-menu-card:hover .menu-icon-modern {
    transform: none;
  }
  
  .modern-menu-card:hover .arrow-container {
    transform: none;
  }
}

@media (max-width: 576px) {
  .stats-card,
  .modern-menu-card {
    margin-bottom: 0.75rem;
  }
  
  .card-body {
    padding: 1rem !important;
  }
  
  .menu-icon-modern {
    font-size: 1.2rem !important;
  }
  
  .arrow-container {
    width: 24px !important;
    height: 24px !important;
  }
  
  .modern-menu-card h5 {
    font-size: 1rem !important;
  }
  
  .modern-menu-card p {
    font-size: 0.75rem !important;
  }
  
  .badge {
    font-size: 0.65rem !important;
    padding: 0.25rem 0.5rem !important;
  }
}

/* Loading Animation */
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}

.loading {
  animation: pulse 2s infinite;
}

/* Enhanced Shadows */
.card {
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}

.card:hover {
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

/* Badge Animations */
.badge {
  transition: all 0.3s ease;
}

.menu-card:hover .badge {
  transform: scale(1.1);
}
</style>

<script>
// Counter Animation
function animateCounter(element, target, duration = 2000) {
  let start = 0;
  const increment = target / (duration / 16);
  
  const timer = setInterval(() => {
    start += increment;
    if (start >= target) {
      element.textContent = target;
      clearInterval(timer);
    } else {
      element.textContent = Math.floor(start);
    }
  }, 16);
}

// Initialize animations when page loads
document.addEventListener('DOMContentLoaded', function() {
  // Animate counters
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute('data-target'));
    animateCounter(counter, target);
  });
  
  // Add loading animation to cards
  const cards = document.querySelectorAll('.stats-card, .modern-menu-card');
  cards.forEach((card, index) => {
    card.style.animationDelay = `${index * 0.1}s`;
  });
  
  // Enhanced hover effects for modern menu cards
  const modernMenuCards = document.querySelectorAll('.modern-menu-card');
  modernMenuCards.forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-12px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1)';
    });
  });
  
  // Add ripple effect to modern menu cards
  modernMenuCards.forEach(card => {
    card.addEventListener('click', function(e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;
      
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      ripple.classList.add('ripple');
      
      this.appendChild(ripple);
      
      setTimeout(() => {
        ripple.remove();
      }, 600);
    });
  });
});

// Add ripple effect CSS
const style = document.createElement('style');
style.textContent = `
  .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple-animation 0.6s linear;
    pointer-events: none;
  }
  
  @keyframes ripple-animation {
    to {
      transform: scale(4);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);

// Auto-update waktu setiap menit
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    }) + ', ' + now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    });
    
    // Cari elemen waktu yang spesifik
    const timeElements = document.querySelectorAll('.text-muted');
    timeElements.forEach(element => {
        if (element.textContent.includes('Terakhir diupdate:')) {
            element.textContent = 'Terakhir diupdate: ' + timeString;
        }
    });
}

// Update waktu setiap menit (60000ms = 1 menit)
setInterval(updateTime, 60000);

// Update waktu saat halaman dimuat
updateTime();
</script>

<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' integrity='sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==' crossorigin='anonymous'>
<?php require_once 'footer.php'; ?>
