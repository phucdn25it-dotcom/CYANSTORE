        // ==========================================
        // 3. STOREFRONT: LỌC, HIỂN THỊ & GIỎ HÀNG
        // ==========================================
        function renderStorefrontProducts() {
            const grid = document.getElementById('store-product-grid');
            const empty = document.getElementById('store-empty-state');
            const label = document.getElementById('store-count-label');

            const department = document.getElementById('view-storefront').dataset.department;
            let list = appState.products.filter(product => appState.categoryDepartments[product.category] === department);
            if (appState.storeFilter.category !== 'all') {
                list = list.filter(p => p.category === appState.storeFilter.category);
            }
            if (appState.storeFilter.search.trim() !== '') {
                const q = appState.storeFilter.search.toLowerCase();
                list = list.filter(p => p.name.toLowerCase().includes(q) || p.description.toLowerCase().includes(q));
            }
            if (appState.storeFilter.sort === 'price-asc') {
                list.sort((a, b) => a.price - b.price);
            } else if (appState.storeFilter.sort === 'price-desc') {
                list.sort((a, b) => b.price - a.price);
            } else {
                list.sort((a, b) => b.id - a.id);
            }

            label.textContent = `Hiển thị ${list.length} sản phẩm`;
            const pageSize = 16;
            const pageCount = Math.ceil(list.length / pageSize);
            appState.storePage = Math.max(1, Math.min(appState.storePage, pageCount || 1));
            const pageItems = list.slice((appState.storePage - 1) * pageSize, appState.storePage * pageSize);
            renderStorePagination(pageCount, list.length);

            if (list.length === 0) {
                grid.innerHTML = '';
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');

            grid.innerHTML = pageItems.map(p => {
                let badgeHtml = '';
                if (p.badge === 'new') {
                    badgeHtml = `<span class="absolute top-3 left-3 px-2.5 py-1 bg-white text-phuctech-black text-[10px] font-bold uppercase tracking-wider rounded-full shadow-xs">Mới</span>`;
                } else if (p.badge === 'sale') {
                    const badge = department === 'tech' ? 'Giảm giá' : '-20%';
                    badgeHtml = `<span class="absolute top-3 left-3 px-2.5 py-1 bg-phuctech-black text-white text-[10px] font-bold uppercase tracking-wider rounded-full">${badge}</span>`;
                }

                return `
                    <article class="group flex flex-col">
                        <div class="relative aspect-[3/4] bg-phuctech-stone rounded-2xl overflow-hidden mb-3.5">
                            <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" onerror="this.onerror=null;this.src='https://placehold.co/600x800/F2F1EE/111111?text=CYANSTORE'" onclick="openQuickView(${p.id})" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 cursor-pointer">
                            ${badgeHtml}
                            <div class="absolute inset-x-3 bottom-3 flex gap-2 opacity-100 lg:opacity-0 lg:translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                <button onclick="openQuickView(${p.id})" class="flex-1 py-2.5 bg-white/95 text-phuctech-black text-xs font-semibold rounded-full shadow-md hover:bg-phuctech-black hover:text-white transition-colors">
                                    Xem nhanh
                                </button>
                                <button onclick="quickAddCart(${p.id})" class="w-10 h-10 bg-phuctech-black text-white rounded-full shadow-md hover:bg-phuctech-charcoal flex items-center justify-center shrink-0" title="Thêm vào giỏ">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                        <span class="text-[11px] text-phuctech-muted">${CATEGORY_LABELS[p.category] || 'Thời trang'}</span>
                        <h3 onclick="openQuickView(${p.id})" class="font-serif text-base font-bold text-phuctech-black hover:text-phuctech-gold transition-colors cursor-pointer line-clamp-1 mt-0.5">${escapeHtml(p.name)}</h3>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-sm font-bold text-phuctech-black">${formatVND(p.price)}</span>
                            ${p.originalPrice ? `<span class="text-xs text-phuctech-muted line-through">${formatVND(p.originalPrice)}</span>` : ''}
                        </div>
                        ${renderProductSpecs(p.specs)}
                    </article>
                `;
            }).join('');

            lucide.createIcons();
        }

        function renderStorePagination(pageCount, totalItems) {
            const nav = document.getElementById('store-pagination');
            const summary = document.getElementById('store-pagination-summary');
            const wrapper = document.getElementById('store-pagination-wrap');
            if (pageCount === 0) {
                wrapper.classList.add('hidden');
                nav.innerHTML = '';
                return;
            }
            wrapper.classList.remove('hidden');
            const page = appState.storePage;
            const start = Math.max(1, Math.min(Math.max(1, pageCount - 4), page - 2));
            const pages = Array.from({ length: Math.min(Math.max(1, pageCount), 5) }, (_, index) => start + index);
            const firstItem = (page - 1) * 16 + 1;
            const lastItem = Math.min(page * 16, totalItems);
            summary.textContent = `Showing products ${firstItem}–${lastItem}`;
            nav.innerHTML = `
                <button type="button" data-store-page="${page - 1}" ${pageCount <= 1 || page === 1 ? 'disabled' : ''} aria-label="Previous page" class="grid h-9 w-9 place-items-center rounded-full text-xl text-phuctech-muted transition hover:bg-phuctech-stone hover:text-phuctech-black disabled:cursor-not-allowed disabled:opacity-40">‹</button>
                ${pages.map(number => `<button type="button" data-store-page="${number}" ${number === page ? 'aria-current="page"' : ''} ${pageCount <= 1 ? 'disabled' : ''} aria-label="Page ${number}" class="grid h-9 w-9 place-items-center rounded-full text-xs font-medium transition ${number === page ? 'bg-phuctech-black text-white' : 'text-phuctech-black hover:bg-phuctech-stone'} disabled:cursor-default">${number}</button>`).join('')}
                <button type="button" data-store-page="${page + 1}" ${pageCount <= 1 || page === pageCount ? 'disabled' : ''} aria-label="Next page" class="grid h-9 w-9 place-items-center rounded-full text-xl text-phuctech-muted transition hover:bg-phuctech-stone hover:text-phuctech-black disabled:cursor-not-allowed disabled:opacity-40">›</button>`;
            nav.querySelectorAll('[data-store-page]').forEach(button => button.addEventListener('click', () => {
                const next = Number(button.dataset.storePage);
                if (next < 1 || next > pageCount || next === appState.storePage) return;
                appState.storePage = next;
                renderStorefrontProducts();
                document.getElementById('store-products-area').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }));
        }

        function renderProductSpecs(specs) {
            return specs.length ? `<ul class="mt-2 flex flex-wrap gap-1.5">${specs.map(spec =>
                `<li class="rounded bg-phuctech-stone px-2 py-1 text-[10px] text-phuctech-muted">${escapeHtml(spec)}</li>`
            ).join('')}</ul>` : '';
        }

        function renderStoreCategories() {
            const department = document.getElementById('view-storefront').dataset.department;
            document.querySelectorAll('[data-store-categories]').forEach(container => {
                const all = container.querySelector('[data-cat="all"]');
                container.replaceChildren(all);
                for (const [code, label] of Object.entries(CATEGORY_LABELS)) {
                    if (appState.categoryDepartments[code] !== department) continue;
                    const button = all.cloneNode(false);
                    button.dataset.cat = code;
                    button.textContent = label;
                    container.append(button);
                }
            });
            setStoreCategory('all');
        }

        function setStoreCategory(cat) {
            appState.storeFilter.category = cat;
            appState.storePage = 1;
            document.querySelectorAll('.mobile-nav-btn').forEach(button => {
                const active = button.dataset.cat === cat;
                button.classList.toggle('bg-phuctech-stone', active);
                button.setAttribute('aria-pressed', String(active));
            });
            document.querySelectorAll('.store-pill').forEach(p => {
                const active = p.dataset.cat === cat;
                p.setAttribute('aria-pressed', String(active));
                p.className = active
                    ? 'store-pill active px-4 py-2 rounded-full text-xs font-semibold bg-phuctech-black text-white transition-all whitespace-nowrap'
                    : 'store-pill px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black hover:bg-neutral-200 transition-all whitespace-nowrap';
            });
            renderStorefrontProducts();
        }

        function resetStoreFilters(e) {
            if (e) e.preventDefault();
            appState.storeFilter = { category: 'all', search: '', sort: 'newest' };
            appState.storePage = 1;
            document.getElementById('store-search-input').value = '';
            document.getElementById('store-clear-search').classList.add('hidden');
            saveStoreSearch('');
            document.getElementById('store-sort-select').value = 'newest';
            setStoreCategory('all');
        }

        // Quick View
        function defaultProductSize(product) {
            return product.sizes.includes('M') ? 'M' : product.sizes[0];
        }

        function openQuickView(id) {
            const p = appState.products.find(item => item.id === id);
            if (!p) return;
            appState.quickView = { product: p, color: p.colors[0].name, size: defaultProductSize(p), qty: 1 };

            document.getElementById('qv-img').src = p.image;
            document.getElementById('qv-cat').textContent = CATEGORY_LABELS[p.category];
            document.getElementById('qv-name').textContent = p.name;
            document.getElementById('qv-price').textContent = formatVND(p.price);
            document.getElementById('qv-orig-price').textContent = p.originalPrice ? formatVND(p.originalPrice) : '';
            document.getElementById('qv-desc').textContent = p.description;
            document.getElementById('qv-specs').innerHTML = renderProductSpecs(p.specs);
            document.getElementById('qv-size-group').classList.toggle('hidden', p.sizes.length === 1 && p.sizes[0] === 'Tiêu chuẩn');
            document.getElementById('qv-qty').textContent = '1';

            renderQVSelectors();
            document.getElementById('quick-view-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function renderQVSelectors() {
            const { product, color, size } = appState.quickView;
            document.getElementById('qv-color-label').textContent = color;
            document.getElementById('qv-colors').innerHTML = product.colors.map(c => `
                <button type="button" onclick="appState.quickView.color='${c.name}';renderQVSelectors()" class="w-7 h-7 rounded-full flex items-center justify-center ${c.name === color ? 'ring-2 ring-offset-2 ring-phuctech-black' : ''}">
                    <span class="w-5 h-5 rounded-full border border-neutral-300" style="background:${c.hex}"></span>
                </button>
            `).join('');

            document.getElementById('qv-sizes').innerHTML = product.sizes.map(s => `
                <button type="button" onclick="appState.quickView.size='${s}';renderQVSelectors()" class="py-2 text-xs font-semibold rounded-xl border ${s === size ? 'bg-phuctech-black text-white border-phuctech-black' : 'border-neutral-300 hover:border-phuctech-black'}">${s}</button>
            `).join('');
        }

        function changeQVQty(delta) {
            appState.quickView.qty = Math.max(1, appState.quickView.qty + delta);
            document.getElementById('qv-qty').textContent = appState.quickView.qty;
        }

        function closeQuickView() {
            document.getElementById('quick-view-modal').classList.add('hidden');
        }

        async function confirmQVAddToCart() {
            const { product, color, size, qty } = appState.quickView;
            if (await addItemToCart(product, color, size, qty)) {
                closeQuickView();
                openCartDrawer();
            }
        }

        function quickAddCart(id) {
            const p = appState.products.find(item => item.id === id);
            if (p) addItemToCart(p, p.colors[0].name, defaultProductSize(p), 1);
        }

        async function addItemToCart(product, color, size, qty) {
            try {
                await requestStore('cart-add', { productId: product.id, color, size, delta: qty });
                updateCartUI();
                showToast(`Đã thêm "${product.name}" vào giỏ`);
                return true;
            } catch (error) {
                showToast(error.message);
                return false;
            }
        }

        function updateCartUI() {
            const totalQty = appState.cart.reduce((s, i) => s + i.quantity, 0);
            document.getElementById('header-cart-badge').textContent = totalQty;
            document.getElementById('drawer-cart-count').textContent = totalQty;

            const listEl = document.getElementById('cart-items-list');
            const footerEl = document.getElementById('cart-footer-box');

            if (appState.cart.length === 0) {
                listEl.innerHTML = `<div class="py-16 text-center text-xs text-phuctech-muted">Giỏ hàng của bạn đang trống.</div>`;
                footerEl.classList.add('hidden');
                updateFreeshipBar(0);
                return;
            }
            footerEl.classList.remove('hidden');

            listEl.innerHTML = appState.cart.map((item, index) => `
                <div class="py-3.5 flex gap-3.5">
                    <img src="${escapeHtml(item.image)}" class="w-16 h-20 object-cover rounded-xl bg-phuctech-stone shrink-0">
                    <div class="flex-1">
                        <div class="flex justify-between gap-2">
                            <h4 class="text-xs font-semibold text-phuctech-black line-clamp-1">${escapeHtml(item.name)}</h4>
                            <button onclick="changeCartItem(${index}, 'cart-remove')" class="text-phuctech-muted hover:text-red-600"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                        </div>
                        <p class="text-[11px] text-phuctech-muted mt-0.5">${escapeHtml(item.color)}${item.size === 'Tiêu chuẩn' ? '' : ' • Size ' + escapeHtml(item.size)}</p>
                        <div class="flex items-center justify-between mt-2.5">
                            <div class="flex items-center border border-neutral-200 rounded-full px-1.5 h-6">
                                <button onclick="changeCartItem(${index}, 'cart-change', -1)" class="w-5 text-xs">−</button>
                                <span class="w-5 text-center text-xs font-semibold">${item.quantity}</span>
                                <button onclick="changeCartItem(${index}, 'cart-change', 1)" class="w-5 text-xs">+</button>
                            </div>
                            <span class="text-xs font-bold">${formatVND(item.price * item.quantity)}</span>
                        </div>
                    </div>
                </div>
            `).join('');

            const subtotal = appState.cart.reduce((s, i) => s + i.price * i.quantity, 0);
            const discount = appState.promoApplied ? Math.round(subtotal * 0.1) : 0;
            const afterDiscount = subtotal - discount;
            const ship = afterDiscount >= appState.settings.freeShipThreshold ? 0 : 30000;
            const total = afterDiscount + ship;

            document.getElementById('cart-subtotal').textContent = formatVND(subtotal);
            document.getElementById('cart-discount-line').classList.toggle('hidden', !appState.promoApplied);
            document.getElementById('cart-discount-val').textContent = `-${formatVND(discount)}`;
            document.getElementById('cart-shipping-val').textContent = ship === 0 ? 'Miễn phí' : formatVND(ship);
            document.getElementById('cart-total-val').textContent = formatVND(total);

            updateFreeshipBar(afterDiscount);
            lucide.createIcons();
        }

        function updateFreeshipBar(amount) {
            const threshold = appState.settings.freeShipThreshold;
            const pct = Math.min(100, (amount / threshold) * 100);
            document.getElementById('freeship-bar').style.width = `${pct}%`;
            document.getElementById('freeship-text').innerHTML = amount >= threshold
                ? `Chúc mừng! Đơn hàng được <strong class="text-emerald-700">Miễn phí vận chuyển</strong>`
                : `Mua thêm <strong>${formatVND(threshold - amount)}</strong> để được Miễn phí vận chuyển`;
        }

        async function changeCartItem(index, action, delta) {
            const item = appState.cart[index];
            if (!item) return;
            try {
                const { productId, color, size } = item;
                await requestStore(action, { productId, color, size, delta });
                updateCartUI();
            } catch (error) {
                showToast(error.message);
            }
        }

        async function applyCartPromo(surface = 'cart') {
            const input = document.getElementById(surface + '-promo-input');
            const button = document.getElementById(surface + '-promo-apply');
            const msg = document.getElementById(surface + '-promo-msg');
            const code = input.value.trim().toUpperCase();
            button.disabled = true;
            msg.classList.remove('hidden');
            try {
                await requestStore('promo', { code });
                syncPromoFields();
                updateCartUI();
                updateCheckoutTotals();
            } catch (error) {
                msg.textContent = error.message;
                msg.className = 'text-xs font-medium text-red-600';
            } finally {
                button.disabled = false;
            }
        }

        function syncPromoFields() {
            const code = appState.promoApplied ? appState.settings.promoCode : '';
            for (const surface of ['cart', 'checkout']) {
                document.getElementById(surface + '-promo-input').value = code;
                const msg = document.getElementById(surface + '-promo-msg');
                msg.textContent = code ? `Đã áp dụng mã ${code} (Giảm 10%)` : '';
                msg.className = code ? 'text-xs font-medium text-emerald-600' : 'hidden text-xs font-medium';
            }
        }

        function openCartDrawer() {
            if (!appState.settings) return;
            document.getElementById('cart-drawer').classList.remove('hidden');
            syncPromoFields();
            updateCartUI();
        }
        function closeCartDrawer() { document.getElementById('cart-drawer').classList.add('hidden'); }

        function updateCheckoutTotals() {
            for (const [review, cart] of Object.entries({
                subtotal: 'cart-subtotal', discount: 'cart-discount-val',
                shipping: 'cart-shipping-val', total: 'cart-total-val'
            })) {
                document.getElementById('checkout-review-' + review).textContent =
                    document.getElementById(cart).textContent;
            }
        }

        function openCheckout() {
            if (appState.cart.length === 0) return;
            updateCartUI();
            syncPromoFields();
            updateCheckoutTotals();
            document.getElementById('checkout-items').replaceChildren(...appState.cart.map(item => {
                const row = document.createElement('li');
                row.textContent = item.name + ' × ' + item.quantity;
                return row;
            }));
            document.getElementById('checkout-error').classList.add('hidden');
            closeCartDrawer();
            const dialog = document.getElementById('checkout-modal');
            dialog.classList.replace('hidden', 'flex');
            document.getElementById('checkout-fullname').focus();
        }

        function closeCheckout(returnToCart = false) {
            document.getElementById('checkout-modal').classList.replace('flex', 'hidden');
            if (returnToCart) openCartDrawer();
        }

        let transferCountdown;

        function showBankTransfer(details) {
            const dialog = document.getElementById('bank-transfer-dialog');
            const qr = document.getElementById('bank-transfer-qr');
            const error = document.getElementById('bank-transfer-qr-error');
            const countdown = document.getElementById('bank-transfer-countdown');
            const paymentInfo = document.getElementById('bank-transfer-details');
            for (const key of ['bank', 'account', 'recipient', 'reference', 'amount']) {
                document.getElementById('bank-transfer-' + key).textContent =
                    key === 'amount' ? formatVND(details.amount) : details[key];
            }
            qr.classList.remove('hidden');
            error.classList.add('hidden');
            try {
                const code = qrcode(0, 'M');
                code.addData(details.qrPayload);
                code.make();
                qr.src = code.createDataURL(5, 20);
            } catch {
                qr.classList.add('hidden');
                error.classList.remove('hidden');
            }
            clearInterval(transferCountdown);
            const expiresAt = Date.parse(details.expiresAt);
            const updateCountdown = () => {
                const remaining = Math.max(0, Math.ceil((expiresAt - Date.now()) / 1000));
                if (remaining === 0) {
                    clearInterval(transferCountdown);
                    paymentInfo.classList.add('hidden');
                    countdown.textContent = 'Đã hết hạn. Nếu đã chuyển tiền, hãy liên hệ cửa hàng để đối soát.';
                    return;
                }
                const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
                const seconds = String(remaining % 60).padStart(2, '0');
                countdown.textContent = 'Thời gian còn lại: ' + minutes + ':' + seconds;
            };
            paymentInfo.classList.remove('hidden');
            transferCountdown = setInterval(updateCountdown, 1000);
            updateCountdown();
            dialog.addEventListener('close', () => clearInterval(transferCountdown), { once: true });
            dialog.showModal();
        }

        function openOrderTransfer(orderId) {
            const order = appState.orders.find(item => item.id === orderId);
            if (order?.transfer) {
                document.getElementById('my-orders-modal').classList.add('hidden');
                showBankTransfer(order.transfer);
            }
        }

        async function updateOrderPayment(button, id, paymentMethod) {
            const toCod = paymentMethod === 'cod';
            if (toCod && !window.confirm('Chỉ đổi sang COD nếu bạn chưa chuyển tiền. Tiếp tục?')) return;
            button.disabled = true;
            try {
                const { transfer } = await requestStore('change-payment-method', { id, paymentMethod });
                if (transfer) {
                    document.getElementById('my-orders-modal').classList.add('hidden');
                    showBankTransfer(transfer);
                } else {
                    await openMyOrdersModal();
                    showToast('Đã đổi sang thanh toán khi nhận hàng.');
                }
            } catch (error) {
                showToast(error.message);
                await openMyOrdersModal();
            } finally {
                button.disabled = false;
            }
        }

        // ĐẶT HÀNG TỪ STOREFRONT -> ĐỒNG BỘ SANG ADMIN ORDERS
        async function submitStoreOrder(button) {
            if (appState.cart.length === 0 || !button || button.disabled) return;
            const errorBox = document.getElementById('checkout-error');
            const label = button.textContent;
            errorBox.classList.add('hidden');
            button.disabled = true;
            button.textContent = 'Đang lưu đơn hàng…';
            button.setAttribute('aria-busy', 'true');
            try {
                const { orderId, transfer } = await requestStore('checkout', {
                    name: document.getElementById('checkout-fullname').value,
                    phone: document.getElementById('checkout-phone').value,
                    email: document.getElementById('checkout-email').value,
                    address: document.getElementById('checkout-address').value,
                    paymentMethod: new FormData(document.getElementById('checkout-form')).get('payment_method')
                });
                document.getElementById('cart-promo-input').value = '';
                document.getElementById('cart-promo-msg').classList.add('hidden');
                updateCartUI();
                renderStorefrontProducts();
                closeCheckout();
                if (transfer) showBankTransfer(transfer);
                else showToast(`Đặt hàng thành công (${orderId})!`);
            } catch (error) {
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            } finally {
                button.textContent = label;
                button.removeAttribute('aria-busy');
                button.disabled = false;
            }
        }

        async function openMyOrdersModal() {
            document.getElementById('user-dropdown').classList.add('hidden');
            try {
                await requestStore();
            } catch (error) {
                showToast(error.message);
                return;
            }
            const myOrders = appState.orders.filter(o => o.email === appState.currentUser?.email);
            const listEl = document.getElementById('my-orders-list');

            listEl.innerHTML = myOrders.length === 0
                ? `<p class="text-xs text-phuctech-muted text-center py-8">Bạn chưa có đơn hàng nào.</p>`
                : myOrders.map(o => `
                    <div class="p-4 rounded-xl bg-phuctech-bg border border-neutral-200/80 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold">${o.id}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-phuctech-goldLight text-phuctech-black">${o.status}</span>
                        </div>
                        <p class="text-xs text-phuctech-muted">Thời gian đặt: ${o.date}${o.orderTime ? '' : ' · Chưa ghi giờ'}</p>
                        <p class="text-xs text-phuctech-black">${escapeHtml(o.items)}</p>
                        <p class="text-xs font-bold text-phuctech-black pt-1">Tổng thanh toán: ${formatVND(o.total)}</p>
                        ${o.paymentMethod === 'cod' ? '<p class="text-xs text-phuctech-muted">Thanh toán khi nhận hàng</p>' : ''}
                        ${o.paymentMethod === 'bank_transfer' ? `<p class="text-xs text-phuctech-muted">${o.paymentConfirmedAt ? 'Chuyển khoản đã xác nhận' : 'Chuyển khoản ngân hàng'}</p>` : ''}
                        ${o.transfer ? `<button type="button" onclick="openOrderTransfer('${o.id}')" class="text-xs font-semibold underline">Xem mã VietQR</button>` : ''}
                        ${o.transfer ? `<button type="button" onclick="updateOrderPayment(this, '${o.id}', 'cod')" class="block text-xs font-semibold underline">Đổi sang thanh toán khi nhận hàng</button>` : ''}
                        ${o.paymentMethod === 'cod' && o.status === 'Chờ xác nhận' ? `<button type="button" onclick="updateOrderPayment(this, '${o.id}', 'bank_transfer')" class="block text-xs font-semibold underline">Đổi sang chuyển khoản</button>` : ''}
                    </div>
                `).join('');
            document.getElementById('my-orders-modal').classList.remove('hidden');
        }

