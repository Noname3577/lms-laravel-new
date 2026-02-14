<div class="p-8 space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">จัดการบทความ</h1>
            <p class="text-gray-400 text-sm">เพิ่ม แก้ไข ลบ และเผยแพร่บทความ</p>
        </div>
        <div class="flex items-center gap-4 w-full lg:w-auto">
            <div class="w-full lg:w-80">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="ค้นหาบทความ..."
                    class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            <button
                wire:click="openModal"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg flex items-center gap-2 whitespace-nowrap transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                เพิ่มบทความใหม่
            </button>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
        <div class="bg-green-500/10 border border-green-500/30 text-green-300 px-4 py-3 rounded-lg">
            <?php echo e(session('message')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal): ?>
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-900/80 transition-opacity" aria-hidden="true" wire:click="closeModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-gray-900 border border-gray-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white" id="modal-title">
                            <?php echo e($articleId ? 'แก้ไขบทความ' : 'เพิ่มบทความใหม่'); ?>

                        </h3>
                        <button type="button" wire:click="closeModal" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="px-6 py-6">
                        <form wire:submit.prevent="saveArticle" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm text-gray-300 mb-2">หัวข้อบทความ</label>
                                        <input
                                            type="text"
                                            wire:model.defer="title"
                                            class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                        >
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-red-400 text-sm mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-300 mb-2">Slug</label>
                                        <input
                                            type="text"
                                            wire:model.defer="slug"
                                            class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                        >
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-red-400 text-sm mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-300 mb-2">หมวดหมู่</label>
                                        <select
                                            wire:model.defer="categoryId"
                                            class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                        >
                                            <option value="">ไม่ระบุหมวดหมู่</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm text-gray-300 mb-2">สรุปเนื้อหา</label>
                                        <textarea
                                            rows="4"
                                            wire:model.defer="excerpt"
                                            class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                        ></textarea>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['excerpt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-red-400 text-sm mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="flex items-center gap-6 text-sm text-gray-300 pt-2">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" wire:model.defer="is_published" class="rounded border-gray-700 bg-gray-950 text-blue-600 focus:ring-blue-500">
                                            เผยแพร่บทความ
                                        </label>
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" wire:model.defer="comments_enabled" class="rounded border-gray-700 bg-gray-950 text-blue-600 focus:ring-blue-500">
                                            เปิดคอมเมนต์
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm text-gray-300 mb-2">เนื้อหา</label>
                                <textarea
                                    rows="12"
                                    wire:model.defer="content"
                                    class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white font-mono text-sm"
                                ></textarea>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-red-400 text-sm mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-800">
                                <button
                                    type="button"
                                    wire:click="closeModal"
                                    class="px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg text-white text-sm"
                                >
                                    ยกเลิก
                                </button>
                                <button
                                    type="submit"
                                    class="px-6 py-2 bg-blue-600 hover:bg-blue-500 rounded-lg text-white font-medium text-sm"
                                >
                                    <?php echo e($articleId ? 'บันทึกการแก้ไข' : 'เพิ่มบทความ'); ?>

                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800">
            <h2 class="text-lg font-semibold">รายการบทความ</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-950 text-gray-400">
                    <tr>
                        <th class="text-left px-6 py-3">หัวข้อ</th>
                        <th class="text-left px-6 py-3">หมวดหมู่</th>
                        <th class="text-left px-6 py-3">ผู้เขียน</th>
                        <th class="text-center px-6 py-3">สถานะ</th>
                        <th class="text-right px-6 py-3">อัปเดต</th>
                        <th class="text-right px-6 py-3">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <tr class="hover:bg-gray-950/60">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white"><?php echo e($article->title); ?></div>
                                <div class="text-xs text-gray-500"><?php echo e($article->slug); ?></div>
                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                <?php echo e($article->category_name ?? 'ไม่ระบุ'); ?>

                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                <?php echo e($article->author_username ?? $article->author_id); ?>

                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded-full text-xs <?php echo e($article->is_published ? 'bg-green-500/20 text-green-300' : 'bg-gray-700 text-gray-300'); ?>">
                                    <?php echo e($article->is_published ? 'เผยแพร่' : 'ซ่อน'); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-400">
                                <?php echo e($article->updated_at ? \Carbon\Carbon::parse($article->updated_at)->format('d/m/Y') : '-'); ?>

                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="editArticle('<?php echo e($article->id); ?>')"
                                        class="px-3 py-1 text-xs bg-blue-600/20 text-blue-300 rounded-lg hover:bg-blue-600/30"
                                    >
                                        แก้ไข
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="togglePublish('<?php echo e($article->id); ?>')"
                                        class="px-3 py-1 text-xs bg-amber-500/20 text-amber-300 rounded-lg hover:bg-amber-500/30"
                                    >
                                        <?php echo e($article->is_published ? 'ซ่อน' : 'เผยแพร่'); ?>

                                    </button>
                                    <button
                                        type="button"
                                        wire:click="deleteArticle('<?php echo e($article->id); ?>')"
                                        class="px-3 py-1 text-xs bg-red-500/20 text-red-300 rounded-lg hover:bg-red-500/30"
                                    >
                                        ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">ยังไม่มีบทความ</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\admin\Desktop\lms-pro5\lms-laravel-new\resources\views/livewire/admin/articles-page.blade.php ENDPATH**/ ?>