

<?php $__env->startSection('content'); ?>
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between flex-wrap gap-4">
        <h1 class="text-3xl font-bold">Dashboard Admin</h1>
    </div>

    
    <div class="grid sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total Produk</p>
            <p class="text-2xl font-bold mt-1"><?php echo e($ringkasan['produk']); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total Kategori</p>
            <p class="text-2xl font-bold mt-1"><?php echo e($ringkasan['kategori']); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">User (Kasir & Manajemen)</p>
            <p class="text-2xl font-bold mt-1"><?php echo e($ringkasan['user']); ?></p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Stok Habis</p>
            <p class="text-2xl font-bold mt-1 text-red-600"><?php echo e($ringkasan['stok_habis']); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4">
        
        <div class="col-span-1 bg-white rounded-2xl shadow p-4">
            <h2 class="text-lg font-semibold mb-3">Produk Hampir Habis</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2 px-3">Produk</th>
                        <th class="text-right py-2 px-3">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $stokMenipis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b">
                        <td class="py-2 px-3"><?php echo e($p->nama_produk); ?></td>
                        <td class="py-2 px-3 text-right"><?php echo e($p->stok); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="2" class="py-2 px-3 text-center text-gray-500">Semua stok aman 🎉</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="col-span-2 bg-white rounded-2xl shadow p-4">
            <h2 class="text-lg font-semibold mb-3">Aktivitas Kasir Terakhir</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2 px-3">Kasir</th>
                        <th class="text-left py-2 px-3">Aksi</th>
                        <th class="text-right py-2 px-3">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $aktivitasKasir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b">
                        <td class="py-2 px-3"><?php echo e($a->user->name); ?></td>
                        <td class="py-2 px-3"><?php echo e($a->aksi); ?></td>
                        <td class="py-2 px-3 text-right"><?php echo e($a->created_at->format('d M Y H:i')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" class="py-2 px-3 text-center text-gray-500">Belum ada aktivitas</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

       <div class="col-span-3 bg-white rounded-2xl shadow p-4">
            <h2 class="text-lg font-semibold mb-3">Distribusi Penjualan per Kategori (Bulan Ini)</h2>

            <!-- wrapper supaya chart tidak terlalu besar -->
            <div class="w-full max-w-3xl mx-auto" style="height:360px;">
                <canvas id="barChart"></canvas>
            </div>
        </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = <?php echo json_encode($penjualanPerKategori->pluck('nama_kategori'), 15, 512) ?>;
    const dataVals = <?php echo json_encode($penjualanPerKategori->pluck('total'), 15, 512) ?>;

    const ctx = document.getElementById('barChart').getContext('2d');

    // Cek dulu, kalau sudah ada chart sebelumnya baru destroy
    if (window.barChart instanceof Chart) {
        window.barChart.destroy();
    }

    window.barChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Penjualan',
                data: dataVals,
                backgroundColor: [
                    '#3b82f6', '#f87171', '#facc15', '#34d399',
                    '#a78bfa', '#fb923c', '#06b6d4', '#f472b6'
                ],
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1200,
                easing: 'easeOutBounce'
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 12 } }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: val => val.toLocaleString('id-ID')
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y.toLocaleString('id-ID')}`
                    }
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kelunting\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>