<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="index.php">
                <span class="logo-icon">♻</span>
                SmartWaste Eco
            </a>
        </div>
        
        <div class="nav-links">
            <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">
                <i class="fas fa-info-circle"></i> About
            </a>
            <a href="services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">
                <i class="fas fa-recycle"></i> Services
            </a>
            <a href="contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Contact
            </a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="logout.php" class="btn-outline" onclick="return confirmLogout();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="btn-outline <?php echo $current_page == 'login.php' ? 'active' : ''; ?>">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="btn-primary <?php echo $current_page == 'register.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
        
        <div class="mobile-menu-btn" id="mobileMenuBtn">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-content">
        <div class="mobile-menu-header">
            <div class="logo">
                <a href="index.php">SmartWaste Eco</a>
            </div>
            <div class="mobile-menu-close" id="mobileMenuClose">&times;</div>
        </div>
        <div class="mobile-menu-links">
            <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">
                <i class="fas fa-info-circle"></i> About
            </a>
            <a href="services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">
                <i class="fas fa-recycle"></i> Services
            </a>
            <a href="contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Contact
            </a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="logout.php" class="btn-outline" onclick="return confirmLogout();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="btn-outline <?php echo $current_page == 'login.php' ? 'active' : ''; ?>">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="btn-primary <?php echo $current_page == 'register.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* ============================================
   NAVBAR STYLES
   ============================================ */
.navbar {
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(209, 203, 224, 0.3);
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 32px;
    max-width: 1400px;
    margin: 0 auto;
}

.logo a {
    font-size: 1.6rem;
    font-weight: 800;
    background: linear-gradient(135deg, #6B3FA0, #7EC8E0);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-decoration: none;
    font-family: 'Playfair Display', serif;
    display: flex;
    align-items: center;
    gap: 8px;
}

.logo-icon {
    font-size: 1.8rem;
    background: none;
    -webkit-background-clip: unset;
    background-clip: unset;
    color: #6B3FA0;
}

.nav-links {
    display: flex;
    gap: 28px;
    align-items: center;
}

.nav-links a {
    text-decoration: none;
    font-weight: 500;
    color: #2D2A3A;
    transition: all 0.3s ease;
    font-family: 'Lora', serif;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-links a i {
    font-size: 1rem;
}

.nav-links a:hover {
    color: #7EC8E0;
    transform: translateY(-2px);
}

.nav-links a.active {
    color: #6B3FA0;
    font-weight: 600;
    position: relative;
}

.nav-links a.active::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 2px;
    background: linear-gradient(90deg, #6B3FA0, #7EC8E0);
    border-radius: 2px;
}

.btn-outline {
    border: 2px solid #6B3FA0;
    padding: 8px 20px;
    border-radius: 40px;
    background: transparent;
    color: #6B3FA0;
    transition: all 0.3s ease;
}

.btn-outline:hover {
    background: #6B3FA0;
    color: #FFFFFF !important;
    transform: translateY(-2px);
}

.btn-primary {
    background: linear-gradient(135deg, #6B3FA0, #4A2A6E);
    padding: 8px 24px;
    border-radius: 40px;
    color: #FFFFFF !important;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(107, 63, 160, 0.3);
    color: #FFFFFF !important;
}

/* Mobile Menu Button */
.mobile-menu-btn {
    display: none;
    flex-direction: column;
    cursor: pointer;
    gap: 5px;
    padding: 10px;
}

.mobile-menu-btn span {
    width: 28px;
    height: 3px;
    background: #6B3FA0;
    border-radius: 3px;
    transition: all 0.3s ease;
}

/* Mobile Menu Overlay */
.mobile-menu {
    position: fixed;
    top: 0;
    right: -100%;
    width: 100%;
    max-width: 400px;
    height: 100%;
    background: #FFFFFF;
    box-shadow: -5px 0 30px rgba(0, 0, 0, 0.1);
    z-index: 2000;
    transition: right 0.3s ease;
    overflow-y: auto;
}

.mobile-menu.active {
    right: 0;
}

.mobile-menu-content {
    padding: 30px 25px;
}

.mobile-menu-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 2px solid #F0EDF5;
}

.mobile-menu-close {
    font-size: 2rem;
    cursor: pointer;
    color: #6B3FA0;
    transition: transform 0.3s ease;
}

.mobile-menu-close:hover {
    transform: rotate(90deg);
}

.mobile-menu-links {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.mobile-menu-links a {
    text-decoration: none;
    font-size: 1.1rem;
    font-weight: 500;
    color: #2D2A3A;
    padding: 12px 0;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #F0EDF5;
}

.mobile-menu-links a i {
    width: 25px;
    font-size: 1.2rem;
}

.mobile-menu-links a:hover {
    color: #7EC8E0;
    padding-left: 10px;
}

.mobile-menu-links a.active {
    color: #6B3FA0;
    font-weight: 600;
}

.mobile-menu-links .btn-outline,
.mobile-menu-links .btn-primary {
    display: inline-block;
    text-align: center;
    margin-top: 10px;
}

/* Overlay Background */
.menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1999;
    display: none;
}

.menu-overlay.active {
    display: block;
}

/* Responsive Design */
@media (max-width: 968px) {
    .nav-links {
        gap: 20px;
    }
    
    .nav-links a span {
        display: none;
    }
    
    .nav-links a i {
        font-size: 1.2rem;
    }
}

@media (max-width: 768px) {
    .nav-links {
        display: none;
    }
    
    .mobile-menu-btn {
        display: flex;
    }
    
    .nav-container {
        padding: 12px 20px;
    }
    
    .logo a {
        font-size: 1.3rem;
    }
    
    .logo-icon {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .mobile-menu {
        max-width: 100%;
    }
}

/* Animation for active page indicator */
@keyframes slideIn {
    from {
        width: 0;
        opacity: 0;
    }
    to {
        width: 30px;
        opacity: 1;
    }
}

.nav-links a.active::after {
    animation: slideIn 0.3s ease forwards;
}
</style>

<script>
// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileMenuClose = document.getElementById('mobileMenuClose');
    
    // Create overlay if not exists
    let overlay = document.querySelector('.menu-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'menu-overlay';
        document.body.appendChild(overlay);
    }
    
    function openMenu() {
        mobileMenu.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenu() {
        mobileMenu.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', openMenu);
    }
    
    if (mobileMenuClose) {
        mobileMenuClose.addEventListener('click', closeMenu);
    }
    
    if (overlay) {
        overlay.addEventListener('click', closeMenu);
    }
    
    // Close menu when clicking on a link
    const mobileLinks = document.querySelectorAll('.mobile-menu-links a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });
    
    // Handle window resize - close mobile menu if window becomes larger
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && mobileMenu.classList.contains('active')) {
            closeMenu();
        }
    });
    
    // Add scroll effect to navbar
    const navbar = document.querySelector('.navbar');
    let lastScroll = 0;
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
            navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        } else {
            navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.08)';
        }
        
        lastScroll = currentScroll;
    });
    
    // Highlight current page in mobile menu
    const currentPath = window.location.pathname.split('/').pop();
    const mobileLinksAll = document.querySelectorAll('.mobile-menu-links a');
    mobileLinksAll.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPath || (currentPath === '' && href === 'index.php')) {
            link.classList.add('active');
        }
    });
});

// Confirm logout function
function confirmLogout() {
    return confirm('Are you sure you want to logout from your account?');
}
</script>