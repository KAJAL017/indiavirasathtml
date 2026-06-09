@extends('frontend.layouts.app')

@section('title', 'Contact Us - Indian Virasat')

@push('styles')
<style>
    .contact-main-iv {
        padding: 60px 0 80px;
        background: #fff;
    }
    .contact-wrap-iv {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .contact-layout-iv {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 60px;
    }
    .contact-head-iv {
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 0.08em;
        color: #222;
        margin: 0 0 32px;
    }
    .contact-info-iv {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }
    .contact-info-item-iv {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    .contact-info-icon-iv {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #fde6ec;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e96894;
        font-size: 18px;
        flex-shrink: 0;
    }
    .contact-info-item-iv h4 {
        font-size: 14px;
        font-weight: 600;
        color: #222;
        margin: 0 0 4px;
        letter-spacing: 0.03em;
    }
    .contact-info-item-iv p {
        font-size: 14px;
        color: #666;
        margin: 0;
        line-height: 1.5;
    }
    .contact-social-iv {
        display: flex;
        gap: 12px;
        margin-top: 8px;
    }
    .contact-social-btn-iv {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #fde6ec;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e96894;
        font-size: 16px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .contact-social-btn-iv:hover { background: #e96894; color: #fff; }
    .contact-form-wrap-iv {
        background: #fafafa;
        border-radius: 12px;
        padding: 36px;
    }
    .contact-form-iv {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .contact-row-iv {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .contact-field-iv { position: relative; }
    .contact-field-iv label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #444;
        margin-bottom: 6px;
    }
    .contact-field-iv input,
    .contact-field-iv textarea {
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
    .contact-field-iv input:focus,
    .contact-field-iv textarea:focus { border-color: #e96894; }
    .contact-field-iv textarea {
        min-height: 140px;
        resize: vertical;
    }
    .contact-phone-wrap-iv {
        display: flex;
        gap: 8px;
    }
    .contact-phone-wrap-iv select {
        width: 110px;
        padding: 12px 8px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        background: #fff;
        outline: none;
        flex-shrink: 0;
    }
    .contact-submit-iv {
        background: #e96894;
        color: #fff;
        border: none;
        padding: 14px 40px;
        border-radius: 100px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        align-self: flex-start;
        letter-spacing: 0.05em;
    }
    .contact-submit-iv:hover { background: #d4527e; }
    .contact-success-iv {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 16px;
        border-radius: 8px;
        font-size: 14px;
        text-align: center;
    }
    @media (max-width: 768px) {
        .contact-layout-iv { grid-template-columns: 1fr; gap: 40px; }
        .contact-row-iv { grid-template-columns: 1fr; }
        .contact-head-iv { font-size: 24px; }
    }
</style>
@endpush

@section('content')
<main class="contact-main-iv">
    <div class="contact-wrap-iv">
        <div class="contact-layout-iv">
            <!-- Contact Info -->
            <div class="contact-info-iv">
                <h1 class="contact-head-iv">GET IN TOUCH</h1>

                <div class="contact-info-item-iv">
                    <div class="contact-info-icon-iv"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4>Email Us</h4>
                        <p>support@indianvirasat.com</p>
                        <p>care@indianvirasat.com</p>
                    </div>
                </div>

                <div class="contact-info-item-iv">
                    <div class="contact-info-icon-iv"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h4>Call Us</h4>
                        <p>+91 98765 43210</p>
                        <p>Mon - Sat, 10:00 AM - 7:00 PM IST</p>
                    </div>
                </div>

                <div class="contact-info-item-iv">
                    <div class="contact-info-icon-iv"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Visit Us</h4>
                        <p>Indian Virasat, 123 Ethnic Hub,</p>
                        <p>Jaipur, Rajasthan - 302001, India</p>
                    </div>
                </div>

                <div class="contact-social-iv">
                    <a href="https://www.instagram.com/indianvirasat/" target="_blank" class="contact-social-btn-iv"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/indianvirasat/" target="_blank" class="contact-social-btn-iv"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrap-iv">
                <form class="contact-form-iv" onsubmit="submitContact(event)">
                    <div class="contact-row-iv">
                        <div class="contact-field-iv">
                            <label for="contactName">Full Name *</label>
                            <input type="text" id="contactName" placeholder="Your name" required>
                        </div>
                        <div class="contact-field-iv">
                            <label for="contactEmail">Email *</label>
                            <input type="email" id="contactEmail" placeholder="your@email.com" required>
                        </div>
                    </div>
                    <div class="contact-field-iv">
                        <label for="contactPhone">Phone Number</label>
                        <div class="contact-phone-wrap-iv">
                            <select aria-label="Country code">
                                <option value="+91">🇮🇳 +91</option>
                                <option value="+1">🇺🇸 +1</option>
                                <option value="+44">🇬🇧 +44</option>
                                <option value="+61">🇦🇺 +61</option>
                                <option value="+971">🇦🇪 +971</option>
                            </select>
                            <input type="tel" id="contactPhone" placeholder="Phone number" style="flex:1;">
                        </div>
                    </div>
                    <div class="contact-field-iv">
                        <label for="contactMessage">Message *</label>
                        <textarea id="contactMessage" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="contact-submit-iv">SEND MESSAGE</button>
                </form>
                <div id="contactSuccess" class="contact-success-iv" style="display:none;">
                    <i class="fas fa-check-circle"></i> Thank you! Your message has been sent. We'll get back to you soon.
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
function submitContact(e) {
    e.preventDefault();
    var form = e.target;
    var name = document.getElementById('contactName').value.trim();
    var email = document.getElementById('contactEmail').value.trim();
    var msg = document.getElementById('contactMessage').value.trim();
    if (!name || !email || !msg) return;
    form.style.display = 'none';
    document.getElementById('contactSuccess').style.display = 'block';
}
</script>
@endpush