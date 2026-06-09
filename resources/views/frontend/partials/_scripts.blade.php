<script>
    // Global Elements
    const overlay = document.getElementById('overlay');
    const mobileMenu = document.getElementById('mobileMenu');
    const accountSidebar = document.getElementById('accountSidebar');
    const cartSidebar = document.getElementById('cartSidebar');
    const searchModal = document.getElementById('searchModal');
    const searchInput = document.getElementById('searchInput');

    // Utility: Close All Overlays
    function closeAllOverlays() {
        if (mobileMenu) mobileMenu.classList.remove('active');
        if (accountSidebar) accountSidebar.classList.remove('active');
        if (typeof closeCart === 'function') closeCart();
        if (typeof closeSearch === 'function') closeSearch();
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Overlay Click
    if (overlay) {
        overlay.addEventListener('click', closeAllOverlays);
    }

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const closeMobileMenu = document.getElementById('closeMobileMenu');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', () => {
            if (mobileMenu) mobileMenu.classList.add('active');
            if (overlay) overlay.classList.add('active');
        });
    }
    if (closeMobileMenu) {
        closeMobileMenu.addEventListener('click', closeAllOverlays);
    }

    // Mobile Submenu Toggle
    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('.mobile-submenu-toggle');
        if (toggle) {
            const submenu = toggle.nextElementSibling;
            if (submenu) {
                submenu.classList.toggle('hidden');
                const svg = toggle.querySelector('svg');
                if (svg) {
                    svg.style.transition = 'transform 0.3s ease';
                    svg.style.transform = submenu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            }
        }
    });

    // Account Sidebar Toggle
    const accountBtn = document.getElementById('accountBtn');
    const accountBtnMobile = document.getElementById('accountBtnMobile');
    const closeAccount = document.getElementById('closeAccount');

    if (accountBtn) {
        accountBtn.addEventListener('click', () => {
            if (accountSidebar) accountSidebar.classList.add('active');
            document.body.style.overflow = 'hidden';
            if (overlay) overlay.classList.add('active');
        });
    }
    if (accountBtnMobile) {
        accountBtnMobile.addEventListener('click', () => {
            if (accountSidebar) accountSidebar.classList.add('active');
            document.body.style.overflow = 'hidden';
            if (overlay) overlay.classList.add('active');
        });
    }
    if (closeAccount) {
        closeAccount.addEventListener('click', closeAllOverlays);
    }

    // Cart Sidebar Toggle
    const cartBtn = document.getElementById('cartBtn');
    const cartBtnMobile = document.getElementById('cartBtnMobile');
    const closeCartBtn = document.getElementById('closeCart');

    if (cartBtn) {
        cartBtn.addEventListener('click', () => {
            if (typeof openCart === 'function') openCart();
        });
    }
    if (cartBtnMobile) {
        cartBtnMobile.addEventListener('click', () => {
            if (typeof openCart === 'function') openCart();
        });
    }
    if (closeCartBtn) {
        closeCartBtn.addEventListener('click', closeAllOverlays);
    }

    // Search Modal Toggle (Triggers)
    const searchBtn = document.getElementById('searchBtn');
    const searchBtnMobile = document.getElementById('searchBtnMobile');

    if (searchBtn) searchBtn.addEventListener('click', () => {
        if (typeof openSearch === 'function') openSearch();
    });
    if (searchBtnMobile) searchBtnMobile.addEventListener('click', () => {
        if (typeof openSearch === 'function') openSearch();
    });

    // Header Hide on Scroll
    let lastScrollTop = 0;
    const navbar = document.getElementById('navbar-wrapper');

    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop && scrollTop > 80) {
            if (navbar) navbar.style.transform = 'translateY(-100%)';
        } else {
            if (navbar) navbar.style.transform = 'translateY(0)';
        }
        lastScrollTop = scrollTop;
    });

    // Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
                closeAllOverlays();
            }
        });
    });

    // Escape Key Listener
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllOverlays();
    });
</script>
@stack('scripts')
