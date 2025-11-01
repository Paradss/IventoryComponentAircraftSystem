@extends('layouts.otp')

@section('title', 'OTP Verification')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 500px;">
        <div class="card-body text-center">
            <h4 class="card-title">OTP Verification</h4>
            <p class="card-title-desc">Enter the 6-digit code sent to your email.</p>

            <form action="/otp-verify" method="post">
                @csrf
                <div class="d-flex justify-content-center gap-2 my-4">
                    @for ($i = 1; $i <= 6; $i++)
                        <input type="text" maxlength="1" name="otp[]" class="form-control otp-input text-center" required>
                    @endfor
                </div>

                <div class="modal-footer mb-2 justify-content-center border-0">
                    <form action="{{ route('otp-send') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('otp_email') }}">
                        <button type="submit" class="btn btn-link">Kirim Ulang Kode</button>
                    </form>
                    <button type="submit" class="btn btn-primary px-4">Verify</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        .otp-input {
            width: 55px;
            height: 60px;
            font-size: 24px;
            border: 2px solid #ccc;
            border-radius: 8px;
        }

        .otp-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px #007bff;
        }
    </style>
@endpush

@push('script')
    <script>
        // Auto move to next input
        document.querySelectorAll('.otp-input').forEach((input, index, inputs) => {
            input.addEventListener('input', function () {
                if (this.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === "Backspace" && !this.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    </script>
@endpush
