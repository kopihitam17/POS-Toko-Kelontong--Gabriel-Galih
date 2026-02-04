

<?php $__env->startSection('title', 'Kelola Kategori'); ?>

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
        <h1 class="text-2xl font-bold text-[#122D4F]">Kelola Kategori</h1>
        <button id="btnTambah" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition">Tambah Kategori</button>
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Cari kategori..." value="<?php echo e(request('search')); ?>"
            class="flex-1 px-4 py-2 border rounded bg-white shadow-sm focus:ring-2 focus:ring-blue-300">

        <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded hover:bg-blue-800 transition">Cari</button>

        <?php if(request('search')): ?>
            <a href="<?php echo e(route('admin.kategori.index')); ?>" class="px-4 py-2 bg-gray-300 text-[#122D4F] rounded hover:bg-gray-400 transition">
                Reset
            </a>
        <?php endif; ?>
    </form>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-[#122D4F] text-white">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Nama Kategori</th>
                    <th class="px-4 py-2">Tanggal Input/Edit</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-2"><?php echo e($loop->iteration); ?></td>
                        <td class="px-4 py-2"><?php echo e($kategori->nama_kategori); ?></td>
                        <td class="px-4 py-2"><?php echo e($kategori->updated_at->format('d M Y H:i')); ?></td>
                        <td class="px-4 py-2 flex gap-2">
                            <button 
                                class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 transition"
                                onclick="editKategori(<?php echo e($kategori->id_kategori); ?>, '<?php echo e($kategori->nama_kategori); ?>')">
                                Edit
                            </button>
                            <form action="<?php echo e(route('admin.kategori.destroy', $kategori->id_kategori)); ?>" method="POST" class="inline-block delete-form">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center">Tidak ada kategori ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($kategoris->withQueryString()->links()); ?>

    </div>
</div>

<script>
document.getElementById('btnTambah').addEventListener('click', function () {
    Swal.fire({
        title: 'Tambah Kategori',
        html: `
            <input id="swal-nama" class="swal2-input" placeholder="Nama Kategori">
        `,
        confirmButtonText: 'Simpan',
        showCancelButton: true,
        focusConfirm: false,
        preConfirm: () => {
            const nama = document.getElementById('swal-nama').value.trim();
            if (!nama) {
                Swal.showValidationMessage('Nama kategori wajib diisi!');
                return false;
            }
            return { nama_kategori: nama };
        }
    }).then(result => {
        if (result.isConfirmed) {
            // Submit pakai form hidden
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route("admin.kategori.store")); ?>';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrfInput);

            const namaInput = document.createElement('input');
            namaInput.type = 'hidden';
            namaInput.name = 'nama_kategori';
            namaInput.value = result.value.nama_kategori;
            form.appendChild(namaInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
});

function editKategori(id, nama) {
    Swal.fire({
        title: 'Edit Kategori',
        html: `
            <input id="swal-nama" class="swal2-input" placeholder="Nama Kategori" value="${nama}">
        `,
        confirmButtonText: 'Update',
        showCancelButton: true,
        focusConfirm: false,
        preConfirm: () => {
            const namaBaru = document.getElementById('swal-nama').value.trim();
            if (!namaBaru) {
                Swal.showValidationMessage('Nama kategori wajib diisi!');
                return false;
            }
            return { nama_kategori: namaBaru };
        }
    }).then(result => {
        if (result.isConfirmed) {
            // Submit pakai form hidden
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/kategori/${id}`;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrfInput);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PUT';
            form.appendChild(methodInput);

            const namaInput = document.createElement('input');
            namaInput.type = 'hidden';
            namaInput.name = 'nama_kategori';
            namaInput.value = result.value.nama_kategori;
            form.appendChild(namaInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data kategori akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/admin/kategori.blade.php ENDPATH**/ ?>