<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Flash Sale</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center px-4">
    <main class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <h1 class="text-2xl font-bold mb-2">Tạo tài khoản</h1>
        <p class="text-slate-400 mb-6">Đăng ký để sử dụng hệ thống Flash Sale.</p>

        @if($errors->any())
            <div class="mb-4 rounded-lg border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm text-slate-300 mb-1">Họ tên</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 outline-none focus:border-orange-500">
            </div>
            <div>
                <label for="email" class="block text-sm text-slate-300 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 outline-none focus:border-orange-500">
            </div>
            <div>
                <label for="password" class="block text-sm text-slate-300 mb-1">Mật khẩu</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 outline-none focus:border-orange-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm text-slate-300 mb-1">Nhập lại mật khẩu</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 outline-none focus:border-orange-500">
            </div>
            <button type="submit" class="w-full rounded-lg bg-orange-600 px-4 py-2.5 font-semibold hover:bg-orange-500">Đăng ký</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-400">Đã có tài khoản? <a href="{{ route('login') }}" class="text-orange-400 hover:underline">Đăng nhập</a></p>
    </main>
</body>
</html>
