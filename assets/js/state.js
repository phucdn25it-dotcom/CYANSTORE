let CATEGORY_LABELS = {};
const appState = {
    activeView: 'storefront',
    currentUser: null,
    settings: null,
    storeFilter: { category: 'all', search: '', sort: 'newest' },
    storePage: 1,
    products: [],
    cart: [],
    promoApplied: false,
    quickView: { product: null, color: '', size: 'M', qty: 1 },
    orders: [],
    orderFilter: 'all',
    customers: []
};

let pendingStoreRequest = Promise.resolve();

const storeSearchKey = 'cyanstore:search:' + location.pathname + location.search;

function saveStoreSearch(value) {
    try {
        sessionStorage.setItem(storeSearchKey, value);
    } catch {
        // Search remains usable when browser storage is blocked.
    }
}

function requestStore(action, payload = {}) {
    const request = pendingStoreRequest.then(async () => {
        const options = { cache: 'no-store' };
        if (action) {
            options.method = 'POST';
            options.headers = { 'X-CSRF-Token': appState.csrf };
            if (payload instanceof FormData) {
                payload.set('action', action);
                options.body = payload;
            } else {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify({ action, ...payload });
            }
        }
        const response = await fetch('api.php', options);
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || 'Không thể kết nối cơ sở dữ liệu.');
        Object.assign(appState, result.state);
        CATEGORY_LABELS = appState.categories;
        return result;
    });
    pendingStoreRequest = request.catch(() => {});
    return request;
}

function renderStoreSettings() {
    const { storeName, freeShipThreshold, promoCode } = appState.settings;
    document.querySelectorAll('[data-store-name]').forEach(element => { element.textContent = storeName; });
    document.getElementById('banner-freeship-text').textContent = formatVND(freeShipThreshold);
    document.getElementById('banner-promo-code').textContent = promoCode;
    document.getElementById('setting-store-name').value = storeName;
    document.getElementById('setting-freeship').value = freeShipThreshold;
    document.getElementById('setting-promo').value = promoCode;
    for (const id of ['admin-prod-cat-filter', 'edit-prod-cat']) {
        const select = document.getElementById(id);
        const current = select.value;
        const all = select.querySelector('option[value="all"]');
        select.replaceChildren(...(all ? [all] : []));
        for (const [department, label] of [['fashion', 'Thời trang'], ['tech', 'Công nghệ']]) {
            const group = document.createElement('optgroup');
            group.label = label;
            for (const [code, categoryLabel] of Object.entries(CATEGORY_LABELS)) {
                if (appState.categoryDepartments[code] === department) group.append(new Option(categoryLabel, code));
            }
            if (group.children.length) select.append(group);
        }
        if (Array.from(select.options).some(option => option.value === current)) select.value = current;
    }
}
