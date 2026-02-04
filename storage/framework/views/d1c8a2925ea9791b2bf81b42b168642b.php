<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Kelontong UMI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="bg-[#F9F7E4] text-[#122D4F] min-h-screen font-sans flex flex-col">

    
   <nav class="bg-[#122D4F] text-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
        
        
        <div class="flex items-center gap-2">
            <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 2a1 1 0 0 0-1 1v2H4a1 1 0 0 0-1 1v2h18V6a1 1 0 0 0-1-1h-1V3a1 1 0 0 0-1-1H6zM7 4h10v2H7V4zm-3 6v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10H4zm8 3a3 3 0 0 1 3 3h-2a1 1 0 0 0-2 0h-2a3 3 0 0 1 3-3z"/>
            </svg>
            <span class="text-xl font-bold">Kelontong UMI</span>
        </div>

        
        <div class="hidden md:flex gap-2">
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Dashboard
                    </a>
                    <a href="<?php echo e(route('admin.kategori.index')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('admin.kategori.*') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Kategori
                    </a>
                    <a href="<?php echo e(route('admin.produk.index')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('admin.produk.*') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Produk
                    </a>
                    <a href="<?php echo e(route('admin.riwayat.index')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('admin.riwayat.*') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Riwayat
                    </a>
                    <a href="<?php echo e(route('admin.users.index')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('admin.users.*') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        User
                    </a>
                <?php endif; ?>
                <?php if(Auth::user()->role === 'kasir'): ?>
                    <a href="<?php echo e(route('kasir.dashboard.index')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('kasir.dashboard.index') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Dashboard
                    </a>
                     <a href="<?php echo e(route('kasir.riwayat.index')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('kasir.riwayat.*') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Riwayat
                    </a>
                <?php endif; ?>
                <?php if(Auth::user()->role === 'pemilik'): ?>
                    <a href="<?php echo e(route('pemilik.dashboard')); ?>" 
                        class="px-4 py-2 rounded-lg transition 
                        <?php echo e(request()->routeIs('pemilik.dashboard') ? 'bg-white text-[#122D4F]' : 'hover:bg-[#1f3a66]'); ?>">
                        Dashboard
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->name)); ?>&background=122D4F&color=F9F7E4" 
                 alt="Avatar" class="w-9 h-9 rounded-full border border-white">
            <div class="hidden sm:block">
                <p class="text-sm font-medium">Halo, <?php echo e(Auth::user()->name); ?></p>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" 
                    class="ml-2 bg-[#F9F7E4] text-[#122D4F] px-3 py-1.5 rounded-lg hover:bg-[#dcd9c4] transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>



    
    <main class="flex-1 px-6 py-8">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <div id="loader-overlay" class="fixed inset-0 bg-[rgba(249,247,228,0.7)] flex justify-center items-center z-[9999] opacity-0 pointer-events-none transition-opacity duration-300">
        <svg class="animate-spin h-14 w-14 text-[#122D4F]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
        </svg>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kelunting\resources\views/layouts/main.blade.php ENDPATH**/ ?>