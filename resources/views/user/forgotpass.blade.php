<form action="{{ route('otp-send') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Masukkan email Anda" required>
    <button type="submit">Kirim OTP</button>
</form>
