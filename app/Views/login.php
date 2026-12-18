    <!-- =========================================================================
         VIEW 2: TRANG ĐĂNG NHẬP (LOGIN PORTAL - SPLIT SCREEN)
         ========================================================================= -->
    <div id="view-login" class="hidden min-h-screen grid grid-cols-1 lg:grid-cols-12 bg-white">
        
        <!-- Cột trái: Hình ảnh & Thông điệp thương hiệu -->
        <div class="hidden lg:flex lg:col-span-6 relative bg-phuctech-black text-white flex-col justify-between p-12 overflow-hidden">
            <img 
                src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?auto=format&fit=crop&w=1400&q=85" 
                alt="Không gian CYANSTORE" 
                onerror="this.src='https://placehold.co/1000x1200/111111/C5A059?text=CYANSTORE+ATELIER'"
                class="absolute inset-0 w-full h-full object-cover opacity-50"
            >
            <div class="relative z-10">
                <button onclick="switchMainView('storefront')" class="inline-flex items-center gap-2 text-xs font-medium text-white/80 hover:text-white transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Quay lại cửa hàng CYANSTORE</span>
                </button>
            </div>

            <div class="relative z-10 max-w-md space-y-4">
                <span class="inline-block px-3 py-1 bg-phuctech-gold/20 border border-phuctech-gold/40 text-phuctech-gold text-[11px] font-semibold tracking-widest uppercase rounded-full">
                    CYANSTORE Atelier & System
                </span>
                <h2 class="font-serif text-4xl font-bold leading-tight">
                    Sự Tinh Tế Bắt Đầu Từ Những Điều Tối Giản.
                </h2>
                <p class="text-sm text-neutral-300 leading-relaxed">
                    Đăng nhập để theo dõi đặc quyền thành viên, lịch sử đơn hàng cá nhân hoặc truy cập hệ thống điều hành cửa hàng CYANSTORE.
                </p>
            </div>

            <div class="relative z-10 text-xs text-neutral-400">
                © 2026 CYANSTORE Vietnam. Hệ thống xác thực bảo mật.
            </div>
        </div>

        <!-- Cột phải: Form Đăng Nhập & Chọn Vai Trò -->
        <div class="lg:col-span-6 flex flex-col justify-between p-6 sm:p-12 lg:px-16 overflow-y-auto">
            <!-- Nút quay lại cửa hàng (hiện rõ trên cả mobile & desktop) -->
            <div class="flex items-center justify-between">
                <button onclick="switchMainView('storefront')" class="inline-flex items-center gap-2 text-xs font-semibold text-phuctech-black hover:text-phuctech-gold transition-colors py-1.5 px-3 rounded-full bg-phuctech-stone">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Quay lại cửa hàng</span>
                </button>
                <span data-store-name class="font-serif text-xl font-bold tracking-[0.2em]">CYANSTORE</span>
            </div>

            <div class="w-full max-w-md mx-auto my-auto py-8">
                <div class="mb-7">
                    <h1 class="font-serif text-3xl font-bold text-phuctech-black">Đăng Nhập Hệ Thống</h1>
                    <p class="text-sm text-phuctech-muted mt-1.5">Nhập email và mật khẩu để tiếp tục.</p>
                </div>

                <!-- Form Đăng Nhập -->
                <form id="login-form" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-phuctech-black uppercase tracking-wider mb-1.5">Email đăng nhập</label>
                        <div class="relative">
                            <input 
                                type="email" 
                                id="login-email" autocomplete="username" 
                                 
                                required 
                                class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-4 py-3 text-sm text-phuctech-black focus:outline-none focus:border-phuctech-black focus:bg-white transition-colors"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-phuctech-black uppercase tracking-wider">Mật khẩu</label>
                            <button type="button" onclick="openForgotModal()" class="text-xs font-medium text-phuctech-gold hover:underline">Quên mật khẩu?</button>
                        </div>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="login-password" autocomplete="current-password" 
                                 
                                required 
                                class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-4 py-3 pr-11 text-sm text-phuctech-black focus:outline-none focus:border-phuctech-black focus:bg-white transition-colors"
                            >
                            <button type="button" id="toggle-password-btn" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-phuctech-muted hover:text-phuctech-black">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Thông báo lỗi đăng nhập -->
                    <div id="login-error-box" class="hidden p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-600 font-medium flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span id="login-error-text">Email hoặc mật khẩu không chính xác.</span>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-phuctech-black text-white text-sm font-semibold rounded-xl hover:bg-phuctech-charcoal transition-all shadow-md flex items-center justify-center gap-2">
                        <span>Đăng nhập ngay</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <p id="register-prompt" class="mt-4 text-center text-xs text-phuctech-muted">
                    <button id="open-register-btn" type="button" class="font-semibold text-phuctech-black underline">Tạo tài khoản</button>
                </p>

                <form id="register-form" class="hidden space-y-4">
                    <h2 class="font-serif text-xl font-semibold text-phuctech-black">Đăng ký tài khoản</h2>
                    <label class="block text-xs font-semibold text-phuctech-black">
                        Họ và tên
                        <input id="register-name" autocomplete="name" required maxlength="120" class="mt-1 block w-full rounded-xl border border-neutral-200 bg-phuctech-stone px-4 py-2.5">
                    </label>
                    <label class="block text-xs font-semibold text-phuctech-black">
                        Email
                        <input id="register-email" type="email" autocomplete="email" required maxlength="254" class="mt-1 block w-full rounded-xl border border-neutral-200 bg-phuctech-stone px-4 py-2.5">
                    </label>
                    <label class="block text-xs font-semibold text-phuctech-black">
                        Mật khẩu
                        <input id="register-password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required class="mt-1 block w-full rounded-xl border border-neutral-200 bg-phuctech-stone px-4 py-2.5">
                    </label>
                    <label class="block text-xs font-semibold text-phuctech-black">
                        Xác nhận mật khẩu
                        <input id="register-confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72" required class="mt-1 block w-full rounded-xl border border-neutral-200 bg-phuctech-stone px-4 py-2.5">
                    </label>
                    <p id="register-error" role="alert" class="hidden rounded-xl bg-red-50 p-3 text-xs text-red-700"></p>
                    <button type="submit" class="w-full rounded-xl bg-phuctech-black py-3 text-xs font-semibold text-white disabled:opacity-50">Tạo tài khoản</button>
                    <button id="close-register-btn" type="button" class="w-full text-center text-xs font-semibold text-phuctech-black underline">Quay lại đăng nhập</button>
                </form>
            </div>
        </div>
    </div>

