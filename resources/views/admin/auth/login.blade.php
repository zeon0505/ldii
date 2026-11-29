<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — DPD LDII Wonogiri</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-ldii.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo-ldii.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen gradient-teal flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        {{-- Logo & Header --}}
        <div class="text-center mb-8" data-aos="fade-down">
            <div class="w-20 h-20 flex items-center justify-center mx-auto mb-4">
                <img src="{{ asset('assets/logo-ldii.png') }}" alt="Logo LDII" class="w-full h-full object-contain">
            </div>
            <h1 class="text-white text-3xl font-extrabold">Admin Panel</h1>
            <p class="text-teal-200 mt-1 text-sm">DPD LDII Kabupaten Wonogiri</p>
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-3xl shadow-2xl p-8" data-aos="fade-up">
            <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">🔐 Masuk ke Dashboard</h2>

            @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">📧 Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           required autofocus
                           placeholder="admin@ldii.com"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 focus:outline-none focus:border-teal-500 transition-colors">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">🔑 Password</label>
                    <input type="password" id="password" name="password"
                           required
                           placeholder="••••••••"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 focus:outline-none focus:border-teal-500 transition-colors">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" class="rounded border-gray-300 text-teal-600">
                    <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                </div>

                <button type="submit"
                        class="w-full gradient-teal text-white font-bold py-3 rounded-xl hover:opacity-90 transition-opacity shadow-lg hover:shadow-xl active:scale-95">
                    Masuk →
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-teal-600 text-sm hover:text-teal-800 font-medium">
                    ← Kembali ke Website
                </a>
            </div>
        </div>

        <p class="text-center text-teal-300 text-xs mt-6">
            &copy; {{ date('Y') }} DPD LDII Kabupaten Wonogiri
        </p>
    </div>
</body>
</html>

