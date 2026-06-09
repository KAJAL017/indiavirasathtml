<!-- Account Sidebar -->
<div id="accountSidebar" class="account-sidebar-iv">
    <div class="account-header-iv">
        <h3 class="account-title-iv">Sign in or create account</h3>
        <button class="account-close-iv" id="closeAccount">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <!-- Google Sign In -->
    <div class="account-google-iv" onclick="alert('Google Sign In - Coming Soon')">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            <path fill="none" d="M0 0h48v48H0z"/>
        </svg>
        <span>Sign in with Google</span>
        <svg class="account-google-arrow-iv" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
    </div>

    <!-- OR -->
    <div class="account-or-iv"><span>OR</span></div>

    <!-- Email -->
    <div class="account-email-wrap-iv">
        <input type="email" placeholder="Email" class="account-email-input-iv">
        <button class="account-email-btn-iv">→</button>
    </div>

    <!-- Checkbox -->
    <label class="account-checkbox-iv">
        <input type="checkbox">
        <span>Email me with news and offers</span>
    </label>

    <!-- Links -->
    <div class="account-links-iv">
        <a href="{{ route('frontend.profile') }}" class="account-link-iv">Orders</a>
        <a href="{{ route('frontend.search') }}" class="account-link-iv">Search</a>
        <a href="{{ route('frontend.blog') }}" class="account-link-iv">Blogs</a>
        <a href="{{ route('frontend.profile') }}" class="account-link-iv">Profile</a>
        <a href="{{ route('frontend.contact') }}" class="account-link-iv">Contact Us</a>
    </div>
</div>

<style>
    .account-sidebar-iv {
        position: fixed;
        top: 0;
        right: 0;
        width: 420px;
        max-width: 100%;
        height: fit-content;
        max-height: 100%;
        background: #fff;
        z-index: 60;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        box-shadow: -4px 0 24px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        padding-bottom: 24px;
    }
    .account-sidebar-iv.active { transform: translateX(0); }
    .account-header-iv { display: flex; align-items: center; justify-content: space-between; padding: 24px 24px 20px; }
    .account-title-iv { font-size: 16px; font-weight: 700; color: #111; }
    .account-close-iv { background: #f5f5f5; border: none; width: 32px; height: 32px; border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #555; }
    .account-close-iv:hover { background: #eee; }
    .account-google-iv { margin: 0 24px 16px; border: 1.5px solid #dadce0; border-radius: 6px; padding: 12px 16px; display: flex; align-items: center; gap: 12px; cursor: pointer; transition: background 0.15s, box-shadow 0.15s; background: #fff; }
    .account-google-iv:hover { background: #f8f9fa; box-shadow: 0 1px 6px rgba(0,0,0,0.1); }
    .account-google-iv span { font-size: 14px; font-weight: 500; color: #3c4043; font-family: Montserrat, sans-serif; flex: 1; }
    .account-google-arrow-iv { color: #aaa; font-size: 18px; }
    .account-or-iv { display: flex; align-items: center; gap: 12px; margin: 0 24px 16px; color: #aaa; font-size: 12px; }
    .account-or-iv::before, .account-or-iv::after { content: ''; flex: 1; height: 1px; background: #eee; }
    .account-email-wrap-iv { margin: 0 24px 12px; display: flex; border: 1.5px solid #bbb; border-radius: 4px; overflow: hidden; }
    .account-email-input-iv { flex: 1; padding: 12px 16px; border: none; outline: none; font-size: 14px; font-family: Montserrat, sans-serif; color: #222; }
    .account-email-input-iv::placeholder { color: #bbb; }
    .account-email-btn-iv { background: none; border: none; padding: 12px 16px; cursor: pointer; font-size: 18px; color: #555; }
    .account-email-btn-iv:hover { color: #e96894; }
    .account-checkbox-iv { display: flex; align-items: center; gap: 10px; margin: 0 24px 24px; font-size: 13px; color: #444; cursor: pointer; }
    .account-checkbox-iv input { width: 16px; height: 16px; cursor: pointer; }
    .account-links-iv { margin: 0 24px; border: 1.5px solid #bbb; border-radius: 4px; overflow: hidden; flex-shrink: 0; }
    .account-link-iv { display: block; padding: 16px 20px; font-size: 14px; color: #222; text-decoration: none; border-bottom: 1.5px solid #ddd; transition: background 0.15s; }
    .account-link-iv:last-child { border-bottom: none; }
    .account-link-iv:hover { background: #fafafa; color: #e96894; }
</style>
