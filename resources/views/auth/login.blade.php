<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Staff — Resto Kita</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#2D211B] px-4 py-10 antialiased">
    <div class="w-full max-w-md rounded-3xl border border-white/10 bg-[#FAF7F4] p-7 shadow-2xl sm:p-8">
        <div class="flex items-center justify-between">
            <x-brand-logo subtitle="Portal Staff Admin, Kasir & Dapur" />
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#6B4423] hover:underline">&larr; Beranda</a>
        </div>

        <h1 class="mt-6 text-xl font-bold text-[#2D211B]">Masuk ke Workspace Staff</h1>
        <p class="mt-1 text-sm text-[#6E5A4C]">Silakan login sesuai peran Admin, Kasir, atau Dapur.</p>

        @if($errors->any())
            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#6E5A4C]">Email Staff</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', match ($preferredRole) {
                        'admin' => 'admin@restokita.test',
                        'kitchen' => 'dapur@restokita.test',
                        'cashier' => 'kasir@restokita.test',
                        default => '',
                    }) }}"
                    required
                    autofocus
                    class="mt-1.5 w-full rounded-xl border border-[#DFD1C3] bg-white px-3.5 py-2.5 text-sm text-[#2D211B] focus:border-[#6B4423] focus:outline-none"
                    placeholder="kasir@restokita.test"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#6E5A4C]">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="mt-1.5 w-full rounded-xl border border-[#DFD1C3] bg-white px-3.5 py-2.5 text-sm text-[#2D211B] focus:border-[#6B4423] focus:outline-none"
                    placeholder="••••••••"
                >
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[#6E5A4C]">
                <input type="checkbox" name="remember" value="1" class="rounded border-[#DFD1C3] text-[#6B4423] focus:ring-[#6B4423]">
                Ingat sesi saya
            </label>

            <button type="submit" class="w-full rounded-xl bg-[#6B4423] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#4E3018]">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 rounded-2xl border border-[#E8DDD1] bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7565]">Akun Demo Cepat (Password: <code class="font-mono text-[#6B4423]">password</code>)</p>
            <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-3">
                <button
                    type="button"
                    onclick="fillDemo('admin@restokita.test')"
                    class="rounded-xl border border-[#DFD1C3] bg-[#FAF7F4] px-3 py-2 text-left text-xs transition hover:border-[#6B4423]"
                >
                    <span class="block font-bold text-[#2D211B]">Role Admin</span>
                    <span class="text-[#6E5A4C]">admin@restokita.test</span>
                </button>
                <button
                    type="button"
                    onclick="fillDemo('kasir@restokita.test')"
                    class="rounded-xl border border-[#DFD1C3] bg-[#FAF7F4] px-3 py-2 text-left text-xs transition hover:border-[#6B4423]"
                >
                    <span class="block font-bold text-[#2D211B]">Role Kasir</span>
                    <span class="text-[#6E5A4C]">kasir@restokita.test</span>
                </button>
                <button
                    type="button"
                    onclick="fillDemo('dapur@restokita.test')"
                    class="rounded-xl border border-[#2D211B] bg-[#2D211B] px-3 py-2 text-left text-xs text-white transition hover:bg-[#1E1511]"
                >
                    <span class="block font-bold text-amber-300">Role Dapur</span>
                    <span class="text-stone-300">dapur@restokita.test</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>
