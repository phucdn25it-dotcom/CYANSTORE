    <!-- =========================================================================
         CÁC MODAL DÙNG CHUNG (QUICK VIEW, CART DRAWER, PRODUCT CRUD, MY ORDERS)
         ========================================================================= -->

    <!-- Modal Xem Nhanh Sản Phẩm (Quick View) -->
    <div id="quick-view-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden animate-fade-up">
            <button onclick="closeQuickView()" class="absolute top-4 right-4 z-10 w-9 h-9 bg-white/90 hover:bg-phuctech-stone rounded-full flex items-center justify-center shadow-xs">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="bg-phuctech-stone aspect-[4/5] md:aspect-auto">
                    <img id="qv-img" src="" alt="" class="w-full h-full object-cover">
                </div>
                <div class="p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span id="qv-cat" class="text-xs font-semibold uppercase tracking-wider text-phuctech-gold"></span>
                        <h3 id="qv-name" class="font-serif text-2xl font-bold text-phuctech-black mt-1"></h3>
                        <div class="flex items-baseline gap-2.5 mt-2">
                            <span id="qv-price" class="text-xl font-bold text-phuctech-black"></span>
                            <span id="qv-orig-price" class="text-xs text-phuctech-muted line-through"></span>
                        </div>
                        <p id="qv-desc" class="text-xs sm:text-sm text-phuctech-muted leading-relaxed mt-4"></p>
                        <div id="qv-specs"></div>

                        <!-- Chọn màu -->
                        <div class="mt-5">
                            <span class="block text-xs font-semibold uppercase tracking-wider mb-2">Màu sắc: <span id="qv-color-label" class="font-normal text-phuctech-muted"></span></span>
                            <div id="qv-colors" class="flex gap-2"></div>
                        </div>

                        <!-- Chọn size -->
                        <div id="qv-size-group" class="mt-4">
                            <span class="block text-xs font-semibold uppercase tracking-wider mb-2">Kích cỡ</span>
                            <div id="qv-sizes" class="grid grid-cols-4 gap-2"></div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-neutral-100 flex items-center gap-3">
                        <div class="flex items-center border border-neutral-300 rounded-full h-11 px-2">
                            <button onclick="changeQVQty(-1)" class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-phuctech-stone">−</button>
                            <span id="qv-qty" class="w-7 text-center text-xs font-bold">1</span>
                            <button onclick="changeQVQty(1)" class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-phuctech-stone">+</button>
                        </div>
                        <button onclick="confirmQVAddToCart()" class="flex-1 h-11 bg-phuctech-black text-white text-xs font-semibold rounded-full hover:bg-phuctech-charcoal transition-colors">
                            Thêm vào giỏ hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ngăn kéo Giỏ Hàng (Cart Drawer) -->
    <div id="cart-drawer" class="fixed inset-0 z-50 hidden">
        <div onclick="closeCartDrawer()" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl flex flex-col">
            <div class="px-6 py-4 border-b border-neutral-200 flex items-center justify-between">
                <h3 class="font-serif text-lg font-bold">Giỏ Hàng (<span id="drawer-cart-count">0</span>)</h3>
                <button onclick="closeCartDrawer()" class="p-2 hover:bg-phuctech-stone rounded-full"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <!-- Thanh tiến trình Freeship -->
            <div class="bg-phuctech-stone px-6 py-3 border-b border-neutral-200/70">
                <p id="freeship-text" class="text-xs text-phuctech-black mb-1.5"></p>
                <div class="w-full h-1.5 bg-neutral-200 rounded-full overflow-hidden">
                    <div id="freeship-bar" class="h-full bg-phuctech-black transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>

            <!-- Danh sách sản phẩm trong giỏ -->
            <div id="cart-items-list" class="flex-1 overflow-y-auto px-6 py-4 divide-y divide-neutral-100"></div>

            <!-- Form thông tin giao hàng & Thanh toán -->
            <div id="cart-footer-box" class="border-t border-neutral-200 px-6 py-4 bg-white space-y-3">
                <!-- Mã giảm giá -->
                <div class="flex gap-2">
                    <input type="text" id="cart-promo-input" aria-label="Mã giảm giá" maxlength="30" placeholder="Nhập mã giảm giá" class="min-w-0 flex-1 bg-phuctech-stone text-xs uppercase rounded-full px-4 py-2 focus:outline-none">
                    <button type="button" id="cart-promo-apply" onclick="applyCartPromo()" class="shrink-0 px-4 py-2 bg-phuctech-charcoal text-white text-xs font-semibold rounded-full disabled:opacity-50">Áp dụng</button>
                </div>
                <p id="cart-promo-msg" class="hidden text-xs font-medium"></p>

                <!-- Tổng tiền -->
                <div class="space-y-1 text-xs pt-2 border-t border-neutral-100">
                    <div class="flex justify-between text-phuctech-muted"><span>Tạm tính</span><span id="cart-subtotal" class="text-phuctech-black font-semibold">0₫</span></div>
                    <div id="cart-discount-line" class="hidden flex justify-between text-emerald-600"><span>Giảm giá (10%)</span><span id="cart-discount-val">-0₫</span></div>
                    <div class="flex justify-between text-phuctech-muted"><span>Phí vận chuyển</span><span id="cart-shipping-val" class="text-phuctech-black font-semibold">30.000₫</span></div>
                    <div class="flex justify-between text-base font-bold text-phuctech-black pt-1.5 border-t border-neutral-200"><span>Tổng cộng</span><span id="cart-total-val">0₫</span></div>
                </div>

                <button type="button" onclick="openCheckout()" class="w-full py-3 bg-phuctech-black text-white text-xs sm:text-sm font-semibold rounded-full hover:bg-phuctech-charcoal transition-all shadow-md">
                    Đặt Hàng Ngay
                </button>
            </div>
        </div>
    </div>

    <div id="checkout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="checkout-title">
        <form id="checkout-form" onsubmit="event.preventDefault(); submitStoreOrder(event.submitter)" class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white p-5 shadow-xl sm:p-8">
            <div class="mb-5 flex items-center justify-between gap-2">
                <h2 id="checkout-title" class="font-serif text-2xl font-bold">Thanh toán</h2>
                <button type="button" onclick="closeCheckout(true)" class="text-xs font-semibold underline">Quay lại giỏ hàng</button>
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="space-y-3">
                    <h3 class="text-sm font-bold">Địa chỉ nhận hàng</h3>
                    <label class="block text-xs">Họ tên người nhận
                        <input id="checkout-fullname" autocomplete="name" required maxlength="120" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </label>
                    <label class="block text-xs">Số điện thoại
                        <input id="checkout-phone" type="tel" autocomplete="tel" required maxlength="25" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </label>
                    <label class="block text-xs">Email nhận thông báo (không bắt buộc)
                        <input id="checkout-email" type="email" autocomplete="email" maxlength="254" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </label>
                    <label class="block text-xs">Địa chỉ giao hàng
                        <textarea id="checkout-address" autocomplete="street-address" required maxlength="300" rows="2" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </label>
                    <fieldset class="space-y-2 text-xs">
                        <legend class="mb-2 text-sm font-bold">Phương thức thanh toán</legend>
                        <label class="flex items-center gap-2 rounded-xl border border-neutral-300 p-3">
                            <input type="radio" name="payment_method" value="cod" checked required> Thanh toán khi nhận hàng (COD)
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-neutral-300 p-3">
                            <input type="radio" name="payment_method" value="bank_transfer"> Chuyển khoản
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-neutral-200 p-3 text-neutral-500">
                            <input type="radio" name="payment_method" disabled> Ví điện tử · Chưa hỗ trợ
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-neutral-200 p-3 text-neutral-500">
                            <input type="radio" name="payment_method" disabled> Thẻ ngân hàng · Chưa hỗ trợ
                        </label>
                    </fieldset>
                </div>
                <div class="space-y-3 rounded-xl bg-phuctech-stone p-4 text-xs">
                    <h3 class="text-sm font-bold">Đơn hàng của bạn</h3>
                    <ul id="checkout-items" class="space-y-2"></ul>
                    <div class="space-y-1">
                        <label for="checkout-promo-input" class="font-semibold">Mã giảm giá</label>
                        <div class="flex gap-2">
                            <input type="text" id="checkout-promo-input" maxlength="30" placeholder="Nhập mã giảm giá" class="min-w-0 flex-1 rounded-full border border-neutral-200 px-3 py-2 uppercase" onkeydown="if (event.key === 'Enter') { event.preventDefault(); if (!event.repeat) document.getElementById('checkout-promo-apply').click(); }">
                            <button type="button" id="checkout-promo-apply" onclick="applyCartPromo('checkout')" class="shrink-0 rounded-full bg-phuctech-charcoal px-4 py-2 font-semibold text-white disabled:opacity-50">Áp dụng</button>
                        </div>
                        <p id="checkout-promo-msg" class="hidden text-xs font-medium" role="status"></p>
                    </div>
                    <dl class="space-y-2 border-t border-neutral-200 pt-3">
                        <div class="flex justify-between"><dt>Tạm tính</dt><dd id="checkout-review-subtotal"></dd></div>
                        <div class="flex justify-between"><dt>Giảm giá</dt><dd id="checkout-review-discount"></dd></div>
                        <div class="flex justify-between"><dt>Vận chuyển</dt><dd id="checkout-review-shipping"></dd></div>
                        <div class="flex justify-between border-t border-neutral-200 pt-2 text-sm font-bold"><dt>Tổng thanh toán</dt><dd id="checkout-review-total"></dd></div>
                    </dl>
                    <p id="checkout-error" class="hidden text-red-700" role="alert"></p>
                    <button type="submit" class="w-full rounded-xl bg-phuctech-black py-3 font-semibold text-white disabled:opacity-50">Xác nhận đặt hàng</button>
                </div>
            </div>
        </form>
    </div>

    <dialog id="bank-transfer-dialog" aria-labelledby="bank-transfer-title" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-sm overflow-y-auto rounded-2xl bg-white p-6 text-phuctech-black shadow-xl backdrop:bg-black/50">
        <div class="space-y-3">
            <h2 id="bank-transfer-title" class="font-serif text-xl font-bold">Chuyển khoản đơn hàng</h2>
            <p class="text-xs text-phuctech-muted">Yêu cầu hết hạn sau 5 phút nếu cửa hàng chưa xác nhận đã nhận tiền.</p>
            <p id="bank-transfer-countdown" class="text-sm font-semibold text-amber-700"></p>
            <div id="bank-transfer-details" class="space-y-3">
            <img id="bank-transfer-qr" alt="Mã VietQR chuyển khoản MB Bank" referrerpolicy="no-referrer" class="mx-auto w-48 rounded-lg">
            <p id="bank-transfer-qr-error" class="hidden text-xs text-phuctech-muted">Không tải được mã QR. Bạn có thể nhập thông tin bên dưới trong ứng dụng ngân hàng.</p>
            <dl class="space-y-1.5 rounded-xl bg-phuctech-stone p-3 text-sm">
                <div class="flex justify-between gap-2"><dt>Ngân hàng</dt><dd id="bank-transfer-bank"></dd></div>
                <div class="flex justify-between gap-2"><dt>Số tài khoản</dt><dd id="bank-transfer-account" class="font-mono"></dd></div>
                <div class="flex justify-between gap-2"><dt>Chủ tài khoản</dt><dd id="bank-transfer-recipient"></dd></div>
                <div class="flex justify-between gap-2"><dt>Số tiền</dt><dd id="bank-transfer-amount" class="font-bold"></dd></div>
                <div class="flex justify-between gap-2"><dt>Nội dung</dt><dd id="bank-transfer-reference" class="font-mono"></dd></div>
            </dl>
            </div>
            <form method="dialog"><button class="w-full rounded-xl bg-phuctech-black py-2.5 text-sm font-semibold text-white">Đóng</button></form>
        </div>
    </dialog>

    <!-- Modal Thêm / Sửa Sản Phẩm trong Admin -->
    <div id="admin-product-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl animate-fade-up">
            <div class="flex items-center justify-between pb-3 border-b border-neutral-100">
                <h3 id="prod-modal-title" class="font-serif text-xl font-bold">Thêm Sản Phẩm Mới</h3>
                <button onclick="closeProductFormModal()" class="p-1.5 hover:bg-phuctech-stone rounded-full"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
            <form id="admin-product-form" class="space-y-4 mt-4">
                <input type="hidden" id="edit-prod-id">
                <div>
                    <label class="block text-xs font-semibold mb-1">Tên sản phẩm</label>
                    <input type="text" id="edit-prod-name" required class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Danh mục</label>
                        <select id="edit-prod-cat" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs">
                            <option value="ao">Áo</option>
                            <option value="quan">Quần</option>
                            <option value="phukien">Phụ kiện</option>
                            <option value="giaydep">Giày dép</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Giá bán (VNĐ)</label>
                        <input type="number" id="edit-prod-price" required min="50000" step="10000" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tồn kho</label>
                        <input type="number" id="edit-prod-stock" required min="0" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nhãn nổi bật</label>
                        <select id="edit-prod-badge" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs">
                            <option value="new">Mới</option>
                            <option value="sale">Giảm giá (-20%)</option>
                            <option value="none">Không nhãn</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">URL Hình ảnh (Unsplash)</label>
                    <input type="url" id="edit-prod-img" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Mô tả ngắn</label>
                    <textarea id="edit-prod-desc" rows="2" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs"></textarea>
                </div>
                <div>
                    <label for="edit-prod-specs" class="block text-xs font-semibold mb-1">Thông số nổi bật (mỗi dòng một thông số)</label>
                    <textarea id="edit-prod-specs" rows="2" maxlength="400" class="w-full bg-phuctech-bg border border-neutral-300 rounded-xl px-3.5 py-2 text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeProductFormModal()" class="px-4 py-2 rounded-full text-xs font-semibold bg-phuctech-stone">Hủy</button>
                    <button type="submit" class="px-5 py-2 rounded-full text-xs font-semibold bg-phuctech-black text-white">Lưu sản phẩm</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lịch Sử Đơn Hàng Của Khách (My Orders) -->
    <dialog id="customer-profile-dialog" aria-labelledby="customer-profile-title" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl bg-white p-0 text-phuctech-black shadow-2xl backdrop:bg-black/50"
            oncancel="if (this.querySelector('[type=submit]').disabled) event.preventDefault()">
        <form id="customer-profile-form" onsubmit="event.preventDefault(); saveCustomerProfile(this)" class="space-y-4 p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="customer-profile-title" class="font-serif text-2xl font-bold">Hồ sơ của tôi</h2>
                    <p id="customer-profile-identity" class="mt-1 break-words text-sm text-phuctech-muted"></p>
                </div>
                <button type="button" onclick="this.closest('dialog').close()" class="rounded-full border border-neutral-200 px-3 py-2 text-xs font-semibold disabled:opacity-50">Đóng</button>
            </div>
            <div class="relative flex h-32 items-center justify-center overflow-hidden rounded-xl bg-phuctech-stone">
                <span class="text-xs text-phuctech-muted">Ảnh bìa hồ sơ</span>
                <img id="customer-profile-cover" alt="Ảnh bìa hồ sơ" class="absolute inset-0 hidden h-full w-full object-cover">
            </div>
            <div class="space-y-2 text-xs">
                <label for="customer-profile-file" class="block font-semibold">Đổi ảnh bìa</label>
                <input id="customer-profile-file" name="cover" type="file" accept="image/jpeg,image/png,image/webp" onchange="previewProfileCover(this)" class="w-full text-xs file:mr-2 file:rounded-full file:border-0 file:bg-phuctech-stone file:px-3 file:py-2">
                <p class="text-phuctech-muted">JPG, PNG hoặc WebP, tối đa 10 MB. Ảnh sẽ được thu nhỏ trước khi lưu.</p>
                <label id="customer-profile-remove-label" class="hidden items-center gap-2">
                    <input id="customer-profile-remove" type="checkbox" name="removeCover" value="1"> Xóa ảnh bìa hiện tại
                </label>
            </div>
            <label class="block text-xs font-semibold">Số điện thoại
                <input id="customer-profile-phone" name="phone" type="tel" autocomplete="tel" maxlength="25" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 text-sm">
            </label>
            <label class="block text-xs font-semibold">Địa chỉ giao hàng
                <textarea id="customer-profile-address" name="address" autocomplete="street-address" maxlength="300" rows="2" class="mt-1 w-full rounded-xl border border-neutral-200 px-3 py-2 text-sm"></textarea>
            </label>
            <p id="customer-profile-error" role="alert" class="hidden rounded-xl bg-red-50 p-3 text-xs text-red-700"></p>
            <button type="submit" class="w-full rounded-xl bg-phuctech-black py-3 text-sm font-semibold text-white disabled:opacity-50">Lưu hồ sơ</button>
        </form>
    </dialog>

    <div id="my-orders-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl animate-fade-up">
            <div class="flex items-center justify-between pb-3 border-b border-neutral-100">
                <div>
                    <h3 class="font-serif text-xl font-bold">Đơn Hàng Của Tôi</h3>
                    <p class="text-xs text-phuctech-muted">Lịch sử đặt hàng được đồng bộ trực tiếp với hệ thống</p>
                </div>
                <button onclick="document.getElementById('my-orders-modal').classList.add('hidden')" class="p-1.5 hover:bg-phuctech-stone rounded-full"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
            <div id="my-orders-list" class="mt-4 max-h-80 overflow-y-auto space-y-3"></div>
        </div>
    </div>

    <!-- Modal Quên Mật Khẩu -->
    <dialog id="forgot-modal" aria-labelledby="forgot-title" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-6 shadow-xl backdrop:bg-black/50">
        <form onsubmit="event.preventDefault(); submitForgotPassword(this)">
            <h3 id="forgot-title" class="font-serif text-xl font-bold">Khôi phục mật khẩu</h3>
            <p class="text-xs text-phuctech-muted mt-1.5">Nhập email đã đăng ký để nhận mã OTP.</p>
            <label class="mt-4 block text-xs font-semibold">Email đã đăng ký
                <input type="email" id="forgot-email" name="email" autocomplete="email" maxlength="254" required class="mt-1 w-full rounded-xl border border-neutral-300 px-4 py-2.5">
            </label>
            <p id="forgot-message" role="status" class="hidden mt-3 text-xs"></p>
            <div class="flex gap-2 mt-4">
                <button type="button" onclick="this.closest('dialog').close()" class="flex-1 py-2.5 rounded-full bg-phuctech-stone text-xs font-semibold">Đóng</button>
                <button type="submit" class="flex-1 py-2.5 rounded-full bg-phuctech-black text-white text-xs font-semibold disabled:opacity-50">Gửi mã OTP</button>
            </div>
        </form>
    </dialog>
    <dialog id="reset-password-dialog" aria-labelledby="reset-title" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-6 shadow-xl backdrop:bg-black/50">
        <form onsubmit="event.preventDefault(); submitPasswordReset(this)" class="space-y-4">
            <div class="flex items-start justify-between gap-3">
                <h3 id="reset-title" class="font-serif text-xl font-bold">Đặt lại mật khẩu</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="rounded-full border border-neutral-200 px-3 py-1.5 text-xs font-semibold hover:bg-phuctech-stone">Đóng</button>
            </div>
            <p class="text-xs text-phuctech-muted">Nếu tài khoản hợp lệ, mã 6 số sẽ được gửi đến <strong id="reset-email-label" class="break-all"></strong>. Mã có hiệu lực trong 10 phút.</p>
            <label class="block text-xs font-semibold">Mã OTP
                <input type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required class="mt-1 w-full rounded-xl border border-neutral-300 px-4 py-2.5 text-center font-mono tracking-widest">
            </label>
            <label class="block text-xs font-semibold">Mật khẩu mới
                <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required class="mt-1 w-full rounded-xl border border-neutral-300 px-4 py-2.5">
            </label>
            <label class="block text-xs font-semibold">Xác nhận mật khẩu mới
                <input type="password" name="confirmation" autocomplete="new-password" minlength="8" maxlength="72" required class="mt-1 w-full rounded-xl border border-neutral-300 px-4 py-2.5">
            </label>
            <p id="reset-message" role="alert" class="hidden text-xs text-red-700"></p>
            <button type="submit" class="w-full rounded-full bg-phuctech-black py-2.5 text-xs font-semibold text-white disabled:opacity-50">Lưu mật khẩu mới</button>
            <button type="button" onclick="this.closest('dialog').close(); openForgotModal()" class="w-full text-center text-xs font-semibold underline">Đổi email hoặc yêu cầu mã mới</button>
        </form>
    </dialog>

    <!-- Toast Thông Báo Nhanh -->
    <div id="toast-box" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

