        // ==========================================
        // 1. ĐIỀU HƯỚNG GIỮA 3 GIAO DIỆN CHÍNH
        // ==========================================
        async function switchMainView(viewName) {
            if (viewName === 'admin' && !canOpenWorkspace()) return;
            if (!appState.settings && viewName === 'storefront') return;
            appState.activeView = viewName;
            document.getElementById('view-storefront').classList.toggle('hidden', viewName !== 'storefront');
            document.getElementById('view-login').classList.toggle('hidden', viewName !== 'login');
            document.getElementById('view-admin').classList.toggle('hidden', viewName !== 'admin');

            window.scrollTo({ top: 0, behavior: 'smooth' });

            if (viewName === 'storefront') {
                renderStorefrontProducts();
                updateHeaderAuthUI();
            } else if (viewName === 'admin') {
                if (appState.currentUser.role === 'staff') {
                    await switchAdminTab('orders');
                    return;
                }
                try {
                    await requestStore();
                    if (!canOpenWorkspace()) {
                        switchMainView('storefront');
                        return;
                    }
                    renderStoreSettings();
                    refreshAllAdminViews();
                } catch (error) {
                    showToast(error.message);
                }
            }
            lucide.createIcons();
        }

