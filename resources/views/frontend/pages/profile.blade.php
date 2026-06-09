@extends('frontend.layouts.app')

@section('title', 'My Account - Indian Virasat')

@push('styles')
<style>
    .acct-header-iv {
        background: #fff;
        border-bottom: 1px solid #eee;
        position: sticky;
        top: 0;
        z-index: 30;
    }
    .acct-header-inner-iv {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 60px;
    }
    .acct-logo-iv img { height: 36px; }
    .acct-mobile-toggle-iv {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        color: #333;
    }
    .acct-nav-iv {
        display: flex;
        list-style: none;
        gap: 32px;
        margin: 0;
        padding: 0;
    }
    .acct-nav-iv a {
        font-size: 13px;
        font-weight: 500;
        color: #555;
        text-decoration: none;
        letter-spacing: 0.04em;
        transition: color 0.2s;
        padding: 8px 0;
    }
    .acct-nav-iv a:hover,
    .acct-nav-iv a.active-iv { color: #e96894; }
    .acct-header-icon-iv {
        background: none;
        border: none;
        cursor: pointer;
        color: #333;
    }
    .acct-mobile-menu-iv {
        display: none;
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 12px 24px;
    }
    .acct-mobile-menu-iv ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .acct-mobile-menu-iv a {
        font-size: 14px;
        color: #555;
        text-decoration: none;
        padding: 8px 0;
        display: block;
    }
    .profile-wrap-iv {
        max-width: 800px;
        margin: 40px auto 60px;
        padding: 0 24px;
    }
    .profile-head-iv {
        font-size: 28px;
        font-weight: 400;
        letter-spacing: 0.06em;
        color: #222;
        margin: 0 0 32px;
    }
    .profile-card-iv {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .pcard-block-iv {
        margin-bottom: 16px;
    }
    .pcard-block-iv:last-child { margin-bottom: 0; }
    .pcard-label-iv {
        font-size: 12px;
        font-weight: 500;
        color: #999;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin: 0 0 4px;
    }
    .pcard-row-iv {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pcard-value-iv {
        font-size: 16px;
        font-weight: 500;
        color: #222;
    }
    .pcard-edit-iv {
        background: none;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 6px 10px;
        cursor: pointer;
        color: #666;
        font-size: 12px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .pcard-edit-iv:hover { border-color: #e96894; color: #e96894; }
    .addr-head-iv {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .addr-head-iv h3 {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }
    .addr-add-iv {
        background: #e96894;
        color: #fff;
        border: none;
        padding: 8px 18px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .addr-add-iv:hover { background: #d4527e; }
    .addr-empty-iv {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #999;
        font-size: 14px;
        padding: 16px 0;
    }
    .profile-actions-iv {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 24px;
    }
    .profile-logout-iv {
        background: none;
        border: 1px solid #ddd;
        padding: 10px 28px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 500;
        color: #666;
        cursor: pointer;
        transition: all 0.2s;
    }
    .profile-logout-iv:hover { border-color: #e74c3c; color: #e74c3c; }

    /* Modal Styles */
    .modal-iv {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 100;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal-iv.open { display: flex; }
    .modal-box-iv {
        background: #fff;
        border-radius: 12px;
        padding: 32px;
        max-width: 420px;
        width: 100%;
    }
    .modal-box-iv h3 {
        font-size: 18px;
        font-weight: 600;
        color: #222;
        margin: 0 0 20px;
    }
    .modal-field-iv { margin-bottom: 16px; }
    .modal-field-iv label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #444;
        margin-bottom: 6px;
    }
    .modal-field-iv input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
    }
    .modal-field-iv input:focus { border-color: #e96894; }
    .modal-actions-iv {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 24px;
    }
    .modal-btn-cancel-iv {
        background: none;
        border: 1px solid #ddd;
        padding: 10px 24px;
        border-radius: 100px;
        font-size: 13px;
        cursor: pointer;
        color: #666;
    }
    .modal-btn-save-iv {
        background: #e96894;
        color: #fff;
        border: none;
        padding: 10px 28px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
    .modal-btn-save-iv:hover { background: #d4527e; }

    .acct-footer-iv {
        border-top: 1px solid #eee;
        padding: 20px 0;
    }
    .acct-footer-inner-iv {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        gap: 32px;
    }
    .acct-footer-inner-iv a {
        font-size: 12px;
        color: #888;
        text-decoration: none;
    }
    .acct-footer-inner-iv a:hover { color: #e96894; }

    @media (max-width: 768px) {
        .acct-mobile-toggle-iv { display: flex; }
        .acct-nav-iv { display: none; }
        .acct-mobile-menu-iv.open { display: block; }
        .profile-head-iv { font-size: 22px; }
    }
</style>
@endpush

@section('content')
<!-- Account Header -->
<header class="acct-header-iv">
    <div class="acct-header-inner-iv">
        <a href="{{ route('frontend.home') }}" class="acct-logo-iv">
            <img src="https://indianvirasat.com/cdn/shop/files/logo_393_da886e95-4594-4a48-9e39-bb36fb6fa1be.png?height=136&v=1762570639" alt="Indian Virasat" height="36">
        </a>
        <button class="acct-mobile-toggle-iv" id="mobileToggle" aria-label="Menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        <ul class="acct-nav-iv">
            <li><a href="#" class="active-iv">Profile</a></li>
            <li><a href="#">Orders</a></li>
            <li><a href="#">Wishlist</a></li>
        </ul>
        <button class="acct-header-icon-iv" aria-label="Account">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
        </button>
    </div>
</header>

<!-- Mobile Menu -->
<div class="acct-mobile-menu-iv" id="mobileMenu">
    <ul>
        <li><a href="#" style="color:#e96894;">Profile</a></li>
        <li><a href="#">Orders</a></li>
        <li><a href="#">Wishlist</a></li>
    </ul>
</div>

<!-- Profile Content -->
<main class="profile-wrap-iv">
    <h1 class="profile-head-iv">My Account</h1>

    <!-- Name Card -->
    <div class="profile-card-iv">
        <div class="pcard-block-iv">
            <p class="pcard-label-iv">Display Name</p>
            <div class="pcard-row-iv">
                <span class="pcard-value-iv" id="displayName">Aaradhya Sharma</span>
                <button class="pcard-edit-iv" id="editNameBtn" aria-label="Edit name" onclick="openNameModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Edit
                </button>
            </div>
        </div>
        <div class="pcard-block-iv">
            <p class="pcard-label-iv">Email Address</p>
            <p class="pcard-value-iv">aaradhya@example.com</p>
        </div>
    </div>

    <!-- Address Card -->
    <div class="profile-card-iv">
        <div class="addr-head-iv">
            <h3>Saved Addresses</h3>
            <button class="addr-add-iv" id="addAddressBtn" onclick="openAddressModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Add Address
            </button>
        </div>
        <div class="addr-empty-iv">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
            No saved addresses yet. Add one to speed up checkout.
        </div>
    </div>

    <!-- Actions -->
    <div class="profile-actions-iv">
        <button class="profile-logout-iv" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">Sign Out</button>
    </div>
</main>

<!-- Footer -->
<footer class="acct-footer-iv">
    <div class="acct-footer-inner-iv">
        <a href="{{ route('frontend.privacy-policy') }}">Privacy Policy</a>
        <a href="{{ route('frontend.terms') }}">Terms of Service</a>
        <a href="{{ route('frontend.refund-policy') }}">Return Policy</a>
    </div>
</footer>

<form id="logoutForm" action="#" method="POST" style="display:none;">@csrf</form>

<!-- Name Edit Modal -->
<div class="modal-iv" id="nameModal">
    <div class="modal-box-iv">
        <h3>Edit Display Name</h3>
        <div class="modal-field-iv">
            <label for="nameInput">Display Name</label>
            <input type="text" id="nameInput" value="Aaradhya Sharma">
        </div>
        <div class="modal-actions-iv">
            <button class="modal-btn-cancel-iv" onclick="closeNameModal()">Cancel</button>
            <button class="modal-btn-save-iv" onclick="saveName()">Save</button>
        </div>
    </div>
</div>

<!-- Address Modal -->
<div class="modal-iv" id="addressModal">
    <div class="modal-box-iv" style="max-width:500px;">
        <h3>Add New Address</h3>
        <form id="addressForm" onsubmit="return saveAddress(event)">
            <div class="modal-field-iv">
                <label for="addrCountry">Country</label>
                <select id="addrCountry" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:14px;font-family:inherit;outline:none;box-sizing:border-box;">
                    <option value="IN">India</option>
                    <option value="US">United States</option>
                    <option value="GB">United Kingdom</option>
                    <option value="AU">Australia</option>
                    <option value="AE">UAE</option>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="modal-field-iv">
                    <label for="addrFirstName">First Name *</label>
                    <input type="text" id="addrFirstName" required>
                </div>
                <div class="modal-field-iv">
                    <label for="addrLastName">Last Name *</label>
                    <input type="text" id="addrLastName" required>
                </div>
            </div>
            <div class="modal-field-iv">
                <label for="addrCompany">Company (Optional)</label>
                <input type="text" id="addrCompany">
            </div>
            <div class="modal-field-iv">
                <label for="addrLine1">Address Line 1 *</label>
                <input type="text" id="addrLine1" required>
            </div>
            <div class="modal-field-iv">
                <label for="addrLine2">Address Line 2</label>
                <input type="text" id="addrLine2">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="modal-field-iv">
                    <label for="addrCity">City *</label>
                    <input type="text" id="addrCity" required>
                </div>
                <div class="modal-field-iv">
                    <label for="addrState">State *</label>
                    <select id="addrState" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:14px;font-family:inherit;outline:none;box-sizing:border-box;" required>
                        <option value="">Select...</option>
                        <option value="RJ">Rajasthan</option>
                        <option value="MH">Maharashtra</option>
                        <option value="DL">Delhi</option>
                        <option value="KA">Karnataka</option>
                        <option value="TN">Tamil Nadu</option>
                    </select>
                </div>
                <div class="modal-field-iv">
                    <label for="addrZip">ZIP Code *</label>
                    <input type="text" id="addrZip" required>
                </div>
            </div>
            <div class="modal-field-iv">
                <label for="addrPhone">Phone Number</label>
                <div style="display:flex;gap:8px;">
                    <select style="width:110px;padding:10px 8px;border:1px solid #ddd;border-radius:8px;font-size:14px;background:#fff;outline:none;flex-shrink:0;">
                        <option value="+91">🇮🇳 +91</option>
                    </select>
                    <input type="tel" id="addrPhone" style="flex:1;">
                </div>
            </div>
            <div class="modal-actions-iv">
                <button type="button" class="modal-btn-cancel-iv" onclick="closeAddressModal()">Cancel</button>
                <button type="submit" class="modal-btn-save-iv">Save Address</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Mobile menu toggle
var mobileToggle = document.getElementById('mobileToggle');
var mobileMenu = document.getElementById('mobileMenu');
if (mobileToggle) {
    mobileToggle.addEventListener('click', function() {
        mobileMenu.classList.toggle('open');
    });
}

// Name Modal
function openNameModal() { document.getElementById('nameModal').classList.add('open'); }
function closeNameModal() { document.getElementById('nameModal').classList.remove('open'); }
function saveName() {
    var val = document.getElementById('nameInput').value.trim();
    if (val) {
        document.getElementById('displayName').textContent = val;
        closeNameModal();
    }
}

// Address Modal
function openAddressModal() { document.getElementById('addressModal').classList.add('open'); }
function closeAddressModal() { document.getElementById('addressModal').classList.remove('open'); }
function saveAddress(e) {
    e.preventDefault();
    var fn = document.getElementById('addrFirstName').value.trim();
    if (!fn) return;
    closeAddressModal();
    alert('Address saved successfully!');
}

// Close modals on overlay click
document.querySelectorAll('.modal-iv').forEach(function(m) {
    m.addEventListener('click', function(e) {
        if (e.target === m) m.classList.remove('open');
    });
});
</script>
@endpush