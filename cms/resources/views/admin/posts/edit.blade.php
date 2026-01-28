<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.posts.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <h2 class="text-xl font-semibold text-gray-800">تعديل المقال: {{ $post->title }}</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form action="{{ route('admin.posts.update', $post) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Main Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-4">المعلومات الأساسية</h3>

                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">عنوان المقال <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('title') border-red-500 @enderror"
                        placeholder="عنوان المقال">
                    @error('title')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">الرابط (Slug)</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}" dir="ltr"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('slug') border-red-500 @enderror"
                        placeholder="يتم إنشاؤه تلقائياً من العنوان">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">اتركه فارغاً لإنشائه تلقائياً من العنوان</p>
                </div>

                <!-- Excerpt -->
                <div>
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">المقتطف</label>
                    <textarea name="excerpt" id="excerpt" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('excerpt') border-red-500 @enderror"
                        placeholder="ملخص مختصر للمقال">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">المحتوى</label>
                    <textarea name="content" id="content" rows="12"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('content') border-red-500 @enderror"
                        placeholder="محتوى المقال الكامل">{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- SEO Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-4">إعدادات SEO</h3>

                <!-- SEO Title -->
                <div>
                    <label for="seo_title" class="block text-sm font-medium text-gray-700 mb-2">عنوان SEO</label>
                    <input type="text" name="seo_title" id="seo_title"
                        value="{{ old('seo_title', $post->seo_title) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('seo_title') border-red-500 @enderror"
                        placeholder="عنوان الصفحة في محركات البحث">
                    @error('seo_title')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SEO Description -->
                <div>
                    <label for="seo_description" class="block text-sm font-medium text-gray-700 mb-2">وصف SEO</label>
                    <textarea name="seo_description" id="seo_description" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('seo_description') border-red-500 @enderror"
                        placeholder="وصف الصفحة في محركات البحث (150-160 حرف)">{{ old('seo_description', $post->seo_description) }}</textarea>
                    @error('seo_description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SEO Keywords -->
                <div>
                    <label for="seo_keywords" class="block text-sm font-medium text-gray-700 mb-2">الكلمات
                        المفتاحية</label>
                    <input type="text" name="seo_keywords" id="seo_keywords"
                        value="{{ old('seo_keywords', $post->seo_keywords) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('seo_keywords') border-red-500 @enderror"
                        placeholder="كلمة1, كلمة2, كلمة3">
                    @error('seo_keywords')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Settings Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-4">النشر</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Published At -->
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">تاريخ
                            النشر</label>
                        <input type="datetime-local" name="published_at" id="published_at"
                            value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('published_at') border-red-500 @enderror">
                        @error('published_at')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Published -->
                    <div class="flex items-center">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_published" value="1"
                                {{ old('is_published', $post->is_published) ? 'checked' : '' }} class="sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                            <span class="ms-3 text-sm font-medium text-gray-700">نشر المقال</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4">
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    تحديث المقال
                </button>
                <a href="{{ route('admin.posts.index') }}"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
