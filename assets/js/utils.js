        // ==========================================
        // TIỆN ÍCH CHUNG
        // ==========================================
        const formatVND = (num) => new Intl.NumberFormat('vi-VN').format(num) + '₫';
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[char]));

        // MySQL stores order DATETIME values in Asia/Ho_Chi_Minh. Give them an
        // explicit offset so report periods stay correct on browsers in any zone.
        function parseStoreDate(value) {
            if (typeof value !== 'string') return NaN;
            const normalized = /^\d{4}-\d{2}-\d{2}$/.test(value)
                ? `${value}T00:00:00`
                : value.replace(' ', 'T');
            return Date.parse(/[zZ]|[+-]\d{2}:?\d{2}$/.test(normalized) ? normalized : `${normalized}+07:00`);
        }

        function showToast(msg) {
            const box = document.getElementById('toast-box');
            const el = document.createElement('div');
            el.className = 'pointer-events-auto flex items-center gap-2 bg-phuctech-black text-white text-xs font-medium px-4 py-3 rounded-full shadow-lg animate-fade-up';
            el.innerHTML = `<span class="w-2 h-2 rounded-full bg-phuctech-gold"></span><span>${escapeHtml(msg)}</span>`;
            box.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }

        function copyPromoCode() {
            if (!appState.settings) return;
            const tmp = document.createElement('input');
            tmp.value = appState.settings.promoCode;
            document.body.appendChild(tmp);
            tmp.select();
            document.execCommand('copy');
            document.body.removeChild(tmp);
            showToast(`Đã sao chép mã: ${appState.settings.promoCode}`);
        }

