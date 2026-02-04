

<?php $__env->startSection('content'); ?>
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <h1 class="text-3xl font-bold">Dashboard</h1>

        <form method="GET" action="<?php echo e(route('pemilik.dashboard')); ?>" class="flex items-center gap-3">
            <input type="date" name="tanggal" value="<?php echo e($tanggal); ?>"
                   class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">

            <select name="tipe" class="border rounded-lg px-3 py-2" onchange="this.form.submit()">
                <option value="harian" <?php echo e($tipe=='harian'?'selected':''); ?>>Harian</option>
                <option value="bulanan" <?php echo e($tipe=='bulanan'?'selected':''); ?>>Bulanan</option>
            </select>

            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Terapkan</button>

            <a href="<?php echo e(route('pemilik.laporan.pdf', ['tanggal' => $tanggal, 'tipe' => $tipe])); ?>"
               class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                Export PDF
            </a>
        </form>
    </div>

    <div class="flex border-b mb-4">
        <a href="<?php echo e(route('pemilik.dashboard', ['tab' => 'ringkasan'])); ?>" 
        class="px-4 py-2 <?php echo e(request('tab','ringkasan')==='ringkasan' ? 'border-b-2 border-blue-600 font-bold text-blue-700' : 'text-gray-600 hover:text-blue-600'); ?>">
        Ringkasan
        </a>

        <a href="<?php echo e(route('pemilik.dashboard', ['tab' => 'stok'])); ?>" 
        class="px-4 py-2 <?php echo e(request('tab')==='stok' ? 'border-b-2 border-blue-600 font-bold text-blue-700' : 'text-gray-600 hover:text-blue-600'); ?>">
        Stok Produk
        </a>
    </div>


 <?php if($tab === 'ringkasan'): ?>
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total Penjualan (<?php echo e($labelPeriode); ?>)</p>
            <p class="text-2xl font-bold mt-1">
                Rp <?php echo e(number_format($ringkasan['total_penjualan'],0,',','.')); ?>

            </p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Jumlah Transaksi</p>
            <p class="text-2xl font-bold mt-1"><?php echo e($ringkasan['jumlah_transaksi']); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Produk Terjual</p>
            <p class="text-2xl font-bold mt-1"><?php echo e($ringkasan['produk_terjual']); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <!-- Kiri: Pie Chart + Tabel Top Produk -->
        <div class="col-span-1 space-y-4">
            <!-- Pie Chart -->
            <div class="bg-white shadow rounded-2xl p-6 h-[450px] flex flex-col">
                <h2 class="text-lg font-semibold mb-2">Distribusi Kategori</h2>
                <div class="flex-1">
                    <canvas id="kategoriPie" class="w-full h-full"></canvas>
                </div>
            </div>

            <!-- Tabel Top Produk -->
            <div class="bg-white shadow rounded-2xl p-4">
                <div class="flex justify-between items-center mb-2">
                    <h2 class="text-lg font-semibold">
                        <span id="labelTopTitle">Top 5 Produk</span>
                        <span id="labelKategoriDipilih" class="text-gray-500 ml-2">(Semua Kategori)</span>
                    </h2>
                    <button id="resetKategori" 
                            class="text-sm text-blue-600 hover:underline">Reset</button>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 px-3">Produk</th>
                            <th class="text-right py-2 px-3">Terjual</th>
                        </tr>
                    </thead>
                    <tbody id="produkTableBody">
                        <tr>
                            <td colspan="2" class="py-3 text-center text-gray-500 italic">
                                Tidak ada data (kategori belum dipilih)
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kanan: Tabel Transaksi -->
        <div class="col-span-2 bg-white shadow rounded-2xl p-4">
            <h2 class="text-lg font-semibold mb-2">Riwayat Transaksi</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="py-2 px-3 text-left">Kode</th>
                        <th class="py-2 px-3 text-left">Kasir</th>
                        <th class="py-2 px-3 text-left">Tanggal</th>
                        <th class="py-2 px-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b">
                        <td class="py-2 px-3"><?php echo e($t->kode_transaksi); ?></td>
                        <td class="py-2 px-3"><?php echo e($t->kasir->name ?? '-'); ?></td>
                        <td class="py-2 px-3"><?php echo e($t->created_at->format('d M Y H:i')); ?></td>
                        <td class="py-2 px-3 text-right"><?php echo e(number_format($t->total,0,',','.')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="py-2 px-3 text-center text-gray-500">Belum ada transaksi</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
<?php if($tab === 'stok'): ?>
    
    <div class="p-4 bg-white rounded-xl shadow mb-4">
        <h2 class="text-lg font-bold mb-3 text-red-600">Stok Hampir Habis</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $stokMenipis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-3 border rounded-xl shadow-sm bg-red-50">
                    <p class="font-semibold"><?php echo e($produk->nama_produk); ?></p>
                    <p class="text-sm text-gray-600">Stok: <?php echo e($produk->stok); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-500">Semua stok aman 👍</p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="p-4 bg-white rounded-xl shadow">
        <h2 class="text-lg font-bold mb-3">Daftar Produk</h2>
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
            <?php $__currentLoopData = $produkAll; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 bg-white rounded-lg shadow">
                    <h3 class="font-semibold"><?php echo e($p->nama_produk); ?></h3>
                    <p class="text-sm text-gray-500">Stok: <?php echo e($p->stok); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const kategoriData = <?php echo json_encode($kategori, 15, 512) ?>;
    const produkData   = <?php echo json_encode($produk, 15, 512) ?>;

    let pieChart;
    let kategoriDipilihId = null;
    const TOP_N = 5;

    /* ------------------ Pie chart ------------------ */
    function renderPie() {
        const ctx = document.getElementById('kategoriPie').getContext('2d');
        const labels = (kategoriData || []).map(k => k.nama_kategori ?? '-');
        const values = (kategoriData || []).map(k => Number(k.total_terjual || 0));

        if (pieChart) pieChart.destroy();

        pieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels,
                datasets: [{
                    data: values,
                    borderWidth: 1,
                    hoverOffset: 10,
                    backgroundColor: [
                        '#60A5FA','#F59E0B','#10B981','#F43F5E','#A78BFA',
                        '#34D399','#FB7185','#FBBF24','#38BDF8','#C084FC',
                    ],
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label(ctx) {
                                const dataArr = ctx.dataset.data || [];
                                const total = dataArr.reduce((a,b) => Number(a)+Number(b), 0) || 1;
                                const val = Number(ctx.parsed || 0);
                                const pct = ((val/total)*100).toFixed(1);
                                return `${pct}% • ${val.toLocaleString('id-ID')} terjual`;
                            }
                        }
                    }
                },
                onClick: (evt, elements) => {
                    if (!elements.length) return;
                    const idx = elements[0].index;
                    const kat = kategoriData[idx];
                    if (!kat) return;
                    kategoriDipilihId = kat.id_kategori ?? kat.id ?? String(idx);
                    renderProdukTableById(kategoriDipilihId, kat.nama_kategori);
                }
            }
        });
    }

    /* ------------------ Produk (Top-N per kategori) ------------------ */
    function renderProdukTableById(idKategori = null, namaKategori = '') {
        const tbody = document.getElementById('produkTableBody');
        const labelName = document.getElementById('labelKategoriDipilih');
        const labelTopTitle = document.getElementById('labelTopTitle');
        tbody.innerHTML = '';

        if (!idKategori) {
            labelTopTitle.textContent = `Top ${TOP_N} Produk`;
            labelName.textContent = `(Semua Kategori)`;
            tbody.innerHTML = `<tr>
                <td colspan="2" class="py-3 text-center text-gray-500 italic">
                    Tidak ada data (kategori belum dipilih)
                </td>
            </tr>`;
            return;
        }

        const filtered = (produkData || []).filter(p => String(p.id_kategori) === String(idKategori));
        filtered.sort((a,b) => (Number(b.total_terjual) || 0) - (Number(a.total_terjual) || 0));
        const topN = filtered.slice(0, TOP_N);

        labelTopTitle.textContent = `Top ${TOP_N} Produk`;
        labelName.textContent = `(${namaKategori})`;

        if (topN.length === 0) {
            tbody.innerHTML = `<tr><td colspan="2" class="py-3 text-center text-gray-500">Tidak ada data</td></tr>`;
            return;
        }

        topN.forEach(p => {
            tbody.innerHTML += `
                <tr class="border-b">
                    <td class="py-2 px-3">${p.nama_produk}</td>
                    <td class="py-2 px-3 text-right">${Number(p.total_terjual || 0).toLocaleString('id-ID')}</td>
                </tr>`;
        });
    }

    // Reset button ⇒ kosongkan tabel produk
    document.getElementById('resetKategori').addEventListener('click', () => {
        kategoriDipilihId = null;
        renderProdukTableById(null);
    });

    // initial render
    renderPie();
    renderProdukTableById(null); // default kosong
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/pemilik/dashboard.blade.php ENDPATH**/ ?>