    <!-- =========================================================================
         VIEW 1: TRANG SẢN PHẨM / CỬA HÀNG (STOREFRONT - MẶC ĐỊNH BAN ĐẦU)
         ========================================================================= -->
    <div id="view-storefront" data-department="<?= $isTech ? 'tech' : 'fashion' ?>" class="min-h-screen flex flex-col">
        
        <!-- Thanh thông báo trên cùng -->
        <div id="top-promo-banner" class="bg-phuctech-black text-white text-xs py-2.5 px-4 text-center tracking-wide">
            MIỄN PHÍ VẬN CHUYỂN CHO ĐƠN TỪ <span id="banner-freeship-text"></span> • NHẬP MÃ 
            <span id="banner-promo-code" onclick="copyPromoCode()" class="font-semibold text-phuctech-gold underline cursor-pointer mx-1"></span> 
            GIẢM NGAY 10%
        </div>

        <!-- Thanh Bar nhắc nhở nếu đang đăng nhập với quyền Admin -->
        <div id="admin-preview-bar" class="hidden bg-phuctech-gold text-phuctech-black text-xs font-medium py-2 px-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Bạn đang xem cửa hàng với tư cách <strong>Quản trị viên (Admin)</strong>. Mọi thay đổi sản phẩm trong Admin sẽ hiển thị tại đây.</span>
                </div>
                <button onclick="switchMainView('admin')" class="px-3 py-1 bg-phuctech-black text-white rounded-full text-[11px] font-semibold hover:bg-phuctech-charcoal transition-colors shrink-0">
                    Quay lại Trang Quản Trị →
                </button>
            </div>
        </div>

        <!-- Sticky Header -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-neutral-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 sm:h-20 gap-3 sm:gap-6">
                    
                    <!-- Menu Mobile + Logo -->
                    <div class="flex items-center gap-2.5">
                        <button id="mobile-menu-btn" class="lg:hidden p-2 -ml-2 text-phuctech-black hover:bg-phuctech-stone rounded-lg" aria-label="Menu">
                            <i data-lucide="menu" class="w-5 h-5"></i>
                        </button>
                        <a href="#" data-store-name onclick="resetStoreFilters(event)" class="font-serif text-2xl sm:text-3xl font-bold tracking-[0.18em] text-phuctech-black">
                            CYANSTORE
                        </a>
                    </div>

                    <nav aria-label="Gian hàng" class="hidden sm:inline-flex shrink-0 items-center gap-1 rounded-full bg-phuctech-stone p-1">
                        <a href="?gian-hang=thoi-trang" <?= !$isTech ? 'aria-current="page"' : '' ?> class="store-department-link rounded-full px-3 py-1.5 text-xs font-semibold">Thời trang</a>
                        <a href="?gian-hang=cong-nghe" <?= $isTech ? 'aria-current="page"' : '' ?> class="store-department-link rounded-full px-3 py-1.5 text-xs font-semibold">Công nghệ</a>
                    </nav>

                    <!-- Cụm công cụ bên phải: Tìm kiếm + Nút Đăng nhập / Tài khoản + Giỏ hàng -->
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3 flex-1 sm:flex-initial justify-end">
                        <!-- Ô tìm kiếm trực tiếp -->
                        <div class="relative min-w-0 w-full max-w-[150px] sm:max-w-[210px] md:max-w-[240px]">
                            <input 
                                type="text" 
                                id="store-search-input" 
                                placeholder="<?= $isTech ? 'Tìm thiết bị công nghệ...' : 'Tìm sản phẩm thời trang...' ?>" 
                                class="w-full bg-phuctech-stone text-xs sm:text-sm text-phuctech-black placeholder-phuctech-muted rounded-full pl-9 pr-7 py-2 focus:outline-none focus:ring-1 focus:ring-phuctech-black focus:bg-white transition-all"
                            >
                            <i data-lucide="search" class="w-4 h-4 text-phuctech-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <button id="store-clear-search" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-phuctech-muted hover:text-phuctech-black">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>

                        <!-- NÚT ĐĂNG NHẬP (Khi chưa đăng nhập) -->
                        <button 
                            id="header-login-btn" 
                            onclick="switchMainView('login')" 
                            class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2 rounded-full border border-phuctech-black text-xs sm:text-sm font-semibold text-phuctech-black hover:bg-phuctech-black hover:text-white transition-all shrink-0"
                        >
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Đăng nhập</span>
                        </button>

                        <!-- MENU TÀI KHOẢN (Khi đã đăng nhập User hoặc Admin) -->
                        <div id="header-user-menu" class="hidden relative shrink-0">
                            <button id="user-menu-trigger" type="button" aria-label="Menu tài khoản" class="rounded-full bg-stone-100 hover:bg-stone-200 transition">
                                <span id="header-user-avatar" class="rounded-full bg-neutral-900 text-white text-xs font-semibold flex items-center justify-center">MA</span>
                                <span id="header-user-labels">
                                    <span id="header-user-name" class="text-xs font-semibold text-neutral-900">Minh Anh</span>
                                    <span id="header-user-role" class="text-[10px] font-medium text-amber-600">Khách hàng Gold</span>
                                </span>
                                <i data-lucide="chevron-down" class="text-neutral-500"></i>
                            </button>

                            <!-- Dropdown tài khoản -->
                            <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-neutral-200/80 py-2 z-50 animate-fade-up">
                                <div class="px-4 py-2.5 border-b border-neutral-100">
                                    <p id="dropdown-user-fullname" class="text-sm font-semibold text-phuctech-black">Nguyễn Minh Anh</p>
                                    <p id="dropdown-user-email" class="text-xs text-phuctech-muted truncate">khachhang@phuctech.vn</p>
                                </div>
                                
                                <!-- Nút dành riêng cho Admin -->
                                <button id="dropdown-go-admin" onclick="switchMainView('admin')" class="hidden w-full px-4 py-2.5 text-left text-xs font-semibold text-phuctech-gold hover:bg-phuctech-goldLight/60 flex items-center gap-2.5 transition-colors">
                                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                    <span>Vào Trang Quản Trị (Admin)</span>
                                </button>

                                <!-- Nút xem đơn hàng cho User -->
                                <button id="dropdown-profile" type="button" onclick="openCustomerProfile()" class="hidden w-full px-4 py-2.5 text-left text-xs font-medium text-phuctech-black hover:bg-phuctech-stone flex items-center gap-2.5 transition-colors">
                                    <i data-lucide="contact" class="w-4 h-4 text-phuctech-muted"></i>
                                    <span>Hồ sơ của tôi</span>
                                </button>
                                <button id="dropdown-my-orders" onclick="openMyOrdersModal()" class="w-full px-4 py-2.5 text-left text-xs font-medium text-phuctech-black hover:bg-phuctech-stone flex items-center gap-2.5 transition-colors">
                                    <i data-lucide="package" class="w-4 h-4 text-phuctech-muted"></i>
                                    <span>Đơn hàng của tôi</span>
                                </button>

                                <button onclick="switchMainView('login')" class="w-full px-4 py-2.5 text-left text-xs font-medium text-phuctech-black hover:bg-phuctech-stone flex items-center gap-2.5 transition-colors">
                                    <i data-lucide="repeat" class="w-4 h-4 text-phuctech-muted"></i>
                                    <span>Chuyển đổi tài khoản</span>
                                </button>

                                <div class="border-t border-neutral-100 mt-1 pt-1">
                                    <button onclick="logoutUser()" class="w-full px-4 py-2.5 text-left text-xs font-semibold text-red-600 hover:bg-red-50 flex items-center gap-2.5 transition-colors">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                        <span>Đăng xuất</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Nút mở Giỏ hàng -->
                        <button id="open-cart-btn" class="relative p-2 text-phuctech-black hover:bg-phuctech-stone rounded-full transition-colors shrink-0" aria-label="Giỏ hàng">
                            <i data-lucide="shopping-bag" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                            <span id="header-cart-badge" class="absolute -top-0.5 -right-0.5 bg-phuctech-black text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
                        </button>
                    </div>
                </div>
            </div>

            <nav aria-label="Gian hàng trên điện thoại" class="flex justify-center gap-2 border-t border-neutral-100 px-4 py-2 sm:hidden">
                <a href="?gian-hang=thoi-trang" <?= !$isTech ? 'aria-current="page"' : '' ?> class="store-department-link rounded-full px-3 py-1.5 text-xs font-semibold">Thời trang</a>
                <a href="?gian-hang=cong-nghe" <?= $isTech ? 'aria-current="page"' : '' ?> class="store-department-link rounded-full px-3 py-1.5 text-xs font-semibold">Công nghệ</a>
            </nav>
            <!-- Menu Mobile Dropdown -->
            <div id="mobile-menu" data-store-categories class="hidden lg:hidden bg-white border-t border-neutral-100 px-4 py-3 space-y-1 shadow-lg">
                <button data-cat="all" class="mobile-nav-btn block w-full text-left px-3 py-2 rounded-lg text-sm font-semibold bg-phuctech-stone">Tất cả sản phẩm</button>
            </div>
        </header>

        <!-- Hero Banner -->
        <section class="relative <?= $isTech ? 'bg-white' : 'bg-phuctech-stone' ?> overflow-hidden">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 min-h-[460px] lg:min-h-[560px] items-center">
                <div class="lg:col-span-6 px-6 py-12 sm:px-10 lg:py-16 order-2 lg:order-1">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-[0.2em] uppercase text-phuctech-gold mb-4">
                        <span class="w-6 h-[1px] bg-phuctech-gold"></span>
                        <?= $isTech ? 'Công nghệ & Smart Living' : 'Bộ Sưu Tập Thu Đông 2026' ?>
                    </span>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[54px] font-bold text-phuctech-black leading-[1.12] tracking-tight mb-5">
                        <?php if ($isTech): ?>Tinh gọn không gian sống với công nghệ<?php else: ?>Vẻ Đẹp Tối Giản Vượt Thời Gian.<?php endif; ?>
                    </h1>
                    <p class="text-phuctech-muted text-sm sm:text-base leading-relaxed mb-8 max-w-lg">
                        <?php if ($isTech): ?>Khám phá âm thanh, thiết bị đeo và đồ gia dụng thông minh cho không gian sống tối giản.<?php else: ?>Tinh tuyển những phom dáng chuẩn mực từ chất liệu tự nhiên cao cấp. Đề cao sự thanh lịch thuần khiết và bền vững trong từng chuyển động.<?php endif; ?>
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="#store-products-area" class="inline-flex items-center gap-2 px-7 py-3.5 bg-phuctech-black text-white text-xs sm:text-sm font-semibold rounded-full hover:bg-phuctech-charcoal transition-all shadow-sm">
                            <span><?= $isTech ? 'Khám phá thiết bị' : 'Khám phá ngay' ?></span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="?gian-hang=<?= $isTech ? 'thoi-trang' : 'cong-nghe' ?>" class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-6 py-3.5 text-xs font-semibold hover:border-phuctech-black sm:text-sm">
                            <?= $isTech ? 'Về gian Thời trang' : 'Không gian Công nghệ' ?>
                            <i data-lucide="arrow-right" class="h-4 w-4 text-phuctech-gold"></i>
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-6 h-[320px] sm:h-[420px] lg:h-[560px] relative order-1 lg:order-2 overflow-hidden <?= $isTech ? 'm-6 rounded-2xl lg:my-10' : '' ?>">
                    <img 
                        src="https://images.unsplash.com/photo-<?= $isTech ? '1505740420928-5e560c06d30e' : '1490481651871-ab68de25d43d' ?>?auto=format&fit=crop&w=1400&q=85" 
                        alt="<?= $isTech ? 'Tai nghe trong bộ sưu tập Công nghệ' : 'CYANSTORE Thu Đông 2026' ?>" 
                        onerror="this.src='https://placehold.co/1000x800/E5E2DC/111111?text=CYANSTORE+2026'"
                        class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-1000"
                    >
                </div>
            </div>
        </section>

        <!-- Khu vực Danh sách Sản phẩm -->
        <main id="store-products-area" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="<?= $isTech ? 'tech-store-controls' : '' ?> flex flex-col lg:flex-row lg:flex-nowrap lg:items-center justify-between gap-4 pb-7 border-b border-neutral-200">
                <div>
                    <h2 class="font-serif <?= $isTech ? 'text-[20px] sm:text-[22px]' : 'text-2xl sm:text-3xl' ?> font-bold text-phuctech-black"><?= $isTech ? 'Thiết Bị Công Nghệ' : 'Sản Phẩm Tuyển Chọn' ?></h2>
                    <p id="store-count-label" class="text-xs sm:text-sm text-phuctech-muted mt-1"></p>
                </div>

                <div class="flex min-w-0 flex-col sm:flex-row items-stretch sm:items-center gap-3 lg:gap-2">
                    <!-- Pills lọc danh mục -->
                    <div data-store-categories class="flex min-w-0 items-center gap-2 overflow-x-auto no-scrollbar pb-1 sm:pb-0">
                        <button data-cat="all" class="store-pill active px-4 py-2 rounded-full text-xs font-semibold bg-phuctech-black text-white transition-all whitespace-nowrap">Tất cả</button>
                    </div>

                    <!-- Sắp xếp giá -->
                    <div class="relative min-w-[185px] <?= $isTech ? 'tech-store-sort' : '' ?>">
                        <select id="store-sort-select" class="w-full appearance-none bg-white border border-neutral-300 text-phuctech-black text-xs font-semibold rounded-full px-4 py-2.5 pr-9 focus:outline-none focus:border-phuctech-black cursor-pointer">
                            <option value="newest">Sắp xếp: Mới nhất</option>
                            <option value="price-asc">Giá: Thấp đến cao</option>
                            <option value="price-desc">Giá: Cao đến thấp</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-phuctech-muted absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <!-- Grid 8 sản phẩm -->
            <div id="store-product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10 mt-8"></div>
            <div id="store-pagination-wrap" class="mt-10 flex flex-col items-center justify-center gap-3 px-4 py-4 text-phuctech-black">
                <p id="store-pagination-summary" class="text-xs font-medium text-phuctech-muted" aria-live="polite"></p>
                <nav id="store-pagination" aria-label="Phân trang sản phẩm" class="flex items-center justify-center gap-1.5"></nav>
            </div>

            <!-- Empty State -->
            <div id="store-empty-state" class="hidden py-16 text-center">
                <p class="font-serif text-lg font-semibold text-phuctech-black">Không tìm thấy sản phẩm phù hợp</p>
                <p class="text-xs text-phuctech-muted mt-1">Vui lòng thử từ khóa khác hoặc đặt lại bộ lọc.</p>
                <button onclick="resetStoreFilters()" class="mt-4 px-5 py-2 bg-phuctech-black text-white text-xs font-semibold rounded-full">Xem tất cả</button>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-phuctech-black text-white py-12 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <span data-store-name class="font-serif text-2xl font-bold tracking-[0.2em]">CYANSTORE</span>
                    <p class="text-xs text-neutral-400 mt-1">Thời trang & Phụ kiện tối giản cao cấp • 128 Đồng Khởi, Quận 1, TP.HCM</p>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs text-neutral-300">
                    <button onclick="switchMainView('login')" class="hover:text-phuctech-gold underline">Cổng Đăng Nhập</button>
                    <span data-demo-login class="hidden" aria-hidden="true">•</span>
                    <button data-demo-login onclick="quickDemoLogin('user')" class="hidden hover:text-phuctech-gold">Demo Khách hàng</button>
                    <span data-demo-login class="hidden" aria-hidden="true">•</span>
                    <button data-demo-login onclick="quickDemoLogin('staff')" class="hidden hover:text-phuctech-gold">Demo Nhân viên</button>
                    <span data-demo-login class="hidden" aria-hidden="true">•</span>
                    <button data-demo-login onclick="quickDemoLogin('admin')" class="hidden hover:text-phuctech-gold">Demo Quản trị viên</button>
                </div>
            </div>
        </footer>
    </div>

