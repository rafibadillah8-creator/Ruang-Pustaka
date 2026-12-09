<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Ruang Pustaka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Tema bersama Ruang Baca Malam (terang/gelap) --}}
    
</head>
<body class="font-sans antialiased bg-[#F4F7F6] text-gray-900">

    <div class="flex min-h-screen">
        <!-- Left Pane (Ilustrasi) -->
        <div class="hidden lg:flex lg:w-1/2">
            @include('partials.auth-hero')
        </div>

        <!-- Right Pane (Form Side) -->
        <div class="rpd-pane w-full lg:w-1/2 flex flex-col justify-center items-center bg-[#F4F7F6] p-8 sm:p-12">
            @include('partials.auth-deco')
            <div class="rpd-form w-full max-w-[400px]">
                
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-[#1F2937] mb-2">Create an account</h2>
                    <p class="text-sm text-gray-500">Sign up to get started</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-[#1F2937] mb-1">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Your name"
                               class="w-full bg-white border border-gray-300 focus:border-[#2D5A27] rounded-lg px-4 py-2.5 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2D5A27]/20 transition">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#1F2937] mb-1">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               placeholder="your.email@address"
                               class="w-full bg-white border border-gray-300 focus:border-[#2D5A27] rounded-lg px-4 py-2.5 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2D5A27]/20 transition">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-[#1F2937] mb-1">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                   placeholder="Create a password"
                                   class="w-full bg-white border border-gray-300 focus:border-[#2D5A27] rounded-lg px-4 pr-11 py-2.5 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2D5A27]/20 transition">
                            <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-[#2D5A27] transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[#1F2937] mb-1">Confirm Password</label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                   placeholder="Repeat password"
                                   class="w-full bg-white border border-gray-300 focus:border-[#2D5A27] rounded-lg px-4 pr-11 py-2.5 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2D5A27]/20 transition">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-[#2D5A27] transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-[#1F3D1B] hover:bg-[#173014] text-white font-medium py-2.5 rounded-lg transition shadow-sm mt-6">
                        Sign Up
                    </button>
                </form>

                <script>
                    function togglePasswordVisibility(inputId, btn) {
                        var input = document.getElementById(inputId);
                        if (!input) return;
                        var isPassword = input.type === 'password';
                        input.type = isPassword ? 'text' : 'password';
                        btn.classList.toggle('text-[#2D5A27]', isPassword);
                        btn.classList.toggle('text-gray-400', !isPassword);
                    }
                </script>

 @include('partials.google-button')
                <p class="text-center text-sm text-gray-500 mt-8">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="font-medium text-[#2D5A27] hover:underline">Sign in</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>