<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-[#1F2937] mb-2">Verifikasi Email</h2>
            <p class="text-sm text-gray-500">
                Masukkan kode OTP 6 digit yang telah dikirim ke <strong class="text-[#1F2937]">{{ $email }}</strong>
            </p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.otp.verify') }}" class="space-y-4">
            @csrf

            <div>
                <label for="otp" class="block text-sm font-medium text-[#1F2937] mb-1">Kode OTP (6 Digit)</label>
                <input id="otp" type="text" name="otp" inputmode="numeric" maxlength="6" required autofocus
                       placeholder="Contoh: 123456"
                       class="w-full bg-white border border-gray-300 focus:border-[#2D5A27] rounded-lg px-4 py-2.5 text-center text-lg tracking-widest font-bold placeholder:text-gray-400 placeholder:font-normal placeholder:tracking-normal focus:outline-none focus:ring-2 focus:ring-[#2D5A27]/20 transition">
            </div>

            <button type="submit"
                    class="w-full bg-[#1F3D1B] hover:bg-[#173014] text-white font-medium py-2.5 rounded-lg transition shadow-sm mt-2">
                Verifikasi &amp; Buat Akun
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between text-sm text-gray-600">
            <form method="POST" action="{{ route('register.otp.resend') }}">
                @csrf
                <button type="submit" class="text-[#2D5A27] font-medium hover:underline">
                    Kirim ulang kode OTP
                </button>
            </form>
            <a href="{{ route('register') }}" class="text-gray-500 hover:underline">Ganti email</a>
        </div>
    </div>
</x-guest-layout>
