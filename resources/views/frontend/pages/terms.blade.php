@extends('frontend.layouts.app')

@section('title', 'Terms of Service - Indian Virasat')

@push('styles')
<style>
    .policy-main-iv {
        padding: 60px 0 80px;
        background: #fff;
    }
    .policy-wrap-iv {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .policy-head-iv {
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 0.08em;
        color: #222;
        margin: 0 0 32px;
        text-align: center;
    }
    .policy-wrap-iv h2 {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin: 28px 0 12px;
        letter-spacing: 0.04em;
    }
    .policy-wrap-iv h3 {
        font-size: 17px;
        font-weight: 500;
        color: #444;
        margin: 20px 0 8px;
    }
    .policy-wrap-iv p {
        font-size: 15px;
        color: #555;
        line-height: 1.8;
        margin: 0 0 16px;
    }
    .policy-wrap-iv ul {
        margin: 0 0 16px;
        padding-left: 24px;
    }
    .policy-wrap-iv ul li {
        font-size: 15px;
        color: #555;
        line-height: 1.8;
        margin-bottom: 6px;
    }
    @media (max-width: 768px) {
        .policy-head-iv { font-size: 24px; }
    }
</style>
@endpush

@section('content')
<main class="policy-main-iv">
    <div class="policy-wrap-iv">
        <h1 class="policy-head-iv">TERMS OF SERVICE</h1>

        <p>Welcome to Indian Virasat. These Terms of Service ("Terms") govern your use of the Indian Virasat website, including all content, functionality, and services offered on or through indianvirasat.com (the "Site").</p>

        <p>By accessing or using the Site, you agree to be bound by these Terms. If you do not agree, you must not access or use the Site.</p>

        <h2>1. General Conditions</h2>
        <p>We reserve the right to refuse service to anyone for any reason at any time. You understand that your content (not including credit card information) may be transferred unencrypted and involve transmissions over various networks. Credit card information is always encrypted during transfer over networks.</p>

        <h2>2. Accuracy of Information</h2>
        <p>We are not responsible if information made available on this Site is not accurate, complete, or current. The material on this Site is provided for general information only and should not be relied upon or used as the sole basis for making decisions without consulting primary, more accurate, more complete, or more timely sources of information.</p>

        <h2>3. Products and Services</h2>
        <p>Certain products or services may be available exclusively online through the Site. These products or services may have limited quantities and are subject to return or exchange only according to our Return Policy. We have made every effort to display as accurately as possible the colors and images of our products that appear at the store. We cannot guarantee that your computer monitor's display of any color will be accurate.</p>

        <h2>4. Pricing and Payment</h2>
        <p>All prices are subject to change without notice. We reserve the right at any time to modify or discontinue the Service (or any part or content thereof) without notice at any time. We shall not be liable to you or to any third-party for any modification, price change, suspension, or discontinuance of the Service.</p>

        <h2>5. User Accounts</h2>
        <p>When you create an account with us, you must provide information that is accurate, complete, and current at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account.</p>
        <ul>
            <li>You are responsible for safeguarding the password that you use to access the Service.</li>
            <li>You agree not to disclose your password to any third party.</li>
            <li>You must notify us immediately upon becoming aware of any breach of security or unauthorized use of your account.</li>
        </ul>

        <h2>6. Intellectual Property</h2>
        <p>The Site and its original content, features, and functionality are and will remain the exclusive property of Indian Virasat and its licensors. The Site is protected by copyright, trademark, and other laws of India and foreign countries.</p>

        <h2>7. Limitation of Liability</h2>
        <p>In no event shall Indian Virasat, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential, or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from your access to or use of or inability to access or use the Services.</p>

        <h2>8. Governing Law</h2>
        <p>These Terms shall be governed and construed in accordance with the laws of India, without regard to its conflict of law provisions. Any disputes arising out of these Terms shall be subject to the exclusive jurisdiction of the courts located in Jaipur, Rajasthan, India.</p>

        <h2>9. Contact Information</h2>
        <p>Questions about the Terms of Service should be sent to us at <strong>support@indianvirasat.com</strong>.</p>

        <p style="margin-top:24px;font-size:13px;color:#999;"><em>Last updated: January 1, 2025</em></p>
    </div>
</main>
@endsection