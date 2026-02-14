<div class="p-8 space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">จัดการคำสั่งซื้อ</h1>
            <p class="text-gray-400 text-sm">ดูรายการคำสั่งซื้อทั้งหมด</p>
        </div>
        <div class="w-full lg:w-80">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="ค้นหา Order ID หรือ Email..."
                class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>
    </div>

    <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800">
            <h2 class="text-lg font-semibold">รายการคำสั่งซื้อ</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-950 text-gray-400">
                    <tr>
                        <th class="text-left px-6 py-3">Order ID</th>
                        <th class="text-left px-6 py-3">ลูกค้า</th>
                        <th class="text-right px-6 py-3">ยอดรวม</th>
                        <th class="text-center px-6 py-3">สถานะ</th>
                        <th class="text-right px-6 py-3">วันที่สั่งซื้อ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr class="hover:bg-gray-950/60">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">#<?php echo e(substr($order->id, 0, 8)); ?></div>
                                <div class="text-xs text-gray-500"><?php echo e($order->id); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white"><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></div>
                                <div class="text-xs text-gray-500"><?php echo e($order->email); ?></div>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-200">
                                <?php echo e(number_format($order->total_amount, 2)); ?>

                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded-full text-xs 
                                    <?php echo e($order->status === 'paid' ? 'bg-green-500/20 text-green-300' : 
                                      ($order->status === 'pending' ? 'bg-yellow-500/20 text-yellow-300' : 'bg-red-500/20 text-red-300')); ?>">
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-400">
                                <?php echo e($order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') : '-'); ?>

                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">ไม่พบคำสั่งซื้อ</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-800">
            <?php echo e($orders->links()); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\Users\admin\Desktop\lms-pro5\lms-laravel-new\resources\views/livewire/admin/orders-page.blade.php ENDPATH**/ ?>