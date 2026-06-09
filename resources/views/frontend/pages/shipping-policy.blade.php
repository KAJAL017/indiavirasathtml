@extends('frontend.layouts.app')

@section('title', 'Shipping Policy - Indian Virasat')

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
    .ship-table-iv {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0 32px;
        font-size: 14px;
    }
    .ship-table-iv th,
    .ship-table-iv td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    .ship-table-iv th {
        background: #fafafa;
        font-weight: 600;
        color: #333;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .ship-table-iv td {
        color: #555;
    }
    .ship-table-iv tr:last-child td {
        border-bottom: none;
    }
    @media (max-width: 768px) {
        .policy-head-iv { font-size: 24px; }
        .ship-table-iv { font-size: 13px; }
        .ship-table-iv th, .ship-table-iv td { padding: 10px 12px; }
    }
</style>
@endpush

@section('content')
<main class="policy-main-iv">
    <div class="policy-wrap-iv">
        <h1 class="policy-head-iv">SHIPPING POLICY</h1>

        <p>At Indian Virasat, we strive to deliver your orders as quickly and efficiently as possible. Please review our shipping policy for detailed information on delivery timeframes, costs, and processes.</p>

        <h2>Shipping Destinations</h2>
        <p>We currently ship to all locations within India. International shipping is available to select countries. Please contact our support team for international shipping availability and rates.</p>

        <h2>Shipping Rates & Delivery Estimates</h2>
        <table class="ship-table-iv">
            <thead>
                <tr>
                    <th>Order Value</th>
                    <th>Shipping Method</th>
                    <th>Estimated Delivery</th>
                    <th>Cost</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Below ₹499</td>
                    <td>Standard</td>
                    <td>5-7 Business Days</td>
                    <td>₹99</td>
                </tr>
                <tr>
                    <td>₹500 - ₹999</td>
                    <td>Standard</td>
                    <td>5-7 Business Days</td>
                    <td>₹49</td>
                </tr>
                <tr>
                    <td>₹1,000 and above</td>
                    <td>Standard</td>
                    <td>5-7 Business Days</td>
                    <td><strong>FREE</strong></td>
                </tr>
                <tr>
                    <td>Any Order Value</td>
                    <td>Express</td>
                    <td>2-3 Business Days</td>
                    <td>₹199</td>
                </tr>
            </tbody>
        </table>

        <h2>Order Processing</h2>
        <p>All orders are processed within 1-2 business days (excluding weekends and holidays) after receiving your order confirmation email. You will receive another notification when your order has shipped.</p>

        <p>During high-volume periods, such as festivals, sales, or new collection launches, processing times may be extended by 1-2 business days. We appreciate your patience during such times.</p>

        <h2>Order Tracking</h2>
        <p>Once your order is shipped, you will receive a tracking number via email and SMS. You can track your order using the tracking link provided or by logging into your account on our website.</p>

        <h2>Delivery Issues</h2>
        <ul>
            <li><strong>Incorrect Address:</strong> Please ensure your shipping address is complete and accurate. We are not responsible for packages delivered to incorrect addresses provided by the customer.</li>
            <li><strong>Failed Delivery Attempts:</strong> Our courier partners will attempt delivery up to 2 times. After two failed attempts, the package will be returned to us, and re-shipping charges may apply.</li>
            <li><strong>Delayed Delivery:</strong> While we strive to meet our delivery estimates, delays may occasionally occur due to unforeseen circumstances. We will keep you informed of any significant delays.</li>
            <li><strong>Lost Package:</strong> If your package is lost in transit, please contact us immediately. We will investigate and, if confirmed lost, arrange for a replacement or full refund.</li>
        </ul>

        <h2>Cash on Delivery (COD)</h2>
        <p>COD is available for most pin codes across India. Additional COD charges of ₹50 may apply for orders below ₹999. COD is not available for orders above ₹10,000.</p>

        <p style="margin-top:24px;font-size:13px;color:#999;"><em>Last updated: January 1, 2025</em></p>
    </div>
</main>
@endsection