@extends('frontend.layouts.app')

@section('title', 'Wholesale - Indian Virasat')

@push('styles')
<style>
    .ws-main-iv {
        padding: 60px 0 80px;
        background: #fff;
    }
    .ws-layout-iv {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
    }
    .ws-head-iv {
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 0.08em;
        color: #222;
        margin: 0 0 16px;
    }
    .ws-subhead-iv {
        font-size: 15px;
        color: #666;
        line-height: 1.7;
        margin: 0 0 32px;
    }
    .ws-features-iv {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .ws-feature-item-iv {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    .ws-feature-icon-iv {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #fde6ec;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e96894;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ws-feature-item-iv h3 {
        font-size: 15px;
        font-weight: 600;
        color: #222;
        margin: 0 0 4px;
    }
    .ws-feature-item-iv p {
        font-size: 13px;
        color: #777;
        margin: 0;
        line-height: 1.5;
    }
    .ws-form-card-iv {
        background: #fafafa;
        border-radius: 12px;
        padding: 36px;
    }
    .ws-form-card-iv h2 {
        font-size: 20px;
        font-weight: 600;
        color: #222;
        margin: 0 0 24px;
        letter-spacing: 0.04em;
    }
    .ws-form-iv {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .ws-field-iv label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #444;
        margin-bottom: 6px;
    }
    .ws-field-iv input,
    .ws-field-iv textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        outline: none;
        transition: border-color 0.2s;
        background: #fff;
        box-sizing: border-box;
    }
    .ws-field-iv input:focus,
    .ws-field-iv textarea:focus { border-color: #e96894; }
    .ws-field-iv textarea {
        min-height: 120px;
        resize: vertical;
    }
    .ws-phone-wrap-iv {
        display: flex;
        gap: 8px;
    }
    .ws-phone-wrap-iv select {
        width: 110px;
        padding: 12px 8px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        background: #fff;
        outline: none;
        flex-shrink: 0;
    }
    .ws-submit-iv {
        background: #e96894;
        color: #fff;
        border: none;
        padding: 14px 40px;
        border-radius: 100px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        letter-spacing: 0.05em;
    }
    .ws-submit-iv:hover { background: #d4527e; }
    .ws-success-iv {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 16px;
        border-radius: 8px;
        font-size: 14px;
        text-align: center;
    }
    @media (max-width: 768px) {
        .ws-layout-iv {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        .ws-head-iv { font-size: 24px; }
    }
</style>
@endpush

@section('content')
<main class="ws-main-iv">
    <div class="ws-layout-iv">
        <!-- Info Section -->
        <div class="ws-info-iv">
            <h1 class="ws-head-iv">WHOLESALE</h1>
            <p class="ws-subhead-iv">
                Partner with Indian Virasat and bring the finest ethnic fashion to your customers. We offer exclusive wholesale pricing, bulk order discounts, and dedicated support for retailers and distributors.
            </p>

            <div class="ws-features-iv">
                <div class="ws-feature-item-iv">
                    <div class="ws-feature-icon-iv"><i class="fas fa-tags"></i></div>
                    <div>
                        <h3>Wholesale Pricing</h3>
                        <p>Enjoy exclusive bulk pricing and attractive margins on all our collections.</p>
                    </div>
                </div>
                <div class="ws-feature-item-iv">
                    <div class="ws-feature-icon-iv"><i class="fas fa-truck"></i></div>
                    <div>
                        <h3>Fast Shipping</h3>
                        <p>Reliable and timely delivery of bulk orders across India and internationally.</p>
                    </div>
                </div>
                <div class="ws-feature-item-iv">
                    <div class="ws-feature-icon-iv"><i class="fas fa-headset"></i></div>
                    <div>
                        <h3>Dedicated Support</h3>
                        <p>Personal account manager to assist you with orders, sizing, and queries.</p>
                    </div>
                </div>
                <div class="ws-feature-item-iv">
                    <div class="ws-feature-icon-iv"><i class="fas fa-images"></i></div>
                    <div>
                        <h3>Marketing Assets</h3>
                        <p>Access high-resolution images, catalogs, and promotional material for your store.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="ws-form-wrap-iv">
            <div class="ws-form-card-iv">
                <h2>Become a Partner</h2>
                <form class="ws-form-iv" onsubmit="submitWholesale(event)">
                    <div class="ws-field-iv">
                        <label for="wsName">Full Name *</label>
                        <input type="text" id="wsName" placeholder="Your name" required>
                    </div>
                    <div class="ws-field-iv">
                        <label for="wsEmail">Email *</label>
                        <input type="email" id="wsEmail" placeholder="your@email.com" required>
                    </div>
                    <div class="ws-field-iv">
                        <label for="wsPhone">Phone Number</label>
                        <div class="ws-phone-wrap-iv">
                            <select aria-label="Country code">
                                <option value="+91">🇮🇳 +91</option>
                                <option value="+1">🇺🇸 +1</option>
                                <option value="+44">🇬🇧 +44</option>
                                <option value="+61">🇦🇺 +61</option>
                                <option value="+971">🇦🇪 +971</option>
                            </select>
                            <input type="tel" id="wsPhone" placeholder="Phone number" style="flex:1;">
                        </div>
                    </div>
                    <div class="ws-field-iv">
                        <label for="wsMessage">Message</label>
                        <textarea id="wsMessage" placeholder="Tell us about your business and requirements..."></textarea>
                    </div>
                    <button type="submit" class="ws-submit-iv">SUBMIT ENQUIRY</button>
                </form>
                <div id="ws-success" class="ws-success-iv" style="display:none;">
                    <i class="fas fa-check-circle"></i> Thank you for your interest! Our team will contact you within 24 hours.
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
function submitWholesale(e) {
    e.preventDefault();
    var form = e.target;
    var name = document.getElementById('wsName').value.trim();
    var email = document.getElementById('wsEmail').value.trim();
    if (!name || !email) return;
    form.style.display = 'none';
    document.getElementById('ws-success').style.display = 'block';
}
</script>
@endpush