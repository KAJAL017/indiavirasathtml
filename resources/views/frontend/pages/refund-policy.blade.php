@extends('frontend.layouts.app')

@section('title', 'Refund Policy - Indian Virasat')

@push('styles')
<style>
    .refund-main-iv {
        padding: 60px 0 80px;
        background: #fff;
    }
    .refund-wrap-iv {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .refund-head-iv {
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 0.08em;
        color: #222;
        margin: 0 0 32px;
        text-align: center;
    }
    .refund-wrap-iv h2 {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin: 28px 0 12px;
        letter-spacing: 0.04em;
    }
    .refund-wrap-iv p {
        font-size: 15px;
        color: #555;
        line-height: 1.8;
        margin: 0 0 16px;
    }
    .refund-wrap-iv ul {
        margin: 0 0 16px;
        padding-left: 24px;
    }
    .refund-wrap-iv ul li {
        font-size: 15px;
        color: #555;
        line-height: 1.8;
        margin-bottom: 6px;
    }
    .refund-address-iv {
        background: #fafafa;
        padding: 20px 24px;
        border-radius: 8px;
        margin: 24px 0;
    }
    .refund-address-iv p {
        margin: 0 0 4px;
        font-size: 14px;
    }
    @media (max-width: 768px) {
        .refund-head-iv { font-size: 24px; }
    }
</style>
@endpush

@section('content')
<main class="refund-main-iv">
    <div class="refund-wrap-iv">
        <h1 class="refund-head-iv">RETURN & REFUND POLICY</h1>

        <p>At Indian Virasat, we want you to be completely satisfied with your purchase. If you are not entirely happy with your order, we're here to help. Please read our return and refund policy carefully.</p>

        <h2>Eligibility for Returns</h2>
        <ul>
            <li>Items must be returned within <strong>7 days</strong> of delivery.</li>
            <li>Items must be unworn, unwashed, and in their original condition with all tags attached.</li>
            <li>Items must be returned in their original packaging.</li>
            <li>Custom-stitched or made-to-order items are not eligible for return.</li>
            <li>Intimate wear, accessories, and sale items are not eligible for return.</li>
        </ul>

        <h2>How to Initiate a Return</h2>
        <p>To initiate a return, please follow these steps:</p>
        <ul>
            <li>Contact our customer support team at <strong>support@indianvirasat.com</strong> or call us at <strong>+91 98765 43210</strong> within 7 days of receiving your order.</li>
            <li>Provide your order number and the reason for the return.</li>
            <li>Our team will guide you through the return process and provide a return authorization number.</li>
            <li>Pack the item securely and ship it to the address provided by our support team.</li>
        </ul>

        <h2>Return Shipping</h2>
        <p>Return shipping costs are the responsibility of the customer unless the item received was defective, damaged, or incorrect. In such cases, we will provide a prepaid return shipping label.</p>

        <p>We recommend using a trackable shipping service and purchasing shipping insurance. We cannot guarantee that we will receive your returned item.</p>

        <h2>Refund Process</h2>
        <p>Once your return is received and inspected, we will notify you via email about the approval or rejection of your refund. If approved, your refund will be processed as follows:</p>
        <ul>
            <li><strong>Prepaid Orders:</strong> Refund will be credited to your original payment method within 5-7 business days.</li>
            <li><strong>Cash on Delivery Orders:</strong> Refund will be processed to your bank account. Please provide your bank details to our support team.</li>
        </ul>

        <h2>Exchange Policy</h2>
        <p>If you wish to exchange an item for a different size or color, please contact us within 7 days of delivery. Exchanges are subject to availability. If the requested item is not available, a refund will be processed as per our refund policy.</p>

        <h2>Damaged or Defective Items</h2>
        <p>If you receive a damaged or defective item, please contact us immediately within 48 hours of delivery. Please provide clear photographs of the damage/defect along with your order number. We will arrange for a replacement or full refund at no additional cost.</p>

        <h2>Return Address</h2>
        <div class="refund-address-iv">
            <p><strong>Indian Virasat Returns Department</strong></p>
            <p>123 Ethnic Hub, 2nd Floor</p>
            <p>Jaipur, Rajasthan - 302001</p>
            <p>India</p>
            <p>Phone: +91 98765 43210</p>
        </div>

        <p style="margin-top:24px;font-size:13px;color:#999;"><em>Last updated: January 1, 2025</em></p>
    </div>
</main>
@endsection