<div class="min-h-screen bg-gray-950 pb-20">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-b from-gray-900 to-gray-950 py-20 px-4 overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1581092921461-eab62e97a783?q=80&w=2670&auto=format&fit=crop')] bg-cover bg-center opacity-10 blur-sm"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900/90 via-gray-900/90 to-gray-950"></div>

        <div class="relative max-w-7xl mx-auto text-center z-10">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 tracking-tight animate-fade-in">
                คอร์สเรียน<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-600">ซ่อมมือถือ</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed animate-slide-up">
                เรียนรู้ทักษะการซ่อมจากผู้เชี่ยวชาญ ครอบคลุมทั้ง Hardware และ Software พร้อมสร้างรายได้ทันทีที่เรียนจบ
            </p>

            <!-- Search & Filter -->
            <div class="max-w-4xl mx-auto mb-12">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search"
                            placeholder="ค้นหาคอร์ส..." 
                            class="w-full px-6 py-4 bg-gray-900/50 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        >
                    </div>
                    <select 
                        wire:model.live="filter"
                        class="px-6 py-4 bg-gray-900/50 border border-gray-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                    >
                        <option value="all">ทั้งหมด</option>
                        <option value="free">ฟรี</option>
                        <option value="paid">เสียเงิน</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
            </div>

            <!-- Courses Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
                @forelse($courses as $course)
                    <x-ui.card :hover="true" class="group">
                        <!-- Course Image -->
                        <div class="aspect-video relative overflow-hidden bg-gray-800">
                            @if($course->image)
                                <img src="{{ $course->image }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-700">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                </div>
                            @endif
                            
                            <!-- Badges -->
                            <div class="absolute top-4 left-4 flex gap-2">
                                @if($course->is_vip)
                                    <div class="bg-gradient-to-r from-yellow-500 to-amber-600 px-3 py-1 rounded-full flex items-center gap-1.5 shadow-lg">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                                        <span class="text-xs font-bold text-white">VIP</span>
                                    </div>
                                @endif
                                @if($course->price == 0)
                                    <div class="bg-green-500 px-3 py-1 rounded-full">
                                        <span class="text-xs font-bold text-white">ฟรี</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Course Info -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2 line-clamp-2 group-hover:text-blue-400 transition-colors">
                                {{ $course->title }}
                            </h3>
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2">
                                {{ $course->description }}
                            </p>

                            <!-- Stats -->
                            <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $course->duration }} ชม.
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                    {{ $course->students }} คน
                                </span>
                            </div>

                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between">
                                @if($course->price > 0)
                                    <div>
                                        <span class="text-2xl font-bold text-white">{{ number_format($course->price) }}</span>
                                        <span class="text-gray-500 text-sm">฿</span>
                                    </div>
                                @else
                                    <span class="text-xl font-bold text-green-500">ฟรี</span>
                                @endif
                                
                                <x-ui.button href="/courses/{{ $course->slug }}" size="sm">
                                    ดูรายละเอียด
                                </x-ui.button>
                            </div>
                        </div>
                    </x-ui.card>
                @empty
                    <div class="col-span-full text-center py-20">
                        <svg class="w-16 h-16 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <p class="text-xl text-gray-500">ไม่พบคอร์สที่คุณค้นหา</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
