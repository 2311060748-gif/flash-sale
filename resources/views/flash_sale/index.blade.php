<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo Flash Sale Mới - Laravel Testing Workbench</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #090d16;
            color: #f8fafc;
        }
        .bg-glow {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 1200px;
            height: 500px;
            background: radial-gradient(circle at 50% 20%, rgba(239, 68, 68, 0.15) 0%, rgba(249, 115, 22, 0.08) 40%, rgba(9, 13, 22, 0) 70%);
            pointer-events: none;
            z-index: 0;
        }
        .glass-card {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-card-glow {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(249, 115, 22, 0.25);
            box-shadow: 0 20px 50px -10px rgba(239, 68, 68, 0.15);
        }
        .input-dark {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #f8fafc;
            transition: all 0.2s ease-in-out;
        }
        .input-dark:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
            background: rgba(15, 23, 42, 1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #ef4444 0%, #f97316 50%, #fbbf24 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #ea580c 100%);
            box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.4);
            transition: all 0.2s ease;
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #dc2626 0%, #c2410c 100%);
            transform: translateY(-1px);
            box-shadow: 0 15px 30px -5px rgba(239, 68, 68, 0.5);
        }
        .btn-gradient:active {
            transform: translateY(0);
        }
    </style>
</head>
<body class="min-h-screen relative pb-20 overflow-x-hidden">
    <!-- Ambient Background Glow -->
    <div class="bg-glow"></div>

    <!-- Header -->
    <header class="border-b border-slate-800/80 bg-slate-900/70 sticky top-0 z-50 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3.5">
                <div class="w-11 h-11 rounded-2xl btn-gradient flex items-center justify-center text-white font-extrabold text-2xl shadow-lg">
                    ⚡
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight flex items-center gap-2.5">
                        <span class="gradient-text">Tạo Flash Sale Mới</span>
                        <span class="px-3 py-0.5 rounded-full text-[11px] font-bold bg-orange-500/10 text-orange-400 border border-orange-500/30 uppercase tracking-wider">Design Standard</span>
                    </h1>
                    <p class="text-xs text-slate-400">Kiểm thử cấu hình chiến dịch Flash Sale & Tồn kho sản phẩm</p>
                </div>
            </div>

            <!-- Header Actions -->
            <div class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                <a href="#test-section" class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 transition">
                    🧪 Form Mua Test & Batch
                </a>
                <form action="{{ route('flash-sale.reset') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn reset toàn bộ số lượng tồn kho và dọn dẹp các đơn hàng test?')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 transition">
                        <span>🔄 Reset Dữ Liệu Test</span>
                    </button>
                </form>
                @auth
                    <span class="hidden lg:inline text-xs text-slate-400">Xin chào, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 transition">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 transition">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-xs font-semibold rounded-xl bg-orange-600 hover:bg-orange-500 text-white transition">
                        Đăng ký
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 space-y-10 relative z-10">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-between shadow-lg backdrop-blur-md">
                <div class="flex items-center gap-3">
                    <span class="text-xl">⚡</span>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-white text-sm">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 flex items-center justify-between shadow-lg backdrop-blur-md">
                <div class="flex items-center gap-3">
                    <span class="text-xl">❌</span>
                    <span class="font-semibold text-sm">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-white text-sm">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-300 space-y-2 shadow-lg backdrop-blur-md">
                <div class="font-bold text-sm flex items-center gap-2">
                    <span>⚠️</span> Thông tin chưa hợp lệ:
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-amber-200">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- MAIN HERO SECTION: FORM TẠO FLASH SALE MỚI (CHÍNH) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT: THE REDESIGNED FORM (7 COLUMNS) -->
            <div class="lg:col-span-7 glass-card-glow rounded-3xl p-8 relative overflow-hidden">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/20 text-orange-400 border border-orange-500/30 flex items-center justify-center font-black text-base shadow-inner">
                            1
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-100 flex items-center gap-2">
                                Form Thiết Lập Flash Sale
                            </h2>
                            <p class="text-xs text-slate-400">Điền thông tin chi tiết để tạo sản phẩm Flash Sale mới vào đợt giảm giá</p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        Live Preview Ready
                    </span>
                </div>

                <!-- Presets Bar (Nút nhập nhanh) -->
                <div class="mb-6 bg-slate-900/60 rounded-2xl p-3 border border-slate-800">
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                        <span>⚡ Nhập nhanh mẫu dữ liệu test:</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="applyPreset('iPhone 15 Pro Max 256GB', 30000000, 19990000, 10)" 
                            class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-orange-500/20 hover:border-orange-500/40 text-xs text-slate-300 hover:text-orange-300 border border-slate-700 transition">
                            📱 iPhone 15 Pro Max
                        </button>
                        <button type="button" onclick="applyPreset('AirPods Pro Gen 2', 6000000, 3890000, 25)" 
                            class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-orange-500/20 hover:border-orange-500/40 text-xs text-slate-300 hover:text-orange-300 border border-slate-700 transition">
                            🎧 AirPods Pro 2
                        </button>
                        <button type="button" onclick="applyPreset('MacBook Air M3 16GB', 28000000, 22490000, 5)" 
                            class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-orange-500/20 hover:border-orange-500/40 text-xs text-slate-300 hover:text-orange-300 border border-slate-700 transition">
                            💻 MacBook Air M3
                        </button>
                        <button type="button" onclick="applyPreset('Bàn Phím Cơ Wireless RGB', 1800000, 890000, 30)" 
                            class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-orange-500/20 hover:border-orange-500/40 text-xs text-slate-300 hover:text-orange-300 border border-slate-700 transition">
                            ⌨️ Bàn phím cơ
                        </button>
                    </div>
                </div>

                <!-- Form Body -->
                <form id="form-create-flash-sale" action="{{ route('flash-sale.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- 1. Tên Sản Phẩm -->
                    <div>
                        <label for="input_product_name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 flex justify-between">
                            <span>Tên Sản Phẩm Flash Sale <span class="text-orange-500">*</span></span>
                            <span class="text-[11px] text-slate-500 font-normal">Bắt buộc</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="input_product_name" name="product_name" required 
                                placeholder="Ví dụ: iPhone 15 Pro Max 256GB - VN/A" 
                                value="{{ old('product_name') }}"
                                class="input-dark w-full px-4 py-3.5 rounded-2xl text-sm placeholder-slate-600 pl-11">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-lg">📦</span>
                        </div>
                    </div>

                    <!-- 2. Giá Gốc & Giá Flash Sale -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="input_original_price" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                                Giá Niêm Yết / Giá Gốc (VNĐ) <span class="text-orange-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="input_original_price" name="original_price" required step="1000" min="0"
                                    placeholder="30000000" 
                                    value="{{ old('original_price', 30000000) }}"
                                    class="input-dark w-full px-4 py-3.5 rounded-2xl text-sm placeholder-slate-600 pl-11">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-bold text-sm">₫</span>
                            </div>
                        </div>

                        <div>
                            <label for="input_flash_price" class="block text-xs font-bold text-orange-400 uppercase tracking-wider mb-2 flex justify-between">
                                <span>Giá Flash Sale (VNĐ) <span class="text-orange-500">*</span></span>
                                <span id="discount-badge-preview" class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-500/20 text-orange-300 border border-orange-500/30">Giảm 33%</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="input_flash_price" name="flash_price" required step="1000" min="0"
                                    placeholder="19990000" 
                                    value="{{ old('flash_price', 19990000) }}"
                                    class="input-dark w-full px-4 py-3.5 rounded-2xl text-sm text-orange-300 font-bold placeholder-slate-600 pl-11 border-orange-500/40">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-orange-500 font-bold text-sm">⚡</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Số Lượng Tồn Kho Test (Stock) -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="input_stock" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                                Số Lượng Tồn Kho Kiểm Thử (Stock) <span class="text-orange-500">*</span>
                            </label>
                            <span class="text-xs text-slate-400 font-medium" id="stock-hint">Ban đầu: 10 sản phẩm</span>
                        </div>
                        <div class="relative">
                            <input type="number" id="input_stock" name="stock" required min="1" 
                                placeholder="10" 
                                value="{{ old('stock', 10) }}"
                                class="input-dark w-full px-4 py-3.5 rounded-2xl text-sm placeholder-slate-600 pl-11">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-lg">🎯</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1.5">Số lượng này sẽ được trừ dần khi thực hiện đặt mua thử nghiệm.</p>
                    </div>

                    <!-- 4. Thời Gian Bắt Đầu & Kết Thúc (Optional Shortcuts) -->
                    <div class="bg-slate-900/60 rounded-2xl p-4 border border-slate-800 space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                                <span>⏰ Cấu hình Thời gian Flash Sale</span>
                                <span class="text-[10px] font-normal text-slate-500 lowercase">(tùy chọn)</span>
                            </label>

                            <!-- Shortcuts -->
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="setStartTimeNow()" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-[11px] text-slate-300 border border-slate-700 transition">
                                    Bắt đầu ngay
                                </button>
                                <button type="button" onclick="setEndTimeHours(24)" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-[11px] text-slate-300 border border-slate-700 transition">
                                    +24 Giờ
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="input_start_time" class="block text-[11px] font-semibold text-slate-400 mb-1">Thời gian bắt đầu</label>
                                <input type="datetime-local" id="input_start_time" name="start_time" 
                                    value="{{ old('start_time') }}"
                                    class="input-dark w-full px-3 py-2.5 rounded-xl text-xs">
                            </div>
                            <div>
                                <label for="input_end_time" class="block text-[11px] font-semibold text-slate-400 mb-1">Thời gian kết thúc</label>
                                <input type="datetime-local" id="input_end_time" name="end_time" 
                                    value="{{ old('end_time') }}"
                                    class="input-dark w-full px-3 py-2.5 rounded-xl text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-4 px-6 btn-gradient text-white font-extrabold text-base rounded-2xl shadow-xl flex items-center justify-center gap-3 tracking-wide">
                        <span class="text-xl">⚡</span>
                        <span>TẠO SẢN PHẨM FLASH SALE MỚI</span>
                    </button>
                </form>
            </div>

            <!-- RIGHT: LIVE PRODUCT CARD PREVIEW (5 COLUMNS) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Preview Header Badge -->
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider flex items-center gap-2">
                        <span>👁️ Xem Trước Thẻ Flash Sale</span>
                        <span class="px-2 py-0.5 rounded text-[10px] bg-orange-500/20 text-orange-400 font-bold border border-orange-500/30">Realtime UI</span>
                    </h3>
                    <span class="text-xs text-slate-400">Khách hàng sẽ nhìn thấy</span>
                </div>

                <!-- Interactive Flash Sale Card Component -->
                <div class="glass-card rounded-3xl p-6 border-orange-500/30 relative overflow-hidden group hover:border-orange-500/50 transition duration-300 shadow-2xl">
                    
                    <!-- Flash Sale Banner Header -->
                    <div class="bg-gradient-to-r from-red-600 via-orange-600 to-amber-600 rounded-2xl p-3.5 mb-5 flex items-center justify-between text-white shadow-lg">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl animate-bounce">⚡</span>
                            <div>
                                <div class="font-extrabold text-sm tracking-wide uppercase">FLASH SALE CỰC SỐC</div>
                                <div class="text-[10px] text-orange-100 font-medium">Số lượng có hạn • Mua ngay</div>
                            </div>
                        </div>
                        <!-- Live Discount Tag -->
                        <div id="preview-discount-tag" class="bg-yellow-400 text-red-900 font-black text-sm px-3 py-1 rounded-xl shadow">
                            -33%
                        </div>
                    </div>

                    <!-- Product Image Mock & Title -->
                    <div class="space-y-4">
                        <div class="w-full h-44 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/80 flex flex-col items-center justify-center relative overflow-hidden p-4 group-hover:border-orange-500/30 transition">
                            <div class="text-5xl mb-2 transition transform group-hover:scale-110 duration-300" id="preview-icon">📱</div>
                            <span id="preview-category" class="text-[10px] font-bold text-slate-400 bg-slate-800/80 px-2.5 py-1 rounded-full border border-slate-700">Công Nghệ / Flash Deal</span>
                        </div>

                        <!-- Product Name -->
                        <h4 id="preview-title" class="text-base font-extrabold text-white line-clamp-2 leading-snug">
                            iPhone 15 Pro Max 256GB - VN/A
                        </h4>

                        <!-- Price Section -->
                        <div class="bg-slate-900/80 rounded-2xl p-4 border border-slate-800 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-slate-400 font-medium">Giá Flash Sale:</div>
                                <div id="preview-flash-price" class="text-xl font-black text-orange-400 tracking-tight">
                                    19.990.000 ₫
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-[11px] text-slate-400 font-medium">Giá niêm yết:</div>
                                <div id="preview-original-price" class="text-xs text-slate-400 line-through font-semibold">
                                    30.000.000 ₫
                                </div>
                            </div>
                        </div>

                        <!-- Stock Progress Bar -->
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span class="text-slate-300 flex items-center gap-1">
                                    <span>🔥 Tồn kho đợt này:</span>
                                </span>
                                <span id="preview-stock-text" class="text-orange-400 font-bold">10 / 10 sản phẩm</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-3 p-0.5 overflow-hidden border border-slate-700">
                                <div id="preview-stock-bar" class="bg-gradient-to-r from-red-500 to-orange-500 h-full rounded-full transition-all duration-500" style="width: 100%;"></div>
                            </div>
                        </div>

                        <!-- Time & Status Tag -->
                        <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between text-xs">
                            <span class="text-slate-400 flex items-center gap-1">
                                <span>⏳ Thời gian:</span>
                                <span id="preview-time-status" class="text-emerald-400 font-semibold">Đang diễn ra</span>
                            </span>
                            <span class="text-emerald-400 font-bold px-2 py-0.5 rounded bg-emerald-500/10 border border-emerald-500/20 text-[11px]">
                                Sẵn sàng mở bán
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="glass-card rounded-2xl p-5 border-slate-800 text-xs text-slate-400 space-y-2">
                    <div class="font-bold text-slate-200 flex items-center gap-1.5">
                        <span>💡 Mẹo Kiểm Thử Form:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-slate-400">
                        <li>Sử dụng các nút <strong>Nhập nhanh mẫu</strong> để điền sẵn dữ liệu chuẩn.</li>
                        <li>Sau khi bấm <strong>TẠO SẢN PHẨM</strong>, bạn có thể cuộn xuống dùng Form Đặt Mua hoặc Mô Phỏng Loạt để test trừ tồn kho.</li>
                    </ul>
                </div>
            </div>

        </section>

        <!-- SECONDARY SECTION: THỬ NGHIỆM ĐẶT MUA VÀ BẢNG DỮ LIỆU -->
        <section id="test-section" class="pt-10 border-t border-slate-800/80 space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-200 flex items-center gap-2">
                        <span>🧪 Form Thử Nghiệm Mua & Mô Phỏng Tải</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-slate-700 font-normal">Test Execution Workbench</span>
                    </h2>
                    <p class="text-xs text-slate-400">Thực hiện đặt mua thử nghiệm 1 đơn hoặc chạy stress test hàng loạt đồng thời</p>
                </div>
            </div>

            <!-- Forms Grid: Form 2 & Form 3 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Form 2: Mua 1 lượt -->
                <div class="glass-card rounded-3xl p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-extrabold text-sm border border-emerald-500/30">2</div>
                        <div>
                            <h3 class="text-base font-bold text-slate-100">Form 2: Đặt Mua Thử Nghiệm (1 Lượt)</h3>
                            <p class="text-xs text-slate-400">Gửi 1 đơn hàng test để kiểm tra trừ tồn kho</p>
                        </div>
                    </div>

                    @if($flashSales->isEmpty())
                        <div class="text-center py-10 text-slate-500 bg-slate-900/40 rounded-2xl border border-slate-800">
                            <p class="text-sm">Chưa có sản phẩm Flash Sale nào trong hệ thống.</p>
                            <p class="text-xs mt-1 text-slate-600">Vui lòng tạo sản phẩm ở Form 1 phía trên.</p>
                        </div>
                    @else
                        <form id="form-test-buy" action="{{ route('flash-sale.buy') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Chọn Sản phẩm Flash Sale *</label>
                                <select name="flash_sale_id" required class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-200">
                                    @foreach($flashSales as $sale)
                                        <option value="{{ $sale->id }}">
                                            #{{ $sale->id }} - {{ $sale->product_name }} (Tồn: {{ $sale->stock }}/{{ $sale->initial_stock }}) - {{ number_format($sale->flash_price) }}đ
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tên khách hàng test *</label>
                                    <input type="text" name="customer_name" required value="Nguyen Van A" 
                                        class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Số lượng đặt mua *</label>
                                    <input type="number" name="quantity" required min="1" value="1" 
                                        class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                                <span>🛍️ Gửi Đơn Đặt Mua (1 Lượt)</span>
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Form 3: Stress Test Batch -->
                <div class="glass-card rounded-3xl p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center font-extrabold text-sm border border-amber-500/30">3</div>
                        <div>
                            <h3 class="text-base font-bold text-slate-100">Form 3: Mô Phỏng Mua Loạt (Stress Test)</h3>
                            <p class="text-xs text-slate-400">Kiểm tra tranh chấp kho khi có N requests đồng thời</p>
                        </div>
                    </div>

                    @if($flashSales->isEmpty())
                        <div class="text-center py-10 text-slate-500 bg-slate-900/40 rounded-2xl border border-slate-800">
                            <p class="text-sm">Chưa có sản phẩm Flash Sale nào.</p>
                        </div>
                    @else
                        <form id="form-simulate-batch" action="{{ route('flash-sale.simulate') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Chọn Sản phẩm thử nghiệm *</label>
                                <select name="flash_sale_id" required class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-200">
                                    @foreach($flashSales as $sale)
                                        <option value="{{ $sale->id }}">
                                            #{{ $sale->id }} - {{ $sale->product_name }} (Kho còn: {{ $sale->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Số lượt mua đồng thời *</label>
                                    <input type="number" name="order_count" required min="1" max="50" value="15" 
                                        class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Số lượng mua / đơn *</label>
                                    <input type="number" name="buy_qty" required min="1" value="1" 
                                        class="input-dark w-full px-3.5 py-2.5 rounded-xl text-xs">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 px-4 bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                                <span>🚀 Chạy Stress Test Mô Phỏng N Requests</span>
                            </button>
                        </form>
                    @endif
                </div>

            </div>

            <!-- Tables Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-4">
                
                <!-- Table 1: Flash Sale Products List -->
                <div class="glass-card rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-200 flex items-center gap-2">
                            <span>📦</span>
                            <span>Danh Sách Sản Phẩm Flash Sale</span>
                        </h3>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-slate-700 font-medium">
                            Tổng: {{ $flashSales->count() }}
                        </span>
                    </div>

                    @if($flashSales->isEmpty())
                        <div class="text-center py-8 text-slate-500 text-xs">
                            Chưa có dữ liệu sản phẩm.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs text-slate-300">
                                <thead class="bg-slate-900/80 uppercase text-[10px] text-slate-400 border-b border-slate-800">
                                    <tr>
                                        <th class="p-3">ID</th>
                                        <th class="p-3">Sản phẩm</th>
                                        <th class="p-3">Giá Gốc / Flash</th>
                                        <th class="p-3 text-center">Tồn Kho</th>
                                        <th class="p-3 text-right">Trạng Thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/60">
                                    @foreach($flashSales as $sale)
                                        <tr class="hover:bg-slate-800/40 transition">
                                            <td class="p-3 font-mono text-slate-500">#{{ $sale->id }}</td>
                                            <td class="p-3 font-bold text-slate-200">{{ $sale->product_name }}</td>
                                            <td class="p-3">
                                                <div class="line-through text-slate-500 text-[11px]">{{ number_format($sale->original_price) }}đ</div>
                                                <div class="text-orange-400 font-extrabold">{{ number_format($sale->flash_price) }}đ</div>
                                            </td>
                                            <td class="p-3 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $sale->stock > 0 ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' }}">
                                                    {{ $sale->stock }} / {{ $sale->initial_stock }}
                                                </span>
                                            </td>
                                            <td class="p-3 text-right">
                                                @if($sale->stock <= 0)
                                                    <span class="px-2 py-0.5 rounded text-[10px] bg-rose-500/20 text-rose-400 font-bold">HẾT HÀNG</span>
                                                @elseif(!$sale->isAvailable())
                                                    <span class="px-2 py-0.5 rounded text-[10px] bg-amber-500/20 text-amber-400 font-bold">TẠM DỪNG</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded text-[10px] bg-emerald-500/20 text-emerald-400 font-bold">ĐANG BÁN</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Table 2: Orders Log -->
                <div class="glass-card rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-200 flex items-center gap-2">
                            <span>📋</span>
                            <span>Nhật Ký Đơn Hàng Test</span>
                        </h3>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-slate-700 font-medium">
                            {{ $orders->count() }} đơn gần nhất
                        </span>
                    </div>

                    @if($orders->isEmpty())
                        <div class="text-center py-8 text-slate-500 text-xs">
                            Chưa có đơn hàng test nào.
                        </div>
                    @else
                        <div class="overflow-x-auto max-h-[360px] overflow-y-auto pr-1">
                            <table class="w-full text-left text-xs text-slate-300">
                                <thead class="bg-slate-900/80 uppercase text-[10px] text-slate-400 border-b border-slate-800 sticky top-0 backdrop-blur-md">
                                    <tr>
                                        <th class="p-3">Mã đơn</th>
                                        <th class="p-3">Khách hàng</th>
                                        <th class="p-3 text-center">SL</th>
                                        <th class="p-3 text-right">Trạng Thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/60">
                                    @foreach($orders as $order)
                                        <tr class="hover:bg-slate-800/40 transition">
                                            <td class="p-3 font-mono text-slate-500">#{{ $order->id }}</td>
                                            <td class="p-3 font-medium text-slate-300">{{ $order->customer_name }}</td>
                                            <td class="p-3 text-center font-bold">{{ $order->quantity }}</td>
                                            <td class="p-3 text-right">
                                                @if($order->status === 'SUCCESS')
                                                    <span class="px-2 py-0.5 rounded text-[10px] bg-emerald-500/20 text-emerald-400 font-bold" title="{{ $order->note }}">THÀNH CÔNG</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded text-[10px] bg-rose-500/20 text-rose-400 font-bold" title="{{ $order->note }}">THẤT BẠI</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </section>

    </main>

    <!-- Client-Side Realtime Interactive Script -->
    <script>
        const inputTitle = document.getElementById('input_product_name');
        const inputOrig = document.getElementById('input_original_price');
        const inputFlash = document.getElementById('input_flash_price');
        const inputStock = document.getElementById('input_stock');
        const inputStart = document.getElementById('input_start_time');
        const inputEnd = document.getElementById('input_end_time');

        const prevTitle = document.getElementById('preview-title');
        const prevOrig = document.getElementById('preview-original-price');
        const prevFlash = document.getElementById('preview-flash-price');
        const prevStockText = document.getElementById('preview-stock-text');
        const prevDiscountTag = document.getElementById('preview-discount-tag');
        const badgeDiscount = document.getElementById('discount-badge-preview');
        const prevIcon = document.getElementById('preview-icon');
        const stockHint = document.getElementById('stock-hint');

        function formatVND(amount) {
            if (isNaN(amount) || amount === null) return '0 ₫';
            return new Intl.NumberFormat('vi-VN').format(amount) + ' ₫';
        }

        function updatePreview() {
            const title = inputTitle.value.trim() || 'iPhone 15 Pro Max 256GB - VN/A';
            const orig = parseFloat(inputOrig.value) || 0;
            const flash = parseFloat(inputFlash.value) || 0;
            const stock = parseInt(inputStock.value) || 0;

            prevTitle.textContent = title;
            prevOrig.textContent = formatVND(orig);
            prevFlash.textContent = formatVND(flash);
            prevStockText.textContent = `${stock} / ${stock} sản phẩm`;
            stockHint.textContent = `Ban đầu: ${stock} sản phẩm`;

            // Calculate Discount
            if (orig > 0 && flash > 0 && flash < orig) {
                const discount = Math.round(((orig - flash) / orig) * 100);
                prevDiscountTag.textContent = `-${discount}%`;
                badgeDiscount.textContent = `Giảm ${discount}%`;
                badgeDiscount.className = "text-[10px] font-bold px-2 py-0.5 rounded bg-orange-500/20 text-orange-300 border border-orange-500/30";
            } else {
                prevDiscountTag.textContent = `0%`;
                badgeDiscount.textContent = `Chưa giảm`;
                badgeDiscount.className = "text-[10px] font-bold px-2 py-0.5 rounded bg-slate-800 text-slate-400 border border-slate-700";
            }

            // Dynamic Icon based on Title
            const lowerTitle = title.toLowerCase();
            if (lowerTitle.includes('iphone') || lowerTitle.includes('phone') || lowerTitle.includes('điện thoại')) {
                prevIcon.textContent = '📱';
            } else if (lowerTitle.includes('macbook') || lowerTitle.includes('laptop') || lowerTitle.includes('máy tính')) {
                prevIcon.textContent = '💻';
            } else if (lowerTitle.includes('airpods') || lowerTitle.includes('tai nghe') || lowerTitle.includes('headphone')) {
                prevIcon.textContent = '🎧';
            } else if (lowerTitle.includes('bàn phím') || lowerTitle.includes('keyboard')) {
                prevIcon.textContent = '⌨️';
            } else if (lowerTitle.includes('đồng hồ') || lowerTitle.includes('watch')) {
                prevIcon.textContent = '⌚';
            } else {
                prevIcon.textContent = '⚡';
            }
        }

        function applyPreset(name, original, flash, stock) {
            inputTitle.value = name;
            inputOrig.value = original;
            inputFlash.value = flash;
            inputStock.value = stock;
            updatePreview();
        }

        function setStartTimeNow() {
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            inputStart.value = now.toISOString().slice(0, 16);
        }

        function setEndTimeHours(hours) {
            const now = new Date();
            now.setHours(now.getHours() + hours);
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            inputEnd.value = now.toISOString().slice(0, 16);
        }

        [inputTitle, inputOrig, inputFlash, inputStock].forEach(input => {
            input.addEventListener('input', updatePreview);
        });

        // Initialize preview on page load
        updatePreview();
    </script>
</body>
</html>
