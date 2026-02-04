<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point Of Sales</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeUp 1s ease forwards; }
        @keyframes spin-slow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .animate-spin-slow { animation: spin-slow 30s linear infinite; }
    </style>
</head>
<body class="bg-[#F9F7E4] text-[#122D4F] min-h-screen relative overflow-hidden font-sans">

    <div class="absolute top-0 left-0 w-96 h-96 bg-sky-400 opacity-25 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute top-10 right-10 w-[500px] h-[500px] bg-[#122D4F] opacity-10 rounded-full blur-[150px] animate-spin-slow"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-400 opacity-20 rounded-full blur-3xl animate-ping"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-sky-400 opacity-25 rounded-full blur-3xl animate-pulse"></div>

    <header class="relative z-10 flex justify-between items-center max-w-7xl mx-auto px-6 py-6">
        <div class="flex items-center gap-2">
            <svg class="h-10 w-10 text-[#122D4F]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 2a1 1 0 0 0-1 1v2H4a1 1 0 0 0-1 1v2h18V6a1 1 0 0 0-1-1h-1V3a1 1 0 0 0-1-1H6zM7 4h10v2H7V4zm-3 6v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10H4zm8 3a3 3 0 0 1 3 3h-2a1 1 0 0 0-2 0h-2a3 3 0 0 1 3-3z"/>
            </svg>
            <span class="font-bold text-xl">Kelontong UMI</span>
        </div>
        <div class="flex gap-4">
            <button id="btnLogin" type="button"
                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-full text-sm px-6 py-2.5 text-center shadow transition-transform hover:scale-105">
                Login
            </button>
            <!-- <button id="register-button" type="button"
                class="text-white bg-gray-700 hover:bg-gray-800 font-medium rounded-full text-sm px-6 py-2.5 text-center shadow transition-transform hover:scale-105">
                Register
            </button> -->
        </div>
    </header>

    <main class="relative z-10 flex flex-col items-center justify-center text-center px-6 py-12">
        <h1 class="text-4xl md:text-6xl font-extrabold drop-shadow mb-4 transition-all duration-500 hover:scale-105">
            Selamat datang!
        </h1>
        <p class="max-w-2xl mb-8 text-lg md:text-xl">
            Sistem internal untuk Admin, Kasir, dan Pemilik dalam mengelola operasional toko dengan efisien.
        </p>
    </main>

    <section class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto px-6 py-20 text-center">
        <?php $__currentLoopData = ['Admin' => 'Mengelola data produk, pengguna, laporan pembelian, serta pengaturan sistem.',
                'Kasir' => 'Melakukan transaksi penjualan, mencetak struk, dan melihat riwayat transaksi.',
                'Pemilik' => 'Melihat laporan penjualan dan analisis performa toko.']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role => $desc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="group p-6 bg-white/70 border border-[#E0DECC] rounded-2xl shadow transition-all duration-300 hover:bg-[#122D4F] hover:text-[#F9F7E4]">
                <h3 class="text-xl font-semibold mb-2"><?php echo e($role); ?></h3>
                <p><?php echo e($desc); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <footer class="relative z-10 text-center py-10 text-sm text-[#122D4F]">
        Copyright GabrielSoe 
    </footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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

            const formData = new FormData();
            formData.append('username', result.value.username);
            formData.append('password', result.value.password);

            fetch('/login', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: formData,
            })
            .then(async res => {
                console.log("Fetch response status: ", res.status);
                if (res.ok) {
                    const data = await res.json();
                    console.log("✅ Login Success, redirect ke:", data.redirect);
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

            const formData = new FormData();
            formData.append('username', result.value.username);
            formData.append('name', result.value.name);
            formData.append('password', result.value.password);
            formData.append('password_confirmation', result.value.password_confirmation);
            formData.append('role', result.value.role);

            fetch('/register', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: formData,
            })
            .then(async res => {
                console.log("Fetch response status: ", res.status);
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
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kelunting\resources\views/welcome.blade.php ENDPATH**/ ?>