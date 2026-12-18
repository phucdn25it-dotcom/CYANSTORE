        // ==========================================
        // 2. XÁC THỰC ĐĂNG NHẬP (USER & ADMIN)
        // ==========================================
        function canOpenWorkspace() {
            return ['admin', 'staff'].includes(appState.currentUser?.role);
        }

        function fillCheckoutProfile() {
            const user = appState.currentUser?.role === 'user' ? appState.currentUser : null;
            document.getElementById('checkout-fullname').value = user?.name || '';
            document.getElementById('checkout-phone').value = user?.phone || '';
            document.getElementById('checkout-address').value = user?.address || '';
            const email = document.getElementById('checkout-email');
            email.value = user?.email || '';
            email.readOnly = Boolean(user);
        }

        let passwordResetEmail;

        function openForgotModal() {
            const dialog = document.getElementById('forgot-modal');
            dialog.querySelector('form').reset();
            const loginEmail = passwordResetEmail || document.getElementById('login-email').value;
            if (loginEmail) document.getElementById('forgot-email').value = loginEmail;
            document.getElementById('forgot-message').classList.add('hidden');
            dialog.showModal();
        }

        async function submitForgotPassword(form) {
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const message = document.getElementById('forgot-message');
            const email = form.elements.namedItem('email').value.trim();
            submit.disabled = true;
            message.classList.add('hidden');
            try {
                await requestStore('forgot-password', { email });
                if (!form.closest('dialog').open) return;
                passwordResetEmail = email;
                form.closest('dialog').close();
                const dialog = document.getElementById('reset-password-dialog');
                dialog.querySelector('form').reset();
                document.getElementById('reset-message').classList.add('hidden');
                document.getElementById('reset-email-label').textContent = email;
                dialog.showModal();
                dialog.querySelector('[name="otp"]').focus();
            } catch (error) {
                message.textContent = error.message;
                message.classList.remove('hidden');
            } finally {
                submit.disabled = false;
            }
        }

        async function submitPasswordReset(form) {
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const errorBox = document.getElementById('reset-message');
            submit.disabled = true;
            errorBox.classList.add('hidden');
            try {
                await requestStore('reset-password', {
                    email: passwordResetEmail, otp: form.elements.namedItem('otp').value,
                    password: form.elements.namedItem('password').value,
                    confirmation: form.elements.namedItem('confirmation').value
                });
                document.getElementById('login-email').value = passwordResetEmail;
                passwordResetEmail = null;
                form.reset();
                form.closest('dialog').close();
                fillCheckoutProfile();
                updateCartUI();
                updateHeaderAuthUI();
                switchMainView('login');
                showToast('Đã đổi mật khẩu. Hãy đăng nhập lại.');
            } catch (error) {
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');
            } finally {
                submit.disabled = false;
            }
        }

        let profilePreviewURL;

        function clearProfilePreview() {
            if (profilePreviewURL) URL.revokeObjectURL(profilePreviewURL);
            profilePreviewURL = null;
        }

        function renderCustomerCover() {
            const image = document.getElementById('customer-profile-cover');
            const hasCover = Boolean(appState.currentUser?.hasCover);
            image.classList.toggle('hidden', !hasCover);
            if (hasCover) image.src = 'api.php?profile-cover=1&v=' + Date.now();
            else image.removeAttribute('src');
            document.getElementById('customer-profile-remove-label').classList.toggle('hidden', !hasCover);
        }

        function showProfileError(message) {
            const error = document.getElementById('customer-profile-error');
            error.textContent = message;
            error.classList.remove('hidden');
        }

        function openCustomerProfile() {
            const user = appState.currentUser;
            if (user?.role !== 'user') return;
            const dialog = document.getElementById('customer-profile-dialog');
            document.getElementById('user-dropdown').classList.add('hidden');
            document.getElementById('customer-profile-form').reset();
            document.getElementById('customer-profile-identity').textContent = user.name + ' · ' + user.email;
            document.getElementById('customer-profile-phone').value = user.phone || '';
            document.getElementById('customer-profile-address').value = user.address || '';
            document.getElementById('customer-profile-error').classList.add('hidden');
            renderCustomerCover();
            dialog.addEventListener('close', clearProfilePreview, { once: true });
            dialog.showModal();
        }

        function previewProfileCover(input) {
            clearProfilePreview();
            document.getElementById('customer-profile-error').classList.add('hidden');
            const file = input.files[0];
            if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024) {
                renderCustomerCover();
                if (file) {
                    input.value = '';
                    showProfileError('Chọn ảnh JPG, PNG hoặc WebP không vượt quá 10 MB.');
                }
                return;
            }
            document.getElementById('customer-profile-remove').checked = false;
            const image = document.getElementById('customer-profile-cover');
            profilePreviewURL = URL.createObjectURL(file);
            image.src = profilePreviewURL;
            image.classList.remove('hidden');
        }

        async function prepareProfileCover(file) {
            const bitmap = await createImageBitmap(file);
            try {
                const ratio = Math.min(1, 1280 / bitmap.width, 640 / bitmap.height);
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(bitmap.width * ratio));
                canvas.height = Math.max(1, Math.round(bitmap.height * ratio));
                const context = canvas.getContext('2d');
                context.fillStyle = '#fff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
                const image = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.8));
                if (!image || image.size > 512 * 1024) throw new Error('Không thể thu nhỏ ảnh bìa. Hãy chọn ảnh khác.');
                return image;
            } finally {
                bitmap.close();
            }
        }

        async function saveCustomerProfile(form) {
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const close = form.querySelector('[type="button"]');
            const payload = new FormData(form);
            const file = document.getElementById('customer-profile-file').files[0];
            submit.disabled = close.disabled = true;
            document.getElementById('customer-profile-error').classList.add('hidden');
            try {
                if (file) payload.set('cover', await prepareProfileCover(file), 'cover.jpg');
                else payload.delete('cover');
                await requestStore('update-profile', payload);
                updateHeaderAuthUI();
                updateCartUI();
                form.reset();
                document.getElementById('customer-profile-phone').value = appState.currentUser.phone;
                document.getElementById('customer-profile-address').value = appState.currentUser.address;
                clearProfilePreview();
                renderCustomerCover();
                fillCheckoutProfile();
                showToast('Đã lưu hồ sơ.');
            } catch (error) {
                showProfileError(error.message || 'Không thể lưu hồ sơ.');
            } finally {
                submit.disabled = close.disabled = false;
            }
        }

        async function loginAccount(email, password, demo = false) {
            await requestStore('login', { email, password, demo });
            const user = appState.currentUser;
            fillCheckoutProfile();
            updateCartUI();
            switchMainView(canOpenWorkspace() ? 'admin' : 'storefront');
            updateHeaderAuthUI();
            showToast('Đăng nhập thành công. Xin chào ' + user.shortName + '!');
        }

        async function quickDemoLogin(role) {
            const email = {
                user: 'khachhang@phuctech.vn',
                staff: 'nhanvien@phuctech.vn',
                admin: 'admin@phuctech.vn'
            }[role];
            if (!email) return;
            try {
                await loginAccount(email, '', true);
            } catch (error) {
                showToast(error.message);
            }
        }

        async function logoutUser() {
            try {
                await requestStore('logout');
                window.location.reload();
            } catch (error) {
                showToast(error.message);
            }
        }

        function updateHeaderAuthUI() {
            const loginBtn = document.getElementById('header-login-btn');
            const userMenu = document.getElementById('header-user-menu');
            const adminBar = document.getElementById('admin-preview-bar');
            const goAdminDropdownBtn = document.getElementById('dropdown-go-admin');
            goAdminDropdownBtn.classList.toggle('hidden', !canOpenWorkspace());
            goAdminDropdownBtn.querySelector('span').textContent = appState.currentUser?.role === 'staff'
                ? 'Vào khu vực nhân viên' : 'Vào trang quản trị';
            document.getElementById('dropdown-profile').classList.toggle('hidden', appState.currentUser?.role !== 'user');
            document.getElementById('dropdown-my-orders').classList.toggle('hidden', appState.currentUser?.role !== 'user');

            if (!appState.currentUser) {
                loginBtn.classList.remove('hidden');
                userMenu.classList.add('hidden');
                adminBar.classList.add('hidden');
            } else {
                loginBtn.classList.add('hidden');
                userMenu.classList.remove('hidden');

                document.getElementById('header-user-avatar').textContent = appState.currentUser.initials;
                const { shortName, role, tier } = appState.currentUser;
                const roleLabel = role === 'user' ? 'Khách hàng ' + tier : tier;
                document.getElementById('header-user-name').textContent = shortName;
                document.getElementById('header-user-role').textContent = roleLabel;
                document.getElementById('dropdown-user-fullname').textContent = appState.currentUser.name;
                document.getElementById('dropdown-user-email').textContent = appState.currentUser.email;

                if (appState.currentUser.role === 'admin') {
                    adminBar.classList.remove('hidden');
                } else {
                    adminBar.classList.add('hidden');
                }
            }
        }

