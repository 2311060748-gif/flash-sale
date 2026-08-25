<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Flash Sale</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center px-4">
    <main class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <h1 class="text-2xl font-bold mb-2">Đăng nhập</h1>
        <p class="text-slate-400 mb-6">Truy cập bảng điều khiển Flash Sale của bạn.</p>

        @if(session('success'))
            <div class="mb-4 rounded-lg border border-emerald-500/30 bg-emerald-500/10 p-3 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-lg border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-300">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm text-slate-300 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 outline-none focus:border-orange-500">
            </div>
            <div>
                <label for="password" class="block text-sm text-slate-300 mb-1">Mật khẩu</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 outline-none focus:border-orange-500">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-400">
                <input type="checkbox" name="remember" value="1" class="accent-orange-500"> Ghi nhớ đăng nhập
            </label>
            <button type="submit" class="w-full rounded-lg bg-orange-600 px-4 py-2.5 font-semibold hover:bg-orange-500">Đăng nhập</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-400">Chưa có tài khoản? <a href="{{ route('register') }}" class="text-orange-400 hover:underline">Đăng ký ngay</a></p>
    </main>
</body>
</html>
