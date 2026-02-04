

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <h1 class="text-3xl font-bold mb-6">Riwayat Transaksi</h1>

    
    <form method="GET" action="<?php echo e(route(auth()->user()->role.'.riwayat.index')); ?>" class="mb-6 flex items-center gap-4">
        <input type="date" name="tanggal" id="tanggalPicker" 
            class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
            value="<?php echo e(request('tanggal', $tanggal_terpilih)); ?>" required>
        <button type="submit" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Lihat Riwayat
        </button>
    </form>

    
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800"><?php echo e($transaksi->kode_transaksi); ?></h2>
                    <p class="text-sm text-gray-500">Kasir: <?php echo e($transaksi->kasir->name ?? '-'); ?></p>
                    <p class="text-sm text-gray-500">Metode: <?php echo e($transaksi->metode_bayar); ?></p>
                    <p class="text-blue-600 font-semibold mt-2">
                        Rp <?php echo e(number_format($transaksi->total, 0, ',', '.')); ?>

                    </p>
                </div>

                <div class="mt-4 flex justify-between">
                    <button onclick="showDetail(<?php echo e($transaksi->toJson()); ?>)" 
                        class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                        Lihat Detail
                    </button>

                    <?php if(auth()->user()->role === 'admin'): ?>
                        <form method="POST" action="<?php echo e(route('admin.riwayat.destroy', $transaksi->id_transaksi)); ?>" class="delete-form">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-500 italic col-span-full">Tidak ada transaksi untuk tanggal ini.</p>
        <?php endif; ?>
    </div>
</div>


<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl w-full max-w-lg shadow-lg transform scale-95 opacity-0 transition-all duration-300" id="modalContent">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-xl font-bold" id="modalKode"></h2>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>
        <div class="p-4 space-y-3">
            <p><strong>Kasir:</strong> <span id="modalKasir"></span></p>
            <p><strong>Metode Bayar:</strong> <span id="modalMetode"></span></p>
            <p><strong>Total:</strong> Rp <span id="modalTotal"></span></p>
            <p><strong>Bayar:</strong> Rp <span id="modalBayar"></span></p>
            <p><strong>Kembalian:</strong> Rp <span id="modalKembalian"></span></p>

            <hr>

            <h3 class="font-bold">Detail Produk</h3>
            <table class="w-full text-sm border">
                <tbody id="modalProdukList"></tbody>
            </table>
        </div>
        <?php if(auth()->user()->role === 'admin'): ?>
        <div class="p-4 border-t text-right">
            <button onclick="editTransaksi()" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</button>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let modal = document.getElementById('detailModal');
    let modalContent = document.getElementById('modalContent');
    let currentTransaksi = null;

    function showDetail(transaksi) {
        currentTransaksi = transaksi;
        document.getElementById('modalKode').innerText = transaksi.kode_transaksi;
        document.getElementById('modalKasir').innerText = transaksi.kasir?.name ?? '-';
        document.getElementById('modalMetode').innerText = transaksi.metode_bayar;
        document.getElementById('modalTotal').innerText = new Intl.NumberFormat('id-ID').format(transaksi.total);
        document.getElementById('modalBayar').innerText = new Intl.NumberFormat('id-ID').format(transaksi.bayar);
        document.getElementById('modalKembalian').innerText = new Intl.NumberFormat('id-ID').format(transaksi.kembalian);

        // Produk list
        let tbody = document.getElementById('modalProdukList');
        tbody.innerHTML = '';
        transaksi.detail_transaksis.forEach(detail => {
            tbody.innerHTML += `
                <tr>
                    <td>${detail.produk?.nama_produk ?? '-'}</td>
                    <td>${detail.kuantitas} x ${new Intl.NumberFormat('id-ID').format(detail.harga_satuan)}</td>
                    <td class="text-right">Rp ${new Intl.NumberFormat('id-ID').format(detail.subtotal)}</td>
                </tr>
            `;
        });

        modal.classList.remove('hidden');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

function editTransaksi() {
    Swal.fire({
        title: 'Edit Transaksi',
        html: `
            <div class="mb-3">
                <label for="totalInput" class="block text-sm font-medium text-gray-700">Total</label>
                <input id="totalInput" class="swal2-input" type="number" 
                    value="${currentTransaksi.total}" placeholder="Masukkan total transaksi">
            </div>
            <div class="mb-3">
                <label for="bayarInput" class="block text-sm font-medium text-gray-700">Bayar</label>
                <input id="bayarInput" class="swal2-input" type="number" 
                    value="${currentTransaksi.bayar}" placeholder="Jumlah pembayaran">
            </div>
            <div class="mb-3">
                <label for="kembalianInput" class="block text-sm font-medium text-gray-700">Kembalian</label>
                <input id="kembalianInput" class="swal2-input" type="number" 
                    value="${currentTransaksi.kembalian}" placeholder="Jumlah kembalian" readonly>
            </div>
            <div class="mb-3">
                <label for="metodeInput" class="block text-sm font-medium text-gray-700">Metode Bayar</label>
                <input id="metodeInput" class="swal2-input" type="text" 
                    value="${currentTransaksi.metode_bayar}" placeholder="Contoh: Tunai / Transfer">
            </div>
        `,
        didOpen: () => {
            const totalInput = document.getElementById('totalInput');
            const bayarInput = document.getElementById('bayarInput');
            const kembalianInput = document.getElementById('kembalianInput');

            function updateKembalian() {
                const total = parseFloat(totalInput.value) || 0;
                const bayar = parseFloat(bayarInput.value) || 0;
                const kembalian = bayar - total;

                kembalianInput.value = kembalian;
                kembalianInput.style.color = kembalian < 0 ? 'red' : 'green';
            }

            totalInput.addEventListener('input', updateKembalian);
            bayarInput.addEventListener('input', updateKembalian);
        },
        focusConfirm: false,
        preConfirm: () => {
            return fetch(`/${"<?php echo e(auth()->user()->role); ?>"}/riwayat/${currentTransaksi.id_transaksi}/update`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    total: document.getElementById('totalInput').value,
                    bayar: document.getElementById('bayarInput').value,
                    kembalian: document.getElementById('kembalianInput').value,
                    metode_bayar: document.getElementById('metodeInput').value
                })
            })
            .then(res => res.json())
            .catch(() => {
                Swal.showValidationMessage('Gagal mengirim data ke server.');
            });
        }
    }).then(result => {
        if (result.isConfirmed) {
            if (result.value && result.value.success) {
                Swal.fire('Berhasil!', 'Transaksi diperbarui.', 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Gagal!', result.value?.message || 'Terjadi kesalahan saat memperbarui.', 'error');
            }
        }
    });
}

    // Delete confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin hapus?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/admin/riwayat.blade.php ENDPATH**/ ?>