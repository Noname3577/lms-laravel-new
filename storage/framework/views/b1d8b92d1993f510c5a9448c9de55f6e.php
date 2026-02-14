<div class="p-8 space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">จัดการผู้ใช้</h1>
            <p class="text-gray-400 text-sm">ดูรายชื่อผู้ใช้ทั้งหมดในระบบ</p>
        </div>
        <div class="w-full lg:w-80">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="ค้นหาผู้ใช้..."
                class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>
    </div>

    <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800">
            <h2 class="text-lg font-semibold">รายชื่อผู้ใช้</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-950 text-gray-400">
                    <tr>
                        <th class="text-left px-6 py-3">ชื่อ-นามสกุล</th>
                        <th class="text-left px-6 py-3">Email</th>
                        <th class="text-left px-6 py-3">Username</th>
                        <th class="text-center px-6 py-3">Role</th>
                        <th class="text-right px-6 py-3">วันที่สมัคร</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr class="hover:bg-gray-950/60">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white"><?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></div>
                            </td>
                            <td class="px-6 py-4 text-gray-400"><?php echo e($user->email); ?></td>
                            <td class="px-6 py-4 text-gray-400"><?php echo e($user->username); ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded-full text-xs 
                                    <?php echo e($user->role === 'admin' ? 'bg-red-500/20 text-red-300' : 
                                      ($user->role === 'student' ? 'bg-green-500/20 text-green-300' : 'bg-gray-700 text-gray-300')); ?>">
                                    <?php echo e(ucfirst($user->role)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-400">
                                <?php echo e($user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i') : '-'); ?>

                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">ไม่พบผู้ใช้</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-800">
            <?php echo e($users->links()); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\Users\admin\Desktop\lms-pro5\lms-laravel-new\resources\views/livewire/admin/users-page.blade.php ENDPATH**/ ?>