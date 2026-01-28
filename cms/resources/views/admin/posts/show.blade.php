<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.posts.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
                <h2 class="text-xl font-semibold text-gray-800">{{ $post->title }}</h2>
                <span
                    class="px-2 py-1 text-xs rounded-full {{ $post->is_published ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $post->is_published ? 'منشور' : 'مسودة' }}
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.posts.edit', $post) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    تعديل
                </a>
                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline"
                    onsubmit="return confirm('هل أنت متأكد من حذف هذا المقال؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        حذف
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl space-y-6">
        <!-- Main Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 border-b pb-4 mb-4">المعلومات الأساسية</h3>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">العنوان</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->title }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">الرابط</dt>
                    <dd class="mt-1 text-gray-900" dir="ltr">{{ $post->slug }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">تاريخ النشر</dt>
                    <dd class="mt-1 text-gray-900">
                        {{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : 'غير منشور' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">تاريخ الإنشاء</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->created_at->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>

            @if ($post->excerpt)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500">المقتطف</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->excerpt }}</dd>
                </div>
            @endif

            @if ($post->content)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500">المحتوى</dt>
                    <dd class="mt-1 text-gray-900 prose max-w-none">{!! nl2br(e($post->content)) !!}</dd>
                </div>
            @endif
        </div>

        <!-- SEO Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 border-b pb-4 mb-4">معلومات SEO</h3>

            <dl class="space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">عنوان SEO</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->seo_title ?: 'غير محدد' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">وصف SEO</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->seo_description ?: 'غير محدد' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">الكلمات المفتاحية</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->seo_keywords ?: 'غير محدد' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Meta Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 border-b pb-4 mb-4">معلومات إضافية</h3>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">آخر تحديث</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->updated_at->format('Y-m-d H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">المعرف</dt>
                    <dd class="mt-1 text-gray-900">{{ $post->id }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-admin-layout>