

<?php $__env->startSection('title', 'Kelola Produk'); ?>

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
<?php if(session('error')): ?>
<script>
    Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '<?php echo e(session("error")); ?>',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
    });
</script>    
<?php endif; ?>


<div class="container mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#122D4F]">Kelola Produk</h1>
        <button id="btnTambah" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition">Tambah Produk</button>
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Cari produk..." value="<?php echo e(request('search')); ?>"
            class="flex-1 px-4 py-2 border rounded bg-white shadow-sm focus:ring-2 focus:ring-blue-300">

        <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded hover:bg-blue-800 transition">Cari</button>

        <?php if(request('search')): ?>
            <a href="<?php echo e(route('admin.produk.index')); ?>" class="px-4 py-2 bg-gray-300 text-[#122D4F] rounded hover:bg-gray-400 transition">
                Reset
            </a>
        <?php endif; ?>
    </form>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-[#122D4F] text-white">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Nama Produk</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Merek</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Stok</th>
                    <th class="px-4 py-2">Satuan</th>
                    <th class="px-4 py-2">Supplier</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $produks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-2"><?php echo e($loop->iteration + ($produks->currentPage() - 1) * $produks->perPage()); ?></td>
                        <td class="px-4 py-2"><?php echo e($produk->nama_produk); ?></td>
                        <td class="px-4 py-2"><?php echo e($produk->kategori->nama_kategori ?? '-'); ?></td>
                        <td class="px-4 py-2"><?php echo e($produk->merek ?? '-'); ?></td>
                        <td class="px-4 py-2">Rp<?php echo e(number_format($produk->harga,0,',','.')); ?></td>
                        <td class="px-4 py-2"><?php echo e($produk->stok); ?></td>
                        <td class="px-4 py-2"><?php echo e($produk->satuan); ?></td>
                        <td class="px-4 py-2"><?php echo e($produk->supplier); ?></td>
                        <td class="px-4 py-2 flex gap-2">
                            <button 
                                class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 transition"
                                onclick="editProduk(<?php echo e($produk->id_produk); ?>, `<?php echo e(e($produk->nama_produk)); ?>`, `<?php echo e($produk->id_kategori); ?>`, `<?php echo e(e($produk->merek)); ?>`, `<?php echo e($produk->harga); ?>`, `<?php echo e($produk->stok); ?>`, `<?php echo e(e($produk->satuan)); ?>`, `<?php echo e(e($produk->supplier)); ?>`)">
                                Edit
                            </button>
                            <form action="<?php echo e(route('admin.produk.destroy', $produk->id_produk)); ?>" method="POST" class="inline-block delete-form">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="px-4 py-4 text-center">Tidak ada produk ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($produks->withQueryString()->links()); ?></div>
</div>

<script>
document.getElementById('btnTambah').addEventListener('click', function () {
    Swal.fire({
        title: 'Tambah Produk',
        html: `
            <input id="nama" class="swal2-input" placeholder="Nama Produk">
            <input id="merek" class="swal2-input" placeholder="Merek (boleh kosong)">
            <input id="harga" type="number" class="swal2-input" placeholder="Harga">
            <input id="stok" type="number" class="swal2-input" placeholder="Stok">
            <input id="satuan" class="swal2-input" placeholder="Satuan">
            <input id="supplier" class="swal2-input" placeholder="Supplier">
            <select id="kategori" class="swal2-select">
                <option value="">Pilih Kategori</option>
                <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kat->id_kategori); ?>"><?php echo e($kat->nama_kategori); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        `,
        confirmButtonText: 'Simpan',
        showCancelButton: true,
        focusConfirm: false,
        preConfirm: () => {
            const nama = document.getElementById('nama').value.trim();
            const kategori = document.getElementById('kategori').value;
            const merek = document.getElementById('merek').value.trim();
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            const satuan = document.getElementById('satuan').value.trim();
            const supplier = document.getElementById('supplier').value.trim();

            if (!nama || !kategori || !harga || !stok || !satuan || !supplier) {
                Swal.showValidationMessage('Semua kolom wajib diisi (kecuali merek boleh kosong)!');
                return false;
            }
            // return { nama, kategori, merek, harga, stok, satuan, supplier };
            return { 
                nama_produk: nama,
                id_kategori: kategori,
                merek,
                harga,
                stok,
                satuan,
                supplier
            };
        }
    }).then(result => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route("admin.produk.store")); ?>';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrf);

            for (const key in result.value) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key === 'kategori' ? 'id_kategori' : key;
                input.value = result.value[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }
    });
});

function editProduk(id, nama, kategori, merek, harga, stok, satuan, supplier) {
    Swal.fire({
        title: 'Edit Produk',
        html: `
            <input id="nama" class="swal2-input" placeholder="Nama Produk" value="${nama}">
            <input id="merek" class="swal2-input" placeholder="Merek" value="${merek}">
            <input id="harga" type="number" class="swal2-input" placeholder="Harga" value="${harga}">
            <input id="stok" type="number" class="swal2-input" placeholder="Stok" value="${stok}">
            <input id="satuan" class="swal2-input" placeholder="Satuan" value="${satuan}">
            <input id="supplier" class="swal2-input" placeholder="Supplier" value="${supplier}">
            <select id="kategori" class="swal2-select">
                <option value="">Pilih Kategori</option>
                <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kat->id_kategori); ?>"><?php echo e($kat->nama_kategori); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        `,
        didOpen: () => {
            document.getElementById('kategori').value = kategori;
        },
        confirmButtonText: 'Update',
        showCancelButton: true,
        focusConfirm: false,
        preConfirm: () => {
            const nama = document.getElementById('nama').value.trim();
            const kategori = document.getElementById('kategori').value;
            const merek = document.getElementById('merek').value.trim();
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            const satuan = document.getElementById('satuan').value.trim();
            const supplier = document.getElementById('supplier').value.trim();

            if (!nama || !kategori || !harga || !stok || !satuan || !supplier) {
                Swal.showValidationMessage('Semua kolom wajib diisi!');
                return false;
            }
            // return { nama, kategori, merek, harga, stok, satuan, supplier };
            return { 
                nama_produk: nama,
                id_kategori: kategori,
                merek,
                harga,
                stok,
                satuan,
                supplier
            };
        }
    }).then(result => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/produk/${id}`;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrf);

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'PUT';
            form.appendChild(method);

            for (const key in result.value) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key === 'kategori' ? 'id_kategori' : key;
                input.value = result.value[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data produk akan dihapus!",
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

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/admin/produk.blade.php ENDPATH**/ ?>