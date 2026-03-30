@extends('layouts.app')

@section('title', 'إضافة سلعة جديدة')

@push('styles')
<style>
    .image-preview {
        display: none;
        max-width: 100%;
        max-height: 300px;
        border-radius: 1rem;
        object-fit: cover;
    }
    
    .image-preview.show {
        display: block;
    }
    
    .upload-area {
        border: 3px dashed #d1d5db;
        transition: all 0.3s ease;
    }
    
    .upload-area:hover {
        border-color: #667eea;
        background-color: #f9fafb;
    }
    
    .upload-area.dragover {
        border-color: #667eea;
        background-color: #ede9fe;
    }
</style>
@endpush

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-plus-circle text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">أضف سلعة جديدة</h1>
            <p class="text-xl text-purple-100">املأ البيانات أدناه لإضافة سلعتك وابدأ في التبديل</p>
        </div>
    </div>
</section>

<!-- Form Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            
            <!-- Success Message -->
            @if(session('success'))
                    <div class="bg-green-100 border-r-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-2xl ml-3"></i>
                            <p class="font-bold">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Error Messages -->
                @if($errors->any())
                    <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 animate-fade-in">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-2xl ml-3 mt-1"></i>
                            <div>
                                <p class="font-bold mb-2">يرجى تصحيح الأخطاء التالية:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Form Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" id="itemForm">
                        @csrf
                        
                        <div class="p-8 space-y-6">
                            
                            <!-- Item Name -->
                            <div>
                                <label for="name" class="block text-gray-800 font-bold mb-2 text-lg">
                                    <i class="fas fa-tag text-purple-600 ml-2"></i>
                                    اسم السلعة
                                    <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                                    placeholder="مثال: هاتف آيفون 13 برو"
                                    required
                                >
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Item Description -->
                            <div>
                                <label for="description" class="block text-gray-800 font-bold mb-2 text-lg">
                                    <i class="fas fa-align-right text-purple-600 ml-2"></i>
                                    وصف السلعة
                                    <span class="text-red-500">*</span>
                                </label>
                                <textarea 
                                    id="description" 
                                    name="description" 
                                    rows="5"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg resize-none"
                                    placeholder="اكتب وصفاً تفصيلياً للسلعة، حالتها، مميزاتها، وأي معلومات إضافية..."
                                    required
                                >{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Item Condition -->
                            <div>
                                <label class="block text-gray-800 font-bold mb-3 text-lg">
                                    <i class="fas fa-star text-purple-600 ml-2"></i>
                                    حالة السلعة
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- New Condition -->
                                    <label class="relative cursor-pointer">
                                        <input 
                                            type="radio" 
                                            name="condition" 
                                            value="new" 
                                            {{ old('condition') == 'new' ? 'checked' : '' }}
                                            class="peer sr-only"
                                            required
                                        >
                                        <div class="border-2 border-gray-300 rounded-xl p-6 text-center transition peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-400">
                                            <div class="bg-green-500 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-box text-white text-2xl"></i>
                                            </div>
                                            <h3 class="font-bold text-xl text-gray-800 mb-1">جديدة</h3>
                                            <p class="text-gray-600 text-sm">السلعة جديدة ولم تستخدم من قبل</p>
                                        </div>
                                    </label>

                                    <!-- Used Condition -->
                                    <label class="relative cursor-pointer">
                                        <input 
                                            type="radio" 
                                            name="condition" 
                                            value="used" 
                                            {{ old('condition') == 'used' ? 'checked' : '' }}
                                            class="peer sr-only"
                                        >
                                        <div class="border-2 border-gray-300 rounded-xl p-6 text-center transition peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-blue-400">
                                            <div class="bg-blue-500 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-recycle text-white text-2xl"></i>
                                            </div>
                                            <h3 class="font-bold text-xl text-gray-800 mb-1">مستعملة</h3>
                                            <p class="text-gray-600 text-sm">السلعة مستعملة وبحالة جيدة</p>
                                        </div>
                                    </label>
                                </div>
                                @error('condition')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Item Image -->
                            <div>
                                <label class="block text-gray-800 font-bold mb-3 text-lg">
                                    <i class="fas fa-camera text-purple-600 ml-2"></i>
                                    صورة السلعة
                                    <span class="text-gray-500 text-sm font-normal">(اختياري)</span>
                                </label>
                                
                                <div class="upload-area rounded-xl p-8 text-center cursor-pointer" id="uploadArea">
                                    <input 
                                        type="file" 
                                        id="image" 
                                        name="image" 
                                        accept="image/*"
                                        class="hidden"
                                    >
                                    
                                    <div id="uploadPlaceholder">
                                        <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fas fa-cloud-upload-alt text-purple-600 text-3xl"></i>
                                        </div>
                                        <p class="text-gray-700 font-bold text-lg mb-2">اضغط لاختيار صورة أو اسحبها هنا</p>
                                        <p class="text-gray-500 text-sm">PNG, JPG, JPEG (الحد الأقصى 2MB)</p>
                                    </div>

                                    <div id="imagePreviewContainer" class="hidden">
                                        <img id="imagePreview" class="image-preview mx-auto mb-4" alt="معاينة الصورة">
                                        <button 
                                            type="button" 
                                            id="removeImage"
                                            class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-red-600 transition"
                                        >
                                            <i class="fas fa-trash ml-1"></i>
                                            إزالة الصورة
                                        </button>
                                    </div>
                                </div>
                                @error('image')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Form Actions -->
                        <div class="bg-gray-50 px-8 py-6 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                            <a 
                                href="{{ route('home') }}" 
                                class="text-gray-600 hover:text-gray-800 font-bold transition inline-flex items-center"
                            >
                                <i class="fas fa-arrow-right ml-2"></i>
                                العودة للرئيسية
                            </a>
                            
                            <button 
                                type="submit" 
                                class="btn-gradient text-white px-8 py-4 rounded-full font-bold text-lg shadow-lg inline-flex items-center"
                            >
                                <i class="fas fa-check ml-2"></i>
                                إضافة السلعة
                            </button>
                        </div>

                    </form>
                </div>

                <!-- Tips Section -->
                <div class="mt-8 bg-blue-50 border-r-4 border-blue-500 p-6 rounded-lg">
                    <h3 class="font-bold text-blue-900 text-lg mb-3 flex items-center">
                        <i class="fas fa-lightbulb ml-2"></i>
                        نصائح لإضافة سلعة ناجحة
                    </h3>
                    <ul class="space-y-2 text-blue-800">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle ml-2 mt-1 text-blue-600"></i>
                            <span>استخدم صورة واضحة وعالية الجودة للسلعة</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle ml-2 mt-1 text-blue-600"></i>
                            <span>اكتب وصفاً دقيقاً وصادقاً عن حالة السلعة</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle ml-2 mt-1 text-blue-600"></i>
                            <span>حدد حالة السلعة بدقة لتجنب أي سوء فهم</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle ml-2 mt-1 text-blue-600"></i>
                            <span>كن مستعداً للرد على استفسارات المستخدمين الآخرين</span>
                        </li>
                    </ul>
                </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Image Upload Handling
    const uploadArea = document.getElementById('uploadArea');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const removeImageBtn = document.getElementById('removeImage');

    // Click to upload
    uploadArea.addEventListener('click', () => {
        imageInput.click();
    });

    // File input change
    imageInput.addEventListener('change', (e) => {
        handleFile(e.target.files[0]);
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            imageInput.files = e.dataTransfer.files;
            handleFile(file);
        }
    });

    // Handle file preview
    function handleFile(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                imagePreview.classList.add('show');
                uploadPlaceholder.classList.add('hidden');
                imagePreviewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    // Remove image
    removeImageBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        imageInput.value = '';
        imagePreview.src = '';
        imagePreview.classList.remove('show');
        uploadPlaceholder.classList.remove('hidden');
        imagePreviewContainer.classList.add('hidden');
    });

    // Form validation
    document.getElementById('itemForm').addEventListener('submit', (e) => {
        const name = document.getElementById('name').value.trim();
        const description = document.getElementById('description').value.trim();
        const condition = document.querySelector('input[name="condition"]:checked');

        if (!name || !description || !condition) {
            e.preventDefault();
            alert('يرجى ملء جميع الحقول المطلوبة');
        }
    });
</script>
@endpush



