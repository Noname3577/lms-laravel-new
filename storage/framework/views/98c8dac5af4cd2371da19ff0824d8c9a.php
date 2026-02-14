<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'MobilePro LMS'); ?></title>
    <link rel="icon" href="/favicon.ico">
    <?php
        $manifestPath = public_path('build/manifest.json');
        $cssPath = null;
        $jsPath = null;
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $cssPath = $manifest['resources/css/app.css']['file'] ?? null;
            $jsPath = $manifest['resources/js/app.js']['file'] ?? null;
        }
    ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cssPath): ?>
        <link rel="stylesheet" href="<?php echo e(asset('build/'.$cssPath)); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <style>
        body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji"; background:#0b1220; color:#e5e7eb; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .grid { display:grid; gap:1rem; }
        .card { background:#0f172a; border:1px solid #1f2a44; border-radius:12px; padding:1rem; }
        a { color:#60a5fa; text-decoration:none; }
        header { border-bottom:1px solid #1f2a44; background:#0b1220cc; backdrop-filter:saturate(150%) blur(6px);}
        header .inner { display:flex; align-items:center; justify-content:space-between; padding:1rem 2rem; }
    </style>
</head>
<body>
    <header>
        <div class="inner">
            <div><strong>MobilePro LMS</strong></div>
            <nav style="display:flex; gap:1rem;">
                <a href="/">หน้าแรก</a>
                <a href="/courses">คอร์สเรียน</a>
                <a href="/blog">บทความ</a>
                <a href="/admin">หลังบ้าน</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <?php echo e($slot ?? ''); ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jsPath): ?>
        <script src="<?php echo e(asset('build/'.$jsPath)); ?>" defer></script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>
</html>
<?php /**PATH C:\Users\admin\Desktop\lms-laravel-new\resources\views/layouts/app.blade.php ENDPATH**/ ?>