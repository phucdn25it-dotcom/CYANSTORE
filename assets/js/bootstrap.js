        // ==========================================
        // 5. KHỞI TẠO SỰ KIỆN DOM
        // ==========================================
        document.addEventListener('DOMContentLoaded', async () => {
            try {
                await requestStore();
            } catch (error) {
                showToast(error.message);
                return;
            }
            renderStoreSettings();
            fillCheckoutProfile();
            document.querySelectorAll('[data-demo-login]').forEach(element => {
                element.classList.toggle('hidden', !appState.demo);
            });
            // Mặc định mở ngay Trang Sản Phẩm (Storefront)
            const searchInput = document.getElementById('store-search-input');
            const clearSearch = document.getElementById('store-clear-search');
            try {
                appState.storeFilter.search = sessionStorage.getItem(storeSearchKey) ?? '';
            } catch {
                // Use the default search when browser storage is blocked.
            }
            searchInput.value = appState.storeFilter.search;
            clearSearch.classList.toggle('hidden', !searchInput.value);
            renderStoreCategories();
            updateCartUI();
            updateHeaderAuthUI();
            lucide.createIcons();

            // Mobile Menu Storefront
            document.getElementById('mobile-menu-btn').addEventListener('click', () => {
                document.getElementById('mobile-menu').classList.toggle('hidden');
            });

            // Danh mục Storefront
            document.querySelectorAll('.store-pill, .mobile-nav-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    setStoreCategory(btn.dataset.cat);
                    document.getElementById('mobile-menu').classList.add('hidden');
                });
            });

            // Tìm kiếm & Sắp xếp Storefront
            searchInput.addEventListener('input', (e) => {
                appState.storeFilter.search = e.target.value;
                appState.storePage = 1;
                saveStoreSearch(e.target.value);
                clearSearch.classList.toggle('hidden', !e.target.value);
                renderStorefrontProducts();
            });
            clearSearch.addEventListener('click', () => {
                searchInput.value = '';
                appState.storeFilter.search = '';
                saveStoreSearch('');
                clearSearch.classList.add('hidden');
                renderStorefrontProducts();
            });
            document.getElementById('store-sort-select').addEventListener('change', (e) => {
                appState.storeFilter.sort = e.target.value;
                appState.storePage = 1;
                renderStorefrontProducts();
            });

            // User Dropdown Menu Toggle
            document.getElementById('user-menu-trigger').addEventListener('click', (e) => {
                e.stopPropagation();
                document.getElementById('user-dropdown').classList.toggle('hidden');
            });
            document.addEventListener('click', () => {
                document.getElementById('user-dropdown').classList.add('hidden');
            });

            // Giỏ hàng
            document.getElementById('open-cart-btn').addEventListener('click', openCartDrawer);

            // Form Đăng Nhập
            document.getElementById('toggle-password-btn').addEventListener('click', () => {
                const pwd = document.getElementById('login-password');
                pwd.type = pwd.type === 'password' ? 'text' : 'password';
            });

            document.getElementById('login-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const email = document.getElementById('login-email').value.trim().toLowerCase();
                const password = document.getElementById('login-password').value;
                const errBox = document.getElementById('login-error-box');

                errBox.classList.add('hidden');
                try {
                    await loginAccount(email, password);
                    document.getElementById('login-password').value = '';
                } catch (error) {
                    errBox.classList.remove('hidden');
                    document.getElementById('login-error-text').textContent = error.message;
                }
            });

            const registerForm = document.getElementById('register-form');
            const registerError = document.getElementById('register-error');
            const setRegisterVisible = (visible) => {
                registerForm.classList.toggle('hidden', !visible);
                document.getElementById('login-form').classList.toggle('hidden', visible);
                document.getElementById('register-prompt').classList.toggle('hidden', visible);
                registerError.classList.add('hidden');
                document.getElementById('login-error-box').classList.add('hidden');
            };

            document.getElementById('open-register-btn').addEventListener('click', () => {
                setRegisterVisible(true);
                document.getElementById('register-name').focus();
            });
            document.getElementById('close-register-btn').addEventListener('click', () => {
                registerForm.reset();
                setRegisterVisible(false);
                document.getElementById('login-email').focus();
            });
            registerForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const submit = registerForm.querySelector('[type="submit"]');
                const email = document.getElementById('register-email').value.trim().toLowerCase();
                submit.disabled = true;
                registerError.classList.add('hidden');
                try {
                    await requestStore('register', {
                        name: document.getElementById('register-name').value,
                        email,
                        password: document.getElementById('register-password').value,
                        confirmation: document.getElementById('register-confirmation').value
                    });
                    registerForm.reset();
                    setRegisterVisible(false);
                    document.getElementById('login-email').value = email;
                    const loginPassword = document.getElementById('login-password');
                    loginPassword.value = '';
                    loginPassword.focus();
                    showToast('Đăng ký thành công. Bạn có thể đăng nhập ngay.');
                } catch (error) {
                    registerError.textContent = error.message;
                    registerError.classList.remove('hidden');
                } finally {
                    submit.disabled = false;
                }
            });

            // Admin Navigation Tabs
            document.querySelectorAll('.admin-nav-btn').forEach(btn => {
                btn.addEventListener('click', () => switchAdminTab(btn.dataset.adminTab));
            });
            const mobileAdminMenu = document.getElementById('admin-mobile-nav');
            const mobileAdminTrigger = document.getElementById('admin-mobile-menu-btn');
            mobileAdminTrigger.addEventListener('click', () => {
                mobileAdminMenu.showModal();
                mobileAdminTrigger.setAttribute('aria-expanded', 'true');
            });
            mobileAdminMenu.addEventListener('close', () => mobileAdminTrigger.setAttribute('aria-expanded', 'false'));
            mobileAdminMenu.addEventListener('click', event => {
                if (event.target === mobileAdminMenu) {
                    const { left, right, top, bottom } = mobileAdminMenu.getBoundingClientRect();
                    if (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom) {
                        mobileAdminMenu.close();
                    }
                }
            });
            matchMedia('(min-width: 1024px)').addEventListener('change', event => {
                if (event.matches) mobileAdminMenu.close();
            });

            // Admin Product Search & Filter
            document.getElementById('admin-prod-search').addEventListener('input', renderAdminProductsTable);
            document.getElementById('admin-prod-cat-filter').addEventListener('change', renderAdminProductsTable);
            document.getElementById('report-period').addEventListener('change', renderStoreReport);

            // Admin Save Product (Thêm mới hoặc Sửa)
            document.getElementById('admin-product-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const idVal = document.getElementById('edit-prod-id').value;
                const prodData = {
                    name: document.getElementById('edit-prod-name').value.trim(),
                    category: document.getElementById('edit-prod-cat').value,
                    price: Number(document.getElementById('edit-prod-price').value),
                    stock: Number(document.getElementById('edit-prod-stock').value),
                    badge: document.getElementById('edit-prod-badge').value,
                    image: document.getElementById('edit-prod-img').value.trim(),
                    description: document.getElementById('edit-prod-desc').value.trim(),
                    specs: document.getElementById('edit-prod-specs').value.trim()
                };
                if (idVal) prodData.expectedStock = Number(e.currentTarget.dataset.expectedStock);

                const submit = e.submitter;
                if (submit) submit.disabled = true;
                try {
                    await requestStore('save-product', { id: Number(idVal), ...prodData });
                    showToast(idVal ? 'Đã cập nhật sản phẩm.' : 'Đã thêm sản phẩm mới.');
                    closeProductFormModal();
                    refreshAllAdminViews();
                    renderStorefrontProducts();
                } catch (error) {
                    showToast(error.message);
                } finally {
                    if (submit) submit.disabled = false;
                }
            });

            // Admin Settings Save
            document.getElementById('admin-settings-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                try {
                    await requestStore('settings', {
                        storeName: document.getElementById('setting-store-name').value,
                        freeShipThreshold: Number(document.getElementById('setting-freeship').value),
                        promoCode: document.getElementById('setting-promo').value
                    });
                    renderStoreSettings();
                    updateCartUI();
                    showToast('Đã lưu cài đặt và áp dụng lên cửa hàng.');
                } catch (error) {
                    showToast(error.message);
                }
            });
        });
