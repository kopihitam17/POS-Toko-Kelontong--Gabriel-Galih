

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">
    <h1 class="text-2xl font-semibold mb-4">Transaksi Kasir</h1>

    <?php if(session('success')): ?>
        <div 
            x-data="{ show: true }" 
            x-show="show" 
            x-transition:enter="transition ease-out duration-300" 
            x-transition:enter-start="opacity-0 transform translate-y-2" 
            x-transition:enter-end="opacity-100 transform translate-y-0" 
            x-transition:leave="transition ease-in duration-300" 
            x-transition:leave-start="opacity-100 transform translate-y-0" 
            x-transition:leave-end="opacity-0 transform translate-y-2"
            x-init="setTimeout(() => show = false, 4000)"
            class="fixed top-5 right-5 max-w-xs w-full bg-green-500 text-white rounded shadow-lg p-4 flex items-center space-x-3 z-50" role="alert">
            <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 12l2 2 4-4" />
                <circle cx="12" cy="12" r="10" />
            </svg>
            <span class="flex-1 font-semibold"><?php echo e(session('success')); ?></span>
            <button @click="show = false" class="focus:outline-none hover:text-green-300">
                &times;
            </button>
        </div>
    <?php endif; ?>

    <button id="btnTambah" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Tambah Produk</button>
    <div class="mt-4">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2">No</th>
                    <th class="p-2">Produk</th>
                    <th class="p-2">Qty</th>
                    <th class="p-2">Harga</th>
                    <th class="p-2">Subtotal</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $detailList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-b">
                    <td class="p-2"><?php echo e($i + 1); ?></td>
                    <td class="p-2"><?php echo e($item['nama_produk']); ?></td>
                    <td class="p-2"><?php echo e($item['kuantitas']); ?></td>
                    <td class="p-2">Rp<?php echo e(number_format($item['harga_satuan'], 0, ',', '.')); ?></td>
                    <td class="p-2">Rp<?php echo e(number_format($item['subtotal'], 0, ',', '.')); ?></td>
                    <td class="p-2">
                        <form action="<?php echo e(route('kasir.dashboard.hapus', $i)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php if($total > 0): ?>
            <div class="text-right mt-2 font-semibold">Total: Rp<?php echo e(number_format($total, 0, ',', '.')); ?></div>
        <?php endif; ?>
    </div>

    <form id="formTransaksi" class="mt-6">
        <?php echo csrf_field(); ?>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Metode Pembayaran</label>
                <select name="metode_bayar" class="w-full border rounded p-2" required>
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="debit">Debit</option>
                    <option value="ewallet">E-Wallet</option>
                </select>
            </div>
            <div>
                <label class="block mb-1 font-medium">Bayar</label>
                <input type="number" name="bayar" class="w-full border rounded p-2" required min="0">
            </div>
        </div>
        <button type="submit" class="bg-green-500 mt-4 px-4 py-2 text-white rounded hover:bg-green-600">Simpan Transaksi</button>
    </form>
</div>

<script>
    document.getElementById('btnTambah').addEventListener('click', async function () {
        const swalResult = await Swal.fire({
            title: 'Tambah Produk',
            html: `
            <div class="mb-3">
                <select id="swal-produk" class="swal2-select">
                    <?php $__currentLoopData = $produkList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($produk->id_produk); ?>"><?php echo e($produk->nama_produk); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="mb-3">    
                <input type="number" id="swal-qty" class="swal2-input" placeholder="Kuantitas" min="1" value="1">
            </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Tambah',
            preConfirm: () => {
                const id_produk = document.getElementById('swal-produk').value;
                const kuantitas = document.getElementById('swal-qty').value;
                return { id_produk, kuantitas };
            }
        });

        if (swalResult.isConfirmed) {
            const { id_produk, kuantitas } = swalResult.value;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route('kasir.dashboard.tambah')); ?>';
            form.innerHTML = `<?php echo csrf_field(); ?>
                <input type="hidden" name="id_produk" value="${id_produk}">
                <input type="hidden" name="kuantitas" value="${kuantitas}">`;
            document.body.appendChild(form);
            form.submit();
        }
    });

    document.getElementById('formTransaksi').addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        Swal.showLoading();

        const response = await fetch('<?php echo e(route('kasir.dashboard.simpan')); ?>', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
            body: formData
        });

        const result = await response.json();
        Swal.close();

       if (result.success) {
            const transaksi = result.transaksi;
            const popup = window.open('', '_blank', 'width=400,height=600');

            if (!popup) {
                Swal.fire('Error', 'Pop-up diblokir oleh browser. Mohon izinkan pop-up untuk situs ini.', 'error');
                return;
            }
                const struk = `
                    <html><head><title>Struk Transaksi</title></head><body>
                    <h3>Struk Pembelian</h3>
                    <p><strong>Kode:</strong> ${transaksi.kode_transaksi}</p>
                    <p><strong>Tanggal:</strong> ${transaksi.tanggal}</p>
                    <p><strong>Metode:</strong> ${transaksi.metode_bayar}</p>
                    <hr>
                    <table style="width:100%; font-size: 14px;">
                        ${(transaksi.items || []).map(item => `
                            <tr>
                                <td>${item.nama_produk}</td>
                                <td>${item.kuantitas} x ${item.harga_satuan}</td>
                                <td style="text-align:right">${item.subtotal}</td>
                            </tr>`).join('')}
                    </table>
                    <hr>
                    <p><strong>Total:</strong> ${transaksi.total}</p>
                    <p><strong>Bayar:</strong> ${transaksi.bayar}</p>
                    <p><strong>Kembalian:</strong> ${transaksi.kembalian}</p>
                    </body></html>
                `;
                popup.document.open();
                popup.document.write(struk);
                popup.document.close();
                popup.focus();
                popup.print();

                location.reload();
        } else {
            Swal.fire('Gagal', result.message || 'Transaksi gagal disimpan.', 'error');
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/kasir/dashboard.blade.php ENDPATH**/ ?>