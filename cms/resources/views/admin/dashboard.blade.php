<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">الرئيسية</h2>
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <!-- Services Stats -->
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">الخدمات</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['services'] }}</p>
                    <p class="text-xs text-green-600">{{ $stats['published_services'] }} منشور</p>
                </div>
            </div>
        </div>

        <!-- Areas Stats -->
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">المناطق</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['areas'] }}</p>
                    <p class="text-xs text-green-600">{{ $stats['published_areas'] }} منشور</p>
                </div>
            </div>
        </div>

        <!-- Posts Stats -->
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">المقالات</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['posts'] }}</p>
                    <p class="text-xs text-green-600">{{ $stats['published_posts'] }} منشور</p>
                </div>
            </div>
        </div>

        <!-- Media Stats -->
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">الوسائط</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['media'] }}</p>
                    <p class="text-xs text-gray-500">ملف تم رفعه</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Content -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Recent Services -->
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">أحدث الخدمات</h3>
                <a href="{{ route('admin.services.index') }}" class="text-sm text-blue-600 hover:underline">عرض الكل</a>
            </div>
            @forelse($recentServices as $service)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="font-medium text-gray-800">{{ $service->name }}</p>
                        <p class="text-sm text-gray-500">{{ $service->created_at->diffForHumans() }}</p>
                    </div>
                    <span
                        class="px-2 py-1 text-xs rounded-full {{ $service->is_published ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $service->is_published ? 'منشور' : 'مسودة' }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">لا توجد خدمات بعد</p>
            @endforelse
        </div>

        <!-- Recent Posts -->
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">أحدث المقالات</h3>
                <a href="{{ route('admin.posts.index') }}" class="text-sm text-blue-600 hover:underline">عرض الكل</a>
            </div>
            @forelse($recentPosts as $post)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="font-medium text-gray-800">{{ $post->title }}</p>
                        <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                    <span
                        class="px-2 py-1 text-xs rounded-full {{ $post->is_published ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $post->is_published ? 'منشور' : 'مسودة' }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">لا توجد مقالات بعد</p>
            @endforelse
        </div>
    </div>
</x-admin-layout>