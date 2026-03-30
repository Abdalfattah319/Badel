@extends('layouts.app')

@section('title', 'تعديل الملف الشخصي')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-user-edit text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">تعديل الملف الشخصي</h1>
            <p class="text-xl text-purple-100">تحديث معلوماتك الشخصية وكلمة المرور</p>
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

            <!-- Profile Information -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-user-circle ml-3"></i>
                        المعلومات الشخصية
                    </h2>
                </div>
                
                <form action="{{ route('profile.update') }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')
                    
                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-user text-purple-600 ml-2"></i>
                            الاسم
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            required
                        >
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-envelope text-purple-600 ml-2"></i>
                            البريد الإلكتروني
                            <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            required
                        >
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Member Since -->
                    <div class="mb-6">
                        <label class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-calendar text-purple-600 ml-2"></i>
                            عضو منذ
                        </label>
                        <div class="bg-gray-100 px-4 py-3 rounded-xl text-gray-700 text-lg">
                            {{ $user->created_at->format('Y/m/d') }}
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full btn-gradient text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition"
                    >
                        <i class="fas fa-save ml-2"></i>
                        حفظ التغييرات
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-lock ml-3"></i>
                        تغيير كلمة المرور
                    </h2>
                </div>
                
                <form action="{{ route('profile.update') }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')
                    
                    <!-- Current Password -->
                    <div class="mb-6">
                        <label for="current_password" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-key text-blue-600 ml-2"></i>
                            كلمة المرور الحالية
                        </label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none transition text-lg"
                            placeholder="أدخل كلمة المرور الحالية"
                        >
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div class="mb-6">
                        <label for="new_password" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-lock text-blue-600 ml-2"></i>
                            كلمة المرور الجديدة
                        </label>
                        <input 
                            type="password" 
                            id="new_password" 
                            name="new_password" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none transition text-lg"
                            placeholder="أدخل كلمة المرور الجديدة"
                        >
                        @error('new_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-sm mt-1">يجب أن تكون 8 أحرف على الأقل</p>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="mb-6">
                        <label for="new_password_confirmation" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-lock text-blue-600 ml-2"></i>
                            تأكيد كلمة المرور الجديدة
                        </label>
                        <input 
                            type="password" 
                            id="new_password_confirmation" 
                            name="new_password_confirmation" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none transition text-lg"
                            placeholder="أعد إدخال كلمة المرور الجديدة"
                        >
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition"
                    >
                        <i class="fas fa-key ml-2"></i>
                        تحديث كلمة المرور
                    </button>
                </form>
            </div>

            <!-- Delete Account -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-6">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-exclamation-triangle ml-3"></i>
                        منطقة الخطر
                    </h2>
                </div>
                
                <div class="p-8">
                    <div class="bg-red-50 border-r-4 border-red-500 p-4 rounded-lg mb-6">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-exclamation-circle text-red-600 text-xl mt-1"></i>
                            <div>
                                <h4 class="font-bold text-red-900 mb-1">تحذير</h4>
                                <p class="text-red-800 text-sm">حذف الحساب عملية لا يمكن التراجع عنها. سيتم حذف جميع بياناتك وسلعك وطلبات التبديل بشكل دائم.</p>
                            </div>
                        </div>
                    </div>

                    <button 
                        type="button"
                        onclick="document.getElementById('deleteModal').classList.remove('hidden')"
                        class="w-full bg-red-500 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg"
                    >
                        <i class="fas fa-trash ml-2"></i>
                        حذف الحساب نهائياً
                    </button>
                </div>
            </div>

            <!-- Back to Dashboard -->
            <div class="mt-8 text-center">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-800 font-bold transition inline-flex items-center">
                    <i class="fas fa-arrow-right ml-2"></i>
                    العودة للوحة التحكم
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 animate-fade-in">
        <div class="text-center mb-6">
            <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-4xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">تأكيد حذف الحساب</h3>
            <p class="text-gray-600">هل أنت متأكد من حذف حسابك؟ هذا الإجراء لا يمكن التراجع عنه.</p>
        </div>

        <form action="{{ route('profile.destroy') }}" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="mb-6">
                <label for="password" class="block text-gray-800 font-bold mb-2">
                    أدخل كلمة المرور للتأكيد
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-red-500 focus:outline-none transition"
                    required
                    placeholder="كلمة المرور"
                >
            </div>

            <div class="flex gap-4">
                <button 
                    type="button"
                    onclick="document.getElementById('deleteModal').classList.add('hidden')"
                    class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-300 transition"
                >
                    إلغاء
                </button>
                <button 
                    type="submit"
                    class="flex-1 bg-red-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-red-600 transition"
                >
                    حذف الحساب
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .animate-fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush
