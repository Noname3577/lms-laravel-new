<!DOCTYPE html>
<html lang="th" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>เข้าสู่ระบบ - MobilePro LMS</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-950 text-white">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center gap-2">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-2xl">M</span>
                    </div>
                    <span class="text-2xl font-bold text-white">
                        Mobile<span class="text-blue-400">Pro</span>
                    </span>
                </a>
            </div>

            <div class="bg-gray-900/50 backdrop-blur-sm border border-gray-800 rounded-2xl shadow-xl">
                <div class="pt-8 pb-8 px-6">
                    <h1 class="text-2xl font-bold text-white text-center mb-2">ยินดีต้อนรับกลับ</h1>
                    <p class="text-gray-400 text-center mb-8">เข้าสู่ระบบเพื่อเข้าถึงคอร์สเรียนของคุณ</p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="flex items-start gap-2 p-4 mb-6 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400">
                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span><?php echo e($errors->first()); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form method="POST" action="<?php echo e(route('login.post')); ?>" class="space-y-5" id="loginForm">
                        <?php echo csrf_field(); ?>
                        
                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <input 
                                type="email" 
                                name="email"
                                value="<?php echo e(old('email')); ?>"
                                placeholder="อีเมล"
                                class="w-full pl-12 px-4 py-3 bg-gray-900/50 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required
                            >
                        </div>

                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            <input 
                                type="password"
                                name="password"
                                placeholder="รหัสผ่าน"
                                class="w-full pl-12 px-4 py-3 bg-gray-900/50 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required
                            >
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2 text-gray-400 cursor-pointer">
                                <input 
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-gray-600 bg-gray-700 text-blue-500 focus:ring-offset-0 focus:ring-1 focus:ring-blue-500"
                                >
                                จดจำฉัน
                            </label>
                            <a href="/auth/forgot-password" class="text-blue-400 hover:underline">
                                ลืมรหัสผ่าน?
                            </a>
                        </div>

                        <button 
                            type="submit"
                            class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl"
                        >
                            เข้าสู่ระบบ
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </form>

                    <div class="mt-6 text-center text-gray-400">
                        ยังไม่มีบัญชี? 
                        <a href="/auth/register" class="text-blue-400 hover:underline font-medium">
                            สมัครสมาชิก
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (response.redirected) {
                    window.location.href = response.url;
                } else if (response.ok) {
                    window.location.href = '/dashboard';
                } else {
                    const data = await response.json();
                    alert(data.message || 'เกิดข้อผิดพลาด');
                }
            } catch (error) {
                console.error('Login error:', error);
                alert('เกิดข้อผิดพลาดในการเข้าสู่ระบบ');
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\admin\Desktop\lms-pro5\lms-laravel-new\resources\views/auth/login.blade.php ENDPATH**/ ?>