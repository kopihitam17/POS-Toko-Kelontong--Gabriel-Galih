<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi <?php echo e($tanggal); ?></title>
    <style>
        * { font-family: DejaVu Sans, Arial, sans-serif; }
        body { font-size: 12px; color: #111; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }
        .title { font-size:18px; font-weight:bold; }
        .muted { color:#666; }
        .cards { display:flex; gap:10px; margin-bottom:14px; }
        .card { border:1px solid #ddd; border-radius:8px; padding:10px; flex:1; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:8px; border-bottom:1px solid #ececec; text-align:left; }
        th { background:#f8f8f8; }
        .right { text-align:right; }
    </style>
</head>
<body>
   <div class="cards">
    <div class="card">
        <div class="muted">Total Penjualan</div>
        <div><strong>Rp <?php echo e(number_format($ringkasan['total_penjualan'],0,',','.')); ?></strong></div>
    </div>
    <div class="card">
        <div class="muted">Jumlah Transaksi</div>
        <div><strong><?php echo e($ringkasan['jumlah_transaksi']); ?></strong></div>
    </div>
    <div class="card">
        <div class="muted">Produk Terjual</div>
        <div><strong><?php echo e($ringkasan['produk_terjual']); ?></strong></div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Jam</th>
            <th>Kasir</th>
            <th class="right">Total</th>
            <th>Metode</th>
        </tr>
    </thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($t->kode_transaksi); ?></td>
            <td><?php echo e(\Carbon\Carbon::parse($t->created_at)->format('H:i')); ?></td>
            <td><?php echo e($t->kasir->name ?? '-'); ?></td>
            <td class="right">Rp <?php echo e(number_format($t->total,0,',','.')); ?></td>
            <td><?php echo e($t->metode_bayar); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" style="text-align:center; padding:14px;">Tidak ada transaksi.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kelunting\resources\views/pemilik/laporan/pdf.blade.php ENDPATH**/ ?>