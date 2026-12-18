    <!-- =========================================================================
         VIEW 3: TRANG QUẢN TRỊ (ADMIN DASHBOARD)
         ========================================================================= -->
    <div id="view-admin" class="hidden min-h-screen flex bg-phuctech-bg">
        
        <!-- Sidebar Desktop -->
        <aside class="hidden lg:flex lg:w-64 bg-phuctech-black text-white flex-col justify-between shrink-0 sticky top-0 h-screen">
            <div>
                <div class="px-6 py-6 border-b border-neutral-800 flex items-center justify-between">
                    <div>
                        <span data-store-name class="font-serif text-xl font-bold tracking-[0.2em] text-white">CYANSTORE</span>
                        <span id="workspace-role-label" class="block text-[10px] uppercase tracking-widest text-phuctech-gold mt-0.5">Khu vực quản trị</span>
                    </div>
                </div>

                <!-- Nút nổi bật quay về Storefront -->
                <div class="px-4 pt-5 pb-2">
                    <button onclick="switchMainView('storefront')" class="w-full py-2.5 px-3.5 rounded-xl bg-phuctech-gold text-phuctech-black text-xs font-bold hover:bg-phuctech-gold/90 transition-all flex items-center justify-center gap-2 shadow-sm">
                        <i data-lucide="store" class="w-4 h-4"></i>
                        <span>Xem Cửa Hàng (Storefront)</span>
                    </button>
                </div>

                <!-- Menu quản trị -->
                <nav class="px-4 py-3 space-y-1">
                    <button data-admin-tab="dashboard" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white/10 text-white transition-all">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-phuctech-gold"></i>
                        <span>Tổng quan</span>
                    </button>
                    <button data-admin-tab="reports" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white hover:bg-white/5 transition-all">
                        <i data-lucide="chart-no-axes-combined" class="w-4 h-4"></i><span>Báo cáo</span>
                    </button>
                    <button data-admin-tab="orders" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white hover:bg-white/5 transition-all">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        <span>Quản lý Đơn hàng</span>
                        <span id="sidebar-order-count" class="ml-auto bg-phuctech-gold text-phuctech-black font-bold text-[10px] px-2 py-0.5 rounded-full">0</span>
                    </button>
                    <button data-admin-tab="products" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white hover:bg-white/5 transition-all">
                        <i data-lucide="shirt" class="w-4 h-4"></i>
                        <span>Quản lý Sản phẩm</span>
                        <span id="sidebar-product-count" class="ml-auto bg-neutral-800 text-neutral-300 text-[10px] px-2 py-0.5 rounded-full">0</span>
                    </button>
                    <button data-admin-tab="warehouse" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white">
                        <i data-lucide="warehouse" class="w-4 h-4"></i><span>Kho hàng</span>
                    </button>
                    <button data-admin-tab="customers" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white hover:bg-white/5 transition-all">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Khách hàng</span>
                    </button>
                    <button data-admin-tab="staff" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white">
                        <i data-lucide="users" class="w-4 h-4"></i><span>Nhân viên</span>
                    </button>
                    <button data-admin-tab="activity" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white">
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i><span>Nhật ký hoạt động</span>
                    </button>
                    <button data-admin-tab="settings" class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white hover:bg-white/5 transition-all">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        <span>Cài đặt cửa hàng</span>
                    </button>
                </nav>
            </div>

            <div class="p-4 border-t border-neutral-800 space-y-3">
                <div class="flex items-center gap-3 px-2">
                    <div class="w-8 h-8 rounded-full bg-phuctech-gold text-phuctech-black font-bold text-xs flex items-center justify-center" id="admin-initials"></div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate" id="admin-name"></p>
                        <p class="text-[11px] text-neutral-400 truncate" id="admin-email"></p>
                    </div>
                </div>
                <button onclick="logoutUser()" class="w-full py-2 px-3 rounded-xl border border-neutral-700 text-xs font-medium text-neutral-300 hover:text-white hover:border-neutral-500 flex items-center justify-center gap-2 transition-colors">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Đăng xuất</span>
                </button>
            </div>
        </aside>

        <!-- Khu vực Nội dung chính bên phải Admin -->
        <div class="admin-workspace flex-1 flex flex-col min-w-0">
            <!-- Header Admin -->
            <header class="admin-workspace-header sticky top-0 z-30 bg-white border-b border-neutral-200 px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex min-w-0 items-center gap-3">
                    <button id="admin-mobile-menu-btn" type="button" aria-label="Mở menu quản lý" aria-haspopup="dialog" aria-controls="admin-mobile-nav" aria-expanded="false" class="lg:hidden shrink-0 p-2 -ml-2 rounded-lg hover:bg-phuctech-stone">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h2 id="admin-page-title" class="truncate font-serif text-lg sm:text-xl font-bold text-phuctech-black">Tổng Quan Hệ Thống</h2>
                </div>

                <div class="flex shrink-0 items-center gap-2.5">
                    <button onclick="switchMainView('storefront')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-phuctech-stone hover:bg-neutral-200 text-xs font-semibold text-phuctech-black transition-colors">
                        <i data-lucide="external-link" class="w-3.5 h-3.5 text-phuctech-gold"></i>
                        <span>Xem cửa hàng</span>
                    </button>
                    <button onclick="logoutUser()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-neutral-300 hover:border-red-500 hover:text-red-600 text-xs font-semibold text-phuctech-black transition-colors">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Đăng xuất</span>
                    </button>
                </div>
            </header>

            <!-- Mobile Drawer Navigation cho Admin -->
            <dialog id="admin-mobile-nav" aria-labelledby="admin-mobile-nav-title" class="bg-phuctech-black text-white">
                <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                    <h2 id="admin-mobile-nav-title" class="font-serif text-lg font-bold">Menu quản lý</h2>
                    <button type="button" autofocus aria-label="Đóng menu" onclick="this.closest('dialog').close()" class="rounded-full p-2 hover:bg-white/10">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <nav aria-label="Điều hướng quản lý" class="space-y-1 px-4 py-3">
                    <button data-admin-tab="dashboard" aria-current="page" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-semibold bg-white/10">Tổng quan</button>
                    <button data-admin-tab="reports" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Báo cáo</button>
                    <button data-admin-tab="orders" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Quản lý Đơn hàng</button>
                    <button data-admin-tab="products" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Quản lý Sản phẩm</button>
                    <button data-admin-tab="warehouse" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Kho hàng</button>
                    <button data-admin-tab="customers" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Khách hàng</button>
                    <button data-admin-tab="staff" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Nhân viên</button>
                    <button data-admin-tab="activity" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Nhật ký hoạt động</button>
                    <button data-admin-tab="settings" class="admin-nav-btn block w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-neutral-300">Cài đặt cửa hàng</button>
                </nav>
            </dialog>

            <!-- Nội dung các tab -->
            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                
                <!-- TAB 1: TỔNG QUAN (DASHBOARD) -->
                <section id="admin-tab-dashboard" class="admin-tab-panel space-y-6 animate-fade-up">
                    <!-- 4 Thẻ KPI -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="bg-white p-5 rounded-2xl border border-neutral-200/80 shadow-2xs">
                            <div class="flex items-center justify-between text-phuctech-muted mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider">Tổng doanh thu</span>
                                <div class="w-8 h-8 rounded-full bg-phuctech-goldLight text-phuctech-gold flex items-center justify-center">
                                    <i data-lucide="wallet" class="w-4 h-4"></i>
                                </div>
                            </div>
                            <p id="kpi-revenue" class="text-2xl font-bold text-phuctech-black">0₫</p>
                            <p class="text-xs text-emerald-600 font-medium mt-1.5 flex items-center gap-1">
                                <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> Từ đơn hàng đã hoàn thành
                            </p>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-neutral-200/80 shadow-2xs">
                            <div class="flex items-center justify-between text-phuctech-muted mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider">Đơn hàng</span>
                                <div class="w-8 h-8 rounded-full bg-phuctech-stone text-phuctech-black flex items-center justify-center">
                                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                </div>
                            </div>
                            <p id="kpi-orders" class="text-2xl font-bold text-phuctech-black">0</p>
                            <p class="text-xs text-emerald-600 font-medium mt-1.5 flex items-center gap-1">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Đồng bộ trực tiếp từ Storefront
                            </p>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-neutral-200/80 shadow-2xs">
                            <div class="flex items-center justify-between text-phuctech-muted mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider">Khách hàng</span>
                                <div class="w-8 h-8 rounded-full bg-phuctech-stone text-phuctech-black flex items-center justify-center">
                                    <i data-lucide="users" class="w-4 h-4"></i>
                                </div>
                            </div>
                            <p id="kpi-customers" class="text-2xl font-bold text-phuctech-black">0</p>
                            <p class="text-xs text-phuctech-muted font-medium mt-1.5"><span id="kpi-platinum">0</span> thành viên hạng Platinum</p>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-neutral-200/80 shadow-2xs">
                            <div class="flex items-center justify-between text-phuctech-muted mb-3">
                                <span class="text-xs font-semibold uppercase tracking-wider">Sản phẩm đang bán</span>
                                <div class="w-8 h-8 rounded-full bg-phuctech-stone text-phuctech-black flex items-center justify-center">
                                    <i data-lucide="shirt" class="w-4 h-4"></i>
                                </div>
                            </div>
                            <p id="kpi-products" class="text-2xl font-bold text-phuctech-black">0</p>
                            <p class="text-xs text-phuctech-gold font-medium mt-1.5">100% hiển thị trên trang chủ</p>
                        </div>
                    </div>

                    <!-- Biểu đồ doanh thu & Sản phẩm bán chạy -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-neutral-200/80">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="font-serif text-lg font-bold text-phuctech-black">Biểu Đồ Doanh Thu</h3>
                                    <p class="text-xs text-phuctech-muted">Hiệu suất kinh doanh theo kỳ</p>
                                </div>
                                <div class="flex gap-1.5 bg-phuctech-stone p-1 rounded-full">
                                    <button onclick="renderRevenueChart('7d')" id="chart-btn-7d" class="px-3 py-1 rounded-full text-xs font-semibold bg-phuctech-black text-white">7 ngày</button>
                                    <button onclick="renderRevenueChart('30d')" id="chart-btn-30d" class="px-3 py-1 rounded-full text-xs font-semibold text-phuctech-muted hover:text-phuctech-black">30 ngày</button>
                                </div>
                            </div>
                            <div id="revenue-chart-bars" class="h-56 flex items-end justify-between gap-2 sm:gap-4 pt-6 px-2 border-b border-neutral-100">
                                <!-- Render bằng JS -->
                            </div>
                        </div>

                        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-neutral-200/80">
                            <h3 class="font-serif text-lg font-bold text-phuctech-black mb-1">Sản Phẩm Nổi Bật</h3>
                            <p class="text-xs text-phuctech-muted mb-5">Theo số lượng bán từ đơn đã hoàn thành</p>
                            <div id="dashboard-top-products" class="space-y-4">
                                <!-- Render bằng JS -->
                            </div>
                        </div>
                    </div>

                    <!-- Đơn hàng gần đây -->
                    <div class="bg-white rounded-2xl border border-neutral-200/80 overflow-hidden">
                        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
                            <h3 class="font-serif text-lg font-bold text-phuctech-black">Đơn Hàng Mới Nhất</h3>
                            <button onclick="switchAdminTab('orders')" class="text-xs font-semibold text-phuctech-gold hover:underline">Xem tất cả đơn →</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-phuctech-stone/60 text-[11px] uppercase tracking-wider text-phuctech-muted">
                                        <th class="py-3 px-6">Mã đơn</th>
                                        <th class="py-3 px-6">Khách hàng</th>
                                        <th class="py-3 px-6">Sản phẩm</th>
                                        <th class="py-3 px-6">Tổng tiền</th>
                                        <th class="py-3 px-6">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody id="dashboard-recent-orders" class="divide-y divide-neutral-100 text-xs"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="admin-tab-reports" class="admin-tab-panel hidden space-y-4 animate-fade-up">
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-neutral-200/80 bg-white p-4 text-phuctech-black shadow-2xs">
                        <div><p class="text-xs text-phuctech-muted">CYANSTORE <span class="px-1">›</span> <span class="font-semibold text-phuctech-black">Báo cáo</span></p><p id="report-period-label" class="mt-2 text-[11px] text-phuctech-muted"></p></div>
                        <div class="flex items-center gap-2">
                            <label class="sr-only" for="report-period">Khoảng thời gian</label>
                            <select id="report-period" class="rounded-lg border border-neutral-200 bg-phuctech-bg px-3 py-2 text-xs text-phuctech-black">
                                <option value="7">7 ngày qua</option><option value="30" selected>30 ngày qua</option><option value="90">90 ngày qua</option>
                            </select>
                            <button type="button" onclick="exportStoreReport()" class="rounded-lg border border-neutral-200 px-3 py-2 text-xs font-semibold hover:bg-phuctech-stone">Xuất CSV</button>
                        </div>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-neutral-200/80 bg-white text-phuctech-black shadow-2xs">
                        <div class="grid grid-cols-2 divide-x divide-y divide-neutral-100 sm:grid-cols-3 xl:grid-cols-5 xl:divide-y-0">
                            <article class="p-4"><p class="text-[11px] text-phuctech-muted">Khách hàng</p><p id="report-customers" class="mt-1 text-2xl font-semibold">0</p><p id="report-customers-change" class="mt-1 text-[10px] text-emerald-600"></p></article>
                            <article class="p-4"><p class="text-[11px] text-phuctech-muted">Lượt xem sản phẩm</p><p id="report-views" class="mt-1 text-2xl font-semibold">—</p><p class="mt-1 text-[10px] text-phuctech-muted">Chưa có dữ liệu theo dõi lượt xem</p></article>
                            <article class="p-4"><p class="text-[11px] text-phuctech-muted">Đơn hàng</p><p id="report-orders" class="mt-1 text-2xl font-semibold">0</p><p id="report-orders-change" class="mt-1 text-[10px] text-emerald-600"></p></article>
                            <article class="p-4"><p class="text-[11px] text-phuctech-muted">Tỷ lệ hoàn thành</p><p id="report-completion" class="mt-1 text-2xl font-semibold">0%</p><p class="mt-1 text-[10px] text-phuctech-muted">Trên số đơn đã đặt</p></article>
                            <article class="col-span-2 border-t border-neutral-100 p-4 sm:col-span-1 sm:border-t-0"><p class="text-[11px] text-phuctech-muted">Doanh thu hoàn thành</p><p id="report-revenue" class="mt-1 text-2xl font-semibold">0₫</p><p class="mt-1 text-[10px] text-phuctech-gold">Chỉ tính đơn hoàn thành</p></article>
                        </div>
                        <div class="border-t border-neutral-100 p-4 sm:p-5">
                            <div class="mb-3 flex items-center justify-between"><p class="text-xs font-semibold">Đơn hàng theo ngày</p><span class="text-[10px] text-phuctech-muted">Chọn khoảng ngày để xem xu hướng</span></div>
                            <div id="report-chart" class="h-64 w-full" role="img" aria-label="Biểu đồ số đơn hàng theo ngày"></div>
                        </div>
                    </div>
                    <div class="grid gap-4 xl:grid-cols-3">
                        <article class="overflow-hidden rounded-2xl border border-neutral-200/80 bg-white text-phuctech-black shadow-2xs"><div class="flex items-center justify-between border-b border-neutral-100 p-4"><h3 class="text-xs font-semibold">Sản phẩm bán chạy</h3><span class="text-[10px] text-phuctech-gold">Đã giao thành công</span></div><div id="report-top-products" class="divide-y divide-neutral-100 p-3"></div></article>
                        <article class="overflow-hidden rounded-2xl border border-neutral-200/80 bg-white text-phuctech-black shadow-2xs"><div class="flex items-center justify-between border-b border-neutral-100 p-4"><h3 class="text-xs font-semibold">Đơn hàng theo trạng thái</h3><span class="text-[10px] text-phuctech-gold">Trong kỳ</span></div><div id="report-statuses" class="divide-y divide-neutral-100 p-3"></div></article>
                        <article class="overflow-hidden rounded-2xl border border-neutral-200/80 bg-white text-phuctech-black shadow-2xs"><div class="flex items-center justify-between border-b border-neutral-100 p-4"><h3 class="text-xs font-semibold">Khách hàng chi tiêu cao</h3><span class="text-[10px] text-phuctech-gold">Theo doanh thu</span></div><div id="report-top-customers" class="divide-y divide-neutral-100 p-3"></div></article>
                    </div>
                </section>

                <!-- TAB 2: QUẢN LÝ SẢN PHẨM (CRUD ĐỒNG BỘ STOREFRONT) -->
                <section id="admin-tab-products" class="admin-tab-panel hidden space-y-6 animate-fade-up">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-neutral-200/80">
                        <div class="flex flex-col sm:flex-row gap-3 flex-1">
                            <div class="relative flex-1 max-w-xs">
                                <input type="search" id="admin-prod-search" aria-label="Tìm sản phẩm" placeholder="Tìm theo mã hoặc tên sản phẩm" class="w-full bg-phuctech-stone text-xs rounded-full pl-9 pr-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-phuctech-black">
                                <i data-lucide="search" class="w-4 h-4 text-phuctech-muted absolute left-3 top-1/2 -translate-y-1/2"></i>
                            </div>
                            <select id="admin-prod-cat-filter" class="bg-phuctech-stone text-xs font-medium rounded-full px-4 py-2.5 focus:outline-none">
                                <option value="all">Tất cả danh mục</option>
                                <option value="ao">Áo</option>
                                <option value="quan">Quần</option>
                                <option value="phukien">Phụ kiện</option>
                                <option value="giaydep">Giày dép</option>
                            </select>
                        </div>
                        <p id="admin-product-result-count" class="text-xs text-phuctech-muted shrink-0" aria-live="polite"></p>
                        <button onclick="openProductFormModal()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-phuctech-black text-white text-xs font-semibold rounded-full hover:bg-phuctech-charcoal transition-all shrink-0">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Thêm sản phẩm mới</span>
                        </button>
                    </div>

                    <div class="bg-white rounded-2xl border border-neutral-200/80 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-phuctech-stone/60 text-[11px] uppercase tracking-wider text-phuctech-muted">
                                        <th class="py-3.5 px-6">Sản phẩm</th>
                                        <th class="py-3.5 px-6">Danh mục</th>
                                        <th class="py-3.5 px-6">Giá bán</th>
                                        <th class="py-3.5 px-6 text-center">Tồn kho</th>
                                        <th class="py-3.5 px-6 text-right">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-products-tbody" class="divide-y divide-neutral-100 text-xs"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- TAB 3: QUẢN LÝ ĐƠN HÀNG -->
                <section id="admin-tab-orders" class="admin-tab-panel hidden space-y-6 animate-fade-up">
                    <div id="admin-transfer-panel" class="rounded-2xl border border-neutral-200 bg-white p-5">
                        <h3 class="font-serif text-lg font-bold">Chuyển khoản chờ xác nhận</h3>
                        <p class="mt-1 text-xs text-phuctech-muted">Kiểm tra số tiền và nội dung chuyển khoản trong tài khoản ngân hàng trước khi xác nhận.</p>
                        <div id="admin-pending-transfers" class="mt-3 divide-y divide-neutral-100"></div>
                    </div>
                    <div class="space-y-3 bg-white p-5 rounded-2xl border border-neutral-200/80">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <label class="block w-full max-w-sm text-xs font-semibold">Tìm đơn hàng
                                <input id="admin-order-search" type="search" oninput="renderAdminOrdersTable()" placeholder="Mã đơn, tên khách hoặc số điện thoại"
                                       class="mt-1 block w-full rounded-xl border border-neutral-200 bg-phuctech-bg px-3 py-2 font-normal">
                            </label>
                            <p id="admin-order-result-count" class="text-xs text-phuctech-muted" aria-live="polite"></p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button data-order-filter="all" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="true" class="order-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-phuctech-black text-white">Tất cả</button>
                            <button data-order-filter="Chờ xác nhận" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="false" class="order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black">Chờ xác nhận</button>
                            <button data-order-filter="needs-check" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="false" class="order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black">Cần kiểm hàng</button>
                            <button data-order-filter="ready" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="false" class="order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black">Sẵn sàng giao</button>
                            <button data-order-filter="Đang giao" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="false" class="order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black">Đang giao</button>
                            <button data-order-filter="Hoàn thành" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="false" class="order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black">Hoàn thành</button>
                            <button data-order-filter="Đã hủy" onclick="filterAdminOrders(this.dataset.orderFilter)" aria-pressed="false" class="order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black">Đã hủy</button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-neutral-200/80 overflow-hidden">
                        <div class="admin-orders-list overflow-x-auto">
                            <table class="admin-orders-table w-full text-left border-collapse" role="table">
                                <thead>
                                    <tr class="bg-phuctech-stone/60 text-[11px] uppercase tracking-wider text-phuctech-muted">
                                        <th class="py-3.5 px-6">Mã đơn</th>
                                        <th class="py-3.5 px-6">Khách hàng & Địa chỉ</th>
                                        <th class="py-3.5 px-6">Chi tiết sản phẩm</th>
                                        <th class="py-3.5 px-6">Tổng thanh toán</th>
                                        <th class="py-3.5 px-6">Trạng thái xử lý</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-orders-tbody" class="divide-y divide-neutral-100 text-xs"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- TAB 4: KHÁCH HÀNG -->
                <section id="admin-tab-customers" class="admin-tab-panel hidden space-y-6 animate-fade-up">
                    <div class="bg-white rounded-2xl border border-neutral-200/80 overflow-hidden">
                        <div class="flex flex-wrap items-end justify-between gap-3 border-b border-neutral-100 px-6 py-4">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-phuctech-black">Danh Sách Thành Viên <span data-store-name>CYANSTORE</span></h3>
                                <p id="admin-customer-result-count" class="mt-1 text-xs text-phuctech-muted" aria-live="polite"></p>
                            </div>
                            <label class="block w-full max-w-xs text-xs font-semibold">Tìm khách hàng
                                <input id="admin-customer-search" type="search" oninput="renderAdminCustomersTable()" placeholder="Tên, email hoặc số điện thoại"
                                       class="mt-1 block w-full rounded-xl border border-neutral-200 bg-phuctech-bg px-3 py-2 font-normal">
                            </label>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-phuctech-stone/60 text-[11px] uppercase tracking-wider text-phuctech-muted">
                                        <th class="py-3.5 px-6">Khách hàng</th>
                                        <th class="py-3.5 px-6">Liên hệ</th>
                                        <th class="py-3.5 px-6">Hạng thành viên</th>
                                        <th class="py-3.5 px-6">Số đơn</th>
                                        <th class="py-3.5 px-6">Tổng chi tiêu</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-customers-tbody" class="divide-y divide-neutral-100 text-xs"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- TAB 5: CÀI ĐẶT CỬA HÀNG -->
                <section id="admin-tab-settings" class="admin-tab-panel hidden max-w-2xl animate-fade-up">
                    <form id="admin-settings-form" class="bg-white p-6 sm:p-8 rounded-2xl border border-neutral-200/80 space-y-5">
                        <h3 class="font-serif text-xl font-bold text-phuctech-black border-b border-neutral-100 pb-3">Cấu Hình Cửa Hàng</h3>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-phuctech-black mb-1.5">Tên thương hiệu</label>
                            <input type="text" id="setting-store-name" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-4 py-2.5 text-sm">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-phuctech-black mb-1.5">Mức miễn phí vận chuyển (VNĐ)</label>
                                <input type="number" id="setting-freeship" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-4 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-phuctech-black mb-1.5">Mã giảm giá (10%)</label>
                                <input type="text" id="setting-promo" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-4 py-2.5 text-sm uppercase">
                            </div>
                        </div>
                        <button type="submit" class="px-6 py-3 bg-phuctech-black text-white text-xs font-semibold rounded-full hover:bg-phuctech-charcoal transition-colors">
                            Lưu thay đổi & Cập nhật Storefront
                        </button>
                    </form>
                </section>

                <section id="admin-tab-warehouse" class="admin-tab-panel hidden space-y-5">
                    <div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
                        <div class="flex flex-wrap items-end justify-between gap-3 p-5">
                            <h2 class="font-serif text-xl font-bold">Tồn kho hiện tại</h2>
                            <label class="block w-full max-w-xs text-xs font-semibold">Tìm sản phẩm
                                <input id="warehouse-stock-search" type="search" oninput="renderWarehouseStock()" placeholder="Tên, mã hoặc danh mục"
                                       class="mt-1 block w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal">
                            </label>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-phuctech-stone text-xs"><tr><th class="px-5 py-3">Mã</th><th class="px-5 py-3">Sản phẩm</th><th class="px-5 py-3">Danh mục</th><th class="px-5 py-3 text-center">Tồn khả dụng</th></tr></thead>
                                <tbody id="warehouse-stock-list" class="divide-y divide-neutral-100"></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-neutral-200 bg-white p-5">
                        <h2 class="font-serif text-xl font-bold">Nhập / Xuất kho</h2>
                        <form onsubmit="event.preventDefault(); submitStockMovement(this)" class="mt-4 grid gap-4 sm:grid-cols-2">
                            <label class="text-xs font-semibold">Sản phẩm
                                <select id="warehouse-product" name="productId" required class="mt-1 block w-full rounded-xl border border-neutral-200 px-3 py-2"></select>
                            </label>
                            <label class="text-xs font-semibold">Thao tác
                                <select name="direction" class="mt-1 block w-full rounded-xl border border-neutral-200 px-3 py-2"><option value="in">Nhập kho</option><option value="out">Xuất kho</option></select>
                            </label>
                            <label class="text-xs font-semibold">Số lượng
                                <input name="quantity" type="number" min="1" max="1000000" step="1" required class="mt-1 block w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </label>
                            <label class="text-xs font-semibold">Lý do
                                <input name="reason" required maxlength="250" placeholder="Ví dụ: Nhập lô mới hoặc xuất hàng lỗi" class="mt-1 block w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </label>
                            <p id="warehouse-error" role="alert" class="hidden text-xs text-red-700 sm:col-span-2"></p>
                            <button type="submit" class="justify-self-start rounded-full bg-phuctech-black px-5 py-3 text-xs font-semibold text-white disabled:opacity-50">Lưu điều chỉnh</button>
                        </form>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-neutral-200 bg-white">
                        <h3 class="p-5 font-serif text-lg font-bold">50 lượt nhập / xuất kho thủ công gần nhất</h3>
                        <table class="w-full text-left text-xs">
                            <thead class="bg-phuctech-stone"><tr><th class="p-3">Thời gian</th><th class="p-3">Sản phẩm</th><th class="p-3">Thao tác</th><th class="p-3">Tồn trước → sau</th><th class="p-3">Lý do</th><th class="p-3">Người thực hiện</th></tr></thead>
                            <tbody id="warehouse-history" class="divide-y divide-neutral-100"></tbody>
                        </table>
                    </div>
                </section>
                <section id="admin-tab-staff" class="admin-tab-panel hidden space-y-5">
                    <div id="admin-create-staff-panel" class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6">
                    <h2 class="font-serif text-xl font-bold">Tạo tài khoản nhân viên</h2>
                    <p class="mt-1 text-xs text-phuctech-muted">Nhân viên có thể xác nhận chuyển khoản, kiểm tra hàng hóa và cập nhật tiến độ giao hàng.</p>
                    <form onsubmit="event.preventDefault(); submitStaffAccount(this)" class="mt-5 space-y-4">
                        <label class="block text-sm font-semibold">Họ và tên
                            <input name="name" required maxlength="120" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal">
                        </label>
                        <label class="block text-sm font-semibold">Email
                            <input name="email" type="email" required maxlength="254" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal">
                        </label>
                        <label class="block text-sm font-semibold">Mật khẩu
                            <input name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal">
                        </label>
                        <label class="block text-sm font-semibold">Xác nhận mật khẩu
                            <input name="confirmation" type="password" required minlength="8" maxlength="72" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal">
                        </label>
                        <p id="admin-staff-error" role="alert" class="hidden rounded-xl bg-red-50 p-3 text-xs text-red-700"></p>
                        <button type="submit" class="rounded-full bg-phuctech-black px-5 py-3 text-xs font-semibold text-white disabled:opacity-50">Tạo tài khoản</button>
                    </form>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-neutral-200 bg-white">
                        <h2 class="p-5 font-serif text-xl font-bold">Danh sách nhân viên</h2>
                        <table class="w-full text-left text-sm">
                            <thead class="bg-phuctech-stone"><tr><th class="px-5 py-3">Họ và tên</th><th class="px-5 py-3">Email</th></tr></thead>
                            <tbody id="staff-directory" class="divide-y divide-neutral-100"></tbody>
                        </table>
                    </div>
                </section>
                <section id="admin-tab-activity" class="admin-tab-panel hidden space-y-5">
                    <div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
                        <div class="flex flex-wrap items-end justify-between gap-4 p-5">
                            <div>
                                <h2 class="font-serif text-xl font-bold">Nhật ký hoạt động</h2>
                                <p class="mt-1 text-xs text-phuctech-muted">100 thao tác thành công gần nhất của quản trị viên và nhân viên.</p>
                            </div>
                            <label class="block w-full max-w-xs text-xs font-semibold">Tìm trong nhật ký
                                <input id="admin-activity-search" type="search" oninput="renderActivityLogs()" placeholder="Tên, email, thao tác hoặc mã đơn"
                                       class="mt-1 block w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal">
                            </label>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-phuctech-stone"><tr><th class="px-5 py-3">Thời gian</th><th class="px-5 py-3">Người thực hiện</th><th class="px-5 py-3">Thao tác</th><th class="px-5 py-3">Đối tượng</th><th class="px-5 py-3">Chi tiết</th></tr></thead>
                                <tbody id="admin-activity-list" class="divide-y divide-neutral-100"></tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>
        <dialog id="admin-transfer-dialog" aria-labelledby="admin-transfer-title" aria-describedby="admin-transfer-description"
                class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-white p-0 text-phuctech-black shadow-2xl backdrop:bg-black/50"
                oncancel="if (this.querySelector('[type=submit]').disabled) event.preventDefault()">
            <form onsubmit="event.preventDefault(); submitBankTransferReview(this)" class="space-y-5 p-5 sm:p-6">
                <div>
                    <h2 id="admin-transfer-title" class="font-serif text-2xl font-bold"></h2>
                    <p id="admin-transfer-description" class="mt-2 text-sm text-phuctech-muted"></p>
                </div>
                <dl id="admin-transfer-details" class="space-y-3 rounded-xl bg-phuctech-stone p-4 text-sm">
                    <div class="flex justify-between gap-4"><dt>Khách hàng</dt><dd id="admin-transfer-customer" class="text-right font-semibold"></dd></div>
                    <div class="flex justify-between gap-4"><dt>Số tiền</dt><dd id="admin-transfer-total" class="text-right font-bold"></dd></div>
                    <div class="flex justify-between gap-4"><dt>Nội dung chuyển khoản</dt><dd id="admin-transfer-reference" class="text-right font-mono"></dd></div>
                </dl>
                <div id="admin-goods-details" class="hidden rounded-xl bg-phuctech-stone p-4 text-sm">
                    <p id="admin-goods-order" class="mb-2 font-semibold"></p>
                    <ul id="admin-goods-items" class="max-h-48 space-y-2 overflow-y-auto"></ul>
                </div>
                <p id="admin-transfer-error" role="alert" class="hidden rounded-xl bg-red-50 p-3 text-sm text-red-700"></p>
                <div class="flex flex-wrap justify-end gap-2">
                    <button type="button" autofocus onclick="this.closest('dialog').close()" class="rounded-full border border-neutral-200 px-4 py-2.5 text-xs font-semibold disabled:opacity-50">Quay lại</button>
                    <button type="submit" class="rounded-full bg-phuctech-black px-4 py-2.5 text-xs font-semibold text-white disabled:opacity-50"></button>
                </div>
            </form>
        </dialog>
        <dialog id="admin-order-notes-dialog" aria-labelledby="admin-order-notes-title" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl bg-white p-0 text-phuctech-black shadow-xl backdrop:bg-black/50"
                oncancel="if (this.querySelector('form').dataset.saving) event.preventDefault()">
            <form onsubmit="event.preventDefault(); saveStaffOrderNote(this)" class="space-y-4 p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 id="admin-order-notes-title" class="font-serif text-xl font-bold">Ghi chú nội bộ</h2>
                        <p id="admin-order-notes-reference" class="mt-1 text-xs text-phuctech-muted"></p>
                    </div>
                    <button type="button" onclick="this.closest('dialog').close()" class="rounded-full border border-neutral-200 px-3 py-2 text-xs font-semibold">Đóng</button>
                </div>
                <ul id="admin-order-notes-list" class="max-h-56 space-y-2 overflow-y-auto" aria-live="polite"></ul>
                <label class="block text-sm font-semibold">Ghi chú mới
                    <textarea name="body" rows="3" maxlength="500" required class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 font-normal" placeholder="Ví dụ: Khách hẹn nhận hàng sau 17 giờ"></textarea>
                </label>
                <p id="admin-order-notes-error" role="alert" class="hidden text-xs text-red-700"></p>
                <button type="submit" class="rounded-full bg-phuctech-black px-4 py-2.5 text-xs font-semibold text-white disabled:opacity-50">Lưu ghi chú</button>
            </form>
        </dialog>
    </div>

