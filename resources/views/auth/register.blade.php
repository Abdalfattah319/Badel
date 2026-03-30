@extends('layouts.app')

@section('title', 'إنشاء حساب جديد')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-user-plus text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">إنشاء حساب جديد</h1>
            <p class="text-xl text-purple-100">انضم إلينا وابدأ التبديل!</p>
        </div>
    </div>
</section>

<!-- Register Form -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            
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

            <!-- Register Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <form action="{{ route('register') }}" method="POST" class="p-8">
                    @csrf
                    
                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-user text-purple-600 ml-2"></i>
                            الاسم الكامل
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            placeholder="أحمد محمد"
                            required
                            autofocus
                        >
                    </div>

                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-envelope text-purple-600 ml-2"></i>
                            البريد الإلكتروني
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            placeholder="example@email.com"
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-lock text-purple-600 ml-2"></i>
                            كلمة المرور
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            placeholder="••••••••"
                            required
                        >
                        <p class="text-gray-500 text-sm mt-1">يجب أن تكون 8 أحرف على الأقل</p>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-lock text-purple-600 ml-2"></i>
                            تأكيد كلمة المرور
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <!-- Terms -->
                    <div class="mb-6">
                        <label class="flex items-start cursor-pointer">
                            <input 
                                type="checkbox" 
                                required
                                class="w-5 h-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500 mt-1"
                            >
                            <span class="mr-2 text-gray-700">
                                أوافق على 
                                <a href="#" class="text-purple-600 hover:text-purple-700 font-bold">الشروط والأحكام</a>
                                و
                                <a href="#" class="text-purple-600 hover:text-purple-700 font-bold">سياسة الخصوصية</a>
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full btn-gradient text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition mb-4"
                    >
                        <i class="fas fa-user-plus ml-2"></i>
                        إنشاء الحساب
                    </button>

                    <!-- Login Link -->
                    <div class="text-center">
                        <p class="text-gray-600">
                            لديك حساب بالفعل؟
                            <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700 font-bold">
                                تسجيل الدخول
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Back to Home -->
            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 font-bold transition inline-flex items-center">
                    <i class="fas fa-arrow-right ml-2"></i>
                    العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
