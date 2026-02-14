<div class="p-8 space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">จัดการคอร์ส</h1>
            <p class="text-gray-400 text-sm">เพิ่ม แก้ไข ลบ และเผยแพร่คอร์ส</p>
        </div>
        <div class="flex items-center gap-4 w-full lg:w-auto">
            <div class="w-full lg:w-80">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="ค้นหาคอร์ส..."
                    class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            <button
                wire:click="openModal"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg flex items-center gap-2 whitespace-nowrap transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                เพิ่มคอร์สใหม่
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-300 px-4 py-3 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-900/80 transition-opacity" aria-hidden="true" wire:click="closeModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-gray-900 border border-gray-800 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white" id="modal-title">
                            {{ $courseId ? 'แก้ไขคอร์ส' : 'เพิ่มคอร์สใหม่' }}
                        </h3>
                        <button type="button" wire:click="closeModal" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="px-6 py-6">
                        <form wire:submit.prevent="saveCourse" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm text-gray-300 mb-2">ชื่อคอร์ส</label>
                                    <input
                                        type="text"
                                        wire:model.defer="title"
                                        class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                    >
                                    @error('title') <div class="text-red-400 text-sm mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-300 mb-2">Slug</label>
                                    <input
                                        type="text"
                                        wire:model.defer="slug"
                                        class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                    >
                                    @error('slug') <div class="text-red-400 text-sm mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-300 mb-2">ราคา</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        wire:model.defer="price"
                                        class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                    >
                                    @error('price') <div class="text-red-400 text-sm mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="flex items-end pb-2">
                                    <label class="inline-flex items-center gap-2 text-sm text-gray-300">
                                        <input type="checkbox" wire:model.defer="is_published" class="rounded border-gray-700 bg-gray-950 text-blue-600 focus:ring-blue-500">
                                        เผยแพร่คอร์สทันที
                                    </label>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm text-gray-300 mb-2">คำอธิบาย</label>
                                <textarea
                                    rows="4"
                                    wire:model.defer="description"
                                    class="w-full px-4 py-2 bg-gray-950 border border-gray-700 rounded-lg text-white"
                                ></textarea>
                                @error('description') <div class="text-red-400 text-sm mt-1">{{ $message }}</div> @enderror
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
                                    {{ $courseId ? 'บันทึกการแก้ไข' : 'เพิ่มคอร์ส' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800">
            <h2 class="text-lg font-semibold">รายการคอร์ส</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-950 text-gray-400">
                    <tr>
                        <th class="text-left px-6 py-3">ชื่อคอร์ส</th>
                        <th class="text-left px-6 py-3">Slug</th>
                        <th class="text-right px-6 py-3">ราคา</th>
                        <th class="text-center px-6 py-3">สถานะ</th>
                        <th class="text-right px-6 py-3">อัปเดต</th>
                        <th class="text-right px-6 py-3">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-950/60">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $course->title }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-400">{{ $course->slug }}</td>
                            <td class="px-6 py-4 text-right text-gray-200">{{ number_format($course->price ?? 0, 2) }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded-full text-xs {{ $course->is_published ? 'bg-green-500/20 text-green-300' : 'bg-gray-700 text-gray-300' }}">
                                    {{ $course->is_published ? 'เผยแพร่' : 'ซ่อน' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-400">
                                {{ $course->updated_at ? \Carbon\Carbon::parse($course->updated_at)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="editCourse('{{ $course->id }}')"
                                        class="px-3 py-1 text-xs bg-blue-600/20 text-blue-300 rounded-lg hover:bg-blue-600/30"
                                    >
                                        แก้ไข
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="togglePublish('{{ $course->id }}')"
                                        class="px-3 py-1 text-xs bg-amber-500/20 text-amber-300 rounded-lg hover:bg-amber-500/30"
                                    >
                                        {{ $course->is_published ? 'ซ่อน' : 'เผยแพร่' }}
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="cloneCourse('{{ $course->id }}')"
                                        class="px-3 py-1 text-xs bg-purple-500/20 text-purple-300 rounded-lg hover:bg-purple-500/30"
                                    >
                                        คัดลอก
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="deleteCourse('{{ $course->id }}')"
                                        class="px-3 py-1 text-xs bg-red-500/20 text-red-300 rounded-lg hover:bg-red-500/30"
                                    >
                                        ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">ยังไม่มีคอร์ส</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
