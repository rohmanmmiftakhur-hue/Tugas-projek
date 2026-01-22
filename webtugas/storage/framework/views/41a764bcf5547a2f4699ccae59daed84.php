<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?>-Unik</title>

    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>

</head>

<body class="bg-gray-100 text-gray-800">

    <!--NAVBAR -->

    <nav class="bg-white shadow-md">

        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">

            <div class="text-2xl font-bold text-blue-600">

                MyProject

            </div>
            <!--Menu-->

            <ul class="hidden md:flex space-x-8 font-medium items-center">
                <?php if(auth()->guard()->check()): ?>
                    <li><a href="/dashboard" class="hover:text-blue-600">Dashboard</a></li>

                    <li><a href="/karyawan" class="hover:text-blue-600">Karyawan</a></li>

                    <li><a href="/admin" class="hover:text-blue-600">Admin</a></li>

                    <li><a href="/about" class="hover:text-blue-600">About</a></li>

                    <li>
                        <form action="<?php echo e(route('auth.logout')); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="block py-2 hover:text-red-600 text-red-500 w-full text-left">Keluar</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="/login" class="hover:text-blue-600">Login</a></li>
                <?php endif; ?>
            </ul>

            <!--Mobile Button -->

            <button id="menuBtn" class="md:hidden">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-700" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />

                </svg>

            </button>

        </div>

        <!--Mobile Menu -->

        <div id="mobileMenu" class="md:hidden hidden bg-white border-t">

            <ul class="px-4 py-2 space-y-2">
                <?php if(auth()->guard()->check()): ?>
                    <li><a href="/dashboard" class="block py-2 hover:text-blue-600">Dashboard</a></li>

                    <li><a href="/karyawan" class="block py-2 hover:text-blue-600">Karyawan</a></li>

                    <li><a href="/admin" class="block py-2 hover:text-blue-600">Admin</a></li>

                    <li><a href="/about" class="block py-2 hover:text-blue-600">About</a></li>

                    <li>
                        <form action="<?php echo e(route('auth.logout')); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="block py-2 hover:text-red-600 text-red-500 w-full text-left">Keluar</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="/login" class="block py-2 hover:text-blue-600">Login</a></li>
                <?php endif; ?>
            </ul>

        </div>

    </nav>

    <!--CONTENT-->

    <main class="max-w-7xl mx-auto mt-6 px-4">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
        const btn = document.getElementById('menuBtn');
        const menu = document.getElementById('mobileMenu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>

</html>
<?php /**PATH C:\Users\asus\Documents\projek\webtugas\resources\views/layouts/app.blade.php ENDPATH**/ ?>