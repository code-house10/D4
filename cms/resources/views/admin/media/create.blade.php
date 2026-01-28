<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">رفع ملفات جديدة</h2>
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf

            <!-- Drag & Drop Zone -->
            <div id="dropZone"
                class="border-2 border-dashed border-gray-300 rounded-xl p-12 text-center transition-colors hover:border-blue-500 cursor-pointer">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                <p class="mt-4 text-lg font-medium text-gray-700">اسحب الملفات وأفلتها هنا</p>
                <p class="mt-2 text-sm text-gray-500">أو انقر لاختيار الملفات</p>
                <p class="mt-2 text-xs text-gray-400">الأنواع المدعومة: JPG, PNG, GIF, WebP, PDF, DOC, XLS (حد أقصى
                    10MB)</p>
                <input type="file" name="files[]" id="fileInput" multiple
                    accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx" class="hidden">
            </div>

            <!-- File Previews -->
            <div id="previewsContainer"
                class="mt-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 hidden">
            </div>

            <!-- Alt Text (Optional) -->
            <div class="mt-6">
                <label for="alt_text" class="block text-sm font-medium text-gray-700 mb-2">
                    النص البديل (يُطبق على جميع الملفات)
                </label>
                <input type="text" name="alt_text" id="alt_text"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="وصف مختصر للصور...">
            </div>

            <!-- Upload Progress -->
            <div id="progressContainer" class="mt-6 hidden">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700">جاري الرفع...</span>
                    <span id="progressText" class="text-sm text-gray-500">0%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                        style="width: 0%"></div>
                </div>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mt-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Submit Button -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" id="uploadBtn" disabled
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        رفع الملفات
                    </span>
                </button>
                <span id="fileCount" class="text-sm text-gray-500"></span>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('fileInput');
            const previewsContainer = document.getElementById('previewsContainer');
            const uploadBtn = document.getElementById('uploadBtn');
            const fileCount = document.getElementById('fileCount');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');

            // Click to select files
            dropZone.addEventListener('click', () => fileInput.click());

            // Drag & Drop events
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('border-blue-500', 'bg-blue-50');
            });

            dropZone.addEventListener('dragleave', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-blue-500', 'bg-blue-50');
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-blue-500', 'bg-blue-50');
                handleFiles(e.dataTransfer.files);
            });

            // File input change
            fileInput.addEventListener('change', (e) => {
                handleFiles(e.target.files);
            });

            function handleFiles(files) {
                if (files.length === 0) return;

                previewsContainer.innerHTML = '';
                previewsContainer.classList.remove('hidden');
                uploadBtn.disabled = false;
                fileCount.textContent = `${files.length} ملف محدد`;

                Array.from(files).forEach((file, index) => {
                    const preview = document.createElement('div');
                    preview.className = 'relative aspect-square bg-gray-100 rounded-lg overflow-hidden';

                    if (file.type.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.className = 'w-full h-full object-cover';
                        img.src = URL.createObjectURL(file);
                        preview.appendChild(img);
                    } else {
                        preview.innerHTML = `
                            <div class="w-full h-full flex flex-col items-center justify-center p-2">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <span class="mt-1 text-xs text-gray-500 truncate w-full text-center">${file.name}</span>
                            </div>
                        `;
                    }

                    // Remove button
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'absolute top-1 left-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600';
                    removeBtn.innerHTML = `
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    `;
                    removeBtn.addEventListener('click', () => {
                        preview.remove();
                        // Update file count
                        const remaining = previewsContainer.children.length;
                        if (remaining === 0) {
                            previewsContainer.classList.add('hidden');
                            uploadBtn.disabled = true;
                            fileCount.textContent = '';
                        } else {
                            fileCount.textContent = `${remaining} ملف محدد`;
                        }
                    });
                    preview.appendChild(removeBtn);

                    previewsContainer.appendChild(preview);
                });
            }

            // Form submission with progress
            document.getElementById('uploadForm').addEventListener('submit', function (e) {
                // Show progress
                progressContainer.classList.remove('hidden');
                uploadBtn.disabled = true;
            });
        });
    </script>
</x-admin-layout>