import Swal from 'sweetalert2'

window.addEventListener('DOMContentLoaded', () => {
    const loginBtn = document.getElementById('btnLogin');
    const registerBtn = document.getElementById('register-button');

    if (loginBtn) loginBtn.addEventListener('click', showLogin);
    if (registerBtn) registerBtn.addEventListener('click', showRegister);
});

function showLogin() {
    Swal.fire({
        title: 'Login',
        html: `
            <input id="swal-username" class="swal2-input" placeholder="Username">
            <input id="swal-password" type="password" class="swal2-input" placeholder="Password">
        `,
        confirmButtonText: 'Masuk',
        showCancelButton: true,
        focusConfirm: false,
        preConfirm: () => {
            const username = document.getElementById('swal-username').value.trim();
            const password = document.getElementById('swal-password').value;

            if (!username || !password) {
                Swal.showValidationMessage('Semua kolom wajib diisi!');
                return false;
            }

            return { username, password };
        }
    }).then(result => {
        if (result.isConfirmed) {
            Swal.showLoading();
            fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(result.value),
            })
            .then(async res => {
                if (res.ok) {
                    const data = await res.json();
                    console.log('✅ Login Success, redirect ke:', data.redirect);
                    // Delay sedikit agar kelihatan loading
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 800);
                } else {
                    const error = await res.json();
                    Swal.fire('Gagal', error.message || 'Login gagal.', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Gagal', 'Terjadi kesalahan server.', 'error');
            });
        }
    });
}

function showRegister() {
    Swal.fire({
        title: 'Register',
        html: `
            <input id="reg-username" class="swal2-input" placeholder="Username">
            <input id="reg-fullname" class="swal2-input" placeholder="Nama Lengkap">
            <input id="reg-password" type="password" class="swal2-input" placeholder="Password">
            <input id="reg-confirm" type="password" class="swal2-input" placeholder="Konfirmasi Password">
            <select id="reg-role" class="swal2-select">
                <option value="">Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="pemilik">Pemilik</option>
            </select>
        `,
        confirmButtonText: 'Daftar',
        showCancelButton: true,
        focusConfirm: false,
        preConfirm: () => {
            const username = document.getElementById('reg-username').value.trim();
            const name = document.getElementById('reg-fullname').value.trim();
            const password = document.getElementById('reg-password').value;
            const confirm = document.getElementById('reg-confirm').value;
            const role = document.getElementById('reg-role').value;

            if (!username || !name || !password || !confirm || !role) {
                Swal.showValidationMessage('Semua kolom wajib diisi!');
                return false;
            }

            if (password !== confirm) {
                Swal.showValidationMessage('Password tidak cocok!');
                return false;
            }

            return {
                username,
                name,
                password,
                password_confirmation: confirm,
                role
            };
        }
    }).then(result => {
        if (result.isConfirmed) {
            Swal.showLoading();
            fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(result.value),
            })
            .then(async res => {
                if (res.ok) {
                    Swal.fire('Sukses', 'Registrasi berhasil! Silakan login.', 'success');
                } else {
                    const error = await res.json();
                    Swal.fire('Gagal', error.message || 'Registrasi gagal.', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Gagal', 'Terjadi kesalahan server.', 'error');
            });
        }
    });
}
