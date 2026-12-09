<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Staff — Resto Kita</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#073D2B] px-4 py-10 antialiased">
    <div class="w-full max-w-md rounded-3xl border border-white/10 bg-[#FFF0CE] p-7 shadow-2xl sm:p-8">
        <div class="flex items-center justify-between">
            <x-brand-logo subtitle="Portal Staff Admin, Kasir & Dapur" />
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#FF5A0A] hover:underline">&larr; Beranda</a>
        </div>

        <h1 class="mt-6 text-xl font-bold text-[#073D2B]">Masuk ke Workspace Staff</h1>
        <p class="mt-1 text-sm text-[#5D5B4B]">Silakan login sesuai peran Admin, Kasir, atau Dapur.</p>

        @if($errors->any())
            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Email Staff</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="mt-1.5 w-full rounded-xl border border-[#D7C18F] bg-white px-3.5 py-2.5 text-sm text-[#073D2B] focus:border-[#FF5A0A] focus:outline-none"
                    placeholder="nama@email.com"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="mt-1.5 w-full rounded-xl border border-[#D7C18F] bg-white px-3.5 py-2.5 text-sm text-[#073D2B] focus:border-[#FF5A0A] focus:outline-none"
                    placeholder="••••••••"
                >
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[#5D5B4B]">
                <input type="checkbox" name="remember" value="1" class="rounded border-[#D7C18F] text-[#FF5A0A] focus:ring-[#FF5A0A]">
                Ingat sesi saya
            </label>

            <button type="submit" class="w-full rounded-xl bg-[#FF5A0A] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#D94800]">
                Masuk Sekarang
            </button>
        </form>

    </div>
</body>
</html>
