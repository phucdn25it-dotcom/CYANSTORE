        // ==========================================
        // 4. ADMIN DASHBOARD (5 TAB ĐỒNG BỘ)
        // ==========================================
        async function switchAdminTab(tabName) {
            if (!canOpenWorkspace() || (appState.currentUser.role === 'staff' && !['orders', 'warehouse', 'staff'].includes(tabName))) return;
            const titles = {
                dashboard: 'Tổng Quan Hệ Thống',
                reports: 'Báo cáo cửa hàng',
                products: 'Quản Lý Sản Phẩm',
                orders: 'Quản Lý Đơn Hàng',
                customers: 'Danh Sách Khách Hàng',
                settings: 'Cài Đặt Cửa Hàng',
                staff: 'Nhân Viên',
                warehouse: 'Kho Hàng',
                activity: 'Nhật Ký Hoạt Động'
            };
            document.getElementById('admin-page-title').textContent = titles[tabName] || 'Quản Trị';

            document.querySelectorAll('.admin-tab-panel').forEach(panel => {
                panel.classList.toggle('hidden', panel.id !== `admin-tab-${tabName}`);
            });

            document.querySelectorAll('.admin-nav-btn').forEach(btn => {
                const active = btn.dataset.adminTab === tabName;
                btn.classList.toggle('bg-white/10', active);
                if (active) btn.setAttribute('aria-current', 'page');
                else btn.removeAttribute('aria-current');
                if (btn.closest('aside')) {
                    btn.className = active
                        ? 'admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white/10 text-white transition-all'
                        : 'admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-neutral-400 hover:text-white hover:bg-white/5 transition-all';
                }
            });

            document.getElementById('admin-mobile-nav').close();
            try {
                await requestStore();
                if (!canOpenWorkspace()) {
                    switchMainView('storefront');
                    return;
                }
                renderStoreSettings();
                refreshAllAdminViews();
                if (tabName === 'reports') renderStoreReport();
            } catch (error) {
                showToast(error.message);
            }
        }

        function refreshAllAdminViews() {
            const staff = appState.currentUser.role === 'staff';
            document.getElementById('workspace-role-label').textContent = staff ? 'Khu vực nhân viên' : 'Khu vực quản trị';
            document.querySelectorAll('.admin-nav-btn').forEach(button => {
                button.classList.toggle('hidden', staff && !['orders', 'warehouse', 'staff'].includes(button.dataset.adminTab));
            });
            document.getElementById('admin-create-staff-panel').classList.toggle('hidden', staff);
            renderWarehouse();
            renderStaffDirectory();
            document.getElementById('sidebar-order-count').textContent = appState.orders.length;
            document.getElementById('admin-initials').textContent = appState.currentUser.initials;
            document.getElementById('admin-name').textContent = appState.currentUser.name;
            document.getElementById('admin-email').textContent = appState.currentUser.email;

            if (staff) {
                renderAdminOrdersTable();
                lucide.createIcons();
                return;
            }
            // Cập nhật KPI & Badge đếm
            const totalRevenue = appState.orders.reduce((sum, order) => sum + (order.status === 'Hoàn thành' ? order.total : 0), 0);
            document.getElementById('kpi-revenue').textContent = formatVND(totalRevenue);
            document.getElementById('kpi-orders').textContent = appState.orders.length;
            document.getElementById('kpi-products').textContent = appState.products.length;
            document.getElementById('sidebar-product-count').textContent = appState.products.length;
            document.getElementById('kpi-customers').textContent = appState.customers.length;
            document.getElementById('kpi-platinum').textContent = appState.customers.filter(customer => customer.tier === 'Platinum').length;

            renderRevenueChart('7d');
            renderDashboardTopAndRecent();
            if (document.getElementById('admin-tab-reports')) renderStoreReport();
            renderAdminProductsTable();
            renderAdminOrdersTable();
            renderAdminCustomersTable();
            renderActivityLogs();
            lucide.createIcons();
        }

        const adminPageSize = 10;
        const lowStockThreshold = 5;
        const adminPagination = new Map();

        function paginateAdminList(id, rows, label, render, filterKey = '') {
            let pager = adminPagination.get(id);
            if (!pager) {
                const content = document.getElementById(id);
                const table = content.closest('table');
                const footer = document.createElement('nav');
                footer.setAttribute('aria-label', 'Phân trang ' + label);
                footer.className = 'flex flex-wrap items-center justify-end gap-2 border-t border-neutral-100 px-4 py-3 text-xs sm:px-5';
                footer.innerHTML = `
                    <button type="button" class="rounded-lg border border-neutral-200 bg-phuctech-stone px-3 py-2 hover:bg-neutral-200 disabled:opacity-40">← Trước</button>
                    <span class="rounded-lg border border-neutral-200 px-3 py-2 text-phuctech-muted" aria-live="polite"></span>
                    <button type="button" class="rounded-lg border border-neutral-200 bg-phuctech-stone px-3 py-2 hover:bg-neutral-200 disabled:opacity-40">Tiếp →</button>`;
                const [previous, status, next] = footer.children;
                pager = { page: 1, filterKey, footer, previous, status, next };
                (table?.parentElement.matches('.overflow-x-auto') && !table.parentElement.matches('.rounded-2xl')
                    ? table.parentElement : table || content).after(footer);
                const turnPage = (delta, button, otherButton) => {
                    pager.page += delta;
                    render();
                    if (button.disabled) otherButton.focus({ preventScroll: true });
                };
                previous.addEventListener('click', () => turnPage(-1, previous, next));
                next.addEventListener('click', () => turnPage(1, next, previous));
                adminPagination.set(id, pager);
            }
            if (pager.filterKey !== filterKey) {
                pager.filterKey = filterKey;
                pager.page = 1;
            }
            const pageCount = Math.max(1, Math.ceil(rows.length / adminPageSize));
            pager.page = Math.min(pager.page, pageCount);
            pager.footer.classList.toggle('hidden', pageCount === 1);
            pager.previous.disabled = pager.page === 1;
            pager.next.disabled = pager.page === pageCount;
            pager.status.textContent = `Trang ${pager.page} / ${pageCount}`;
            const start = (pager.page - 1) * adminPageSize;
            return rows.slice(start, start + adminPageSize);
        }

        function renderActivityLogs() {
            const labels = {
                login: 'Đăng nhập', 'create-product': 'Thêm sản phẩm', 'update-product': 'Sửa sản phẩm',
                'delete-product': 'Xóa sản phẩm', 'order-status': 'Cập nhật trạng thái đơn',
                'confirm-goods': 'Xác nhận kiểm hàng', 'confirm-transfer': 'Xác nhận chuyển khoản',
                'cancel-transfer': 'Hủy yêu cầu chuyển khoản', 'add-order-note': 'Thêm ghi chú nội bộ',
                'create-staff': 'Tạo tài khoản nhân viên', 'stock-move': 'Điều chỉnh kho', settings: 'Cập nhật cài đặt'
            };
            const query = document.getElementById('admin-activity-search').value.trim().toLowerCase();
            const rows = (appState.activityLogs || []).filter(log =>
                [log.name, log.email, labels[log.action], log.target, log.detail].some(value => (value || '').toLowerCase().includes(query)));
            document.getElementById('admin-activity-list').innerHTML = paginateAdminList(
                'admin-activity-list', rows, 'nhật ký hoạt động', renderActivityLogs, query).map(log => `
                <tr>
                    <td class="whitespace-nowrap px-5 py-3">${escapeHtml(log.createdAt)}</td>
                    <td class="px-5 py-3"><span class="block font-semibold">${escapeHtml(log.name)}</span>
                        <span class="text-phuctech-muted">${escapeHtml(log.email)} · ${log.role === 'admin' ? 'Quản trị viên' : 'Nhân viên'}</span></td>
                    <td class="px-5 py-3">${escapeHtml(labels[log.action] || log.action)}</td>
                    <td class="px-5 py-3">${escapeHtml(log.target || '—')}</td>
                    <td class="px-5 py-3">${escapeHtml(log.detail || '—')}</td>
                </tr>
            `).join('') || '<tr><td colspan="5" class="p-5 text-phuctech-muted">Chưa có hoạt động phù hợp.</td></tr>';
        }

        async function submitStaffAccount(form) {
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const errorBox = document.getElementById('admin-staff-error');
            submit.disabled = true;
            errorBox.classList.add('hidden');
            try {
                await requestStore('create-staff', Object.fromEntries(new FormData(form)));
                form.reset();
                renderStaffDirectory();
                showToast('Đã tạo tài khoản nhân viên.');
            } catch (error) {
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            } finally {
                submit.disabled = false;
            }
        }

        function renderStaffDirectory() {
            document.getElementById('staff-directory').innerHTML = paginateAdminList(
                'staff-directory', appState.staffDirectory, 'nhân viên', renderStaffDirectory).map(person => `
                <tr><td class="px-5 py-3 font-semibold">${escapeHtml(person.name)}</td><td class="px-5 py-3">${escapeHtml(person.email)}</td></tr>
            `).join('') || '<tr><td colspan="2" class="p-5 text-phuctech-muted">Chưa có tài khoản nhân viên.</td></tr>';
        }

        function renderWarehouse() {
            renderWarehouseStock();
            const select = document.getElementById('warehouse-product');
            const selected = select.value;
            select.replaceChildren(new Option('Chọn sản phẩm', ''), ...appState.products.map(product =>
                new Option(product.name + ' · Tồn: ' + product.stock, product.id)));
            if (Array.from(select.options).some(option => option.value === selected)) select.value = selected;

            renderWarehouseHistory();
        }

        function renderWarehouseHistory() {
            document.getElementById('warehouse-history').innerHTML = paginateAdminList(
                'warehouse-history', appState.stockMovements, 'lịch sử nhập xuất kho', renderWarehouseHistory).map(move => `
                <tr>
                    <td class="p-3 whitespace-nowrap">${escapeHtml(move.createdAt)}</td>
                    <td class="p-3 font-semibold">${escapeHtml(move.productName)}</td>
                    <td class="p-3 whitespace-nowrap">${move.direction === 'in' ? 'Nhập +' : 'Xuất −'}${escapeHtml(move.quantity)}</td>
                    <td class="p-3 whitespace-nowrap">${escapeHtml(move.stockBefore)} → ${escapeHtml(move.stockAfter)}</td>
                    <td class="p-3">${escapeHtml(move.reason)}</td>
                    <td class="p-3">${escapeHtml(move.actor)}</td>
                </tr>
            `).join('') || '<tr><td colspan="6" class="p-5 text-phuctech-muted">Chưa có lượt nhập hoặc xuất kho.</td></tr>';
        }

        function renderWarehouseStock() {
            const normalize = value => String(value ?? '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
            const key = normalize(document.getElementById('warehouse-stock-search').value.trim());
            const products = appState.products.filter(product =>
                [product.name, '#' + product.id, CATEGORY_LABELS[product.category]].some(value => normalize(value).includes(key)))
                .sort((a, b) => a.stock - b.stock);
            document.getElementById('warehouse-stock-list').innerHTML = paginateAdminList(
                'warehouse-stock-list', products, 'tồn kho', renderWarehouseStock, key).map(product => `
                <tr>
                    <td class="px-5 py-3 font-mono text-xs">#${product.id}</td>
                    <td class="px-5 py-3 font-semibold">${escapeHtml(product.name)}</td>
                    <td class="px-5 py-3 text-phuctech-muted">${escapeHtml(CATEGORY_LABELS[product.category] || '—')}</td>
                    <td class="px-5 py-3 text-center font-semibold ${product.stock <= lowStockThreshold ? 'text-red-700' : ''}">${product.stock}</td>
                </tr>
            `).join('') || '<tr><td colspan="4" class="p-5 text-phuctech-muted">Không tìm thấy sản phẩm.</td></tr>';
        }

        async function submitStockMovement(form) {
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const errorBox = document.getElementById('warehouse-error');
            const data = new FormData(form);
            submit.disabled = true;
            errorBox.classList.add('hidden');
            try {
                await requestStore('stock-move', {
                    productId: Number(data.get('productId')), direction: data.get('direction'),
                    quantity: Number(data.get('quantity')), reason: data.get('reason')
                });
                form.elements.namedItem('quantity').value = '';
                form.elements.namedItem('reason').value = '';
                refreshAllAdminViews();
                renderStorefrontProducts();
                showToast('Đã cập nhật tồn kho.');
            } catch (error) {
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            } finally {
                submit.disabled = false;
            }
        }

        function renderRevenueChart(period) {
            const day = 86400000;
            const today = parseStoreDate(appState.today);
            const daily = period === '7d';
            const ranges = daily ? [1, 1, 1, 1, 1, 1, 1] : [2, 7, 7, 7, 7];
            const dateLabel = new Intl.DateTimeFormat('vi-VN', { day: 'numeric', month: 'numeric', timeZone: 'Asia/Ho_Chi_Minh' });
            const completed = appState.orders.filter(order => order.status === 'Hoàn thành');
            let start = today - (daily ? 6 : 29) * day;
            const data = ranges.map(days => {
                const end = start + days * day;
                const value = completed.reduce((sum, order) => {
                    const date = parseStoreDate(order.ordered_at);
                    return date >= start && date < end ? sum + order.total : sum;
                }, 0);
                const label = daily ? dateLabel.format(start) : dateLabel.format(start) + '–' + dateLabel.format(end - day);
                start = end;
                return { label, value };
            });
            const max = Math.max(1, ...data.map(point => point.value));
            const middle = max * 0.5;

            document.getElementById('chart-btn-7d').className = period === '7d' ? 'px-3 py-1 rounded-full text-xs font-semibold bg-phuctech-black text-white' : 'px-3 py-1 rounded-full text-xs font-semibold text-phuctech-muted';
            document.getElementById('chart-btn-30d').className = period === '30d' ? 'px-3 py-1 rounded-full text-xs font-semibold bg-phuctech-black text-white' : 'px-3 py-1 rounded-full text-xs font-semibold text-phuctech-muted';

            document.getElementById('revenue-chart-bars').innerHTML = data.map(d => {
                const color = d.value <= middle ? '#ef4444' : d.value <= max * 0.8 ? '#f59e0b' : '#10b981';
                return `
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                    <span class="text-[10px] font-bold text-phuctech-black opacity-0 group-hover:opacity-100 transition-opacity">${formatVND(d.value)}</span>
                    <div class="w-full max-w-[42px] rounded-t-xl transition-all duration-500" title="${formatVND(d.value)}" style="height: ${(d.value / max) * 85}%; background-color: ${color}"></div>
                    <span class="text-[11px] font-medium text-phuctech-muted">${d.label}</span>
                </div>
            `;
            }).join('');
        }

        function renderStoreReport() {
            const days = Number(document.getElementById('report-period').value);
            const today = parseStoreDate(appState.today);
            const start = today - (days - 1) * 86400000;
            const previousStart = start - days * 86400000;
            const orders = appState.orders.filter(order => {
                const date = parseStoreDate(order.ordered_at);
                return Number.isFinite(date) && date >= start && date < today + 86400000;
            });
            const previousOrders = appState.orders.filter(order => {
                const date = parseStoreDate(order.ordered_at);
                return Number.isFinite(date) && date >= previousStart && date < start;
            });
            const completed = orders.filter(order => order.status === 'Hoàn thành');
            const revenue = completed.reduce((sum, order) => sum + order.total, 0);
            const previousRevenue = previousOrders.filter(order => order.status === 'Hoàn thành')
                .reduce((sum, order) => sum + order.total, 0);
            const formatChange = (current, previous) => {
                if (!previous) return current ? '↑ Có phát sinh trong kỳ' : 'Chưa có dữ liệu kỳ trước';
                const change = Math.round((current - previous) / previous * 100);
                return (change >= 0 ? '↑ ' : '↓ ') + Math.abs(change) + '% so với kỳ trước';
            };
            const renderChange = (id, current, previous) => {
                const element = document.getElementById(id);
                element.textContent = formatChange(current, previous);
                element.classList.toggle('text-red-600', Boolean(previous) && current < previous);
                element.classList.toggle('text-emerald-600', !previous || current >= previous);
            };
            const previousCustomers = new Set(previousOrders.map(order => order.email).filter(Boolean));
            const customerCount = new Set(orders.map(order => order.email).filter(Boolean)).size;
            const previousCustomerCount = previousCustomers.size;
            document.getElementById('report-period-label').textContent =
                new Intl.DateTimeFormat('vi-VN', { dateStyle: 'medium', timeZone: 'Asia/Ho_Chi_Minh' }).format(start) + ' – ' +
                new Intl.DateTimeFormat('vi-VN', { dateStyle: 'medium', timeZone: 'Asia/Ho_Chi_Minh' }).format(today);
            document.getElementById('report-customers').textContent = customerCount.toLocaleString('vi-VN');
            renderChange('report-customers-change', customerCount, previousCustomerCount);
            document.getElementById('report-orders').textContent = orders.length.toLocaleString('vi-VN');
            renderChange('report-orders-change', orders.length, previousOrders.length);
            document.getElementById('report-completion').textContent =
                (orders.length ? Math.round(completed.length / orders.length * 100) : 0) + '%';
            document.getElementById('report-revenue').textContent = formatVND(revenue);

            const bins = days <= 7 ? 7 : 15;
            const buckets = Array.from({ length: bins }, (_, index) => {
                const bucketStart = start + Math.floor(index * days / bins) * 86400000;
                const bucketEnd = start + Math.floor((index + 1) * days / bins) * 86400000;
                const bucketOrders = orders.filter(order => {
                    const date = parseStoreDate(order.ordered_at);
                    return date >= bucketStart && date < bucketEnd;
                });
                return { date: bucketStart, count: bucketOrders.length, revenue: bucketOrders
                    .filter(order => order.status === 'Hoàn thành').reduce((sum, order) => sum + order.total, 0) };
            });
            const max = Math.max(1, ...buckets.map(bucket => bucket.count));
            const width = 900, height = 250, left = 44, right = 16, top = 18, bottom = 30;
            const plotWidth = width - left - right, plotHeight = height - top - bottom;
            const points = buckets.map((bucket, index) => ({
                x: left + index * plotWidth / Math.max(1, buckets.length - 1),
                y: top + plotHeight - bucket.count / max * plotHeight,
                ...bucket
            }));
            const line = points.map(point => point.x + ',' + point.y).join(' ');
            const area = `${left},${top + plotHeight} ${line} ${left + plotWidth},${top + plotHeight}`;
            const labels = [0, Math.floor((bins - 1) / 2), bins - 1].map(index => {
                const point = points[index];
                return `<text x="${point.x}" y="${height - 7}" text-anchor="middle" fill="#78716c" font-size="11">${new Intl.DateTimeFormat('vi-VN', { day: 'numeric', month: 'short', timeZone: 'Asia/Ho_Chi_Minh' }).format(point.date)}</text>`;
            }).join('');
            const guides = [0, .5, 1].map(fraction => {
                const y = top + plotHeight * fraction;
                const value = Math.round(max * (1 - fraction));
                return `<line x1="${left}" y1="${y}" x2="${left + plotWidth}" y2="${y}" stroke="#e7e5e4"/><text x="${left - 9}" y="${y + 4}" text-anchor="end" fill="#78716c" font-size="10">${value}</text>`;
            }).join('');
            document.getElementById('report-chart').innerHTML = `<svg viewBox="0 0 ${width} ${height}" class="h-full w-full" preserveAspectRatio="none" role="img" aria-label="Biểu đồ ${orders.length} đơn hàng trong ${days} ngày"><title>Số đơn hàng theo ngày, doanh thu hoàn thành ${formatVND(revenue)}</title>${guides}<polygon points="${area}" fill="#c6a15b" fill-opacity=".16"/><polyline points="${line}" fill="none" stroke="#c6a15b" stroke-width="2.5" vector-effect="non-scaling-stroke" stroke-linejoin="round" stroke-linecap="round"/>${labels}</svg>`;

            const productQuantities = new Map();
            completed.forEach(order => {
                (order.items || []).forEach(item => {
                    const key = item.name || ('Sản phẩm #' + item.productId);
                    productQuantities.set(key, (productQuantities.get(key) || 0) + Number(item.quantity || 0));
                });
            });
            document.getElementById('report-top-products').innerHTML = [...productQuantities]
                .sort((a, b) => b[1] - a[1]).slice(0, 7).map(([name, quantity]) =>
                    `<div class="flex items-center justify-between gap-3 py-2 text-xs"><span class="truncate text-phuctech-black">${escapeHtml(name)}</span><span class="shrink-0 font-semibold text-phuctech-gold">${quantity}</span></div>`).join('') || '<p class="py-3 text-xs text-phuctech-muted">Chưa có sản phẩm bán hoàn thành trong kỳ.</p>';
            const statusCounts = new Map();
            orders.forEach(order => statusCounts.set(order.status, (statusCounts.get(order.status) || 0) + 1));
            document.getElementById('report-statuses').innerHTML = [...statusCounts].sort((a, b) => b[1] - a[1])
                .map(([status, count]) => `<div class="flex items-center justify-between gap-3 py-2 text-xs"><span class="text-phuctech-black">${escapeHtml(status)}</span><span class="font-semibold">${count}</span></div>`).join('') || '<p class="py-3 text-xs text-phuctech-muted">Chưa có đơn hàng trong kỳ.</p>';
            const spentByCustomer = new Map();
            completed.forEach(order => {
                const key = order.email || order.customer;
                const current = spentByCustomer.get(key) || { name: order.customer, total: 0 };
                current.total += order.total;
                spentByCustomer.set(key, current);
            });
            document.getElementById('report-top-customers').innerHTML = [...spentByCustomer.values()]
                .sort((a, b) => b.total - a.total).slice(0, 7).map(customer =>
                    `<div class="flex items-center justify-between gap-3 py-2 text-xs"><span class="truncate text-phuctech-black">${escapeHtml(customer.name)}</span><span class="shrink-0 font-semibold text-phuctech-gold">${formatVND(customer.total)}</span></div>`).join('') || '<p class="py-3 text-xs text-phuctech-muted">Chưa có đơn hoàn thành trong kỳ.</p>';
        }

        function exportStoreReport() {
            const days = Number(document.getElementById('report-period').value);
            const today = parseStoreDate(appState.today);
            const start = today - (days - 1) * 86400000;
            const orders = appState.orders.filter(order => {
                const date = parseStoreDate(order.ordered_at);
                return Number.isFinite(date) && date >= start && date < today + 86400000;
            });
            const rows = [['Mã đơn', 'Ngày đặt', 'Khách hàng', 'Email', 'Trạng thái', 'Phương thức thanh toán', 'Tổng thanh toán'],
                ...orders.map(order => [order.id, order.date, order.customer, order.email, order.status, order.paymentMethod, order.total])];
            const csv = '\uFEFF' + rows.map(row => row.map(value => '"' + String(value ?? '').replace(/"/g, '""') + '"').join(',')).join('\r\n');
            const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
            const link = document.createElement('a');
            link.href = url;
            link.download = 'cyanstore-bao-cao-' + days + '-ngay.csv';
            link.click();
            URL.revokeObjectURL(url);
        }

        function formatOrderItems(items) {
            if (typeof items === 'string') return items;
            if (!Array.isArray(items)) return '';
            return items.map(item => {
                if (typeof item === 'string') return item;
                if (!item || typeof item !== 'object') return '';
                const name = String(item.name ?? '').trim();
                if (!name) return '';
                const variant = [item.color, item.size && item.size !== 'Tiêu chuẩn' ? item.size : '']
                    .map(value => String(value ?? '').trim()).filter(Boolean).join(', ');
                const quantity = Number(item.quantity);
                return `${name}${variant ? ` (${variant})` : ''}${Number.isInteger(quantity) && quantity > 0 ? ` × ${quantity}` : ''}`;
            }).filter(Boolean).join(', ');
        }

        function renderDashboardTopAndRecent() {
            const topProducts = appState.topProductIds.map(id => appState.products.find(product => product.id === id)).filter(Boolean);
            document.getElementById('dashboard-top-products').innerHTML = topProducts.map(p => `
                <div class="flex items-center gap-3">
                    <img src="${escapeHtml(p.image)}" class="w-11 h-12 rounded-xl object-cover bg-phuctech-stone shrink-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-phuctech-black truncate">${escapeHtml(p.name)}</p>
                        <p class="text-[11px] text-phuctech-muted">${CATEGORY_LABELS[p.category]} • Kho: ${p.stock}</p>
                    </div>
                    <span class="text-xs font-bold text-phuctech-black">${formatVND(p.price)}</span>
                </div>
            `).join('') || '<p class="text-xs text-phuctech-muted">Chưa có dữ liệu bán hàng theo sản phẩm.</p>';

            document.getElementById('dashboard-recent-orders').innerHTML = appState.orders.slice(0, 4).map(o => `
                <tr>
                    <td class="py-3 px-6 font-mono font-bold">${o.id}</td>
                    <td class="py-3 px-6 font-medium">${escapeHtml(o.customer)}</td>
                    <td class="py-3 px-6 text-phuctech-muted max-w-[220px] truncate">${escapeHtml(formatOrderItems(o.items))}</td>
                    <td class="py-3 px-6 font-bold">${formatVND(o.total)}</td>
                    <td class="py-3 px-6"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-phuctech-stone">${o.status}</span></td>
                </tr>
            `).join('');
        }

        // CRUD Sản phẩm Admin -> Đồng bộ trực tiếp Storefront
        function renderAdminProductsTable() {
            const q = document.getElementById('admin-prod-search').value.trim().toLowerCase();
            const cat = document.getElementById('admin-prod-cat-filter').value;

            const filtered = appState.products.filter(p =>
                (cat === 'all' || p.category === cat) &&
                (p.name.toLowerCase().includes(q) || ('#' + p.id).includes(q))
            ).sort((a, b) => a.stock - b.stock);

            document.getElementById('admin-product-result-count').textContent = filtered.length + ' sản phẩm';
            document.getElementById('admin-products-tbody').innerHTML = paginateAdminList(
                'admin-products-tbody', filtered, 'sản phẩm', renderAdminProductsTable, JSON.stringify([cat, q])).map(p => `
                <tr class="hover:bg-phuctech-bg/60">
                    <td class="py-3.5 px-6">
                        <div class="flex items-center gap-3">
                            <img src="${escapeHtml(p.image)}" class="w-11 h-14 rounded-xl object-cover bg-phuctech-stone shrink-0">
                            <div>
                                <p class="font-semibold text-phuctech-black">${escapeHtml(p.name)}</p>
                                <p class="text-[11px] text-phuctech-muted">ID: #${p.id}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-6">${CATEGORY_LABELS[p.category]}</td>
                    <td class="py-3.5 px-6 font-bold">${formatVND(p.price)}</td>
                    <td class="py-3.5 px-6 text-center font-semibold ${p.stock <= lowStockThreshold ? 'text-red-700' : ''}">${p.stock}</td>
                    <td class="py-3.5 px-6 text-right space-x-2">
                        <button onclick="openProductFormModal(${p.id})" class="px-3 py-1.5 rounded-lg bg-phuctech-stone hover:bg-neutral-200 font-semibold">Sửa</button>
                        <button onclick="deleteAdminProduct(${p.id})" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-semibold">Xóa</button>
                    </td>
                </tr>
            `).join('') || '<tr><td colspan="5" class="px-6 py-8 text-center text-phuctech-muted">Không tìm thấy sản phẩm phù hợp.</td></tr>';
        }

        function openProductFormModal(id = null) {
            const modal = document.getElementById('admin-product-modal');
            if (id) {
                const p = appState.products.find(item => item.id === id);
                document.getElementById('prod-modal-title').textContent = 'Chỉnh Sửa Sản Phẩm';
                document.getElementById('edit-prod-id').value = p.id;
                document.getElementById('edit-prod-name').value = p.name;
                document.getElementById('edit-prod-cat').value = p.category;
                document.getElementById('edit-prod-price').value = p.price;
                document.getElementById('edit-prod-stock').value = p.stock;
                document.getElementById('admin-product-form').dataset.expectedStock = p.stock;
                document.getElementById('edit-prod-badge').value = p.badge || 'none';
                document.getElementById('edit-prod-img').value = p.image;
                document.getElementById('edit-prod-desc').value = p.description;
                document.getElementById('edit-prod-specs').value = p.specs.join('\n');
            } else {
                document.getElementById('prod-modal-title').textContent = 'Thêm Sản Phẩm Mới';
                document.getElementById('admin-product-form').reset();
                document.getElementById('edit-prod-id').value = '';
            }
            modal.classList.remove('hidden');
        }

        function closeProductFormModal() {
            document.getElementById('admin-product-modal').classList.add('hidden');
        }

        async function deleteAdminProduct(id) {
            if (!window.confirm('Xóa sản phẩm này khỏi cửa hàng?')) return;
            try {
                await requestStore('delete-product', { id });
                refreshAllAdminViews();
                renderStorefrontProducts();
            } catch (error) {
                showToast(error.message);
            }
        }

        // Quản lý Đơn hàng Admin
        function filterAdminOrders(status) {
            appState.orderFilter = status;
            document.querySelectorAll('.order-filter-btn').forEach(btn => {
                const isMatch = btn.dataset.orderFilter === status;
                btn.setAttribute('aria-pressed', String(isMatch));
                btn.className = isMatch
                    ? 'order-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-phuctech-black text-white'
                    : 'order-filter-btn px-4 py-2 rounded-full text-xs font-medium bg-phuctech-stone text-phuctech-black';
            });
            renderAdminOrdersTable();
        }

        function renderAdminOrdersTable() {
            const normalize = value => String(value ?? '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
            const search = document.getElementById('admin-order-search').value.trim();
            const key = normalize(search);
            const phone = /^[+\d .()-]+$/.test(search) ? search.replace(/\D/g, '') : '';
            const matchesSearch = order => !key || [order.id, order.customer, order.phone].some(value => normalize(value).includes(key))
                || (phone && String(order.phone).replace(/\D/g, '').includes(phone));
            const transfers = (appState.pendingTransfers || []).filter(matchesSearch);
            document.getElementById('admin-pending-transfers').innerHTML = paginateAdminList(
                'admin-pending-transfers', transfers, 'chuyển khoản chờ xác nhận', renderAdminOrdersTable, key).map(order => `
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 text-xs">
                    <div class="space-y-1">
                        <p class="font-semibold">${escapeHtml(order.customer)} · ${formatVND(order.total)}</p>
                        <p class="text-phuctech-muted">Nội dung: <span class="font-mono">${escapeHtml(order.id.replace(/^#/, ''))}</span></p>
                        <p class="text-phuctech-muted">${escapeHtml(formatOrderItems(order.items))}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-order-id="${escapeHtml(order.id)}" data-action="confirm-transfer" onclick="reviewBankTransfer(this)" class="rounded-full bg-phuctech-black px-3 py-2 text-white">Xác nhận đã nhận tiền</button>
                        ${appState.currentUser.role === 'admin' ? `<button type="button" data-order-id="${escapeHtml(order.id)}" data-action="cancel-transfer" onclick="reviewBankTransfer(this)" class="rounded-full border border-neutral-200 px-3 py-2">Hủy yêu cầu</button>` : ''}
                    </div>
                </div>
            `).join('') || '<p class="py-3 text-xs text-phuctech-muted">Không có yêu cầu chuyển khoản phù hợp.</p>';
            const filter = appState.orderFilter;
            const list = appState.orders.filter(order => {
                if (!matchesSearch(order)) return false;
                if (filter === 'needs-check') return order.status === 'Chờ xác nhận' && !order.goodsCheckedAt;
                if (filter === 'ready') return order.status === 'Chờ xác nhận' && Boolean(order.goodsCheckedAt);
                return filter === 'all' || order.status === filter;
            });
            document.getElementById('admin-order-result-count').textContent = 'Hiển thị ' + list.length + ' đơn hàng';

            document.getElementById('admin-orders-tbody').innerHTML = paginateAdminList(
                'admin-orders-tbody', list, 'đơn hàng', renderAdminOrdersTable, JSON.stringify([filter, key])).map(o => `
                <tr class="hover:bg-phuctech-bg/60" role="row">
                    <td class="py-3.5 px-6 font-mono font-bold" role="cell" data-label="Mã đơn">
                        ${o.id}
                        <span class="block font-sans font-normal text-[11px] text-phuctech-muted">
                            Thời gian đặt: ${o.date}${o.orderTime ? '' : ' · Chưa ghi giờ'}
                        </span>
                    </td>
                    <td class="py-3.5 px-6" role="cell" data-label="Khách hàng & địa chỉ">
                        <p class="font-semibold text-phuctech-black">${escapeHtml(o.customer)} • ${escapeHtml(o.phone)}</p>
                        <p class="text-[11px] text-phuctech-muted">${escapeHtml(o.address)}</p>
                    </td>
                    <td class="py-3.5 px-6 max-w-xs" role="cell" data-label="Chi tiết sản phẩm">
                        ${escapeHtml(formatOrderItems(o.items))}
                        ${o.goodsCheckedAt ? `<span class="mt-1 block text-[11px] text-emerald-700">Đã kiểm hàng: ${escapeHtml(o.goodsCheckedAt)} · ${escapeHtml(o.goodsCheckedBy)}</span>`
                            : o.status === 'Chờ xác nhận' ? `<button type="button" data-order-id="${escapeHtml(o.id)}" onclick="reviewOrderGoods(this)" class="mt-1 block font-semibold underline">Kiểm tra hàng hóa</button>` : ''}
                        <button type="button" data-order-id="${escapeHtml(o.id)}" onclick="openStaffOrderNotes(this)" class="mt-2 block font-semibold underline">Ghi chú nội bộ</button>
                    </td>
                    <td class="py-3.5 px-6 font-bold" role="cell" data-label="Tổng thanh toán">
                        ${formatVND(o.total)}
                        ${o.paymentMethod === 'cod' ? '<span class="block text-[11px] font-normal text-phuctech-muted">Thanh toán khi nhận hàng</span>' : ''}
                        ${o.paymentMethod === 'bank_transfer' ? '<span class="block text-[11px] font-normal text-phuctech-muted">Chuyển khoản MB Bank · Đối soát thủ công</span>' : ''}
                        ${o.paymentConfirmedBy ? `<span class="block text-[11px] font-normal text-emerald-700">Đã nhận tiền: ${escapeHtml(o.paymentConfirmedAt)} · ${escapeHtml(o.paymentConfirmedBy)}</span>` : ''}
                    </td>
                    <td class="py-3.5 px-6" role="cell" data-label="Trạng thái xử lý">
                        <select onchange="updateOrderStatus('${o.id}', this.value)" ${availableOrderStatuses(o).length === 1 ? 'disabled' : ''} class="bg-phuctech-stone border border-neutral-200 rounded-full px-3 py-1.5 text-xs font-semibold focus:outline-none disabled:opacity-60">
                            ${availableOrderStatuses(o).map(st => `<option value="${st}" ${o.status === st ? 'selected' : ''}>${st}</option>`).join('')}
                        </select>
                    </td>
                </tr>
            `).join('') || '<tr><td colspan="5" class="px-6 py-8 text-center text-phuctech-muted">Không tìm thấy đơn hàng phù hợp.</td></tr>';
        }

        function renderStaffOrderNotes(notes) {
            document.getElementById('admin-order-notes-list').innerHTML = notes.map(note => `
                <li class="rounded-xl bg-phuctech-stone p-3 text-xs">
                    <p class="font-semibold">${escapeHtml(note.author)} · ${escapeHtml(note.createdAt)}</p>
                    <p class="mt-1 whitespace-pre-wrap break-words">${escapeHtml(note.body)}</p>
                </li>`
            ).join('') || '<li class="text-xs text-phuctech-muted">Chưa có ghi chú nào.</li>';
        }

        async function openStaffOrderNotes(button) {
            const id = button.dataset.orderId;
            const dialog = document.getElementById('admin-order-notes-dialog');
            const form = dialog.querySelector('form');
            const submit = form.querySelector('[type="submit"]');
            const errorBox = document.getElementById('admin-order-notes-error');
            form.reset();
            form.dataset.orderId = id;
            submit.disabled = true;
            errorBox.classList.add('hidden');
            document.getElementById('admin-order-notes-reference').textContent = id;
            document.getElementById('admin-order-notes-list').textContent = 'Đang tải ghi chú…';
            dialog.showModal();
            try {
                const { notes } = await requestStore('order-notes', { id });
                if (dialog.open && form.dataset.orderId === id) {
                    renderStaffOrderNotes(notes);
                    submit.disabled = false;
                }
            } catch (error) {
                if (!dialog.open || form.dataset.orderId !== id) return;
                document.getElementById('admin-order-notes-list').textContent = '';
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            }
        }

        async function saveStaffOrderNote(form) {
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const close = form.querySelector('[type="button"]');
            const errorBox = document.getElementById('admin-order-notes-error');
            const body = form.elements.namedItem('body');
            form.dataset.saving = '1';
            submit.disabled = close.disabled = true;
            errorBox.classList.add('hidden');
            try {
                const { notes } = await requestStore('add-order-note', { id: form.dataset.orderId, body: body.value });
                body.value = '';
                renderStaffOrderNotes(notes);
                showToast('Đã lưu ghi chú nội bộ.');
            } catch (error) {
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            } finally {
                delete form.dataset.saving;
                submit.disabled = close.disabled = false;
            }
        }

        function availableOrderStatuses(order) {
            if (appState.currentUser?.role !== 'staff') {
                const canShip = order.status === 'Đang giao' || order.status === 'Hoàn thành' || (order.status === 'Chờ xác nhận' && order.goodsCheckedAt);
                return canShip ? ['Chờ xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'] : ['Chờ xác nhận', 'Đã hủy'];
            }
            if (order.status === 'Chờ xác nhận' && !order.goodsCheckedAt) return [order.status];
            const next = { 'Chờ xác nhận': 'Đang giao', 'Đang giao': 'Hoàn thành' }[order.status];
            return next ? [order.status, next] : [order.status];
        }

        function reviewBankTransfer(button) {
            const { orderId, action } = button.dataset;
            const order = (appState.pendingTransfers || []).find(item => item.id === orderId);
            if (!order) return;

            const dialog = document.getElementById('admin-transfer-dialog');
            const form = dialog.querySelector('form');
            document.getElementById('admin-transfer-details').classList.remove('hidden');
            document.getElementById('admin-goods-details').classList.add('hidden');
            const confirmed = action === 'confirm-transfer';
            form.dataset.orderId = orderId;
            form.dataset.action = action;
            document.getElementById('admin-transfer-title').textContent = confirmed ? 'Xác nhận chuyển khoản' : 'Hủy yêu cầu chuyển khoản';
            document.getElementById('admin-transfer-description').textContent = confirmed
                ? 'Đối chiếu số tiền và nội dung trong tài khoản ngân hàng. Sau khi xác nhận, đơn sẽ chuyển vào danh sách xử lý.'
                : 'Yêu cầu sẽ bị hủy và số lượng hàng đang giữ sẽ được trả về kho.';
            document.getElementById('admin-transfer-customer').textContent = order.customer;
            document.getElementById('admin-transfer-total').textContent = formatVND(order.total);
            document.getElementById('admin-transfer-reference').textContent = order.id.replace(/^#/, '');
            document.getElementById('admin-transfer-error').classList.add('hidden');
            form.querySelector('[type="submit"]').textContent = confirmed ? 'Xác nhận đã nhận tiền' : 'Hủy yêu cầu';
            dialog.showModal();
        }

        function reviewOrderGoods(button) {
            const id = button.dataset.orderId;
            const order = appState.orders.find(item => item.id === id && item.status === 'Chờ xác nhận' && !item.goodsCheckedAt);
            if (!order) return;
            const dialog = document.getElementById('admin-transfer-dialog');
            const form = dialog.querySelector('form');
            form.dataset.orderId = id;
            form.dataset.action = 'confirm-goods';
            document.getElementById('admin-transfer-title').textContent = 'Kiểm tra hàng hóa';
            document.getElementById('admin-transfer-description').textContent = 'Đối chiếu đúng sản phẩm, màu sắc, kích cỡ và số lượng trước khi xác nhận.';
            document.getElementById('admin-transfer-details').classList.add('hidden');
            document.getElementById('admin-goods-details').classList.remove('hidden');
            document.getElementById('admin-goods-order').textContent = id + ' · ' + order.customer;
            const items = appState.itemsToCheck?.[id] || [];
            document.getElementById('admin-goods-items').replaceChildren(...(items.length ? items.map(item => {
                const size = item.size === 'Tiêu chuẩn' ? '' : ' · ' + item.size;
                const row = document.createElement('li');
                row.textContent = item.name + ' · ' + item.color + size + ' · ×' + item.quantity;
                return row;
            }) : [Object.assign(document.createElement('li'), { textContent: order.items })]));
            document.getElementById('admin-transfer-error').classList.add('hidden');
            form.querySelector('[type="submit"]').textContent = 'Xác nhận đã kiểm hàng';
            dialog.showModal();
        }

        async function submitBankTransferReview(form) {
            const { orderId, action } = form.dataset;
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const back = form.querySelector('[type="button"]');
            const errorBox = document.getElementById('admin-transfer-error');
            errorBox.classList.add('hidden');
            submit.disabled = back.disabled = true;
            try {
                await requestStore(action, { id: orderId });
                form.closest('dialog').close();
                refreshAllAdminViews();
                showToast({
                    'confirm-transfer': 'Đã xác nhận chuyển khoản và đưa đơn vào xử lý.',
                    'cancel-transfer': 'Đã hủy yêu cầu và hoàn tồn kho.',
                    'confirm-goods': 'Đã kiểm tra hàng hóa. Có thể chuyển đơn sang Đang giao.'
                }[action]);
            } catch (error) {
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            } finally {
                submit.disabled = back.disabled = false;
            }
        }

        async function updateOrderStatus(orderId, newStatus) {
            try {
                await requestStore('order-status', { id: orderId, status: newStatus });
                refreshAllAdminViews();
                showToast(`Đã cập nhật đơn ${orderId} sang "${newStatus}"`);
            } catch (error) {
                renderAdminOrdersTable();
                showToast(error.message);
            }
        }

        function renderAdminCustomersTable() {
            const search = document.getElementById('admin-customer-search').value.trim();
            const normalize = value => String(value ?? '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
            const key = normalize(search);
            const phone = /^[+\d .()-]+$/.test(search) ? search.replace(/\D/g, '') : '';
            const customers = appState.customers.filter(customer =>
                [customer.name, customer.email, customer.phone].some(value => normalize(value).includes(key))
                || (phone && String(customer.phone ?? '').replace(/\D/g, '').includes(phone)));
            document.getElementById('admin-customer-result-count').textContent = 'Hiển thị ' + customers.length + ' khách hàng';
            document.getElementById('admin-customers-tbody').innerHTML = paginateAdminList(
                'admin-customers-tbody', customers, 'khách hàng', renderAdminCustomersTable, key).map(c => `
                <tr>
                    <td class="py-3.5 px-6 font-semibold">${escapeHtml(c.name)}</td>
                    <td class="py-3.5 px-6 text-phuctech-muted">${escapeHtml(c.email)} • ${escapeHtml(c.phone)}</td>
                    <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-phuctech-goldLight text-phuctech-black">${escapeHtml(c.tier)}</span></td>
                    <td class="py-3.5 px-6">${c.orders} đơn</td>
                    <td class="py-3.5 px-6 font-bold">${formatVND(c.spent)}</td>
                </tr>
            `).join('') || '<tr><td colspan="5" class="px-6 py-8 text-center text-phuctech-muted">Không tìm thấy khách hàng phù hợp.</td></tr>';
        }


