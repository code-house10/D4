<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">تفاصيل الملف</h2>
            <a href="{{ route('admin.media.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                رجوع
            </a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Preview -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">معاينة</h3>
            <div class="bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center"
                style="min-height: 300px;">
                @if ($media->isImage())
                    <img src="{{ $media->url }}" alt="{{ $media->alt_text }}"
                        class="max-w-full max-h-[500px] object-contain">
                @else
                    <div class="text-center p-8">
                        <svg class="mx-auto w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-4 text-gray-500">{{ $media->filename }}</p>
                    </div>
                @endif
            </div>

            <!-- Copy URL -->
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">رابط الملف</label>
                <div class="flex gap-2">
                    <input type="text" id="mediaUrl" value="{{ $media->url }}" readonly
                        class="flex-1 px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm">
                    <button type="button" onclick="copyUrl()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">معلومات الملف</h3>

            <dl class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <dt class="text-sm font-medium text-gray-500">اسم الملف</dt>
                    <dd class="text-sm text-gray-900">{{ $media->filename }}</dd>
                </div>

                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <dt class="text-sm font-medium text-gray-500">نوع الملف</dt>
                    <dd class="text-sm text-gray-900">{{ $media->mime_type }}</dd>
                </div>

                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <dt class="text-sm font-medium text-gray-500">الحجم</dt>
                    <dd class="text-sm text-gray-900">{{ $media->human_size }}</dd>
                </div>

                @if ($media->dimensions)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">الأبعاد</dt>
                        <dd class="text-sm text-gray-900">{{ $media->dimensions }}</dd>
                    </div>
                @endif

                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <dt class="text-sm font-medium text-gray-500">تاريخ الرفع</dt>
                    <dd class="text-sm text-gray-900">{{ $media->created_at->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>

            <!-- Edit Alt Text -->
            <form action="{{ route('admin.media.update', $media) }}" method="POST" class="mt-6">
                @csrf
                @method('PATCH')
                <label for="alt_text" class="block text-sm font-medium text-gray-700 mb-2">
                    النص البديل
                </label>
                <div class="flex gap-2">
                    <input type="text" name="alt_text" id="alt_text" value="{{ $media->alt_text }}"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="وصف مختصر للصورة...">
                    <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        حفظ
                    </button>
                </div>
            </form>

            <!-- Delete -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <form action="{{ route('admin.media.destroy', $media) }}" method="POST"
                    onsubmit="return confirm('هل أنت متأكد من حذف هذا الملف؟ لا يمكن التراجع عن هذا الإجراء.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        حذف الملف نهائياً
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function copyUrl() {
            const urlInput = document.getElementById('mediaUrl');
            urlInput.select();
            document.execCommand('copy');

            // Show feedback
            const btn = event.target.closest('button');
            const originalContent = btn.innerHTML;
            btn.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            `;
            btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btn.classList.add('bg-green-600');

            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.classList.remove('bg-green-600');
                btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
            }, 2000);
        }
    </script>
</x-admin-layout>