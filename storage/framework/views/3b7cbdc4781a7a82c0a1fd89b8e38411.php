

<?php $__env->startSection('title', 'Kelola User'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '<?php echo e(session("success")); ?>',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
        });
    </script>
<?php endif; ?>

<div class="container mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#122D4F]">Kelola User</h1>
        <button id="btnAddUser" class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
            Tambah User
        </button>
    </div>


    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Cari user (username/nama)..." value="<?php echo e(request('search')); ?>"
            class="flex-1 px-4 py-2 border rounded bg-white shadow-sm focus:ring-2 focus:ring-blue-300">

        <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded hover:bg-blue-800 transition">Cari</button>

        <?php if(request('search')): ?>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="px-4 py-2 bg-gray-300 text-[#122D4F] rounded hover:bg-gray-400 transition">
                Reset
            </a>
        <?php endif; ?>
    </form>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-[#122D4F] text-white">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Username</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Role</th>
                    <th class="px-4 py-2">Tanggal Daftar</th>
                    <th class="px-4 py-2">Aksi</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-2"><?php echo e($loop->iteration); ?></td>
                        <td class="px-4 py-2"><?php echo e($user->username); ?></td>
                        <td class="px-4 py-2"><?php echo e($user->name); ?></td>
                        <td class="px-4 py-2 capitalize"><?php echo e($user->role); ?></td>
                        <td class="px-4 py-2"><?php echo e($user->created_at->format('d M Y H:i')); ?></td>
                        <td class="px-4 py-2">
                            <a href="#" class="bg-blue-600 text-white px-3 py-1 rounded mr-2 btnEditUser"
                                data-id="<?php echo e($user->id); ?>" data-username="<?php echo e($user->username); ?>" data-name="<?php echo e($user->name); ?>" data-role="<?php echo e($user->role); ?>">
                                Edit
                            </a>
                        </td>
                        <td class="px-4 py-2">
                            <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" method="POST" class="inline-block delete-form">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center">Tidak ada user ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($users->withQueryString()->links()); ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tambah User
    document.getElementById('btnAddUser').addEventListener('click', function () {
        Swal.fire({
            title: 'Tambah User',
            html: `
                    <div class="flex flex-col gap-2 text-left">
                        <input id="username" class="px-3 py-2 border rounded w-full" placeholder="Username">
                        <input id="name" class="px-3 py-2 border rounded w-full" placeholder="Nama">
                        <select id="role" class="px-3 py-2 border rounded w-full">
                            <option value="admin">Admin</option>
                            <option value="kasir">Kasir</option>
                            <option value="pemilik">Pemilik</option>
                        </select>
                        <input type="password" id="password" class="px-3 py-2 border rounded w-full" placeholder="Password">
                    </div>
                `,
            focusConfirm: false,
            preConfirm: () => {
                return {
                    username: document.getElementById('username').value,
                    name: document.getElementById('name').value,
                    role: document.getElementById('role').value,
                    password: document.getElementById('password').value,
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                fetch("<?php echo e(route('admin.users.store')); ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
                    },
                    body: JSON.stringify(result.value)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', 'Gagal membuat user', 'error');
                    }
                });
            }
        });
    });

    // Edit User
    document.querySelectorAll('.btnEditUser').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.dataset.id;
            const username = this.dataset.username;
            const name = this.dataset.name;
            const role = this.dataset.role;

            Swal.fire({
                title: 'Edit User',
                html: `
                    <div class="flex flex-col gap-2 text-left">
                    <input id="username" value="${username}" 
                        class="px-3 py-2 border rounded w-full" placeholder="Username">

                    <input id="name" value="${name}" 
                        class="px-3 py-2 border rounded w-full" placeholder="Nama">

                    <select id="role" class="px-3 py-2 border rounded w-full">
                        <option value="admin" ${role === 'admin' ? 'selected' : ''}>Admin</option>
                        <option value="kasir" ${role === 'kasir' ? 'selected' : ''}>Kasir</option>
                        <option value="pemilik" ${role === 'pemilik' ? 'selected' : ''}>Pemilik</option>
                    </select>

                    <input type="password" id="password" 
                        class="px-3 py-2 border rounded w-full" placeholder="Password baru (opsional)">
                </div>
                `,
                focusConfirm: false,
                preConfirm: () => {
                    return {
                        username: document.getElementById('username').value,
                        name: document.getElementById('name').value,
                        role: document.getElementById('role').value,
                        password: document.getElementById('password').value,
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/users/${id}`, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
                        },
                        body: JSON.stringify(result.value)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil', data.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', 'Gagal mengupdate user', 'error');
                        }
                    });
                }
            });
        });
    });

    // Hapus User (sudah ada, tapi perlu update sedikit agar fetch json)
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const action = this.getAttribute('action');
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "User ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(action, {
                        method: "DELETE",
                        headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil', data.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', 'Gagal menghapus user', 'error');
                        }
                    });
                }
            });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/admin/users.blade.php ENDPATH**/ ?>