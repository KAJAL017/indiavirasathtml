@extends('frontend.layouts.app')

@section('title', 'Verify Your Email - Indian Virasat')

@push('styles')
<style>
    .verify-main-iv {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
        background: #fafafa;
    }
    .verify-box-iv {
        background: #fff;
        border-radius: 12px;
        padding: 48px 40px;
        max-width: 440px;
        width: 100%;
        box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        text-align: center;
    }
    .verify-box-iv h1 {
        font-size: 24px;
        font-weight: 600;
        color: #222;
        margin: 0 0 12px;
        letter-spacing: 0.04em;
    }
    .verify-box-iv p {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
        margin: 0 0 24px;
    }
    .verify-email-iv {
        font-weight: 600;
        color: #333;
    }
    .verify-code-wrap-iv {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    .verify-code-input-iv {
        width: 48px;
        height: 56px;
        border: 2px solid #ddd;
        border-radius: 8px;
        text-align: center;
        font-size: 22px;
        font-weight: 600;
        outline: none;
        transition: border-color 0.2s;
    }
    .verify-code-input-iv:focus {
        border-color: #e96894;
    }
    .verify-submit-iv {
        width: 100%;
        padding: 14px;
        background: #e96894;
        color: #fff;
        border: none;
        border-radius: 100px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        letter-spacing: 0.05em;
        transition: background 0.2s;
    }
    .verify-submit-iv:hover { background: #d4527e; }
    .verify-resend-iv {
        display: block;
        margin-top: 16px;
        font-size: 13px;
        color: #888;
        text-decoration: none;
    }
    .verify-resend-iv:hover { color: #e96894; }
    .verify-error-iv {
        color: #e74c3c;
        font-size: 13px;
        margin-top: 12px;
        display: none;
    }
    .verify-success-iv {
        color: #27ae60;
        font-size: 14px;
        margin-top: 12px;
        display: none;
    }
</style>
@endpush

@section('content')
<main class="verify-main-iv">
    <div class="verify-box-iv">
        <h1>Verify Your Email</h1>
        <p>We've sent a 4-digit verification code to<br><span class="verify-email-iv">user@example.com</span></p>

        <div class="verify-code-wrap-iv" id="otpInputs">
            <input type="text" class="verify-code-input-iv" maxlength="1" inputmode="numeric" pattern="[0-9]" oninput="otpInput(this)">
            <input type="text" class="verify-code-input-iv" maxlength="1" inputmode="numeric" pattern="[0-9]" oninput="otpInput(this)">
            <input type="text" class="verify-code-input-iv" maxlength="1" inputmode="numeric" pattern="[0-9]" oninput="otpInput(this)">
            <input type="text" class="verify-code-input-iv" maxlength="1" inputmode="numeric" pattern="[0-9]" oninput="otpInput(this)">
        </div>

        <button class="verify-submit-iv" onclick="verifyOTP()">VERIFY</button>
        <div class="verify-error-iv" id="verifyError">Invalid code. Please try again.</div>
        <div class="verify-success-iv" id="verifySuccess">Email verified successfully! Redirecting...</div>

        <a href="#" class="verify-resend-iv" onclick="resendOTP(event)">Didn't receive the code? Resend</a>
    </div>
</main>
@endsection

@push('scripts')
<script>
function otpInput(el) {
    el.value = el.value.replace(/[^0-9]/g, '');
    if (el.value && el.nextElementSibling) {
        el.nextElementSibling.focus();
    }
}

function verifyOTP() {
    var inputs = document.querySelectorAll('.verify-code-input-iv');
    var code = '';
    inputs.forEach(function(inp) { code += inp.value; });
    if (code.length !== 4) return;

    document.getElementById('verifyError').style.display = 'none';
    document.getElementById('verifySuccess').style.display = 'block';
    setTimeout(function() {
        window.location.href = '{{ route("frontend.home") }}';
    }, 1500);
}

function resendOTP(e) {
    e.preventDefault();
    alert('A new code has been sent to your email.');
}
</script>
@endpush
