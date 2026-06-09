@extends('frontend.layouts.app')

@section('title', 'Privacy Policy - Indian Virasat')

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
        <h1 class="policy-head-iv">PRIVACY POLICY</h1>

        <p>This Privacy Policy describes how Indian Virasat ("we," "us," or "our") collects, uses, and discloses your personal information when you visit, use our services, or make a purchase from indianvirasat.com (the "Site") or otherwise communicate with us (collectively, the "Services").</p>

        <p>By using and accessing the Services, you agree to the collection, use, and disclosure of your information as described in this Privacy Policy. If you do not agree, please do not use or access the Services.</p>

        <h2>Changes to This Privacy Policy</h2>
        <p>We may update this Privacy Policy from time to time to reflect changes to our practices or for other operational, legal, or regulatory reasons. We will post the revised Privacy Policy on the Site and update the "Last updated" date.</p>

        <h2>How We Collect and Use Your Personal Information</h2>
        <p>To provide the Services, we collect personal information about you from a variety of sources. The information that we collect and use varies depending on how you interact with us.</p>

        <p>In addition to the specific uses set out below, we may use information we collect about you to communicate with you, provide the Services, comply with any applicable legal obligations, enforce any applicable terms of service, and to protect or defend the Services, our rights, and the rights of our users or others.</p>

        <h2>What Personal Information We Collect</h2>
        <p>The types of personal information we obtain about you depends on how you interact with our Site and use our Services. When we use the term "personal information," we are referring to information that identifies, relates to, describes, or can be associated with you.</p>

        <ul>
            <li><strong>Contact Information:</strong> including your name, email address, phone number, and shipping/billing address.</li>
            <li><strong>Order Information:</strong> including billing address, shipping address, payment confirmation, email address, and phone number.</li>
            <li><strong>Account Information:</strong> including your username, password, security questions, and other registration information.</li>
            <li><strong>Shopping Information:</strong> including the items you view, add to cart, or add to your wishlist.</li>
            <li><strong>Customer Support Information:</strong> including the information you choose to include in communications with us.</li>
        </ul>

        <h2>How We Use Your Personal Information</h2>
        <ul>
            <li><strong>Providing Products and Services:</strong> We use your personal information to provide you with the Services, including processing payments, fulfilling orders, and sending notifications related to your account and purchases.</li>
            <li><strong>Marketing and Advertising:</strong> We use your personal information for marketing and promotional purposes, such as sending marketing communications by email and showing you advertisements for products or services.</li>
            <li><strong>Security and Fraud Prevention:</strong> We use your personal information to detect, investigate, or take action regarding possible fraudulent, illegal, or malicious activity.</li>
            <li><strong>Communicating with You:</strong> We use your personal information to provide you with customer support and improve our Services.</li>
        </ul>

        <h2>Disclosure of Personal Information</h2>
        <p>In certain circumstances, we may disclose your personal information to third parties for legitimate purposes. Such circumstances may include:</p>
        <ul>
            <li>With vendors or other third parties who perform services on our behalf (e.g., payment processing, shipping, data analytics).</li>
            <li>When you direct, request us, or otherwise consent to our disclosure of certain information to third parties.</li>
            <li>To comply with any applicable legal obligations.</li>
        </ul>

        <h2>Contact</h2>
        <p>Should you have any questions about our privacy practices or this Privacy Policy, please email us at <strong>support@indianvirasat.com</strong> or contact us at the address mentioned on our Contact Us page.</p>

        <p style="margin-top:24px;font-size:13px;color:#999;"><em>Last updated: January 1, 2025</em></p>
    </div>
</main>
@endsection