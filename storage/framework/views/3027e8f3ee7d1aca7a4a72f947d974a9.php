<section class="grid" style="gap:2rem;">
    <div class="card" style="padding:2rem; text-align:center;">
        <h1 style="font-size:2rem; margin:0 0 .5rem;">แพลตฟอร์มเรียนซ่อมมือถือ ออนไลน์</h1>
        <p style="color:#9ca3af; margin:0 0 1rem;">เรียนรู้จากผู้เชี่ยวชาญ พร้อมบทเรียนคุณภาพและอัปเดตบทความความรู้</p>
        <div style="display:flex; gap:.75rem; justify-content:center; flex-wrap:wrap;">
            <a href="/courses" class="card" style="padding:.75rem 1rem;">ดูคอร์สทั้งหมด</a>
            <a href="/blog" class="card" style="padding:.75rem 1rem;">อ่านบทความ</a>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="card" style="text-align:center;">
                <div style="font-size:1.75rem; font-weight:700;"><?php echo e($s['value']); ?></div>
                <div style="color:#9ca3af;"><?php echo e($s['label']); ?></div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <div class="card">
        <h2 style="font-size:1.25rem; margin:0 0 1rem;">ฟีเจอร์เด่น</h2>
        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="card">
                    <div style="font-weight:600; margin-bottom:.25rem;"><?php echo e($f['title']); ?></div>
                    <div style="color:#9ca3af;"><?php echo e($f['description']); ?></div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:1.25rem; margin:0 0 1rem;">คอร์สแนะนำ</h2>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($courses->isEmpty()): ?>
            <div style="color:#9ca3af;">ยังไม่มีข้อมูลคอร์สให้แสดงในตอนนี้</div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="card">
                        <div style="aspect-ratio:16/9; background:#111827; border-radius:8px; margin-bottom:.75rem; overflow:hidden;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->image): ?>
                                <img src="<?php echo e($course->image); ?>" alt="<?php echo e($course->title); ?>" style="width:100%; height:100%; object-fit:cover;">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div style="font-weight:600; margin-bottom:.25rem;"><?php echo e($course->title); ?></div>
                        <div style="color:#9ca3af; margin-bottom:.5rem;"><?php echo e($course->description); ?></div>
                        <a href="/courses/<?php echo e($course->slug); ?>">ดูรายละเอียด</a>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>
<?php /**PATH C:\Users\admin\Desktop\lms-laravel-new\resources\views/livewire/home-page.blade.php ENDPATH**/ ?>