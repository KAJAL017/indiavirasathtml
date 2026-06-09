<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Roboto:wght@400;500;600;700&display=swap');

    :root {
        /* Judge.me Colors */
        --jdgm-primary-color: #EA6894;
        --jdgm-secondary-color: rgba(234, 104, 148, 0.1);
        --jdgm-star-color: #FFBF00;
        --jdgm-write-review-text-color: white;
        --jdgm-write-review-bg-color: #EA6894;
        --jdgm-paginate-color: #EA6894;
        --jdgm-border-radius: 0;
        --jdgm-reviewer-name-color: #EA6894;
        
        /* Bootstrap Variables */
        --bs-primary: #171717;
        --bs-primary-rgb: 23, 23, 23;
        --bs-secondary: #404040;
        --bs-secondary-rgb: 64, 64, 64;
        --bs-tertiary: #737373;
        --bs-tertiary-rgb: 115, 115, 115;
        --bs-body-bg: #ffffff;
        --bs-body-bg-rgb: 255, 255, 255;
        --bs-body-color: #171717;
        --bs-body-color-rgb: 23, 23, 23;
        --bs-success: #e96894;
        --bs-success-rgb: 233, 104, 148;
        --bs-warning: #b76e79;
        --bs-warning-rgb: 183, 110, 121;
        --bs-danger: #ff0290;
        --bs-danger-rgb: 255, 2, 144;
        --bs-info: #fde6ec;
        --bs-info-rgb: 253, 230, 236;
        
        /* Layout */
        --bs-container-max-width: 1600px;
        --bs-border-radius: .3rem;
        --bs-border-opacity: 75%;
        
        /* Typography */
        --bs-body-font-family: Montserrat, sans-serif;
        --bs-body-font-weight: 400;
        --bs-headings-font-family: Roboto, sans-serif;
        --bs-headings-font-weight: 400;
        --bs-headings-text-transform: uppercase;
        --bs-headings-letter-spacing: .1rem;
        
        /* Shadows */
        --bs-box-shadow-sm: 0 .125rem .25rem rgba(var(--bs-body-color-rgb), .075);
        --bs-box-shadow-md: 0 .25rem .5rem rgba(var(--bs-body-color-rgb), .125);
        --bs-box-shadow-lg: 0 .5rem 1rem rgba(var(--bs-body-color-rgb), .175);
        --bs-focus-box-shadow: 0 0 0 .25rem rgba(var(--bs-primary-rgb), .125);
        --bs-box-shadow: var(--bs-box-shadow-md);
        
        /* Dialog */
        --bs-dialog-backdrop-color-rgb: var(--bs-body-color-rgb);
        --bs-dialog-backdrop-opacity: 50%;
        --bs-dialog-backdrop-blur: 5px;
        
        /* Links */
        --bs-link-color: currentColor;
        --bs-link-color-rgb: currentColor;
        --bs-link-hover-color: currentColor;
        --bs-link-hover-color-rgb: currentColor;
        --bs-border-color: rgba(var(--text-color-rgb, var(--bs-body-color-rgb)), var(--bs-border-opacity));
        
        /* Animation */
        --animate-duration: 1s;
        --animate-delay: 1s;
        --animate-repeat: 1;
        
        /* Icons */
        --icon-chevron-up: url(data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23171717' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M18 15l-6-6-6 6'/%3E%3C/svg%3E);
        --icon-chevron-down: url(data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23171717' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E);
        
        /* Custom Colors */
        --primary-color: #EA6894;
        --text-color-rgb: 23, 23, 23;
    }

    body {
        font-family: var(--bs-body-font-family);
        font-weight: var(--bs-body-font-weight);
        color: var(--bs-body-color);
        background-color: var(--bs-body-bg);
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-family: var(--bs-body-font-family);
        font-weight: var(--bs-headings-font-weight);
        text-transform: var(--bs-headings-text-transform);
        letter-spacing: var(--bs-headings-letter-spacing);
    }

    * {
        font-family: var(--bs-body-font-family);
    }

    .product-card { transition: all 0.3s ease; }
    .product-card:hover { transform: translateY(-8px); box-shadow: var(--bs-box-shadow-lg); }
    .product-image-wrapper { position: relative; overflow: hidden; }
    .product-image { transition: opacity 0.3s ease; }
    .product-image-hover { position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease; }
    .product-card:hover .product-image-hover { opacity: 1; }
    .add-to-cart-btn { opacity: 0; transform: translateY(10px); transition: all 0.3s ease; }
    .product-card:hover .add-to-cart-btn { opacity: 1; transform: translateY(0); }

    .mobile-menu { transform: translateX(-100%); transition: transform 0.3s ease; }
    .mobile-menu.active { transform: translateX(0); }
    .cart-sidebar { transform: translateX(100%); transition: transform 0.3s ease; }
    .cart-sidebar.active { transform: translateX(0); }
    .overlay { opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
    .overlay.active { opacity: 1; pointer-events: all; }
    .hero-overlay { background: linear-gradient(to right, rgba(0,0,0,0.5), rgba(0,0,0,0.2)); }
    .scroll-smooth { scroll-behavior: smooth; }
    .badge { animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.8; } }

    /* Marquee Animation */
    .marquee-container { display: flex; overflow: hidden; user-select: none; }
    .marquee-content { display: flex; animation: marquee 30s linear infinite; white-space: nowrap; }
    .marquee-item { padding: 0 2rem; display: inline-block; letter-spacing: 0.5px; }
    @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    .marquee-content:hover { animation-play-state: paused; }

    /* Navbar Styles */
    #navbar-wrapper {
        --bs-bg-opacity: 100%;
        --bs-border-opacity: 25%;
        background-image: linear-gradient(360deg, rgba(var(--text-color-rgb), 0%), rgba(var(--text-color-rgb), 0));
        transition: transform 0.3s ease-in-out;
    }
    
    /* Enable hover dropdown on desktop only */
    @media (min-width: 992px) {
        .navbar .dropdown:hover > .dropdown-menu {
            display: block;
            margin-top: 0;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .navbar .dropdown-menu {
            display: none;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }
    }

    /* Nav Styles */
    .nav {
        --bs-nav-link-padding-x: 1rem;
        --bs-nav-link-padding-y: .5rem;
        --bs-nav-link-color: #000000;
        --bs-nav-link-hover-color: #000000;
        display: flex;
        flex-wrap: nowrap;
        padding-left: 0;
        margin-bottom: 0;
        list-style: none;
        gap: 0;
    }
    .justify-content-center { justify-content: center !important; }
    .nav-item { position: relative; }
    .nav-link {
        display: block;
        padding: var(--bs-nav-link-padding-y) var(--bs-nav-link-padding-x);
        font-size: 1rem !important;
        font-weight: 400 !important;
        color: #000000 !important;
        text-decoration: none !important;
        transition: color 0.15s ease-in-out;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }
    .nav-link:hover { color: #000000 !important; }
    .dropdown-toggle::after {
        display: inline-block;
        margin-left: 0.4em;
        vertical-align: 0.15em;
        content: "";
        border-top: 0.35em solid;
        border-right: 0.35em solid transparent;
        border-bottom: 0;
        border-left: 0.35em solid transparent;
    }
    .dropdown-menu {
        position: absolute;
        z-index: 1000;
        min-width: 10rem;
        padding: 0.5rem 0;
        margin: 0;
        font-size: 0.875rem;
        color: #212529;
        text-align: left;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0,0,0,.15);
        border-radius: 0.25rem;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.175);
    }
    .dropdown-item {
        display: block;
        width: 100%;
        padding: 0.5rem 1rem;
        clear: both;
        font-weight: 400;
        color: #212529;
        text-align: inherit;
        text-decoration: none;
        white-space: nowrap;
        background-color: transparent;
        border: 0;
    }
    .dropdown-item:hover { background-color: #f8f9fa; color: #171717; }
    .d-flex { display: flex !important; }
    .align-items-center { align-items: center !important; }

    /* Footer Styles */
    .footer-iv { position: relative; width: 100%; background: #fff5f7; }
    .footer-bg-iv { position: absolute; inset: 0; background: url('https://indianvirasat.com/cdn/shop/files/footer_bg.webp?v=1770023776') bottom center / 100% auto no-repeat; pointer-events: none; }
    .footer-content-iv { position: relative; max-width: 1450px; margin: 0 auto; padding: 48px 40px 340px; display: grid; grid-template-columns: 2fr 1.2fr 1.2fr 1.8fr; gap: 40px; box-sizing: border-box; }
    .footer-logo-iv { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
    .footer-logo-iv img { height: 48px; width: auto; }
    .footer-brand-iv { font-size: 14px; font-weight: 700; color: #222; margin: 0; letter-spacing: 0.05em; }
    .footer-tagline-iv { font-size: 11px; color: #888; margin: 0; font-style: italic; }
    .footer-desc-iv { font-size: 12px; color: #555; line-height: 1.7; margin: 0 0 16px; }
    .footer-social-iv { display: flex; gap: 14px; margin-bottom: 16px; color: #333; }
    .footer-social-iv a { color: #333; transition: color 0.2s; }
    .footer-social-iv a:hover { color: var(--primary-color); }
    .footer-apps-iv { display: flex; flex-wrap: wrap; gap: 6px; }
    .footer-app-badge-iv { color: white; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 4px; text-decoration: none; line-height: 1.3; text-align: center; }
    .footer-col-title-iv { font-size: 13px; font-weight: 700; color: #222; letter-spacing: 0.08em; margin: 0 0 16px; text-transform: uppercase; }
    .footer-links-iv { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
    .footer-links-iv a { font-size: 13px; color: #555; text-decoration: none; transition: color 0.2s; }
    .footer-links-iv a:hover { color: var(--primary-color); }
    .footer-newsletter-desc-iv { font-size: 12px; color: #555; margin: 0 0 14px; line-height: 1.6; }
    .footer-email-form-iv { display: flex; border: 1px solid #ccc; border-radius: 100px; overflow: hidden; background: #fff; }
    .footer-email-input-iv { flex: 1; padding: 12px 20px; border: none; outline: none; font-size: 13px; background: transparent; border-radius: 100px 0 0 100px; }
    .footer-email-btn-iv { background: transparent; color: #222; border: none; padding: 12px 20px; cursor: pointer; font-size: 18px; transition: color 0.2s; border-radius: 0 100px 100px 0; }
    .footer-email-btn-iv:hover { color: var(--primary-color); }
    .footer-bottom-iv { position: relative; text-align: center; padding: 16px; font-size: 12px; color: #888; }
    @media (max-width: 1024px) { .footer-content-iv { grid-template-columns: 1fr 1fr; gap: 32px; } }
    @media (max-width: 600px) { .footer-content-iv { grid-template-columns: 1fr; padding: 32px 20px 24px; } }

    /* Custom Navbar Shim for Tailwind v4 */
    .container { width: 100%; margin-right: auto; margin-left: auto; }
    @media (min-width: 640px) { .container { max-width: 640px; } }
    @media (min-width: 768px) { .container { max-width: 768px; } }
    @media (min-width: 1024px) { .container { max-width: 1024px; } }
    @media (min-width: 1280px) { .container { max-width: 1280px; } }
    @media (min-width: 1536px) { .container { max-width: 1536px; } }
</style>
@stack('styles')
